<html>

<head>
    <title>

    </title>
</head>

<body>
    Ecco a te il costo delle pizza scelta!!!
    Vedi se riesci ad usuffruire del codice sconto di 3 euro inserendo il codice "ProfCauTheBest&Bast"

    <?php

   $Basepizza= $_GET['base'];
   $Ingredienti= $_GET['Ingredienti'];
   $Extra= $_GET['extra'];
   $codice = $_GET['codice_sconto'];

   $imponibile = $Basepizza + $Ingredienti + $Extra;
   $IVA = $imponibile * 0.22;
   $totale = $imponibile + $IVA;

   if ($codice == "ProfCauTheBest&Bast") {
     $totale = $totale - 3;
     echo "Il codice sconto è stato correttamente applicato!";
}
    else
      {echo "Il codice sconto non è corretto";}


echo "<h3>Risultati:</h3>";
echo "Imponibile: € $imponibile <br>";
    echo "IVA (22%): € $IVA <br>" ;
    echo "Totale da pagare: € $totale";

?>

</body>
</html>