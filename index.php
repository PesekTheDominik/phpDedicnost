<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        require_once "Prevodnik.php";
        require_once "PrevodnikUni.php";

        $cisla = array();

        $cisla[] = new Prevodnik(20);
        $cisla[] = new PrevodnikUni(15, 16);
        $cisla[] = new Prevodnik(90);
        $cisla[] = new PrevodnikUni(-10, 8);
        $cisla[] = new Prevodnik(128);
        $cisla[] = new PrevodnikUni(10, 0); 

        foreach ($cisla as $cislo){
            echo $cislo->preved().'<br>';
        }
    
    ?>
</body>
</html>