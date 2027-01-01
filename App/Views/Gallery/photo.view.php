<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Photo $photo */
/** @var \Framework\Auth\AppUser $user */

// Upravit a zmazat fotku moze jej autor, moderator alebo admin (rovnaka kontrola je aj v GalleryController::authorize)
$canManage = $user->isLoggedIn() && $user->getIdentity()->canManage($photo->getAuthor());
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('home.index') ?>">Úvod</a> /
    <a href="<?= $link->url('gallery.index') ?>">Galéria</a> /
    <span><?= e($photo->getTitle()) ?></span>
</nav>

<!-- Detail fotky - velka fotka, pod nou nazov, autor, datum a popis -->
<article class="card photo-detail">
    <img src="<?= App\Configuration::UPLOAD_URL . e($photo->getFilename()) ?>" alt="<?= e($photo->getTitle()) ?>">
    <!-- Nazov fotky a vpravo menu ⋯ pre toho, kto ju smie upravit -->
    <div class="category-top">
        <h1><?= e($photo->getTitle()) ?></h1>
        <?php if ($canManage) { ?>
            <details class="post-menu">
                <summary class="btn" aria-label="Možnosti fotky">⋯</summary>
                <ul class="post-menu-list">
                    <li><a href="<?= $link->url('gallery.edit', ['id' => $photo->getId()]) ?>">Upraviť</a></li>
                    <li>
                        <form method="post" action="<?= $link->url('gallery.delete') ?>" data-confirm="Naozaj chcete zmazať túto fotku?">
                            <input type="hidden" name="id" value="<?= $photo->getId() ?>">
                            <button type="submit">Zmazať fotku</button>
                        </form>
                    </li>
                </ul>
            </details>
        <?php } ?>
    </div>
    <p class="muted">
        Autor: <a href="<?= $link->url('profile.index', ['login' => $photo->getAuthor()]) ?>"><?= e($photo->getAuthor()) ?></a>
        · <?= date('j. n. Y', strtotime($photo->getCreatedAt())) ?>
    </p>
    <?php if ($photo->getDescription() != null) { ?>
        <p><?= nl2br(e($photo->getDescription()), false) ?></p>
    <?php } ?>
</article>
