<?php require __DIR__ . '/../includes/header.php'; ?>

<h1>Reports</h1>
<p class="subtitle">Generated reports for church administration</p>

<!-- ================= WEEKLY ATTENDANCE REPORT ================= -->
<div class="report-section">
    <h2 class="no-top-margin">1. Weekly Attendance Report</h2>
    <form method="get" class="filter-row">
        <input type="hidden" name="month" value="<?= htmlspecialchars($month) ?>">
        <div class="form-row">
            <label>Week Starting</label>
            <input type="date" name="week_start" value="<?= htmlspecialchars($weekStart) ?>">
        </div>
        <button type="submit" class="btn small">Generate</button>
    </form>
    <p class="subtitle">Showing attendance from <?= htmlspecialchars($weekStart) ?> to <?= htmlspecialchars($weekEnd) ?></p>

    <?php if (empty($weeklyAttendance)): ?>
        <p class="empty-msg">No attendance records for this week.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Event</th><th>Date</th><th>Member</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($weeklyAttendance as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['event_name']) ?></td>
                    <td><?= htmlspecialchars($r['event_date']) ?></td>
                    <td><?= htmlspecialchars($r['last_name'] . ', ' . $r['first_name']) ?></td>
                    <td><span class="badge <?= strtolower($r['status']) ?>"><?= htmlspecialchars($r['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <p class="subtitle">Useful for tracking weekly service participation and following up with absent members.</p>
</div>

<!-- ================= MONTHLY CONTRIBUTION REPORT ================= -->
<div class="report-section">
    <h2 class="no-top-margin">2. Monthly Contribution Report</h2>
    <form method="get" class="filter-row">
        <input type="hidden" name="week_start" value="<?= htmlspecialchars($weekStart) ?>">
        <div class="form-row">
            <label>Month</label>
            <input type="month" name="month" value="<?= htmlspecialchars($month) ?>">
        </div>
        <button type="submit" class="btn small">Generate</button>
    </form>

    <?php if (empty($monthlyContrib)): ?>
        <p class="empty-msg">No contributions recorded for this month.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>Contribution Type</th><th>Number of Contributions</th><th>Total Amount (GHS)</th></tr>
            </thead>
            <tbody>
            <?php foreach ($monthlyContrib as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['contribution_type']) ?></td>
                    <td><?= $r['count'] ?></td>
                    <td><?= number_format((float) $r['total'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td class="cell-strong">Total</td>
                    <td></td>
                    <td class="cell-strong">GHS <?= number_format($monthlyTotal, 2) ?></td>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
    <p class="subtitle">Useful for the Financial Secretary to track monthly income by contribution type.</p>
</div>

<!-- ================= DEPARTMENT MEMBERSHIP REPORT ================= -->
<div class="report-section">
    <h2 class="no-top-margin">3. Department Membership Report</h2>

    <?php if (empty($deptGrouped)): ?>
        <p class="empty-msg">No departments found. Add departments and members to see this report.</p>
    <?php else: ?>
        <?php foreach ($deptGrouped as $deptName => $rows): ?>
            <h3 class="dept-heading"><?= htmlspecialchars($deptName) ?> (<?= isset($rows[0]['first_name']) ? count($rows) : 0 ?> members)</h3>
            <?php if (!isset($rows[0]['first_name'])): ?>
                <p class="empty-msg">No members assigned yet.</p>
            <?php else: ?>
                <table class="table-spaced">
                    <thead><tr><th>Last Name</th><th>First Name</th></tr></thead>
                    <tbody>
                    <?php foreach ($rows as $r): ?>
                        <tr><td><?= htmlspecialchars($r['last_name']) ?></td><td><?= htmlspecialchars($r['first_name']) ?></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
    <p class="subtitle">Useful for department leaders to see and manage their member lists, sorted by last name.</p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
