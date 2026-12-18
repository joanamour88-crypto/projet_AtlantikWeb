<?php
namespace App\Models;
use CodeIgniter\Model;

class ModeleReservation extends Model{
    protected $table = 'reservation r';
    protected $primaryKey = 'NORESERVATION';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $allowedFields = ['NORESERVATION','NOTRAVERSEE', 'NOCLIENT', 'DATEHEURE', 'MONTANTTOTAL', 'PAYE', 'MODEREGLEMENT'];
    // public function getAllReservation($noclient)

    public function getAllReservation()
    {
        
        $resultat = $this->select('r.NORESERVATION, r.DATEHEURE, p.NOM as portdep, po.NOM as portarr, t.DATEHEUREDEPART, r.MONTANTTOTAL, r.PAYE')
        ->join('traversee t', 'r.NOTRAVERSEE = t.NOTRAVERSEE', 'inner')
        ->join('liaison l', 't.NOLIAISON = l.NOLIAISON', 'inner')
        ->join('port p', 'l.NOPORT_DEPART = p.NOPORT', 'inner')
        ->join('port po', 'l.NOPORT_ARRIVEE = po.NOPORT', 'inner');

        //var_dump($resultat);
        //die();

        return $resultat->get()->getResult();

        // ->where('NOCLIENT', $noclient)
        // ->paginate(3);
    }
}