<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Topic $topic */

$path = $topic->getPath();
?>

<nav class="breadcrumb">
    <?php require __DIR__ . '/../Forum/path.view.php' ?>
    / <span>Nová téma</span>
</nav>

<section class="card reply-form">
    <h1>Nová téma</h1>
    <?php require 'form.view.php' ?>
</section>
