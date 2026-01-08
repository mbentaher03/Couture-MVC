<?php
require_once('../models/Tissu.php');
require_once('../database/config.php'); // abstract Connexion class

class TissuController extends Connexion {

    public function __construct() {
        parent::__construct(); // gives us $this->pdo
    }

    // LIST ALL
    public function liste() {
        $res = $this->pdo->query("SELECT * FROM tissu");
        return $res->fetchAll();
    }

    // ADD NEW
    public function ajouter(Tissu $t) {
        $req = $this->pdo->prepare("INSERT INTO tissu (nom, prenom, client_id, source, type_tissu, couleur, quantite, photo, date_depot)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $req->execute([
            $t->getNom(),
            $t->getPrenom(),
            $t->getClientId(),
            $t->getSource(),
            $t->getType(),
            $t->getCouleur(),
            $t->getQuantite(),
            $t->getPhoto(),
            $t->getDateDepot()
        ]);
          return $this->pdo->lastInsertId();
    }

    // DELETE
    public function supprimer($id) {
        $this->pdo->exec("DELETE FROM tissu WHERE id=$id");
    }

    // GET ONE
    public function getTissu($id) {
        $res = $this->pdo->query("SELECT * FROM tissu WHERE id=$id");
        return $res->fetch();
    }

    // UPDATE
    public function modifier(Tissu $t) {
        $req = $this->pdo->prepare("UPDATE tissu SET nom=?, prenom=?, client_id=?, source=?, type_tissu=?, couleur=?, quantite=?, date_depot=? 
                                    WHERE id=?");
        $req->execute([
            $t->getNom(),
            $t->getPrenom(),
            $t->getClientId(),
            $t->getSource(),
            $t->getType(),
            $t->getCouleur(),
            $t->getQuantite(),
            $t->getDateDepot(),
            $t->getId()
        ]);
    }

    // SEARCH
    public function rechercher($keyword) {
        $key = "%".$keyword."%";
        $req = $this->pdo->prepare("SELECT * FROM tissu 
                                    WHERE nom LIKE ? OR type_tissu LIKE ? OR couleur LIKE ?");
        $req->execute([$key, $key, $key]);
        return $req->fetchAll();
    }

    // ADD NEW TISSU (with file handling)
public function enregistrerTissu($postData, $filesData) {
    // Handle file upload
    $photoName = null;
    if (isset($filesData['photo']) && $filesData['photo']['error'] === 0) {
        $photoName = time() . '_' . $filesData['photo']['name'];
        $uploadDir = '../uploads/';
                // Create uploads directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        move_uploaded_file($filesData['photo']['tmp_name'], $uploadDir . $photoName);
    }



    // Create Tissu object
    $tissu = new Tissu();
    $tissu->setNom($postData['nom']);
    $tissu->setPrenom($postData['prenom']);
    $tissu->setClientId($postData['client_id']);
    $tissu->setSource($postData['source']);
    $tissu->setType($postData['type_tissu']);
    $tissu->setCouleur($postData['couleur']);
    $tissu->setQuantite($postData['quantite']);
    $tissu->setPhoto($photoName);
    $tissu->setDateDepot($postData['date_depot']);

    // Insert into database
      return $this->ajouter($tissu);
}
}
?>
