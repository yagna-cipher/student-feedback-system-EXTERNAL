<?php
require_once __DIR__ . '/config.php';
$stmt = $pdo->query("SELECT id, student_name, email, subject, rating, comments, created_at FROM feedback ORDER BY created_at DESC");
$feedbacks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Feedback System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <div><span class="brand-mark">SF</span><span class="brand">Student Feedback</span></div>
    <span class="top-note">Your voice helps us improve</span>
  </header>
  <main class="container">
    <section class="intro">
      <p class="eyebrow">STUDENT EXPERIENCE</p>
      <h1>Share your feedback.</h1>
      <p>Tell us what is working well and where we can do better.</p>
    </section>

    <section class="panel form-panel">
      <div class="section-heading">
        <div><h2 id="formTitle">Submit feedback</h2><p>All fields marked * are required.</p></div>
        <span class="step">01 / FEEDBACK</span>
      </div>
      <form id="feedbackForm" novalidate>
        <input type="hidden" id="feedbackId" name="id">
        <div class="form-grid">
          <label>Student name *<input type="text" id="student_name" name="student_name" maxlength="100" placeholder="Enter your full name" required></label>
          <label>Email address *<input type="email" id="email" name="email" maxlength="150" placeholder="name@example.com" required></label>
          <label class="full">Subject / course *<input type="text" id="subject" name="subject" maxlength="150" placeholder="e.g. Web Technology" required></label>
          <fieldset class="full rating-field"><legend>How would you rate your experience? *</legend>
            <div class="rating-options">
              <label><input type="radio" name="rating" value="1"><span>1</span><small>Poor</small></label>
              <label><input type="radio" name="rating" value="2"><span>2</span><small>Fair</small></label>
              <label><input type="radio" name="rating" value="3"><span>3</span><small>Good</small></label>
              <label><input type="radio" name="rating" value="4"><span>4</span><small>Very good</small></label>
              <label><input type="radio" name="rating" value="5"><span>5</span><small>Excellent</small></label>
            </div>
          </fieldset>
          <label class="full">Comments *<textarea id="comments" name="comments" rows="4" maxlength="1000" placeholder="Write your feedback here..." required></textarea><small class="hint">Maximum 1000 characters.</small></label>
        </div>
        <div class="form-actions"><button class="btn primary" type="submit" id="submitBtn">Submit feedback <span>→</span></button><button class="btn ghost hidden" type="button" id="cancelEdit">Cancel edit</button><span id="message" role="status"></span></div>
      </form>
    </section>

    <section class="feedback-section">
      <div class="list-heading"><div><p class="eyebrow">COMMUNITY VOICES</p><h2>Recent feedback</h2></div><span class="count"><?php echo count($feedbacks); ?> entries</span></div>
      <div id="feedbackList" class="feedback-list">
        <?php foreach ($feedbacks as $item): ?>
          <article class="feedback-card" data-id="<?php echo (int)$item['id']; ?>">
            <div class="card-top"><div><h3><?php echo htmlspecialchars($item['student_name']); ?></h3><p><?php echo htmlspecialchars($item['email']); ?> · <?php echo htmlspecialchars($item['subject']); ?></p></div><span class="rating"><?php echo str_repeat('★', (int)$item['rating']) . str_repeat('☆', 5-(int)$item['rating']); ?></span></div>
            <p class="comment"><?php echo nl2br(htmlspecialchars($item['comments'])); ?></p>
            <div class="card-bottom"><small><?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($item['created_at']))); ?></small><div><button class="text-btn edit-btn" type="button">Edit</button><button class="text-btn delete-btn" type="button">Delete</button></div></div>
          </article>
        <?php endforeach; ?>
        <?php if (!$feedbacks): ?><div class="empty-state">No feedback yet. Be the first to share your thoughts.</div><?php endif; ?>
      </div>
    </section>
  </main>
  <footer>Student Feedback System <span>·</span> Built with HTML, CSS, JavaScript, PHP & MySQL</footer>
  <script src="script.js"></script>
</body>
</html>