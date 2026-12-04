<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Topic $topic */

$category = $topic->getCategory();
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a>
    <?php if ($category != null) { ?>
        <?php foreach ($category->getPath() as $pathCategory) { ?>
            / <a href="<?= $link->url('forum.index', ['id' => $pathCategory->getId()]) ?>"><?= e($pathCategory->getName()) ?></a>
        <?php } ?>
    <?php } ?>
    / <a href="<?= $link->url('forum.topic', ['id' => $topic->getId()]) ?>"><?= e($topic->getTitle()) ?></a>
    / <span>Úprava</span>
</nav>

<section class="card reply-form">
    <h1>Úprava témy</h1>
    <?php require 'form.view.php' ?>
</section>
