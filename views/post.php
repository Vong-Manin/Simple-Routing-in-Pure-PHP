<?php include __DIR__ . '/../includes/header.php'; ?>
<?php $imgUrl = getPostImageUrl($post['image'] ?? null); ?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/simple-routing/">Home</a>
    <span class="breadcrumb-sep">/</span>
    <a href="/simple-routing/posts">Journal</a>
    <span class="breadcrumb-sep">/</span>
    <span class="breadcrumb-current"><?= htmlspecialchars($post['title']) ?></span>
</nav>

<article class="panel">
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
        <span class="badge badge-category"><?= htmlspecialchars($post['category']) ?></span>
        <span class="article-date"><?= htmlspecialchars($post['published_date']) ?></span>
    </div>

    <h1><?= htmlspecialchars($post['title']) ?></h1>

    <?php if ($imgUrl !== null): ?>
        <img class="article-hero-img" src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
    <?php endif; ?>

    <p style="font-size: 16.5px; line-height: 1.8; color: var(--text); margin: 16px 0 0;">
        <?= nl2br(htmlspecialchars($post['description'])) ?>
    </p>

    <div class="post-nav">
        <div>
            <?php if (!empty($prevPost)): ?>
                <a href="/simple-routing/posts/<?= htmlspecialchars($prevPost['slug']) ?>" class="post-nav-card">
                    <span class="post-nav-dir">&larr; Previous Story</span>
                    <span class="post-nav-title"><?= htmlspecialchars($prevPost['title']) ?></span>
                </a>
            <?php endif; ?>
        </div>

        <div>
            <?php if (!empty($nextPost)): ?>
                <a href="/simple-routing/posts/<?= htmlspecialchars($nextPost['slug']) ?>" class="post-nav-card align-right">
                    <span class="post-nav-dir">Next Story &rarr;</span>
                    <span class="post-nav-title"><?= htmlspecialchars($nextPost['title']) ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</article>

<?php include __DIR__ . '/../includes/footer.php'; ?>
