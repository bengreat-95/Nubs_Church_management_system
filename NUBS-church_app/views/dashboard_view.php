<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>Dashboard</h1>
<p class="subtitle">Overview of the church database</p>

<div class="card-grid">
    <div class="card">
        <div class="num"><?= $counts['members'] ?></div>
        <div class="label">Registered Members</div>
    </div>
    <div class="card">
        <div class="num"><?= $counts['departments'] ?></div>
        <div class="label">Departments</div>
    </div>
    <div class="card">
        <div class="num"><?= $counts['events'] ?></div>
        <div class="label">Events Recorded</div>
    </div>
    <div class="card">
        <div class="num">GHS <?= number_format($counts['contributions'], 2) ?></div>
        <div class="label">Total Contributions</div>
    </div>
</div>

<h2>Recent Events</h2>
<?php if (empty($recentEvents)): ?>
    <p class="empty-msg">No events recorded yet. Go to the Events page to add one.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>Event Name</th><th>Date</th><th>Type</th></tr>
        </thead>
        <tbody>
        <?php foreach ($recentEvents as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['event_name']) ?></td>
                <td><?= htmlspecialchars($e['event_date']) ?></td>
                <td><?= htmlspecialchars($e['event_type']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
