<?php
    require_once("views/View.php");
    class ControllerProfil extends Controller {

        public function __construct(array $url) {
            $view = new View("profil", "dashboard");
            $view->generate([
                "stats" => [
                    "shortened_urls" => (new ShortlinksManager)->countShortlinks(),
                    "clicks_served" => (new ShortlinksManager)->sumHits(),
                ]
            ]);
        }
    }
?>