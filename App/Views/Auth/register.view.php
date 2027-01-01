<?php

// Vytvorene s pomocou AI (Claude).

/** @var string $login */
/** @var string $bio */
/** @var array $formErrors */
/** @var \Framework\Support\LinkGenerator $link */
?>

<section class="card reply-form auth-form">
    <h1>Registrácia</h1>

    <?php if (count($formErrors) > 0) { ?>
        <ul class="form-errors">
            <?php foreach ($formErrors as $error) { ?>
                <li><?= e($error) ?></li>
            <?php } ?>
        </ul>
    <?php } ?>

    <form method="post" action="<?= $link->url('auth.register') ?>">
        <label for="login">Prihlasovacie meno</label>
        <input type="text" id="login" name="login" value="<?= e($login) ?>" required minlength="3" maxlength="30">

        <label for="password">Heslo</label>
        <input type="password" id="password" name="password" required minlength="6">

        <label for="password_again">Heslo znova</label>
        <input type="password" id="password_again" name="password_again" required minlength="6">

        <label for="bio">O mne (nepovinné)</label>
        <textarea id="bio" name="bio" rows="3" maxlength="500"><?= e($bio) ?></textarea>

        <button type="submit" class="btn btn-primary">Zaregistrovať sa</button>
    </form>

    <p class="muted">Už máte účet? <a href="<?= $link->url('auth.login') ?>">Prihláste sa.</a></p>
</section>
