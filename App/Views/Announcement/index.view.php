<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Topic[] $announcements */

$isAdmin = $user->isLoggedIn() && $user->getIdentity()->isAdmin();
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('home.index') ?>">Úvod</a> / <span>Oznamy</span>
</nav>

<section class="card category-header category-info">
    <h1>Oznamy</h1>
    <p class="category-desc">Správy od vedenia zväzu a fóra.</p>
</section>

<!-- Pridanie oznamu = nova tema v kategorii Oznamy, len pre adminov -->
<?php if ($isAdmin) { ?>
    <div class="topics-toolbar">
        <a href="<?= $link->url('topic.add', ['category_id' => App\Configuration::ANNOUNCEMENTS_CATEGORY_ID]) ?>" class="btn btn-primary">Pridať oznam</a>
    </div>
<?php } ?>

<?php if (count($announcements) == 0) { ?>
    <p class="muted">Zatiaľ tu nie sú žiadne oznamy.</p>
<?php } ?>

<!-- Karty oznamov, najnovsi hore. Klik otvori normalnu stranku temy. -->
<?php foreach ($announcements as $announcement) { ?>
    <article class="card ann-card">
        <!-- Kalendarik s datumom zverejnenia -->
        <div class="ann-date">
            <span class="ann-date-month"><?= $announcement->getMonthName() ?></span>
            <span class="ann-date-day"><?= date('j', strtotime($announcement->getCreatedAt())) ?></span>
            <span class="ann-date-year"><?= date('Y', strtotime($announcement->getCreatedAt())) ?></span>
        </div>
        <div class="ann-main">
            <h2 class="ann-title">
                <a href="<?= $link->url('forum.topic', ['id' => $announcement->getId()]) ?>"><?= e($announcement->getTitle()) ?></a>
            </h2>
            <p class="ann-excerpt"><?= e($announcement->getExcerpt()) ?></p>
            <p class="muted ann-author"><?= e($announcement->getAuthor()) ?> · odpovede: <?= $announcement->getPostCount() ?></p>
        </div>
    </article>
<?php } ?>
