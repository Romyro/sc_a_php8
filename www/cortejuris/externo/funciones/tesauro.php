<?php
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('basicas.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){//${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="busT"){
	//EJECUTAR CONSULTA
	$voz = trim($voz);
	$voz = strtoupper($voz);
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT termino, cant FROM terminos2 ";
	$query.= "WHERE termino LIKE '".$voz."%' ";
	//$query.= "OR termino LIKE '%\s".$voz."%' "; 
	$query.= "ORDER BY termino "; //echo $query; exit;		

	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount(); //echo $total." - ".$query; exit;
	$registro = '<div>';
	$registro.= 'Cerrar&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="cierraT()" />|X|</a></span>';
	$registro.= '</div><hr>';
	$registro.= '<div id="internoT">';
	
	if($total > 0){		
		while(!$result->EOF){
			$tesauro = $result->fields['termino']; //echo $tesauro."<br>"; //exit;			
			$cant = $result->fields['cant'];
			$t= '<a href="index.php" onclick="eliT(\''.$tesauro.'\'); return false" >'.$tesauro.' ('.$cant.')</a>';
			$registro.= $t."<br>";
			$result->MoveNext();
		}//while		
	}else{//($total > 0)
		$encontrados = "";
		$registro.= "<br>Sin Coincidencias<br>";		
	}//($total > 0)
	$registro.= '</div>';
	$registro = normalHtml($registro);
	$db->Close();
	echo utf8_encode($registro);	
}
?>