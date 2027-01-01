<?php

// Vytvorene s pomocou AI (Claude).
// Spolocny formular pre pridanie aj upravu temy - vklada sa do add.view.php a edit.view.php.

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $formErrors */
/** @var \App\Models\Topic $topic */
/** @var \App\Models\Category|null $category */

// Pri novej teme $topic este neexistuje, preto su polia prazdne
$id = isset($topic) ? $topic->getId() : '';
$title = isset($topic) ? $topic->getTitle() : '';
$text = isset($topic) ? $topic->getText() : '';
$categoryId = isset($category) ? $category->getId() : '';
?>

<?php if (isset($formErrors)) { ?>
    <ul class="form-errors">
        <?php foreach ($formErrors as $error) { ?>
            <li><?= e($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<form method="post" action="<?= $link->url('topic.save') ?>" class="editor-form"
      data-preview-url="<?= $link->url('post.preview') ?>">
    <!-- Skryte id - pri novej teme je prazdne, pri uprave obsahuje id upravovanej temy -->
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <!-- Kategoria, do ktorej sa nova tema ulozi. Prazdna = koren fora. -->
    <input type="hidden" name="category_id" value="<?= e($categoryId) ?>">

    <label for="title">Názov:</label>
    <input type="text" id="title" name="title" value="<?= e($title) ?>" required minlength="5" maxlength="150">

    <label for="text">Text:</label>
    <textarea id="text" name="text" rows="8" required minlength="10" maxlength="10000"><?= e($text) ?></textarea>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
