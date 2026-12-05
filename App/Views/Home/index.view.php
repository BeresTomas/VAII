<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var \App\Models\Topic[] $latestTopics */
/** @var \App\Models\Announcement[] $notices */
/** @var \App\Models\Photo[] $photos */
?>
<!-- Uvodna stranka - obsah prevzaty z html/index.html (Uloha 4, generovane s pomocou AI a upravene). -->

<!-- Uvitanie: text s tlacidlami vlavo, fotka ulov vpravo.
     Fotky su z Wikimedia Commons pod licenciou CC BY-SA, autor a zdroj su pod kazdou fotkou. -->
<section class="hero">
    <div class="hero-text">
        <h1>Vitajte na ApiForum</h1>
        <p>Diskusné fórum pre včelárov zo Slovenska a Česka. Pýtajte sa, poraďte ostatným a podeľte sa o skúsenosti zo včelnice.</p>
        <div class="hero-buttons">
            <a href="<?= $link->url('forum.index') ?>" class="btn btn-primary">Prejsť do fóra</a>
            <?php if ($user->isLoggedIn()) { ?>
                <a href="<?= $link->url('profile.index') ?>" class="btn">Môj profil</a>
            <?php } else { ?>
                <a href="<?= $link->url('auth.register') ?>" class="btn">Zaregistrovať sa</a>
            <?php } ?>
        </div>
    </div>
    <figure class="hero-photo">
        <img src="<?= $link->asset('images/home/ule.jpg') ?>" alt="Rad farebných úľov na lúke" width="960" height="617">
        <figcaption>Foto: <a href="https://commons.wikimedia.org/wiki/File:Ruches_Haute-Savoie.jpg">Myrabella</a>, CC BY-SA 3.0, Wikimedia Commons</figcaption>
    </figure>
</section>

<!-- Dvojstlpcove rozlozenie: obsah + bocny panel -->
<div class="layout">

    <!-- Lavy stlpec: hlavny obsah -->
    <div class="content">
        <article class="card">
            <h2>Vitajte v komunite</h2>
            <p>
                ApiForum spája začínajúcich aj skúsených včelárov. Nájdete tu rady k chovu matiek, liečeniu
                včiel a spracovaniu medu, oznamy zo zväzu aj bazár s náradím a včelstvami. Prečítať si môže
                každý, témy a odpovede môžu pridávať prihlásení.
            </p>
        </article>

        <!-- Karty s fotkou - preklik do kategorii z ukazkovych dat (Zacinajuci vcelar = 2, Liecenie vciel = 4) -->
        <div class="block-row">
            <article class="card photo-card">
                <img src="<?= $link->asset('images/home/vcelar.jpg') ?>" alt="Včelár drží rámik so včelami" width="500" height="667">
                <h3><a href="<?= $link->url('forum.index', ['id' => 2]) ?>">Začínajúci včelár</a></h3>
                <p>Prvá zima, výber úľa, prvé prehliadky – otázky a rady pre tých, čo so včelami začínajú.</p>
                <p class="photo-credit">Foto: <a href="https://commons.wikimedia.org/wiki/File:Beekeeper_holding_frame_at_El_Sol_Winery.jpg">Grendelkhan</a>, CC BY-SA 4.0, Wikimedia Commons</p>
            </article>
            <article class="card photo-card">
                <img src="<?= $link->asset('images/home/plast.jpg') ?>" alt="Plást s vajíčkami a larvami včiel" width="500" height="375">
                <h3><a href="<?= $link->url('forum.index', ['id' => 4]) ?>">Liečenie včiel</a></h3>
                <p>Varroáza, mor včelieho plodu, nosematóza – ako choroby rozpoznať, liečiť a predchádzať im.</p>
                <p class="photo-credit">Foto: <a href="https://commons.wikimedia.org/wiki/File:Bienenwabe_mit_Eiern_und_Brut_5.jpg">Waugsberg</a>, CC BY-SA 3.0, Wikimedia Commons</p>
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

        <!-- Oznamy (z DB): pripnute prve, pod nazvom termin alebo datum a autor -->
        <section class="card">
            <h3><a href="<?= $link->url('announcement.index') ?>">Najnovšie oznamy</a></h3>
            <ul class="notice-list">
                <?php foreach ($notices as $notice) { ?>
                    <?php $daysLeft = $notice->getDaysLeft(); ?>
                    <li>
                        <a href="<?= $link->url('announcement.show', ['id' => $notice->getId()]) ?>"><?= e($notice->getTitle()) ?></a>
                        <?php if (!is_null($daysLeft) && $daysLeft >= 0) { ?>
                            <div class="deadline notice-meta">do <?= date('j. n.', strtotime($notice->getDeadline())) ?> · <?= $notice->getDaysLeftText() ?></div>
                        <?php } else { ?>
                            <div class="muted"><?= date('j. n. Y', strtotime($notice->getCreatedAt())) ?> · <?= e($notice->getAuthor()) ?></div>
                        <?php } ?>
                    </li>
                <?php } ?>
            </ul>
        </section>

        <!-- Najnovsie fotky z galerie - kazda vedie na svoj detail -->
        <section class="card">
            <h3><a href="<?= $link->url('gallery.index') ?>">Galéria</a></h3>
            <div class="gallery-mini">
                <?php foreach ($photos as $photo) { ?>
                    <a href="<?= $link->url('gallery.photo', ['id' => $photo->getId()]) ?>">
                        <img src="<?= App\Configuration::UPLOAD_URL . e($photo->getFilename()) ?>" alt="<?= e($photo->getTitle()) ?>"
                             width="60" height="60" class="photo">
                    </a>
                <?php } ?>
            </div>
        </section>
    </aside>

</div>
