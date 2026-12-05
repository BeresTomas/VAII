<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category|null $category */
/** @var \App\Models\Category[] $categories */
/** @var \App\Models\Topic[] $topics */
/** @var \Framework\Auth\AppUser $user */

// Neprihlaseneho posle tlacidlo Pridat novu temu na Login (rovnako ako v detaile temy).
// Nova tema sa zalozi v aktualnej kategorii, v koreni fora je $categoryId null a parameter sa do URL neprida.
$categoryId = $category != null ? $category->getId() : null;
$addUrl = $user->isLoggedIn() ? $link->url('topic.add', ['category_id' => $categoryId]) : App\Configuration::LOGIN_URL;

// Kategorie spravuje len admin (rovnaka kontrola je aj v CategoryController::authorize).
// V koreni fora moze zakladat temy tiez len admin (rovnaka kontrola je aj v TopicController::authorize).
$isAdmin = $user->isLoggedIn() && $user->getIdentity()->isAdmin();
$canAdd = $category != null || $isAdmin;
?>
<!-- Stranka fora - bez id koren fora, s id jedna kategoria. Obsah prevzaty z html/forum.html
     (Uloha 4, generovane s pomocou AI a upravene). -->

<!-- Omrvinkova navigacia -->
<nav class="breadcrumb">
    <a href="<?= $link->url('forum.index') ?>">Fórum</a>
    <?php if ($category != null) { ?>
        <?php foreach ($category->getPath() as $pathCategory) { ?>
            / <a href="<?= $link->url('forum.index', ['id' => $pathCategory->getId()]) ?>"><?= e($pathCategory->getName()) ?></a>
        <?php } ?>
    <?php } ?>
</nav>

<!-- Hlavicka kategorie - len nazov a popis, preto vyzera inak ako sekcie s obsahom pod nou -->
<section class="card category-header category-info">
    <?php if ($category != null) { ?>
        <!-- Nazov kategorie a vpravo menu ⋯ na jej spravu, ktore vidi len admin -->
        <div class="category-top">
            <h1><?= e($category->getName()) ?></h1>
            <?php if ($isAdmin) { ?>
                <details class="post-menu">
                    <summary class="btn" aria-label="Možnosti kategórie">⋯</summary>
                    <ul class="post-menu-list">
                        <li><a href="<?= $link->url('category.edit', ['id' => $category->getId()]) ?>">Upraviť</a></li>
                        <li>
                            <form method="post" action="<?= $link->url('category.delete') ?>">
                                <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                <button type="submit">Zmazať kategóriu aj s obsahom</button>
                            </form>
                        </li>
                    </ul>
                </details>
            <?php } ?>
        </div>
        <p class="category-meta">Témy: <?= $category->getTopicCount() ?> · Príspevky: <?= $category->getPostCount() ?></p>
        <p class="category-desc"><?= e($category->getDescription()) ?></p>
    <?php } else { ?>
        <h1>Fórum</h1>
        <p class="category-desc">Diskusné fórum pre včelárov. Vyberte si kategóriu alebo si prečítajte dôležité témy nižšie.</p>
    <?php } ?>

    <!-- Vyhladavaci riadok s filtrom -->
    <?php if (count($topics) > 0) { ?>
        <form class="forum-search">
            <input type="search" placeholder="Sem píšte hľadaný výraz">
            <button type="button" class="btn">Filtre</button>
            <button type="submit" class="btn btn-primary">Vyhľadaj</button>
        </form>
    <?php } ?>
</section>

<!-- Pridanie kategorie na aktualne miesto - len pre adminov -->
<?php if ($isAdmin) { ?>
    <div class="topics-toolbar">
        <a href="<?= $link->url('category.add', ['parent_id' => $categoryId]) ?>" class="btn btn-primary">Pridať kategóriu</a>
    </div>
<?php } ?>

<!-- Podkategorie - prekliky na hlbsie zanorene kategorie -->
<?php if (count($categories) > 0) { ?>
    <section class="card section-box">
        <h2 class="section-title">Kategórie</h2>
        <div class="section-body section-table">
            <table class="forum-table">
                <thead>
                <tr>
                    <th>Kategória</th>
                    <th class="count">Témy</th>
                    <th class="count">Príspevky</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $subcategory) { ?>
                    <tr>
                        <td>
                            <a href="<?= $link->url('forum.index', ['id' => $subcategory->getId()]) ?>"><?= e($subcategory->getName()) ?></a>
                            <div class="muted"><?= e($subcategory->getDescription()) ?></div>
                        </td>
                        <td class="count"><span class="badge"><?= $subcategory->getTopicCount() ?></span></td>
                        <td class="count"><span class="badge"><?= $subcategory->getPostCount() ?></span></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
<?php } ?>

<!-- Nastroje nad temami: pridanie novej temy + zoradenie -->
<div class="topics-toolbar">
    <?php if ($canAdd) { ?>
        <a href="<?= $addUrl ?>" class="btn btn-primary">Pridať novú tému</a>
    <?php } ?>
    <?php if (count($topics) > 0) { ?>
        <div class="sort">
            <span class="sort-label">Zoradiť podľa:</span>
            <button type="button" class="btn btn-primary" data-sort="created">Dátum <span class="sort-arrow">↓</span></button>
            <button type="button" class="btn" data-sort="replies">Počet odpovedí <span class="sort-arrow"></span></button>
        </div>
    <?php } ?>
</div>

<!-- Tabulka tem -->
<section class="card section-box">
    <h2 class="section-title">Témy</h2>
    <div class="section-body section-table">
        <?php if (count($topics) == 0) { ?>
            <p class="muted">Zatiaľ tu nie sú žiadne témy.</p>
        <?php } else { ?>
            <table class="topics-table">
                <thead>
                <tr>
                    <th>Autor</th>
                    <th>Téma</th>
                    <th class="count">Odpovede</th>
                    <th>Posledná odpoveď</th>
                </tr>
                </thead>
                <tbody>
                <!-- Riadky tem sa nacitaju z DB. Vytvorene s pomocou AI (Claude). -->
                <?php foreach ($topics as $topic) { ?>
                    <?php
                    $lastPost = $topic->getLastPost();
                    $postCount = $topic->getPostCount();
                    ?>
                    <!-- data- atributy cita JavaScript pri hladani a zoradovani tem -->
                    <tr data-title="<?= e($topic->getTitle()) ?>" data-author="<?= e($topic->getAuthor()) ?>"
                        data-created="<?= e($topic->getCreatedAt()) ?>" data-replies="<?= $postCount ?>">
                        <td class="author">
                            <img src="<?= $link->asset('images/logo.svg') ?>" alt="Avatar" width="32" height="32" class="avatar">
                            <a href="<?= $link->url('profile.index', ['login' => $topic->getAuthor()]) ?>"><?= e($topic->getAuthor()) ?></a>
                        </td>
                        <td>
                            <a href="<?= $link->url('forum.topic', ['id' => $topic->getId()]) ?>"><?= e($topic->getTitle()) ?></a>
                            <div class="muted">Pridané <?= date('j. n. Y', strtotime($topic->getCreatedAt())) ?></div>
                        </td>
                        <td class="count"><span class="badge"><?= $postCount ?></span></td>
                        <!-- Ziadna odpoved -> posledna odpoved sa nezobrazuje -->
                        <td class="last-reply">
                            <?php if ($lastPost != null) { ?>
                                <a href="<?= $link->url('forum.topic', ['id' => $topic->getId()]) ?>#odpoved-<?= $lastPost->getId() ?>" class="last-reply-link">
                                    <img src="<?= $link->asset('images/logo.svg') ?>" alt="Avatar" width="24" height="24" class="avatar">
                                    <span>od <?= e($lastPost->getAuthor()) ?></span>
                                </a>
                                <div class="muted"><?= date('j. n. Y', strtotime($lastPost->getCreatedAt())) ?></div>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

            <!-- Strankovanie -->
            <nav class="pagination">
                <a href="#" class="active">1</a>
                <a href="#">2</a>
                <a href="#">3</a>
            </nav>
        <?php } ?>
    </div>
</section>

<!-- Spodna info lista -->
<div class="info-bar">
    <span>Aktuálne je prihlásených: 26 užívateľov</span>
    <span>Meniny má dnes: Adrián</span>
</div>

