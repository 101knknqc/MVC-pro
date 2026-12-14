<?php
declare(strict_types=1);require_once __DIR__.'/Controller.php';require_once __DIR__.'/../models/Catalogue.php';require_once __DIR__.'/../models/HeiwaImporter.php';
class ControllerAdmin extends Controller {
 public function __construct(array $url){
  if(empty($_SESSION['user'])||!in_array($_SESSION['user']['role']??'', ['admin','moderator'],true)){http_response_code(403);(new View('Error'))->generate(['errorMsg'=>'Accès réservé à l’équipe CinéGo.']);}
  $action=strtolower($url[1]??'index');$catalogue=new Catalogue();$error=null;
  if($_SERVER['REQUEST_METHOD']==='POST'){
   if(!hash_equals($_SESSION['csrf_token']??'',(string)($_POST['csrf_token']??'')))$error='Session expirée. Recharge la page.';
   else try{
    if($action==='import-catalogue'){if($_SESSION['user']['role']!=='admin')throw new RuntimeException('Seuls les administrateurs peuvent importer le catalogue.');$result=(new HeiwaImporter())->importAll();header('Location: '.BASE_URL.'/fr/Admin/titles?imported=1&titles='.$result['titles'].'&episodes='.$result['episodes'].'&titles_unchanged='.(int)$result['titles_unchanged'].'&episodes_unchanged='.(int)$result['episodes_unchanged']);exit;}
    if($action==='save-title'){$id=$catalogue->saveTitle($_POST);header('Location: '.BASE_URL.'/fr/Admin/titles?edit='.$id.'&saved=1');exit;}
    if($action==='delete-title'){$catalogue->deleteTitle((int)($_POST['id']??0));header('Location: '.BASE_URL.'/fr/Admin/titles?deleted=1');exit;}
    if($action==='role'&&$_SESSION['user']['role']==='admin'){$target=(int)($_POST['id']??0);if($target!==(int)$_SESSION['user']['id'])$catalogue->setUserRole($target,(string)($_POST['role']??'member'));header('Location: '.BASE_URL.'/fr/Admin/users');exit;}
    if($action==='request-status'){$catalogue->updateRequest((int)$_POST['id'],(string)$_POST['status']);header('Location: '.BASE_URL.'/fr/Admin/requests');exit;}
    if($action==='report-status'){$catalogue->updateReport((int)$_POST['id'],(string)$_POST['status']);header('Location: '.BASE_URL.'/fr/Admin/reports');exit;}
    if($action==='add-episode'){$catalogue->addEpisode((int)$_POST['title_id'],(int)$_POST['season_number'],(int)$_POST['episode_number'],trim((string)$_POST['episode_title']),'' ,trim((string)($_POST['synopsis']??'')));header('Location: '.BASE_URL.'/fr/Admin/titles?edit='.(int)$_POST['title_id'].'&episode=1');exit;}
   }catch(Throwable $e){$error=$e instanceof DomainException?$e->getMessage():$e->getMessage();if($action==='import-catalogue')$action='titles';}
  }
  if($action==='import-catalogue')$action='titles';
  $data=['action'=>$action,'stats'=>$catalogue->adminStats(),'titles'=>$catalogue->adminTitles(),'users'=>[],'requests'=>[],'reports'=>[],'editTitle'=>null,'error'=>$error,'csrfToken'=>$this->token(),'importResult'=>isset($_GET['imported'])?['titles'=>(int)($_GET['titles']??0),'episodes'=>(int)($_GET['episodes']??0),'titles_unchanged'=>(bool)($_GET['titles_unchanged']??false),'episodes_unchanged'=>(bool)($_GET['episodes_unchanged']??false)]:null];
  if($action==='users')$data['users']=$catalogue->adminUsers();if($action==='requests')$data['requests']=$catalogue->adminRequests();if($action==='reports')$data['reports']=$catalogue->adminReports();
  if($action==='titles'&&!empty($_GET['edit']))foreach($data['titles'] as $row)if((int)$row['id']===(int)$_GET['edit'])$data['editTitle']=$row;
  (new View('Admin','admin'))->generate($data,true,'Administration');
 }
 private function token():string{if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
}
