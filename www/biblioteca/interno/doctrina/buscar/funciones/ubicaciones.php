<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');

header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//mysql_query("SET NAMES 'utf8'");
?>
<?php
foreach($_POST AS $clave => $valor) {//${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php

if($funcion=="buscar"){
	$salida = ""; $faltantes=0;
	$antes=0;
	$Ubi = array();
	//$sql = "SELECT mfn, inventario, ubicacion FROM v_unidades ";
	$sql = "SELECT DISTINCT ubicacion FROM v_unidades ";
	$sql.= "WHERE ubicacion NOT LIKE 'R' ";
	$sql.= "AND ubicacion NOT LIKE '11111%' ";
	$sql.= "AND ubicacion NOT LIKE '11112%' ";
	$sql.= "ORDER BY ubicacion ";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $sql."<hr>".$can; exit;			
	if($can>0){		
		
		while(!$res->EOF){
			$mfn=""; $inv=""; $ubi="";
			//$mfn = $res->fields['mfn']; 
			//$inv = $res->fields['inventario'];
			$ubi = intval($res->fields['ubicacion']);
			//$salida.= $ubi.'<br>';
			if($ubi>0){array_push($Ubi, $ubi);}
			$res->MoveNext();	
		}//while
		sort($Ubi,SORT_NUMERIC);
		$c = count($Ubi);
		if($c>0){
			for($i=0; $i<$c; $i++){
				$valor = $Ubi[$i]; 
				$resto = $valor - $antes;
				if($resto>1){//echo $valor; exit;
					//echo 'antes: '.$antes.' valor: '.$valor.' resto: '.$resto.'<br>'; exit;
					//$salida.= $valor.'<br>';
					//$salida.= 'antes: '.$antes.' valor: '.$valor.' resto: '.$resto; //echo $salida; //exit;
					
					for($k=1;$k<$resto;$k++){
						//echo 'k: '.$k.'<br>'; 
						//echo $antes + $k.'<br>';
						$salida.= $faltantes + 1;
						$aux = $antes + $k;
						//$salida.= ' - - falta: '.$aux.', '; 	
						$salida.= ') - '.$aux.'<br>'; $faltantes++;											
					}
					//$salida.='<br>'; 
					
					//echo $salida; exit;
					
				}
				$antes = $valor;
				
			}
		}
		
		/*foreach ($Ubi as $clave => $valor) {
   			//echo "Ubi[" . $clave . "] = " . $valor . "\n";
			 $salida.= $valor.'<br>';
		}
		*/
	}
	echo '<br> <br>'.$sql.'<br> <br>faltantes: '.$faltantes.'<hr><hr>'.$salida;
}
?>