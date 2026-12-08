<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>Attendance</h1>
<p class="subtitle">Record which members attended each event</p>

<?php if ($message): ?>
    <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if (empty($members) || empty($events)): ?>
    <div class="alert error">
        You need at least one Member and one Event before you can record attendance.
        <?php if (empty($members)): ?>Go to <a href="members.php">Members</a> to add one.<?php endif; ?>
        <?php if (empty($events)): ?> Go to <a href="events.php">Events</a> to add one.<?php endif; ?>
    </div>
<?php else: ?>
<h2><?= $editRow ? 'Edit Attendance Record' : 'Record Attendance' ?></h2>
<form class="form-box" method="post">
    <input type="hidden" name="attendance_id" value="<?= $editRow['attendance_id'] ?? '' ?>">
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
        <label>Event</label>
        <select name="event_id" required>
            <option value="">-- Select Event --</option>
            <?php foreach ($events as $e): ?>
                <option value="<?= $e['event_id'] ?>"
                    <?= (isset($editRow['event_id']) && (int)$editRow['event_id'] === (int)$e['event_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($e['event_name'] . ' (' . $e['event_date'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-row">
        <label>Status</label>
        <select name="status" required>
            <option value="">-- Select --</option>
            <option value="Present" <?= (($editRow['status'] ?? '') === 'Present') ? 'selected' : '' ?>>Present</option>
            <option value="Absent" <?= (($editRow['status'] ?? '') === 'Absent') ? 'selected' : '' ?>>Absent</option>
        </select>
    </div>
    <button type="submit" class="btn gold"><?= $editRow ? 'Update Record' : 'Save Attendance' ?></button>
    <?php if ($editRow): ?>
        <a href="attendance.php" class="btn">Cancel</a>
    <?php endif; ?>
</form>
<?php endif; ?>

<div class="toolbar section-block">
    <h2 class="section-heading">Attendance Records</h2>
    <form class="search-box" method="get">
        <select name="event">
            <option value="">All Events</option>
            <?php foreach ($events as $e): ?>
                <option value="<?= $e['event_id'] ?>" <?= ($eventFilter == $e['event_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($e['event_name'] . ' (' . $e['event_date'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn small">Filter</button>
    </form>
</div>

<?php if (empty($attendanceRows)): ?>
    <p class="empty-msg">No attendance records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Member</th><th>Event</th><th>Date</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($attendanceRows as $a): ?>
            <tr>
                <td><?= $a['attendance_id'] ?></td>
                <td><?= htmlspecialchars($a['last_name'] . ', ' . $a['first_name']) ?></td>
                <td><?= htmlspecialchars($a['event_name']) ?></td>
                <td><?= htmlspecialchars($a['event_date']) ?></td>
                <td>
                    <span class="badge <?= strtolower($a['status']) ?>"><?= htmlspecialchars($a['status']) ?></span>
                </td>
                <td class="actions">
                    <a href="attendance.php?edit=<?= $a['attendance_id'] ?>">Edit</a>
                    <a href="attendance.php?delete=<?= $a['attendance_id'] ?>"
                       onclick="return confirm('Delete this attendance record?');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
