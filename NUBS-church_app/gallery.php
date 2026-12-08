<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();

$activePage = 'gallery';
$fullBleed = true;
$pageScripts = ['js/parallax.js'];

// Data for each parallax panel: image path + caption text
$slides = [
    [
        'image'   => 'assets/img/gallery-1.jpg',
        'title'   => 'NUBS AAMUSTED-K Chapter',
        'caption' => 'Cultivating a Life of Discernment in Obedience to the Holy Spirit — 2026',
    ],
    [
        'image'   => 'assets/img/gallery-2.jpg',
        'title'   => 'Fellowship & Community',
        'caption' => 'Members of the National Union of Baptist Students, AAMUSTED Chapter, at the 2026 congress.',
    ],
    [
        'image'   => 'assets/img/gallery-3.jpg',
        'title'   => '42nd Annual Congress',
        'caption' => 'Faithful in Seedtime — Proverbs 3:9-10',
    ],
];

require __DIR__ . '/views/gallery_view.php';
