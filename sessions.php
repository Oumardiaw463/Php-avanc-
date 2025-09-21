<?php session_start(); // Démarrer la session
 ?>
 <!DOCTYPE html>
 <html>
 <body>
 <?php
 // Définir des variables de session
 $_SESSION["favcolor"] = "green";
 $_SESSION["favanimal"] = "cat";
 echo "Les variables sont définies.";
 ?>
 </body>
 </html>