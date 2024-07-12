<?php
     class Session {

        public function __construct() {
            $this->set("crsf", Random::string(16));
            $this->start();
        }
        public static function start() : bool {
            if(session_name() != "azr") @session_name("azr");
            return @session_start();
        }

        public static function logout() {
            unset($_SESSION);
            session_unset();
            session_destroy();
            setcookie("azr_session", "", time()-10, "/");
        }

        public static function get($key) {
            self::start();
            return @$_SESSION["userdata"][$key];
        }

        public static function set($key, $value) : void {
            self::start();
            if(empty($_SESSION["userdata"])) $_SESSION["userdata"] = [];
            $_SESSION["userdata"][$key] = $value;
        }
    }