<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include("formato.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$fecha = $_GET['fecha']; //echo "fecha: ".$fecha."<br>"; exit;
//$fecha = '20190327';
?>
<?php
/*$doctrinaR = bDoctrina($db,$fecha);
$docR = explode("@@",$doctrinaR);
$jurispR =  bJurisp($db,$fecha);
$jurR = explode("@@",$jurispR);*/
//*************************************************************************
// INICIO HTML
//*************************************************************************
//Encabezado
$inicio = '<html><head><meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">';
$inicio.= '<head>';
$inicio.= '<title>BOLET&Iacute;N DIARIO</title>';
$inicio.= '</head>';
$inicio.= '<body style="width:99%; margin:1px auto;">';
$inicio.= '<div id="cuerpo" style="color:#243D55; font-family:Arial, Helvetica, sans-serif; font-size:15px; ">';
$inicio.= '<p style="font-size:12px; text-align:center; padding:2px; margin: 2px;">Si no puede ver
correctamente este correo haga click <a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" title="Biblioteca Martín Zapata" target="_blank" style="color:#0000EE; ">aqu&iacute;</a></p>';
$inicio.= '<table width="99%" cellspacing="0" cellpadding="0" >';
$inicio.= '<tr><td colspan="6" style="padding:0; margin:0; background-color:#243D55; "><h1 style="font-weight:bold; padding:10px 10px 1px 10px; margin:5px 10px 2px 10px; color:#FFFFFF; ">BIBLIOTECA MART&Iacute;N ZAPATA</h1></td></tr>';

$inicio.= '<tr><td colspan="6" style="padding:0; margin:0; background-color:#243D55; "><h3 style="color:#FFFFFF;  padding:0 20px 10px 20px; margin:0; text-align:right; ">BOLET&Iacute;N DIARIO: <span id="fecha">'.date("d/m/Y",strtotime($fecha)).'</span></h3></td></tr>';

$inicio.= '<tr style="background-color:#F9F9F9; "><td width="10%"></td><td width="15%"></td><td width="20%"></td><td width="10%"></td><td width="15%"></td><td width="20%"></td></tr>';

$inicio.= '<tr><td style="border-top:1px solid #BBBBBB; padding-top:5px; padding-bottom:10px; text-align:center; background-color:#F9F9F9; "><a href="#anclaD" title="Doctrina" target="_self" style="color:#672747; font-size:13px; font-weight:bold; text-decoration:none; ">Doctrina </a></td
    <td style="border-top:1px solid #BBBBBB; padding-top:5px; padding-bottom:10px; text-align:center;  background-color:#F9F9F9; "><a href="#anclaJ" title="Jurisprudencia" target="_self" style="color:#672747; font-size:13px; font-weight:bold; text-decoration:none; ">Jurisprudencia</a></td>
    <td style="border-top:1px solid #BBBBBB; padding-top:5px; padding-bottom:10px; text-align:center;  background-color:#F9F9F9; "><a href="#anclaP" title="Publicaciones Digitales" target="_self" style="color:#672747; font-size:13px; font-weight:bold; text-decoration:none;  ">Publicaciones Digitales</a></td>
    <td style="border-top:1px solid #BBBBBB; padding-top:5px; padding-bottom:10px; text-align:center;  background-color:#F9F9F9; "><a href="#anclaE" title="Enlaces" target="_self" style="color:#672747; font-size:13px; font-weight:bold; text-decoration:none;  ">Enlaces</a></td>
    <td style="border-top:1px solid #BBBBBB; padding-top:5px; padding-bottom:10px; text-align:center;  background-color:#F9F9F9; "><a href="#anclaN" title="Novedades" target="_self" style="color:#672747; font-size:13px; font-weight:bold; text-decoration:none; ">Novedades</a></td>
	<td style="border-top:1px solid #BBBBBB; padding-top:5px; padding-bottom:10px; text-align:center;  background-color:#F9F9F9; ">&nbsp;</td></tr>';
$inicio.= '</table>';
//Fin Encabezado

//******************************************************************
// IMAGEN EMBEBIDA Día del libro  -encabezado-
//******************************************************************	
//$inicio.= '<a href="https://old.csjn.gov.ar/otras_salas.html" title="Biblioteca CSJN" style="display:block; text-align:center; margin:0; padding:0; "><img src="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/biblio1.jpg" width="786" height="290"></a>';




//******************************************************************
// IMAGEN EMBEBIDA de Búsqueda en Editoriales -encabezado-
//******************************************************************	

//$inicio.= '<a href="http://aulavirtual.jus.mendoza.gov.ar/course/view.php?id=326#section-0" target="_blank" title="Tutorial de Busquedas" style="display:block; text-align:center; margin:0; padding:0; ">
//<img src="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/editorial.gif" width="502" height="253"></a>';

//**************************************************************
// CURSO ONLINE -encabezado-
//**************************************************************	
//$inicio.= '<div id="curso" style="text-align:justify; padding:10px 10px 10px 10px; margin:15px 60px 10px 60px; font-size:12px; color:#8B0447; border:1px solid #8B0447;"><span style=" font-weight:bold;">CURSO ONLINE:</span> "Análisis del Código Civil y Comercial de la Nación (Ley 26994)".- Curso de 13 clases bajo la dirección de la Dra. Aída KEMELMAJER de CARLUCCI y del Dr. Roland ARAZI, a partir del 25 de agosto de 2015, de 19:00 a 21:00 hs.- 100% de bonificación: Suscriptores a Rubinzal Online. <a href="http://www.rubinzal.com.ar/evento/608/curso-fundesi:-analisis-del-codigo-civil-y-comercial-de-la-nacion/" title="Curso Online" target="_blank" style="color:#0000EE; ">Más Información</a></div>';



//******************************************************************
// IMAGEN EMBEBIDA de INSCRIPCION -encabezado-
//******************************************************************	
/*
$inicio.= '<div style="margin:0; padding:0; width:99%; background-image:url(http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/fondo.gif); background-repeat:repeat-x; ">';
$inicio.= '<a href="http://www2.jus.mendoza.gov.ar/biblioteca/capacitacion/inscripcion.php" target="_blank" title="Inscripciones" style="display:block; text-align:center; margin:0; padding:0; ">';
$inicio.= '<img src="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/thomson.gif"  height="134">';
$inicio.= '</a></div>';
*/

//**************************************************************
// NOTICIA DESTACADA -encabezado-
//**************************************************************	

//$inicio.= '<div id="curso" style="text-align:justify; padding:10px 10px 10px 10px; margin:15px 60px 10px 60px; font-size:12px; color:#8B0447; border:1px solid #8B0447;"><span style=" font-weight:bold;">IMPORTANTE:</span> Los productos La Ley Online y Abeledo Perrot han sido unificados, por la editorial Thomson Reuters, con el nombre <span style="font-weight:bold">Información Legal</span>. El acceso es a través de la siguiente dirección web.<br> <br> <div style="text-align:center; font-size:13px; font-wight:bold;"><a style="font-size:12px; font-weight:bold;" href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="La Ley" target="_blank">https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1</a><br> <br></div></div>';


//**************************************************************
// SENTENCIA CSJN HISTORIAL -encabezado- DESPUÉS NOVEDADES
//**************************************************************	
/*
$inicio.= '<div id="historial" style="text-align:justify; padding:10px 10px 10px 10px; margin:15px 10px 10px 10px; font-size:12px; color:#243D55; border:0px solid #8B0447;">
<p span style="font-weight:bold; margin-bottom:6px; margin-top:1px; padding:0px 5px 0px 0">L.,E.H. C/ O.S.E.P. P/ ACCI&Oacute;N DE AMPARO</p>
<p span style="padding:0px 5px 1px 0; margin-top:1px; margin-bottom:8px;">DERECHO A LA SALUD REPRODUCTIVA. Técnicas de Reproducción Humana Asistida. OSEP. Cobertura Médica. Alcances de la Cobertura. Diagnóstico Genético Preimplantacional (DGP)</p>
29/05/2013 - 21 Juzgado Civil <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=3219822186" target="_blank" title="21 Civil">Rechazo del Amparo</a><br>
18/09/2013 - 5ta Cámara Civil <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=3379424898" target="_blank" title="5ta Cam. Civil">Rechazo del Amparo</a><br>
30/07/2014 - Suprema Corte de Mendoza <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=3768538768" target="_blank" title="S.C.J.Mza">Rechazo del Amparo</a><br>
01/09/2015 - Corte Suprema de Justicia de la Nación <a href="http://www2.jus.mendoza.gov.ar/fallos/csjn/LEH.pdf" title="C.S.J.N." target="_blank">Confirma Rechazo</a>
</div>';
*/
//**************************************************************
// DOCTRINA
//**************************************************************	
/*
$inicio.= '<a name="anclaD" id="anclaD"></a>';
$inicio.= '<div id="tDoctrina" style="background-color:#F9F9F9; margin:30px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #E3E3E3; border-left:10px solid #672747; font-weight:bold; font-size:16px; ">DOCTRINA - Registros: '.$docR[1].'</div>';
$inicio.= $docR[0];
$inicio.= '<div id="esDoctrina" style="margin:15px 5px 30px 5px; padding:5px 5px 5px 15px; ">';
$inicio.= '</div>'; //esDoctrina*/
//Fin Doctrina


//**************************************************************
//JURISPRUDENCIA
//**************************************************************	

/*$inicio.='<a name="anclaJ" id="anclaJ"></a>
<div id="tJurisprudencia" style="background-color:#F9F9F9; margin:15px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #BBBBBB; border-left:10px solid #672747; font-weight:bold; font-size:16px;  ">JURISPRUDENCIA - Registros: '.$jurR[1].'</div>';
$inicio.= '<div id="esJurisprudencia" style="margin:15px 5px 30px 5px; padding:5px 5px 5px 15px; ">';
$inicio.= $jurR[0];
$inicio.= '</div>'; //esJurisprudencia
//Fin Jurisprudencia
*/
	
//**************************************************************	
// PUBLICACIONES DIGITALES
//**************************************************************	
/*$inicio.= '<a name="anclaP" id="anclaP"></a>
<div id="tPublica"  style="background-color:#F9F9F9; margin:30px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #BBBBBB; border-left:10px solid #672747; font-weight:bold; font-size:16px; ">PUBLICACIONES DIGITALES</div>';
$inicio.= '<div id="esPublica" style="margin:15px 5px 30px 5px; padding:5px 5px 5px 15px; ">
	<div style="padding:10px 10px 20px 10px; margin:0 0 10px 0; border-bottom:1px dotted #000000;  ">
	<b>Digesto Penal Argentino</b>
- Estructurado en orden cronológico por el Dr. Ar&iacute;stides Ag&uuml;ero - <a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/digesto%20penal.htm" title="Digesto" target="_blank" style="color:#3D6891;">Acceder</a>
<br><br>
	<b>Faltas y Contravenciones</b>
- Jurisprudencia Recopolida por el Dr. Ar&iacute;stides Ag&uuml;ero - <a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/FALTAS%20Y%20CONTRAVENCIONES.htm" title="Faltas" target="_blank" style="color:#3D6891;">Acceder</a>	</div>
</div>';//<!--esPublica-->
*/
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
*/	
	//<a href="http://www.rubinzalonline.com.ar/" title="Pensamiento Penal" target="_blank" style="color:#3D6891;">Rubinzal</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	//<a href="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="La Ley" target="_blank">Información Legal (La Ley - Abeledo)</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	//<a href="http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2" title="Abeledo Perrot" target="_blank" style="color:#3D6891;">Abeledo Perrot</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	
	//<a href="http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="La Ley" target="_blank" style="color:#3D6891;">La Ley</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;
	

//**************************************************************	
// NOVEDADES
//**************************************************************	
/*
$inicio.= '<a name="anclaN" id="anclaN"></a>
<div id="tNovedades" style="background-color:#F9F9F9; margin:30px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #BBBBBB; border-left:10px solid #672747; font-weight:bold; font-size:16px; ">NOVEDADES</div>';


*/
//**************************************************************	
// IFRAMES
//**************************************************************	

//$inicio.= '<iframe id="abeledo" src="http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2" width="100%" height="100px" style="display:none; "  ></iframe>';
//$inicio.= '<iframe id="la_ley" src="http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" width="100%" height="100px" style="display:none; " ></iframe>';	
//$inicio.= '<iframe id="ijeditores" src="http://www.ijeditores.com.ar/index.php?login_auto=1&pHash=607149d775b00c4a66062187c5cad0c3" width="100%" height="1px" style="display:none; "  ></iframe>';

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
$mail->Subject = "BOLETÍN ESPECIAL LABORAL  - ".date("d/m/Y",strtotime($fecha));

/* Prueba con mi correo */

$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "romynext"; // Password 
$mail->From = "aeluani@jus.mendoza.gov.ar"; 
$mail->FromName = "Amira Eluani"; 
$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
//$mail->AddAddress("scarniello@jus.mendoza.gov.ar","Susana Carniello"); 


/* Correo Biblioteca */
/*
$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "libros2015"; // Password 
$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
$mail->FromName = "Biblioteca Martín Zapata"; 
$mail->AddAddress("biblioteca@jus.mendoza.gov.ar","Biblioteca Martín Zapata"); 

*/
//////////////////////////////////////////////////////////////////////////////////////
 
$mail->WordWrap = 50; 
$mail->IsHTML(true);   // Activamos el formato HTML

//*********************************************************
//*  Imagen embebida
//*********************************************************
//$mail->AddEmbeddedImage("http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/editorial.gif", "lupa", "editorial.gif", "base64", "image/gif" );
/*
$mail->AddEmbeddedImage("http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/fondo.gif", "fondos", "fondo.gif", "base64", "image/gif" );
$mail->AddEmbeddedImage("http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/thomson.gif", "inscripciones", "thomson.gif", "base64", "image/gif" );*/
//Fin imagen




$body = $inicio;

$body='<meta charset="UTF-8">
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
<style>
*{padding:0; margin:0; background-color:#FFFFFF; }
body{background-color:#F9F9F9; }
#esBol .encabeza{font-size:22px; font-weight:bold; padding:10px 20px 10px 20px; color:#FF9900; margin:0; background-color:#f8f8f8; border-bottom:0px double #344A5E; }
.item{padding:10px 20px; border-bottom:1px dotted #344A5E; }
.item:last-child{border-bottom:0; }
.linea, .caratula{text-align:justify; }
.caratula{font-size:18px; font-weight:bold; text-align:justify; padding:10px 0; }
.enlace{text-align:right; padding:0px 0px; }
.voces{padding:10px 0; text-align:justify; }
.item div.voces div.sum{margin:10px 0 15px 0; }
.item div.eslink{text-align:right; padding-right:0px; }
a{color:#2980b9;}
a:hover{font-weight:bold; }
</style>
<div id="principal" style="width:90%; margin:5px auto; padding:0 30px;">
<div style="font-size:14px; text-align:center; padding:5px; display:block;">Si no puede ver correctamente este correo haga click <a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/mendoza.php" target="_blank" title="Boletín">aquí</a></div>
<h1 style="padding:10px 20px 0px 20px; display:block; background-color:#34495e; color:#FFFFFF; ">BIBLIOTECA MARTÍN ZAPATA</h1>
<h2 style="padding:5px 20px 10px 20px; display:block; background-color:#34495e; color:#FFFFFF; text-align:right;">BOLETÍN ESPECIAL - MATERIA LABORAL - MENDOZA: 20/12/2019 </h2>
<div id="esBol" style="padding:5px 0px;">
<div class="encabeza">Doctrina: 1 </div>
<div id="43" class="item">
<div class="caratula">La doble indemnización por despido del Decreto 34/2019</div>
<div class="linea"><span class="eti">Autor: </span>Dr. Gómez Orellano, Julio</div>
<div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/textos/dobleinde191220.php" target="_blank" title="Texto">Texto</a></div>
</div>
<div class="encabeza">Fallos: 10 </div><div id="53" class="item"><div class="caratula">Manrique Gabriel Fabian en J: 159224 "Manrique Gabriel Fabian C/ Asociart ART SA P/ Accidente" P/ Recurso Extraordinario Provincial</div><div class="linea">10/12/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces">LEY SOBRE RIESGOS DEL TRABAJO - LEY 9017 COMPLEMENTARIA DE LA LEY SOBRE RIESGOS DEL TRABAJO - CADUCIDAD - PLAZO - INCONSTITUCIONALIDAD - IMPROCEDENCIA</div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7463375201" target="_blank" title="Texto">Texto</a></div></div><div id="50" class="item"><div class="caratula">Pereyra Julio Oscar en Juicio 153274 "Pereyra Julio Oscar C/ Galeno Art S.A. P/ Accidente" P/ Recurso Extraordinario Provincial</div><div class="linea">21/10/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces">INDEMNIZACIÓN - ACCIDENTE DE TRABAJO - INCAPACIDAD LABORAL PERMANENTE - SEGUROS - OBLIGACIONES DE LA ASEGURADORA</div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7258958011" target="_blank" title="Texto">Texto</a></div></div><div id="51" class="item"><div class="caratula">Ochoa, Jose Enrique en Juicio 8911 "Ochoa, Jose Enrique C/ Hierros de Cuyo S.A. S/ Despido" (8911) P/ Recurso Extraordinario Provincial</div><div class="linea">09/09/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces">LEY DE CONTRATO DE TRABAJO - RESPONSABILIDAD SOLIDARIA - GRUPO O CONJUNTO ECONÓMICO - REQUISITOS <div class="text">La figura del grupo o conjunto económico exige una serie de requisitos que superan la simple vinculación entre sujetos. Tan es así que en una sencilla lectura de la norma legal debe tratarse de una o más empresas que se encuentren bajo dirección, control o administración de otras o, de algún modo relacionadas como conjunto económico de carácter permanente y, más importante aún se requiere la existencia de maniobras fraudulentas o conducción temeraria</div></div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7136058586" target="_blank" title="Texto">Texto</a></div></div><div id="45" class="item"><div class="caratula">A.S.V.M. en Juicio 158357 "Sociedad Española De Benefic. y Mutualidad Hospital Español C/ A.S.V.M. P / Exclusión Tutela Sindical" (158357) P/ Recurso Extraordinario Provincial</div><div class="linea">08/11/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces">ACCIÓN DE EXCLUSIÓN DE TUTELA SINDICAL - REPRESENTANTE SINDICAL - VIOLACIÓN DE DEBERES DE CONDUCTA - VIOLENCIA DE GÉNERO - AMPLITUD PROBATORIA - PRESUNCIONES E INDICIOS - TESTIMONIO DE LA VÍCTIMA</div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7375477582" target="_blank" title="Texto">Texto</a></div></div><div id="46" class="item"><div class="caratula">Casa del Maestro y Prevision Social en Juicio 151460 "Quesada Alberto Ernesto C/ Casa del Maestro y Prev. Social P/ Despido" P/ Recurso Extraordinario Provincial</div><div class="linea">21/11/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces"><div class="sum">DESPIDO - INJURIA LABORAL - IMPUTACIÓN DE DELITO PENAL - ESTAFA - CERTIFICADOS MÉDICOS - VALORACIÓN PRUDENCIAL DE LOS JUECES - DISCRECIONALIDAD<div class="text">La configuración de injuria laboral y sus condiciones de gravedad es materia reservada por la ley a la valoración prudencial de los jueces (art. 242 LCT) y en tal virtud adquiere carácter de discrecionalidad que la exime de su posible censura en la instancia extraordinaria", salvo el caso de arbitrariedad manifiesta o en aquellos casos excepcionales de absurdo evidente o violación de las leyes de la prueba. </div></div></div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7421146377" target="_blank" title="Texto">Texto</a></div></div><div id="47" class="item"><div class="caratula">Fuentes Cristian Roberto en J: 155514 "Fuentes Cristian Roberto C/ Establecimientos Vitivinicolas Escorihuela S.A. P/ Despido" P/ Recurso Extraordinario Provincial</div><div class="linea">11/10/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces">DESPIDO - INJURIA LABORAL - PÉRDIDA DE CONFIANZA - CERTIFICADO MÉDICO ADULTERADO</div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7264350129" target="_blank" title="Texto">Texto</a></div></div><div id="48" class="item"><div class="caratula">Depósito Alem S.A. en Juicio 150711 "Pescara Fernando Andrés C/ Depósito Alem S.A. P/ Despido" P/ Recurso Extraordinario Provincial</div><div class="linea">13/11/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces"><div class="sum">DESPIDO - INCUMPLIMIENTOS DE LOS DEBERES DE CONDUCTA - PÉRDIDA DE CONFIANZA <div class="text">La pérdida de confianza es un factor subjetivo que justifica la ruptura de la relación laboral, tal estado debe derivar de hechos objetivos que en sí mismos pueden ser injuriantes y por tanto justificables del despido, toda vez que este hecho objetivo frustra las expectativas que se tenía de esa persona como fiel, leal y confiable. Es decir que no se trata de una causal autónoma de despido, pero si el trabajador incurre en incumplimiento concreto que, teniendo en cuenta el tipo de tareas desempeñadas, genera dudas al empleador respecto a su lealtad y fidelidad en el futuro, podría justificar un despido de este tipo; debiendo el empleador probar fehacientemente el hecho desleal y sus alcances, no bastando las meras conjeturas. </div></div></div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7365219558" target="_blank" title="Texto">Texto</a></div></div><div id="49" class="item"><div class="caratula">Manzano Silvana en Juicio: 155845 Manzano Silvana Maria C/ Barbani Mercedes Flora Y Ot. P/ Despido (155845) P/ Recurso Extraordinario Provincial</div><div class="linea">12/11/2019</div><div class="linea">Suprema Corte, Sala Segunda, Mendoza</div><div class="voces"><div class="sum">DESPIDO - SOLIDARIDAD LABORAL - EXTENSIÓN DE RESPONSABILIDAD - EMPRESAS INTEGRADAS EN FORMA INSEPARABLE <div class="text">No se extiende la responsabilidad a la empresa principal cuando obtuvo un simple beneficio "indirecto", claramente ajeno a la actividad específica del cedente. </div></div></div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7389403229" target="_blank" title="Texto">Texto</a></div></div><div id="52" class="item"><div class="caratula">Pizarro Hector Domingo C/ Provincia A.R.T. S.A. P/ Accidente</div><div class="linea">22/11/2019</div><div class="linea">2° Cámara del Trabajo, Mendoza</div><div class="voces">ACCIDENTE DE TRABAJO - EMPLEADO PÚBLICO - COMISIONES MÉDICAS - CAMBIOS EN EL SISTEMA LEGAL - INDEMNIZACIONES SITÉMICAS Y EXTRASISTÉMICAS - A. R. T. <div class="sum">1. Aún frente al dictado de la Ley 27348 que ordena que previamente a cualquier juicio los trabajadores concurran a ser evaluados por la Comisión Médica, pudiendo luego los jueces revisar lo que resuelva esta última, hay en estos casos (anteriores al dictado de la nueva Ley) razones de justicia que impiden que el Tribunal envíe la causa a la Comisión Médica. Nuestra Corte Nacional ha considerado que los cambios del sistema legal, que sean posteriores a que inicie un juicio, no pueden perjudicar a los demandantes obligándolos a retroceder hacia etapas ya superadas (CSJN - "TELLEZ, María c. BAGALA S.A."), o bien obligándolos a iniciar nuevos trámites o procesos (CSJN - "CERIGLIANO, Carlos c. GOBIERNO DE C.A.B.A. U. Poliv. de Inspecciones"), demorándose eternamente la percepción de un crédito alimentario.</div> <div class="sum">2. La Declaración Universal de Derechos del Hombre, 1945, consigna, entre otras: "Art. 23....2. Toda persona que trabaja tiene derecho a una remuneración equitativa y satisfactoria, que le asegure, así como a su familia, una existencia conforme a la dignidad humana y que será completada, en caso necesario, por cualesquiera otros medios de protección social...", completada por el art. 25 que reza el derecho a: "los seguros en caso de desempleo, enfermedad, in-validez, viudez, vejez y otros casos de pérdida de sus medios de subsistencia por circunstancias independientes de su voluntad". En la "pérdida de los medios" de subsistencia y dignidad está la raíz que obliga a dar vigencia del seguro, antes que en consideraciones algo gastadas derivadas del derecho de daños. Para nuestro derecho interno resulta vigente el deber de nuestro país de cumplir con el C. 102 (Ley 26.678), íntegramente, conforme las competencias del art. 75 inc. 22 C.N..</div> <div class="sum">3. La opción excluyente de la Ley 26.773 (art. 4°) refiere a la relación entre indemnizaciones sistémicas y extrasistémicas, y no al reclamo judicial de aquéllas. Lo que sí deja claro la ley es que no serán "acumulables" (demandas sistémicas con extrasistémicas), como venía haciendo la jurisprudencia sobre todo a partir de los fallos de la Corte Suprema: "Aquino" 21/09/04, "Cura" 14/06/05 y "Llosco" 12/06/07. Mientras en los casos de "opción" la ART estaba obligada a depositar contra la sentencia civil el monto "sistémico", en los casos de doble vía sistémica, como el de marras, lo único que debe verificar el Tribunal es la incidencia que puede tener en la acción judicial la resolución administrativa.</div> <div class="sum">4. Poniendo el foco adecuadamente, no en el contrato que liga a la empresa con la aseguradora sino en la circunstancia de vulnerabilidad que genera el derecho del trabajador a ser asistido, lo esencial es que se afirma una doble vía equivalente de adquisición de derechos: por un lado, la administrativa. Las Comisiones Médicas proveen una decisión médica cuyo propósito es activar el sistema en aras a beneficiar a las víctimas de siniestros laborales, obtenido dictamen favorable al trabajador, la A.R.T. está obligada a satisfacer de manera prácticamente inmediata las prestaciones.</div> <div class="sum">5. Si el trabajador reclama el cumplimiento del derecho adquirido administrativamente por resolución de la Comisión Médica Jurisdiccional, una sentencia congruente debiera pronunciarse sobre esa resolución. En cambio, si pretende revisar lo resuelto, el juez deberá abocarse al alcance de la resolución o bien tenerlo como una pericia previa, sujeta a nueva pericia.</div></div><div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7396382691" target="_blank" title="Texto">Texto</a></div></div>
<div id="44" class="item">
<div class="caratula">Rivera Arturo Hilario C/ Interaccion A.R.T. P/ Enfermedad Accidente</div>
<div class="linea">16/12/2019</div>
<div class="linea">2° Cámara del Trabajo, Mendoza</div>
<div class="voces">ASEGURADORA DE RIESGOS DEL TRABAJO - ART - FONDO DE RESERVA - SUSPENSIÓN DEL CURSO DE LOS INTERESES
<div class="sum">1. Debe rechazarse la pretensión de la administradora del Fondo de Reserva de la Ley de Riesgos del Trabajo (art. 34, Ley 24.557), dirigida a que se limite el curso de los intereses por aplicación de la suspensión prevista en el art. 129 de la Ley 24.522.</div><div class="sum">2. El Fondo de Reserva no debe abonar intereses por su propia mora, sino por la mora de la causante (Interacción ART) en el cumplimiento de la obligación, sobre todo si, como en el caso, el interés se fija no sólo teniendo en consideración la demora sino también la pérdida de valor adquisitivo que ella produce.</div><div class="sum">3. Nada tiene que ver la suspensión del curso de intereses, prevista por el art. 129 de la Ley 24.522, que se da en el seno de la liquidación de una compañía aseguradora; con la suerte de las prestaciones (dinerarias y en especie) que se encuentran pendientes o en pie, ya que en esos casos no se carga al patrimonio de la aseguradora de riesgos de trabajo liquidada sino al Fondo de Reserva del art. 34 LRT, que no es de su patrimonio ni tampoco del resto de las aseguradoras, sino un patrimonio separado de ellas.</div><div class="sum">4. No integran la masa de bienes relictos los bienes correspondientes a la reserva legal, ni mucho menos los bienes correspondientes al fondo de reserva aportados por la aseguradora en virtud de la Ley; conforme al art. 26.6 Ley 24.557 cuando dice: "los bienes destinados a respaldar las reservas de la ART no podrán ser afectados a obligaciones distintas a las derivadas de esta ley, ni aún en caso de liquidación de la entidad. En este último caso, los bienes serán transferidos al Fondo de Reserva de la LRT". </div><div class="sum">5. Debe rechazarse la pretensión de la administradora del Fondo de Reserva de la Ley de Riesgos del Trabajo (art. 34 Ley 24.557) dirigida a que se aplique el art. 1 del Decreto 1022/17, a fin de que se excluyan las costas y gastos casuísticos de la responsabilidad del Fondo de Reserva, si la primera manifestación invalidante ocurrió con anterioridad al dictado de la nueva regla legal.</div><div class="sum">6. Siguiendo la postura seguida por la Corte (en pleno) en "NAVARRO, Juan c. LA SEGUNDA ART S.A." y por la Corte Nacional en "ESPOSITO, Dardo c. PROVINCIA ART S.A.", el derecho que rige la obligación (y por tanto, sus accesorias legales) debe ser el vigente al momento del hecho, en este caso el momento de determinación de la enfermedad. </div><div class="sum">7. El art. 1 del Decreto 1022/17 no trata de reglas procesales - en esencia de legislación local - sino del alcance de la obligación del Fondo de Reserva, es decir un tema de legitimación pasiva en relación a la obligación principal.</div>
</div>
<div class="linea eslink"><a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7412195175" target="_blank" title="Texto">Texto</a></div>
</div>
</div><!--esBol-->
</div><!--principal-->';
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

function bJurisp($db,$fecha){
	$mza = 0;
	$cantF = 0; $en=""; $fa="";
	$cF = 0 ; $filaE = "";
	$cMO = 0; $filasMO = "";
	$cMJ = 0; $filasMJ = "";
	$cME = 0; $filasME = "";
	$sql = "SELECT id_fallo, numero, caratula, origen, voces, editorial, enlace ";
	$sql.= "FROM bol_fallo WHERE fecha = '".$fecha."' ";	
	$sql.= "ORDER BY id_fallo ";
	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cantF = $res->RecordCount();	//echo $cantF; exit;
	if($cantF > 0){
		while(!$res->EOF){
			$fila = '<div style="padding:10px 10px 20px 10px; margin:0 0 10px 0; border-bottom:1px dotted #000000; text-align:justify; ">';			
			$id = $res->fields['id_fallo']; settype($id, "integer");						
			$voces = $res->fields['voces']; 
			//$voces = strtolower($voces); 
			$fila.= trim($voces);
			$numero = $res->fields['numero']; 
			$caratula = $res->fields['caratula'];  $caratula= strtolower($caratula);
			$fila.= '<br><label style="font-size:11px; color:#999999; ">Expte.:</label> <span style="font-size:14px; font-weight:normal; ">'.$numero.' '.ucwords($caratula).'</span>';
			$origen = $res->fields['origen'];
			$editorial = $res->fields['editorial']; //echo "editorial: ".$editorial;
			$enlace = $res->fields['enlace'];
			
			if($enlace!=""){$en = '<br><a href="'.$enlace.'" target="_blank" style="font-size:85%">'.$enlace.'</a>'; }
			else{$en = '<br><a href="http:/www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id='.$id.'" target="_blank" style="font-size:85%">Texto Completo</a>'; }
						
			switch(strtoupper($editorial)){
				case "MO": 
					$cMO++;
					$fila.= '<br><label style="font-size:11px; color:#999999; ">Origen:</label> <span style="font-size:14px; font-weight:normal; ">'.$origen.' <span style="color:#3D6891; font-size:11px; font-weight:bold;"> - Fallo y Sumario/s Proporcionados por el Tribunal de Origen</span>';
					$fila.= $en.'</div>';
					$filasMO.= $fila;
				break;
				case "MJ": 
					$cMJ++;
					$fila.= '<br><label style="font-size:11px; color:#999999; ">Origen:</label> <span style="font-size:14px; font-weight:normal; ">'.$origen.' <span style="color:#3D6891; font-size:11px; font-weight:bold;"> - Proporcionado por la Oficina de Jurisprudencia</span>';
					$fila.= $en.'</div>';
					$filasMJ.= $fila;
				break;
				case "ME": 
					$cME++;
					$fila.= '<br><label style="font-size:11px; color:#999999; ">Origen:</label> <span style="font-size:14px; font-weight:normal; ">'.$origen.' </span><span style="color:#7e7220; font-size:11px; font-weight:bold;"> - Publicado por la Editorial Citada</span>';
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
				$fila.= '<br><label style="font-size:11px; color:#999999; ">Origen:</label> <span style="font-size:14px; font-weight:normal; ">'.$origen.' </span>';
				$fila.= '<br><label style="font-size:11px; color:#999999; ">Editorial:</label> <span style="font-size:14px; font-weight:normal; ">'.$e.'</span>';
				if($enlace!=""){$fila.= '<br><a href="'.$enlace.'" target="_blank" style="font-size:85%">'.substr($enlace,7,50).'...</a>'; }
				else{				
					$fila.= '<br><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id='.$id.'" target="_blank" style="font-size:85%">Texto Completo</a>';
				}
				$fila.= '</div>';
				$filasE.= $fila;	
			}
			$res->MoveNext();
		}//end while (!$result->EOF)
		
		$mza = $cMO + $cMJ + $cME; 
		if($mza>0){
			$fa = '<br><div style="color:#243D55; font-size:15px; font-weight:bold; text-decoration:underline ">FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA: '. $mza.'</div>'; //echo $fa; exit;
			if($cMO>0){
				$fa.= '<br><div style="font-size:13px; font-weight:bold;">Fallos de Mendoza Proporcionados por los Tribunales de Origen: '.$cMO.'</div><br>';
				$fa.= $filasMO;
			}
			if($cMJ>0){
				$fa.= '<div style="font-size:13px; font-weight:bold;">Fallos de Mendoza Proporcionados por Oficina de Jurisprudencia: '.$cMJ.'</div><br>';
				$fa.= $filasMJ;
			}
			if($cME>0){
				$fa.= '<div style="font-size:13px; font-weight:bold;">Fallos de Mendoza Publicados por Editoriales: '.$cME.'</div><br>';
				$fa.= $filasME;
			}
		}//($mza>0)
		if($cE>0){			
			$fa.= '<br><div style="color:#243D55; font-size:15px; font-weight:bold; text-decoration:underline;">FALLOS PUBLICADOS POR EDITORIALES: '. $cE.'</div><br>'; 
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
			$fila = '<div style="padding:10px 10px 20px 10px; margin:0 0 10px 0; border-bottom:1px dotted #000000; text-align:justify; ">';			
			$id = $res->fields['id_doctrina']; settype($id, "integer");						
			$titulo = $res->fields['titulo']; 
			$titulo = strtolower($titulo); 
			$fila.= '<b>'.strtoupper($titulo).'</b>';
			$autor = $res->fields['autor'];  
			$autor = strtolower($autor);
			$fila.= '<br><label style="font-size:11px; color:#999999; ">Autor:</label> <span style="font-size:14px; font-weight:normal; ">'.ucwords($autor).'</span>';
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
			$fila.= '<br><label style="font-size:11px; color:#999999; ">Editorial:</label> <span style="font-size:14px; font-weight:normal; ">'.$e.'</span>';
			$enlace =  $res->fields['enlace'];
			if($enlace!=""){$fila.= '<br><a href="'.$enlace.'" target="_blank" style="font-size:85%">'.substr($enlace,7,50).'...</a>'; }
			else{				
				$fila.= '<br><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/doctrina.php?id='.$id.'" target="_blank" style="font-size:85%">Texto Completo</a>';
			}
			$fila.= '</div>';
			$filasD.= $fila;			
			$res->MoveNext();
		}//end while (!$result->EOF)
	}else{ $filasD = ' - '; }
	return $filasD."@@".$cantD;
}

?> 