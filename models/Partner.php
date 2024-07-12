<?php
class Shortlink
{
        private $id;
        private $name;
        private $description;
        private $logo;
        private $website;
        private $added_date;

        public function __construct(array $data)
        {
                functions::hydrate($this, $data);
        }


        /**
         * Get the value of id
         */
        public function get_id()
        {
                return $this->id;
        }

        /**
         * Set the value of id
         */
        public function set_id($id): self
        {
                $this->id = $id;

                return $this;
        }

        /**
         * Get the value of name
         */
        public function get_name()
        {
                return $this->name;
        }

        /**
         * Set the value of name
         */
        public function set_name($name): self
        {
                $this->name = $name;

                return $this;
        }

        /**
         * Get the value of description
         */
        public function get_description()
        {
                return $this->description;
        }

        /**
         * Set the value of description
         */
        public function set_description($description): self
        {
                $this->description = $description;

                return $this;
        }

        /**
         * Get the value of logo
         */
        public function get_logo()
        {
                return $this->logo;
        }

        /**
         * Set the value of logo
         */
        public function set_logo($logo): self
        {
                $this->logo = $logo;

                return $this;
        }

        /**
         * Get the value of added_date
         */
        public function get_added_date()
        {
                return $this->added_date;
        }

        /**
         * Set the value of added_date
         */
        public function set_added_date($added_date): self
        {
                $this->added_date = $added_date;

                return $this;
        }

        /**
         * Get the value of website
         */
        public function get_website()
        {
                return $this->website;
        }

        /**
         * Set the value of website
         */
        public function set_website($website): self
        {
                $this->website = $website;

                return $this;
        }
}
