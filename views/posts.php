<?php
$search = trim($search ?? ($_GET['search'] ?? ''));
$categoryFilter = trim($categoryFilter ?? ($_GET['category'] ?? 'all'));

$allPosts = $pdo->query("SELECT * FROM posts ORDER BY id DESC")->fetchAll();
$categories = array_unique(array_map(fn($p) => $p['category'], $allPosts));

$filteredPosts = array_filter($allPosts, function ($item) use ($search, $categoryFilter) {
    $matchesCategory = ($categoryFilter === 'all' || strcasecmp($item['category'], $categoryFilter) === 0);
    $matchesSearch = ($search === '' ||
        stripos($item['title'], $search) !== false ||
        stripos($item['description'], $search) !== false ||
        stripos($item['category'], $search) !== false);
    return $matchesCategory && $matchesSearch;
});

$buildPostFilterUrl = function (string $cat, string $q): string {
    $url = '/simple-routing/posts';
    if ($cat !== '' && strtolower($cat) !== 'all') {
        $url .= '/category/' . rawurlencode(strtolower($cat));
    }
    if ($q !== '') {
        $url .= '/search/' . encodeSearchSegment($q);
    }
    return $url;
};

include __DIR__ . '/../includes/header.php';
?>

<section class="panel">
    <h1>The Journal</h1>
    <p class="lead">Browse stories across lifestyle, travel, and nutrition&mdash;or publish whatever you want below.</p>

    <div class="toolbar">
        <div class="filter-tabs">
            <a href="<?= htmlspecialchars($buildPostFilterUrl('all', $search)) ?>"
               class="<?= strcasecmp($categoryFilter, 'all') === 0 ? 'active' : '' ?>">All (<?= count($allPosts) ?>)</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= htmlspecialchars($buildPostFilterUrl($cat, $search)) ?>"
                   class="<?= strcasecmp($categoryFilter, $cat) === 0 ? 'active' : '' ?>"><?= htmlspecialchars($cat) ?></a>
            <?php endforeach; ?>
        </div>

        <form action="/simple-routing/posts/search" method="POST" class="search-form">
            <input type="hidden" name="category" value="<?= htmlspecialchars($categoryFilter) ?>">
            <div class="search-input-wrap">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search stories...">
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            <?php if ($search !== ''): ?>
                <a href="<?= htmlspecialchars($buildPostFilterUrl($categoryFilter, '')) ?>" class="btn btn-secondary btn-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($filteredPosts)): ?>
        <div class="empty-state">
            No stories matched your search. Try another keyword or clear the filter.
        </div>
    <?php else: ?>
        <div class="articles-grid" style="margin-bottom: 0;">
            <?php foreach ($filteredPosts as $item): ?>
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
    <?php endif; ?>
</section>

<section class="panel" id="write-story">
    <h2>Publish a New Story</h2>
    <p class="lead" style="margin-bottom: 18px;">
        Write whatever you want&mdash;adding a cover photo is completely optional.
    </p>

    <form action="/simple-routing/posts" method="POST" enctype="multipart/form-data">
        <div class="grid-2">
            <div class="form-group">
                <label for="title">Story Title</label>
                <input type="text" id="title" name="title" placeholder="e.g. Morning Markets in Phnom Penh" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" placeholder="e.g. Lifestyle, Travel, Notes" value="Lifestyle">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label for="image_file">Upload Photo (Optional)</label>
                <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif">
            </div>
            <div class="form-group">
                <label for="image">Or Choose Gallery Photo (Optional)</label>
                <select id="image" name="image">
                    <option value="">No cover photo (Text only)</option>
                    <option value="good-food.jpg">Artisanal Meal Bowl (Food &amp; Lifestyle)</option>
                    <option value="travel-guide.jpg">Coastal Cliffside Trail (Travel)</option>
                    <option value="healthy-food.jpg">Fresh Organic Produce (Nutrition)</option>
                    <option value="hero.jpg">Morning Desk &amp; Coffee (Editorial)</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Story Content</label>
            <textarea id="description" name="description" placeholder="Write whatever you'd like to share..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Publish Story &rarr;</button>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
