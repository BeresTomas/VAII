<?php

// Vytvorene s pomocou AI (Claude).
// Formular odpovede - vklada sa do add.view.php (nova odpoved s chybami) a edit.view.php (uprava odpovede).

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var array $formErrors */
/** @var \App\Models\Post $post */
/** @var \App\Models\Topic[] $topics */
?>

<?php if (isset($formErrors)) { ?>
    <ul class="form-errors">
        <?php foreach ($formErrors as $error) { ?>
            <li><?= e($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>

<form method="post" action="<?= $link->url('post.save') ?>" class="editor-form"
      data-preview-url="<?= $link->url('post.preview') ?>">
    <!-- Skryte id - pri novej odpovedi je prazdne, pri uprave obsahuje id upravovanej odpovede -->
    <input type="hidden" name="id" value="<?= e($post->getId()) ?>">

    <!-- Moderator moze odpoved presunut do inej temy, ostatnym sa posle len jej povodna tema -->
    <?php if ($user->getIdentity()->isModerator()) { ?>
        <label for="topic_id">Téma</label>
        <select id="topic_id" name="topic_id" required>
            <option value="">-- vyberte tému --</option>
            <?php foreach ($topics as $topicOption) { ?>
                <option value="<?= $topicOption->getId() ?>" <?= $topicOption->getId() == $post->getTopicId() ? 'selected' : '' ?>>
                    <?= e($topicOption->getTitle()) ?>
                </option>
            <?php } ?>
        </select>
    <?php } else { ?>
        <input type="hidden" name="topic_id" value="<?= $post->getTopicId() ?>">
    <?php } ?>

    <label for="text">Text odpovede</label>
    <textarea id="text" name="text" rows="8" required minlength="5" maxlength="5000"><?= e($post->getText()) ?></textarea>

    <button type="submit" class="btn btn-primary">Uložiť</button>
</form>
