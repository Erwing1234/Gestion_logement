<?php
class EcoleController {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance(); }
    private function q(string $s, array $p=[]): array { $st=$this->db->prepare($s);$st->execute($p);return $st->fetchAll(); }
    private function one(string $s, array $p=[]): array|false { $st=$this->db->prepare($s);$st->execute($p);return $st->fetch(); }
    private function exec(string $s, array $p=[]): int { $st=$this->db->prepare($s);$st->execute($p);return $st->rowCount(); }

    public function index(): void {
        Response::success($this->q("SELECT numEcole,nomEcole FROM ecole ORDER BY numEcole"));
    }
    public function show(int $id): void {
        $r=$this->one("SELECT numEcole,nomEcole FROM ecole WHERE numEcole=:id",[':id'=>$id]);
        $r ? Response::success($r) : Response::error("École introuvable.",404);
    }
    public function store(array $body): void {
        $nom=trim($body['nomEcole']??'');
        if(!$nom){Response::error("Nom de l'école requis.");return;}
        $s=$this->db->prepare("INSERT INTO ecole (nomEcole) VALUES (:n)");
        $s->execute([':n'=>$nom]);
        Response::success(['numEcole'=>(int)$this->db->lastInsertId()],"École ajoutée.");
    }
    public function update(int $id, array $body): void {
        $nom=trim($body['nomEcole']??'');
        if(!$nom){Response::error("Nom requis.");return;}
        $n=$this->exec("UPDATE ecole SET nomEcole=:n WHERE numEcole=:id",[':n'=>$nom,':id'=>$id]);
        $n?Response::success(null,"École modifiée."):Response::error("École introuvable.",404);
    }
    public function destroy(int $id): void {
        try {
            $n=$this->exec("DELETE FROM ecole WHERE numEcole=:id",[':id'=>$id]);
            $n?Response::success(null,"École supprimée."):Response::error("École introuvable.",404);
        } catch(PDOException){ Response::error("Impossible : des étudiants sont rattachés à cette école."); }
    }
}
