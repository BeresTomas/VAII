<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category $category */

$path = $category->getPath();
?>

<nav class="breadcrumb">
    <?php require __DIR__ . '/../Forum/path.view.php' ?>
    / <span>Úprava</span>
</nav>

<section class="card reply-form">
    <h1>Úprava kategórie</h1>
    <?php require 'form.view.php' ?>
</section>
