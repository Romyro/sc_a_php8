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
$f = ""; $s="";
$sql =  "SELECT * FROM cc_fallos, cc_sumarios WHERE cc_fallos.fallo = cc_sumarios.fallo ";
$sql.= "AND cc_fallos.instancia = 'CC5' AND cc_fallos.ip IS NOT NULL";
$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); 
echo '<br>Fallos Encontrados: '.$can.'<hr>';
?>
<?php
$a=0;
if($can>0){	
	while(!$res->EOF){
		$fallo = $res->fields['fallo'];	
		$query = "DELETE FROM cc_sumarios WHERE fallo = ".$fallo." "; //echo $query; exit;
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afecta = $db->Affected_Rows(); //(filas afectadas) 	
		if($afecta>0){$a=$a+$afecta; }
		
		
		//$tribunal = $res->fields['tribunal']; 
			//transformar $tribunal para pasar a cc_fallos	
			/*switch($tribunal){
				case "1CC1": $instancia = "CC1"; break;
				case "1CC2": $instancia = "CC2"; break;
				case "1CC3": $instancia = "CC3"; break;
				case "1CC4": $instancia = "CC4"; break;
				case "1CC5": $instancia = "CC5"; break;
				case "1CM1": $instancia = "CM1"; break;		
			}
		*/
		$fecha = $res->fields['fecha'];	$fecha2=date('d/m/Y', strtotime($fecha));
		$f.= '<hr><br>Fecha: '.$fecha2;
		$numero = $res->fields['expediente'];	
		$caratula = $res->fields['actor'];	
		$f.= '<br>Expte.: '.$numero.' - '.$caratula;
		$juez = $res->fields['magistrados'];	
		$f.= '<br>Juez: '.$juez.'<br><br>';
		//Buscar sumarios
				
		$res->MoveNext();
		
	}//while	
	
}//($can>0)
echo $f;
echo '<br>Sumarios Eliminados: '.$a;

?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

