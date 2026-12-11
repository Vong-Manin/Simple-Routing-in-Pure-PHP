<?php
$allUsers = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();
$filter = trim($filter ?? ($_GET['filter'] ?? 'all'));
$search = trim($search ?? ($_GET['search'] ?? ''));

$adminCount = count(array_filter($allUsers, fn($u) => strcasecmp($u['role'], 'Admin') === 0));
$memberCount = count($allUsers) - $adminCount;

$filteredUsers = array_filter($allUsers, function ($u) use ($filter, $search) {
    $matchesRole = ($filter === 'all' || strcasecmp($u['role'], $filter) === 0);
    $matchesSearch = ($search === '' ||
        stripos($u['name'], $search) !== false ||
        stripos($u['email'], $search) !== false);
    return $matchesRole && $matchesSearch;
});

$buildUserFilterUrl = function (string $role, string $q): string {
    $url = '/simple-routing/views/users';
    if ($role !== '' && strtolower($role) !== 'all') {
        $url .= '/' . rawurlencode(strtolower($role));
    }
    if ($q !== '') {
        $url .= '/search/' . encodeSearchSegment($q);
    }
    return $url;
};

include __DIR__ . '/../includes/header.php';
?>

<section class="panel">
    <h1>Our Community</h1>
    <p class="lead">Meet the editors and contributors behind Wayfare, or add a new member below.</p>

    <div class="toolbar">
        <div class="filter-tabs">
            <a href="<?= htmlspecialchars($buildUserFilterUrl('all', $search)) ?>"
               class="<?= strcasecmp($filter, 'all') === 0 ? 'active' : '' ?>">All (<?= count($allUsers) ?>)</a>
            <a href="<?= htmlspecialchars($buildUserFilterUrl('admin', $search)) ?>"
               class="<?= strcasecmp($filter, 'Admin') === 0 ? 'active' : '' ?>">Admins (<?= $adminCount ?>)</a>
            <a href="<?= htmlspecialchars($buildUserFilterUrl('user', $search)) ?>"
               class="<?= strcasecmp($filter, 'User') === 0 ? 'active' : '' ?>">Members (<?= $memberCount ?>)</a>
        </div>

        <form action="/simple-routing/views/users/search" method="POST" class="search-form">
            <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
            <div class="search-input-wrap">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search members...">
            </div>
            <button type="submit" class="btn btn-secondary btn-sm">Search</button>
            <?php if ($search !== ''): ?>
                <a href="<?= htmlspecialchars($buildUserFilterUrl($filter, '')) ?>" class="btn btn-secondary btn-sm">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (empty($filteredUsers)): ?>
        <div class="empty-state">No community members matched your filter.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filteredUsers as $u): ?>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <span class="avatar" aria-hidden="true"><?= htmlspecialchars(getInitials($u['name'])) ?></span>
                                    <div>
                                        <span class="user-cell-name"><?= htmlspecialchars($u['name']) ?></span>
                                        <span class="user-cell-email"><?= htmlspecialchars($u['email']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $u['role'] === 'Admin' ? 'badge-admin' : '' ?>">
                                    <?= htmlspecialchars($u['role'] === 'Admin' ? 'Editor / Admin' : 'Member') ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="/simple-routing/users/<?= (int) $u['id'] ?>" class="btn btn-secondary btn-sm">
                                        View Profile &rarr;
                                    </a>
                                    <form action="/simple-routing/views/users/delete" method="POST" style="margin: 0;" onsubmit="return confirm('Remove <?= htmlspecialchars($u['name'], ENT_QUOTES) ?> from the community?');">
                                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="panel">
    <h2>Add a Community Member</h2>
    <p class="lead" style="margin-bottom: 18px;">New members are saved permanently in the database.</p>
    <form action="/simple-routing/views/users" method="POST" class="form-row">
        <div>
            <label for="user-name">Full Name</label>
            <input type="text" id="user-name" name="name" placeholder="e.g. Sokha" required>
        </div>
        <div>
            <label for="user-email">Email Address</label>
            <input type="email" id="user-email" name="email" placeholder="sokha@example.com" required>
        </div>
        <div>
            <label for="user-role">Role</label>
            <select id="user-role" name="role">
                <option value="User">Member</option>
                <option value="Admin">Editor / Admin</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">+ Add Member</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
