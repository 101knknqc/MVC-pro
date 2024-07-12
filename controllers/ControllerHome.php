<?php
    require_once("views/View.php");
    class ControllerHome extends Controller {

        public function __construct(array $url) {
            $view = new View("Home");
            $sm = new ShortlinksManager();
            $view->generate([
                "stats" => [
                    "shortened_urls" => $sm->countShortlinks(),
                    "clicks_served" => $sm->sumHits(),
                ]
            ]);
        }
    }
