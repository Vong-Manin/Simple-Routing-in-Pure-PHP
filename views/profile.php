<?php include __DIR__ . '/../includes/header.php'; ?>

<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/simple-routing/">Home</a>
    <span class="breadcrumb-sep">/</span>
    <a href="/simple-routing/views/users">Community</a>
    <span class="breadcrumb-sep">/</span>
    <span class="breadcrumb-current"><?= htmlspecialchars($user['name']) ?></span>
</nav>

<section class="panel">
    <div class="profile-header">
        <span class="avatar avatar-lg" aria-hidden="true"><?= htmlspecialchars(getInitials($user['name'])) ?></span>
        <div>
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <h1 style="margin: 0;"><?= htmlspecialchars($user['name']) ?></h1>
                <span class="badge <?= $user['role'] === 'Admin' ? 'badge-admin' : '' ?>">
                    <?= htmlspecialchars($user['role'] === 'Admin' ? 'Editor / Admin' : 'Member') ?>
                </span>
            </div>
            <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 14.5px;">
                Wayfare Community Contributor
            </p>
        </div>
    </div>

    <div class="detail-list">
        <div class="detail-row">
            <span class="detail-label">Full Name</span>
            <span class="detail-value"><?= htmlspecialchars($user['name']) ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Email Address</span>
            <span class="detail-value"><?= htmlspecialchars($user['email']) ?></span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Role</span>
            <span class="detail-value"><?= htmlspecialchars($user['role'] === 'Admin' ? 'Editor / Admin' : 'Community Member') ?></span>
        </div>
    </div>

    <div class="post-nav" style="margin-top: 0;">
        <div>
            <?php if (!empty($prevUser)): ?>
                <a href="/simple-routing/users/<?= (int) $prevUser['id'] ?>" class="post-nav-card">
                    <span class="post-nav-dir">&larr; Previous Member</span>
                    <span class="post-nav-title"><?= htmlspecialchars($prevUser['name']) ?></span>
                </a>
            <?php endif; ?>
        </div>

        <div>
            <?php if (!empty($nextUser)): ?>
                <a href="/simple-routing/users/<?= (int) $nextUser['id'] ?>" class="post-nav-card align-right">
                    <span class="post-nav-dir">Next Member &rarr;</span>
                    <span class="post-nav-title"><?= htmlspecialchars($nextUser['name']) ?></span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
