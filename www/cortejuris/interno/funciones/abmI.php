<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatosJ.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php

if($funcion=="alta"){
	$ip = getRealIpAddr();
	$alta = date('YmdHis');	
	if($ip==""){echo ""; exit; }		
	$esH = ""; $esR = "";
	//GRABAR, SI CORRESPONDEN, LOS HECHOS
	if(isset($hechos)){
		if($hechos!=""){
			$sql = "INSERT INTO corte_indemniza(id_fallo, tribunal, hechos, ip, alta) ";
			$sql.= "VALUES('$id_fallo', '$tribunal', '$hechos', '$ip', '$alta')";
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			//BUSCAR EL NUEVO HECHO GRABADO
			if($afe==1){
				$sql = "SELECT * FROM corte_indemniza WHERE id_fallo LIKE '".$id_fallo."' ";
				$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
				$can = $res->RecordCount(); //echo $can; exit;
				if($can > 0){$esH = armarH($db,$res,"ver"); } //formatosJ.php		
			}//($afe==1)
		}//($hechos!="")
	}//(isset($hechos))
	
	
	if(isset($reclamante)){
		//GRABAR DATOS DEL RECLAMANTE
		$sql = "INSERT INTO corte_reclamantes(id_fallo, reclamante, caracter, edad, sexo, capacitacion, ocupacion, e_civil, lesion, lugar, rubroL, observaciones, ip, alta) ";
		$sql.= "VALUES('$id_fallo', '$reclamante', '$caracter', '$edad', '$sexo', '$capacitacion', '$ocupacion', '$e_civil', '$lesion', '$lugar', '$rubroL', '$observaciones', '$ip', '$alta')";	//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			//buscar reclamantes
			$sql2 = "SELECT * FROM corte_reclamantes ";
			$sql2.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql2.= "ORDER BY alta DESC ";
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can; exit;
			if($can2>0){
				$esR = armaR($db,$res2,"ver"); //formatosJ.php
			}		
		}else{//($afe==1)
					//$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
					//$juez = ""; $ubicacion = ""; $www = ""; $alta = ""; 	$ip = ""; $fallo = "";			
					
		}//($afe==1)	
	}//($reclamante!="")
	echo utf8_encode($esH."@@".$esR);
}

if($funcion=="modifica"){	
	$esI="";
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');				
		$query = "UPDATE corte_indemniza SET tribunal = '$tribunal',
										hechos = '$hechos',
										edad = '$edad',
										sexo = '$sexo',
										capacitacion = '$capacitacion',
										ocupacion = '$ocupacion', 										
										e_civil = '$e_civil',
										hijos = '$hijos',
										monto = '$monto',
										porcentaje = '$porcentaje',
										lesion = '$lesion', 
										secuela = '$secuela', 
										lugar = '$lugar', 
										especifico = '$especifico', 
										observaciones = '$observaciones', 										
										alta = '$alta',
										ip = '$ip' ";
		$query.="WHERE id_indemniza = '$id_indemniza'";	//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
	}
	if($afectados == 1){	
		$que = "SELECT * FROM corte_indemniza ";
		$que.= "WHERE id_fallo = '".$id_fallo."' ";
		$que.= "ORDER BY alta DESC ";
		$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
		$esI = armarI($db,$res,"ver");		
	}//($afectados == 1)	
	echo utf8_encode($esI);	
}		

// ELIMINAR RECLAMANTE DE corte_reclamantes
if($funcion=="eliminaR"){
	$afectaR = 0; $encontrados=0; 
	$query = "DELETE FROM corte_reclamantes WHERE id_reclamante = ".$id_reclamante." "; //echo $query; exit;
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectaR = $db->Affected_Rows(); 
	if($afectaR==1){
		//BUSCAR SI HAY RECLAMANTES 
		if(isset($id_fallo)){		
			$sql = "SELECT * FROM corte_reclamantes ";
			$sql.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql.= "ORDER BY alta DESC ";
			$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
			$encontrados = $res->RecordCount(); //echo $encontrados; exit;
			if($encontrados>0){
				$reclamantes = armaR($db,$res,"ver");	
			}else{$reclamantes=""; }
		}
	}//($afectaI==1)
	echo utf8_encode($afectaR."@@".$reclamantes);	
}

// ELIMINAR HECHO DE corte_indemniza
if($funcion=="eliminaH"){
	$afectaI = 0; $encontrados=0; 
	$query = "DELETE FROM corte_indemniza WHERE id_indemniza = ".$id_indemniza." "; //echo $query; exit;
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectaI = $db->Affected_Rows(); 
	if($afectaI==1){
		//BUSCAR LOS RECLAMANTES QUE QUEDAN
		if(isset($id_fallo)){		
			$sql = "SELECT * FROM corte_reclamantes ";
			$sql.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql.= "ORDER BY alta DESC ";
			$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
			$encontrados = $res->RecordCount(); //echo $encontrados; exit;
			if($encontrados>0){
				$reclamantes = armaR($db,$res,"ver");	
			}else{$reclamantes=""; }
		}
	}//($afectaI==1)
	echo utf8_encode($afectaI."@@".$reclamantes);	
}

//Modificar Hechos
if($funcion=="modificaH"){
$ip = getRealIpAddr();
$reclamantes = "";
	if($ip!=""){
		$alta = date('YmdHis');	
		$query = "UPDATE corte_indemniza SET hechos = '$hechos',
										alta = '$alta',
										ip = '$ip' ";
		$query.="WHERE id_indemniza = '$id_indemniza'";	//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
	}
	if($afectados==1){
		//Buscar id_fallo	
		$sql = "SELECT id_fallo FROM corte_indemniza WHERE id_indemniza = '$id_indemniza'"; 
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());	
		$can= $res->RecordCount(); //echo $can; exit;
		if($can==1){
			$hechos = '<label>Hechos:</label><br>'.$hechos;
			$hechos.= '<div class="alineaD">';
			$hechos.= '<a onclick="editarHechos(\''.$id_indemniza.'\')" >Modificar Hechos</a>';
			$hechos.= '&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
			$hechos.= '<a onclick="eliminarHechos(\''.$id_indemniza.'\')" >Eliminar Hechos</a>';
			//$hechos.= '<span id="idH">'.$id_indemniza.'</span>';
			$hechos.= '</div>';
			$id_fallo =  $res->fields['id_fallo'];	
			//BUSCAR RECLAMANTES
			$sql2 = "SELECT * FROM corte_reclamantes WHERE id_fallo LIKE '".$id_fallo."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){$reclamantes = armaR($db,$res2,"ver"); } //formatosJ.php
		}
		
	}//($afectados == 1)	
	echo utf8_encode($hechos."@@".$reclamantes);
}
?>