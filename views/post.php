
<?php include __DIR__ . '/../includes/header.php'; ?>

<h1><?= htmlspecialchars($post['title']) ?></h1>

<p>
    <?= htmlspecialchars($post['description']) ?>
</p>

<p>
    Post ID: <?= htmlspecialchars((string) $post['id']) ?>
</p>

<a href="/simple-routing/">Back to Home</a>

<?php include __DIR__ . '/../includes/footer.php'; ?>
