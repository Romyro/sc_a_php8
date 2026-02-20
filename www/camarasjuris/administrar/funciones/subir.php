<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
include('subir.inc.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
}// exit;
?>
<?php
if($funcion=="subirFS"){
	/*$msgF=""; $igual=0; $alta_cc_f=0; $modifica_cam_f=0; 
	
	$m1=0; //alta del fallo en cc_fallos;
	$m2=0; //actualiza cam_fallos.falloencc;*/
	
	$canF=0; //cantidad de registros después de leer cam_fallos
	$can2=0; //el fallo existe en cc_fallos; valores: 0 / 1
	$m1=0; //alta del fallo en cc_fallos; valores: 0 / 1
	$m2=0; //actualiza cam_fallos.falloencc; valores: 0 / 1
	$fallo=0; //número de fallo en cc_fallos.fallo
	$canS=0; //cantidad de registros después de leer cam_sumarios
	$a=0; //alta en cc_sumarios; valores: 0 / 1
	$a2=0; //modifica cam_sumarios.sumencc valores: 0 / 1
	$a3=0; //actualiza cc_fallos.relacionados; valores: 0 / 1
	$nsum=0; //cc_sumarios.sumario recién dado de alta: número
	$relacionados="";
	
//FALLO
	//Consultar cam_fallos
	$sql = "SELECT * FROM cam_fallos WHERE cam_fallos.id_fallo LIKE '".$id_fallo."' ";
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$canF = $res->RecordCount(); //echo $canF; exit;	
	
	if($canF==1){				
		$id_fallo = $res->fields['id_fallo']; 
		$fecha = $res->fields['fecha']; //$fecha = date("d/m/Y",strtotime($fecha));
		$numero = $res->fields['numero']; 
		$caratula = $res->fields['caratula']; 
		$juez = $res->fields['juez']; 
		$tribunal = $res->fields['tribunal']; 
		$ubicacion = $res->fields['ubicacion']; 
		$www = $res->fields['www']; 
		$alta = $res->fields['alta']; 
		//$ip = $res->fields['ip']; 
		$falloencc = $res->fields['falloencc']; 
				
		//COMPROBAR SII en cc_fallos existencia anterior
		$sql2 = "SELECT * FROM cc_fallos "; 
		if($falloencc==0 OR $falloencc==""){
			$sql2.= "WHERE cc_fallos.fecha = '".date("Ymd",strtotime($fecha))."' ";
			$sql2.= "AND cc_fallos.expediente LIKE '".$numero."' ";			
			$sql2.= "AND cc_fallos.instancia LIKE '".substr($tribunal,1)."' ";			
			$sql2.= "AND cc_fallos.circunscripcion LIKE '".substr($tribunal,0,1)."' ";
		}
		if($falloencc>0){$sql2.= "WHERE cc_fallos.fallo LIKE '".$falloencc."' "; }
		//echo $sql; exit;
		$res2 = $db->Execute($sql2) or die("Error in sql2: $sql2. " . $db->ErrorMsg());	
		$can2 = $res2->RecordCount(); 
	
		if($can2==0){//NO EXISTE EL FALLO EN cc_fallos
		  	//ADAPTAR datos para subir a cc_fallos	
			$fecha = date("Ymd",strtotime($fecha));
			$instancia = substr($tribunal,1);
			$circunscripcion = substr($tribunal,0,1);			
			if($www!=""){$existe="w"; }
		  	//Fin ADAPTAR
		  	//BUSCAR c_fallos.fallo MÁXIMO
			$q = "SELECT fallo FROM cc_fallos ";
			$q.= "WHERE id = (SELECT MAX(id) FROM cc_fallos)";		 //echo $q; exit;
			$r = $db->Execute($q) or die("Error in: $q. " . $db->ErrorMsg());
			$fallo = $r->fields['fallo'];	$fallo =  intval($fallo);
			$fallo++;
		  	//Fin BUSCAR		  
		  	if($fallo>999){
		  		$ip = getRealIpAddr();
				$q1 = "INSERT INTO cc_fallos(fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, ip, existefallo) ";
				$q1.= "VALUES('$fallo', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$ip', '$existe')";	//echo "<br>".$q1."<br>"; exit;
				$r1 = $db->Execute($q1) or die("Error in: $q1 " . $db->ErrorMsg());		
				$m1 = $db->Affected_Rows();
				if($m1==1){
					//* MODIFICAR cam_fallos.falloencc
					$q2 = "UPDATE cam_fallos SET cam_fallos.falloencc = '".$fallo."' ";
					$q2.= "WHERE cam_fallos.id_fallo LIKE '".$id_fallo."' ";
					$r2 = $db->Execute($q2) or die("Error in: $q2 " . $db->ErrorMsg());		
					$m2 = $db->Affected_Rows();
					// Fin Modificar cam_fallos.falloencc				
				}//Fin ALTA en cc_fallos			
			}//($fallo>999)
		}//($can2==0)
	  	//Fin NO EXISTE EL FALLO EN cc_fallos
  	  
	  	if($can2==1){//SI EXISTE EN cc_fallos
			$fallo = $res2->fields['fallo']; 
			$relacionados = $res2->fields['relacionados'];
		}//($can2==1)
	}//($canF==1)
//Fin FALLO

//SUMARIO
	//Consultar cam_sumarios
	$sql = "SELECT * FROM cam_sumarios WHERE cam_sumarios.id_sumario LIKE '".$id_sumario."' ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$canS = $res->RecordCount(); //echo $canS; exit;	
	$ip = getRealIpAddr();
	if($canS==1){
		//$id_sumario = $res->fields['id_sumario'];	
		//$id_fallo = $res->fields['id_fallo'];		
		$materia = $res->fields['materia'];
		$voces = $res->fields['voces'];
		$sumario = $res->fields['sumario'];	//texto del sumario
		$mantiene = $res->fields['mantiene'];		
		$modifica = $res->fields['modifica'];	
		$alta = $res->fields['alta'];		
		//$ip = $res->fields['ip'];	
		$origen = $res->fields['origen'];	
		$sumencc = $res->fields['sumencc'];	
		$estado = $res->fields['estado'];	
	}//($canS==1)
	
	if($sumencc==0 OR $sumencc==""){// ALTA en cc_sumarios
		$q = "INSERT INTO cc_sumarios (materia, voces, texto, fallo, ip, alta, origen) ";
		$q.= "VALUES ('$materia', '$voces', '$sumario', '$fallo', '$ip', '$alta', '1')";
		$r = $db->Execute($q) or die("Error in $q. " . $db->ErrorMsg());
		$a = $db->Affected_Rows();
		if($a==1){// CONSULTAR cc_sumarios.sumario MAXIMO; recién grabado		  
			$q1 = "SELECT sumario FROM cc_sumarios ";
			$q1.= "WHERE sumario = (SELECT MAX(sumario) FROM cc_sumarios)"; //echo $q1."<br>"; exit;
			$r1 = $db->Execute($q1) or die("Error in: $q1. " . $db->ErrorMsg());
			$nsum = $r1->fields['sumario']; //cc_sumarios.sumario después de grabar
		    // ACTUALIZAR cam_sumarios.sumencc y cam_sumarios.estado
			$q2 = "UPDATE cam_sumarios SET cam_sumarios.sumencc = '".$nsum."', ";
			$q2.= "cam_sumarios.estado = 'S' ";
			$q2.= "WHERE cam_sumarios.id_sumario LIKE '".$id_sumario."' ";
			$r2 = $db->Execute($q2) or die("Error in: $q2. " . $db->ErrorMsg());		
			$a2 = $db->Affected_Rows();
		    // ACTUALIZAR cc_fallos.relacionados
		  	if($relacionados==""){$relacionados = $nsum; }
		    else{$relacionados.= "-".$nsum; }
			$q3 = "UPDATE cc_fallos SET cc_fallos.relacionados = '".$relacionados."' ";
			$q3.= "WHERE cc_fallos.fallo LIKE '".$fallo."' ";
		 	$r3 = $db->Execute($q3) or die("Error in: $q3. " . $db->ErrorMsg());		
			$a3 = $db->Affected_Rows();
		}//($a==1)		
	}//($sumencc==0 OR $sumencc=="")
//Fin SUMARIO	
	echo $canF."@@".$can2."@@".$m1."@@".$m2."@@".$fallo."@@".$canS."@@".$a."@@".$a2."@@".$a3."@@".$nsum;
}
?>