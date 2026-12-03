<?php
$pageTitle = 'Before & After | Srinivasa Dental';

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
        <?php foreach (range(1, 5) as $number): ?>
            <article class="before-after-card">
                <div class="before-after-comparison">
                    <div class="before-after-comparison__photo before-after-comparison__photo--before">
                        <img src="assets/img/before<?= $number ?>.png" alt="Before photo for comparison <?= $number ?>"
                             width="900" height="500"<?= $number > 2 ? ' loading="lazy"' : '' ?>>
                        <span class="before-after-comparison__label" aria-hidden="true">Before</span>
                    </div>
                    <div class="before-after-comparison__photo before-after-comparison__photo--after">
                        <img src="assets/img/after<?= $number ?>.png" alt="After photo for comparison <?= $number ?>"
                             width="900" height="500"<?= $number > 2 ? ' loading="lazy"' : '' ?>>
                        <span class="before-after-comparison__label" aria-hidden="true">After</span>
                    </div>
                    <input class="before-after-comparison__range" type="range" min="0" max="100" value="50"
                           aria-label="Compare photos for comparison <?= $number ?>" aria-describedby="comparison-instructions">
                    <span class="before-after-comparison__handle" aria-hidden="true">&lsaquo; &rsaquo;</span>
                </div>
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
