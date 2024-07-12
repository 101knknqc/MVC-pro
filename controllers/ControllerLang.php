<?php
    require_once("views/View.php");
    class ControllerLang {

        public function __construct(array $url) {
            if(isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])){
                $parts=explode(';',$_SERVER['HTTP_ACCEPT_LANGUAGE']);
                $langs=explode(',',$parts[0]);
                var_dump($langs);
            }
            if(isset($url[1]) && file_exists(__DIR__."/../languages/".substr($url[1],0,2).".php")) {
                Session::set("language", substr($url[1],0,2));
                functions::redirectTo($_SERVER['HTTP_REFERER']);
            }
        }
    }
