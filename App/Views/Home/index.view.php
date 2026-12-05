<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Topic[] $latestTopics */
/** @var \App\Models\Topic[] $notices */
/** @var int $noticesCategoryId */
?>
<!-- Uvodna stranka - obsah prevzaty z html/index.html (Uloha 4, generovane s pomocou AI a upravene). -->

<!-- Hero / privitanie -->
<section class="hero">
    <h1>ApiForum</h1>
    <p>Diskusné fórum pre každého včelára.</p>
</section>

<!-- Dvojstlpcove rozlozenie: obsah + bocny panel -->
<div class="layout">

    <!-- Lavy stlpec: hlavny obsah -->
    <div class="content">
        <article class="card">
            <h2>Vitajte v komunite</h2>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent
                commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed
                odio dui. Vivamus sagittis lacus vel augue laoreet rutrum faucibus.
            </p>
        </article>

        <div class="block-row">
            <article class="card">
                <h3><a href="#">Pre začiatočníkov</a></h3>
                <p>Nulla vitae elit libero, a pharetra augue. Morbi leo risus.</p>
            </article>
            <article class="card">
                <h3><a href="#">Choroby včiel</a></h3>
                <p>Cras mattis consectetur purus sit amet fermentum. Aenean lacinia.</p>
            </article>
        </div>

        <!-- Najnovsie temy z celeho fora (z DB) -->
        <section class="card">
            <h2>Najnovšie témy</h2>
            <ul class="topic-list">
                <?php foreach ($latestTopics as $topic) { ?>
                    <li>
                        <a href="<?= $link->url('forum.topic', ['id' => $topic->getId()]) ?>"><?= e($topic->getTitle()) ?></a>
                        <span class="muted">– <?= e($topic->getAuthor()) ?>, <?= date('j. n. Y', strtotime($topic->getCreatedAt())) ?></span>
                    </li>
                <?php } ?>
            </ul>
        </section>
    </div>

    <!-- Pravy stlpec: bocny panel -->
    <aside class="sidebar">
        <section class="card">
            <h3>Vyhľadávanie</h3>
            <form class="search-form" method="get" action="<?= $link->url('forum.search') ?>">
                <input type="hidden" name="c" value="forum">
                <input type="hidden" name="a" value="search">
                <input type="search" name="q" placeholder="Hľadať vo fóre..." required minlength="2">
                <button type="submit">Hľadať</button>
            </form>
        </section>

        <!-- Najnovsie temy z kategorie Oznamy zvazu (z DB) -->
        <section class="card">
            <h3><a href="<?= $link->url('forum.index', ['id' => $noticesCategoryId]) ?>">Najnovšie oznamy</a></h3>
            <ul class="notice-list">
                <?php foreach ($notices as $notice) { ?>
                    <li><a href="<?= $link->url('forum.topic', ['id' => $notice->getId()]) ?>"><?= e($notice->getTitle()) ?></a></li>
                <?php } ?>
            </ul>
        </section>

        <section class="card">
            <h3><a href="#">Galéria</a></h3>
            <div class="gallery-mini">
                <span class="photo"></span>
                <span class="photo"></span>
                <span class="photo"></span>
                <span class="photo"></span>
                <span class="photo"></span>
                <span class="photo"></span>
            </div>
        </section>
    </aside>

</div>
