<?php

class Pages {
    public function __construct() {
        echo 'url[0] Pages has been constructed and loaded <br>';    
    }

    public function index() {
        
    }

    public function about($smell) {
        echo "About function executed <br>";

        echo $smell . "<br>";
    }
}