<?php

class Prevodnik {   //třída převádí zadané číslo z desítkové soustavy do dvojkové

    public $cislo;

    public function __construct($cislo) {
        $this->cislo = $cislo;
    }

    public function otestuj() {     //otestuje, jestli je číslo menší než 0
        if ($this->cislo < 0) {
            return 0;
        } else {
            return 1;
        }
    }

    public function preved() {  //převede z desítkové do dvojkové soustavy
        return base_convert($this->cislo, 10, 2);
    }

}
