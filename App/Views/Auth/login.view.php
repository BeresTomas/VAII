<?php

// Upravene s pomocou AI (Claude).

/** @var string|null $message */
/** @var string $username */
/** @var string $back */
/** @var \Framework\Support\LinkGenerator $link */
?>

<section class="card reply-form auth-form">
    <h1>Prihlásenie</h1>

    <?php if ($message != null) { ?>
        <ul class="form-errors">
            <li><?= e($message) ?></li>
        </ul>
    <?php } ?>

    <form method="post" action="<?= $link->url('auth.login') ?>">
        <!-- Stranka, na ktoru sa pouzivatel po prihlaseni vrati -->
        <input type="hidden" name="back" value="<?= e($back) ?>">

        <label for="username">Prihlasovacie meno</label>
        <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>

        <label for="password">Heslo</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" name="submit" class="btn btn-primary">Prihlásiť sa</button>
    </form>

    <p class="muted">Nemáte účet? <a href="<?= $link->url('auth.register') ?>">Zaregistrujte sa.</a></p>
</section>
