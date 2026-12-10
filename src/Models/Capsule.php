<?php

namespace Models;

use Exception;
use PDO;

class Capsule extends Database
{

    private $id_capsule;
    private $titre;
    private $message;
    private $auteur;
    private $date_creation;
    private $date_ouverture;
    private $destinataire;
    private $id_theme;

    public function getIdCapsule()
    {
        return $this->id_capsule;
    }
    public function setIdCapsule($value)
    {
        if ($value == null) {
            throw new Exception("Error Processing Request", 1);
        }
        $this->id_capsule = $value;
    }
    public function getTitre()
    {
        return $this->titre;
    }
    public function setTitre($value)
    {
        if (strlen($value) == 0) {
            throw new Exception("le titre ne peut pas être vide");
        }
        if (strlen($value) > 100) {
            throw new Exception("le titre ne peut pas depasser 100 charactère");
        }
        $this->titre = $value;
    }
    public function getMessage()
    {
        return $this->message;
    }
    public function setMessage($value)
    {
        if (strlen($value) == 0) {
            throw new Exception("le message ne peut pas être vide");
        }
        $this->message = $value;
    }
    public function getAuteur()
    {
        return $this->auteur;
    }
    public function setAuteur($value)
    {
        if (strlen($value) == 0) {
            throw new Exception("le message ne peut pas être vide");
        }
        if (strlen($value) > 50) {
            throw new Exception("le message ne peut pas être vide");
        }
        $this->auteur = $value;
    }
    public function getDateCreation()
    {
        return $this->date_creation;
    }
    public function setDateCreation($value)
    {
        if (strlen($value) == 0) {
            throw new Exception("la date ne peut pas être vide");
        }
        $this->date_creation = $value;
    }
    public function getDateOuverture()
    {
        return $this->date_ouverture;
    }
    public function setDateOuverture($value)
    {
        if (strlen($value) == 0) {
            throw new Exception("la date ne peut pas être vide");
        }
        $this->date_ouverture = $value;
    }
    
    public function getDestinataire()
    {
        return $this->destinataire;
    }
    public function setDestinataire($value)
    {
        if (strlen($value) == 0) {
            throw new Exception("le destinataire ne peut pas être vide");
        }
        if (strlen($value) > 50) {
            throw new Exception("le destinataire ne peut pas exeder  charachtère");
        }
        $this->destinataire = $value;
    }
    public function getIdTheme()
    {
        return $this->id_theme;
    }
    public function setIdTheme($value)
    {
        if (strlen($value) == 0) {
            throw new Exception("le destinataire ne peut pas être vide");
        }
        $this->id_theme = $value;
    }
    public function getAll()
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `capsule`");
        $queryExecute->execute();

        return $queryExecute->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById()
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `capsule` WHERE id_capsule = :id");
        $queryExecute->bindValue(':id', $this->id_capsule, PDO::PARAM_INT);
        $queryExecute->execute();

        return $queryExecute->fetch(PDO::FETCH_ASSOC);
    }

    public function create(){
        $queryExecute = $this->db->prepare("INSERT INTO `capsule`
            (`titre`, `message`, `auteur`, `date_ouverture`, `destinataire`, `id_theme`) 
            VALUES 
            (:titre, :mesage, :auteur, :date_ouv, :destinataire, :id_theme)");
        $queryExecute->bindValue(':titre', $this->titre, PDO::PARAM_STR);
        $queryExecute->bindValue(':mesage', $this->message, PDO::PARAM_STR);
        $queryExecute->bindValue(':auteur', $this->auteur, PDO::PARAM_STR);
        $queryExecute->bindValue(':date_ouv', $this->date_ouverture, PDO::PARAM_STR);
        $queryExecute->bindValue(':destinataire', $this->destinataire, PDO::PARAM_STR);
        $queryExecute->bindValue(':id_theme', $this->id_theme, PDO::PARAM_INT);
    

        return $queryExecute->execute();
    }



}
