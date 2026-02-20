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
<title>SUBIR3</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<p>Subir todos los registros de cam_fallos, cam_sumario a c_fallos, c_sumarios sabiendo que en c_fallos y en c_sumarios NO ESTAN LOS REGISTRO, o sea desde cero.</p>

<?PHP
//subirF($db);
function subirF($db){//SUBIR cam_fallos a c_fallos	
	$alta_cc_f=0;
	$modifica_cam_f=0;
	$msg="";
	//MODIFICAR cam_fallos.falloencc 
	$sql = "UPDATE cam_fallos SET cam_fallos.falloencc = 'NULL' ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());	
	$sql = "SELECT * FROM cam_fallos ";
	$sql.= "WHERE cam_fallos.id_fallo >=0 ";
	//$sql.= "AND cam_fallos.id_fallo < 800 ";
	$sql.= "ORDER BY cam_fallos.id_fallo ";	
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	$msg.= "<br>".$sql."<hr>";
	$msg.= "Registros encontrados: ".$can."<hr>";
	if($can>0){		
		while(!$res->EOF){
		//* LEER Datos de res
			$id_fallo = $res->fields['id_fallo'];	
			$tribunal = "";
			$tribunal = $res->fields['tribunal'];		
			$fecha = "";
			$fecha = $res->fields['fecha'];		
			$numero = "";
			$numero = $res->fields['numero'];		
			$caratula = "";
			$caratula = $res->fields['caratula'];		
			$juez = "";
			$juez = $res->fields['juez'];		
			$www = "";
			$www = $res->fields['www'];		
			$ubicacion = "";
			$ubicacion = $res->fields['ubicacion'];		
			$alta = "";
			$alta = $res->fields['alta'];		
			$ip = "";
			$ip = $res->fields['ip'];	
		//Fin LEER
		//*	ADAPTAR datos para subir a c_fallos			
			switch($tribunal){//Transformar $tribunal para pasar a c_fallos	
				case "1CC1": $instancia = "CC1"; $circunscripcion = 1; break;
				case "1CC2": $instancia = "CC2"; $circunscripcion = 1; break;
				case "1CC3": $instancia = "CC3"; $circunscripcion = 1; break;
				case "1CC4": $instancia = "CC4"; $circunscripcion = 1; break;
				case "1CC5": $instancia = "CC5"; $circunscripcion = 1; break;
				case "1CF1": $instancia = "CF1"; $circunscripcion = 1; break;		
				case "2CC1": $instancia = "CC1"; $circunscripcion = 2; break;
				case "2CC2": $instancia = "CC2"; $circunscripcion = 2; break;
			}
			if($www!=""){$existe="w"; }
		//Fin ADAPTAR
		//* BUSCAR c_fallos.fallo MÁXIMO
			$q = "SELECT fallo FROM c_fallos ";
			$q.= "WHERE id = (SELECT MAX(id) FROM c_fallos)";		 //echo $q; exit;
			$r = $db->Execute($q) or die("Error in: $q. " . $db->ErrorMsg());
			$fallo = $r->fields['fallo'];	$fallo =  intval($fallo);
			$fallo++;
		//Fin BUSCAR
		//* ALTA en c_fallos
			$q1 = "INSERT INTO c_fallos(fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, ip, existefallo) ";
			$q1.= "VALUES('$fallo', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$ip', '$existe')";	//echo "<br>".$q1."<br>"; 
			$r1 = $db->Execute($q1) or die("Error in: $q1 " . $db->ErrorMsg());		
			$m1 = $db->Affected_Rows();
			if($m1==1){
				$alta_cc_f++; 
				//* MODIFICAR cam_fallos.falloencc
				$q2 = "UPDATE cam_fallos SET cam_fallos.falloencc = '".$fallo."' ";
				$q2.= "WHERE cam_fallos.id_fallo LIKE '".$id_fallo."' ";
				$r2 = $db->Execute($q2) or die("Error in: $q2 " . $db->ErrorMsg());		
				$m2 = $db->Affected_Rows();
				if($m2==1){
					$modifica_cam_f++;
				}else{
					$msg.= "<br>Altas: ".$alta_cc_f."<br>ERROR al modificar cam_fallos.falloencc<br><br>".$q2."<br>";
					echo $msg;
					exit; 
				}//($m2==1)
				// Fin Modificar cam_fallos.falloencc
				
			}else{//($m1==1)
				$msg.= "<br>Altas: ".$alta_cc_f."<br>ERROR al insertar en c_fallos.<br><br>".$q1."<br>";
				echo $msg;
				exit; 
			}//($m1==1)
		//Fin ALTA en c_fallos
			
			$res->MoveNext();
		}//(!$res->EOF)			
	}//($can>0)	
	$msg.= "<br>Altas en cc_fallos: ".$alta_cc_f;
	$msg.= "<br>Modificaciones en cam_fallos.falloencc: ".$modifica_cam_f;
	echo $msg;	
}
//************************************************************************************

//subirS($db);

function subirS($db){
	$msg="";	
	$falloencc_a=0; // numero anterior de fallo para controlar sumarios relacionados a cada fallo
	$relacionados=""; 
	$c_sum_alt = 0;
	$c_fal_mod = 0;
	$cam_sum_mod = 0;
	/*
	//* MODIFICAR cam_sumarios.sumarioencc = Null
	$sql = "UPDATE cam_sumarios SET cam_sumarios.sumencc = NULL ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());	
	$afe = $db->Affected_Rows();
	if($afe<1){
		$msg.= "<br>ERROR al inicializar valores de cam_sumarios.sumencc = 'NULL'";
		$msg.= "<br>".$sql."<br>";
		//echo $msg; exit;
	}else{$msg.= "<br>EXITO al inicializar valores de cam_sumarios.sumencc = 'NULL'<hr>"; }	
	//* Fin Modificar cam_sumarios.sumarioencc = Null	
	exit;
	*/
	//* CONSULTAR cam_fallos.falloencc y cam_sumarios.* 
	$sql = "SELECT cam_fallos.falloencc, cam_sumarios.* ";
	$sql.= "FROM cam_fallos, cam_sumarios ";
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "AND cam_sumarios.id_fallo IN ";
	$sql.= "( ";
	$sql.= "SELECT cam_fallos.id_fallo ";
	$sql.= "FROM cam_fallos ";
	$sql.= "WHERE cam_fallos.id_fallo >= 0 ";
	//$sql.= "AND cam_fallos.id_fallo < 200 ";
	$sql.= "ORDER BY cam_fallos.id_fallo ";
	$sql.= ") ";
	$sql.= "ORDER BY cam_sumarios.id_fallo ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	$msg.= "<br>".$sql."<hr>";
	$msg.= "Registros encontrados: ".$can."<hr>"; echo $msg; //exit;
	//* Fin consultar cam_fallos.falloencc y cam_sumarios.* 
	
	if($can>0){		
		while(!$res->EOF){
		//* LEER Datos de res = cam_fallos.falloencc y cam_sumarios.*
			$falloencc = "";
			$falloencc = $res->fields['falloencc'];	//echo $falloencc; exit;
			if($falloencc_a==0){$falloencc_a=$falloencc; }
			$id_sumario = "";
			$id_sumario = $res->fields['id_sumario'];	
			$id_fallo = "";
			$id_fallo = $res->fields['id_fallo'];		
			$materia = "";
			$materia = $res->fields['materia'];
			$voces = "";
			$voces = $res->fields['voces'];		
			$sumario = "";
			$sumario = $res->fields['sumario'];	//texto del sumario
			$mantiene = "";
			$mantiene = $res->fields['mantiene'];		
			$modifica = "";
			$modifica = $res->fields['modifica'];					
			$alta = "";
			$alta = $res->fields['alta'];		
			$ip = "";
			$ip = $res->fields['ip'];	
			$origen = "";
			$origen = $res->fields['origen'];			
			
			echo "<br>id_fallo: ".$id_fallo." - id_sumario: ".$id_sumario."<br>"; //exit;
		//* Fin LEER Datos de res = cam_fallos.falloencc y cam_sumarios.*		
				
		//* CONSULTAR c_sumarios.sumario MAXIMO; antes de grabar
			$q = "SELECT sumario FROM c_sumarios "; 
			$q.= "WHERE sumario = (SELECT MAX(sumario) FROM c_sumarios)"; //echo $q; exit;
			$r = $db->Execute($q) or die("Error in: $q. " . $db->ErrorMsg());
			$nsum1 = "";
			$nsum1 = $r->fields['sumario'];
			echo "<br>".$q."<br>sumario anterior: ".$nsum1."<br>"; //exit;
		
			//* CONTROLAR c_sumarios.sumario MAXIMO
			if($nsum1=="" OR $nsum1==0){
				$msg.= "<br>ERROR al leer último c_sumarios.sumario antes de grabar uno nuevo<br>";
				$msg.= "nsum1 vació con con valor cero.<br>";
				$msg.= $q."<br>".$nsum1."<br>";
				echo $msg; exit;
			}//($nsum1=="" OR $nsum1==0)
		//* Fin CONSULTAR c_sumarios.sumario MAXIMO; antes de grabar			
			
		//* ALTA en c_sumarios
			$q = "INSERT INTO c_sumarios (materia, voces, texto, fallo, ip, alta, origen) ";
			$q.= "VALUES ('$materia', '$voces', '$sumario', '$falloencc', '$ip', '$alta', '1')";
			$r = $db->Execute($q) or die("Error in $q. " . $db->ErrorMsg());
			$a = 0; 
			$a = $db->Affected_Rows();
			echo $q."<br>"; //exit;
			if($a==1){
				$c_sum_alt++;
				//* CONSULTAR c_sumarios.sumario MAXIMO; recién grabado
				$q1 = "SELECT sumario FROM c_sumarios ";
				$q1.= "WHERE sumario = (SELECT MAX(sumario) FROM c_sumarios)"; //echo $q1."<br>"; exit;
				$r1 = $db->Execute($q1) or die("Error in: $q1. " . $db->ErrorMsg());
				$nsum2 = "";
				$nsum2 = $r1->fields['sumario']; //c_sumarios.sumario después de grabar
				echo "<br>Ultimo sum grabado: ".$nsum2."<br>"; 
				if($nsum1=="" OR $nsum2==""){
					$msg.= "<hr>ERROR DESCONOCIDO sumario NO GRABADO.<br>.Corresponde al fallo: "; 
					$msg.= $falloencc." de c_sumarios.<br>";
					$msg.= "Variables vacía: nsum1 o nsum2.<br> ";
					echo $msg; exit;
				}//($nsum1=="" OR $nsum2=="")
				if($nsum1==$nsum2){
					$msg.= "<hr>ERROR EL sumario no se grabó.<br>.Corresponde al fallo: "; 
					$msg.= $falloencc." de c_sumarios.<br>";
					$msg.= "ULTIMO sumario grabado : ".$nsum1."<br>";
					echo $msg; exit;
				}//($nsum1==$nsum2)				
				if($nsum2<$nsum1){
					$msg.= "<hr>ERROR GRAVE<br>";
					$msg.= "El nuevo sumario se habría grabado con un valor de sumario (clave) ";
					$msg.= "MENOR que el anterior<br>";
					$msg.= "Corresponde al fallo: ".$falloencc." de c_sumarios.<br>";
					$msg.= "c_sumarios.sumario anterior= ".$nsum1."<br>";
					$msg.= "c_sumarios.sumario último= ".$nsum2."<br>";
					echo $msg; exit;
				}//($nsum2<$nsum1)
								
				if($nsum2>$nsum1){//Grabación exitosa					
					//* ACTUALIZAR cam_sumarios.sumencc
					$q2 = "UPDATE cam_sumarios SET cam_sumarios.sumencc = '".$nsum2."' ";
					$q2.= "WHERE cam_sumarios.id_sumario LIKE '".$id_sumario."' ";
					$r2 = $db->Execute($q2) or die("Error in: $q2. " . $db->ErrorMsg());		
					$a2 = 0;
					$a2 = $db->Affected_Rows();
					echo "<br>".$q2;
					if($a2!=1){
						$msg.= "<hr>ERROR al Actualizar cam_sumarios.sumencc<br>";
						$msg.= "c_sumarios.sumario= ".$nsum2."<br>";
						echo $msg; exit;
					}else{$cam_sum_mod++; }					
					//* Fin actualizar cam_sumarios.sumencc
					
					//* RELACIONADOS
					/*
					echo "<br>falloencc_a (anterior): ".$falloencc_a." - falloencc: ".$falloencc."<br>" ;
					echo " - Relacionados: ".$relacionados;
					if($falloencc_a < $falloencc){
						$falloencc_a = $falloencc;
						$relacionados = "";
					}
					
					if($relacionados==""){$relacionados=$nsum2; }
					else{$relacionados.="-".$nsum2; } 
					echo "<br>Relacionados: ".$relacionados."<br>";
					$q2 = "UPDATE c_fallos SET c_fallos.relacionados = '".$relacionados."' ";
					$q2.= "WHERE c_fallos.fallo LIKE '".$falloencc."' ";							
					$r2 = $db->Execute($q2) or die("Error in: $q2. " . $db->ErrorMsg());
					echo "<br>".$q2."<br>";		
					$a2 = 0;
					$a2 = $db->Affected_Rows();
					if($a2!=1){
						$msg.= "<hr>ERROR al Actualizar c_fallos.relacionados.<br>";
						$msg.= "c_fallos.fallo = ".$falloencc."<br>";
						$msg.= "c_fallos.relacionados = ".$relacionados."<br>";
						echo $msg; exit;
					}													
					//* Fin Relacionados				
					*/
				}//($nsum2>$nsum1)												
				// Fin controlar relacionados				
				
			}else{//($a==1)
				$msg.= "<hr>ERROR al dar de alta nuevo sumario en cc_sumarios<br>";
				$msg.= $q."<br>";
				echo $msg; exit;
			}//($a==1)
		// Fin Alta en c_sumarios
			echo "<hr><hr>";
			$res->MoveNext();
		}//(!$res->EOF)			
	}//($can>0)	
	
	//$msg.= "<br>Altas en cc_fallos: ".$alta_cc_f;
	//$msg.= "<br>Modificaciones en cam_fallos.falloencc: ".$modifica_cam_f;
	$msg.= "<br>Altas en c_sumarios: ".$c_sum_alt;	
	$msg.= "<br>Modificaciones en c_fallos.relacionados: ".$c_fal_mod;
	$msg.= "<br>Modificaciones en cam_sumarios.sumencc: ".$cam_sum_mod;
	
}


?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

