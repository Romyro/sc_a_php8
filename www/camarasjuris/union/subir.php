<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>UNI&Oacute;N 7</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<p>Subir todos los registros de cam_fallos, cam_sumario a cc_fallos, cc_sumarios sabiendo que en cc_fallos y en cc_sumarios NO ESTAN LOS REGISTRO, o sea desde cero.</p>

<?PHP

inicio($db);
function inicio($db){
	$li = 0; $tri="";
	$Tri = array("1CC1","1CC2","1CC3","1CC4","1CC5");
	$C = count($Tri); //echo $C; exit;
	for($i=0;$i<$C;$i++){
	 	$tri = $Tri[$i];
		echo "<br>TRIBUNAL: ".$tri."<br>"; //exit;
		$li = limpiar($db,$tri); //echo $li; exit;
		if($li==1){}
		echo "<hr>";
	}	
	subirdesdecero($db); 
}

//Reparar datos según Tribunal
/*$li = 0;
$tri = "1CC4";
echo "<br>TRIBUNAL: ".$tri."<br>";
$li = limpiar($db,$tri); //echo $li; exit;
//$li=1;
if($li==1){subirdesdecero($db); }

*/


function limpiar($db,$tri){
	$inst = "";
	switch($tri){
		case "1CC1": $inst = "CC1"; break;
		case "1CC2": $inst = "CC2"; break;
		case "1CC3": $inst = "CC3"; break;
		case "1CC4": $inst = "CC4"; break;
		case "1CC5": $inst = "CC5"; break;
		case "1CM1": $inst = "CF1"; break;		
	}

	//BORRAR DE LA TABLA cc_sumarios todos los sumarios subidos desde la bases cam_fallos y cam_sumarios
	$sql = "DELETE FROM cc_sumarios WHERE cc_sumarios.fallo IN(";
	$sql.= "SELECT cc_fallos.fallo FROM cc_fallos ";
	$sql.= "WHERE cc_fallos.instancia LIKE '".$inst."' ";
	$sql.= "AND cc_fallos.circunscripcion LIKE '1' ";
	$sql.= "AND cc_fallos.expediente IN (SELECT cam_fallos.numero FROM cam_fallos ";
	$sql.= "WHERE cam_fallos.tribunal LIKE '".$tri."')) "; 
	//$sql.= "AND cam_fallos.numero LIKE '34189'";//echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	echo "<br>Sumarios Eliminados de cc_sumarios: ".$db->Affected_Rows()."<br>";
	if($db->Affected_Rows()==0){echo "ERROR, ERROR al borrar de la tabla cc_sumarios.<br>"; return 0; }	
	
	//PONER en cam_sumarios.sumencc = "NULL"
	$sql = "UPDATE cam_sumarios SET cam_sumarios.sumencc = NULL ";
	$sql.= "WHERE cam_sumarios.id_fallo IN(";
	$sql.= "SELECT id_fallo FROM cam_fallos WHERE cam_fallos.tribunal LIKE '".$tri."') ";
	//$sql.= "AND cam_fallos.id_fallo LIKE '157') "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	echo "<br>cam_sumarios.sumencc=NULL: ".$db->Affected_Rows()."<br>";
	if($db->Affected_Rows()==0){echo "ERROR, ERROR al poner cam_sumarios.sumencc = NULL"; return 0; }
	
	//BORRAR DE LA TABLA cc_fallos todos los fallos subidos desde la base cam_fallos.
	$sql = "DELETE FROM cc_fallos WHERE cc_fallos.circunscripcion LIKE '1' ";	
	$sql.= "AND cc_fallos.expediente IN (";
	$sql.= "SELECT cam_fallos.numero FROM cam_fallos WHERE cam_fallos.tribunal LIKE '".$tri."') ";
	//$sql.= "AND cam_fallos.id_fallo LIKE '157') "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	echo "<br>FALLOS Eliminados de cc_fallos: ".$db->Affected_Rows()."<br>";	
	if($db->Affected_Rows()==0){echo "ERROR, ERROR al borrar de la tabla cam_fallos"; return 0; }	
	
	//PONER en cam_fallos.falloenncc = "NULL"
	$sql = "UPDATE cam_fallos SET cam_fallos.falloencc = NULL ";
	$sql.= "WHERE cam_fallos.tribunal LIKE '".$tri."' ";
	//$sql.= "AND cam_fallos.id_fallo LIKE '157' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	echo "<br>cam_fallos.falloencc=NULL: ".$db->Affected_Rows()."<br>";	
	if($db->Affected_Rows()==0){echo "ERROR, ERROR al poner cam_fallos.falloencc = NULL"; return 0; }	
	else{return 1; }
}

function subirdesdecero($db){
	$t=0;
	$sql = "SELECT cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
	$sql.= "cam_fallos.caratula, cam_fallos.juez, cam_fallos.www, cam_fallos.ubicacion, ";
	$sql.= "cam_fallos.alta, cam_fallos.ip ";
	$sql.= "FROM cam_fallos, cam_sumarios ";
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "AND cam_sumarios.sumario NOT LIKE '' ";
	$sql.= "AND cam_fallos.tribunal NOT LIKE '1CM1' ";
	$sql.= "GROUP BY cam_fallos.id_fallo "; //echo $sql; exit;	
	
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	echo '<br>FALLOS Encontrados en cam_fallos: '.$can.'<hr>'; //exit;
	if($can>0){
		$t = todo($db,$can,$res); 
		echo "<br>Sumarios dados de alta en cc_sumarios: ".$t."<br>"; 
	}else{echo "<br>ERROR no encontró ningún fallo ???? <br>"; }
}


function todo($db,$can,$res){
	if($can>0){
		$msg = ""; $auxf=0; $P=""; $relacionados=""; $procesa=""; $cantsumarios=0; $errores=""; $auxf=0;
		$auxf2=0;
		while(!$res->EOF){
			$id_fallo = $res->fields['id_fallo']; //echo $id_fallo; exit;	
			$f = altaencc_f($db,$res); //echo '<hr><hr>cc_fallos.fallo ='.$f.'<br>'; //exit;
			if($f!=0){
				$auxf = modiCam_f($db,$id_fallo,$f); 
				if($auxf==0){$msg.= "<br>ERROR MODIFICACION campo cam_fallos con cc_fallos.fallo = ".$f; }
				else{
					$sql2 = "SELECT * FROM cam_sumarios WHERE cam_sumarios.id_fallo LIKE '".$id_fallo."' ";
					$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());
					$can2 = $res2->RecordCount();
					if($can2>0){
						$procesa = altaencc_s($db,$res2,$f);
						$P = explode("@@", $procesa);
						$cantsumarios = $P[0]; //echo "cantsumarios= ".$cantsumarios.'<br>';
						$relacionados = $P[1]; //echo "relacionados=" .$relacionados.'<br>';
						$errores = $P[2]; //echo "errores: ".$errores.'<br>';
						if($relacionados!=""){
							//modificar cc_fallos.relacionados
							$auxf2= modiCc_f($db,$f,$relacionados);
							if($auxf2==1){//echo "cc_fallos.relacionados modificado exitosamente<br>"; 
							}
							else{echo "cc_fallos.relacionados NO ACTUALIZADO<br>"; }
						}//$relacionados!=""
					}//($can2>0)
				}
			}else{
				$msg.= "<br>ERROR ALTA en cc_fallos de registro de cam_fallos con id_fallo=".$id_fallo;
			}//($f!=0)		
			$res->MoveNext();		
		}//while (!$res->EOF)		
	}
	return $cantsumarios;
}//function todo
		
function modiCc_f($db,$f,$r){
	$modifica=0;
	$que = "UPDATE cc_fallos SET relacionados = '$r' ";
	$que.= "WHERE fallo LIKE '".$f."' ";		
	$reg = $db->Execute($que) or die("Error in $que. " . $db->ErrorMsg()); 
	$modifica = $db->Affected_Rows();
	return $modifica;
}


function modiCam_f($db,$id_fallo,$f){
	$modifica=0;
	$que = "UPDATE cam_fallos SET falloencc = '$f' ";
	$que.= "WHERE id_fallo LIKE '".$id_fallo."' ";		
	$reg = $db->Execute($que) or die("Error in $que. " . $db->ErrorMsg()); 
	$modifica = $db->Affected_Rows();
	return $modifica;
	
}

function altaencc_f($db,$rec){	
	$fecha=""; $numero="";
	$caratula=""; $juez=""; $www=""; $ubicacion="";
	$alta=""; $ip=""; $tribunal=""; $instancia="";	
	$existe="";	
	//while(!$rec->EOF){	
		$fallo = "";
	//Buscar en cc_fallos el fallo que correspondería
		$q = "SELECT fallo FROM cc_fallos ";
		$q.= "WHERE id = (SELECT MAX(id) FROM cc_fallos)";		
		$r = $db->Execute($q) or die("Error in: $q. " . $db->ErrorMsg());
		$fallo = $r->fields['fallo'];	
		if($fallo>0){$fallo++; }
		else{return 0; }
	//LEER datos del Recordset
		$tribunal = $rec->fields['tribunal'];
		//transformar $tribunal para pasar a cc_fallos	
		switch($tribunal){
			case "1CC1": $instancia = "CC1"; break;
			case "1CC2": $instancia = "CC2"; break;
			case "1CC3": $instancia = "CC3"; break;
			case "1CC4": $instancia = "CC4"; break;
			case "1CC5": $instancia = "CC5"; break;
			case "1CM1": $instancia = "CF1"; break;		
		}
		$fecha = $rec->fields['fecha']; $fecha=date('Ymd', strtotime($fecha));
		$numero = $rec->fields['numero'];
		$caratula = $rec->fields['caratula'];
		$juez = $rec->fields['juez'];
		$www = $rec->fields['www'];
		if($www!=""){$existe="w"; }
		$ubicacion = $rec->fields['ubicacion'];
		$alta = $rec->fields['alta']; //$alta=date('Ymd', strtotime($alta));
		$ip = $rec->fields['ip'];
		
	//GRABAR en cc_fallos
		$que = "INSERT INTO cc_fallos(fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, ip, existefallo) ";
		$que.= "VALUES('$fallo', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$ip', '$existe')";			
		$reg = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());		
		$grabados = $db->Affected_Rows();
		
		//$rec->MoveNext();
	//}//while(!$rec->EOF)
	
	if($grabados==1){return $fallo; }
	else{return 0; }	
	
}

function altaencc_s($db,$rec,$fallo){
	$i=0; $s=""; $rela=""; $aux=""; $error="";
	while(!$rec->EOF){
		$id_sumario = $rec->fields['id_sumario'];
		$id_fallo = $rec->fields['id_fallo'];
		$materia = $rec->fields['materia'];
		$voces = $rec->fields['voces'];
		$sumario = $rec->fields['sumario'];
		$alta = $rec->fields['alta'];
		$ip = $rec->fields['ip'];
		$que = "INSERT INTO cc_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
		$que.= "VALUES ('$voces', '$materia', '$sumario', '$fallo', '$ip', '$alta', '1')";	//echo $que; exit;
		$reg = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());		
		if($db->Affected_Rows()==1){
			//CONSULTAR el cc_sumarios.sumario recién grabado
			$que2 = "SELECT sumario FROM cc_sumarios ";
			$que2.= "WHERE sumario = (SELECT MAX(sumario) FROM cc_sumarios)"; //echo $que2; exit;
			$reg2 = $db->Execute($que2) or die("Error in: $qu2. " . $db->ErrorMsg());
			$s = $reg2->fields['sumario'];	
			if($rela==""){$rela=$s; }
			else{$rela.="-".$s; }
			$i++;
			$aux = modiCam_s($db,$id_sumario,$s);
			if($aux==0){$error.= "ERROR al modificar cam_sumarios.sumencc= ".$s." con id_sumario= ".$id_sumario;}
		}
		
		$rec->MoveNext();
	}//while(!$rec->EOF)
	return $i."@@".$rela."@@".$error;
	
}

function modiCam_s($db,$id_sumario,$s){
	$q = "UPDATE cam_sumarios SET sumencc = '$s' ";
	$q.= "WHERE id_sumario LIKE '".$id_sumario."' ";
	$r = $db->Execute($q) or die("Error in: $. " . $db->ErrorMsg());
	return $db->Affected_Rows();
}


//borraCC($db);
/*function borraCC($db){
	$i=0;
	//BUSCA los fallos de cam_fallos que estén en cc_fallos
	$que = "SELECT cc_fallos.id FROM cc_fallos ";
	$que.= "WHERE cc_fallos.instancia LIKE 'CC1' ";
	$que.= "AND cc_fallos.expediente IN (SELECT cam_fallos.numero FROM cam_fallos WHERE cam_fallos.tribunal LIKE '1CC1')";
	$reg = $db->Execute($que)or die("Error in: $que. " . $db->ErrorMsg());		
//	echo $reg->RecordCount(); 
	if($reg->RecordCount()>0){
		while(!$reg->EOF){	
			$id = $reg->fields['id']; //echo $id.'<br>';
			//Borrar los fallos que contengan dicho $id en cc_fallos.id
			$que2 = "DELETE FROM cc_fallos WHERE cc_fallos.id LIKE '".$id."' "; //echo $que2; exit;
			$reg2 =  $db->Execute($que2) or die("Error in: $que2. " . $db->ErrorMsg());	
			$eli = $db->Affected_Rows();
			if($eli==1){$i++; }
			$reg->MoveNext();
		}//while(!$reg->EOF)
	}
	echo "<hr>".$i." fallos eliminados de tabla: cc_fallos. <hr>";	
}

*/
/*
	$que = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, existefallo, ip) ";
			$sql3.= "VALUES('$fallo', '$fecha2', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$existe', '$ip')";	
			$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
			$afe3 = $db->Affected_Rows();
cc_fallos.id,
cc_fallos.fallo,
cc_fallos.relacionados,
cc_fallos.fecha,
cc_fallos.expediente,
cc_fallos.actor,
cc_fallos.demandado,
cc_fallos.objeto,
cc_fallos.magistrados,
cc_fallos.disidentes,
cc_fallos.instancia,
cc_fallos.circunscripcion,
cc_fallos.tipo,
cc_fallos.libro,
cc_fallos.fojas,
cc_fallos.ubicacion,
cc_fallos.alta,
cc_fallos.f_completo,
cc_fallos.web,
cc_fallos.escaneado,
cc_fallos.ip,
cc_fallos.existefallo
FROM
cc_fallos

}

/*echo "<br>Fallos Procesados: ".$can;
echo "<br>Fallos Insertados en cc_fallos: ".$ccfallosInsert;
echo "<br>Sumarios Insertados en cc_sumarios: ".$ccsumInsert;
echo "<br>Fallos Actualizados en cam_fallos: ".$camfallosUpdate;
echo "<br>Sumarios Actualizados en cam_sumarios: ".$camsumUpdate;
//echo $cc."<br>Modificados: ".$m; exit;
*/
?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

