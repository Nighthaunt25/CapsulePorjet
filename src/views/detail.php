<?php ob_start(); ?>

<h1><?= $details['titre'] ?></h1>

<div>
    <p><?= $details['auteur'] ?></p>
    <p><?= $details['destinataire'] ?></p>
</div>
<div>
    <?php if ($infoDate) { ?>
        <p><?= $details['message'] ?></p>
    <?php } else { ?>
        <p>ouverture de la capsule le <?= $details['date_ouverture'] ?></p>
    <?php } ?>
</div>


<?php
render('default', true, [
    'title' => 'Détails',
    'css' => 'page/detail',
    'content' => ob_get_clean(),
]);
?>