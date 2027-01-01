<?php

// Vytvorene s pomocou AI (Claude).
// Zaciatok omrvinkovej navigacie vo fore: Fórum / kategoria / podkategoria. Vklada sa do stranok fora.

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Category[] $path */
?>
<a href="<?= $link->url('forum.index') ?>">Fórum</a>
<?php foreach ($path as $pathCategory) { ?>
    / <a href="<?= $link->url('forum.index', ['id' => $pathCategory->getId()]) ?>"><?= e($pathCategory->getName()) ?></a>
<?php } ?>
