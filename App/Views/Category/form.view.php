<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $formErrors */
/** @var \App\Models\Category $category */
/** @var \App\Models\Category|null $parent */

// Pri novej kategorii $category este neexistuje, preto su polia prazdne
$id = isset($category) ? $category->getId() : '';
$name = isset($category) ? $category->getName() : '';
$description = isset($category) ? $category->getDescription() : '';
$parentId = isset($parent) ? $parent->getId() : '';
?>

<?php if (isset($formErrors)) { ?>
    <ul class="form-errors">
        <?php foreach ($formErrors as $error) { ?>
            <li><?= e($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<form method="post" action="<?= $link->url('category.save') ?>">
    <!-- Skryte id - pri novej kategorii je prazdne, pri uprave obsahuje id upravovanej kategorie -->
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <!-- Nadradena kategoria, do ktorej sa nova kategoria ulozi. Prazdna = koren fora. -->
    <input type="hidden" name="parent_id" value="<?= e($parentId) ?>">

    <label for="name">Názov:</label>
    <input type="text" id="name" name="name" value="<?= e($name) ?>" required minlength="3" maxlength="100">

    <label for="description">Popis:</label>
    <textarea id="description" name="description" rows="3" required minlength="5" maxlength="255"><?= e($description) ?></textarea>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
