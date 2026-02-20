<?php
error_reporting(E_ALL);
include('../../../Connections/bibli.php');
include("../../../adodb/adodb.inc.php"); 
include_once('adodb-listar.inc.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
}// exit;
?>
<?php

if($funcion=="rechazarFS"){
	$borrado=0; $sql=""; $can=0;
	$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
	$sql.= "AND cor_fallos.id LIKE '".$idF."' ";
	$sql.= "AND cor_sumarios.sumario LIKE '".$idS."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	if($can==1){
		$falloensc = $res->fields['falloensc'];	
		$sumensc = $res->fields['sumensc']; //echo "sumensc: ".$sumensc; exit;
		$estado = $res->fields['estado'];
		if($estado=="S"){// sumario subido a sc_sumarios entonces hay que borrarlo
			$borrado = borrarS($db,$falloensc,$sumensc); //borrar de sc_fallos y de sc_sumarios
			desRelaciona($db,$falloensc,$sumensc);	
			actualCorS($db,$idS,"N");
		}else{actualCorS($db,$idS,"N"); }		
	} // ($can==1)
	
}



if($funcion=="subirFS"){	
	$can = 0; $sql=""; $f=""; $s=""; $estadoF = 0; $estadoS = 0; 
	$actualizaCorF=0; $actualizaCorS=0;
		
	//Vemos si está en cor_rechazos
	$sq = "SELECT * FROM cor_rechazos ";
	$sq.= "WHERE id_fallo = '$idF' ";
	$sq.= "AND id_sumario = '$idS' ";
	$rs = $db->Execute($sq) or die("Error in : $sq. " . $db->ErrorMsg());	
	$ca = $rs->RecordCount(); //echo $can; exit;	
	if($ca>0){//Si está lo borro
		$qu = "DELETE FROM cor_rechazos WHERE id_fallo = ".$idF." ";		
		$qu.= "AND id_sumario = ".$idS." "; //echo $qu; exit;
		$result = $db->Execute($qu) or die("ERROR en: $qu." . $db->ErrorMsg());
		$afecta = $db->Affected_Rows(); // echo $afecta;
		//return $afecta;
	}
	
	$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
	$sql.= "AND cor_fallos.id LIKE '".$idF."' ";
	$sql.= "AND cor_sumarios.sumario LIKE '".$idS."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	if($can==1){
		$falloensc = $res->fields['falloensc'];	//echo "falloensc: ".$falloensc."<br>";
		$fecha = $res->fields['fecha'];	$fecha = date('Ymd', strtotime($fecha));
		$expediente = $res->fields['expediente'];
		$actor = $res->fields['actor'];
		$magistrados = $res->fields['magistrados'];
		$sala = $res->fields['sala'];
		$tipo = $res->fields['tipo'];
		$libro = $res->fields['libro'];
		$fojas = $res->fields['fojas'];
		$f_completo = $res->fields['f_completo'];			
		$existefallo = $res->fields['existefallo'];
		if($f_completo!=""){$existefallo="w"; }
		$materia = $res->fields['materia'];
		$voces = $res->fields['voces'];
		$texto = $res->fields['texto'];
		$sumensc = $res->fields['sumensc']; //echo "sumensc: ".$sumensc; exit;
		
		
		//FALLO INEXISTENTE EN sc_fallos
		if($falloensc==""){
			$estadoF=grabarF($db,$fecha,$expediente,$actor,$magistrados,$sala,$tipo,$libro,$fojas,$f_completo,$existefallo);				//echo "estadoF: ".$estadoF; //exit;		
			if($estadoF>0){//ACTUALIZAR TABLA cor_fallos
				$actualizaCorF = actualCorF($db,$idF,$estadoF);								
				if($actualizaCorF>0){//SUMARIO INEXISTENTE EN sc_sumarios 					
					$estadoS=grabarS($db,$estadoF,$materia,$voces,$texto);					
					if($estadoS>0){
						$actualizaCorS = actualCorS($db,$idS,$estadoS); 
						esRelacionado($db,$estadoF,$estadoS);
					}
				} // ($actualizaCor>0)
			} //($estadoF>0)
		} // ($falloensc=="")
		
		
		//FALLO EXISTENTE en sc_fallos
		if($falloensc!=""){//Modificar sc_fallos;
			$estadoF=modificarF($db,$falloensc,$fecha,$expediente,$actor,$magistrados,$sala,$tipo,$libro,$fojas,$f_completo,$existefallo);	//echo $estadoF; exit;
			//if($estadoF>0){//si es igual no modifica queda en cero
			//echo "sumensc: ".$sumensc ;
				if($sumensc>0){//SUMARIO EXISTENTE en sc_sumarios
					$estadoS = modificarS($db,$sumensc,$materia,$voces,$texto,$falloensc);
				}else{// SUMARIO NO EXISTE EN sc_sumarios
					//echo "entro"; 
					$estadoS =  grabarS($db,$falloensc,$materia,$voces,$texto); 
					$actualizaCorS = actualCorS($db,$idS,$estadoS); //echo $estadoS; //exit;
					esRelacionado($db,$falloensc,$estadoS); 
				}			
			//} // ($estadoF>0)			
		} // ($falloensc!="")			
	} // ($can==1)
	
	echo utf8_encode($estadoF)."@@".utf8_encode($estadoS)."@@".utf8_encode($actualizaCorF)."@@".utf8_encode($actualizaCorS);
	$res->Close();

}


function grabarF($db,$fecha,$expediente,$actor,$magistrados,$sala,$tipo,$libro,$fojas,$web,$existefallo){
	$fa=0; $afecta=0;
	$alta = date('YmdHis'); //echo $alta; exit;
	include_once('ip.php');
	$ip = getRealIpAddr();
	//buscar fallo con id_fallo maximo
	$qu= "SELECT fallo FROM sc_fallos ";
	$qu.= "WHERE id = (SELECT MAX(id) FROM sc_fallos)"; //echo "qu: ".$qu;
	$rs = $db->Execute($qu) or die("Error en: $qu. " . $db->ErrorMsg());
	$fa = $rs->fields['fallo']; //echo "fa: ".$fa;
	if($fa>0){
		$fa++;
		$qu = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, web, existefallo, alta, ip, permiso) ";
		$qu.= "VALUES('$fa', '$fecha', '$expediente', '$actor', '$magistrados', 'SC', '$sala', '1', '$tipo', '$libro', '$fojas', '$web', '$existefallo', '$alta', '$ip','$sala')"; //echo "qu: ".$qu; exit;
		$rs= $db->Execute($qu) or die("ERROR en: $qu." . $db->ErrorMsg());
		$afecta = $db->Affected_Rows();			
		if($afecta==1){return $fa; }		
	}
	return $fa; 		
}


function modificarF($db,$falloensc,$fecha,$expediente,$actor,$magistrados,$sala,$tipo,$libro,$fojas,$f_completo,$existefallo){
	$afecta = 0;
	$alta = date('YmdHis');
	include_once('ip.php');
	$ip = getRealIpAddr();
	$qu = "UPDATE sc_fallos SET fecha='$fecha', expediente='$expediente', actor='$actor', ";
	$qu.= "magistrados='$magistrados', sala='$sala', tipo='$tipo', libro='$libro', fojas='$fojas', ";
	$qu.= "web='$f_completo', alta='$alta', ip = '$ip' "; 
	$qu.= "WHERE fallo = '$falloensc'"; //echo $qu."<br>"; exit;
	$rs = $db->Execute($qu) or die("Error in: $qu. " . $db->ErrorMsg());		
	$afecta = $db->Affected_Rows();	
	return $afecta;
}

function grabarS($db,&$falloensc,$materia,$voces,$texto){
	$afecta=0; $su=0;
	$alta = date('YmdHis');
	include_once('ip.php');
	$ip = getRealIpAddr();
	$qu = "INSERT INTO sc_sumarios(materia,voces,texto,fallo,ip,alta,origen) ";
	$qu.= "VALUES('$materia','$voces','$texto','$falloensc','$ip','$alta','1')"; //echo $qu;
	$rs= $db->Execute($qu) or die("ERROR en: $qu." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows();			
	if($afecta==1){
		//buscar sumario con id_sumario maximo
		$qu= "SELECT sumario FROM sc_sumarios ";
		$qu.= "WHERE sumario = (SELECT MAX(sumario) FROM sc_sumarios)";
		$rs = $db->Execute($qu) or die("Error en: $qu. " . $db->ErrorMsg());
		$su = $rs->fields['sumario'];
	}	
	return $su;	
}

function modificarS($db,$sumensc,$materia,$voces,$texto,&$falloensc){
	$afecta=0; $su=0;
	$alta = date('YmdHis');
	include_once('ip.php');
	$ip = getRealIpAddr();
	$qu = "UPDATE sc_sumarios SET materia='$materia', voces='$voces', texto='$texto', ";
	$qu.= "ip='$ip', alta='$alta' ";
	$qu.= "WHERE sumario = '$sumensc' ";
	$qu.= "AND fallo = '$falloensc' ";
	$rs = $db->Execute($qu) or die("Error en: $qu. " . $db->ErrorMsg());
	$afecta = $db->Affected_Rows();	// 
	return $afecta;
}

function borrarS($db,&$falloensc,&$sumensc){
	$afecta = 0;
	$qu = "DELETE FROM sc_sumarios WHERE sumario = ".$sumensc." ";
	$qu.= "AND fallo = ".$falloensc." "; //echo $qu; exit;
	$result = $db->Execute($qu) or die("ERROR en: $qu." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows(); echo $afecta;
	return $afecta;
}

//desRelaciona($db);

function desRelaciona($db,&$falloensc,&$sumensc){
//function desRelaciona($db){
	$ca=0; $r=""; $r2=""; //$afecta=0;
	$guiones="";
	$qu = "SELECT relacionados FROM sc_fallos WHERE fallo LIKE '".$falloensc."' "; //echo "<BR>qu: ".$qu;
	
	$rs = $db->Execute($qu) or die("Error in: $qu. " . $db->ErrorMsg());		
	$ca = $rs->RecordCount();
	if($ca==1){
		$r = $rs->fields['relacionados'];
		if($r!=""){
		 	$guiones = substr_count($r,'-'); //echo $guiones; exit;
			
			if($guiones==0){$qu = "UPDATE sc_fallos SET relacionados = '' "; }
			if($guiones>0){
				$R = explode("-",$r);
				$long = count($R);
				$Neo = array();
				for($i=0;$i<$long;$i++){
					$e = $R[$i];
					if($e!=$sumensc){$Neo[] = $e; }
				} //  for
				$r2 = implode("-", $Neo);
				$qu = "UPDATE sc_fallos SET relacionados = '$r2' ";
			}
			$qu.= "WHERE fallo LIKE '".$falloensc."' "; 
			
			echo "sumensc: ".$sumensc. " relacionados: ".$r." neorelac: ".$r2." sql: ".$qu;
			
			$rse = $db->Execute($qu) or die("Error in: $qu. " . $db->ErrorMsg());	
		}// ($r!="")		
	} // ($ca==1)	
	echo "guiones: ".$guiones." sumensc: ".$sumensc. " relacionados: ".$r." neorelac: ".$r2." sql: ".$qu;
}

function esRelacionado($db,&$estadoF,&$estadoS){
	//echo " entro2 - estadoS:".$estadoS; 
	//echo " estadoF: ".$estadoF;
	$ca=0; $r="";
	$qu = "SELECT relacionados FROM sc_fallos WHERE fallo LIKE '".$estadoF."' "; //echo "<BR>qu: ".$qu;
	$rs = $db->Execute($qu) or die("Error in: $qu. " . $db->ErrorMsg());		
	$ca = $rs->RecordCount();
	if($ca>0){
		$r = $rs->fields['relacionados'];
		if($r==""){$r=$estadoS; }
		else{$r.="-".$estadoS; }
		$qu = "UPDATE sc_fallos SET relacionados = '$r' ";
		$qu.= "WHERE fallo LIKE '".$estadoF."' ";
		$rs = $db->Execute($qu) or die("Error in: $qu. " . $db->ErrorMsg());		
	}
	//return $qu;
}

function actualCorF($db,$idF,$estadoF){
	$afecta = 0;
	$qu = "UPDATE cor_fallos SET falloensc = '$estadoF' "; 
	$qu.= "WHERE id = '$idF'"; //echo $qu."<br>"; exit;
	$rs = $db->Execute($qu) or die("Error in: $qu. " . $db->ErrorMsg());		
	$afecta = $db->Affected_Rows();	// 
	return $afecta;
}

function actualCorS($db,$idS,$estadoS){
	$afecta = 0;
	if($estadoS=="N"){
		$qu = "UPDATE cor_sumarios SET sumensc = '', estado='N' "; 
	}else{
		$qu = "UPDATE cor_sumarios SET sumensc = '$estadoS', estado='S' "; 
	}
	$qu.= "WHERE sumario = '$idS'"; //echo $qu."<br>"; exit;
	$rs = $db->Execute($qu) or die("Error in: $qu. " . $db->ErrorMsg());		
	$afecta = $db->Affected_Rows();	// 
	if($afecta==1){
	
	}
	
	return $afecta;
}		

?>