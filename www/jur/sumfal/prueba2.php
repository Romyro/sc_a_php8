<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../adodb/adodb.inc.php');
include('../../Connections/bibli.php');
include('funciones/prueba.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");


$fallo = 10000000590;

$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, 
				f.magistrados, f.instancia, f.circunscripcion, 
				f.sala, f.competencia, 
				f.tipo, f.libro, f.fojas, f.f_completo, f.web 
				FROM sc_fallos AS f 
				WHERE f.fallo LIKE '".$fallo."' ";	

$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 		
			
if ( $can > 0 ){ 		
		//return array($pagTitulo,$celular,$actor,$tri,ucwords(mb_strtolower($magistrados)),$idem_sucesores,$elTexto,$iFrame);
		list($pag_titulo,$caratula,$trib,$juez,$fec,$causa,$ubica,$idem_sucede,$enlace,$texto_fallo,$es_iframe) = registros($db,$res,$can,"verF"); 
		
		if ( trim($idem_sucede) != '' ) { $can_filas_laCausa++; }
		
}		

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Captura de Contenedor a PDF</title>
    
</head>
<body>

    <h1>Captura del Contenedor del iframe y generación de PDF</h1>
    <!--<div><span>pag_titulo </span> <?php echo $pag_titulo; ?></div>-->
	<?php echo $es_iframe; ?>
</body>
</html>
