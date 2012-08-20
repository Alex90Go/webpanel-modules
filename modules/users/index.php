<?php
/**
 * Users module: list + create.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = Validate::all($_POST, array(
        'login' => array('required'),
        'email' => array('required', 'email'),
    ));
    if (!$errors) {
        Database::run(
            'INSERT INTO users (login, email) VALUES (?, ?)',
            array($_POST['login'], $_POST['email']));
        header('Location: ?module=users');
        exit;
    }
}
$rows = Database::fetch(
    'SELECT id, login, email, created_at FROM users ORDER BY id');
?>
<h1>users</h1>
<table border="1">
  <tr><th>login</th><th>email</th><th>since</th></tr>
  <?php foreach ($rows as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['login']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><?= date('Y-m-d', $u['created_at']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<form method="post">
  <input name="login" placeholder="login">
  <input name="email" placeholder="email">
  <button>add user</button>
</form>
