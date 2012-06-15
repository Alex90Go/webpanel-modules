<?php
/**
 * Dashboard: quick stats for the panel home.
 * Loaded by lib/Panel.php as ?module=dashboard.
 */
$users  = Database::fetchOne('SELECT COUNT(*) AS c FROM users')['c'];
$logins = Database::fetch(
    'SELECT u.login, l.ts FROM logins l
     JOIN users u ON u.id = l.user_id
     ORDER BY l.ts DESC LIMIT 10');
?>
<h1>dashboard</h1>
<p>users: <?= (int)$users ?></p>
<h2>last logins</h2>
<table border="1">
  <?php foreach ($logins as $l): ?>
    <tr><td><?= htmlspecialchars($l['login']) ?></td>
        <td><?= date('Y-m-d H:i', $l['ts']) ?></td></tr>
  <?php endforeach; ?>
</table>
