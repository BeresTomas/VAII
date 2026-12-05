<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category $category */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a>
    <?php foreach ($category->getPath() as $pathCategory) { ?>
        / <a href="<?= $link->url('forum.index', ['id' => $pathCategory->getId()]) ?>"><?= e($pathCategory->getName()) ?></a>
    <?php } ?>
    / <span>Úprava</span>
</nav>

<section class="card reply-form">
    <h1>Úprava kategórie</h1>
    <?php require 'form.view.php' ?>
</section>
