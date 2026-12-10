<?php ob_start()?>

<h1>Créer sa propre capsule</h1>

<form action="" method="post">
    <div>
        <label for="titre">titre</label>
        <input class="input-base" name="titre" type="text">
    </div>
    <div>
        <label for="auteur">auteur</label>
        <input class="input-base" name="auteur" type="text">
    </div>
    <div>
        <label for="destinataire">destinataire</label>
        <input class="input-base" name="destinataire" type="text">
    </div>
    <div>
        <label for="message">message</label>
        <textarea class="input-base" name="message" id="" placeholder="écriver votre message ici"></textarea>
    </div>
    <div>
        <label for="theme">theme</label>
        <select name="theme" id="">
            <option value=""></option>
            <option value="Souvenir">Souvenir</option>
            <option value="Objectif">Objectif</option>
            <option value="Humour">Humour</option>
            <option value="Défi">Défi</option>

        </select>
    </div>
    <div>
        <label for="date_ouverture">date ouverture</label>
        <input name="date_ouverture" type="date">
    </div>
    <div>
        <button type="submit">Créer</button>
    </div>
</form>

<?php
render('default', true, [
    'title' => 'Form',
    'css' => 'page/formulaire',
    'content' => ob_get_clean(),
]);
?>