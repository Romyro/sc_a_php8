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
<?PHP
$sql =  "SELECT * FROM cam_sumarios ORDER BY id_sumario ";
$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); 
echo '<br>Sumarios Encontrados: '.$can.'<hr>';
$cc=0;
if($can>0){
	while(!$res->EOF){
		$id_sumario = $res->fields['id_sumario'];	//echo $id_sumario."<br>";					
		$materia = $res->fields['materia'];	
		$voces = $res->fields['voces'];	
		$sumario = $res->fields['sumario'];	
		$alta = $res->fields['alta'];	
		$ip = $res->fields['ip'];
		$id_fallo = $res->fields['id_fallo'];
		$sql2 = "SELECT * FROM cc_sumarios WHERE materia LIKE '".$materia."' ";
		$sql2.= "AND voces LIKE '".$voces."' ";
		$sql2.= "AND texto LIKE '".$sumario."' ";
		$sql2.= "AND alta LIKE '".$alta."' ";
		$sql2.= "AND ip LIKE '".$ip."' ";
		$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); 
		if($can2>0){$cc++;
			$sumario =  $res2->fields['sumario'];	//echo $sumario."<br>"; exit;
			$sql3 = "UPDATE cam_sumarios SET sumencc = '$sumario' ";
			$sql3.= "WHERE id_sumario = '$id_sumario'";	
			$sql3.= "AND id_fallo = '$id_fallo' ";			//echo $sql3; exit;
			//$res3 = $db->Execute($sql3) or die("Error in: $sql2. " . $db->ErrorMsg());
		}

					
		$res->MoveNext();
	}//while
}//($can>0)

echo $cc;

exit;
?>
<?php

?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

