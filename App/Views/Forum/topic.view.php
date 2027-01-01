<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Topic $topic */
/** @var \App\Models\Post[] $posts */

// Neprihlaseneho posle tlacidlo Odpovedat na Login a po prihlaseni ho vrati spat k formularu na odpoved
$replyUrl = '#odpoved';
if (!$user->isLoggedIn()) {
    $topicUrl = $link->url('forum.topic', ['id' => $topic->getId()]);
    $replyUrl = $link->url('auth.login', ['back' => $topicUrl . '#odpoved']);
}

// Upravit a zmazat temu moze jej autor, moderator alebo admin (rovnaka kontrola je aj v TopicController::authorize)
$canManage = $user->isLoggedIn() && $user->getIdentity()->canManage($topic->getAuthor());

$category = $topic->getCategory();
?>
<!-- Detail temy - tema aj jej odpovede su z DB.
     Generovane s pomocou AI (Claude) a upravene. -->

<!-- Omrvinkova navigacia -->
<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a>
    <?php if ($category != null) { ?>
        <?php foreach ($category->getPath() as $pathCategory) { ?>
            / <a href="<?= $link->url('forum.index', ['id' => $pathCategory->getId()]) ?>"><?= e($pathCategory->getName()) ?></a>
        <?php } ?>
    <?php } ?>
    / <span><?= e($topic->getTitle()) ?></span>
</nav>

<!-- Tlacidlo Odpovedat posunie stranku na formular pod odpovedami -->
<div class="topics-toolbar">
    <div class="topic-buttons">
        <a href="<?= $replyUrl ?>" class="btn btn-primary">Odpovedať</a>
    </div>
</div>

<!-- Tema: nazov a uvodny prispevok autora su jeden blok -->
<article class="card section-box post-first" id="prispevok-1">
    <div class="category-header topic-title">
        <h1><?= e($topic->getTitle()) ?></h1>
        <p class="category-meta">Odpovede: <?= count($posts) ?></p>
    </div>

    <div class="post">
        <div class="post-author">
            <img src="<?= $link->asset('images/logo.svg') ?>" alt="Profilová fotka – <?= e($topic->getAuthor()) ?>" width="64" height="64" class="avatar">
            <div>
                <h2><a href="<?= $link->url('profile.index', ['login' => $topic->getAuthor()]) ?>"><?= e($topic->getAuthor()) ?></a></h2>
                <span class="badge">Autor témy</span>
            </div>
        </div>
        <div class="post-body">
            <div class="post-head">
                <time datetime="<?= date('Y-m-d\TH:i', strtotime($topic->getCreatedAt())) ?>"><?= date('j. n. Y, G:i', strtotime($topic->getCreatedAt())) ?></time>
                <a href="#prispevok-1">#1</a>
            </div>
            <div class="post-text"><?= App\Helpers\BbCode::toHtml($topic->getText()) ?></div>
            <div class="post-foot">
                <div class="post-actions">
                    <a href="<?= $replyUrl ?>" class="btn">Odpovedať</a>
                    <!-- Menu ⋯ na upravu a zmazanie - details/summary sa otvori a zatvori klikom na ⋯.
                         Mazanie je cez formular (POST), nie cez odkaz. -->
                    <?php if ($canManage) { ?>
                        <details class="post-menu">
                            <summary class="btn" aria-label="Možnosti témy">⋯</summary>
                            <ul class="post-menu-list">
                                <li><a href="<?= $link->url('topic.edit', ['id' => $topic->getId()]) ?>">Upraviť</a></li>
                                <li>
                                    <form method="post" action="<?= $link->url('topic.delete') ?>" data-confirm="Naozaj chcete zmazať túto tému aj so všetkými odpoveďami?">
                                        <input type="hidden" name="id" value="<?= $topic->getId() ?>">
                                        <button type="submit">Zmazať tému</button>
                                    </form>
                                </li>
                            </ul>
                        </details>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</article>

<!-- Zoznam odpovedi - pruh s nazvami stlpcov a pod nim kazda odpoved ako samostatny box -->
<div class="posts-list">
    <div class="section-title posts-head">
        <span class="posts-head-author">Autor</span>
        <span>Príspevok</span>
    </div>

    <!-- Odpovede z DB. Cislo #2, #3, ... je poradie odpovede v teme (#1 je uvodny prispevok). -->
    <?php if (count($posts) == 0) { ?>
        <div class="post">
            <div class="post-body">
                <p class="muted">Zatiaľ tu nie sú žiadne odpovede.</p>
            </div>
        </div>
    <?php } ?>
    <?php $number = 1; ?>
    <?php foreach ($posts as $post) { ?>
        <?php
        $number++;
        // Upravit a zmazat odpoved moze jej autor, moderator alebo admin (rovnaka kontrola je aj v PostController::authorize)
        $canManagePost = $user->isLoggedIn() && $user->getIdentity()->canManage($post->getAuthor());
        ?>
        <article class="post" id="odpoved-<?= $post->getId() ?>">
            <div class="post-author">
                <img src="<?= $link->asset('images/logo.svg') ?>" alt="Profilová fotka – <?= e($post->getAuthor()) ?>" width="64" height="64" class="avatar">
                <div>
                    <h2><a href="<?= $link->url('profile.index', ['login' => $post->getAuthor()]) ?>"><?= e($post->getAuthor()) ?></a></h2>
                    <?php if ($post->getAuthor() == $topic->getAuthor()) { ?>
                        <span class="badge">Autor témy</span>
                    <?php } ?>
                </div>
            </div>
            <div class="post-body">
                <div class="post-head">
                    <time datetime="<?= date('Y-m-d\TH:i', strtotime($post->getCreatedAt())) ?>"><?= date('j. n. Y, G:i', strtotime($post->getCreatedAt())) ?></time>
                    <a href="#odpoved-<?= $post->getId() ?>">#<?= $number ?></a>
                </div>
                <div class="post-text"><?= App\Helpers\BbCode::toHtml($post->getText()) ?></div>
                <div class="post-foot">
                    <div class="post-actions">
                        <a href="<?= $replyUrl ?>" class="btn">Odpovedať</a>
                        <?php if ($canManagePost) { ?>
                            <details class="post-menu">
                                <summary class="btn" aria-label="Možnosti odpovede">⋯</summary>
                                <ul class="post-menu-list">
                                    <li><a href="<?= $link->url('post.edit', ['id' => $post->getId()]) ?>">Upraviť</a></li>
                                    <li>
                                        <form method="post" action="<?= $link->url('post.delete') ?>" data-confirm="Naozaj chcete zmazať túto odpoveď?">
                                            <input type="hidden" name="id" value="<?= $post->getId() ?>">
                                            <button type="submit">Zmazať</button>
                                        </form>
                                    </li>
                                </ul>
                            </details>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </article>
    <?php } ?>
</div>

<!-- Formular na odpoved vidia len prihlaseni. Skryte topic_id urci, ku ktorej teme odpoved patri. -->
<?php if ($user->isLoggedIn()) { ?>
    <section class="card reply-form" id="odpoved">
        <h2>Napísať odpoveď</h2>
        <form method="post" action="<?= $link->url('post.save') ?>" class="editor-form"
              data-preview-url="<?= $link->url('post.preview') ?>">
            <input type="hidden" name="topic_id" value="<?= $topic->getId() ?>">
            <label for="reply-text">Text odpovede</label>
            <textarea id="reply-text" name="text" rows="5" required minlength="5" maxlength="5000"></textarea>
            <button type="submit" class="btn btn-primary">Odoslať odpoveď</button>
        </form>
    </section>
<?php } ?>
