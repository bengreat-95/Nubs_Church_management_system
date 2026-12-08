<?php require __DIR__ . '/../includes/header.php'; ?>

<div class="gallery-intro">
    <h1>Church Gallery</h1>
    <p class="subtitle">Moments from our fellowship, scroll down to explore</p>
</div>

<?php foreach ($slides as $slide): ?>
    <section class="parallax-section">
        <div class="parallax-bg"
             data-bg="<?= htmlspecialchars($slide['image']) ?>"
             data-speed="0.35"></div>
        <div class="parallax-overlay"></div>
        <div class="parallax-caption">
            <h2><?= htmlspecialchars($slide['title']) ?></h2>
            <p><?= htmlspecialchars($slide['caption']) ?></p>
        </div>
    </section>
<?php endforeach; ?>

<div class="gallery-outro">
    <p class="subtitle">Want to be part of what's next? Head back to the <a href="index.php">Dashboard</a>.</p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
