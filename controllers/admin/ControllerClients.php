<?php
    require_once(PATH_VIEWS."/View.php");
    class ControllerClients  {
        private $am;
        private $view = null;
        private $showView = true;
        public function __construct(array $url) {
            $this->am = new AccountsManager();
            if(@$url[count($url)-1] == "!json") {
                $this->showView = false;
                unset($url[count($url)-1]);
            }
            $url = array_slice($url, 1);
            switch(count($url)) {
                case 0:
                    $return = $this->route("clients");
                break;
                default:
                    $return = $this->route("client",$url);
            }
            if($this->showView == false) {
                if($return==null) http_response_code(403);
                elseif($return instanceof Alert) {
                    header("Content-Type: application/json");
                    die($return->asJson());
                }
            } else die($this->getView());
        }

        /**
         * Get the value of view
         */
        public function getView()
        {
                return $this->view;
        }

        /**
         * Set the value of view
         */
        public function setView($view): self
        {
                $this->view = $view;

                return $this;
        }

        public function route($func, $params = []) {
            try {
                if(method_exists($this, $func)) {
                    return call_user_func_array([$this, $func], $params);
                } else return $this->route("notfound");
            } catch(Exception $e) {
                $this->route("error");
            }
        }

        public function view($view, $data = []) {
            if($this->showView == true) {
                $view = new View($view, "adminarea");
                $this->setView($view->prepare($data, true));
            }
        }

        public function unauthorized() {
            $alert = null;
            http_response_code(403);
            $alert = new Alert(false, \Alert::TYPE_WARNING, "Unauthorized access");
            $this->view("Alert", ["alert" => $alert]);
            return $alert;
        }

        public function error() {
            $alert = new Alert(false, \Alert::TYPE_ERROR, "An error has occured");
            $this->view("Alert", ["alert" => $alert]);
            return $alert;
        }

        public function notfound() {
            $alert = new Alert(false, \Alert::TYPE_ERROR, "Not found");
            $this->view("Alert", ["alert" => $alert]);
            return $alert;
        }
        
        public function clients() : ?Alert {
            $this->view("Clients", [
                "clients"=>$this->am->getAllAccounts()
            ]);
            return null;
        }

        public function client($id) : ?Alert {
            $dothings = func_get_args();
            if(count($dothings) > 1) {
                return $this->route("client".$dothings[1], array_merge([$id], array_slice($dothings,2)));
            }
            $data = [
                "client"=>$this->am->getAccount((int)$id),
                "contacts"=>(new ContactsManager)->getContactsBy(["accountId"=>$id]),
                "services" => (new CustomersServicesManager)->getCustomersServicesBy(["accountId"=>$id]),
                "orders" => (new BillingsManager)->getBillingsBy(["accountId"=>$id])
            ];
            $this->view("ManageClient", $data);
            return new Alert(true, Alert::TYPE_INFO, "Manage account.", $data);
        }

        public function clientLogin($clientId) : Alert {
            Session::setUser($this->am->getAccount((int)$clientId));
            if($this->showView == true) {
                functions::redirectTo("/dashboard");
            }
            return new Alert(true, Alert::TYPE_SUCCESS, 'Vous avez été connecté avec succès au compte de l\'utilisateur.');
        }


    }
?>