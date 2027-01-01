<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a> /
    <span>Nová odpoveď</span>
</nav>

<section class="card reply-form">
    <h1>Nová odpoveď</h1>
    <?php require 'form.view.php' ?>
</section>
