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
	$cam_f = 0; $Nocam_f=0; $sql4=""; $cam_s = 0;
	$sql = "SELECT * FROM cc_fallos WHERE cc_fallos.ip NOT LIKE '' ";
	$sql.= "ORDER BY cc_fallos.expediente";
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;		
	if($can>0){
		while(!$res->EOF){
			$fallo = $res->fields['fallo'];
			$fecha = $res->fields['fecha'];	$fecha2=date('Ymd', strtotime($fecha));
			$expediente = $res->fields['expediente'];	
			$actor = $res->fields['actor'];	
			$magistrados = $res->fields['magistrados'];	
			$web = $res->fields['web'];
			$ubicacion = $res->fields['ubicacion'];		
			$alta = $res->fields['alta'];		
			$ip = $res->fields['ip'];	
			
			$sql2 = "SELECT * FROM cam_fallos WHERE fecha = '".$fecha2."' ";
			$sql2.= "AND numero LIKE '".$expediente."' ";
			$sql2.= "AND ip LIKE '".$ip."' ";			
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can; exit;	
			//$sql4.= "<hr>Expediente: ".$expediente."<br>";
			if($can2==1){$cam_f++; 
				$id_fallo = $res2->fields['id_fallo'];	
				$sql3 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
				$sql3.= "ORDER BY id_sumario ";					
				$res3 = $db->Execute($sql3) or die("Error in: $sql3. " . $db->ErrorMsg());
				$can3 = $res3->RecordCount(); //echo $can; exit;	
				if($can3>0){
					while(!$res3->EOF){	$cam_s++;					
						$id_sumario = $res3->fields['id_sumario'];	
						$voces = $res3->fields['voces'];
						$materia = $res3->fields['materia'];
						$sumario = $res3->fields['sumario'];	
						$mantiene = $res3->fields['mantiene'];	
						$modifica = $res3->fields['modifica'];	 
						$alta = $res3->fields['alta'];	
						$ip = $res3->fields['ip'];	
						$origen = $res3->fields['origen'];	
						
						//$sql4.= "<br>";
						$sql4 = "INSERT INTO cc_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
						$sql4.= "VALUES ('$voces', '$materia', '$sumario', '$fallo', '$ip', '$alta', '$origen')";	
						//$sql4.= "<br>";
						//$res4 = $db->Execute($sql4) or die("Error in: $sql4. " . $db->ErrorMsg());
												
						$res3->MoveNext();
					}//while(!$res3->EOF)
					
				}
				//$sql4.= "<hr>";
			
			}else{$Nocam_f++; }
			
			$res->MoveNext();
		}//while(!$res->EOF)
	}//($can>0)

echo 'Fallos: '.$cam_f.'<hr>';
echo 'Sumarios: '.$cam_s.'<hr>';
//echo $sql4;
?>

</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

