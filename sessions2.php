<?php
 session_start();
 ?>
 <!DOCTYPE html>
 <html>
 <body>
 <?php
 // Affichage des valeurs des variables de session
 echo "Ma couleur fav est 
" . $_SESSION["favcolor"] . ".<br>";
 echo "Mon animal fav est 
" . $_SESSION["favanimal"] . ".";
 ?>
 </body>
 </html>
