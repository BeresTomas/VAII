<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Announcement[] $announcements */

$isAdmin = $user->isLoggedIn() && $user->getIdentity()->isAdmin();
?>

<section class="card category-header category-info">
    <h1>Oznamy</h1>
    <p class="category-desc">Správy od vedenia zväzu a fóra.</p>
</section>

<!-- Pridanie oznamu - len pre adminov -->
<?php if ($isAdmin) { ?>
    <div class="topics-toolbar">
        <a href="<?= $link->url('announcement.add') ?>" class="btn btn-primary">Pridať oznam</a>
    </div>
<?php } ?>

<?php if (count($announcements) == 0) { ?>
    <p class="muted">Zatiaľ tu nie sú žiadne oznamy.</p>
<?php } ?>

<!-- Karty oznamov, pripnute navrchu -->
<?php foreach ($announcements as $announcement) { ?>
    <?php
    // Pripnuty oznam ma oranzovy ramik
    $cardClass = 'card ann-card';
    if ($announcement->getPinned() == 1) {
        $cardClass = $cardClass . ' ann-pinned';
    }
    // Uryvok: text bez BBCode znaciek, najviac 160 znakov
    $plainText = strip_tags(App\Helpers\BbCode::toHtml($announcement->getText()));
    $excerpt = mb_substr($plainText, 0, 160);
    if (mb_strlen($plainText) > 160) {
        $excerpt = $excerpt . '…';
    }
    ?>
    <article class="<?= $cardClass ?>">
        <!-- Kalendarik s datumom zverejnenia -->
        <div class="ann-date">
            <span class="ann-date-month"><?= $announcement->getMonthName() ?></span>
            <span class="ann-date-day"><?= date('j', strtotime($announcement->getCreatedAt())) ?></span>
            <span class="ann-date-year"><?= date('Y', strtotime($announcement->getCreatedAt())) ?></span>
        </div>
        <div class="ann-main">
            <div class="ann-labels">
                <?php if ($announcement->getPinned() == 1) { ?>
                    <span class="label label-pinned">Pripnuté</span>
                <?php } ?>
                <span class="label label-<?= e($announcement->getType()) ?>"><?= $announcement->getTypeName() ?></span>
            </div>
            <h2 class="ann-title">
                <a href="<?= $link->url('announcement.show', ['id' => $announcement->getId()]) ?>"><?= e($announcement->getTitle()) ?></a>
            </h2>
            <p class="ann-excerpt"><?= e($excerpt) ?></p>
            <p class="muted ann-author"><?= e($announcement->getAuthor()) ?> · reakcie: <?= $announcement->getCommentCount() ?></p>
        </div>
    </article>
<?php } ?>
