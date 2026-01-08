<?php
require_once('../models/Client.php');
require_once('../database/config.php');

class ClientController extends Connexion {

    public function __construct() {
        parent::__construct();
    }

    // LIST ALL CLIENTS
    public function liste() {
        $res = $this->pdo->query("SELECT * FROM client ORDER BY date_inscription DESC");
        return $res->fetchAll();
    }

    // ADD NEW CLIENT
    public function ajouter(Client $c) {
        $req = $this->pdo->prepare("INSERT INTO client (nom, prenom, telephone, email, adresse, type_article, couleur_preferee, prix, apporte_tissu, date_inscription) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $req->execute([
            $c->getNom(),
            $c->getPrenom(),
            $c->getTelephone(),
            $c->getEmail(),
            $c->getAdresse(),
            $c->getTypeArticle(),
            $c->getCouleurPreferee(),
            $c->getPrix(),
            $c->getApporteTissu(),
            $c->getDateInscription()
        ]);
        return $this->pdo->lastInsertId();
    }

    // DELETE CLIENT
    public function supprimer($id) {
        $this->pdo->exec("DELETE FROM client WHERE id=$id");
    }

    // GET ONE CLIENT
    public function getClient($id) {
        $res = $this->pdo->query("SELECT * FROM client WHERE id=$id");
        return $res->fetch();
    }

    // UPDATE CLIENT
    public function modifier(Client $c) {
        $req = $this->pdo->prepare("UPDATE client SET nom=?, prenom=?, telephone=?, email=?, adresse=?, type_article=?, couleur_preferee=?, prix=?, apporte_tissu=?, date_inscription=? 
                                    WHERE id=?");
        $req->execute([
            $c->getNom(),
            $c->getPrenom(),
            $c->getTelephone(),
            $c->getEmail(),
            $c->getAdresse(),
            $c->getTypeArticle(),
            $c->getCouleurPreferee(),
            $c->getPrix(),
            $c->getApporteTissu(),
            $c->getDateInscription(),
            $c->getId()
        ]);
    }

    // SEARCH CLIENTS
    public function rechercher($keyword) {
        $key = "%".$keyword."%";
        $req = $this->pdo->prepare("SELECT * FROM client 
                                    WHERE nom LIKE ? OR prenom LIKE ? OR type_article LIKE ? OR email LIKE ?");
        $req->execute([$key, $key, $key, $key]);
        return $req->fetchAll();
    }

    // REGISTER CLIENT (with form data)
    public function enregistrerClient($postData) {
        $client = new Client();
        $client->setNom($postData['nom']);
        $client->setPrenom($postData['prenom']);
        $client->setTelephone($postData['telephone']);
        $client->setEmail($postData['email']);
        $client->setAdresse($postData['adresse']);
        $client->setTypeArticle($postData['type_article']);
        $client->setCouleurPreferee($postData['couleur_preferee']);
        $client->setPrix($postData['prix']);
        $client->setApporteTissu($postData['apporte_tissu']);
        $client->setDateInscription($postData['date_inscription']);

        $clientId = $this->ajouter($client);
        return $clientId;

    }
}
?>