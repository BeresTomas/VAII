<?php

// Vytvorene s pomocou AI (Claude).
// Zoznam chyb nad formularom. Ked formular este nebol odoslany, $formErrors neexistuje a nic sa nevypise.

/** @var array $formErrors */
?>
<?php if (isset($formErrors) && count($formErrors) > 0) { ?>
    <ul class="form-errors">
        <?php foreach ($formErrors as $error) { ?>
            <li><?= e($error) ?></li>
        <?php } ?>
    </ul>
<?php } ?>
