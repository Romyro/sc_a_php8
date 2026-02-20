<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//include("formato.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
//$fecha = $_GET[fecha]; //echo "fecha: ".$fecha."<br>";
//$funcion = $_GET[funcion];
//$fecha = "20111115";
//$fecha = "20130726"; //echo $fecha; exit;
$funcion = "vaMail";

if($funcion=="vaMail"){
	if(!isset($accion)){$accion=""; }
	$filasD = ""; $cantD=0; $fa=="";
	
//CONSULTAR DOCTRINA
	$sql = "SELECT id_doctrina, titulo, autor, editorial, enlace ";
	$sql.= "FROM bol_doctrina WHERE fecha = '".$fecha."' ";		 //echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantD = $result->RecordCount();	//echo $cantD; exit;
	if($cantD > 0){
		while (!$result->EOF){
			$fila = '<ul>';
			$id = $result->fields['id_doctrina']; //settype($id, "integer");						
			$titulo = $result->fields['titulo']; 
			$fila.= '<li style="list-style-type:none; margin-left:0px; "><b>'.$titulo.'</b></li>';
			$autor = $result->fields['autor']; 
			$fila.= '<li><label>Por: </label>'.$autor.'</li>';
			$editorial = $result->fields['editorial']; //echo "editorial: ".$editorial;		
			$fila.= '<li><label>Fuente: </label>'.$editorial.'</li>';
			$enlace = $result->fields['enlace']; $enlace = trim($enlace);
			if($enlace!=""){
				$fila.= '<li><a style="color:#0000FF; font-size:12px; font-weight:bold; " href="'.$enlace.'" target="_blank">Texto Completo</a></li>'; }
			else{
				$fila.= '<li><a style="color:#0000FF; font-size:12px; font-weight:bold;" target="_blank" ';
				$fila.= 'href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/';
				$fila.= 'doctrina.php?id='.$id.'">Texto Completo</a></li>';				
			}
			$fila.= '</ul>';
			$filasD.= $fila;			
			$result->MoveNext();
		}//end while (!$result->EOF)
		$filasD = '<h4>DOCTRINA</h4>'.$filasD;			
	}else{$filasD = "";	}//($cantD > 0)
	//*** FIN CONSULTAR DOCTRINA
	
	//************************************************************************
	//*** CONSULTAR JURISPRUDENCIA
	
	$sql = "SELECT * FROM bol_fallo WHERE fecha = '".$fecha."' ";		
	
	//*** Buscar fallos con campo editorial = "M"
	$sqlM = $sql."AND editorial LIKE 'M' "; //echo $sqlM; exit;
	$result = $db->Execute($sqlM) or die("ERROR en: $sqlM." . $db->ErrorMsg());	
	$cantM = $result->RecordCount();	//echo $cantM; exit;
	if($cantM>0){$fa.= armarF($db,$result,$accion); }//función en esta pág. más abajo
	
	//*** Buscar fallos con campo editorial = "M0": fichadas en el Tribunal de Origen
	$sqlMO = $sql."AND editorial LIKE 'MO' "; //echo $sqlMO; exit;
	$result = $db->Execute($sqlMO) or die("ERROR en: $sqlMO." . $db->ErrorMsg());	
	$cantMO = $result->RecordCount(); //echo $cantMO; exit;
	if($cantMO>0){$fa.= armarF($db,$result,$accion); }//función en esta pág. más abajo	
	
	//*** Buscar fallos con campo editorial = "MJ": fichadas por Jurisprudencia
	$sqlMJ = $sql."AND editorial LIKE 'MJ' "; //echo $sqlMJ; exit;
	$result = $db->Execute($sqlMJ) or die("ERROR en: $sqlMJ." . $db->ErrorMsg());	
	$cantMJ = $result->RecordCount(); //echo $cantMJ; exit;
	if($cantMJ>0){$fa.= armarF($db,$result,$accion); }//función en esta pág. más abajo						
	
	//*** Buscar fallos con campo editorial = "ME": fichadas por Editoriales
	$sqlME = $sql."AND editorial LIKE 'ME' "; //echo $sqlMJ; exit;
	$result = $db->Execute($sqlME) or die("ERROR en: $sqlME." . $db->ErrorMsg());	
	$cantME = $result->RecordCount(); //echo $cantME; exit;
	if($cantME>0){$fa.= armarF($db,$result,$accion); }//función en esta pág. más abajo				
	
	if($cantM>0 OR $cantMO>0 OR $cantMJ>0 OR $cantME>0){
		$fa = '<h6>FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA</h6>'.$fa;		
	}
		
//* FALLOS DE LA NACION	
	//*** Buscar fallos con campo editorial = "N": originarios de la Nación
	$sqlN = $sql."AND editorial LIKE 'N' "; //echo $sqlM; exit;
	$result = $db->Execute($sqlN) or die("ERROR en: $sqlN." . $db->ErrorMsg());	
	$cantN = $result->RecordCount();	//echo $cantM; exit;
	if($cantN>0){
		$fa.= '<h6>FALLOS DESTACADOS DE LA NACI&Oacute;N</h6>';
		$fa.= armarF($db,$result,$accion); //función en esta pág. más abajo
	}//($cantM>0)
//* FALLOS DE EDITORIALES
	$sqlE = $sql."AND editorial NOT LIKE 'M' "; 
	$sqlE.= "AND editorial NOT LIKE 'MO' "; 
	$sqlE.= "AND editorial NOT LIKE 'MJ' "; 
	$sqlE.= "AND editorial NOT LIKE 'ME' "; 
	$sqlE.= "AND editorial NOT LIKE 'N' "; 	
	
	$result = $db->Execute($sqlE) or die("ERROR en: $sqlE." . $db->ErrorMsg());	
	$cantE = $result->RecordCount();	//echo $cantM; exit;
	if($cantE>0){
		$fa.= '<h6>FALLOS PUBLICADOS POR EDITORIALES</h6>';
		$fa.= armarF($db,$result,$accion); //función en esta pág. más abajo
	}//($cantM>0)
	
	$query = "SELECT * FROM bol_fallo WHERE fecha = '".$fecha."' ";
	$res = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());	
	if($res->RecordCount()>0){$fa = '<h4>JURISPRUDENCIA</h4>'.$fa;	}	
	$filasF = $fa;
	//echo $fa; exit;	
}//FIN funcion=="vaMail"


?>
<?php
function armarF($db,$re,$accion){
//echo "accion=".$accion; exit;
	$fa = "";
	while(!$re->EOF){
		$id = $re->fields['id_fallo'];  settype($id, "integer");	
		$voces = $re->fields['voces']; //return $voces;
		$numero = $re->fields['numero'];  		
		$caratula = $re->fields['caratula']; 
		$origen = $re->fields['origen'];		
		$editorial = $re->fields['editorial']; 		
		$enlace = $re->fields['enlace']; //return $enlace;
				
		$eaux=""; //echo $editorial; exit;
		$longE = strlen($editorial); //return $longE; 
		if($longE==2){
			$editorial = strtoupper($editorial);
			switch($editorial){ 
				case "MO": $eaux=' - <span style="color:#7E7220; font-size:11px; font-weight: bold; ">Fallo Proporcionado por el Tribunal de Origen.</span>'; break;
				case "MJ": $eaux=' - <span style="color:#7E7220; font-size:11px; font-weight: bold; ">Sumarizado por la Oficina de Jurisprudencia.</span>'; break;			
				case "ME": $eaux=' - <span style="color:#7E7220; font-size:11px; font-weight: bold; ">Publicado por la Editorial Citada.</span>'; break;
			}//switch
		}//($longE==2)
		$fa.= '<ul><li style="list-style-type:none; margin-left:0px; "><b>'.bien($voces).'</b></li>';
		$expte = "";
		if($numero!=""){$expte = $numero." "; }			
		if($caratula!=""){$expte.= $caratula; }
		if($expte!=""){$fa.= '<li><label>Expte.: </label>'.bien($expte).'</li>'; } 
		if($origen!=""){$fa.= '<li><label>Origen: </label>'.bien($origen).' '.$eaux.'</li>'; }	
		if($editorial!="" AND $editorial!="M" AND $editorial!="N" AND $editorial!="MO" AND $editorial!="MJ" AND $editorial!="ME"){$fa.= '<li><label>Editorial: </label>'.bien($editorial).'</li>'; }
		if($enlace!=""){
			$rest = substr($enlace, 0, 50); 
			$fa.= '<li><label>Enlace: </label><a href="'.$enlace.'" target="_blank" ';
			$fa.= 'style="font-size:12px; font-weight:bold; color:#0000FF;" >';
			$fa.= $rest.'...</a></li>'; 	
		}else{
			if($accion!="tc"){//$fa.='<li class="link01"><a target="_blank" href="fallo.php?id='.$id.'">Texto Completo</a></li>'; 
				$fa.= "<li class='link01'>"; 
				$fa.= "<a target='_blank' "; 
				$fa.= 'style="font-size:12px; font-weight:bold; color:#0000FF;" ';
				$fa.= "href='http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/";
				$fa.= "fallo.php?id=$id'>"; 	
				$fa.= "Texto Completo</a></li>";				
			}
		}		
		$fa.= "</ul>";		
		$re->MoveNext();
	}//while(!$re->EOF)
	return $fa;	//exit;	
}
function bien($cadena){
/*
$que = array( 'Ã¡','Ã©','Ã­','Ã³','Ãº','Ã¡','Ã','Ã‰','Ã','Ã“','Ãš' );
$por = array( 'á','é','í','ó','ú','Á','É','Í','Ó','Ú' );

$cadena =  str_replace( $que,$por,$cadena );
*/

$que = array('ñ','Ñ','á','é','í','ó','ú','Á','É','Í','Ó','Ú','â','Â','ä','Ä','ê','Ê','ë','Ë','î','Î','ï','Ï','ô','Ô','ö','Ö','û','Û','ü','Ü','"','¿','¡','º','°','ª');
$por = array('&ntilde;','&Ntilde;','&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&acirc;','&Acirc;','&auml;','&Auml;','&ecirc;','&Ecirc;','&euml;','&Euml;','&icirc;','&Icirc;','&iuml;','&Iuml;','&ocirc;','&Ocirc;','&ouml;','&Ouml;','&ucirc;','&Ucirc;','&uuml;','&Uuml;','&quot;','&iquest;','&iexcl;','&ordm;','&deg;','&ordf;');	
 return  str_replace($que,$por,$cadena);
}

?>
<?php

//*************************************************************************
// INICIO HTML
//*************************************************************************
$inicio = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">';
$inicio.= '<title>BOLET&Iacute;N DIARIO</title>';
$inicio.= '<style>';
$inicio.= '*{font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; color: #315273; }';
$inicio.= '#contenedor{margin:1px 10px; border:1px solid #F5F5F5; background-color:#FFFFFE; }';
$inicio.= 'h4{display:block; font-size:170%; background-color:#F9F9F9; padding:5px 20px; color:#315273; border-left:10px solid #F37A1F; }';
$inicio.= 'h6{display:block; font-size:110%; padding:10px 35px; text-decoration:none;  border-bottom:1px dashed #1F96F3; color:#1F96F3; }';
$inicio.= 'ul{margin:20px 10px 20px 40px; padding:5px 10px; list-style-type:disc; }';
$inicio.= 'ul li{font-size:87.5%; margin-left:20px; text-align:justify; }';
$inicio.= 'ul li label{font-size:75%; color:#A1BDD7; }';
$inicio.= '</style>';
$inicio.= '</head>';
$inicio.= '<body>';
$inicio.= '<div id="contenedor">';
$inicio.= '<div class="subcolumns" style="display:table; table-layout:fixed; width:100%; ">';
$inicio.= '<div style="float:left; width:10%; "><div style="text-align:right; ">';
$inicio.= '<img src="cid:escudo" height="101" width="79">';
$inicio.= '</div></div>';
$inicio.= '<div style="float:left; width:40%;  "><div style="width:270px; text-align:center; padding:25px 1px;">';
$inicio.= '<span style="color:#0E3D4D; font-weight:bold; font-size:110%; text-align:center; ">BIBLIOTECA MART&Iacute;N ZAPATA</span><BR>';
$inicio.= '<span style="color:#0E3D4D; font-weight:bold; font-size:90%; text-align:center; margin:0 0 10px 0; padding-bottom:20px; ">PODER JUDICIAL DE MENDOZA</span><br>';//BOLET&Iacute;N DIARIO';
$inicio.= '</div></div>';
$inicio.= '<div style="float:right; width:50%; margin-left:-5px;  "><div style="text-align:center; font-weight:bold; font-size:190%; padding:20px; color:#F58E2A; text-decoration:underline; ">';
$inicio.= 'BOLET&Iacute;N DIARIO</div></div>';
$inicio.= '</div>';
$inicio.= '<div id="lineanaranja" style="border-top:3px solid #F58E2A; margin:0; padding:0; " ></div>';
$inicio.= '<div id="lineaazul" style="border-top:3px solid #315273; margin:0; padding:0; " >&nbsp;</div>';
$inicio.= '<div style="text-align:center; padding:5px 1px ">';
$inicio.= "<a href='http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php?ff=".$fecha."' title='Textos Completos' target='_blank' style='font-size:190%; color:#0000FF'>Textos Completos</a></div>";
//*************************************************************************
// FINAL HTML
//*************************************************************************
$final = '</div></body></html>';

?>

<?php

//*************************************************************************
// CORREO
//*************************************************************************
require("class.phpmailer.php"); //Importamos la función PHP class.phpmailer 

$mail = new PHPMailer(); 
 
//Luego tenemos que iniciar la validación por SMTP: 
$mail->IsSMTP(); 
$mail->SMTPAuth = true; // True para que verifique autentificación de la cuenta 
//$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
//$mail->Password = "romynex"; // Password 
$mail->Password = "libros2015"; // Password 
 
 
$mail->Host = 'mail.jus.mendoza.gov.ar'; 
//$mail->From = "aeluani@jus.mendoza.gov.ar"; 
$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
//$mail->FromName = "Amira Eluani"; 
$mail->FromName = "Biblioteca Martín Zapata"; 
$mail->Subject = "BOLETÍN DIARIO - ".date("d/m/Y",strtotime($fecha));
//$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Romy Eluani"); 
$mail->AddAddress("biblioteca@jus.mendoza.gov.ar","Biblioteca Martín Zapata"); 
 
$mail->WordWrap = 50; 
$mail->IsHTML(true);   // Activamos el formato HTML
//Imagén embebida
$mail->AddEmbeddedImage("../images/escudo.gif", "escudo", "escudo.gif", "base64", "image/gif" );

$body = $inicio.$filasD."<br>".$filasF.$final; //echo $body; exit;
$mail->Body = $body; 

// Notificamos al usuario del estado del mensaje 
if(!$mail->Send()){ 
   echo 0; 
}else{ 
   echo 1; 
} 
//*************************************************************************
// FIN CORREO
//*************************************************************************


?> 