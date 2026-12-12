<?php
require 'helper.php';
[$status, $body] = api_request('https://jsonplaceholder.typicode.com/users');
if ($status !== 200) die("Could not load users (status $status).");
$users = json_decode($body, true);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>User Directory</title>
<style>
* { box-sizing: border-box; }

body {
  margin: 0;
  padding: 40px 20px;
  font-family: "Segoe UI", Arial, sans-serif;
  background: linear-gradient(135deg, #1e3c72, #2a5298, #6a11cb);
  min-height: 100vh;
}

.container {
  max-width: 1000px;
  margin: 0 auto;
  background: #ffffff;
  border-radius: 20px;
  padding: 30px;
  box-shadow:
    0 1px 0 #ccc,
    0 5px 0 #bbb,
    0 10px 0 #aaa,
    0 30px 50px rgba(0, 0, 0, 0.5);
}

h1 {
  margin: 0 0 15px;
  font-size: 42px;
  color: #2a5298;
  text-shadow:
    1px 1px 0 #1e3c72,
    2px 2px 0 #1e3c72,
    3px 3px 0 #1e3c72,
    4px 4px 8px rgba(0, 0, 0, 0.4);
}

.count {
  display: inline-block;
  padding: 6px 16px;
  margin-bottom: 20px;
  background: #eef3ff;
  color: #2a5298;
  font-weight: bold;
  border-radius: 20px;
  box-shadow: inset 2px 2px 5px rgba(0,0,0,0.15), inset -2px -2px 5px #fff;
}

.btn {
  display: inline-block;
  padding: 12px 24px;
  margin-bottom: 20px;
  background: #ff7b00;
  color: #fff;
  font-weight: bold;
  text-decoration: none;
  border-radius: 10px;
  box-shadow: 0 6px 0 #b35500, 0 10px 15px rgba(0, 0, 0, 0.35);
  transition: all 0.15s;
}
.btn:hover { transform: translateY(-2px); box-shadow: 0 8px 0 #b35500, 0 14px 18px rgba(0,0,0,0.35); }
.btn:active { transform: translateY(5px); box-shadow: 0 1px 0 #b35500, 0 3px 6px rgba(0,0,0,0.35); }

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 10px;
}
th {
  padding: 14px;
  background: linear-gradient(#3a6fd8, #2a5298);
  color: #fff;
  text-align: left;
  text-shadow: 1px 1px 2px rgba(0,0,0,0.4);
}
th:first-child { border-radius: 12px 0 0 12px; }
th:last-child  { border-radius: 0 12px 12px 0; }

td {
  padding: 14px;
  background: #f7f9ff;
  transition: background 0.2s;
}
tr.row td:first-child { border-radius: 12px 0 0 12px; }
tr.row td:last-child  { border-radius: 0 12px 12px 0; }
tr.row {
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  transition: transform 0.2s, box-shadow 0.2s;
}
tr.row:hover {
  transform: translateY(-4px) scale(1.01);
  box-shadow: 0 12px 20px rgba(0, 0, 0, 0.35);
}
tr.row:hover td { background: #e3ecff; }

td a { color: #2a5298; font-weight: bold; text-decoration: none; }
td a:hover { color: #ff7b00; text-decoration: underline; }
</style>
</head>
<body>
  <div class="container">
    <h1>User Directory</h1>
    <div class="count"><?= count($users) ?> users</div>
    <br>
    <a class="btn" href="newpost.php">New post</a>

    <table>
      <tr><th>Name</th><th>Email</th><th>City</th><th>Company</th></tr>
      <?php foreach ($users as $u): ?>
      <tr class="row">
        <td><a href="posts.php?userId=<?= (int)$u['id'] ?>"><?= h($u['name']) ?></a></td>
        <td><?= h($u['email']) ?></td>
        <td><?= h($u['address']['city']) ?></td>
        <td><?= h($u['company']['name']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>