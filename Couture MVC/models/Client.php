<?php
class Client {
    private $id;
    private $nom;
    private $prenom;
    private $telephone;
    private $email;
    private $adresse;
    private $type_article;
    private $couleur_preferee;
    private $prix;
    private $apporte_tissu;
    private $date_inscription;

    // GETTERS
    public function getId(){ return $this->id; }
    public function getNom(){ return $this->nom; }
    public function getPrenom(){ return $this->prenom; }
    public function getTelephone(){ return $this->telephone; }
    public function getEmail(){ return $this->email; }
    public function getAdresse(){ return $this->adresse; }
    public function getTypeArticle(){ return $this->type_article; }
    public function getCouleurPreferee(){ return $this->couleur_preferee; }
    public function getPrix(){ return $this->prix; }
    public function getApporteTissu(){ return $this->apporte_tissu; }
    public function getDateInscription(){ return $this->date_inscription; }

    // SETTERS
    public function setId($id){ $this->id = $id; }
    public function setNom($nom){ $this->nom = $nom; }
    public function setPrenom($prenom){ $this->prenom = $prenom; }
    public function setTelephone($telephone){ $this->telephone = $telephone; }
    public function setEmail($email){ $this->email = $email; }
    public function setAdresse($adresse){ $this->adresse = $adresse; }
    public function setTypeArticle($type_article){ $this->type_article = $type_article; }
    public function setCouleurPreferee($couleur_preferee){ $this->couleur_preferee = $couleur_preferee; }
    public function setPrix($prix){ $this->prix = $prix; }
    public function setApporteTissu($apporte_tissu){ $this->apporte_tissu = $apporte_tissu; }
    public function setDateInscription($date_inscription){ $this->date_inscription = $date_inscription; }
}
?>