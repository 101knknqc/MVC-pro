<?php
    class Controller {
        protected $showView = true;
        protected $view = null;
        protected $output = "html";

        public function route($func, $params = []) {
            try {
                if(method_exists($this, $func)) {
                    return call_user_func_array([$this, $func], $params);
                } else return $this->route("notfound");
            } catch(Exception $e) {
                $this->route("error");
            }
        }
        
        public function showView()
        {
            return $this->view;
        }

        public function setView($view, $data = [], $template = true, $title = null) {
            if($this->showView == true) {
                if(is_array($view)) $view = new View($view[0], $view[1]);
                else $view = new View($view, "landing");
                $this->view = $view->prepare($data, $template, $title);
            }
        }

        public function unauthorized() {
            $alert = null;
            http_response_code(403);
            $alert = new Alert(false, \Alert::TYPE_WARNING, "Unauthorized access");
            $this->setView("Alert", ["alert" => $alert]);
            return $alert;
        }

        public function error() {
            $alert = new Alert(false, \Alert::TYPE_ERROR, "An error has occured");
            $this->setView("Alert", ["alert" => $alert]);
            return $alert;
        }

        public function notfound() {
            $alert = new Alert(false, \Alert::TYPE_ERROR, "Not found");
            $this->setView("Alert", ["alert" => $alert]);
            return $alert;
        }
        

    }
    

?>