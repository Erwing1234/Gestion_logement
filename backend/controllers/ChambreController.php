<?php
class ChambreController {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance(); }
    private function q(string $s,array $p=[]): array {$st=$this->db->prepare($s);$st->execute($p);return $st->fetchAll();}
    private function one(string $s,array $p=[]): array|false {$st=$this->db->prepare($s);$st->execute($p);return $st->fetch();}
    private function exec(string $s,array $p=[]): int {$st=$this->db->prepare($s);$st->execute($p);return $st->rowCount();}

    public function index(): void {
        Response::success($this->q("SELECT numChambre,placeDisponibleChambre,placeTotalChambre,etatChambre,numLogement FROM chambre ORDER BY numLogement,numChambre"));
    }
    public function show(int $id): void {
        $r=$this->one("SELECT numChambre,placeDisponibleChambre,placeTotalChambre,etatChambre,numLogement FROM chambre WHERE numChambre=:id",[':id'=>$id]);
        $r?Response::success($r):Response::error("Chambre introuvable.",404);
    }
    public function store(array $body): void {
        $place=(int)($body['placeTotalChambre']??0);$nl=(int)($body['numLogement']??0);
        if(!$place||!$nl){Response::error("placeTotalChambre et numLogement requis.");return;}
        $log=$this->one("SELECT numLogement FROM logement WHERE numLogement=:l AND etatLogement='actif'",[':l'=>$nl]);
        if(!$log){Response::error("Logement introuvable ou hors service.",404);return;}
        $this->db->beginTransaction();
        try{
            $s=$this->db->prepare("INSERT INTO chambre(placeDisponibleChambre,placeTotalChambre,etatChambre,numLogement) VALUES(:d,:t,'actif',:l)");
            $s->execute([':d'=>$place,':t'=>$place,':l'=>$nl]);
            $nc=(int)$this->db->lastInsertId();
            $this->exec("UPDATE logement SET placeTotal=placeTotal+:p,placeDisponible=placeDisponible+:p WHERE numLogement=:l",[':p'=>$place,':l'=>$nl]);
            $this->db->commit();
            Response::success(['numChambre'=>$nc],"Chambre ajoutée.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
    public function destroy(int $id): void {
        $ch=$this->one("SELECT * FROM chambre WHERE numChambre=:id",[':id'=>$id]);
        if(!$ch){Response::error("Chambre introuvable.",404);return;}
        $cnt=$this->one("SELECT COUNT(*) as c FROM habiter WHERE numChambre=:id",[':id'=>$id]);
        if((int)($cnt['c']??0)>0){Response::error("Des étudiants habitent encore dans cette chambre.");return;}
        $this->db->beginTransaction();
        try{
            $this->exec("UPDATE chambre SET etatChambre='inactif' WHERE numChambre=:id",[':id'=>$id]);
            $this->exec("UPDATE logement SET placeTotal=placeTotal-:t,placeDisponible=placeDisponible-:d WHERE numLogement=:l",
                [':t'=>$ch['placeTotalChambre'],':d'=>$ch['placeDisponibleChambre'],':l'=>$ch['numLogement']]);
            $this->db->commit();
            Response::success(null,"Chambre hors service.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
}
