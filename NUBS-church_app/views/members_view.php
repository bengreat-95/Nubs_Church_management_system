<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>Members</h1>
<p class="subtitle">Manage church member records</p>

<?php if ($message): ?>
    <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<h2><?= $editRow ? 'Edit Member' : 'Add New Member' ?></h2>
<form class="form-box" method="post">
    <input type="hidden" name="member_id" value="<?= $editRow['member_id'] ?? '' ?>">

    <div class="form-row">
        <label>First Name</label>
        <input type="text" name="first_name" required maxlength="30"
               value="<?= htmlspecialchars($editRow['first_name'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Last Name</label>
        <input type="text" name="last_name" required maxlength="30"
               value="<?= htmlspecialchars($editRow['last_name'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Gender</label>
        <select name="gender" required>
            <option value="">-- Select --</option>
            <option value="M" <?= (($editRow['gender'] ?? '') === 'M') ? 'selected' : '' ?>>Male</option>
            <option value="F" <?= (($editRow['gender'] ?? '') === 'F') ? 'selected' : '' ?>>Female</option>
        </select>
    </div>
    <div class="form-row">
        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" required
               value="<?= htmlspecialchars($editRow['date_of_birth'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Phone Number</label>
        <input type="text" name="phone_number" maxlength="15"
               value="<?= htmlspecialchars($editRow['phone_number'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Address</label>
        <input type="text" name="address" maxlength="100"
               value="<?= htmlspecialchars($editRow['address'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Join Date</label>
        <input type="date" name="join_date" required
               value="<?= htmlspecialchars($editRow['join_date'] ?? date('Y-m-d')) ?>">
    </div>
    <div class="form-row">
        <label>Department</label>
        <select name="department_id">
            <option value="">-- None --</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?= $d['department_id'] ?>"
                    <?= (isset($editRow['department_id']) && (int)$editRow['department_id'] === (int)$d['department_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['department_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (empty($departments)): ?>
            <small class="text-muted">No departments yet — add one on the Departments page first (optional).</small>
        <?php endif; ?>
    </div>

    <button type="submit" class="btn gold"><?= $editRow ? 'Update Member' : 'Add Member' ?></button>
    <?php if ($editRow): ?>
        <a href="members.php" class="btn">Cancel</a>
    <?php endif; ?>
</form>

<div class="toolbar section-block">
    <h2 class="section-heading">All Members</h2>
    <form class="search-box" method="get">
        <input type="text" name="q" placeholder="Search by name or phone" value="<?= htmlspecialchars($search) ?>">
        <select name="dept">
            <option value="">All Departments</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?= $d['department_id'] ?>" <?= ($deptFilter == $d['department_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['department_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn small">Filter</button>
    </form>
</div>

<?php if (empty($members)): ?>
    <p class="empty-msg">No members yet. Use the form above to add the first one.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>First Name</th><th>Last Name</th><th>Gender</th>
                <th>Phone</th><th>Department</th><th>Join Date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($members as $m): ?>
            <tr>
                <td><?= $m['member_id'] ?></td>
                <td><?= htmlspecialchars($m['first_name']) ?></td>
                <td><?= htmlspecialchars($m['last_name']) ?></td>
                <td><?= $m['gender'] === 'M' ? 'Male' : 'Female' ?></td>
                <td><?= htmlspecialchars($m['phone_number'] ?? '—') ?></td>
                <td><?= htmlspecialchars($m['department_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars($m['join_date']) ?></td>
                <td class="actions">
                    <a href="members.php?edit=<?= $m['member_id'] ?>">Edit</a>
                    <a href="members.php?delete=<?= $m['member_id'] ?>"
                       onclick="return confirm('Delete this member? Their attendance and contribution records will also be removed.');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
