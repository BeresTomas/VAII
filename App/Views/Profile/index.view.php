<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $profile */
/** @var \App\Models\Topic[] $topics */
/** @var \App\Models\Post[] $posts */
/** @var \App\Models\Photo[] $photos */
?>
<!-- Profil pouzivatela - jeho udaje, temy a odpovede z DB.
     Generovane s pomocou AI (Claude) a upravene. -->

<!-- Omrvinkova navigacia -->
<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a> / <span>Používatelia</span> / <span><?= e($profile->getLogin()) ?></span>
</nav>

<!-- Hlavicka profilu: banner, fotka, meno, rola a statistiky -->
<section class="card profile-header">
    <div class="profile-banner"></div>

    <div class="profile-top">
        <img src="<?= $link->asset('images/logo.svg') ?>" alt="Profilová fotka – <?= e($profile->getLogin()) ?>"
             width="96" height="96" class="avatar profile-photo">

        <div class="profile-info">
            <h1><?= e($profile->getLogin()) ?></h1>
            <p><span class="badge"><?= $profile->getRoleName() ?></span></p>
            <p class="muted">Člen od <?= date('j. n. Y', strtotime($profile->getCreatedAt())) ?></p>
        </div>
    </div>

    <ul class="profile-stats">
        <li><strong><?= count($topics) ?></strong> Témy</li>
        <li><strong><?= count($posts) ?></strong> Odpovede</li>
        <li><strong><?= count($photos) ?></strong> Fotky</li>
    </ul>
</section>

<!-- Kratky popis pouzivatela, len ak nejaky ma -->
<?php if ($profile->getBio() != null) { ?>
    <section class="card section-box">
        <h2 class="section-title">O mne</h2>
        <div class="section-body">
            <p class="profile-bio"><?= e($profile->getBio()) ?></p>
        </div>
    </section>
<?php } ?>

<!-- Fotky pouzivatela z galerie, len ak nejake ma -->
<?php if (count($photos) > 0) { ?>
    <section class="card section-box">
        <h2 class="section-title">Fotky</h2>
        <div class="section-body gallery-mini">
            <?php foreach ($photos as $photo) { ?>
                <a href="<?= $link->url('gallery.photo', ['id' => $photo->getId()]) ?>">
                    <img src="<?= App\Configuration::UPLOAD_URL . e($photo->getFilename()) ?>" alt="<?= e($photo->getTitle()) ?>"
                         width="60" height="60" class="photo">
                </a>
            <?php } ?>
        </div>
    </section>
<?php } ?>

<!-- Temy pouzivatela, najnovsie hore -->
<section class="card section-box">
    <h2 class="section-title">Témy</h2>
    <div class="section-body activity-list">
        <?php if (count($topics) == 0) { ?>
            <p class="muted">Zatiaľ tu nie sú žiadne témy.</p>
        <?php } ?>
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
                <p class="activity-meta">Odpovede: <?= $topic->getPostCount() ?></p>
            </article>
        <?php } ?>
    </div>
</section>

<!-- Odpovede pouzivatela, najnovsie hore -->
<section class="card section-box">
    <h2 class="section-title">Odpovede</h2>
    <div class="section-body activity-list">
        <?php if (count($posts) == 0) { ?>
            <p class="muted">Zatiaľ tu nie sú žiadne odpovede.</p>
        <?php } ?>
        <?php foreach ($posts as $post) { ?>
            <?php $postTopic = $post->getTopic(); ?>
            <article class="activity-item">
                <div class="activity-head">
                    <span>Odpoveď v téme</span>
                    <span><?= date('j. n. Y', strtotime($post->getCreatedAt())) ?></span>
                </div>
                <h3>
                    <a href="<?= $link->url('forum.topic', ['id' => $postTopic->getId()]) ?>#odpoved-<?= $post->getId() ?>"><?= e($postTopic->getTitle()) ?></a>
                </h3>
                <div class="post-text"><?= App\Helpers\BbCode::toHtml($post->getText()) ?></div>
            </article>
        <?php } ?>
    </div>
</section>
