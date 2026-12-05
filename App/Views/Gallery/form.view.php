<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $formErrors */
/** @var \App\Models\Photo $photo */

// Pri novej fotke $photo este neexistuje, preto su polia prazdne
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
    <label for="title">Názov:</label>
    <input type="text" id="title" name="title" value="<?= e($title) ?>" required minlength="3" maxlength="100">

    <label for="description">Popis (nepovinný):</label>
    <textarea id="description" name="description" rows="4" maxlength="500"><?= e($description) ?></textarea>

    <label for="picture">Fotka (JPG alebo PNG, najviac 10 MB):</label>
    <input type="file" id="picture" name="picture" accept="image/jpeg,image/png" required>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
