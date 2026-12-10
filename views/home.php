<?php
$posts = $pdo->query("SELECT * FROM posts ORDER BY id DESC LIMIT 6")->fetchAll();
$userCount = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
include __DIR__ . '/../includes/header.php';
?>

<section class="hero">
    <div>
        <span class="hero-kicker">Editorial &amp; Community</span>
        <h1>Thoughtful stories on food, travel, and everyday balance.</h1>
        <p class="lead">
            Welcome to Wayfare&mdash;a curated space for seasonal recipes, slow-travel guides, and mindful nutrition shared by our growing community.
        </p>
        <div class="actions">
            <a href="/simple-routing/posts" class="btn btn-primary">Read the Journal &rarr;</a>
            <a href="/simple-routing/views/users" class="btn btn-secondary">Meet the Community (<?= $userCount ?>)</a>
        </div>
    </div>

    <div class="hero-media">
        <img src="/simple-routing/assets/images/hero.jpg" alt="Morning coffee, fresh fruit, notebook, and film camera on a sunlit wooden table">
    </div>
</section>

<section>
    <div class="section-header">
        <div>
            <h2 style="margin: 0;">Latest Stories</h2>
            <p class="section-sub">Fresh perspectives on nourishment, coastal escapes, and daily living.</p>
        </div>
        <a href="/simple-routing/posts" class="btn btn-secondary btn-sm">View All Stories &rarr;</a>
    </div>

    <div class="articles-grid">
        <?php foreach ($posts as $item): ?>
            <?php $imgUrl = getPostImageUrl($item['image'] ?? null); ?>
            <a href="/simple-routing/posts/<?= htmlspecialchars($item['slug']) ?>" class="article-card">
                <?php if ($imgUrl !== null): ?>
                    <div class="article-thumb">
                        <img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                    </div>
                <?php endif; ?>
                <div class="article-body">
                    <div class="article-meta">
                        <span class="badge badge-category"><?= htmlspecialchars($item['category']) ?></span>
                        <span class="article-date"><?= htmlspecialchars($item['published_date']) ?></span>
                    </div>
                    <h3 class="article-title"><?= htmlspecialchars($item['title']) ?></h3>
                    <p class="article-desc"><?= htmlspecialchars($item['description']) ?></p>
                    <span class="article-cta">Read story &rarr;</span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="community-banner">
    <div>
        <h2 style="margin: 0 0 4px;">Have a story or question to share?</h2>
        <p style="margin: 0; color: var(--text-muted); font-size: 14.5px;">
            Connect with our contributors or send a message directly to the editorial team.
        </p>
    </div>
    <div class="actions">
        <a href="/simple-routing/posts#write-story" class="btn btn-primary">Write a Story</a>
        <a href="/simple-routing/contact-form" class="btn btn-secondary">Contact Us</a>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
