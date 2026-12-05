<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Photo[] $photos */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('home.index') ?>">Úvod</a> / <span>Galéria</span>
</nav>

<section class="card category-header category-info">
    <h1>Galéria</h1>
    <p class="category-desc">Fotky z včelníc, náradia a prírody od členov fóra.</p>
</section>

<!-- Mriezka fotiek - kazda fotka je odkaz na svoj detail -->
<section class="card section-box">
    <h2 class="section-title">Fotky</h2>
    <div class="section-body">
        <?php if (count($photos) == 0) { ?>
            <p class="muted">Zatiaľ tu nie sú žiadne fotky.</p>
        <?php } else { ?>
            <div class="photo-grid">
                <?php foreach ($photos as $photo) { ?>
                    <a href="<?= $link->url('gallery.photo', ['id' => $photo->getId()]) ?>" class="photo-tile">
                        <img src="<?= App\Configuration::UPLOAD_URL . e($photo->getFilename()) ?>" alt="<?= e($photo->getTitle()) ?>">
                        <span class="photo-tile-title"><?= e($photo->getTitle()) ?></span>
                        <span class="muted"><?= e($photo->getAuthor()) ?></span>
                    </a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>
