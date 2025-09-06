<?php
require_once "inc/db.php";

// Fetch reports
$stmt = $pdo->query("SELECT * FROM reports ORDER BY created_at DESC");
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Anonymous Reports</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f5f6fa; }
    .report-card { border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,.1); }
    .report-card h5 { font-weight: bold; }
    .meta { font-size: 0.85rem; color: #888; }
    .comment-box { margin-top: 15px; }
  </style>
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-center">🕵️  Reports</h2>
  <div class="row">
    <?php foreach ($reports as $report): ?>
      <div class="col-md-6 mb-4">
        <div class="card report-card p-3">
          <h5><?= htmlspecialchars($report['subject']) ?></h5>
          <p><?= nl2br(htmlspecialchars($report['description'])) ?></p>
          <p class="meta">Reported by <strong>Anonymous</strong> • <?= date("M d, Y", strtotime($report['created_at'])) ?></p>

          <!-- Evidence -->
          <?php
            $stmt2 = $pdo->prepare("SELECT * FROM evidence WHERE report_id = ?");
            $stmt2->execute([$report['id']]);
            $evidences = $stmt2->fetchAll(PDO::FETCH_ASSOC);
          ?>
          <?php if ($evidences): ?>
            <div class="mt-2">
              <strong>Evidence:</strong><br>
              <?php foreach ($evidences as $ev): ?>
                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $ev['file_path'])): ?>
                  <img src="<?= $ev['file_path'] ?>" class="img-fluid rounded mt-2" style="max-height:150px;">
                <?php else: ?>
                  <a href="<?= $ev['file_path'] ?>" target="_blank">📄 View File</a><br>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <!-- Like Button -->
          <div class="mt-3">
            <form method="post" action="view_reports.php" class="d-inline">
              <input type="hidden" name="report_id" value="<?= $report['id'] ?>">
              <button type="submit" class="btn btn-sm btn-outline-primary">👍 Like</button>
            </form>
          </div>

          <!-- Comments -->
          <div class="comment-box">
            <h6 class="mt-3">Comments</h6>
            <?php
              $stmt3 = $pdo->prepare("SELECT * FROM comments WHERE report_id = ? ORDER BY created_at DESC");
              $stmt3->execute([$report['id']]);
              $comments = $stmt3->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php if ($comments): ?>
              <ul class="list-unstyled">
                <?php foreach ($comments as $c): ?>
                  <li class="border-bottom py-1">
                    <strong>Anonymous:</strong> <?= htmlspecialchars($c['comment']) ?>
                    <small class="text-muted d-block"><?= date("M d, Y H:i", strtotime($c['created_at'])) ?></small>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p class="text-muted">No comments yet.</p>
            <?php endif; ?>

            <!-- Comment Form -->
            <form method="post" action="comment.php" class="mt-2">
              <input type="hidden" name="report_id" value="<?= $report['id'] ?>">
              <div class="input-group">
                <input type="text" name="comment_text" class="form-control" placeholder="Write a comment..." required>
                <button class="btn btn-success">Post</button>
              </div>
            </form>
          </div>

        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
