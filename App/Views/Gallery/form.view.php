<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $formErrors */
/** @var \App\Models\Photo $photo */

// Pri novej fotke $photo este neexistuje (alebo este nema id), preto su polia prazdne
$id = isset($photo) && $photo->getId() != null ? $photo->getId() : '';
$title = isset($photo) ? $photo->getTitle() : '';
$description = isset($photo) ? $photo->getDescription() : '';
?>

<?php if (isset($formErrors)) { ?>
    <ul class="form-errors">
        <?php foreach ($formErrors as $error) { ?>
            <li><?= e($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<!-- enctype="multipart/form-data" je potrebny, aby formular poslal aj subor -->
<form method="post" action="<?= $link->url('gallery.save') ?>" enctype="multipart/form-data">
    <!-- Skryte id - pri novej fotke je prazdne, pri uprave obsahuje id upravovanej fotky -->
    <input type="hidden" name="id" value="<?= e($id) ?>">

    <label for="title">Názov:</label>
    <input type="text" id="title" name="title" value="<?= e($title) ?>" required minlength="3" maxlength="100">

    <label for="description">Popis (nepovinný):</label>
    <textarea id="description" name="description" rows="4" maxlength="500"><?= e($description) ?></textarea>

    <!-- Subor je povinny len pri novej fotke, pri uprave ostane povodny, ak sa nevyberie novy -->
    <?php if ($id == '') { ?>
        <label for="picture">Fotka (JPG alebo PNG, najviac 10 MB):</label>
        <input type="file" id="picture" name="picture" accept="image/jpeg,image/png" required>
    <?php } else { ?>
        <label for="picture">Nová fotka (nepovinné, JPG alebo PNG, najviac 10 MB):</label>
        <input type="file" id="picture" name="picture" accept="image/jpeg,image/png">
    <?php } ?>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
