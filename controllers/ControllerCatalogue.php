<?php
declare(strict_types=1);
require_once __DIR__.'/Controller.php';
require_once __DIR__.'/../models/Catalogue.php';

class ControllerCatalogue extends Controller {
    public function __construct(array $url) {
        $action=strtolower($url[1]??'index'); $catalogue=new Catalogue();
        if($action==='show' && !empty($url[2])) {
            $item=$catalogue->findBySlug((string)$url[2]);
            if(!$item){http_response_code(404);(new View('Error'))->generate(['errorMsg'=>'Ce contenu est introuvable.']);}
            $favorite=!empty($_SESSION['user'])?$catalogue->isFavorite((int)$_SESSION['user']['id'],(int)$item['id']):false;
            (new View('Title'))->generate(['item'=>$item,'favorite'=>$favorite,'csrfToken'=>$this->token()],true,$item['title']);
            return;
        }
        if($action==='watch' && isset($url[2]) && ctype_digit((string)$url[2])) {
            if(empty($_SESSION['user'])){header('Location: '.BASE_URL.'/fr/Auth/login');exit;}
            $episode=$catalogue->episode((int)$url[2]);
            if(!$episode){http_response_code(404);(new View('Error'))->generate(['errorMsg'=>'Cet épisode est introuvable.']);}
            (new View('Player'))->generate(['episode'=>$episode,'csrfToken'=>$this->token()],true,$episode['series_title'].' — '.$episode['title']);
            return;
        }
        $query=trim((string)($_GET['q']??'')); $type=(string)($_GET['type']??'');
        $result=$catalogue->search($query,$type,(int)($_GET['page']??1));
        (new View('Catalogue'))->generate(['result'=>$result,'query'=>$query,'type'=>$type],true,'Catalogue');
    }
    private function token(): string { if(empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
}
