<section class="about-section">
    <div class="container about-inner">
        <div class="brand-block">
            <div class="brand-logo">М</div>
            <h1 class="brand-name">Букетная мастерская «Мята»</h1>
            <p class="brand-tagline">Цветы, которые говорят больше слов</p>
        </div>
    </div>
</section>

<?php if (!empty($newBouquets)): ?>
<section class="slider-section">
    <div class="container">
        <h2 class="section-title">Новинки</h2>
        <div class="slider" id="slider">
            <div class="slider-track" id="sliderTrack">
                <?php foreach ($newBouquets as $b): ?>
                <div class="slider-item">
                    <a href="/catalog/<?= $b['id'] ?>">
                        <div class="slider-img">
                            <?php if ($b['image'] && file_exists(__DIR__ . '/../../public/uploads/' . $b['image'])): ?>
                                <img src="/uploads/<?= e($b['image']) ?>" alt="<?= e($b['name']) ?>">
                            <?php else: ?>
                                <div class="img-placeholder"><?= mb_substr($b['name'], 0, 1) ?></div>
                            <?php endif; ?>
                        </div>
                        <p class="slider-name"><?= e($b['name']) ?></p>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="slider-btn slider-prev" id="sliderPrev">&#8592;</button>
            <button class="slider-btn slider-next" id="sliderNext">&#8594;</button>
        </div>
        <div class="slider-dots" id="sliderDots">
            <?php foreach ($newBouquets as $i => $b): ?>
                <button class="dot <?= $i === 0 ? 'active' : '' ?>" data-index="<?= $i ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
