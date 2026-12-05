<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Announcement $announcement */
/** @var \App\Models\AnnouncementComment[] $comments */
/** @var \App\Models\Announcement[] $others */

$daysLeft = $announcement->getDaysLeft();
$isAdmin = $user->isLoggedIn() && $user->getIdentity()->isAdmin();
?>

<nav class="breadcrumb">
    <a href="<?= $link->url('announcement.index') ?>">Oznamy</a> / <span><?= e($announcement->getTitle()) ?></span>
</nav>

<div class="layout">
    <div class="content">
        <!-- Oznam: stitky, nadpis, autor a datum, termin a text -->
        <article class="card ann-detail">
            <div class="ann-labels">
                <?php if ($announcement->getPinned() == 1) { ?>
                    <span class="label label-pinned">Pripnuté</span>
                <?php } ?>
                <span class="label label-<?= e($announcement->getType()) ?>"><?= $announcement->getTypeName() ?></span>
            </div>
            <div class="category-top">
                <h1><?= e($announcement->getTitle()) ?></h1>
                <?php if ($isAdmin) { ?>
                    <details class="post-menu">
                        <summary class="btn" aria-label="Možnosti oznamu">⋯</summary>
                        <ul class="post-menu-list">
                            <li><a href="<?= $link->url('announcement.edit', ['id' => $announcement->getId()]) ?>">Upraviť</a></li>
                            <li>
                                <form method="post" action="<?= $link->url('announcement.delete') ?>">
                                    <input type="hidden" name="id" value="<?= $announcement->getId() ?>">
                                    <button type="submit">Zmazať oznam</button>
                                </form>
                            </li>
                        </ul>
                    </details>
                <?php } ?>
            </div>
            <p class="muted">
                <a href="<?= $link->url('profile.index', ['login' => $announcement->getAuthor()]) ?>"><?= e($announcement->getAuthor()) ?></a>
                · zverejnené <?= date('j. n. Y', strtotime($announcement->getCreatedAt())) ?>
            </p>

            <?php if (!is_null($daysLeft) && $daysLeft >= 0) { ?>
                <div class="due-box">
                    <strong><?= $daysLeft ?></strong>
                    <div><b><?= $announcement->getDaysWord() ?> do termínu</b><br>Termín je do <?= date('j. n. Y', strtotime($announcement->getDeadline())) ?>.</div>
                </div>
            <?php } elseif (!is_null($daysLeft)) { ?>
                <p><span class="deadline deadline-past">termín <?= date('j. n. Y', strtotime($announcement->getDeadline())) ?> uplynul</span></p>
            <?php } ?>

            <div class="post-text"><?= App\Helpers\BbCode::toHtml($announcement->getText()) ?></div>
        </article>

        <!-- Kratke reakcie pod oznamom, najstarsia hore -->
        <section class="card section-box" id="reakcie">
            <h2 class="section-title">Reakcie (<span class="comment-count"><?= count($comments) ?></span>)</h2>
            <div class="section-body">
                <div class="comment-list">
                    <?php if (count($comments) == 0) { ?>
                        <p class="muted comment-empty">Zatiaľ tu nie sú žiadne reakcie.</p>
                    <?php } ?>
                    <?php foreach ($comments as $comment) { ?>
                        <article class="comment">
                            <p class="comment-head">
                                <a href="<?= $link->url('profile.index', ['login' => $comment->getAuthor()]) ?>"><?= e($comment->getAuthor()) ?></a>
                                <span class="muted">· <?= date('j. n. Y', strtotime($comment->getCreatedAt())) ?></span>
                            </p>
                            <p><?= e($comment->getText()) ?></p>
                        </article>
                    <?php } ?>
                </div>

                <!-- Reagovat mozu len prihlaseni -->
                <?php if ($user->isLoggedIn()) { ?>
                    <form class="reply-form comment-form" method="post" action="<?= $link->url('announcement.comment') ?>">
                        <input type="hidden" name="id" value="<?= $announcement->getId() ?>">
                        <label for="comment-text">Vaša reakcia:</label>
                        <textarea id="comment-text" name="text" rows="3" required minlength="2" maxlength="500"
                                  placeholder="Napíšte krátku reakciu…"></textarea>
                        <div class="comment-form-foot">
                            <span class="muted">Max. 500 znakov</span>
                            <button type="submit" class="btn btn-primary">Odoslať</button>
                        </div>
                    </form>
                <?php } else { ?>
                    <p class="comment-login">
                        <a href="<?= App\Configuration::LOGIN_URL ?>">Prihláste sa</a>, aby ste mohli reagovať.
                    </p>
                <?php } ?>
            </div>
        </section>
    </div>

    <aside class="sidebar">
        <section class="card">
            <h3>Ďalšie oznamy</h3>
            <ul class="notice-list">
                <?php foreach ($others as $other) { ?>
                    <li>
                        <a href="<?= $link->url('announcement.show', ['id' => $other->getId()]) ?>"><?= e($other->getTitle()) ?></a>
                        <div class="muted"><?= date('j. n. Y', strtotime($other->getCreatedAt())) ?></div>
                    </li>
                <?php } ?>
            </ul>
        </section>
    </aside>
</div>
