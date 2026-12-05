<?php

// Vytvorene s pomocou AI (Claude).

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $formErrors */
/** @var \App\Models\Announcement $announcement */

// Pri novom ozname $announcement este neexistuje, preto su polia prazdne
$id = isset($announcement) ? $announcement->getId() : '';
$title = isset($announcement) ? $announcement->getTitle() : '';
$type = isset($announcement) ? $announcement->getType() : '';
$deadline = isset($announcement) ? $announcement->getDeadline() : '';
$pinned = isset($announcement) ? $announcement->getPinned() : 0;
$text = isset($announcement) ? $announcement->getText() : '';
?>

<?php if (isset($formErrors)) { ?>
    <ul class="form-errors">
        <?php foreach ($formErrors as $error) { ?>
            <li><?= e($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<form method="post" action="<?= $link->url('announcement.save') ?>" class="editor-form"
      data-preview-url="<?= $link->url('post.preview') ?>">
    <!-- Skryte id - pri novom ozname je prazdne, pri uprave obsahuje id upravovaneho oznamu -->
    <input type="hidden" name="id" value="<?= e($id) ?>">

    <label for="title">Názov:</label>
    <input type="text" id="title" name="title" value="<?= e($title) ?>" required minlength="5" maxlength="150">

    <label for="type">Typ:</label>
    <select id="type" name="type" required>
        <option value="">-- vyberte typ --</option>
        <option value="termin" <?= ($type == 'termin') ? 'selected' : '' ?>>Termín</option>
        <option value="skolenie" <?= ($type == 'skolenie') ? 'selected' : '' ?>>Školenie</option>
        <option value="zvaz" <?= ($type == 'zvaz') ? 'selected' : '' ?>>Zväz</option>
    </select>

    <label for="deadline">Termín (nepovinný):</label>
    <input type="date" id="deadline" name="deadline" value="<?= e($deadline) ?>">

    <label class="checkbox-label">
        <input type="checkbox" name="pinned" value="1" <?= ($pinned == 1) ? 'checked' : '' ?>> Pripnúť navrch
    </label>

    <label for="text">Text:</label>
    <textarea id="text" name="text" rows="8" required minlength="10"><?= e($text) ?></textarea>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
