<?php
class Tissu {
    private $id;
    private $nom;
    private $prenom;
    private $client_id;
    private $source;
    private $type_tissu;
    private $couleur;
    private $quantite;
    private $photo;
    private $date_depot;

    // GETTERS
    public function getId(){ return $this->id; }
    public function getNom(){ return $this->nom; }
    public function getPrenom(){ return $this->prenom; }
    public function getClientId(){ return $this->client_id; }
    public function getSource(){ return $this->source; }
    public function getType(){ return $this->type_tissu; }
    public function getCouleur(){ return $this->couleur; }
    public function getQuantite(){ return $this->quantite; }
    public function getPhoto(){ return $this->photo; }
    public function getDateDepot(){ return $this->date_depot; }

    // SETTERS
    public function setId($id){ $this->id = $id; }
    public function setNom($nom){ $this->nom = $nom; }
    public function setPrenom($prenom){ $this->prenom = $prenom; }
    public function setClientId($client_id){ $this->client_id = $client_id; }
    public function setSource($src){ $this->source = $src; }
    public function setType($t){ $this->type_tissu = $t; }
    public function setCouleur($c){ $this->couleur = $c; }
    public function setQuantite($q){ $this->quantite = $q; }
    public function setPhoto($p){ $this->photo = $p; }
    public function setDateDepot($dd){ $this->date_depot = $dd; }
}
?>
