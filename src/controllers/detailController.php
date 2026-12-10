<?php
$error = [];
$capsule = new Models\Capsule();
$infoDate = null;
$details = [];

if (isset($_GET['id'])) {
    try {
        $capsule->setIdCapsule($_GET['id']);
    } catch (\Throwable $th) {
        $error[] = $th->getMessage();
    }
}


if (empty($error)) {
    $details = $capsule->getById();
    $infoDate = verifDate($details['date_ouverture']);
}

render('detail', false, [
    'error' => $error,
    'details' => $details,
    'infoDate' => $infoDate,
]);
