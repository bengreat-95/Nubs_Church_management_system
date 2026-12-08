<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>Departments</h1>
<p class="subtitle">Manage church departments / units</p>

<?php if ($message): ?>
    <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<h2><?= $editRow ? 'Edit Department' : 'Add New Department' ?></h2>
<form class="form-box" method="post">
    <input type="hidden" name="department_id" value="<?= $editRow['department_id'] ?? '' ?>">
    <div class="form-row">
        <label>Department Name</label>
        <input type="text" name="department_name" required maxlength="40"
               value="<?= htmlspecialchars($editRow['department_name'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Leader Name</label>
        <input type="text" name="leader_name" required maxlength="50"
               value="<?= htmlspecialchars($editRow['leader_name'] ?? '') ?>">
    </div>
    <button type="submit" class="btn gold"><?= $editRow ? 'Update Department' : 'Add Department' ?></button>
    <?php if ($editRow): ?>
        <a href="departments.php" class="btn">Cancel</a>
    <?php endif; ?>
</form>

<div class="toolbar section-block">
    <h2 class="section-heading">All Departments</h2>
    <form class="search-box" method="get">
        <input type="text" name="q" placeholder="Search by name or leader" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn small">Search</button>
    </form>
</div>

<?php if (empty($departments)): ?>
    <p class="empty-msg">No departments yet. Use the form above to add the first one.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Department Name</th><th>Leader</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($departments as $d): ?>
            <tr>
                <td><?= $d['department_id'] ?></td>
                <td><?= htmlspecialchars($d['department_name']) ?></td>
                <td><?= htmlspecialchars($d['leader_name']) ?></td>
                <td class="actions">
                    <a href="departments.php?edit=<?= $d['department_id'] ?>">Edit</a>
                    <a href="departments.php?delete=<?= $d['department_id'] ?>"
                       onclick="return confirm('Delete this department? Members in it will be unassigned.');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
