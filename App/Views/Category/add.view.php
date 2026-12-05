<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category|null $parent */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a>
    <?php if ($parent != null) { ?>
        <?php foreach ($parent->getPath() as $pathCategory) { ?>
            / <a href="<?= $link->url('forum.index', ['id' => $pathCategory->getId()]) ?>"><?= e($pathCategory->getName()) ?></a>
        <?php } ?>
    <?php } ?>
    / <span>Nová kategória</span>
</nav>

<section class="card reply-form">
    <h1>Nová kategória</h1>
    <?php require 'form.view.php' ?>
</section>
