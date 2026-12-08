</main>
<footer class="footer">
    <p>NATIONAL ASSOCIATION OF BAPTIST STUDENT(USTED-k)</p>
</footer>
<?php if (!empty($pageScripts)): ?>
    <?php foreach ($pageScripts as $script): ?>
        <script src="<?= htmlspecialchars($script) ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
