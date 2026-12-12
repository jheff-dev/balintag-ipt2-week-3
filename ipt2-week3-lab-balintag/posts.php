<?php
require 'helper.php';

$userId = (int)($_GET['userId'] ?? 0);
if ($userId <= 0) {
    fail('No user selected.');
}

// Bonus: user's name
[$uStatus, $uBody] = api_request("https://jsonplaceholder.typicode.com/users/$userId");
$user = ($uStatus === 200) ? json_decode($uBody, true) : null;

[$status, $body] = api_request("https://jsonplaceholder.typicode.com/posts?userId=$userId");
if ($status !== 200) fail("Could not load posts (status $status).");
$posts = json_decode($body, true);

page_head('Posts' . ($user ? ' by ' . $user['name'] : ''));
?>
<?php if (!$posts): ?>
  <div class="error">This user has no posts.</div>
<?php else: ?>
  <div class="count"><?= count($posts) ?> posts</div>
  <?php foreach ($posts as $p): ?>
    <div class="post">
      <h3><?= h($p['title']) ?></h3>
      <p><?= h($p['body']) ?></p>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<a class="btn blue" href="users.php">Back to users</a>
<?php page_foot(); ?>