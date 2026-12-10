
<?php include __DIR__ . '/../includes/header.php'; ?>

<h1>User Profile</h1>

<p>User ID: <?= $userId ?></p>

<p>Name: <?= htmlspecialchars($user['name']) ?></p>

<p>Role: <?= htmlspecialchars($user['role']) ?></p>

<?php include __DIR__ . '/../includes/footer.php'; ?>
