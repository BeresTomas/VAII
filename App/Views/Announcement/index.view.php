<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Announcement[] $announcements */
/** @var \App\Models\Announcement[] $upcoming */
/** @var string $type */

$isAdmin = $user->isLoggedIn() && $user->getIdentity()->isAdmin();
?>

<section class="card category-header category-info">
    <h1>Oznamy</h1>
    <p class="category-desc">Správy a termíny od vedenia zväzu a fóra.</p>
</section>

<!-- Pridanie oznamu (len admin) a filter podla typu - obycajne odkazy, aktualny typ je zvyrazneny -->
<div class="topics-toolbar">
    <?php if ($isAdmin) { ?>
        <a href="<?= $link->url('announcement.add') ?>" class="btn btn-primary">Pridať oznam</a>
    <?php } ?>
    <div class="sort">
        <span class="sort-label">Zobraziť:</span>
        <a href="<?= $link->url('announcement.index') ?>" class="btn <?= ($type == '') ? 'btn-primary' : '' ?>">Všetky</a>
        <a href="<?= $link->url('announcement.index', ['type' => 'termin']) ?>" class="btn <?= ($type == 'termin') ? 'btn-primary' : '' ?>">Termíny</a>
        <a href="<?= $link->url('announcement.index', ['type' => 'skolenie']) ?>" class="btn <?= ($type == 'skolenie') ? 'btn-primary' : '' ?>">Školenia</a>
        <a href="<?= $link->url('announcement.index', ['type' => 'zvaz']) ?>" class="btn <?= ($type == 'zvaz') ? 'btn-primary' : '' ?>">Zväz</a>
    </div>
</div>

<div class="layout">
    <!-- Lavy stlpec: karty oznamov, pripnute navrchu -->
    <div class="content">
        <?php if (count($announcements) == 0) { ?>
            <p class="muted">Zatiaľ tu nie sú žiadne oznamy.</p>
        <?php } ?>
        <?php foreach ($announcements as $announcement) { ?>
            <?php
            $daysLeft = $announcement->getDaysLeft();
            // Pripnuty oznam ma oranzovy ramik, oznam s uplynulym terminom je stlmeny
            $cardClass = 'card ann-card';
            if ($announcement->getPinned() == 1) {
                $cardClass = $cardClass . ' ann-pinned';
            }
            if (!is_null($daysLeft) && $daysLeft < 0) {
                $cardClass = $cardClass . ' ann-past';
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
                    <div class="ann-foot">
                        <?php if (!is_null($daysLeft) && $daysLeft >= 0) { ?>
                            <span class="deadline">do <?= date('j. n. Y', strtotime($announcement->getDeadline())) ?> · <?= $announcement->getDaysLeftText() ?></span>
                        <?php } elseif (!is_null($daysLeft)) { ?>
                            <span class="deadline deadline-past">termín <?= date('j. n. Y', strtotime($announcement->getDeadline())) ?> uplynul</span>
                        <?php } else { ?>
                            <span></span>
                        <?php } ?>
                        <span class="muted"><?= e($announcement->getAuthor()) ?> · reakcie: <?= $announcement->getCommentCount() ?></span>
                    </div>
                </div>
            </article>
        <?php } ?>
    </div>

    <!-- Pravy stlpec: najblizsie terminy s poctom dni -->
    <aside class="sidebar">
        <section class="card">
            <h3>Blížiace sa termíny</h3>
            <?php if (count($upcoming) == 0) { ?>
                <p class="muted">Žiadne blížiace sa termíny.</p>
            <?php } ?>
            <ul class="countdown">
                <?php foreach ($upcoming as $soon) { ?>
                    <li>
                        <span class="countdown-days"><?= $soon->getDaysLeft() ?><small><?= $soon->getDaysWord() ?></small></span>
                        <span>
                            <a href="<?= $link->url('announcement.show', ['id' => $soon->getId()]) ?>"><?= e($soon->getTitle()) ?></a><br>
                            <span class="muted">do <?= date('j. n. Y', strtotime($soon->getDeadline())) ?></span>
                        </span>
                    </li>
                <?php } ?>
            </ul>
        </section>
    </aside>
</div>
