<?php ob_start() ?>

<h1>Acceder a vos capsules</h1>

<section class="card">
	<?php foreach ($capsules as $capsule) { ?>
		<a href="detail?id=<?= $capsule['id_capsule'] ?>">
			<div class="card-capsule">
				<h2><?= $capsule['titre'] ?></h2>
				<div>
					<p><?= $capsule['auteur'] ?></p>
					<p><?= $capsule['destinataire'] ?></p>
					<p><?= $capsule['date_ouverture'] ?></p>
				</div>
				<div class="<?php if (verifDate($capsule['date_ouverture'])) {
						echo 'card-capsule__ouvert';
					 }else {
						echo 'card-capsule__fermer';
					 } ?>">
					<p><?php if (verifDate($capsule['date_ouverture'])) {
						echo 'la capsuke est prête a être lue';
					 }else {
						echo 'la capsule est actuellement fermer';
					 } ?></p>
				</div>
			</div>
		</a>

	<?php } ?>
</section>

<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'page/index',
	'content' => ob_get_clean(),
]);
?>