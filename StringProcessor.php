<?php
    class StringProcessor {
        private $text;

        public function __construct($text){
            $this->text = $text;
        }

        public function reverse(){
            $this->text = strrev($this->text);
            return $this->text;
        }

        public function toUpper(){
            $this->text = strtoupper($this->text);
            return $this->text;
        }

        public function toLower(){
            $this->text = strtolower($this->text);
            return $this->text;
        }

        public function length(){
            $this->text = strlen($this->text);
            return $this->text;
        }
    }
?>