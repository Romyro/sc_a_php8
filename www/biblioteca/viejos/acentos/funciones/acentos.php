<?php
foreach($_POST AS $clave => $valor){
    //${$clave} = $valor;
    ${$clave} = utf8_decode($valor);
    //echo $clave." = ".$valor."\n";
}//exit;

if($funcion=="busca1"){
   //Todos los datos ya vienen NO hay que pedirlos
   echo utf8_encode($cadena);
}
?>

<?php
if($_GET[funcion]=="busca2"){
	$cadena = $_GET[cadena];
	echo $cadena;
}
?>