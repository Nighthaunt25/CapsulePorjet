<?php

use Models\Capsule;

$error = [];
$capsule = new Models\Capsule();
$capsules = [];
$infoDate = null;

$capsules = $capsule->getAll();


render('index', false, [
	'error' => $error,
	'capsules'=> $capsules,
]);
