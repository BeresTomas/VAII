<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Announcement $announcement */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('announcement.index') ?>">Oznamy</a>
    / <a href="<?= $link->url('announcement.show', ['id' => $announcement->getId()]) ?>"><?= e($announcement->getTitle()) ?></a>
    / <span>Úprava</span>
</nav>

<section class="card reply-form">
    <h1>Úprava oznamu</h1>
    <?php require 'form.view.php' ?>
</section>
