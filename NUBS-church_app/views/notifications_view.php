<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>SMS Notifications</h1>
<p class="subtitle">
    Send event reminders and absence follow-ups to members.
    Gateway mode: <strong><?= htmlspecialchars(SMS_MODE) ?></strong>
    <?php if (SMS_MODE !== 'live'): ?>(sandbox &ndash; messages are logged but not delivered)<?php endif; ?>
</p>

<?php if ($message): ?>
    <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if (empty($events)): ?>
    <div class="alert error">Add an <a href="events.php">event</a> first.</div>
<?php else: ?>

<h2>Event reminder</h2>
<form class="form-box" method="post">
    <?= csrfField() ?>
    <input type="hidden" name="action" value="reminder">
    <div class="form-row">
        <label>Event</label>
        <select name="event_id" required>
            <?php foreach ($events as $e): ?>
                <option value="<?= $e['event_id'] ?>"><?= htmlspecialchars($e['event_name'] . ' (' . $e['event_date'] . ')') ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-row">
        <label>Send to</label>
        <select name="department_id">
            <option value="">All members</option>
            <?php foreach ($departments as $d): ?>
                <option value="<?= $d['department_id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn gold" onclick="return confirm('Send this reminder by SMS?');">Send reminder</button>
</form>

<h2 class="section-heading">Absence follow-up</h2>
<form class="form-box" method="post">
    <?= csrfField() ?>
    <input type="hidden" name="action" value="absentees">
    <div class="form-row">
        <label>Event</label>
        <select name="event_id" required>
            <?php foreach ($events as $e): ?>
                <option value="<?= $e['event_id'] ?>"><?= htmlspecialchars($e['event_name'] . ' (' . $e['event_date'] . ')') ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <p class="text-muted">Sends a caring message to every member marked <em>Absent</em> for that event.</p>
    <button type="submit" class="btn gold" onclick="return confirm('Message all absentees for this event?');">Message absentees</button>
</form>
<?php endif; ?>

<h2 class="section-heading">Recent messages (last 50)</h2>
<?php if (empty($logs)): ?>
    <p class="empty-msg">No messages yet.</p>
<?php else: ?>
<table>
    <thead><tr><th>Time</th><th>Member</th><th>Phone</th><th>Type</th><th>Status</th><th>Message</th></tr></thead>
    <tbody>
    <?php foreach ($logs as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['created_at']) ?></td>
            <td><?= htmlspecialchars(trim(($l['first_name'] ?? '') . ' ' . ($l['last_name'] ?? ''))) ?></td>
            <td><?= htmlspecialchars($l['phone']) ?></td>
            <td><?= htmlspecialchars($l['message_type']) ?></td>
            <td><span class="badge <?= $l['status'] === 'sent' ? 'present' : 'absent' ?>"><?= htmlspecialchars($l['status']) ?></span></td>
            <td><?= htmlspecialchars($l['message']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
