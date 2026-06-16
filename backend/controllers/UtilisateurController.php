<?php
class UtilisateurController {
    private PDO $db;
    public function __construct() { $this->db = Database::getInstance(); }
    private function q(string $s,array $p=[]): array {$st=$this->db->prepare($s);$st->execute($p);return $st->fetchAll();}
    private function one(string $s,array $p=[]): array|false {$st=$this->db->prepare($s);$st->execute($p);return $st->fetch();}
    private function exec(string $s,array $p=[]): int {$st=$this->db->prepare($s);$st->execute($p);return $st->rowCount();}

    public function index(): void {
        Response::success($this->q("SELECT numUtilisateur,nom,tell,email,role FROM utilisateur ORDER BY numUtilisateur"));
    }
    public function show(int $id): void {
        $r=$this->one("SELECT numUtilisateur,nom,tell,email,role FROM utilisateur WHERE numUtilisateur=:id",[':id'=>$id]);
        $r?Response::success($r):Response::error("Utilisateur introuvable.",404);
    }
    public function store(array $body): void {
        $nom=trim($body['nom']??'');$email=trim($body['email']??'');$pw=$body['password']??'';
        if(!$nom||!$email||!$pw){Response::error("Nom, email et mot de passe requis.");return;}
        $hash=password_hash($pw,PASSWORD_DEFAULT);
        $s=$this->db->prepare("INSERT INTO utilisateur(nom,email,password,tell,role) VALUES(:n,:e,:p,:t,:r)");
        $s->execute([':n'=>$nom,':e'=>$email,':p'=>$hash,':t'=>$body['tell']??'',':r'=>$body['role']??'agent']);
        Response::success(['numUtilisateur'=>(int)$this->db->lastInsertId()],"Utilisateur ajouté.");
    }
    public function update(int $id, array $body): void {
        $nom=trim($body['nom']??'');$email=trim($body['email']??'');$pw=$body['password']??'';
        if(!$nom||!$email||!$pw){Response::error("Nom, email et mot de passe requis.");return;}
        $hash=password_hash($pw,PASSWORD_DEFAULT);
        $n=$this->exec("UPDATE utilisateur SET nom=:n,email=:e,password=:p,tell=:t,role=:r WHERE numUtilisateur=:id",
            [':n'=>$nom,':e'=>$email,':p'=>$hash,':t'=>$body['tell']??'',':r'=>$body['role']??'agent',':id'=>$id]);
        $n?Response::success(null,"Utilisateur modifié."):Response::error("Introuvable.",404);
    }
    public function destroy(int $id): void {
        $n=$this->exec("DELETE FROM utilisateur WHERE numUtilisateur=:id",[':id'=>$id]);
        $n?Response::success(null,"Utilisateur supprimé."):Response::error("Introuvable.",404);
    }
}
