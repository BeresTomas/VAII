<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('home.index') ?>">Úvod</a> /
    <a href="<?= $link->url('gallery.index') ?>">Galéria</a> /
    <span>Nová fotka</span>
</nav>

<section class="card reply-form">
    <h1>Nová fotka</h1>
    <?php require 'form.view.php' ?>
</section>
