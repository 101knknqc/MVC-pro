<?php
    include_once(__DIR__."/../defines.php");
    require_once("Controller.php");
    require_once("views/View.php");
    class Router {
        private $controller;
        private $view;

        public function routeReq() {
            try {
                include(__DIR__."/../languages/languages.php");
                require_once(__DIR__."/../models/Autoloader.php");
                $url = explode("/", filter_var(($_GET["route"] ?? "Home"), FILTER_SANITIZE_URL));
                
                if(isset($availableLanguages[$url[0]])) {
                    define("LANGUAGE", $url[0]);
                    if(empty($url[1])) {
                        unset($url);
                        $url[0] = "Home";
                    } else $url = array_slice($url, 1);
                    define("URI_PATH", implode("/", $url));
                    if($url[0] == "Home") {
                        //
                    }
                } else {
                    $lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
                    $lang = isset($availableLanguages[$lang]) ? $lang : 'en';
                    header("Location: /$lang/".implode("/",$url));
                    die();
                }
                
                
                $controller = ucfirst(strtolower($url[0]));
                $controllerClass = "Controller".$controller;
                $controllerFile = "controllers/".$controllerClass.".php";
                if(file_exists($controllerFile)) {
                    require_once($controllerFile);
                    $this->controller = new $controllerClass($url);
                } else {
                    $shortlink = (new ShortlinksManager())->getShortlinksBy(["short_code"=>$url[0]]);
                    if(count($shortlink) > 0) {
                        require_once("controllers/ControllerRedirect.php");
                        $this->controller = new ControllerRedirect($shortlink[0]);
                    } else {
                        throw new Exception("404 Page introuvable");
                    }
                }
            } catch(Exception $e) {
                http_response_code(404);
                $errorMsg = $e->getMessage();
                $this->view = new View("Error");
                $this->view->generate(["errorMsg"=>$errorMsg]);
            }
        }
    }
