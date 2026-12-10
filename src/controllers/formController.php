<?php
$error = [];
$capsule = new Models\Capsule();
$theme = new Models\Theme();

if (isset($_POST['titre'])) {
    try {
        $capsule->setTitre($_POST["titre"]);
    } catch (\Throwable $th) {
        $error['titre'] = $th->getMessage();
    }
    try {
        $capsule->setAuteur($_POST["auteur"]);
    } catch (\Throwable $th) {
        $error['auteur'] = $th->getMessage();
    }
    try {
        $capsule->setDestinataire($_POST["destinataire"]);
    } catch (\Throwable $th) {
        $error['destinataire'] = $th->getMessage();
    }
    try {
        $capsule->setMessage($_POST["message"]);
    } catch (\Throwable $th) {
        $error['message'] = $th->getMessage();
    }
    try {
        $theme->setNomTheme($_POST['theme']);
    } catch (\Throwable $th) {
        $error['theme'] = $th->getMessage();
    }
    try {
        $capsule->setIdTheme((int)$theme->getThemeByName());
    } catch (\Throwable $th) {
        $error['idTheme'] = $th->getMessage();
    }
    try {
        $capsule->setDateOuverture($_POST["date_ouverture"]);
    } catch (\Throwable $th) {
        $error['date_ouverture'] = $th->getMessage();
    }
    if (empty($error)) {
        $capsule->create();
    }
}






render('form', false, [
]);
