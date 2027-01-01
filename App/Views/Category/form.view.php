<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category $category */
// Pri novej kategorii je $category prazdny objekt, preto su aj polia prazdne
?>

<?php require __DIR__ . '/../Layouts/formErrors.view.php' ?>

<form method="post" action="<?= $link->url('category.save') ?>">
    <!-- Skryte id - pri novej kategorii je prazdne, pri uprave obsahuje id upravovanej kategorie -->
    <input type="hidden" name="id" value="<?= e($category->getId()) ?>">
    <!-- Nadradena kategoria, do ktorej sa nova kategoria ulozi. Prazdna = koren fora. -->
    <input type="hidden" name="parent_id" value="<?= e($category->getParentId()) ?>">

    <label for="name">Názov:</label>
    <input type="text" id="name" name="name" value="<?= e($category->getName()) ?>" required minlength="3" maxlength="100">

    <label for="description">Popis:</label>
    <textarea id="description" name="description" rows="3" required minlength="5" maxlength="255"><?= e($category->getDescription()) ?></textarea>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
