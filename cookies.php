<?php
 $nom_cookie = "user";
 $valeur_cookie = "Oumar Diaw";
 setcookie($nom_cookie, $valeur_cookie, time() + (86400 * 30), "/"); // 86400 = 1 jour
 ?>
 <html>
 <body>
 <?php
 if(!isset($_COOKIE[$nom_cookie])) {
 echo "Le cookie nommé '" . $nom_cookie . "' n’est pas défini!";
 } else {
 echo "Le cookie '" . $nom_cookie . "' est défini!<br>";
 echo "Bonjour " . $_COOKIE[$nom_cookie];
 }
 ?>