<?php
// Shared site-wide branding. Static pages remain available if the database is offline.
if (!isset($pdo)) {
    if (!defined('MAZE_OPTIONAL_DATABASE')) {
        define('MAZE_OPTIONAL_DATABASE', true);
    }
    require_once __DIR__ . '/db.php';
}

function mazeEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function mazeValidPoweredUrl(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false
        && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
}

function mazeEnsureSiteSettings(PDO $pdo): void
{
    try {
        $columns = $pdo->query('SHOW COLUMNS FROM site_settings')->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        if ($e->getCode() !== '42S02') {
            throw $e;
        }
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS site_settings (
  id TINYINT UNSIGNED PRIMARY KEY,
  powered_by_name VARCHAR(150) NOT NULL DEFAULT '',
  powered_by_url VARCHAR(2048) NOT NULL DEFAULT '',
  powered_by_name_2 VARCHAR(150) NOT NULL DEFAULT '',
  powered_by_url_2 VARCHAR(2048) NOT NULL DEFAULT '',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL
        );
        return;
    }

    // Extend existing installations while preserving the first credit.
    $newColumns = [
        'powered_by_name_2' => "VARCHAR(150) NOT NULL DEFAULT ''",
        'powered_by_url_2' => "VARCHAR(2048) NOT NULL DEFAULT ''"
    ];
    foreach ($newColumns as $column => $definition) {
        if (in_array($column, $columns, true)) {
            continue;
        }
        try {
            $pdo->exec("ALTER TABLE site_settings ADD COLUMN $column $definition");
        } catch (PDOException $e) {
            // Another admin request may have added this column concurrently.
            if ((int) ($e->errorInfo[1] ?? 0) !== 1060) {
                throw $e;
            }
        }
    }
}

function mazeReadSiteSettings(?PDO $pdo): array
{
    $defaults = [
        'powered_by_name' => '', 'powered_by_url' => '',
        'powered_by_name_2' => '', 'powered_by_url_2' => ''
    ];
    if (!$pdo) {
        return $defaults;
    }
    try {
        $row = $pdo->query(
            'SELECT * FROM site_settings WHERE id = 1'
        )->fetch(PDO::FETCH_ASSOC);
        return array_replace($defaults, array_intersect_key($row ?: [], $defaults));
    } catch (PDOException $e) {
        // Existing databases may not have the new table until Branding Settings is opened.
        return $defaults;
    }
}

function mazePoweredByLink(): string
{
    global $pdo;
    static $branding = null;
    if ($branding === null) {
        $branding = mazeReadSiteSettings($pdo ?? null);
    }
    $links = [];
    foreach (['', '_2'] as $suffix) {
        $name = trim($branding['powered_by_name' . $suffix]);
        $url = trim($branding['powered_by_url' . $suffix]);
        if ($name === '' || !mazeValidPoweredUrl($url)) {
            continue;
        }
        $links[] = '<a class="powered-by-link" href="' . mazeEscape($url)
            . '" target="_blank" rel="noopener noreferrer"><strong>'
            . mazeEscape($name) . '</strong><span class="powered-by-arrow" aria-hidden="true">↗</span></a>';
    }
    return $links ? '<span class="powered-by"><span>Powered by</span> '
        . implode(' <span>and</span> ', $links) . '</span>' : '';
}
