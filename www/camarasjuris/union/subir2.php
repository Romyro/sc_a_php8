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
<title>SUBIR2</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<p>Subir todos los registros de cam_fallos, cam_sumario a c_fallos, c_sumarios sabiendo que en c_fallos y en c_sumarios NO ESTAN LOS REGISTRO, o sea desde cero.</p>

<?PHP
//desdeCam_f($db);
//desdeCam_s($db);
//inicio($db);

function inicio($db){
	$li = 0; $tri=""; $j=0;
	$Tri = array("1CC1","1CC2","1CC3","1CC4","1CC5","1CM1");
	//$Tri = array("1CC1");
	$C = count($Tri); //echo $C; exit;
	for($i=0;$i<$C;$i++){
	 	$tri = $Tri[$i];
		echo "<br>TRIBUNAL: ".$tri."<br>"; //exit;
		$li = limpiar($db,$tri); //echo $li; exit;
		$j = $j + $li;		
	}	 
	echo $j; 
	if($j==$C){}
}

/*
//Reparar datos según Tribunal
/*$li = 0;
$tri = "1CC4";
echo "<br>TRIBUNAL: ".$tri."<br>";
$li = limpiar($db,$tri); //echo $li; exit;
//$li=1;
if($li==1){subirdesdecero($db,$tri); }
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

	//BORRAR DE LA TABLA c_sumarios todos los sumarios subidos desde la bases cam_fallos y cam_sumarios
	$sql = "DELETE FROM c_sumarios WHERE c_sumarios.fallo IN(";
	$sql.= "SELECT c_fallos.fallo FROM c_fallos ";
	$sql.= "WHERE c_fallos.instancia LIKE '".$inst."' ";
	$sql.= "AND c_fallos.circunscripcion LIKE '1' ";
	$sql.= "AND c_fallos.expediente IN (SELECT cam_fallos.numero FROM cam_fallos ";
	$sql.= "WHERE cam_fallos.tribunal LIKE '".$tri."')) "; 
	//$sql.= "AND cam_fallos.numero LIKE '34189'";
	//echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	echo "<br>Sumarios Eliminados de c_sumarios: ".$db->Affected_Rows()."<br>";
	if($db->Affected_Rows()==0){
		echo "ERROR, ERROR al borrar de la tabla c_sumarios.<br>"; 
		//return 0; 
	}	
	
	//PONER en cam_sumarios.sumencc = "NULL"
	$sql = "UPDATE cam_sumarios SET cam_sumarios.sumencc = NULL ";
	$sql.= "WHERE cam_sumarios.id_fallo IN(";
	$sql.= "SELECT id_fallo FROM cam_fallos WHERE cam_fallos.tribunal LIKE '".$tri."') ";
	//$sql.= "AND cam_fallos.id_fallo LIKE '157') "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	echo "<br>cam_sumarios.sumencc=NULL: ".$db->Affected_Rows()."<br>";
	if($db->Affected_Rows()==0){echo "ERROR, ERROR al poner cam_sumarios.sumencc = NULL"; 
		//return 0; 
	}
	
	//BORRAR DE LA TABLA c_fallos todos los fallos subidos desde la base cam_fallos.
	$sql = "DELETE FROM c_fallos WHERE c_fallos.circunscripcion LIKE '1' ";	
	$sql.= "AND c_fallos.expediente IN (";
	$sql.= "SELECT cam_fallos.numero FROM cam_fallos WHERE cam_fallos.tribunal LIKE '".$tri."') ";
	//$sql.= "AND cam_fallos.id_fallo LIKE '157') "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	echo "<br>FALLOS Eliminados de c_fallos: ".$db->Affected_Rows()."<br>";	
	if($db->Affected_Rows()==0){echo "ERROR, ERROR al borrar de la tabla cam_fallos"; //return 0; 
	}	
	
	//PONER en cam_fallos.falloenncc = "NULL"
	$sql = "UPDATE cam_fallos SET cam_fallos.falloencc = NULL ";
	$sql.= "WHERE cam_fallos.tribunal LIKE '".$tri."' ";
	//$sql.= "AND cam_fallos.id_fallo LIKE '157' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	echo "<br>cam_fallos.falloencc=NULL: ".$db->Affected_Rows()."<br>";	
	if($db->Affected_Rows()==0){echo "ERROR, ERROR al poner cam_fallos.falloencc = NULL"; //return 0; 
	}	
	else{return 1; }
}

function desdeCam_f($db){
	$t = 0; 
	$sql = "SELECT cam_fallos.* FROM cam_fallos, cam_sumarios ";
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "AND cam_sumarios.sumario NOT  LIKE '' ";
	$sql.= "GROUP BY cam_fallos.id_fallo "; //echo $sql;
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	echo '<br>FALLOS Encontrados en cam_fallos: '.$can.'<hr>';  //exit;
	if($can>0){
		$t = procesarF($db,$can,$res); 
		echo $t;		
	}else{echo "<br>ERROR no encontró ningún fallo ???? del tribunal: ".$tri."<br>"; }	
}

//**************************************************

function desdeCam_s($db){
	$t= ""; 
	$sql = "SELECT cam_fallos.id_fallo, cam_fallos.falloencc FROM cam_fallos ";
	$sql.= "WHERE cam_fallos.falloencc > 0 ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	echo '<br>FALLOS Encontrados en cam_fallos: '.$can.'<hr>';  //exit;
	if($can>0){
		$t = procesarS($db,$can,$res); 
		echo $t;		
	}else{echo "<br>ERROR"; }	
}

//**************************************************

function procesarS($db,$cant,$rec){
	$msg=""; $no=0; $si=0; $no2=0; $si2=0;
	while(!$rec->EOF){
		$id_fallo = $rec->fields['id_fallo'];	
		$falloencc = $rec->fields['falloencc'];	
		
		//LEER SUMARIOS CON cam_sumarios.id_fallo = id_fallo
		$q = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
		$r = $db->Execute($q) or die("Error in query: $q. " . $db->ErrorMsg());
		$c = $r->RecordCount();  //echo $c; //exit;

		if($c>0){
			while(!$r->EOF){
				$id_sumario = $r->fields['id_sumario'];						 
				$materia = $r->fields['materia'];	
				$voces = $r->fields['voces'];	 
				$sumario = $r->fields['sumario'];	
				$alta = $r->fields['alta'];	
				$ip = $r->fields['ip'];	 
				//GRABAR SUMARIO EN c_sumarios
				$q2 = "INSERT INTO c_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
				$q2.= "VALUES ('$voces', '$materia', '$sumario', '$falloencc', '$ip', '$alta', '1')";
				//echo $q2."<br>".$id_sumario."<br>"; exit;
				$r2 = $db->Execute($q2) or die("Error in $q2. " . $db->ErrorMsg()); 
				$m2 = $db->Affected_Rows();
				if($m2==0){
					$msg.= "<br>Sin Grabar: Sumario en cam_sumarios: ".$id_sumario." ";
					$msg.= "del cam_fallos.id_fallo: ".$id_fal."<hr>";
					$no++;					
				}else{//($m2==0)					
					//CONSULTAR último c_sumarios.sumario 
					$si++;
					$q3 = "SELECT sumario FROM c_sumarios ";
					$q3.= "WHERE sumario = (SELECT MAX(sumario) FROM c_sumarios)";		 //echo $q; exit;
					$r3 = $db->Execute($q3) or die("Error in: $q3. " . $db->ErrorMsg());
					$numsum = $r3->fields['sumario'];	
					//$si++; 
					//**Fin
					if($numsum>0){
						//MODIFICAR cam_sumarios.sumencc
						$q3 = "UPDATE cam_sumarios SET sumencc = '$numsum' ";
						$q3.= "WHERE id_sumario LIKE '".$id_sumario."' ";		
						$r3 = $db->Execute($q3) or die("Error in $q2. " . $db->ErrorMsg()); 
						$m3 = $db->Affected_Rows();
						if($m3==1){$si2++; }
						else{
							$msg.= "<br>Sin Actualizar: sumencc en cam_sumarios: ".$id_sumario." ";
							$msg.= "Corresponde: ".$numsum."<br>";	
						}//($m3==1)
					}else{//($numsum>0)
						$msg.= "ERROR al leer numero de nuevo sumario  grabado en c_sumarios ";
						$msg.= "Corresponde a cam_sumarios.id_sumario = ".$id_sumario."<br>";
						$no2++;
					}//($numsum>0)
				}//($m2==0)
				$r->MoveNext();
			}//(!$r->EOF)		
		}//($c>0)	
		//Fin Leer Sumarios		
		$rec->MoveNext();				
	}//while(!$rec->EOF)
	$salida = "Sumarios Grabados en c_sumarios: ".$si."<br>";
	$salida.= "Sumarios Actualizados en cam_sumarios: ".$si2."<br>";
	$salida.= "ERRORES: <br>".$msg."<hr>";
	return $salida;	
}


function procesarF($db,$cant,$rec){
	$fallo=""; $F1=0; $F2=0; $msg="";
	while(!$rec->EOF){
		//CONSULTAR último c_fallos.fallo 
		$q = "SELECT fallo FROM c_fallos ";
		$q.= "WHERE id = (SELECT MAX(id) FROM c_fallos)";		 //echo $q; exit;
		$r = $db->Execute($q) or die("Error in: $q. " . $db->ErrorMsg());
		$fallo = $r->fields['fallo'];	 
		$fallo++;
		//echo $fallo; //exit;
		if($fallo<1){echo "Error en $fallo"; exit; }
		//Fin Consultar
	
		//LEER datos de $rec (datos de los fallos, no sumarios)
		$id_fallo = $rec->fields['id_fallo'];
		$tribunal = $rec->fields['tribunal'];		
		switch($tribunal){//transformar $tribunal para pasar a c_fallos	
			case "1CC1": $instancia = "CC1"; $circunscripcion = 1; break;
			case "1CC2": $instancia = "CC2"; $circunscripcion = 1; break;
			case "1CC3": $instancia = "CC3"; $circunscripcion = 1; break;
			case "1CC4": $instancia = "CC4"; $circunscripcion = 1; break;
			case "1CC5": $instancia = "CC5"; $circunscripcion = 1; break;
			case "1CM1": $instancia = "CF1"; $circunscripcion = 1; break;		
			case "2CC1": $instancia = "CC1"; $circunscripcion = 2; break;
			case "2CC2": $instancia = "CC2"; $circunscripcion = 2; break;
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
		//Fin Leer datos fallos
	
		//GRABAR en c_fallos
		$q1 = "INSERT INTO c_fallos(fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, ip, existefallo) ";
		$q1.= "VALUES('$fallo', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$ip', '$existe')";			 //echo "<br>".$q; exit;
		$r1 = $db->Execute($q1) or die("Error in: $q1 " . $db->ErrorMsg());		
		$m1 = $db->Affected_Rows();
		//Fin Grabar
	
		//MODIFICAR cam_fallos.falloencc si hubo grabación
		if($m1==0){
			$msg.="<br>No grabó en c_fallos el registro cam_fallos.id_fallo.<br>";
			$msg.= "Sql= ".$q1."<br>";
		}else{//($m1==0)
			$F1++;
			$q2 = "UPDATE cam_fallos SET falloencc = '$fallo' ";
			$q2.= "WHERE id_fallo LIKE '".$id_fallo."' ";		
			$r2 = $db->Execute($q2) or die("Error in $q2. " . $db->ErrorMsg()); 
			$m2 = $db->Affected_Rows();
			if($m2==0){
				$msg.="<br>No modificó en cam_fallos el campo cam_fallos.falloencc.<br>";
				$msg.= "Sql= ".$q2."<br>";
			}else{//($m2==0)				
				$F2++;		
			}//($m2==0)	
		}//($m1==0)
		//Fin Modificar cam_fallos
	
		$rec->MoveNext();		
	}//while(!$rec->EOF)
	return "Fallos Dados de Alta en f_fallos: ".$F1."<br>falloencc Actualizados: ".$F2;
}







/*
function procesar2($db,$can,$rec){
	$f=0; $grabados=0; $msg=""; 
	
	while(!$rec->EOF){
		$controlF=0;
		$fallo="";
	//CONSULTAR último c_fallos.fallo 
		$q = "SELECT fallo FROM c_fallos ";
		$q.= "WHERE id = (SELECT MAX(id) FROM c_fallos)";		
		$r = $db->Execute($q) or die("Error in: $q. " . $db->ErrorMsg());
		$fallo = $r->fields['fallo'];	
	//Fin Consultar
	//**************************************************************************
	
		if($fallo==0 OR $fallo==""){
			$msg.= "<hr>ERROR hay valor para c_fallos.fallo.<br>";
			$msg.= "sql: ".$q."<br>";
		}else
			$fallo++; 
			$controlF++;
		}
		
	//LEER datos de $rec
		$id_fallo = $rec->fields['id_fallo'];
		$tribunal = $rec->fields['tribunal'];
		//transformar $tribunal para pasar a c_fallos	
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
	//Fin Leer
	//**************************************************************************
	
	//GRABAR en c_fallos
		$q = "INSERT INTO c_fallos(fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, ip, existefallo) ";
		$q.= "VALUES('$fallo', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$ip', '$existe')";			
		$r = $db->Execute($q) or die("Error in: $q " . $db->ErrorMsg());		
		$m = $db->Affected_Rows();
	//Fin Grabar
	//**************************************************************************
	
	//MODIFICAR cam_fallos.falloencc si hubo grabación
		if($m==0){
			$msg.="<br>No grabó en c_fallos el registro cam_fallos.id_fallo.<br>";
			$msg.= "Sql= ".$q."<br>";
		}else{
			$q2 = "UPDATE cam_fallos SET falloencc = '$fallo' ";
			$q2.= "WHERE id_fallo LIKE '".$id_fallo."' ";		
			$r2 = $db->Execute($q2) or die("Error in $q2. " . $db->ErrorMsg()); 
			$m2 = $db->Affected_Rows();
			if($m2==0){
				$msg.="<br>No modificó en cam_fallos el campo cam_fallos.falloencc.<br>";
				$msg.= "Sql= ".$q2."<br>";
			}else{$controlF++; }		
		}
	//Fin Modificar cam_fallos
	//**************************************************************************
	
	//BUSCAR cam_sumarios.id_fallo = $id_fallo
		if($controlF==2){
			$rela="";
			$q = "SELECT * FROM cam_sumarios WHERE cam_sumarios.id_fallo LIKE '".$id_fallo."' ";
			$r = $db->Execute($q) or die("Error in $q. " . $db->ErrorMsg()); 
			$c = $r->RecordCount();			
			
			if($c>0){
				while(!$r->EOF){
				//LEER DATOS DEL SUMARIO
					$id_sumario = $reg->fields['id_sumario'];
					$materia = $rec->fields['materia'];
					$voces = $rec->fields['voces'];
					$sumario = $rec->fields['sumario'];
					$alta = $rec->fields['alta'];
					$ip = $rec->fields['ip'];
				//Fin Leer
			
				//GRABAR en c_sumarios
					$q2 = "INSERT INTO c_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
					$q2.= "VALUES ('$voces', '$materia', '$sumario', '$fallo', '$ip', '$alta', '1')";
					$r2 = $db->Execute($q2) or die("Error in $q2. " . $db->ErrorMsg()); 
					$m2 = $db->Affected_Rows();
					if($m2==1){
						//CONSULTA último sumario grabado
						$q3 = "SELECT sumario FROM c_sumarios ";
						$q3.= "WHERE sumario = (SELECT MAX(sumario) FROM c_sumarios)"; //echo $q3; exit;
						$r3 = $db->Execute($q3) or die("Error in: $q3. " . $db->ErrorMsg());
						$s = $r3->fields['sumario'];	
						if($rela==""){$rela=$s; }
						else{$rela.="-".$s; }
						
						
						
						
					}//($m2==1)
				//Fin Grabar
				
				//MODIFICAR cam_sumarios.sumencc
					if($m2>0){
					
						
					}//($m2>0)
								
			
				
					$r->MoveNext();
				}//while(!$r->EOF)
			}//($c>0)
			
		}//($controlF==2)
		
		
	
		if($fallo>0){
			$fallo++; 
			//LEER datos del Recordset $rec
			
		
		//GRABAR en c_fallos
			$que = "INSERT INTO c_fallos(fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, ip, existefallo) ";
			$que.= "VALUES('$fallo', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$ip', '$existe')";			
			$reg = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());		
			$grabados = $db->Affected_Rows();
			
		//MODIFICAR cam_fallos.falloencc
			if($grabados==1){
				$que = "UPDATE cam_fallos SET falloencc = '$fallo' ";
				$que.= "WHERE id_fallo LIKE '".$id_fallo."' ";		
				$reg = $db->Execute($que) or die("Error in $que. " . $db->ErrorMsg()); 
				$modifica = $db->Affected_Rows();
			}//($grabados==1)
			
		//BUSCAR en cam_sumarios los sumarios del fallo	
			if($modifica==1){
				$que = "SELECT * FROM cam_sumarios WHERE cam_sumarios.id_fallo LIKE '".$id_fallo."' ";
				$reg = $db->Execute($que) or die("Error in $que. " . $db->ErrorMsg()); 				
				if($reg->RecordCount()>0){
			//GRABAR en c_sumarios los sumarios encontrados en cam_sumarios
					while(!$reg->EOF){
						$id_sumario = $reg->fields['id_sumario'];
						$materia = $rec->fields['materia'];
						$voces = $rec->fields['voces'];
						$sumario = $rec->fields['sumario'];
						$alta = $rec->fields['alta'];
						$ip = $rec->fields['ip'];
						$que2 = "INSERT INTO c_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
						$que2.= "VALUES ('$voces', '$materia', '$sumario', '$fallo', '$ip', '$alta', '1')";
						$reg2 = $db->Execute($que2) or die("Error in $que2. " . $db->ErrorMsg()); 
								
						$reg->MoveNext();
					}//while(!$reg->EOF)
				}
			}//($modifica==1)
			
			
			
			
			
			
			
		}//($fallo>0)
		
		
		
		else{return 0; }
	
		$id_fallo = $rec->fields['id_fallo'];
		$f = altaencc_f($db,$res); 
	
		$rec->MoveNext();
	}//while(!$rec->EOF){
}

/*
function subirdesdecero($db,$tri){
	$t=0;
	$sql = "SELECT cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
	$sql.= "cam_fallos.caratula, cam_fallos.juez, cam_fallos.www, cam_fallos.ubicacion, ";
	$sql.= "cam_fallos.alta, cam_fallos.ip, cam_fallos.falloencc FROM cam_fallos ";
	$sql.= "WHERE cam_fallos.tribunal LIKE '".$tri."' ";
	//$sql.= "AND cam_fallos.numero LIKE '34189' ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	echo '<br>FALLOS Encontrados en cam_fallos: '.$can.'<hr>'; //exit;
	if($can>0){
		$t = todo($db,$can,$res,$tri); 
		echo "<br>Sumarios dados de alta en c_sumarios: ".$t."<br>"; 
	}else{echo "<br>ERROR no encontró ningún fallo ???? del tribunal: ".$tri."<br>"; }
}


function todo($db,$can,$res,$tri){
	if($can>0){
		$msg = ""; $auxf=0; $P=""; $relacionados=""; $procesa=""; $cantsumarios=0; $errores=""; $auxf=0;
		$auxf2=0;
		while(!$res->EOF){
			$id_fallo = $res->fields['id_fallo']; //echo $id_fallo; exit;	
			$f = altaencc_f($db,$res); //echo '<hr><hr>c_fallos.fallo ='.$f.'<br>'; //exit;
			if($f!=0){
				$auxf = modiCam_f($db,$id_fallo,$f); 
				if($auxf==0){$msg.= "<br>ERROR MODIFICACION campo cam_fallos con c_fallos.fallo = ".$f; }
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
							//modificar c_fallos.relacionados
							$auxf2= modiCc_f($db,$f,$relacionados);
							if($auxf2==1){//echo "c_fallos.relacionados modificado exitosamente<br>"; 
							}
							else{echo "c_fallos.relacionados NO ACTUALIZADO<br>"; }
						}//$relacionados!=""
					}//($can2>0)
				}
			}else{
				$msg.= "<br>ERROR ALTA en c_fallos de registro de cam_fallos con id_fallo=".$id_fallo;
			}//($f!=0)		
			$res->MoveNext();		
		}//while (!$res->EOF)		
	}
	return $cantsumarios;
}//function todo
		
function modiCc_f($db,$f,$r){
	$modifica=0;
	$que = "UPDATE c_fallos SET relacionados = '$r' ";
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
	//Buscar en c_fallos el fallo que correspondería
		$q = "SELECT fallo FROM c_fallos ";
		$q.= "WHERE id = (SELECT MAX(id) FROM c_fallos)";		
		$r = $db->Execute($q) or die("Error in: $q. " . $db->ErrorMsg());
		$fallo = $r->fields['fallo'];	
		if($fallo>0){$fallo++; }
		else{return 0; }
	//LEER datos del Recordset
		$tribunal = $rec->fields['tribunal'];
		//transformar $tribunal para pasar a c_fallos	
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
		
	//GRABAR en c_fallos
		$que = "INSERT INTO c_fallos(fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, ip, existefallo) ";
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
		$que = "INSERT INTO c_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
		$que.= "VALUES ('$voces', '$materia', '$sumario', '$fallo', '$ip', '$alta', '1')";	//echo $que; exit;
		$reg = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());		
		if($db->Affected_Rows()==1){
			//CONSULTAR el c_sumarios.sumario recién grabado
			$que2 = "SELECT sumario FROM c_sumarios ";
			$que2.= "WHERE sumario = (SELECT MAX(sumario) FROM c_sumarios)"; //echo $que2; exit;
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
	//BUSCA los fallos de cam_fallos que estén en c_fallos
	$que = "SELECT c_fallos.id FROM c_fallos ";
	$que.= "WHERE c_fallos.instancia LIKE 'CC1' ";
	$que.= "AND c_fallos.expediente IN (SELECT cam_fallos.numero FROM cam_fallos WHERE cam_fallos.tribunal LIKE '1CC1')";
	$reg = $db->Execute($que)or die("Error in: $que. " . $db->ErrorMsg());		
//	echo $reg->RecordCount(); 
	if($reg->RecordCount()>0){
		while(!$reg->EOF){	
			$id = $reg->fields['id']; //echo $id.'<br>';
			//Borrar los fallos que contengan dicho $id en c_fallos.id
			$que2 = "DELETE FROM c_fallos WHERE c_fallos.id LIKE '".$id."' "; //echo $que2; exit;
			$reg2 =  $db->Execute($que2) or die("Error in: $que2. " . $db->ErrorMsg());	
			$eli = $db->Affected_Rows();
			if($eli==1){$i++; }
			$reg->MoveNext();
		}//while(!$reg->EOF)
	}
	echo "<hr>".$i." fallos eliminados de tabla: c_fallos. <hr>";	
}

*/
/*
	$que = "INSERT INTO c_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, existefallo, ip) ";
			$sql3.= "VALUES('$fallo', '$fecha2', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$existe', '$ip')";	
			$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
			$afe3 = $db->Affected_Rows();
c_fallos.id,
c_fallos.fallo,
c_fallos.relacionados,
c_fallos.fecha,
c_fallos.expediente,
c_fallos.actor,
c_fallos.demandado,
c_fallos.objeto,
c_fallos.magistrados,
c_fallos.disidentes,
c_fallos.instancia,
c_fallos.circunscripcion,
c_fallos.tipo,
c_fallos.libro,
c_fallos.fojas,
c_fallos.ubicacion,
c_fallos.alta,
c_fallos.f_completo,
c_fallos.web,
c_fallos.escaneado,
c_fallos.ip,
c_fallos.existefallo
FROM
c_fallos

}

/*echo "<br>Fallos Procesados: ".$can;
echo "<br>Fallos Insertados en c_fallos: ".$ccfallosInsert;
echo "<br>Sumarios Insertados en c_sumarios: ".$ccsumInsert;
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

