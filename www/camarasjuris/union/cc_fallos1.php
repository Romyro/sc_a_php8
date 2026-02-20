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
<title>UNI&Oacute;N</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<?php
$ftotal=0; $stotal=0;
$sql = "SELECT * FROM cc_fallos WHERE circunscripcion LIKE '1' ";
$sql.= "AND instancia LIKE 'CC%' ";
$sql.= "ORDER BY fecha ";
$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); 
if($can>0){
	while(!$res->EOF){
		$id = $res->fields['id'];
		$fallo = $res->fields['fallo'];
		$relacionados = $res->fields['relacionados'];
		$fecha = $res->fields['fecha'];
		$expediente = $res->fields['expediente'];
		$actor = $res->fields['actor'];
		$demandado = $res->fields['demandado'];
		$objeto = $res->fields['objeto'];
		$magistrados = $res->fields['magistrados'];
		$disidentes = $res->fields['disidentes'];
		$instancia = $res->fields['instancia'];
		$circunscripcion = $res->fields['circunscripcion'];
		$tipo = $res->fields['tipo'];
		$libro = $res->fields['libro'];
		$fojas = $res->fields['fojas'];
		$ubicacion = $res->fields['ubicacion'];
		$alta = $res->fields['alta'];
		$f_completo = $res->fields['f_completo'];
		$web = $res->fields['web'];
		$escaneado = $res->fields['escaneado'];
		$ip = $res->fields['ip'];
		$existefallo = $res->fields['ip'];
		
		$sql2 = "SELECT * FROM cc_sumarios WHERE cc_sumarios.fallo LIKE '".$fallo."' ";
		$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); 
		if($can2>0){
			$ftotal++;
			$que = "INSERT INTO cc_f (fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, web, alta, ip, existefallo) ";
			//ani$que.= "VALUES('$falloj2', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '$circunscripcion', '$ubicacion', '$www', '$alta', '$ip', '$ef')";	
			//$req = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
			//$afe = $db->Affected_Rows();		
			
			
			
			
			
			
			while(!$res2->EOF){
				$stotal++;
				$sumario = $res2->fields['sumario'];
				$materia = $res2->fields['materia'];
				$ip = $res2->fields['ip'];
				$altas = $res2->fields['alta'];
				$origen =  $res2->fields['origen'];
				
				
				
				$res2->MoveNext();					
			}//(!$res2->EOF)
		}
		
	
		$res->MoveNext();									
	}//(!$res->EOF)
}//($can>0)





echo "Fallos: ".$can;
echo "<br>Fallos con sumarios: ".$ftotal;
echo "<br>Sumarios con fallo: ".$stotal;
exit;
?>
<?php

/*
echo '<br>Sumarios Encontrados: '.$can.'<hr>';
$cc=0; $m=0;
if($can>0){	
	while(!$res->EOF){
		$id_fallo = $res->fields['id_fallo'];
		$fecha = $res->fields['fecha'];	$fecha2=date('Ymd', strtotime($fecha));
		$numero = $res->fields['numero'];	
		$caratula = $res->fields['caratula'];	
		$juez = $res->fields['juez'];	
		$www = $res->fields['www'];	
		if($www!=""){$existe="w"; }else{$existe=""; }		
		$ubicacion = $res->fields['ubicacion'];		
		$alta = $res->fields['alta'];		
		$ip = $res->fields['ip'];	
		
		$sql2 = "SELECT fallo FROM cc_fallos WHERE fecha = '".$fecha2."' ";
		$sql2.= "AND expediente LIKE '".$numero."' ";
		$sql2.= "AND ip LIKE '".$ip."' ";
		$res2 = $db->Execute($sql2) or die("Error in $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); 
		if($can2==1){$cc++; 
			$fallo = $res2->fields['fallo'];	
			$sql3 = "UPDATE cam_fallos SET falloencc = '$fallo' ";
			$sql3.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			//$res3 = $db->Execute($sql3) or die("Error in $sql3. " . $db->ErrorMsg());
			//$afe = $db->Affected_Rows(); 
			//if($afe==1){$m++; }
		}//($can2==1)
		
		
		
		$res->MoveNext();
	}//while(!$res->EOF)
}//($can>0)
echo $cc."<br>Modificados: ".$m; exit;
?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

