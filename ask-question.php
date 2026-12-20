<?php
// ask-question.php – Ask a Question (DB-driven, dark theme)

require __DIR__ . '/db.php';

function esc($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }

// Load sections
function get_section($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM ask_sections WHERE slug = :slug AND is_active = 1");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['title' => '', 'content' => ''];
}

$hero      = get_section($pdo, 'hero');
$formIntro = get_section($pdo, 'form_intro');

$successMsg = '';
$errorMsg   = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $question = trim($_POST['question'] ?? '');

    if ($question === '') {
        $errorMsg = 'Please enter your question.';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO ask_questions (name, question)
            VALUES (:n, :q)
        ");
        $stmt->execute([
            ':n' => $name !== '' ? $name : null,
            ':q' => $question,
        ]);
        $successMsg = 'Thank you. Your question has been received.';
    }
}

// Load FAQs
$faqStmt = $pdo->query("
    SELECT * FROM ask_faqs
    WHERE is_active = 1
    ORDER BY display_order ASC, created_at DESC
");
$faqs = $faqStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/jpeg" href="maze.jpg">
  <meta charset="UTF-8">
  <title>Ask a Question | Muadh Al Zadjali Engineering &amp; Cont. Enterprises</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="ask-question.css">
  <link rel="stylesheet" href="site.css">
</head>
<body>
<div class="bg-layer" id="bgLayer"></div>
<div class="slant-lines" id="slantLines"></div>

<?php require __DIR__ . '/site-header.php'; ?>

<main>
  <section class="page-hero reveal-on-load reveal-delay-2">
    <div class="page-hero-inner">
      <span class="tag-label">Ask a Question</span>
      <h1><?php echo esc($hero['title'] ?: 'Have a question about our services or a project?'); ?></h1>
      <p><?php echo esc($hero['content'] ?: 'Our team is ready to help. Submit your question and we will review it as soon as possible.'); ?></p>
    </div>
  </section>

  <section class="ask-wrap reveal-on-load reveal-delay-3">
    <article class="ask-form-card">
      <h2><?php echo esc($formIntro['title'] ?: 'Submit Your Question'); ?></h2>
      <p><?php echo esc($formIntro['content'] ?: 'Use this form to ask about construction methods, timelines, pricing models, or any aspect of working with us.'); ?></p>

      <?php if ($successMsg): ?>
        <div class="status-message status-success"><?php echo esc($successMsg); ?></div>
      <?php elseif ($errorMsg): ?>
        <div class="status-message status-error"><?php echo esc($errorMsg); ?></div>
      <?php endif; ?>

      <form method="post" action="ask-question.php">
        <div class="field">
          <label for="aq-name">Name</label>
          <input
            type="text"
            id="aq-name"
            name="name"
            value="<?php echo esc($_POST['name'] ?? ''); ?>"
            placeholder="Your name (optional)"
          >
        </div>
        <div class="field">
          <label for="aq-question">Your Question *</label>
          <textarea
            id="aq-question"
            name="question"
            required
            placeholder="What would you like to know about our construction services?"
          ><?php echo esc($_POST['question'] ?? ''); ?></textarea>
        </div>
        <button type="submit" class="btn-primary">Submit Question</button>
      </form>
    </article>

    <aside class="faq-card">
      <h2>Frequently Asked Questions</h2>

      <?php if ($faqs): ?>
        <?php foreach ($faqs as $f): ?>
          <div class="faq-item">
            <div class="faq-q"><?php echo esc($f['question_text']); ?></div>
            <div class="faq-a"><?php echo nl2br(esc($f['answer_text'])); ?></div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-small">No FAQs have been published yet.</p>
      <?php endif; ?>
    </aside>
  </section>
</main>

<footer>
  <div class="footer-inner">
    <div class="footer-copy">
      © 2026 Muadh Al Zadjali Engineering &amp; Cont. Enterprises. All rights reserved.
    </div>
  </div>
  <div class="footer-credit"><?= mazePoweredByLink() ?></div>
</footer>

<script src="ask-question.js" defer></script>
<script src="site.js" defer></script>
</body>
</html>
