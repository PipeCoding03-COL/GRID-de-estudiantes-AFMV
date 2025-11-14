<?php
/*
---------------------------------------------
Universidad Libre - Cali
Programación Web - Corte 3
Autor: Andrés Felipe Martínez Veloza - Código: 2316613
---------------------------------------------
*/

require 'config.php';
session_destroy();
header('Location: index.php');
?>