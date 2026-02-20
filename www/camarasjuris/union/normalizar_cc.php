<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>


<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>NORMALIZAR</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<p>Normalizar tablas de jurisprudencia</p>


<?PHP

normalizar_cc($db);

function normalizar_cc($db){
	$sql = "SELECT cc_fallos.id, cc_fallos.fallo FROM cc_fallos ";
	//$sql.= "WHERE cc_fallos.id > 0 AND cc_fallos.id < 100 ";
	$sql.= "ORDER BY cc_fallos.id ";
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  echo "".$sql."<br>Registros: ".$can."<br>"; //exit;
	//$no = array('\'','\"');
	//$si = array('','');
	$m=0; $af=0;
	$n=0; $nog="";
	if($can>0){
		while(!$res->EOF){
			$id = $res->fields['id'];
			$fallo = $res->fields['fallo']; $fallo = intval($fallo);
			/*
			$relacionados = $res->fields['relacionados']; 
			$fecha = $res->fields['fecha']; 
			$expediente = $res->fields['expediente']; 
			$actor = $res->fields['actor']; $actor = str_replace($no,$si,$actor);
			$demandado = $res->fields['demandado']; $demandado = str_replace($no,$si,$demandado);
			$objeto = $res->fields['objeto']; $objeto = str_replace($no,$si,$objeto);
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
			$existefallo = $res->fields['existefallo']; 
			*/
			$sq = "UPDATE ccf SET ccf.fallo = '$fallo' ";
			$sq.= "WHERE ccf.id LIKE '".$id."' ";		 
			//echo "<br>".$sq."<br>"; exit;
			$re = $db->Execute($sq) or die("Error in: $sq " . $db->ErrorMsg());		
			$af = $db->Affected_Rows();
			if($af==1){$m++; }
			else{
				$nog.= "<br>id: ".$id." - fallo: ".$fallo; $n++;
			}
				
			//echo $fallo."<br>";
			
			$res->MoveNext();				
		}//while(!$res->EOF)
	}//($can>0)
	return "Actualizados: ".$m."<br>Sin actualizar: ".$n."<hr>Listado.<br>".$nog;
}

//echo '<input value="Iniciar" type="button" onClick="'.inicio($db).'">';
?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>