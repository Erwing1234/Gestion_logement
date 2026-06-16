<?php
class EtudiantController {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance(); }
    private function q(string $s,array $p=[]): array {$st=$this->db->prepare($s);$st->execute($p);return $st->fetchAll();}
    private function one(string $s,array $p=[]): array|false {$st=$this->db->prepare($s);$st->execute($p);return $st->fetch();}
    private function exec(string $s,array $p=[]): int {$st=$this->db->prepare($s);$st->execute($p);return $st->rowCount();}

    private function base(): string {
        return "SELECT e.numEtudiant,e.nomEtudiant,e.prenoms,e.anneeNaissance,
                       e.numCin,e.villeOriginaire,e.estExclus,e.niveau,
                       e.situation,e.sexe,e.email,e.numEcole,
                       ec.nomEcole, h.numLogement, h.numChambre
                FROM etudiant e
                LEFT JOIN ecole   ec ON ec.numEcole   = e.numEcole
                LEFT JOIN habiter h  ON h.numEtudiant = e.numEtudiant";
    }

    public function index(): void {
        Response::success($this->q($this->base()." ORDER BY e.numEtudiant"));
    }
    public function show(int $id): void {
        $r=$this->one($this->base()." WHERE e.numEtudiant=:id",[':id'=>$id]);
        $r?Response::success($r):Response::error("Étudiant introuvable.",404);
    }
    public function search(array $body): void {
        $q=trim($body['id']??'');
        if(!$q){Response::error("CIN ou nom requis.");return;}
        Response::success($this->q(
            $this->base()." WHERE e.numCin LIKE :c OR e.nomEtudiant LIKE :n ORDER BY e.numEtudiant",
            [':c'=>"%$q%",':n'=>"%$q%"]
        ));
    }
    public function store(array $body): void {
        $naissance=$body['anneeNaissance']??$body['anneNaissance']??'';
        if(!($body['nomEtudiant']??'')||!($body['prenoms']??'')||!$naissance||!($body['niveau']??'')||!($body['sexe']??'')||!($body['numEcole']??'')) {
            Response::error("Champs obligatoires manquants.");return;
        }
        $s=$this->db->prepare("INSERT INTO etudiant(nomEtudiant,prenoms,anneeNaissance,numCin,villeOriginaire,estExclus,niveau,situation,sexe,email,numEcole)
            VALUES(:nom,:prenoms,:naiss,:cin,:ville,0,:niv,:sit,:sexe,:email,:ecole)");
        $s->execute([':nom'=>$body['nomEtudiant'],':prenoms'=>$body['prenoms'],':naiss'=>$naissance,
            ':cin'=>$body['numCin']??null,':ville'=>$body['villeOriginaire']??null,
            ':niv'=>$body['niveau'],':sit'=>$body['situation']??null,':sexe'=>$body['sexe'],
            ':email'=>$body['email']??null,':ecole'=>(int)$body['numEcole']]);
        Response::success(['numEtudiant'=>(int)$this->db->lastInsertId()],"Étudiant ajouté.");
    }
    public function update(int $id, array $body): void {
        if(($body['type']??'')==='renouvellement'){$this->renouveler($id,$body);return;}
        $s=$this->db->prepare("UPDATE etudiant SET
            nomEtudiant=COALESCE(:nom,nomEtudiant),prenoms=COALESCE(:pre,prenoms),
            anneeNaissance=COALESCE(:naiss,anneeNaissance),numCin=COALESCE(:cin,numCin),
            villeOriginaire=COALESCE(:ville,villeOriginaire),niveau=COALESCE(:niv,niveau),
            situation=COALESCE(:sit,situation),sexe=COALESCE(:sexe,sexe),
            email=COALESCE(:email,email),numEcole=COALESCE(:ecole,numEcole),
            estExclus=COALESCE(:excl,estExclus)
            WHERE numEtudiant=:id");
        $s->execute([':nom'=>$body['nomEtudiant']??null,':pre'=>$body['prenoms']??null,
            ':naiss'=>$body['anneeNaissance']??null,':cin'=>$body['numCin']??null,
            ':ville'=>$body['villeOriginaire']??null,':niv'=>$body['niveau']??null,
            ':sit'=>$body['situation']??null,':sexe'=>$body['sexe']??null,
            ':email'=>$body['email']??null,
            ':ecole'=>isset($body['numEcole'])?(int)$body['numEcole']:null,
            ':excl'=>isset($body['estExclus'])?(int)(bool)$body['estExclus']:null,
            ':id'=>$id]);
        Response::success(null,"Étudiant modifié.");
    }
    private function renouveler(int $id, array $body): void {
        $e=$this->one("SELECT niveau FROM etudiant WHERE numEtudiant=:id",[':id'=>$id]);
        if(!$e){Response::error("Introuvable.",404);return;}
        if($e['niveau']==='M2'){
            $this->doExclure($id);
            Response::error("Étudiant M2 : ne peut plus renouveler. Exclu automatiquement.");return;
        }
        $this->exec("UPDATE etudiant SET niveau=:n WHERE numEtudiant=:id",[':n'=>$body['niveau']??$e['niveau'],':id'=>$id]);
        $this->exec("UPDATE habiter SET debutRenouvellement=CURDATE() WHERE numEtudiant=:id",[':id'=>$id]);
        Response::success(null,"Renouvellement effectué.");
    }
    public function exclure(int $id): void {
        $this->doExclure($id);
        Response::success(null,"Étudiant exclu.");
    }
    private function doExclure(int $id): void {
        $h=$this->one("SELECT numLogement,numChambre FROM habiter WHERE numEtudiant=:id",[':id'=>$id]);
        if($h){
            $this->exec("DELETE FROM habiter WHERE numEtudiant=:id",[':id'=>$id]);
            $this->exec("UPDATE chambre SET placeDisponibleChambre=placeDisponibleChambre+1 WHERE numChambre=:c",[':c'=>$h['numChambre']]);
            $this->exec("UPDATE logement SET placeDisponible=placeDisponible+1 WHERE numLogement=:l",[':l'=>$h['numLogement']]);
        }
        $this->exec("UPDATE etudiant SET estExclus=1 WHERE numEtudiant=:id",[':id'=>$id]);
    }
    public function exclureTous(): void {
        $list=$this->q("SELECT h.numEtudiant FROM habiter h
            WHERE h.debutRenouvellement IS NULL OR YEAR(h.debutRenouvellement)<YEAR(CURDATE())");
        foreach($list as $e) $this->doExclure((int)$e['numEtudiant']);
        Response::success(null,count($list)." étudiant(s) exclus pour non-renouvellement.");
    }
    public function reintegrer(int $id): void {
        $n=$this->exec("UPDATE etudiant SET estExclus=0 WHERE numEtudiant=:id AND estExclus=1",[':id'=>$id]);
        $n?Response::success(null,"Étudiant réintégré."):Response::error("Introuvable ou non exclu.",404);
    }
    public function permuter(array $body): void {
        $id1=(int)($body['idPremier']??0);$id2=(int)($body['idDeuxieme']??0);
        if(!$id1||!$id2||$id1===$id2){Response::error("Identifiants invalides.");return;}
        $h1=$this->one("SELECT numLogement,numChambre FROM habiter WHERE numEtudiant=:id",[':id'=>$id1]);
        $h2=$this->one("SELECT numLogement,numChambre FROM habiter WHERE numEtudiant=:id",[':id'=>$id2]);
        if(!$h1||!$h2){Response::error("Un ou les deux étudiants ne sont pas logés.");return;}
        $this->db->beginTransaction();
        try{
            $this->exec("UPDATE habiter SET numLogement=:l,numChambre=:c WHERE numEtudiant=:id",
                [':l'=>$h2['numLogement'],':c'=>$h2['numChambre'],':id'=>$id1]);
            $this->exec("UPDATE habiter SET numLogement=:l,numChambre=:c WHERE numEtudiant=:id",
                [':l'=>$h1['numLogement'],':c'=>$h1['numChambre'],':id'=>$id2]);
            $this->db->commit();
            Response::success(null,"Permutation réalisée.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
    public function deplacer(array $body): void {
        $ne=(int)($body['numEtudiant']??0);$nl=(int)($body['numLogement']??0);$nc=(int)($body['numChambre']??0);
        if(!$ne||!$nl||!$nc){Response::error("numEtudiant, numLogement et numChambre requis.");return;}
        $ch=$this->one("SELECT placeDisponibleChambre FROM chambre WHERE numChambre=:c AND etatChambre='actif'",[':c'=>$nc]);
        if(!$ch||$ch['placeDisponibleChambre']<=0){Response::error("Chambre pleine ou inexistante.");return;}
        $anc=$this->one("SELECT numLogement,numChambre FROM habiter WHERE numEtudiant=:id",[':id'=>$ne]);
        $this->db->beginTransaction();
        try{
            if($anc){
                $this->exec("UPDATE chambre SET placeDisponibleChambre=placeDisponibleChambre+1 WHERE numChambre=:c",[':c'=>$anc['numChambre']]);
                $this->exec("UPDATE logement SET placeDisponible=placeDisponible+1 WHERE numLogement=:l",[':l'=>$anc['numLogement']]);
            }
            $n=$this->exec("UPDATE habiter SET numLogement=:l,numChambre=:c WHERE numEtudiant=:e",[':l'=>$nl,':c'=>$nc,':e'=>$ne]);
            if(!$n) $this->exec("INSERT INTO habiter(numEtudiant,numLogement,numChambre) VALUES(:e,:l,:c)",[':e'=>$ne,':l'=>$nl,':c'=>$nc]);
            $this->exec("UPDATE chambre SET placeDisponibleChambre=placeDisponibleChambre-1 WHERE numChambre=:c",[':c'=>$nc]);
            $this->exec("UPDATE logement SET placeDisponible=placeDisponible-1 WHERE numLogement=:l",[':l'=>$nl]);
            $this->db->commit();
            Response::success(null,"Étudiant déplacé.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
}
