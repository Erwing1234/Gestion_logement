<?php
// backend/index.php — Front Controller / Router
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__.'/config/database.php';
require_once __DIR__.'/utils/Response.php';

$controllers = ['AuthController','EcoleController','UtilisateurController',
    'EtudiantController','LogementController','ChambreController','DemandeController'];
foreach ($controllers as $c) require_once __DIR__."/controllers/{$c}.php";

// Parse path
$base   = str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']));
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path   = '/'.trim(str_replace($base,'',$uri),'/');
$method = $_SERVER['REQUEST_METHOD'];
$body   = json_decode(file_get_contents('php://input'), true) ?? [];

$segs = array_values(array_filter(explode('/',$path)));
$s0 = $segs[0] ?? '';
$s1 = $segs[1] ?? null;
$s2 = $segs[2] ?? null;

try {
    // AUTH
    if ($s0==='auth' && $s1==='login') {
        $c=new AuthController();
        $method==='POST' ? $c->login($body) : Response::error('Méthode non autorisée',405);
    }
    // ECOLES
    elseif ($s0==='ecoles') {
        $c=new EcoleController();
        if ($s1===null) {
            match($method){ 'GET'=>$c->index(),'POST'=>$c->store($body),default=>Response::error('Méthode non autorisée',405) };
        } else {
            match($method){ 'GET'=>$c->show((int)$s1),'PUT'=>$c->update((int)$s1,$body),'DELETE'=>$c->destroy((int)$s1),default=>Response::error('Méthode non autorisée',405) };
        }
    }
    // UTILISATEURS
    elseif ($s0==='utilisateurs') {
        $c=new UtilisateurController();
        if ($s1===null) {
            match($method){ 'GET'=>$c->index(),'POST'=>$c->store($body),default=>Response::error('Méthode non autorisée',405) };
        } else {
            match($method){ 'GET'=>$c->show((int)$s1),'PUT'=>$c->update((int)$s1,$body),'DELETE'=>$c->destroy((int)$s1),default=>Response::error('Méthode non autorisée',405) };
        }
    }
    // ETUDIANTS
    elseif ($s0==='etudiants') {
        $c=new EtudiantController();
        if ($s1==='deplacer' && $method==='PATCH')    $c->deplacer($body);
        elseif ($s1==='search' && $method==='GET')    $c->search($body);
        elseif ($s1===null) {
            match($method){ 'GET'=>$c->index(),'POST'=>$c->store($body),'DELETE'=>$c->exclureTous(),'PATCH'=>$c->permuter($body),default=>Response::error('Méthode non autorisée',405) };
        } else {
            match($method){ 'GET'=>$c->show((int)$s1),'PUT'=>$c->update((int)$s1,$body),'DELETE'=>$c->exclure((int)$s1),'PATCH'=>$c->reintegrer((int)$s1),default=>Response::error('Méthode non autorisée',405) };
        }
    }
    // LOGEMENTS
    elseif ($s0==='logements') {
        $c=new LogementController();
        if ($s1!==null && $s2==='chambres') {
            $method==='GET' ? $c->chambres((int)$s1) : Response::error('Méthode non autorisée',405);
        } elseif ($s1===null) {
            match($method){ 'GET'=>$c->index($body),'POST'=>$c->store($body),default=>Response::error('Méthode non autorisée',405) };
        } else {
            match($method){ 'GET'=>$c->show((int)$s1),'PUT'=>$c->update((int)$s1,$body),'DELETE'=>$c->destroy((int)$s1),default=>Response::error('Méthode non autorisée',405) };
        }
    }
    // CHAMBRES
    elseif ($s0==='chambres') {
        $c=new ChambreController();
        if ($s1===null) {
            match($method){ 'GET'=>$c->index(),'POST'=>$c->store($body),default=>Response::error('Méthode non autorisée',405) };
        } else {
            match($method){ 'GET'=>$c->show((int)$s1),'DELETE'=>$c->destroy((int)$s1),default=>Response::error('Méthode non autorisée',405) };
        }
    }
    // DEMANDES
    elseif ($s0==='demandes') {
        $c=new DemandeController();
        if ($s1===null) {
            match($method){ 'GET'=>$c->index($body),'POST'=>$c->store($body),default=>Response::error('Méthode non autorisée',405) };
        } else {
            match($method){ 'GET'=>$c->show((int)$s1),'PUT'=>$c->valider((int)$s1,$body),'DELETE'=>$c->rejeter((int)$s1),default=>Response::error('Méthode non autorisée',405) };
        }
    }
    else { Response::error('Route introuvable',404); }

} catch (PDOException $e) {
    Response::error('Erreur BDD: '.$e->getMessage(),500);
} catch (Throwable $e) {
    Response::error('Erreur serveur: '.$e->getMessage(),500);
}
