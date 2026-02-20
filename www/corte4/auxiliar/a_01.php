<?php
include("../adodb/adodb.inc.php"); 
include('../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}
?>
<?php
/*
//SUMARIOS
$sql = "SELECT * FROM cor_sumarios ";
$sql.= "WHERE sumario > 1749 ";
$result = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
$cantidad = $result->RecordCount(); //echo $cantidad;
if($cantidad>0){
	while(!$result->EOF){
		$idS = $result->fields['sumario']; //echo $idS."<br>";	
		$mat = $result->fields['materia']; //echo $mat."<br>";		
		$voc = $result->fields['voces']; //echo $voc."<br>";	
		$sum = $result->fields['texto']; //echo $sum."<br>";	
		//sacar ?
		$voc = eregi_replace("\?","-",$voc);	
		$sum = eregi_replace("\?","-",$sum);	
		//reemplazar comillas
		$voc = eregi_replace("^\"+|\"+$","", $voc);
		$sum = eregi_replace("^\"+|\"+$","", $sum); // echo $car."<br>";
		$voc = eregi_replace("\'","\"",$voc);	
		$sum = eregi_replace("\'","\"",$sum);	
		$idF = $result->fields['fallo']; //echo $idF."<br>";
		//GRABAR
			$sql_1 = "INSERT INTO corte_sumarios (id_sumario, id_fallo, materia, voces, sumario) ";
			$sql_1.= "VALUES ('$idS', '$idF', '$mat', '$voc', '$sum') ";
			$res = $db->Execute($sql_1) or die("Error en consulta: $sql_1. " . $db->ErrorMsg());
			//echo $sql_1; exit;
		
		
		
	$result->MoveNext();
	}//while
}//($cantidad>0)
echo "fin";

/*
//FALLOS
	$sql = "SELECT * FROM cor_fallos ";
	$sql.= "WHERE cor_fallos.id > 8 ";
	$result = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount(); //echo $cantidad;
	if($cantidad>0){
		while(!$result->EOF){
			$id = $result->fields['id']; //echo $id."<br>";	
			$fecha = $result->fields['fecha']; //echo $fec."<br>";	
			$Fecha = explode("-",$fecha);
			$fec = $Fecha[0].$Fecha[1].$Fecha[2];
			$num = $result->fields['expediente']; //echo $num."<br>";	
			$car = $result->fields['actor']; $car = trim($car); //echo $car."<br>";	
			//Sacar comillas
			$car = eregi_replace("^\"+|\"+$","", $car); // echo $car."<br>";
			//$car = eregi_replace("^\'+|\'+$","\"", $car);
			//$car = eregi_replace("^\"+|\"+$","", $car);
			$car = eregi_replace("\'","\"",$car);	
			//$s = eregi_replace("  ", " ", $s);
			$jue = $result->fields['magistrados']; //echo $jue."<br>";	
			$sal = $result->fields['sala']; //echo $sal."<br>";	
			$tribunal = "1SC".$sal;
			$tip = $result->fields['tipo']; //echo $tip."<br>";	
			$lib = $result->fields['libro']; //echo $lib."<br>";
			if($lib!=""){$ubicacion = "L".$lib; }	
			else{$ubicacion = ""; }
			$foj = $result->fields['fojas']; //echo $foj."<br>";	
			if($ubicacion!=""){$ubicacion.="-".$foj; }
			$alt = $result->fields['alta']; //echo $alt."<br>";	
			//GRABAR
				$sql_1 = "INSERT INTO corte_fallos (id_fallo, tribunal, fecha, numero, caratula, juez, tipo, www, ubicacion, alta) ";
				$sql_1.= "VALUES ('$id', '$tribunal', '$fec', '$num', '$car', '$jue', '$tip', '$www', '$ubicacion', '$alt') ";
				$res = $db->Execute($sql_1) or die("Error en consulta: $sql_1. " . $db->ErrorMsg());
				//echo $sql_1; exit;
			$result->MoveNext();			
		}//while
	}
	echo "fin";
*/
?>