<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPONY</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <?php 
     $server = "localhost";
     $user = "root";
     $password = "";
     $database = "opony";

     $connection = mysqli_connect($server, $user, $password, $database);
    ?>
     <div class="blok_glowny">
       <div class="blok_boczny">
          <?php
  $q = mysqli_query($connection, "SELECT producent, cena, sezon FROM opony");

while($row = mysqli_fetch_assoc($q)){

    $img = "";
    $alt = "";

    if($row['sezon'] == 'zimowa'){
        $img = "zima.png";
        $alt = "Zima logo";
    }
    elseif($row['sezon'] == 'letnia'){
        $img = "lato.png";
        $alt = "Lato logo";
    }
    elseif($row['sezon'] == 'uniwersalna'){
        $img = "uniwer.png";
        $alt = "Uniwer logo";
    }

    echo "<div class='boczny_div'>";
    echo "<img src='".$img."' alt='".$alt."' class='boczny_img'>";
    echo "<p class='boczny_opona'>Opona: ".$row['producent']."</p>";
    echo "<p></p>";
    echo "<p class='boczny_cena'>Cena: ".$row['cena']."</p>";
    echo "</div>";
}
          
          ?>
         <a href="https://opona.pl/">Więcej opcji</a>
       </div>       
     </div>
                    
        </div>
        <div class="sekcja_1">
          <img src="opona.png" alt="opona">
          <h2>Opona Dnia</h2>
           <?php
           $t = mysqli_query($connection,"SELECT producent, model, sezon, cena FROM opony ORDER BY RAND() LIMIT 1");
           while ($row = mysqli_fetch_assoc($t)){
               echo "<p class='sekcja_1_opona'> ".$row['producent']." ".$row['model']."</p>";
               echo "<p class='sekcja_1_sezon'>Sezon: ".$row['sezon']."</p>";
               echo "<p class='sekcja_1_cena'>Tylko ".$row['cena']." zl</p>";
           }
           ?>
        </div>
        <div class="sekcja_2">
          <h2>Najnowsze zamówienia</h2>
               <?php
           $t = mysqli_query($connection,"SELECT opony.nr_kat, zamowienie.ilosc,  opony.model, opony.sezon, opony.cena FROM opony JOIN zamowienie ON opony.nr_kat = zamowienie.nr_kat ORDER BY RAND() LIMIT 1");
           while ($row = mysqli_fetch_assoc($t)){
               
               echo "<p class='sekcja_1_opona'> ".$row['nr_kat']." ".$row['ilosc']." sztuk modelu ".$row['model']."</p>";
               echo "<p class='sekcja_1_sezon'>Sezon: ".$row['sezon']."</p>";
               echo "<p class='sekcja_1_cena'>Wartosc zamówienia ".$row['cena']." zl</p>";
           }
           ?>
        </div>
     </div>
     <div class="blok-stopki">
          <p>Stronę wykonal: tt_tihiy_gosty</p>
     </div>
</body>
</html>