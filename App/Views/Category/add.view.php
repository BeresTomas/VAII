<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category $category */

// Nova kategoria este nema nazov, preto sa v navigacii ukaze len cesta k jej nadradenej kategorii
$path = [];
$parent = $category->getParent();
if ($parent != null) {
    $path = $parent->getPath();
}
?>

<nav class="breadcrumb">
    <?php require __DIR__ . '/../Forum/path.view.php' ?>
    / <span>Nová kategória</span>
</nav>

<section class="card reply-form">
    <h1>Nová kategória</h1>
    <?php require 'form.view.php' ?>
</section>
