<?php
    require_once("views/View.php");
    class ControllerDashboard extends Controller {

        public function __construct(array $url) {
            $view = new View("dashboard", "dashboard");
                $pmanager = (new PartnerManager);
                $smanager = (new ShortlinksManager);
                $view->generate([
                    "Partner_count" => $pmanager->countPartners(),
                    "Link_today" => $pmanager->Link_today(),
                    "view_link" => $smanager->view_link(),
                    "delete_link" => $smanager->delete_link(),
                ]);
            }
    }
