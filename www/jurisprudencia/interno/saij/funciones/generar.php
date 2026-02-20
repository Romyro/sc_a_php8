<?php
error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php 
//ta:tabla: corte o carmaras - aa:año de la sentencia
//idf:sc_fallos.id, fa:sc_fallos.fallo, fe:sc_fallos.fecha
//nu:sc_fallos.expediente, ca:sc_fallos.actor, sa:sc_fallos.sala 
//ids:sc_sumarios.sumario 
//idsa:sc_saij.id_saij, nf:sc_saij.num_f, ns:sc_saij.num_s
//busca(ta,aa,idf,fa,fe,nu,ca,sa,ids,idsa,nf,ns)
if($funcion=="busca"){
	$sicarga = ""; $nocarga = '<div id="sinCargar">';
	$si=0; $no=0; $salida="";
	
//***********************************************************************//		
//* Encabezado del listado 
//***********************************************************************//	
	$enc = '<div class="subcolumns"><div class="c10l">Fecha</div>';
	$enc.= '<div class="c15l">Expte.</div>';
	$enc.= '<div class="c55l">Carátula</div>';
	$enc.= '<div class="c10l">Cant. Sum.</div>';
	$enc2 = $enc;
	$enc.= '<div class="c10r">Cargados</div></div>'; 
	$enc2.='<div class="c10r"><span id="ltodos">Todos</span> <input type="checkbox" id="todos" onclick="checVerifica(this)"></div></div>'; 
//*********************************//	

	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//Buscar cargados en sc_saij con cantidad de sumarios
	$ta = strtolower($ta);
	$sql = "SELECT saij.aa, saij.archivo, ";
	$sql.= "COUNT(DISTINCT(".$ta."_sumarios.sumario)) AS s, ";
	$sql.= "saij.id_saij, ".$ta."_fallos.fallo, ";
	$sql.= $ta."_fallos.id, ".$ta."_fallos.fecha, ".$ta."_fallos.expediente, ";
	$sql.= $ta."_fallos.actor, ".$ta."_fallos.magistrados, ";	
	if($ta=="sc"){$sql.= $ta."_fallos.sala, "; }
	$sql.= $ta."_fallos.instancia, ".$ta."_fallos.circunscripcion, ".$ta."_fallos.tipo ";
	$sql.= "FROM saij AS saij ";
	$sql.= "RIGHT JOIN ".$ta."_fallos AS ".$ta."_fallos ON(saij.fallo = ".$ta."_fallos.fallo) ";
	$sql.= "LEFT JOIN ".$ta."_sumarios AS ".$ta."_sumarios ON(".$ta."_fallos.fallo = ".$ta."_sumarios.fallo) ";
	$sql.= "WHERE YEAR(".$ta."_fallos.fecha) = '".$aa."' ";	
	//$sql.= "AND saij.tabla LIKE '".$ta."' ";
	$sql.= "GROUP BY ".$ta."_fallos.fallo, saij.tabla ";
	$sql.= "ORDER BY saij.id_saij DESC, "; 
	if($ta=="sc"){$sql.= $ta."_fallos.sala "; }
	if($ta=="cc"){$sql.= $ta."_fallos.instancia "; } //echo "sql: ".$sql."\n"; //exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); //echo "can: ".$can."<br>"; exit;
	if($can > 0){
		while (!$res->EOF){
			$csum = $res->fields['s'];	//echo $csum; exit;
			$ids = $res->fields['id_saij'];
			$fal = $res->fields['fallo'];
			$idf = $res->fields['id']; 
			$tip = $res->fields['tipo'];
			$fec = date("d/m/Y",strtotime($res->fields['fecha'])); //echo $fec; exit;
			$exp = $res->fields['expediente'];
			$act = $res->fields['actor'];
			$mag = $res->fields['magistrados'];
			$ins = $res->fields['instancia'];
			$arc = $res->fields['archivo']; //echo $arc; exit;
			if($ta=="sc"){$sal = $res->fields['sala']; }
			if($ta=="cc"){$cir = $res->fields['circunscripcion']; }
			if($csum>0){
			  if($ids>0){ //cargado en la tabla saij
			  	$si++;
				$sicarga.= '<div class="subcolumns"><div class="c10l">'.$fec.'</div>';
				$sicarga.= '<div class="c15l">'.$exp;
				if($ta=="cc"){$sicarga.= '<br>'.$ins.' - '.$cir.' CJ.'; }
				$sicarga.= '</div>';
				$sicarga.= '<div class="c55l">'.$act.'</div>';
				$sicarga.= '<div class="c10l">'.$csum.'</div>';
				$sicarga.= '<div class="c10r">';
				if($arc!=""){//echo $arc; exit;
					$sicarga.=$arc; 
				}else{
					$sicarga.= '<input type="checkbox" id="s'.$fal.'" checked="true" disabled="true">';
				}
				$sicarga.= '</div></div>';
			  }else{//($idsm>0)
			  	$no++;
			  	$nocarga.= '<div class="subcolumns"><div class="c10l">'.$fec.'</div>';
				$nocarga.= '<div class="c15l">'.$exp;
				if($ta=="cc"){$nocarga.= '<br>'.$ins.' - '.$cir.' CJ.'; }
				$nocarga.= '</div>';
				$nocarga.= '<div class="c55l">'.$act.'</div>';
				$nocarga.= '<div class="c10l">'.$csum.'</div>';
				$nocarga.= '<div class="c10r">';
				$nocarga.= '<input type="checkbox" id="n'.$fal.'" name="noc" onclick="indivi()" >';				
				$nocarga.= '</div>';
				$nocarga.= '</div>';
			  }//($ids>0)
 			}//($csum>0)			
			$res->MoveNext();			
		}//while
	}//($can > 0)
	
	if($si>0){
		$sicarga = $enc.$sicarga;
		$sicarga.= '<div class="subcolumns"><div class="c100l">Cargados tabla saij: '.$si.'</div></div>';
	}else{$sicarga=""; }
	
	if($no>0){
		$nocarga = $enc2.$nocarga.'</div>'; //cierra div id=sinCargar
		$nocarga.= '<div class="subcolumns"><div class="c100l">SIN CARGAR tabla saij: '.$no.' ';
		$nocarga.= '<br><span id="contador">Seleccionados</span><br>';
		$nocarga.= '<input type="button" value="Procesar" disabled="true" id="b_procesa" onclick="procesa()"></div></div>';		
	}else{$nocarga=""; }
		
	$db->Close();
	
	echo $sicarga.'<br>'.$nocarga.'<div class="subcolumns"><div class="c100l"> TOTAL: '.($si + $no).'</div></div>';		
}


if($funcion=="procesa"){
	$ult_f=""; $id_antes = ""; $g=0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$ta = strtolower($ta);
	$sql = "SELECT ".$ta."_fallos.id, ".$ta."_fallos.fallo, YEAR(".$ta."_fallos.fecha) AS aa, ";
	$sql.= $ta."_sumarios.sumario ";
	$sql.= "FROM ".$ta."_fallos AS ".$ta."_fallos, ".$ta."_sumarios AS ".$ta."_sumarios ";
	$sql.= "WHERE ".$ta."_fallos.fallo = ".$ta."_sumarios.fallo ";
	$sql.= "AND ".$ta."_fallos.fallo IN(".$fallos.") ";
	$sql.= "ORDER BY ".$ta."_fallos.fallo, ".$ta."_sumarios.sumario "; //echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		//CONSULTAR en tabla saij último número de fallo grabado
		$sql2 = "SELECT MAX(num_f) AS ult FROM saij ";
		$sql2.= "WHERE saij.aa LIKE '".$aa."' ";
		// echo  $sql2."<br>"; //exit;				
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
		$ult_f = $res2->fields['ult']; //echo "ult_f: ".$ult_f."<br>"; exit;
		if($ult_f==""){$ult_f = substr($aa,2).'191000'; }
		//FIN CONSULTAR en tabla saij último número de sumario grabado
	
		//CONSULTAR en tabla saij último número de sumario grabado
		$sql2 = "SELECT MAX(num_s) AS ult FROM saij "; //echo $sql2; exit;
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
		$ult_s = $res2->fields['ult'];	//echo $ult_s; exit;
		//FIN CONSULTAR en tabla saij último número de sumario grabado	
		while(!$res->EOF){
			$aa = $res->fields['aa'];	
			$id_fallo = $res->fields['id'];
			$fallo = $res->fields['fallo'];
			$id_sumario = $res->fields['sumario'];
			if($id_antes!=$id_fallo){
				$id_antes=$id_fallo;	
				$ult_f++;			
			}
			$ult_s++;
			$alta = date('YmdHis'); 
			$sql2 = "INSERT INTO saij(aa, id_fallo, fallo, id_sumario, num_f, num_s, alta, tabla) ";
			$sql2.= "VALUES ('$aa','$id_fallo','$fallo','$id_sumario','$ult_f','$ult_s','$alta','$ta') ";
			//echo $sql2."\n";
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$afe2 = $db->Affected_Rows();
			if($afe2>0){$g++;}
			
			
			
			$res->MoveNext();			
		}//while
	}//if($can>0)
	echo $g;
}

/*
$query = "INSERT INTO ".$ta."_fallos (fallo, fecha, expediente, actor, demandado, objeto, ";
	$query.= "magistrados, instancia, ";
	$query.= "circunscripcion, tipo, libro, fojas, alta";
	if($sala=="1" OR $sala=="2"){
		$query.= ", sala)";
	}else{ $query.= ")"; }	
	$query.= "VALUES ('$fallo', '$fecha', '$expediente', '$actor', '$demandado', '$objeto', ";	
	$query.= "'$magistrados', '$instancia', ";
	$query.= "'$circunscripcion', '$tipo', '$libro', '$fojas', '$alta'";
	if($sala=="1" OR $sala=="2"){
		$query.= ", '$sala')";
	}else{ $query.= ")"; }	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows();
*/


?>
<?php
if($funcion=="buscaMat"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM materias ORDER BY materia";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		$cuerpo="";
		while (!$result->EOF){
			$id_materia = $result->fields['id_materia'];	
			$materia = $result->fields['materia'];
			$mat = strtoupper($materia);
			$cuerpo.= "<option value='".$mat."'>".$mat."</option>";
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="materia" id="materia" class="materia" onchange="cbiaMat()" >';
	$cuerpo = "<option value='0'>Seleccionar...</option>".$cuerpo;
	$fin = '</select>';
	//echo $cuerpo;exit;
	echo $inicio.$cuerpo.$fin;
}

?>
