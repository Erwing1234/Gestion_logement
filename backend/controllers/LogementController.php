<?php
class LogementController {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance(); }
    private function q(string $s,array $p=[]): array {$st=$this->db->prepare($s);$st->execute($p);return $st->fetchAll();}
    private function one(string $s,array $p=[]): array|false {$st=$this->db->prepare($s);$st->execute($p);return $st->fetch();}
    private function exec(string $s,array $p=[]): int {$st=$this->db->prepare($s);$st->execute($p);return $st->rowCount();}

    public function index(array $body=[]): void {
        $type=trim($body['type']??'');
        $sql="SELECT numLogement,placeDisponible,placeTotal,etatLogement FROM logement WHERE etatLogement='actif'";
        if($type==='libre')          $sql.=" AND placeDisponible>0";
        elseif(in_array($type,['occupé','occupe'])) $sql.=" AND placeDisponible=0";
        Response::success($this->q($sql." ORDER BY numLogement"));
    }
    public function show(int $id): void {
        $r=$this->one("SELECT numLogement,placeDisponible,placeTotal,etatLogement FROM logement WHERE numLogement=:id",[':id'=>$id]);
        $r?Response::success($r):Response::error("Logement introuvable.",404);
    }
    public function chambres(int $id): void {
        Response::success($this->q(
            "SELECT numChambre,placeDisponibleChambre,placeTotalChambre,etatChambre,numLogement
             FROM chambre WHERE numLogement=:id AND etatChambre='actif' ORDER BY numChambre",
            [':id'=>$id]
        ));
    }
    public function store(array $body): void {
        $liste=$body['listeChambre']??[];
        $this->db->beginTransaction();
        try{
            $total=array_sum(array_map('intval',$liste));
            $s=$this->db->prepare("INSERT INTO logement(placeDisponible,placeTotal,etatLogement) VALUES(:d,:t,'actif')");
            $s->execute([':d'=>$total,':t'=>$total]);
            $nl=(int)$this->db->lastInsertId();
            foreach($liste as $place){
                $p=(int)$place;
                $sc=$this->db->prepare("INSERT INTO chambre(placeDisponibleChambre,placeTotalChambre,etatChambre,numLogement) VALUES(:d,:t,'actif',:l)");
                $sc->execute([':d'=>$p,':t'=>$p,':l'=>$nl]);
            }
            $this->db->commit();
            Response::success(['numLogement'=>$nl],"Logement ajouté.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
    public function update(int $id, array $body): void {
        $liste=$body['listeChambre']??[];
        if(!$liste){Response::error("Liste des chambres requise.");return;}
        $this->db->beginTransaction();
        try{
            $total=0;$dispo=0;
            foreach($liste as $ch){
                $nc=(int)($ch['numChambre']??0);
                $pt=(int)($ch['placeTotaleChambre']??$ch['placeTotalChambre']??0);
                $pd=(int)($ch['placeDisponibleChambre']??0);
                if($nc) $this->exec("UPDATE chambre SET placeTotalChambre=:t,placeDisponibleChambre=:d WHERE numChambre=:c AND numLogement=:l",
                    [':t'=>$pt,':d'=>$pd,':c'=>$nc,':l'=>$id]);
                $total+=$pt;$dispo+=$pd;
            }
            $this->exec("UPDATE logement SET placeTotal=:t,placeDisponible=:d WHERE numLogement=:id",[':t'=>$total,':d'=>$dispo,':id'=>$id]);
            $this->db->commit();
            Response::success(null,"Logement modifié.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
    public function destroy(int $id): void {
        $cnt=$this->one("SELECT COUNT(*) as c FROM habiter WHERE numLogement=:id",[':id'=>$id]);
        if((int)($cnt['c']??0)>0){Response::error("Des étudiants habitent encore dans ce logement.");return;}
        $this->db->beginTransaction();
        try{
            $this->exec("UPDATE chambre SET etatChambre='inactif' WHERE numLogement=:id",[':id'=>$id]);
            $this->exec("UPDATE logement SET etatLogement='inactif' WHERE numLogement=:id",[':id'=>$id]);
            $this->db->commit();
            Response::success(null,"Logement mis hors service.");
        }catch(\Throwable $e){$this->db->rollBack();Response::error("Erreur: ".$e->getMessage(),500);}
    }
}
