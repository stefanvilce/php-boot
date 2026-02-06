<h1>Users</h1>

<ul>
<?php foreach ($users as $user): ?>
    <li><?= htmlspecialchars($user->getEmail()) ?></li>
<?php endforeach ?>
</ul>
