<?php
//session_start();
header('Content-Type: application/json');
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
//include('fix_idems.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if($funcion == "prueba"){
	//$tablaSumarios
	
	$tabla = '<table id="vocesTable" class="display">
        <thead>
            <tr>
                <th>Voz</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>';

/*
// Guiones
	$sql = 'UPDATE '.$tablaSumarios.' SET '.$tablaSumarios.'.voces = REPLACE(voces,"-"," - ")';
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	$afe = $db->Affected_Rows();
	//echo "Reemplazos: ".$afe; exit;
	$guiones = 0;
	$guiones = arreglarGuiones($db, $tablaSumarios, "0");
	//echo "Repeticiones: ".$guiones; exit;
	$msg.= "Guiones Fixeados: ".$guiones." vez<br>";
*/
	
// Vaciar tabla voces	
	$tablaVoces = "";
	switch($tablaSumarios){
		case "cor_base_sumarios": $tablaVoces = "cor_base_voces"; break;
		case "sc_sumarios": $tablaVoces = "sc_voces"; break;
		case "cc_sumarios": $tablaVoces = "cc_voces"; break;
		default: $tablaVoces = "";
	}
	
	if ( $tablaVoces == "" ){
		echo $sale; exit;
	} // $tablaVoces == ""
	
	$V = array();
	$subidos = 0;
	$maxs = 0; // valor sumario máximo
	$mins = 1; // valor sumario minimo
	//echo "prueba"; exit;
	$sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS vo 
		    FROM sc_fallos AS f 
			INNER JOIN sc_sumarios AS s ON f.fallo = s.fallo
			WHERE f.sala LIKE '1'
			AND f.fecha >= '20230101' 
			AND f.fecha < '20240101'";
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount();	
	
	if ( $can == 1 ) {
		$vo = $res->fields['vo']; 
		$vo = trim($vo);
		$vo = str_replace('  ', ' ', $vo);	
		$vo = str_replace(' -', '-', $vo);	
		$vo = str_replace('- ', '-', $vo);	
		$vo = str_replace('  ', ' ', $vo);
		
		//echo $vo; exit;
		$Vo = explode("-",$vo);
		// Eliminar valores duplicados del array original
		//$Vo = array_unique($Vo);
		//arsort($Vo); //print_r($Vo); 
		$data = array_count_values($Vo);
		//echo count($data); exit;
		//print_r($dada);
		//exit;
		// Ordenamos el array en función de los valores (cantidades) en orden descendente
		arsort($data);
		
	//	print_r($data);	
		// Limitar el array a los primeros 10 elementos
		//$data_limitado = array_slice($data, 0, 10, true);	
		// Retornamos el array limitado como JSON
		//echo json_encode($data_limitado);
		
		foreach ($data as $voz => $cantidad){
            $tabla.= '<tr><td>'.utf8_encode($voz).'</td><td>'.$cantidad.'</td></tr>';
        }
	}
	//echo $msg; exit;
	
	$tabla.= '</tbody></table>';
	echo $tabla; exit;
}






function arreglarGuiones($db, $tablaSumarios, $repeticiones){
	$repeticiones++;
	$sq = 'UPDATE '.$tablaSumarios.' SET '.$tablaSumarios.'.voces = TRIM(voces) ';
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());	
	$af = $db->Affected_Rows();
	
	$sq = 'UPDATE '.$tablaSumarios.' SET '.$tablaSumarios.'.voces = REPLACE(voces,"  "," ") ';
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());	
	$af = $db->Affected_Rows();
	
	$sq = 'SELECT '.$tablaSumarios.'.voces 
		   FROM '.$tablaSumarios.' 
		   WHERE '.$tablaSumarios.'.voces LIKE "%  %" '; 	
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
	$ca = $re->RecordCount();	
	//echo $sq."<br>can: ".$ca; exit;
	if ( $ca > 0 ){
		return arreglarGuiones($db, $tablaSumarios, $repeticiones);
	}
	
	return $repeticiones;
	
}


if($funcion == "fixear"){
	//$tablaSumarios
	
	$msg = "";

/*
// Guiones
	$sql = 'UPDATE '.$tablaSumarios.' SET '.$tablaSumarios.'.voces = REPLACE(voces,"-"," - ")';
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	$afe = $db->Affected_Rows();
	//echo "Reemplazos: ".$afe; exit;
	$guiones = 0;
	$guiones = arreglarGuiones($db, $tablaSumarios, "0");
	//echo "Repeticiones: ".$guiones; exit;
	$msg.= "Guiones Fixeados: ".$guiones." vez<br>";
*/
	
// Vaciar tabla voces	
	$tablaVoces = "";
	switch($tablaSumarios){
		case "cor_base_sumarios": $tablaVoces = "cor_base_voces"; break;
		case "sc_sumarios": $tablaVoces = "sc_voces"; break;
		case "cc_sumarios": $tablaVoces = "cc_voces"; break;
		default: $tablaVoces = "";
	}
	
	if ( $tablaVoces == "" ){
		echo $sale; exit;
	} // $tablaVoces == ""
	
	$V = array();
	$subidos = 0;
	$maxs = 0; // valor sumario máximo
	$mins = 1; // valor sumario minimo
	
	$sql = 'TRUNCATE TABLE '.$tablaVoces;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	
// Detectar sumario máximo y mínimo
	$sql = 'SELECT Max(s.sumario) AS maxs FROM '.$tablaSumarios.' AS s ';	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount();	
	if ( $can == 1 ){ 
		$maxs = $res->fields['maxs']; 
		$msg.= "Sumario máximo: ".$maxs."<hr>";
		//echo $msg; exit;
		$msg.= llenarTablaVoces($db,$tablaSumarios,$tablaVoces,$mins,$maxs,0,"");
		//$V_final = array();
		//$msg.= TablaVocesCant($db,$tablaSumarios,$tablaVoces,$mins,$maxs,0,"",$V_final);
	}
	
	echo $msg; exit;
	
	
}




function llenarTablaVoces($db,$tablaSumarios,$tablaVoces,$min,$max,$subidos,$mensaje){
	//echo "<br>min= ".$min;	
	//echo "<br>max= ".$max;
	$maximo = $min + 1000;
	$sq = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS vo 
		   FROM ".$tablaSumarios." AS s 
		   WHERE s.sumario >= ".$min."  
		   AND s.sumario < ".$maximo; 	

	$mensaje.="<br>".$sq;

	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount();

//	return $mensaje."<br>".$ca;
	
	if ( $ca == 1 ) {
		$vo = $re->fields['vo']; 
		$vo = trim($vo);
		$vo = str_replace('  ', ' ', $vo);	
		$vo = str_replace(' -', '-', $vo);	
		$vo = str_replace('- ', '-', $vo);	
		$vo = str_replace('  ', ' ', $vo);
		
		//echo $vo; exit;
		$Vo = explode("-",$vo);
		// Eliminar valores duplicados del array original
		//$Vo = array_unique($Vo);
		//sort($Vo); //print_r($Vo); 
		//$repeticiones = array_count_values($Vo);

		//print_r($repeticiones);
		//exit;
		$lo = count($Vo);
		for ( $i = 0; $i < $lo; $i++ ) {
			//$afe = $can2 = 0;
			$v = trim($Vo[$i]);
			
			$sq2 = "INSERT INTO ".$tablaVoces." (voz) VALUES('$v')"; //echo $sq2; exit;
			$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			if ( $afe == 0 ) { $mensaje.= '<br>Pos.: '.$i.' - Voz: '.$v; }	
			if ( $afe == 1 ) { $subidos++; }	
			
		} // for $i
	} // $ca == 1
	
	
	
	$mensaje.= "<br>subidos: ".$subidos;
	
	$min = $min + 1000;
	if ( $min <= $max ) {		
		return llenarTablaVoces($db,$tablaSumarios,$tablaVoces,$min,$max,$subidos,$mensaje);				
	}
	else { 		
		// Eliminar Duplicados
		$sq3 = "DELETE FROM ".$tablaVoces." 
				WHERE id_voz IN (
					SELECT id_voz
					FROM (
						SELECT id_voz, ROW_NUMBER() OVER (PARTITION BY voz ORDER BY id_voz) AS rn
						FROM ".$tablaVoces." 
					) AS t
					WHERE rn > 1
				)";
		$re3 = $db->Execute($sq3) or die("Error: $sq3. " . $db->ErrorMsg());
		$af3 = $db->Affected_Rows();
		
		$total = $subidos - $af3;
		
		$mensaje.= "<br>Registros Totales: ".$total;
		
		return $mensaje; 
	}
	

}


?>