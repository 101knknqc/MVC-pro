<?php
declare(strict_types=1);
require_once __DIR__.'/Controller.php';
require_once __DIR__.'/../models/Catalogue.php';

class ControllerAdmin extends Controller {
    public function __construct(array $url) {
        if(empty($_SESSION['user']) || !in_array($_SESSION['user']['role']??'',['admin','moderator'],true)) { http_response_code(403); (new View('Error'))->generate(['errorMsg'=>'Accès réservé à l’équipe CinéGo.']); }
        $action=strtolower($url[1]??'index'); $catalogue=new Catalogue(); $message=null; $error=null;
        if($_SERVER['REQUEST_METHOD']==='POST') {
            if(!hash_equals($_SESSION['csrf_token']??'',(string)($_POST['csrf_token']??''))) $error='Session expirée. Recharge la page.';
            else try {
                if($action==='save-title') { $id=$catalogue->saveTitle($_POST); header('Location: /fr/Admin/titles?edit='.$id.'&saved=1'); exit; }
                if($action==='delete-title') { $catalogue->deleteTitle((int)($_POST['id']??0)); header('Location: /fr/Admin/titles?deleted=1'); exit; }
                if($action==='role' && ($_SESSION['user']['role']==='admin')) { $target=(int)($_POST['id']??0); if($target!==(int)$_SESSION['user']['id']) $catalogue->setUserRole($target,(string)($_POST['role']??'member')); header('Location: /fr/Admin/users'); exit; }
                if($action==='request-status') { $catalogue->updateRequest((int)$_POST['id'],(string)$_POST['status']); header('Location: /fr/Admin/requests'); exit; }
                if($action==='report-status') { $catalogue->updateReport((int)$_POST['id'],(string)$_POST['status']); header('Location: /fr/Admin/reports'); exit; }
                if($action==='add-episode') { $catalogue->addEpisode((int)$_POST['title_id'],(int)$_POST['season_number'],(int)$_POST['episode_number'],trim((string)$_POST['episode_title']),trim((string)$_POST['stream_url']),trim((string)($_POST['synopsis']??''))); header('Location: /fr/Admin/titles?edit='.(int)$_POST['title_id'].'&episode=1'); exit; }
            } catch(Throwable $e) { $error=$e instanceof DomainException?$e->getMessage():'Une erreur est survenue. Vérifie les champs et la base de données.'; }
        }
        $data=['action'=>$action,'stats'=>$catalogue->adminStats(),'titles'=>$catalogue->adminTitles(),'users'=>[],'requests'=>[],'reports'=>[],'editTitle'=>null,'message'=>$message,'error'=>$error,'csrfToken'=>$this->token()];
        if($action==='users') $data['users']=$catalogue->adminUsers();
        if($action==='requests') $data['requests']=$catalogue->adminRequests();
        if($action==='reports') $data['reports']=$catalogue->adminReports();
        if($action==='titles' && !empty($_GET['edit'])) foreach($data['titles'] as $row) if((int)$row['id']===(int)$_GET['edit']) $data['editTitle']=$row;
        (new View('Admin','admin'))->generate($data,true,'Administration');
    }
    private function token(): string { if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
}
