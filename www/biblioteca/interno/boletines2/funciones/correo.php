<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//include("formato.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$fecha = $_GET[fecha]; //echo "fecha: ".$fecha."<br>";
//$fecha = '20240918';
?>
<?php
$doctrinaR = bDoctrina($db,$fecha);
$docR = explode("@@",$doctrinaR);
$jurispR =  bJurisp($db,$fecha);
$jurR = explode("@@",$jurispR);
//*************************************************************************
// INICIO HTML
//*************************************************************************
//Encabezado
$inicio = '<html><head>';
$inicio.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">';
$inicio.= '<title>BOLET&Iacute;N DIARIO</title>';
$inicio.= '</head>';
$inicio.= '<body style="width:97%; margin:1px auto; padding:0; background-color:#FFF;">';

$inicio.= '<style>';
$inicio.= '*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; box-sizing:border-box;  }';
$inicio.= '#cuerpo{color:#34495E; }';
$inicio.= '#tabla{margin:10px 0; text-align:center; padding:0; background-color:#FFF; border:0; }';
$inicio.= '#tabla table tbody tr.encabeza, #tabla table tbody tr.encabeza, #tabla table tbody tr td{border: 0; margin:0; padding:0; }';
$inicio.= '#tabla table tbody tr.encabeza td{background-color:#243D55; color:#FFF; padding:10px 30px 10px 30px; }';
$inicio.= '#tabla table tbody tr.encabeza td h1{text-align:left; }';
$inicio.= '#tabla table tbody tr.encabeza td h3{text-align:right; }';
$inicio.= '#tabla table tbody tr td{padding-top:10px; padding-bottom:10px; text-align:left; background-color:#F9F9F9;}';
$inicio.= '#tabla table tbody tr td a{color:#243d55; font-weight:bold; text-decoration:none; display:block; padding-left:30px;}';
$inicio.= '#tabla table tbody tr td a:hover{text-decoration:underline; }';
$inicio.= '.titulo{color:#2980B9; background-color:#F9f9f9; border:1px solid #F9f9f9; border-left:10px solid #9fa9bc; font-weight:bold;  text-align:left; padding:10px 20px; margin:10px 0; font-size:18px; }';
$inicio.= '.subt, .subJ{text-align:left; padding:10px 30px; margin:10px 0; font-weight:bold; color:#2980B9;}';
$inicio.= '#esDoctrina, #esJurisprudencia {}';
$inicio.= '.reg{text-align:justify; padding:10px 40px; margin:10px 0; border-bottom:1px dotted #000000; }';
$inicio.= '.reg:last-child{border-bottom:none; }';
$inicio.= '.reg .fila{padding:3px 0;}';
$inicio.= '.der{text-align:right; }';
$inicio.= '.eti{color:#999999; font-size:15px; }';
//$inicio.= '.row::after {
//    content: "";
//    display: table;
//    clear: both;
//}';
//$inicio.= '.c25{width:25%; float:left; margin-top:3px; text-align:center; }';
//$inicio.= '.c20{width:20%; float:left; margin-top:3px; }';
//$inicio.= '.row div.c25 a:hover img, .row div.c20 a:hover img{border-bottom:1px solid #F1F1F1;  }';
$inicio.= 'div.gallery {border: 1px solid #ccc; }
div.gallery:hover{border: 1px solid #777; }
div.gallery img{width: 100%; height: auto; }
.responsive{padding: 0 6px; float: left; width: 24.99999%; }
.responsive2{padding: 0 6px; float: left; width: 33.99999%; }
@media only screen and (max-width: 700px){
.responsive, .responsive2{width: 49.99999%; margin: 6px 0; }
}
@media only screen and (max-width: 500px){
.responsive, .responsive2{width: 100%; }
}
.clearfix:after{content: ""; display: table; clear: both; }';
$inicio.= '</style>';

$inicio.= '<div id="cuerpo">';
$inicio.= '<p style="font-size:14px; padding:2px; margin: 2px; text-align:center;">Si no puede ver correctamente este correo haga click ';
$inicio.= '<a href="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" title="Biblioteca Martín Zapata" target="_blank" style="color:#0000EE; ">aqu&iacute;</a>';
$inicio.= '</p>'; 
$inicio.= '<div id="tabla">    
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr class="encabeza"><td colspan="5"><h1>BIBLIOTECA MARTÍN ZAPATA</h1></td></tr>
        <tr class="encabeza"><td colspan="5"><h3>BOLETÍN DIARIO: <span id="fecha">'.date("d/m/Y",strtotime($fecha)).'</span></h3></td></tr>
        <tr>
          <td width="15%"><a href="#anclaD" title="Doctrina" target="_self">Doctrina</a></td>
          <td width="15%"><a href="#anclaJ" title="Jurisprudencia" target="_self">Jurisprudencia </a></td>
          <td width="15%"><a href="#anclaE" title="Enlaces" target="_self">Editoriales Online</a></td>
          <td width="15%"><a href="#anclaN" title="Novedades" target="_self">Novedades</a></td>
          <td width="15%">&nbsp;</td> 
        </tr>	
      </table> ';

//******************************************************************
// IMAGEN EMBEBIDA Cronograma Consejo  -encabezado-
//******************************************************************	  
//$inicio.= '<table width="100%" border="0" cellspacing="0" cellpadding="0">
//			<tr>
//				<td style="width:220px; text-align:center; padding:10px; background-color:#FFFFFF; "><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/consejologo.gif" width="200"></td>
//				<td style="background-color:#FFFFFF; "><a href="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/varios/cronograma2022.pdf" title="Cronograma" target="_blank" style="color:#374999">CRONOGRAMA ANUAL ASPIRANTES A LA MAGISTRATURA 2022</a></td>
//				
//				<td style="width:110px; text-align:center; padding:1px; background-color:#FFFFFF; ">&nbsp;</td>
//  			</tr>
//		  </table>';
//******************************************************************
	  
	  
$inicio.= '</div><!--tabla-->';

//Fin Encabezado









//******************************************************************
// IMAGEN EMBEBIDA Día del libro  -encabezado-
//******************************************************************	
//$inicio.= '<a href="https://old.csjn.gov.ar/otras_salas.html" title="Biblioteca CSJN" style="display:block; text-align:center; margin:0; padding:0; "><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/biblio1.jpg" width="786" height="290"></a>';


//******************************************************************
// IMAGEN EMBEBIDA de Búsqueda en Editoriales -encabezado-
//******************************************************************	

//$inicio.= '<a href="http://aulavirtual.jus.mendoza.gov.ar/course/view.php?id=326#section-0" target="_blank" title="Tutorial de Busquedas" style="display:block; text-align:center; margin:0; padding:0; "><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/editorial.gif" width="502" height="253"></a>';



//**************************************************************
// DOSSIER
//**************************************************************	
/*$inicio.= '<a name="anclaDo" id="anclaDo"></a>';
$inicio.= '<div id="tDossier" class="titulo">DOSSIER LEGISLATIVO</div>';
$inicio.= '<div id="esDossier">';
	$inicio.= '<div class="reg">';
		$inicio.= '<div class="fila">';
			$inicio.= '<b>Salud Mental</b>. Antecedentes Parlamentarios, Instrumentos Internacionales, ';
			$inicio.= 'Legislación Nacional y Provincial, Doctrina, Jurisprudencia y Otros Documentos de Interés.';
		$inicio.= '</div>';
		$inicio.= '<div class="fila">';
			$inicio.= '<span class="eti">Origen: </span>';
			$inicio.= 'Biblioteca Del Congreso. Argentina';
		$inicio.= '</div>';
		$inicio.= '<div class="fila der">';
			$inicio.= '<a href="https://bcn.gob.ar/uploads/adjuntos/Dossier-228-legis-nacional-salud-mental-junio-2022.pdf" target="_blank" title="Dossier Legislativo" style="font-size:85%">';
			$inicio.= 'Texto Completo</a>';
		$inicio.= '</div>';
	$inicio.= '</div>';
$inicio.= '</div>'; //esDossier
*/


//**************************************************************
// DOSSIER LA LEY
//**************************************************************	
/*
$inicio.= '<div class="titulo">
		       <p style="color:#F86400; padding-top:20px;"> DOSSIER: LA LEY exclusivo para suscriptores</p>
			   <p style="color:#000000; margin: 10px 0 20px 0; font-weight:normal; ">PRUEBA ELECTRÓNICA - 
				   Disponible en la sección de 
				   <a style="color:#0756F1; cursor:pointer" title="Ebooks" target="_blank" href="https://www.laleynext.com.ar/login/sp?sp=JUSM-1"> e-books</a>
			  </p>
          </div>';
*/


//**************************************************************
// DOCTRINA
//**************************************************************	
$inicio.= '<a name="anclaD" id="anclaD"></a>';
$inicio.= '<div id="tDoctrina" class="titulo">DOCTRINA - Registros: '.$docR[1].'</div>';

$inicio.= '<div id="esDoc">';
$inicio.= $docR[0];
$inicio.= '</div>'; //esDoctrina


//**************************************************************
//JURISPRUDENCIA
//**************************************************************	
$inicio.='<a name="anclaJ" id="anclaJ"></a>
<div id="tJurisprudencia" class="titulo">JURISPRUDENCIA - Registros: '.$jurR[1].'</div>';
$inicio.= '<div id="esJurisprudencia">';
$inicio.= $jurR[0];
$inicio.= '</div>'; //esJurisprudencia
//Fin Jurisprudencia

	
//**************************************************************	
// PUBLICACIONES DIGITALES
//**************************************************************	
$inicio.= '<a name="anclaE" id="anclaE"></a>';
$inicio.= '<div id="tPublica" class="titulo">EDITORIALES ONLINE</div>';
$inicio.= '<div class="subt">SUSCRIPCIONES VIGENTES</div>';
$inicio.= '<div>';
/*$inicio.= '<div class="reg row">';
  
  $inicio.= '<div class="c25"><a href="https://ar.lejister.com/"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/lejister/lejister250x50.gif" width="250" height="50"></a></div>';
  
  $inicio.= '<div class="c25"><a href="https://ar.microjuris.com/"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/microjuris/microjuris303x50.gif" width="303" height="50"></a></div>';
  
  $inicio.= '<div class="c25"><a href="https://www.rubinzalonline.com.ar/index.php"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/rubinzal/rubinzal257x50.gif></a></div>';
  
   
  $inicio.= '<div class="c25"><a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/thomson/thomson250x50.gif" width="250" height="50"></a></div>';
    
$inicio.= '</div><!--class=reg row-->'; */
$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="https://ar.lejister.com/">';
$inicio.= '<img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/lejister/lejister250x50.gif" width="250" height="50"></a>';
$inicio.= '</div></div>';

$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="https://ar.microjuris.com/">';
$inicio.= '<img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/microjuris/microjuris799x160.gif" width="799" height="160"></a>';
$inicio.= '</div></div>';

$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="https://www.rubinzalonline.com.ar/index.php">';
$inicio.= '<img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/rubinzal/rubinzal257x50.gif" width="257" height="50" ></a>';
$inicio.= '</div></div>';

$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="https://www.laleynext.com.ar/login/sp?sp=JUSM-1" title="LA LEY">';
$inicio.= '<img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/thomson/thomson_2_250x50.gif" width="250" height="50"></a>';
$inicio.= '</div></div>';
/*
$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/thomson/thomson250x50.gif" width="250" height="50"></a>';
$inicio.= '</div></div>';
*/
$inicio.= '<div class="clearfix"></div>';

$inicio.= '<div class="subt">ACCESO GRATUITO</div>';

$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="http://www.saij.gob.ar/" title="Servicio Argentino de Información Jurídica"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/saij/saij250x50.gif" width="250" height="50"></a></div></div>';

$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="https://www.pensamientocivil.com.ar/" title="Pensamiento Civil"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/pcivil/pcivil400x80.gif" width="400" height="80"></a></div></div>';

$inicio.= '<div class="responsive"><div class="gallery">';
$inicio.= '<a href="http://www.pensamientopenal.com.ar/" title="Revista Pensamiento Penal"><img src="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/logos/ppenal/ppenal300x60.gif" width="300" height="60"></a></div></div>';
$inicio.= '<div class="responsive"><div class="galleryi"> </div></div>';
$inicio.= '<div class="clearfix"></div> <br> <br>';

$inicio.= '</div>';

//$inicio.= '<div id="esPublica" style="margin:15px 5px 30px 5px; padding:5px 5px 5px 15px; ">
//	<div style="padding:10px 10px 20px 10px; margin:0 0 10px 0; border-bottom:1px dotted #000000;  ">
//	<b>Digesto Penal Argentino</b>
//- Estructurado en orden cronológico por el Dr. Ar&iacute;stides Ag&uuml;ero - <a href="https://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/digesto%20penal.htm" title="Digesto" target="_blank" style="color:#3D6891;">Acceder</a>
//<br><br>
//	<b>Faltas y Contravenciones</b>
//- Jurisprudencia Recopolida por el Dr. Ar&iacute;stides Ag&uuml;ero - <a href="https://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/FALTAS%20Y%20CONTRAVENCIONES.htm" title="Faltas" target="_blank" style="color:#3D6891;">Acceder</a>	</div>
//</div>';//<!--esPublica-->

//**************************************************************	
// ENLACES
//**************************************************************	
/*$inicio.= '<a name="anclaE" id="anclaE"></a>
<div id="tEnlaces" style="background-color:#F9F9F9; margin:30px 5px; padding:5px 5px 5px 15px; border:1px solid #BBBBBB; border-left:10px solid #672747; font-weight:bold; font-size:16px; ">ENLACES</div>';
$inicio.= '<div id="sonEnlaces" style="margin:1px 5px 30px 5px; padding:5px 5px 5px 15px; ">
	<div style="font-weight:bold; color:#672747; padding:1px 1px 12px 0;  font-size:16px; ">C&oacute;digo Civil y Comercial de la Naci&oacute;n.</div>	
	<p>Página del SAIJ para descargar el Código Civil y Comercial de la Naci&oacute;n 
	y el Cód. Civil y Comercial Comentado.<br>
	<a href="http://www.saij.gob.ar/nuevo-codigo-civil-y-comercial-de-la-nacion" title="Cod. Civil y Comercial" target="_blank" style="font-size:85%; color:#0000EE;">www.saij.gob.ar</a>	
	<p>Sitio de Jurisprudencia, Doctrina, Informaci&oacute;n, etc., sobre el C&oacute;digo Civil y Comercial de la Nación.<br>
	<a href="http://www.nuevocodigocivil.com/" title="Nuevo Código Civil" target="_blank" style="font-size:85%; color:#0000EE;">www.nuevocodigocivil.com</a></p>
	<p>Tabla Comparativa: C&oacute;digo Civil / C&oacute;digo Civil y Comercial de la Naci&oacute;n.<br><a href="http://www.old.laley.com.ar/IMG/nwslttrs/CodCivCom.pdf" title="Tabla Comparativa" target="_self" style="font-size:85%; color:#0000EE;">http://www.old.laley.com.ar/IMG/nwslttrs/CodCivCom.pdf</a></p>';
	
$inicio.= '<div style="font-weight:bold; color:#672747; padding:27px 1px 12px 0; font-size:16px; ">Editoriales Jur&iacute;dicas</div>
	<a href="http://www.ijeditores.com.ar/index.php?login_auto=1&pHash=607149d775b00c4a66062187c5cad0c3" title="IJ Editores" target="_blank" style="color:#3D6891;">IJ Editores</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	<a href="http://www.saij.gob.ar/" title="Sistema Argentino de Información Jurídica" target="_blank" style="color:#3D6891;">SAIJ</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	<a href="http://www.pensamientocivil.com.ar/" title="Pensamiento Civil" target="_blank" style="color:#3D6891;">Pensamiento Civil</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	<a href="http://www.pensamientopenal.com.ar/" title="Pensamiento Penal" target="_blank" style="color:#3D6891;">Pensamiento Penal</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	
</div>'; //<!--sonEnlaces-->
	
	//<a href="http://www.rubinzalonline.com.ar/" title="Pensamiento Penal" target="_blank" style="color:#3D6891;">Rubinzal</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	//<a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="La Ley" target="_blank">Información Legal (La Ley - Abeledo)</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	//<a href="http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2" title="Abeledo Perrot" target="_blank" style="color:#3D6891;">Abeledo Perrot</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	
	//<a href="http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="La Ley" target="_blank" style="color:#3D6891;">La Ley</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
*/	

//**************************************************************	
// NOVEDADES
//**************************************************************	

$inicio.= '<a name="anclaN" id="anclaN"></a>
<div id="tNovedades" class="titulo">NOVEDADES</div>';
$inicio.= '<div> </div>';


$inicio.= '</body></html>'; //echo $inicio; //exit;

//*************************************************************************
// FINAL HTML
//*************************************************************************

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
$mail->Host = 'mail.jus.mendoza.gov.ar'; 
$mail->Subject = "BOLETÍN DIARIO - ".date("d/m/Y",strtotime($fecha));

// Prueba con mi correo 
/*
$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "Romynext"; // Password 
$mail->From = "aeluani@jus.mendoza.gov.ar"; 
$mail->FromName = "Amira Eluani"; 
$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
//$mail->AddAddress("scarniello@jus.mendoza.gov.ar","Susana Carniello"); 
*/

// Correo Biblioteca

$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "Libros2015"; // Password 
$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
$mail->FromName = "Biblioteca Martín Zapata"; 
$mail->AddAddress("biblioteca@jus.mendoza.gov.ar","Biblioteca Martín Zapata"); 
/**/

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

if(!$mail->Send()){ 
   echo 0; 
}else{ 
  echo 1; 
  
} 
//*************************************************************************
// FIN CORREO
//*************************************************************************

function bJurisp($db,$fecha){
	$mza = 0;
	$cantF = 0; $en=""; $fa="";
	$cF = 0 ; $filaE = "";
	$cMO = 0; $filasMO = "";
	$cMJ = 0; $filasMJ = "";
	$cME = 0; $filasME = "";
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fecha."' ";	
	$sql.= "ORDER BY alta ASC ";
	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantF = $res->RecordCount();	//echo $cantF; exit;
	if($cantF > 0){
		while(!$res->EOF){
			$fila = '<div class="reg">';			
			$id = $res->fields['id_fallo']; settype($id, "integer");						
			$voces = $res->fields['voces']; 
			//$voces = strtolower($voces); 
			$fila.= trim($voces);
			$numero = $res->fields['numero']; 
			$caratula = $res->fields['caratula'];  $caratula= strtolower($caratula);
			$fila.= '<div class="fila"><span class="eti">Expte.:</span> <span class="dato">'.$numero.' '.ucwords($caratula).'</span></div>';
			$origen = $res->fields['origen'];
			$editorial = $res->fields['editorial']; //echo "editorial: ".$editorial;
			$enlace = $res->fields['enlace'];
			
			if($enlace!=""){$en = '<div class="fila der"><a href="'.$enlace.'" target="_blank" style="font-size:85%">Texto completo</a></div>'; }
			else{$en = '<div class="fila der"><a href="http:/wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id='.$id.'" target="_blank" style="font-size:85%">Texto Completo</a></div>'; }
						
			switch(strtoupper($editorial)){
				case "MO": 
					$cMO++;
					$fila.= '<div class="fila"><span class="eti">Origen:</span> <span class="dato">'.$origen.' <span class="ori"> - Fallo y Sumario/s Proporcionados por el Tribunal de Origen</span></div>';
					$fila.= $en.'</div>';
					$filasMO.= $fila;
				break;
				case "MJ": 
					$cMJ++;
					$fila.= '<div class="fila"><span class="eti">Origen:</span> <span class="dato">'.$origen.' <span class="ori"> - Proporcionado por la Oficina de Jurisprudencia</span></div>';
					$fila.= $en.'</div>';
					$filasMJ.= $fila;
				break;
				case "ME": 
					$cME++;
					$fila.= '<div class="fila"><span class="eti">Origen:</span> <span class="dato">'.$origen.' </span><span  class="ori"> - Publicado por la Editorial Citada</span></div>';
					$fila.= $en.'</div>';
					$filasME.= $fila;
				break;
				default:				
				break;
				
			}
			
			if(strtoupper($editorial)!="MO" && strtoupper($editorial)!="MJ" && strtoupper($editorial)!="ME"){ 
				$cE++;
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
				$fila.= '<div class="fila"><span class="eti">Origen:</span> <span class="dato">'.$origen.' </span></div>';
				$fila.= '<div class="fila"><span class="eti">Editorial:</span> <span  class="dato">'.$e.'</span></div>';
				if($enlace!=""){$fila.= '<div class="fila der"><a href="'.$enlace.'" target="_blank" style="font-size:85%">Texto Completo</a></div>'; }
				else{				
					$fila.= '<div class="fila der"><a href="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id='.$id.'" target="_blank" style="font-size:85%">Texto Completo</a></div>';
				}
				$fila.= '</div>';
				$filasE.= $fila;	
			}
			
			$res->MoveNext();
		}//end while (!$result->EOF)
		
		$mza = $cMO + $cMJ + $cME; 
		if($mza>0){
			$fa = '<div class="subt">FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA: '. $mza.'</div>'; //echo $fa; exit;
			if($cMO>0){
				$fa.= '<div class=subJ>Fallos de Mendoza Proporcionados por los Tribunales de Origen: '.$cMO.'</div>';
				$fa.= $filasMO;
			}
			if($cMJ>0){
				$fa.= '<div class="subJ">Fallos de Mendoza Proporcionados por Oficina de Jurisprudencia: '.$cMJ.'</div>';
				$fa.= $filasMJ;
			}
			if($cME>0){
				$fa.= '<div class="subJ">Fallos de Mendoza Publicados por Editoriales: '.$cME.'</div>';
				$fa.= $filasME;
			}
		}//($mza>0)
		if($cE>0){			
			$fa.= '<div class="subT">FALLOS PUBLICADOS POR EDITORIALES: '. $cE.'</div>'; 
			$fa.= $filasE;
		}		
	}else{
	}
	//echo $cantF; exit;
	return $fa."@@".$cantF;
}


function bDoctrina($db,$fecha){
	$cantD = 0; $fila=""; $filasD=""; $texto = "<br>"; $e="";
	$sql = "SELECT id_doctrina, titulo, autor, editorial, enlace, texto ";
	$sql.= "FROM bol_doctrina WHERE fecha = '".$fecha."' ";	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantD = $res->RecordCount();	//echo $cantD; exit;
	if($cantD > 0){
		while(!$res->EOF){
			$fila = '<div class="reg">';			
			$id = $res->fields['id_doctrina']; settype($id, "integer");						
			$titulo = $res->fields['titulo']; 
			$titulo = strtolower($titulo); 
			$fila.= '<div class="fila">'.mb_strtoupper($titulo).'</div>';
			$autor = $res->fields['autor'];  
			$autor = strtolower($autor);
			$fila.= '<div class="fila"><span class="eti">Autor:</span> <span class="dato">'.ucwords($autor).'</span></div>';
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
			$fila.= '<div class="fila"><span class="eti">Editorial:</span> <span class="dato">'.$e.'</span></div>';
			$enlace =  $res->fields['enlace'];
			if($enlace!=""){$fila.= '<div class="fila der"><a href="'.$enlace.'" target="_blank" style="font-size:85%">'.substr($enlace,7,50).'...</a></div>'; }
			else{				
				$fila.= '<div class="fila der"><a href="https://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/doctrina.php?id='.$id.'" target="_blank" style="font-size:85%">Texto Completo</a></div>';
			}
			$fila.= '</div>';
			$filasD.= $fila;			
			$res->MoveNext();
		}//end while (!$result->EOF)
	}else{ $filasD = ' - '; }
	return $filasD."@@".$cantD;
}

?> 