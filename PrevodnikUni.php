    <?php 

    class PrevodnikUni extends Prevodnik
    {
        public $soustava;
        public $vysledek;

        function __construct(string $cislo, int $soustava)
        {
            $this->cislo = $cislo;
            $this->soustava = $soustava;
        }

        function preved(){
            if ($this->soustava > 0){
                $this->vysledek = base_convert($this->cislo, 10, $this->soustava);
                return $this->vysledek;
            }
            else{
                return "Spatny vyber cisel"; 
            }
        }
    }

    ?>