<?php
/*
---------------------------------------------
Universidad Libre - Cali
Programación Web - Corte 3
Autor: Andrés Felipe Martínez Veloza - Código: 2316613
---------------------------------------------
*/

require 'config.php';
if(!isset($_SESSION['user_id'])) exit;
$user_id=$_SESSION['user_id'];
$table='estudiantes';

$columns=$_POST['columns']??[];
$sort_field=$_POST['sort_field']??null;
$sort_dir=$_POST['sort_dir']??'ASC';
$filter_field=$_POST['filter_field']??null;
$filter_op=$_POST['filter_op']??null;
$filter_val=$_POST['filter_value']??null;

$colsStmt=$pdo->query("DESCRIBE $table");$allCols=[];
while($r=$colsStmt->fetch())$allCols[]=$r['Field'];
$columns=array_intersect($columns,$allCols);
$json=json_encode(array_values($columns));

$stmt=$pdo->prepare("INSERT INTO user_grid_prefs(user_id,table_name,columns_json,sort_field,sort_dir,filter_field,filter_op,filter_value)
VALUES(:u,:t,:c,:sf,:sd,:ff,:fo,:fv)
ON DUPLICATE KEY UPDATE columns_json=:c,sort_field=:sf,sort_dir=:sd,filter_field=:ff,filter_op=:fo,filter_value=:fv");
$stmt->execute([':u'=>$user_id,':t'=>$table,':c'=>$json,':sf'=>$sort_field,':sd'=>$sort_dir,':ff'=>$filter_field,':fo'=>$filter_op,':fv'=>$filter_val]);
header("Location: grid.php");
?>