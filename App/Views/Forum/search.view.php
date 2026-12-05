<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var string $query */
/** @var \App\Models\Topic[] $topics */
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a> / <span>Hľadanie</span>
</nav>

<!-- Hlavicka hladania - co sa hladalo a kolko tem sa naslo -->
<section class="card category-header category-info">
    <h1>Výsledky hľadania</h1>
    <?php if (mb_strlen($query) < 2) { ?>
        <p class="category-desc">Zadajte aspoň 2 znaky.</p>
    <?php } elseif (count($topics) == 0) { ?>
        <p class="category-desc">Pre „<?= e($query) ?>“ sa nič nenašlo.</p>
    <?php } else { ?>
        <p class="category-desc">Pre „<?= e($query) ?>“ sa našlo tém: <?= count($topics) ?></p>
    <?php } ?>
</section>

<?php if (count($topics) > 0) { ?>
    <section class="card section-box">
        <h2 class="section-title">Témy</h2>
        <div class="section-body activity-list">
            <?php foreach ($topics as $topic) { ?>
                <?php $category = $topic->getCategory(); ?>
                <article class="activity-item">
                    <div class="activity-head">
                        <?php if ($category != null) { ?>
                            <a href="<?= $link->url('forum.index', ['id' => $category->getId()]) ?>"><?= e($category->getName()) ?></a>
                        <?php } else { ?>
                            <a href="<?= $link->url('forum.index') ?>">Fórum</a>
                        <?php } ?>
                        <span><?= date('j. n. Y', strtotime($topic->getCreatedAt())) ?></span>
                    </div>
                    <h3><a href="<?= $link->url('forum.topic', ['id' => $topic->getId()]) ?>"><?= e($topic->getTitle()) ?></a></h3>
                    <p class="activity-meta">Autor: <?= e($topic->getAuthor()) ?> · Odpovede: <?= $topic->getPostCount() ?></p>
                </article>
            <?php } ?>
        </div>
    </section>
<?php } ?>
