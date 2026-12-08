<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>Contributions</h1>
<p class="subtitle">Record tithes, offerings, and pledges from members</p>

<?php if ($message): ?>
    <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if (empty($members)): ?>
    <div class="alert error">
        You need at least one Member before you can record a contribution.
        Go to <a href="members.php">Members</a> to add one.
    </div>
<?php else: ?>
<h2><?= $editRow ? 'Edit Contribution' : 'Record New Contribution' ?></h2>
<form class="form-box" method="post">
    <input type="hidden" name="contribution_id" value="<?= $editRow['contribution_id'] ?? '' ?>">
    <div class="form-row">
        <label>Member</label>
        <select name="member_id" required>
            <option value="">-- Select Member --</option>
            <?php foreach ($members as $m): ?>
                <option value="<?= $m['member_id'] ?>"
                    <?= (isset($editRow['member_id']) && (int)$editRow['member_id'] === (int)$m['member_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($m['last_name'] . ', ' . $m['first_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-row">
        <label>Amount (GHS)</label>
        <input type="number" step="0.01" min="0.01" name="amount" required
               value="<?= htmlspecialchars($editRow['amount'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Date</label>
        <input type="date" name="contribution_date" required
               value="<?= htmlspecialchars($editRow['contribution_date'] ?? date('Y-m-d')) ?>">
    </div>
    <div class="form-row">
        <label>Type</label>
        <select name="contribution_type" required>
            <option value="">-- Select --</option>
            <?php foreach ($contribTypes as $t): ?>
                <option value="<?= $t ?>" <?= (($editRow['contribution_type'] ?? '') === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <?php if (!$editRow): ?>
    <div class="form-row">
        <label><input type="checkbox" name="send_receipt" value="1" checked> Send SMS receipt to member</label>
    </div>
    <?php endif; ?>
    <button type="submit" class="btn gold"><?= $editRow ? 'Update Contribution' : 'Save Contribution' ?></button>
    <?php if ($editRow): ?>
        <a href="contributions.php" class="btn">Cancel</a>
    <?php endif; ?>
</form>
<?php endif; ?>

<div class="toolbar section-block">
    <h2 class="section-heading">Contribution Records</h2>
    <form class="search-box" method="get">
        <input type="text" name="q" placeholder="Search by member name" value="<?= htmlspecialchars($search) ?>">
        <select name="type">
            <option value="">All Types</option>
            <?php foreach ($contribTypes as $t): ?>
                <option value="<?= $t ?>" <?= ($typeFilter === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn small">Filter</button>
    </form>
</div>

<?php if (empty($contributions)): ?>
    <p class="empty-msg">No contribution records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Member</th><th>Amount (GHS)</th><th>Date</th><th>Type</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($contributions as $c): ?>
            <tr>
                <td><?= $c['contribution_id'] ?></td>
                <td><?= htmlspecialchars($c['last_name'] . ', ' . $c['first_name']) ?></td>
                <td><?= number_format((float) $c['amount'], 2) ?></td>
                <td><?= htmlspecialchars($c['contribution_date']) ?></td>
                <td><?= htmlspecialchars($c['contribution_type']) ?></td>
                <td class="actions">
                    <a href="contributions.php?edit=<?= $c['contribution_id'] ?>">Edit</a>
                    <a href="contributions.php?delete=<?= $c['contribution_id'] ?>"
                       onclick="return confirm('Delete this contribution record?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="cell-strong-right">Total Shown:</td>
                <td class="cell-strong">GHS <?= number_format($totalShown, 2) ?></td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
