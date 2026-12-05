<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Photo $photo */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('home.index') ?>">Úvod</a> /
    <a href="<?= $link->url('gallery.index') ?>">Galéria</a> /
    <span><?= e($photo->getTitle()) ?></span>
</nav>

<!-- Detail fotky - velka fotka, pod nou nazov, autor, datum a popis -->
<article class="card photo-detail">
    <img src="<?= App\Configuration::UPLOAD_URL . e($photo->getFilename()) ?>" alt="<?= e($photo->getTitle()) ?>">
    <h1><?= e($photo->getTitle()) ?></h1>
    <p class="muted">
        Autor: <a href="<?= $link->url('profile.index', ['login' => $photo->getAuthor()]) ?>"><?= e($photo->getAuthor()) ?></a>
        · <?= date('j. n. Y', strtotime($photo->getCreatedAt())) ?>
    </p>
    <?php if ($photo->getDescription() != null) { ?>
        <p><?= nl2br(e($photo->getDescription()), false) ?></p>
    <?php } ?>
</article>
