<?php
class DemandeController {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance(); }
    private function q(string $s,array $p=[]): array {$st=$this->db->prepare($s);$st->execute($p);return $st->fetchAll();}
    private function one(string $s,array $p=[]): array|false {$st=$this->db->prepare($s);$st->execute($p);return $st->fetch();}
    private function exec(string $s,array $p=[]): int {$st=$this->db->prepare($s);$st->execute($p);return $st->rowCount();}

    private function base(): string {
        return "SELECT d.numDemande,d.dateDemande,d.etatDemande,
                       e.nomEtudiant AS nometudiant,e.prenoms,e.niveau,
                       e.anneeNaissance,e.numCin,e.villeOriginaire,e.sexe,
                       ec.nomEcole, e.numEtudiant AS numetudiant
                FROM demande d
                JOIN realiser r ON r.numDemande=d.numDemande
                JOIN etudiant e ON e.numEtudiant=r.numEtudiant
                LEFT JOIN ecole ec ON ec.numEcole=e.numEcole";
    }

    public function index(array $body=[]): void {
        $n=isset($body['nbJour'])?(int)$body['nbJour']:null;
        $sql=$this->base();
        if($n&&$n>0) $sql.=" WHERE d.dateDemande>=DATE_SUB(CURDATE(),INTERVAL {$n} DAY)";
        Response::success($this->q($sql." ORDER BY d.dateDemande DESC,d.numDemande DESC"));
    }
    public function show(int $id): void {
        $r=$this->one($this->base()." WHERE d.numDemande=:id",[':id'=>$id]);
        $r?Response::success($r):Response::error("Demande introuvable.",404);
    }
    public function store(array $body): void {
        $req=['nomEtudiant','prenoms','anneeNaissance','niveau','sexe','numEcole','situation','email'];
        foreach($req as $f) if(empty($body[$f])){Response::error("Champ obligatoire : $f");return;}

        $this->db->beginTransaction();
        try{
            // Chercher étudiant existant par CIN ou email
            $existing=null;
            if(!empty($body['numCin']))
                $existing=$this->one("SELECT numEtudiant,estExclus FROM etudiant WHERE numCin=:c",[':c'=>$body['numCin']]);
            if(!$existing&&!empty($body['email']))
                $existing=$this->one("SELECT numEtudiant,estExclus FROM etudiant WHERE email=:e",[':e'=>$body['email']]);

            if($existing){
                if($existing['estExclus']){$this->db->rollBack();Response::error("Cet étudiant est exclu et ne peut pas faire de demande.");return;}
                $ne=(int)$existing['numEtudiant'];
                $this->exec("UPDATE etudiant SET nomEtudiant=:nom,prenoms=:pre,anneeNaissance=:naiss,
                    villeOriginaire=:ville,niveau=:niv,situation=:sit,sexe=:sexe,email=:email,numEcole=:ecole
                    WHERE numEtudiant=:id",
                    [':nom'=>$body['nomEtudiant'],':pre'=>$body['prenoms'],':naiss'=>$body['anneeNaissance'],
                     ':ville'=>$body['villeOriginaire']??null,':niv'=>$body['niveau'],':sit'=>$body['situation'],
                     ':sexe'=>$body['sexe'],':email'=>$body['email'],':ecole'=>(int)$body['numEcole'],':id'=>$ne]);
            } else {
                $s=$this->db->prepare("INSERT INTO etudiant(nomEtudiant,prenoms,anneeNaissance,numCin,villeOriginaire,estExclus,niveau,situation,sexe,email,numEcole)
                    VALUES(:nom,:pre,:naiss,:cin,:ville,0,:niv,:sit,:sexe,:email,:ecole)");
                $s->execute([':nom'=>$body['nomEtudiant'],':pre'=>$body['prenoms'],':naiss'=>$body['anneeNaissance'],
                    ':cin'=>$body['numCin']??null,':ville'=>$body['villeOriginaire']??null,
                    ':niv'=>$body['niveau'],':sit'=>$body['situation'],':sexe'=>$body['sexe'],
                    ':email'=>$body['email'],':ecole'=>(int)$body['numEcole']]);
                $ne=(int)$this->db->lastInsertId();
            }
            // Créer demande
            $sd=$this->db->prepare("INSERT INTO demande(dateDemande,etatDemande) VALUES(CURDATE(),'attente')");
            $sd->execute();$nd=(int)$this->db->lastInsertId();
            $this->exec("INSERT INTO realiser(numEtudiant,numDemande) VALUES(:e,:d)",[':e'=>$ne,':d'=>$nd]);
            $this->db->commit();
            Response::success(['numDemande'=>$nd,'numEtudiant'=>$ne],"Demande enregistrée.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
    public function valider(int $id, array $body): void {
        $nl=(int)($body['numLogement']??0);$nc=(int)($body['numChambre']??0);
        if(!$nl||!$nc){Response::error("numLogement et numChambre requis.");return;}

        $dem=$this->one("SELECT d.numDemande,r.numEtudiant FROM demande d JOIN realiser r ON r.numDemande=d.numDemande WHERE d.numDemande=:id AND d.etatDemande='attente'",[':id'=>$id]);
        if(!$dem){Response::error("Demande introuvable ou déjà traitée.",404);return;}

        $ch=$this->one("SELECT placeDisponibleChambre FROM chambre WHERE numChambre=:c AND etatChambre='actif'",[':c'=>$nc]);
        if(!$ch||$ch['placeDisponibleChambre']<=0){Response::error("Chambre pleine ou hors service.");return;}

        $ne=(int)$dem['numEtudiant'];
        $this->db->beginTransaction();
        try{
            $ex=$this->one("SELECT numEtudiant FROM habiter WHERE numEtudiant=:e",[':e'=>$ne]);
            if($ex) $this->exec("UPDATE habiter SET numLogement=:l,numChambre=:c,debutInscription=CURDATE() WHERE numEtudiant=:e",[':l'=>$nl,':c'=>$nc,':e'=>$ne]);
            else    $this->exec("INSERT INTO habiter(numEtudiant,numLogement,numChambre,debutInscription) VALUES(:e,:l,:c,CURDATE())",[':e'=>$ne,':l'=>$nl,':c'=>$nc]);
            $this->exec("UPDATE chambre  SET placeDisponibleChambre=placeDisponibleChambre-1 WHERE numChambre=:c",[':c'=>$nc]);
            $this->exec("UPDATE logement SET placeDisponible=placeDisponible-1 WHERE numLogement=:l",[':l'=>$nl]);
            $this->exec("UPDATE demande SET etatDemande='validé' WHERE numDemande=:id",[':id'=>$id]);
            $this->db->commit();
            Response::success(null,"Demande validée. Étudiant logé.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
    public function rejeter(int $id): void {
        $n=$this->exec("UPDATE demande SET etatDemande='refusé' WHERE numDemande=:id AND etatDemande='attente'",[':id'=>$id]);
        $n?Response::success(null,"Demande refusée."):Response::error("Demande introuvable ou déjà traitée.",404);
    }
}
