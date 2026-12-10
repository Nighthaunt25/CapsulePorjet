<?php

namespace Models;

use Exception;
use PDO;

class Theme extends Database
{
    private $id_theme;
    private $nom_theme;

    public function getIdTheme(){
        return $this->id_theme;
    }
    public function setIdTheme($value){
    }

    public function getNomTheme(){
        return $this->nom_theme;
    }
    public function setNomTheme($value){
        $this->nom_theme = $value;
    }

    public function getThemeByName(){
        $queryExecute = $this->db->prepare("SELECT `id_theme` FROM `theme` WHERE `nom_theme` = :nom");
        $queryExecute->bindValue(':nom', $this->nom_theme, PDO::PARAM_STR);
        $queryExecute->execute();

        return $queryExecute->fetch(PDO::FETCH_ASSOC);
    }
}