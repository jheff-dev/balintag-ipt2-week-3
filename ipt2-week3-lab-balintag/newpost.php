<?php
require 'helper.php';

$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title'  => $_POST['title'] ?? '',
        'body'   => $_POST['body'] ?? '',
        'userId' => (int)($_POST['userId'] ?? 0),
    ];
    [$status, $body] = api_request('https://jsonplaceholder.typicode.com/posts', $data);

    if ($status === 201) {
        $result = '<div class="success">201 Created<pre>' . h($body) . '</pre></div>';
    } else {
        $result = '<div class="error">Could not create the post (status ' . (int)$status . ').</div>';
    }
}

page_head('New Post');
?>
<form method="post">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" required>

  <label for="body">Body</label>
  <textarea id="body" name="body" rows="5" required></textarea>

  <label for="userId">User</label>
  <select id="userId" name="userId">
    <?php for ($i = 1; $i <= 10; $i++): ?>
      <option value="<?= $i ?>">User <?= $i ?></option>
    <?php endfor; ?>
  </select>

  <div class="actions">
    <button type="submit" class="btn">Submit</button>
    <a class="btn blue" href="users.php">Back to users</a>
  </div>
</form>

<?= $result ?>
<?php page_foot(); ?>