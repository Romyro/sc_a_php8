<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//include("formato.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$fecha = $_GET[fecha]; //echo "fecha: ".$fecha."<br>";
$fecha = '20240920';
//$fecha = '20160420';
//$fecha = '20160929';
?>
<?php

$docR = bDoctrina($db,$fecha);

$jurR = bJurisp($db,$fecha);
//*************************************************************************
// INICIO HTML
//*************************************************************************
//Encabezado
$inicio = '<html><head>';
$inicio.= '<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">';
$inicio.= '<title>BOLET&Iacute;N DIARIO</title>';
$inicio.= '</head>';
$inicio.= '<body style="width:97%; margin:0px auto; padding:0; background-color:#FFF;">';

$inicio.= '<style>';
$inicio.= '*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; box-sizing:border-box; font-size:16px; line-height:1.5; }
.header {overflow: hidden; background-image:url(https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/fondo_encabeza.gif); background-repeat:repeat-x; padding: 0px 10px; }
.header a {float: left; color: black; text-align: center; padding: 0 12px; text-decoration: none; }
.header-right {float: right; color:#FFF; }
.header-right h3 {padding:50px 30px 0px 30px; }
.nav {background-color: #E9E9E9;}
.nav a {display:block; padding:10px; text-align:center; text-decoration: none; font-weight: bold; border-right: 1px solid #FFF; color: #254C67; cursor:pointer; }
.nav a:hover {text-decoration:underline; }
.titulo {margin: 20px 0 20px 0; padding: 10px 20px; color: #024f88; background-color: #F9f9f9; border-left: 10px solid #9FA9BC; }
.subt, .subtt {margin: 5px 0; padding: 5px 30px; color:#024F88; font-size:16px; }
.reg {margin: 30px 0 10px 0; padding: 0px 30px 30px 30px; border-bottom: 1px dotted #000000; text-align: justify; }
.reg:last-child {border-bottom:none; }
.reg + h4 {margin-top: 30px; }
h4.subtt + .reg {margin: 0 0 10px 0; }
.reg .fila{ padding:5px 0; font-size:15px;}
.reg .fila a {color: #024f88; text-decoration: none; }
.reg .fila a:hover {text-decoration:underline; }
.reg .fila .eti{color:#999999; font-size:13px; }
div.gallery{border: 1px solid #ccc; }
div.gallery:hover{border: 1px solid #777; }
div.gallery img{width: 100%; height: auto; }
.responsive{padding: 0 6px; float: left; width:24.99999%; }
.responsive2{padding: 0 6px; float: left; width:33.99999%; }
.clearfix:after {content: ""; display: table; clear: both; }
.row::after {content: ""; display: table; clear: both; }
.izq {text-align:left; }
.cen {text-align:center; }
.der {text-align:right; }
.jus {text-align:justify }
.c20 {float:left; margin-top:3px;}
.c20 {width: 20%; }
@media only screen and (max-width: 700px) {.responsive {width: 49.99999% !important; margin: 6px 0;} }
@media screen and (max-width: 500px) {
	* { font-size: 13px; margin: 0; padding: 0; text-align:left; line-height:normal;}	
	.header{display: none; }	
	
	.nav a { padding: 5px; text-align:left; border-right: none;}
	.titulo {border-left: none; padding: 5px; margin: 5px 0;    }
	.reg {padding:5px; margin: 5px 0;  }
	.reg .fila .eti {font-size: 11px; }
	.subt, .subtt{padding: 5px; margin: 5px 0; font-size: 12px; }	
	.responsive {width: 100% !important;}
	.c20, .c50, .c100 {width: 100%; margin-top: 0; }
}';
$inicio.= '</style>';
$inicio.= '
<div class="header">
  <a href="#default" class="logo"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/logo.png" width="469" height="101" alt="Biblioteca"></a>
  <div class="header-right">
  	<h3>BOLET�N DIARIO: <span id="fecha">18/09/2024</span></h3>
  </div>
</div>
<div class="nav">
    <div class="row">
        <div class="c20 cen"><a href="#anclaD" title="Doctrina" target="_self">Doctrina</a></div>
        <div class="c20 cen"><a href="#anclaJ" title="Jurisprudencia" target="_self">Jurisprudencia</a></div>
        <div class="c20 cen"><a href="#anclaE" title="Enlaces" target="_self">Editoriales Online</a></div>
        <div class="c20 cen"></div>
        <div class="c20 cen"></div>
    </div>
</div>';

//**************************************************************
// DOCTRINA
//**************************************************************	
$inicio.= '<a name="anclaD" id="anclaD"></a>';
$inicio.= '<div id="esDoctrina">';
$inicio.= $docR;
$inicio.= '</div>'; //esDoctrina

//**************************************************************
//JURISPRUDENCIA
//**************************************************************	
$inicio.='<a name="anclaJ" id="anclaJ"></a>';
$inicio.= '<div id="esJurisprudencia">';
$inicio.= $jurR;
$inicio.= '</div>'; //esJurisprudencia
//Fin Jurisprudencia

	
//**************************************************************	
// PUBLICACIONES DIGITALES
//**************************************************************	

$inicio.= '
<a name="anclaE" id="anclaE"></a>
<h3 id="tPublica" class="titulo">EDITORIALES ONLINE - SUSCRIPCIONES VIGENTES</h3>
    
<div class="responsive">
    <div class="gallery">
        <a href="https://ar.lejister.com/">
            <img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/lejister/lejister250x50.gif" height="70">
        </a>
    </div>
</div>

<div class="responsive">
    <div class="gallery">
        <a href="https://ar.microjuris.com/">
            <img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/microjuris/microjuris799x160.gif" height="70">
        </a>
    </div>
</div>

<div class="responsive">
    <div class="gallery" style="background-color:#0033CC;">
        <a href="https://www.rubinzalonline.com.ar/index.php">
            <img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/rubinzal/rubinzal257x50.gif" height="70">
        </a>
    </div>
</div>

<div class="responsive">
    <div class="gallery" style="background-color:#000000;">
        <a href="https://www.laleynext.com.ar/login/sp?sp=JUSM-1" title="LA LEY">
            <img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/thomson/thomson_2_250x50.gif" height="70">
        </a>
    </div>
</div>

<div class="clearfix"></div>

<h3 class="titulo">ACCESO GRATUITO</h3>

<div class="responsive">
    <div class="gallery">
        <a href="http://www.saij.gob.ar/" title="Servicio Argentino de Informaci�n Jur�dica">
            <img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/saij/saij250x50.gif" width="250" height="50">
        </a>
    </div>
</div>

<div class="responsive">
    <div class="gallery">
        <a href="https://www.pensamientocivil.com.ar/" title="Pensamiento Civil">
            <img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/pcivil/pcivil400x80.gif" width="400" height="80">
        </a>
    </div>
</div>

<div class="responsive">
    <div class="gallery">
        <a href="http://www.pensamientopenal.com.ar/" title="Revista Pensamiento Penal">
            <img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/ppenal/ppenal300x60.gif" width="300" height="60">
        </a>
    </div>
</div>
<div class="clearfix"></div>';



//**************************************************************	
// NOVEDADES
//**************************************************************	
// $inicio.= '<a name="anclaN" id="anclaN"></a>
// <h3 id="tNovedades" class="titulo">NOVEDADES</h3>';
// $inicio.= '<div> </div>';


$inicio.= '</body></html>'; //echo $inicio; //exit;

//echo $inicio; //exit;
//*************************************************************************
// FINAL HTML
//*************************************************************************

?>

<?php

//*************************************************************************
// CORREO
//*************************************************************************
require("class.phpmailer.php"); //Importamos la funci�n PHP class.phpmailer 

$mail = new PHPMailer(); 
 
//Luego tenemos que iniciar la validaci�n por SMTP: 
$mail->IsSMTP(); 
$mail->SMTPAuth = true; // True para que verifique autentificaci�n de la cuenta 
$mail->Host = 'mail.jus.mendoza.gov.ar'; 
$mail->Subject = "BOLET�N DIARIO - ".date("d/m/Y",strtotime($fecha));

// Prueba con mi correo 

$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "Romynext2"; // Password 
$mail->From = "aeluani@jus.mendoza.gov.ar"; 
$mail->FromName = "Amira Eluani"; 
$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
//$mail->AddAddress("scarniello@jus.mendoza.gov.ar","Susana Carniello"); 


// Correo Biblioteca 
/*
$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "libros2015"; // Password 
$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
$mail->FromName = "Biblioteca Mart�n Zapata"; 
$mail->AddAddress("biblioteca@jus.mendoza.gov.ar","Biblioteca Mart�n Zapata"); 
*/

//////////////////////////////////////////////////////////////////////////////////////
 
$mail->WordWrap = 50; 
$mail->IsHTML(true);   // Activamos el formato HTML

//*********************************************************
//*  Imagen embebida
//*********************************************************
//$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/editorial.gif", "lupa", "editorial.gif", "base64", "image/gif" );
//$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/fondo.gif", "fondos", "fondo.gif", "base64", "image/gif" );


//$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/arbolito.gif", "arbolito", "arbolito.gif", "base64", "image/gif" );

//$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/consejologo.gif", "consejologo", "consejologo.gif", "base64", "image/gif" );
$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/fondo_encabeza.gif", "fondo_encabeza", "fondo_encabeza.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/logo.gif", "logo", "logo.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/lejister/lejister250x50.gif", "lejister250x50", "lejister250x50.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/microjuris/microjuris799x60.gif", "microjuris799x60", "microjuris799x60.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/rubinzal/rubinzal257x50.gif", "rubinzal257x50", "rubinzal257x50.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/thomson/thomson250x50.gif", "thomson250x50", "thomson250x50.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/saij/saij250x50.gif", "saij250x50", "saij250x50.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/pcivil/pcivil400x80.gif", "pcivil400x80", "pcivil400x80.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/ppenal/ppenal300x60.gif", "ppenal300x60", "ppenal300x60.gif", "base64", "image/gif" );

//Fin imagen




$body = $inicio;
$mail->Body = $body; 
//echo $body; //exit;
// Notificamos al usuario del estado del mensaje 

if( !$mail->Send() ){ echo 0; }
else{ echo 1;  } 
//*************************************************************************
// FIN CORREO
//*************************************************************************

function bJurisp($db,$fecha){
	$final = "";
	$mza = 0;
	$cantF = 0; $fa = "";
	//$cF = 0;  $filasE = "";$en=""; 
	$cMO = 0; $filasMO = "";
	$cMJ = 0; $filasMJ = "";
	$cME = 0; $filasME = "";
	$cED = 0; $filaED = "";
	
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fecha."' ";	
	$sql.= "ORDER BY alta ASC ";
	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantF = $res->RecordCount();	//echo $cantF; exit;
	
	if($cantF > 0){
		while(!$res->EOF){	
			$id = $numero = $caratula = $origen = $voces = $editorial = $enlace = "";	
			
			$id = $res->fields['id_fallo']; 
			$numero = $res->fields['numero']; 	
			$caratula = $res->fields['caratula'];  $caratula= strtolower($caratula);
			$origen = $res->fields['origen'];					
			$voces = $res->fields['voces']; //$voces = strtolower($voces); 
			$editorial = $res->fields['editorial']; //echo "editorial: ".$editorial;
			$enlace = $res->fields['enlace'];
			
			$registro = $enlace_final = $href_final = $causa_final = $editorial_final = "";
			$origen_final = $origen;
			
			if ( $id != "" ) { settype($id, "integer"); }
			if ( $numero != "" ){ $causa_final = trim($numero); }
			if ( $caratula != "" ) { 
				$caratula= trim(ucwords(strtolower($caratula))); 
				if ( $causa_final != "" ){ $causa_final.= " "; }
				$causa_final.= $caratula;
			}
			if ( $enlace != "" ){ $href_final = $enlace; }
			else { $href_final = 'http:/wwwjur.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id='.$id; }
			
			$enlace_final = '<a href="'.$href_final.'" target="_blank">Texto</a>';
			
			switch( trim(strtoupper($editorial)) ){
				case "MO": 
					$origen_final.= ' - Fallo y Sumario/s Proporcionados por el Tribunal de Origen'; 
					$editorial_final = '';
				break;
				case "MJ": 
					$origen_final.= ' - Proporcionado por la Oficina de Jurisprudencia'; 
					$editorial_final = '';
				break;
				case "ME": 
					$origen_final.= ' - Publicado por la Editorial Citada';  
					$editorial_final = '';
				break;
				default: 
					$editorial_final.= trim($editorial);
				break;
			}
						
			$registro = '<div class="reg">';
				$registro.= '<div class="fila">'.$voces.'</div>';
				$registro.= '<div class="fila"><span class="eti">Expte.: </span>'.$causa_final.'</div>';
				$registro.= '<div class="fila"><span class="eti">Origen: </span>'.$origen_final.'</div>';
				if ( $editorial_final != "" ){
					$registro.= '<div class="fila"><span class="eti">Editorial: </span>'.$editorial_final.'</div>';
				}
				$registro.= '<div class="fila der">'.$enlace_final.'</div>';
			$registro.= '</div><!--reg-->';
			
			switch( trim(strtoupper($editorial)) ){
				case "MO": 
					$cMO++;
					$filasMO.= $registro;
				break;
				case "MJ":
					$cMJ++;
					$filasMJ.= $registro;
				break;
				case "ME":
					$cME++;					
					$filasME.= $registro;
				break;
				default:
					$cED++;
					$filasED.= $registro;
				break;
			}
			
			
			$res->MoveNext();
		}//end while (!$result->EOF)
		
		$mza = $cMO + $cMJ + $cME; 
		$fa = '<h3 id="tJurisprudencia" class="titulo">JURISPRUDENCIA - Registros: '.$cantF.'</h3>';
		
		if( $mza > 0 ){
			$fa.= '<h4 class="subt">FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA: '. $mza.'</h4>'; //echo $fa; exit;
			if ( $cMO > 0 ){
				$fa.= '<h4 class="subtt">Fallos de Mendoza Proporcionados por los Tribunales de Origen: '.$cMO.'</h4>';
				$fa.= $filasMO;
			}
			if($cMJ>0){
				$fa.= '<h4 class="subtt">Fallos de Mendoza Proporcionados por Oficina de Jurisprudencia: '.$cMJ.'</h4>';
				$fa.= $filasMJ;
			}
			if($cME>0){
				$fa.= '<h4 class="subtt">Fallos de Mendoza Publicados por Editoriales: '.$cME.'</h4>';
				$fa.= $filasME;
			}
		}//($mza>0)
		if( $cED > 0){			
			$fa.= '<h4 class="subt">FALLOS PUBLICADOS POR EDITORIALES: '. $cED.'</h4>'; 
			$fa.= $filasED;
		}
		
	} else { 
		
	} // $cantF > 0
	
	//echo $cantF; exit;
	return $fa;
}


function bDoctrina($db,$fecha){
	
	$do = "";
	
	$cantD = 0; $fila=""; $filasD=""; $texto = "<br>"; $e="";
	$sql = "SELECT id_doctrina, titulo, autor, editorial, enlace, texto ";
	$sql.= "FROM bol_doctrina WHERE fecha = '".$fecha."' ";	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantD = $res->RecordCount();	//echo $cantD; exit;
	if($cantD > 0){
		$do = '<h3 id="tDoctrina" class="titulo">DOCTRINA - Registros: '.$cantD.'</h3>';
		while(!$res->EOF){
			$fila = '<div class="reg">';			
			$id = $res->fields['id_doctrina']; settype($id, "integer");						
			$titulo = $res->fields['titulo']; 
			$titulo = strtolower($titulo); 
			$autor = $res->fields['autor'];  
			$autor = strtolower($autor);
			$editorial = $res->fields['editorial']; //echo "editorial: ".$editorial;
			switch($editorial){
				case "AP": $e = "Abeledo Perrot"; break;
				case "ED": $e = "El Derecho"; break;
				case "DI": $e = "El Dial"; break;
				case "EI": $e = "Erreius"; break;
				case "ER": $e = "Errepar"; break;
				case "IJ": $e = "IJ Editores"; break;
				case "IN": $e = "Infojus"; break;
				case "LL": $e = "La Ley"; break;
				case "RU": $e = "Rubinzal"; break;
				default: $e = $editorial;
			}
			$enlace =  $res->fields['enlace'];	
			$fila.= '<div class="fila">'.mb_strtoupper($titulo).'</div>';
			$fila.= '<div class="fila"><span class="eti">Autor: </span>'.ucwords($autor).'</div>';
			$fila.= '<div class="fila"><span class="eti">Editorial: </span>'.$e.'</div>';
			if($enlace!=""){$fila.= '<div class="fila der"><a href="'.$enlace.'" target="_blank">Texto</a></div>'; }
			else{				
				$fila.= '<div class="fila der"><a href="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/doctrina.php?id='.$id.'" target="_blank">Texto</a></div>';
			}
			$fila.= '</div>';
			$do.= $fila;			
			$res->MoveNext();
		}//end while (!$result->EOF)
	} 
	return $do;
}

?> 