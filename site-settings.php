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
        $pdo->query('SELECT id FROM site_settings LIMIT 1');
        return;
    } catch (PDOException $e) {
        if ($e->getCode() !== '42S02') {
            throw $e;
        }
    }
    // Only an existing installation that lacks this table needs the migration.
    $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS site_settings (
  id TINYINT UNSIGNED PRIMARY KEY,
  powered_by_name VARCHAR(150) NOT NULL DEFAULT '',
  powered_by_url VARCHAR(2048) NOT NULL DEFAULT '',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL
    );
}

function mazeReadSiteSettings(?PDO $pdo): array
{
    $defaults = ['powered_by_name' => '', 'powered_by_url' => ''];
    if (!$pdo) {
        return $defaults;
    }
    try {
        $row = $pdo->query(
            'SELECT powered_by_name, powered_by_url FROM site_settings WHERE id = 1'
        )->fetch();
        return $row ?: $defaults;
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
    $name = trim($branding['powered_by_name']);
    $url = trim($branding['powered_by_url']);
    if ($name === '' || !mazeValidPoweredUrl($url)) {
        return '';
    }
    return '<a class="powered-by" href="' . mazeEscape($url)
        . '" target="_blank" rel="noopener noreferrer"><span>Powered by</span> <strong>'
        . mazeEscape($name) . '</strong><span class="powered-by-arrow" aria-hidden="true">↗</span></a>';
}
