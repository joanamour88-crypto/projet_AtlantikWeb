<?php namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ModeleReservation;

class Reservation extends ResourceController
{
    use ResponseTrait;
    // récupérer toute les réservations
    // Appel : (en GET) http://localhost:8080/produits
    public function index()
    {
        $modResa = new ModeleReservation();
        $donnees = $modResa->getAllReservation();
        return $this->respond($donnees);
    }
    // récupérer une réservation
    // Exemple d'appel (en GET) : http://localhost:8080/produits/P04
    public function show($reference = null)
    {
        $modResa = new ModeleReservation();
        $donnees = $modResa->getWhere(['reference' => $reference])->getResult();
        if($donnees){
            return $this->respond($donnees);
        }else{
            return $this->failNotFound('Pas de reservation avec la référence '.$reference);
        }
    }
    // créer une réservation
    // Appel : (en PUT) http://localhost:8080/produits
    public function create()
    {
        $modResa = new ModeleReservation();
        $donnees = [
            'reference' => $this->request->getVar('reference'), // ne pas mettre si serial
            'libelle' => $this->request->getVar('libelle'),
            'prixht' => $this->request->getVar('prixht'),
            'quantiteenstock' => $this->request->getVar('quantiteenstock'),
            'image' => $this->request->getVar('image')
        ];
        $modResa->insert($donnees);
        $response = [
            'status'   => 201,
            'error'    => null,
            'messages' => [
            'success' => 'Produit créé.'
            ]
        ];
        return $this->respondCreated($response);
    }
    // update réservation
    // Appel : (en PUT) http://localhost:8080/produits/P77 (dernier paramètre = id)
    public function update($reference = null)
    {
        $modResa = new ModeleReservation();
        $json = $this->request->getJSON(true);
        /* getJSON : retourne l'entrée, du PUT, sous forme JSON,
        true -> créé un tableau associatif */
        $donnees = [
            // Nota Bene : l'identifiant, reference, est en paramètre
            'libelle' => $json["libelle"],
            'prixht' => $json["prixht"],
            'quantiteenstock' => $json["quantiteenstock"],
            'image' => $json["image"]
        ];
        $modResa->update($reference, $donnees);
        $response = [
            'status'   => 200,
            'error'    => null,
            'messages' => [
            'success' => 'Produit mis a jour.'
            ]
        ];
        return $this->respond($response);
    }
    // supprimer un produit
    // Appel : (en DELETE) http://localhost:8080/produits/P77 (dernier paramètre = id)
    public function delete($reference = null)
    {
        $modResa = new ModeleReservation();
        $donnees = $modResa->find($reference);
        if ($donnees) {
            $modResa->delete($reference);
            $response = [
                'status'   => 200,
                'error'    => null,
                'messages' => [
                'success' => 'Produit supprimé'
                ]
            ];
            return $this->respondDeleted($response);
        } else {
            return $this->failNotFound('Pas de produit avec la référence '.$reference);
        }
    }
}