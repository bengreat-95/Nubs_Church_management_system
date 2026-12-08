<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>Events</h1>
<p class="subtitle">Manage church services, programmes, and activities</p>

<?php if ($message): ?>
    <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<h2><?= $editRow ? 'Edit Event' : 'Add New Event' ?></h2>
<form class="form-box" method="post">
    <input type="hidden" name="event_id" value="<?= $editRow['event_id'] ?? '' ?>">
    <div class="form-row">
        <label>Event Name</label>
        <input type="text" name="event_name" required maxlength="50"
               value="<?= htmlspecialchars($editRow['event_name'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Event Date</label>
        <input type="date" name="event_date" required
               value="<?= htmlspecialchars($editRow['event_date'] ?? '') ?>">
    </div>
    <div class="form-row">
        <label>Event Type</label>
        <select name="event_type" required>
            <option value="">-- Select --</option>
            <?php foreach ($eventTypes as $t): ?>
                <option value="<?= $t ?>" <?= (($editRow['event_type'] ?? '') === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn gold"><?= $editRow ? 'Update Event' : 'Add Event' ?></button>
    <?php if ($editRow): ?>
        <a href="events.php" class="btn">Cancel</a>
    <?php endif; ?>
</form>

<div class="toolbar section-block">
    <h2 class="section-heading">All Events</h2>
    <form class="search-box" method="get">
        <input type="text" name="q" placeholder="Search by name or type" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn small">Search</button>
    </form>
</div>

<?php if (empty($events)): ?>
    <p class="empty-msg">No events yet. Use the form above to add the first one.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Event Name</th><th>Date</th><th>Type</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($events as $e): ?>
            <tr>
                <td><?= $e['event_id'] ?></td>
                <td><?= htmlspecialchars($e['event_name']) ?></td>
                <td><?= htmlspecialchars($e['event_date']) ?></td>
                <td><?= htmlspecialchars($e['event_type']) ?></td>
                <td class="actions">
                    <a href="events.php?edit=<?= $e['event_id'] ?>">Edit</a>
                    <a href="events.php?delete=<?= $e['event_id'] ?>"
                       onclick="return confirm('Delete this event? Its attendance records will also be removed.');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
