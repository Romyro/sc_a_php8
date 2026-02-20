<?php
error_reporting(E_ALL);
include('../../../Connections/bibli.php');
include("../../../adodb/adodb.inc.php"); 
//include_once('adodb-listar.inc.php');
include('formato.php');
header('Content-Type: text/html; charset=UTF-8');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
}// exit;
?>

<?php
if($funcion=="listarFS"){
	$d="";
	$can = 0;
	
	$sql = "SELECT cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
	$sql.= "cam_fallos.caratula, cam_sumarios.id_sumario, ";
	$sql.= "COUNT(cam_sumarios.id_sumario) AS fichados, ";
	$sql.= "COUNT(cam_sumarios.sumencc) AS subidos ";
	$sql.= "FROM cam_fallos ";
	$sql.= "LEFT JOIN cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "WHERE cam_fallos.tribunal LIKE '".$tribunal."' ";
	$sql.= "AND YEAR(cam_fallos.fecha) = '".trim($aaaa)."' "; 
	$sql.= "GROUP BY cam_fallos.id_fallo ";
	$sql.= "ORDER BY ";
	switch($columna){
		case "fecha": $sql.= "cam_fallos.fecha "; break;
		case "numero": $sql.= "cam_fallos.numero "; break;	
		case "caratula": $sql.= "cam_fallos.caratula "; break;	
		case "fichados": $sql.= "fichados "; break;	
		case "subidos": $sql.= "subidos "; break;	
	}
	switch(strtoupper($metodo)){
		case "ASC": $sql.= "ASC "; break;		
		case "DES": $sql.= "DESC "; break;
	}
			
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		$d = armarListado($db,$res,$aaaa);
	}//$can>0	
	echo $can.'@@'.utf8_encode($d);			
}



if($funcion=="buscarFS"){
	//id_F,fecha,numero,caratula,id_S,materia,voces,sumario,tribunal,accion
	$sale = "";
	$msg="";
	if($accion=="mostrarFS"){
		$sql = "SELECT cam_fallos.*,  ";
		$sql.= "cam_sumarios.id_sumario, cam_sumarios.materia, cam_sumarios.voces, cam_sumarios.sumario, ";
		$sql.= "cam_sumarios.origen, cam_sumarios.sumencc, cam_sumarios.estado ";
		$sql.= "FROM cam_fallos cam_fallos ";
		$sql.= "LEFT JOIN cam_sumarios cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
		if(isset($id_F) AND $id_F > 0){
			$sql.= "WHERE cam_fallos.id_fallo LIKE '".$id_F."' "; 
			$sql.= "ORDER BY cam_sumarios.id_sumario ASC ";
		}else{$msg="ERROR: variable $id_F sin consignar - línea 63"; }
	}
//	echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	
	if($can>0){
		$sale = armarFS($db,$res,$accion);
		echo $sale; exit;
	}

}

















/// FORMATO

function armarListado($db,$re,$aaaa){	
	$fs = ""; $f=""; $s=""; $cs=0; //cantidad de sumarios del fallo
	$i=0; //cantidad de fallos 

	while(!$re->EOF){
		//cam_fallos
		$idF=""; $tribunal=""; $fecha=""; $numero=""; $caratula="";
		$juez=""; $www=""; $ubicacion=""; $falloencc=""; 		
		//cam_sumarios
		$idS=""; $materia=""; $voces=""; $sumario=""; $sumencc=""; $estado="";
		//		
		if(isset($re->fields['id_fallo'])){$idF = $re->fields['id_fallo']; }
		if(isset($re->fields['tribunal'])){$tribunal = $re->fields['tribunal']; }
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; $fecha = date("d/m/Y",strtotime($fecha)); }
		if(isset($re->fields['numero'])){$numero = $re->fields['numero']; }		
		if(isset($re->fields['caratula'])){$caratula = $re->fields['caratula']; }
		//COUNT(cam_sumarios.id_sumario) AS fichados
		//COUNT(cam_sumarios.sumencc)  AS subidos
		$fichados=0; $subidos=0;
		if(isset($re->fields['fichados'])){$fichados = $re->fields['fichados']; }
		if(isset($re->fields['subidos'])){$subidos = $re->fields['subidos']; }
	
		$i++;
		$pos=90;
		if($pos!==false){$actor = substr(trim($caratula),0,$pos)."...";  }	
		$dif=0;
		if($fichados==0){
			$fichados = '<span class="rojo">'.$fichados.'</span>'; 
			$subidos = '<span class="rojo">'.$subidos.'</span>'; }
		if($fichados>0){
			$dif = $fichados - $subidos;
			if($dif==0){$subidos = '<span class="verde">'.$subidos.'</span>'; }
			if($dif>0){$subidos = '<span class="naranja">'.$subidos.'</span>'; }
		}
			
		$fs.= '<tr onClick="buscarFS(\''.$idF.'\',\'\', \'\', \'\', \'\', \'\', \'\',\'\', \''.$tribunal.'\',\'mostrarFS\')">';
		$fs.= '<td>'.$fecha.'</td><td>'.$numero.'</td><td>'.$actor.'</td><td>'.$fichados.'</td><td>'.$subidos.'</td></tr>';
		$fs.= '</tr>';

		$re->MoveNext();					
	}//while(!$re->EOF)	
	
		
	$encabeza = '<table id="lista_table">';
	$encabeza.= '<tr>';
	$encabeza.= '<th class="th_fecha"><a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'fecha\',\'asc\')"><i class="fas fa-caret-up"></i></a>';
	$encabeza.= '&nbsp;&nbsp;Fecha&nbsp;&nbsp;';
	$encabeza.= '<a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'fecha\',\'des\')"><i class="fas fa-caret-down"></i></a></th>';	
		
	$encabeza.= '<th class="th_numero"><a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'numero\',\'asc\')"><b class="fas fa-caret-up"></b></a>';
	$encabeza.= '&nbsp;&nbsp;Expte.&nbsp;&nbsp;';
	$encabeza.= '<a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'numero\',\'des\')"><b class="fas fa-caret-down"></b></a></th>';
	
	$encabeza.= '<th class="th_caratula"><a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'caratula\',\'asc\')"><b class="fas fa-caret-up"></b></a>';
	$encabeza.= '&nbsp;&nbsp;Car&aacute;tula&nbsp;&nbsp;';
	$encabeza.= '<a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'caratula\',\'des\')"><b class="fas fa-caret-down"></b></a></th>';
	
	$encabeza.= '<th class="th_sumarios"><a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'fichados\',\'asc\')"><b class="fas fa-caret-up"></b></a>';
	$encabeza.= '&nbsp;&nbsp;Sumarios&nbsp;&nbsp;';
	$encabeza.= '<a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'fichados\',\'des\')"><b class="fas fa-caret-down"></b></a></th>';
	
	$encabeza.= '<th class="th_subidos"><a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'subidos\',\'asc\')"><b class="fas fa-caret-up"></b></a>';
	$encabeza.= '&nbsp;&nbsp;Subidos&nbsp;&nbsp;';
	$encabeza.= '<a onClick="listarFS(\''.$aaaa.'\',\''.$tribunal.'\',\'subidos\',\'des\')"><b class="fas fa-caret-down"></b></a></th>';
	$encabeza.= '</tr>';
		
	return $encabeza.$fs.'</table>';	
}




?>