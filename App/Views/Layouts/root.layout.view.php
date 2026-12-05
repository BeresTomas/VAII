<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!DOCTYPE html>
<!-- ApiForum - spolocne rozlozenie (hlavicka, navigacia, paticka). VAII, 5. tyzden. -->
<!-- Prevzate z html/index.html, ktore bolo generovane s pomocou AI (Claude) a upravene. -->
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= App\Configuration::APP_NAME ?> – Diskusné fórum pre včelárov</title>
    <link rel="icon" type="image/svg+xml" href="<?= $link->asset('images/logo.svg') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
    <script src="<?= $link->asset('js/script.js') ?>"></script>
</head>
<body>

<!-- Hlavicka s logom a navigaciou -->
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= $link->url('home.index') ?>">
            <img src="<?= $link->asset('images/logo.svg') ?>" alt="Logo ApiForum" width="40" height="40">
            <span class="logo-text">ApiForum</span>
        </a>
        <!-- Hladanie v celom fore. GET formular by ?c=...&a=... z action zahodil, preto su c a a v skrytych poliach. -->
        <form class="search-form header-search" method="get" action="<?= $link->url('forum.search') ?>"
              data-search-url="<?= $link->url('forum.search') ?>">
            <input type="hidden" name="c" value="forum">
            <input type="hidden" name="a" value="search">
            <input type="search" name="q" placeholder="Hľadať vo fóre" required minlength="2">
            <button type="submit" class="btn">Hľadať</button>
        </form>
        <nav class="main-nav">
            <ul>
                <li><a href="<?= $link->url('forum.index') ?>">Fórum</a></li>
                <li><a href="<?= $link->url('announcement.index') ?>">Oznamy</a></li>
                <li><a href="<?= $link->url('gallery.index') ?>">Galéria</a></li>
                <li><a href="#">Viac</a></li>
                <!-- Prihlaseny vidi profilovku a meno (preklik na profil) a Odhlasit, ostatni Login.
                     Pridane s pomocou AI (Claude). -->
                <?php if ($user->isLoggedIn()) { ?>
                    <li>
                        <a href="<?= $link->url('profile.index') ?>" class="nav-user">
                            <img src="<?= $link->asset('images/logo.svg') ?>" alt="" width="32" height="32" class="avatar">
                            <span><?= e($user->getName()) ?></span>
                        </a>
                    </li>
                    <li><a href="<?= $link->url('auth.logout') ?>" class="nav-login">Odhlásiť</a></li>
                <?php } else { ?>
                    <li><a href="<?= App\Configuration::LOGIN_URL ?>" class="nav-login">Login</a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>

<!-- Hlavny obsah stranky - sem framework vlozi vystup pohladu -->
<main class="container">
    <?= $contentHTML ?>
</main>

<!-- Paticka -->
<footer class="site-footer">
    <div class="container footer-inner">
        <ul class="footer-links">
            <li><a href="#">Podmienky používania</a></li>
            <li><a href="#">Ochrana osobných údajov</a></li>
            <li><a href="#">Kontakty</a></li>
        </ul>
        <p class="copyright">© <?= date('Y') ?> ApiForum</p>
    </div>
</footer>

</body>
</html>
