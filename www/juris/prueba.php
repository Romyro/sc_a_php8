<?php 
$base="archivos/bibli";
$pft="@biblioteca.html";
$prolog="@pie.pft";
$exp_isis="(if v100^n='T1' then v100^v,fi)";
$cip="biblioteca.cip";

$llamada="wwwisis db=$base \"bool=$exp_isis\" pft=$pft prolog=$prolog";

exec($llamada,$salida,$que);

echo $salida.$que;
?>
