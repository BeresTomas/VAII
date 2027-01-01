<?php

// Vytvorene s pomocou AI (Claude).
// Spolocny formular pre pridanie aj upravu temy - vklada sa do add.view.php a edit.view.php.

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Topic $topic */
// Pri novej teme je $topic prazdny objekt, preto su aj polia prazdne
?>

<?php require __DIR__ . '/../Layouts/formErrors.view.php' ?>

<form method="post" action="<?= $link->url('topic.save') ?>" class="editor-form"
      data-preview-url="<?= $link->url('post.preview') ?>">
    <!-- Skryte id - pri novej teme je prazdne, pri uprave obsahuje id upravovanej temy -->
    <input type="hidden" name="id" value="<?= e($topic->getId()) ?>">
    <!-- Kategoria, do ktorej sa nova tema ulozi. Prazdna = koren fora. -->
    <input type="hidden" name="category_id" value="<?= e($topic->getCategoryId()) ?>">

    <label for="title">Názov:</label>
    <input type="text" id="title" name="title" value="<?= e($topic->getTitle()) ?>" required minlength="5" maxlength="150">

    <label for="text">Text:</label>
    <textarea id="text" name="text" rows="8" required minlength="10" maxlength="10000"><?= e($topic->getText()) ?></textarea>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
