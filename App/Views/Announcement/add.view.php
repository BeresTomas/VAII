<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('announcement.index') ?>">Oznamy</a> / <span>Nový oznam</span>
</nav>

<section class="card reply-form">
    <h1>Nový oznam</h1>
    <?php require 'form.view.php' ?>
</section>
