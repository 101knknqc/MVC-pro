<?php
    class Alert {
        private $status; // BOOL
        private $type; // 
        private $message; //
        private $data; //
        private $language;

        public const TYPE_SUCCESS = "success";
        public const TYPE_ERROR = "error";
        public const TYPE_DANGER = "danger";
        public const TYPE_WARNING = "warning";
        public const TYPE_INFO = "info";
        public const TYPE_DEFAULT = "default";
        public const TYPE_INVISIBLE = "invisible";

        public function __construct(bool $status, string $type, string $message, ?array $data = NULL) {
            $this->setLanguage();
            $this->setStatus($status) ;
            $this->setType($type);
            $this->setMessage($message) ;
            $this->setData($data) ;
        }

        private function setLanguage() : void {
            Session::start();
            if(file_exists(__DIR__."/../languages/".Session::get("language").".php")) {
                include(__DIR__."/../languages/".Session::get("language").".php");
                //die("OK".Session::get("language"));

            }
        }

        /**
         * Get the value of status
         */
        public function getStatus() : bool
        {
            return (bool) $this->status;
        }

        /**
         * Set the value of status
         */
        public function setStatus(bool $status): self
        {
            $this->status = $status;
            return $this;
        }

        /**
         * Get the value of type
         */
        public function getType() : string
        {
            return filter_var($this->type, FILTER_SANITIZE_STRING);
        }

        /**
         * Set the value of type
         */
        public function setType(string $type): self
        {
            $this->type = $type;
            return $this;
        }

        /**
         * Get the value of message
         */
        public function getMessage() : string
        {
            return filter_var($this->message, FILTER_SANITIZE_STRING);
        }

        /**
         * Set the value of message
         */
        public function setMessage(string $message): self
        {
            $this->message = (@$this->language[trim($message)] ?: $message);
            return $this;
        }
        
        /**
         * Get the value of data
         */
        public function getData() : ?array
        {
            return $this->data;
        }

        /**
         * Set the value of data
         */
        public function setData(?array $data) : self
        {
            $this->data = $data;
            return $this;
        }

        public function asArray() {
            $alert =["type" => $this->type, "status" => $this->status, "message"=> $this->message];
            return ($this->data != null ? array_merge($alert, ["data"=>$this->data]) : $alert);
        }

        public function asJson() {
            return json_encode($this->asArray());
        }

        public function asHtml() {
            return ($this->type == self::TYPE_INVISIBLE ? '' : '<div class="alert alert-'.($this->getType() == self::TYPE_ERROR ? "danger" : $this->getType() ).'">'.$this->getMessage().'</div>');
        }

    }
?>