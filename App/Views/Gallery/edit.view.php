<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Photo $photo */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('home.index') ?>">Úvod</a> /
    <a href="<?= $link->url('gallery.index') ?>">Galéria</a> /
    <a href="<?= $link->url('gallery.photo', ['id' => $photo->getId()]) ?>"><?= e($photo->getTitle()) ?></a> /
    <span>Úprava</span>
</nav>

<section class="card reply-form">
    <h1>Úprava fotky</h1>
    <img src="<?= App\Configuration::UPLOAD_URL . e($photo->getFilename()) ?>" alt="Aktuálna fotka" class="photo-current">
    <?php require 'form.view.php' ?>
</section>
