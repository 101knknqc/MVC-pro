<?php
    class View {
        private $default_title = "LA.GP";
        private $_file;
        private $_t;
        private $_folder;
        private $translation;
        private $language;

        public function __construct($action, $folder = "landing") {
            $this->_folder = $folder;
            $this->_file=PATH_VIEWS.'/'.$folder.'/view'.$action.'.php';
            include(__DIR__."/../languages/".LANGUAGE.".php");
			$this->translation = $translate;
			$this->language = $shownLanguage;
        }

        public function test($test) {
            return $test;
        }

        public function prepare($data = [], $template = false, $title = null) {
            $content = $this->generateFile($this->_file, 
            array_merge($data, 
                [
                    "translate" => $this->translation,
                    'shownLanguage' => $this->language
                ]
            ));
            if($template == false) {
                return $content;
            } else {
                define("LANGUAGE_PATH", "/".LANGUAGE."/");
                $data = array_merge($data, [
                    'title' =>  ($title== null ?$this->default_title : $title),
                    'content' => $content,
                    "translate" => $this->translation,
                    'shownLanguage' => $this->language
                ]);
                $view = $this->generateFile(PATH_VIEWS."/".$this->_folder.'/template.php', $data);
                return $view;
            }
        }

        public function generate($data = [], $template = true, $title = null) {
            echo $this->prepare($data, $template, $title);
            die();
        }

        private function generateFile($file, $data){
            if(file_exists($file)) {
                extract($data);
                ob_start();
                require $file;
                $result = ob_get_clean();
                if(isset($_VIEW))
                    $scripts = $_VIEW["scripts"];
                return $result;
            } else {
                http_response_code(404);
                throw new Exception("Impossible d'afficher la page demander");
            }
        }
    }
