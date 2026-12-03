<?php
$pageTitle = 'Before & After | Srinivasa Dental';
$comparisons = [
    [
        // 'title' => 'Smile Makeover',
        'before' => './assets/img/before1.png',
        'after' => './assets/img/after1.png',
        // 'url' => 'Smile-Makeover-Treatment-In-Kakinada.php',
    ],
    [
        // 'title' => 'Dental Implant Placement',
        'before' => 'Before_implant.jpg',
        'after' => 'After_implant.jpg',
        // 'url' => 'Dental-Implants-Treatment-In-Kakinada.php',
    ],
    [
        // 'title' => 'Braces Placement',
        'before' => 'Before_dental_braces.jpg',
        'after' => 'After_dental_braces.jpg',
        // 'url' => 'Dental-Braces-Treatment-In-Kakinada.php',
    ],
    [
        // 'title' => 'Clear Aligner Fitting',
        'before' => 'Before_clearalligners1.jpg',
        'after' => 'After_clearalligners1.jpg',
        // 'url' => 'Invisalign-aligners-In-Kakinada.php',
    ],
    [
        // 'title' => 'Teeth Whitening',
        'before' => 'Before_teeth_whitning1.jpg',
        'after' => 'After_teeth_whitning1.jpg',
        // 'url' => 'Teeth-Whitning-Treatment-In-Kakinada.php',
    ],
    [
        // 'title' => 'Full Mouth Restoration',
        'before' => 'Before_full_mouth_restoration11.jpeg',
        'after' => 'After_full_mouth_restoration11.jpeg',
        // 'url' => 'Fullmouthrestrotion-Treatment-In-Kakinada.php',
    ],
];

include __DIR__ . '/header.php';
?>

<main class="before-after-page">
    <header class="before-after-hero">
        <div class="container">
            <h1>Before <span>&amp; After</span></h1>
            <p id="comparison-instructions">Drag the center line to compare the before and after photos.</p>
        </div>
    </header>

    <div class="container before-after-gallery">
        <?php foreach ($comparisons as $index => $comparison): ?>
            <?php $title = htmlspecialchars($comparison['title'], ENT_QUOTES, 'UTF-8'); ?>
            <article class="before-after-card">
                <div class="before-after-comparison">
                    <div class="before-after-comparison__photo before-after-comparison__photo--before">
                        <img src="assets/img/<?= $comparison['before'] ?>" alt="Before <?= $title ?>"
                             width="900" height="500"<?= $index >= 2 ? ' loading="lazy"' : '' ?>>
                        <span class="before-after-comparison__label" aria-hidden="true">Before</span>
                    </div>
                    <div class="before-after-comparison__photo before-after-comparison__photo--after">
                        <img src="assets/img/<?= $comparison['after'] ?>" alt="After <?= $title ?>"
                             width="900" height="500"<?= $index >= 2 ? ' loading="lazy"' : '' ?>>
                        <span class="before-after-comparison__label" aria-hidden="true">After</span>
                    </div>
                    <input class="before-after-comparison__range" type="range" min="0" max="100" value="50"
                           aria-label="Compare <?= $title ?> photos" aria-describedby="comparison-instructions">
                    <span class="before-after-comparison__handle" aria-hidden="true">&lsaquo; &rsaquo;</span>
                </div>
                <h2 class="before-after-card__title">
                    <a href="<?= $comparison['url'] ?>"><?= $title ?><span aria-hidden="true">&rarr;</span></a>
                </h2>
            </article>
        <?php endforeach; ?>
    </div>
</main>

<script>
    document.querySelectorAll(".before-after-comparison__range").forEach((slider) => {
        const comparison = slider.closest(".before-after-comparison");
        const updateComparison = () => {
            const before = slider.valueAsNumber;
            comparison.style.setProperty("--split", `${before}%`);
            slider.setAttribute("aria-valuetext", `${before}% before, ${100 - before}% after`);
        };

        slider.addEventListener("input", updateComparison);
        updateComparison();
    });
</script>

<?php include __DIR__ . '/footer.php'; ?>
