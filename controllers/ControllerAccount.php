<?php
declare(strict_types=1);require_once __DIR__.'/Controller.php';require_once __DIR__.'/../models/Catalogue.php';
class ControllerAccount extends Controller{
 public function __construct(array $url){
  if(empty($_SESSION['user'])){header('Location: '.BASE_URL.'/fr/Auth/login');exit;}
  $model=new Catalogue();$action=strtolower($url[1]??'index');$userId=(int)$_SESSION['user']['id'];
  if($_SERVER['REQUEST_METHOD']==='POST'){
   if(!hash_equals($_SESSION['csrf_token']??'',(string)($_POST['csrf_token']??''))){http_response_code(419);exit('Session expirée.');}
   if($action==='favorite'){$model->toggleFavorite($userId,(int)($_POST['title_id']??0));header('Location: '.($_SERVER['HTTP_REFERER']??(BASE_URL.'/fr/Account')));exit;}
   if($action==='request'){$title=trim((string)($_POST['title']??''));$type=(string)($_POST['type']??'movie');if($title!==''&&in_array($type,['movie','series'],true))$model->createRequest($userId,mb_substr($title,0,190),$type,mb_substr(trim((string)($_POST['details']??'')),0,2000));header('Location: '.BASE_URL.'/fr/Account?requested=1');exit;}
   if($action==='progress'){$model->saveProgress($userId,(int)($_POST['title_id']??0),(int)($_POST['seconds']??0));http_response_code(204);exit;}\n   if($action==='report'){$titleId=(int)($_POST['title_id']??0);$reason=trim((string)($_POST['reason']??''));if($titleId>0&&$reason!=='')$model->createReport($userId,$titleId,mb_substr($reason,0,100),mb_substr(trim((string)($_POST['details']??'')),0,2000));header('Location: '.BASE_URL.'/fr/Catalogue');exit;}
  }
  if($action==='index'||$action==='favorites')(new View('Account'))->generate(['favorites'=>$model->favorites($userId),'history'=>$model->history($userId),'csrfToken'=>$this->token(),'requested'=>isset($_GET['requested'])],true,'Mon espace');
  else{http_response_code(404);(new View('Error'))->generate(['errorMsg'=>'Page introuvable.']);}
 }
 private function token():string{if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
}
