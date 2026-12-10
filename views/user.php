
<?php include __DIR__ . '/../includes/header.php'; ?>

<h1>User Management</h1>

<p>Welcome to the user management page.</p>

<?php
$users = [
    ['id' => 1, 'name' => 'Manin', 'role' => 'Admin'],
    ['id' => 2, 'name' => 'Daro', 'role' => 'User'],
    ['id' => 3, 'name' => 'Neath', 'role' => 'User']
];
?>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Role</th>
    </tr>

    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['role']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>
