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
//$fecha = '20200207';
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
$inicio.= '<a name="anclaD" id="anclaD"></a>';
$inicio.= '<div id="tDoctrina" style="background-color:#F9F9F9; margin:30px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #E3E3E3; border-left:10px solid #672747; font-weight:bold; font-size:16px; ">DOCTRINA - Registros: '.$docR[1].'</div>';
$inicio.= $docR[0];
$inicio.= '<div id="esDoctrina" style="margin:15px 5px 30px 5px; padding:5px 5px 5px 15px; ">';


$inicio.= '</div>'; //esDoctrina
//Fin Doctrina


//**************************************************************
//JURISPRUDENCIA
//**************************************************************	
$inicio.='<a name="anclaJ" id="anclaJ"></a>
<div id="tJurisprudencia" style="background-color:#F9F9F9; margin:15px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #BBBBBB; border-left:10px solid #672747; font-weight:bold; font-size:16px;  ">JURISPRUDENCIA - Registros: '.$jurR[1].'</div>';
$inicio.= '<div id="esJurisprudencia" style="margin:15px 5px 30px 5px; padding:5px 5px 5px 15px; ">';
$inicio.= $jurR[0];
$inicio.= '</div>'; //esJurisprudencia
//Fin Jurisprudencia

	
//**************************************************************	
// PUBLICACIONES DIGITALES
//**************************************************************	
$inicio.= '<a name="anclaP" id="anclaP"></a>
<div id="tPublica"  style="background-color:#F9F9F9; margin:30px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #BBBBBB; border-left:10px solid #672747; font-weight:bold; font-size:16px; ">PUBLICACIONES DIGITALES</div>';
$inicio.= '<div id="esPublica" style="margin:15px 5px 30px 5px; padding:5px 5px 5px 15px; ">
	<div style="padding:10px 10px 20px 10px; margin:0 0 10px 0; border-bottom:1px dotted #000000;  ">
	<b>Digesto Penal Argentino</b>
- Estructurado en orden cronológico por el Dr. Ar&iacute;stides Ag&uuml;ero - <a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/digesto%20penal.htm" title="Digesto" target="_blank" style="color:#3D6891;">Acceder</a>
<br><br>
	<b>Faltas y Contravenciones</b>
- Jurisprudencia Recopolida por el Dr. Ar&iacute;stides Ag&uuml;ero - <a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/FALTAS%20Y%20CONTRAVENCIONES.htm" title="Faltas" target="_blank" style="color:#3D6891;">Acceder</a>	</div>
</div>';//<!--esPublica-->

//**************************************************************	
// ENLACES
//**************************************************************	
$inicio.= '<a name="anclaE" id="anclaE"></a>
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
	

//**************************************************************	
// NOVEDADES
//**************************************************************	

$inicio.= '<a name="anclaN" id="anclaN"></a>
<div id="tNovedades" style="background-color:#F9F9F9; margin:30px 5px 10px 5px; padding:5px 5px 5px 15px; border:1px solid #BBBBBB; border-left:10px solid #672747; font-weight:bold; font-size:16px; ">NOVEDADES</div>';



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
$mail->Subject = "BOLETÍN DIARIO - ".date("d/m/Y",strtotime($fecha));

/* Prueba con mi correo */
/*
$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "romynext"; // Password 
$mail->From = "aeluani@jus.mendoza.gov.ar"; 
$mail->FromName = "Amira Eluani"; 
$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
//$mail->AddAddress("scarniello@jus.mendoza.gov.ar","Susana Carniello"); 
*/

/* Correo Biblioteca */
$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
$mail->Password = "libros2015"; // Password 
$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
$mail->FromName = "Biblioteca Martín Zapata"; 
$mail->AddAddress("biblioteca@jus.mendoza.gov.ar","Biblioteca Martín Zapata"); 


//////////////////////////////////////////////////////////////////////////////////////
 
$mail->WordWrap = 50; 
$mail->IsHTML(true);   // Activamos el formato HTML

//*********************************************************
//*  Imagen embebida
//*********************************************************
//$mail->AddEmbeddedImage("http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/editorial.gif", "lupa", "editorial.gif", "base64", "image/gif" );

$mail->AddEmbeddedImage("http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/fondo.gif", "fondos", "fondo.gif", "base64", "image/gif" );
$mail->AddEmbeddedImage("http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/images/thomson.gif", "inscripciones", "thomson.gif", "base64", "image/gif" );
//Fin imagen




$body = $inicio;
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