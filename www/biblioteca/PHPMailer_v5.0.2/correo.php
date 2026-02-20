<?php
/*include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("basicas.php");*/

require("class.phpmailer.php");
/*
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
*/
?>
<?php
//$fecha = $_GET[fecha]; //echo "fecha: ".$fecha."<br>";
//$funcion = $_GET[funcion];
$fecha = "24/08/2009";
$funcion = "vaMail";

if($funcion=="vaMail"){
	$fec = $fecha;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];	
	
	$mail = new PHPMailer();
/*	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//$mail = new PHPMailer();
	//Consultar Doctrina
	
	$queryD = "SELECT doc_titulo, doc_autor, doc_fuente, doc_fecha FROM bol_doctrinas WHERE doc_fecha = '".$fecha."'";	
//	echo $queryD; exit;
	$resultD = $db->Execute($queryD) or die("ERROR en:  $query." . $db->ErrorMsg());
	if($resultD->RecordCount()==0){//echo "0";		
	}else{//$rDoctrina->RecordCount()=0
		if($resultD->RecordCount()>0){
			while (!$resultD->EOF){
				$titulo = $resultD->fields['doc_titulo'];				
				//$titulo = strip_tags($titulo,'<p><br></p><b></b>');
				//$titulo = ereg_replace("\'", "", $titulo); 
				//$titulo = ereg_replace("\"", "", $titulo); 
				$titulo = "<li><b>".strtoupper($titulo)."</b><br>";
				
				$autor = $resultD->fields['doc_autor'];
				$autor = strtolower($autor);
				$autor = '<span style="color:#666666; font-weight:bold;" >-Por: '.ucwords($autor).'</span><br>';
				$fuente = $resultD->fields['doc_fuente']; //echo $fuente; exit;
				$fuente = '<span style="color:#999999;" >-Fuente: '.$fuente.'</span></li><br>';
				
				$mostrar .= $titulo.$autor.$fuente;
				$resultD->MoveNext();
			}//end while (!$resultD->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			$doctrina = '<span style="font-size:medium; font-weight:bold; text-decoration:underline;" >';
			$doctrina.= "<hr><br><b><u>DOCTRINA</u></b></span><br>".$inicio.$mostrar.$fin;
		}else{//$resultD->RecordCount()>0
		}//$resultD->RecordCount()>0
	}//$resultD->RecordCount()=0	
	//echo $doctrina; exit;
	
	//Consultar Fallos
	$mostrar="";
	$queryF = "SELECT voces, numero, caratula, origen, fuente ";
	$queryF.= "FROM bol_fallos WHERE fecha = '".$fecha."'";
	$resultF = $db->Execute($queryF) or die("ERROR en:  $query." . $db->ErrorMsg());
	if($resultF->RecordCount()==0){//echo "0";		
	}else{ //$resultF->RecordCount()=0
		if($resultF->RecordCount()>0){
			while (!$resultF->EOF){
				//$id = $result->fields['id_fallo'];
				$voces = $resultF->fields['voces'];
				$voces ='<b>'.$voces.'</b>';
				$numero = $resultF->fields['numero'];				
				if($numero!=""){
					$numero = strtolower($numero);
					$numero = ucwords($numero);
					$numero = $numero." - ";
				}
				$caratula = $resultF->fields['caratula'];
				$caratula = strtoupper($caratula);
				$origen = $resultF->fields['origen'];				
				$fuente = $resultF->fields['fuente'];				
				$mostrar .= '<li>'.$voces.'<br>- '.$numero.$caratula."<br>- ".$origen."<br>- ".$fuente."</li><br><br>";
				//echo $mostrar;
				$resultF->MoveNext();
			}//end while (!$result->EOF)
			$fallos = '<span style="font-size:medium; font-weight:bold; text-decoration:underline;" > ';
			$fallos.= "<hr><br><b><u>FALLOS</u></b></span><br><br><ul>".$mostrar."</ul>";
		}else{//$resultF->RecordCount()>0
		}//$resultF->RecordCount()>0
	}//$resultF->RecordCount()=0
	//echo $fallos; exit;
*/
$doctrina = "nextval('configuracion_id_configuracion_seq'::regclass)";
$fallos = "FALLOS"; 

	if($doctrina!="" OR $fallos!=""){
		//FORMATO del Mail: HTML
		$mail = new PHPMailer();
$mail->From = "biblioteca@jus.mendoza.gov.ar";
$mail->FromName = "Biblioteca";
$mail->AddAddress("aeluani@gmail.com", "Ro"); //destino
$mail->AddCC("aeluani@jus.mendoza.gov.ar", "Ro"); 
$mail->AddBCC("roeluani@gmail.com", "Ro"); 
//$mail->AddAddress("aeluani@jus.mendoza.gov.ar", "Amira Eluani"); //destino
//$mail->AddAddress("biblioteca@jus.mendoza.gov.ar");  // El nombre es opcional
$mail->WordWrap = 50;
$mail->IsHTML(true);   // Activamos el formato HTML

		
		//IMAGEN EMBEBIDA		
		$mail->AddEmbeddedImage("../images/logo.gif", "logo", "logo.gif", "base64", "image/gif" );
		//PROPIEDADES del Mensaje
		
		$mail->Subject = "ULTIMA FECHA - ".$fec;
		
		$encabezado = '<html><head>';
		$encabezado.= '<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />';
		$estilo = '<style type="text/css">';
		$estilo.='<body{padding:0; margin:0; font:76% tahoma, verdana, sans-serif; ';
		$estilo.= 'font-family:Verdana, Arial, Helvetica, sans-serif; color:#303030; '; 
		$estilo.= 'z-index:1; }';
		$estilo.= '#container{width:50%; padding:0px 0px 5px 0px; background:#ffffff; text-align:center; }';
		//$estilo.= '#container{width:730px; padding:0px 20px 5px 20px; background:#ffffff;}';
		$estilo.= '.arriba{height:auto; vertical-align:middle; color:#000000; text-align:center; width:90%;}';
		$estilo.= '.diaIzq{width:46%; text-align:justify; font-size:80%; padding:1% 2% 1% 2%;';
		$estilo.= 'margin:0; float:left; }';
		$estilo.= '.diaDer{width:46%; text-align:justify; font-size:80%; padding:1% 2% 1% 2%;';
		$estilo.= '.margin:0; float:right; }';
		$estilo.= '#footer{clear:both; background:#fafafa; color:#808080; font-size:0.9em;';
		$estilo.= 'padding:4px 0 4px 0; border-top:1px solid #d0d0d0; border-bottom:1px solid #d0d0d0;';
		$estilo.= 'text-align:center; }';
		$encabezado.= $estilo."</head>";
		$cuerpo = '<body><div id="container">';
		$cuerpo.= '<div class="arriba"; style="text-align:center;" ><br><img src="cid:logo" alt="Logo" width="664" height="155"></div>';
		$cuerpo.= '<div id="esDiario">';
		$cuerpo.= '<div id="nota" align="center" style=" text-align:center; width:100%; "><br>';
		$cuerpo.= '<a href="http://www.jus.mendoza.gov.ar/documental/biblioteca/boletines/index.php?ff=';
		$cuerpo.= $fecha;
		$cuerpo.= '" target="_blank" ><span style="font-weight:bold; font-size:20px; ">TEXTOS COMPLETOS</span></a></div>';
		$cuerpo.= '<div id="sonDoctrinas"; style="padding:10px 10px 0px 20px;">'.$doctrina.'</div>';
		$cuerpo.= '<div id="sonFallos"; style="padding:10px 10px 0px 20px;">'.$fallos.'</div>';
		//$cuerpo.= '<div id="nota">';
		//$cuerpo.= '<a href="http://desarrollo/documental/biblioteca/boletines/index.php?ff=';
		//$cuerpo.= $fecha;
		//$cuerpo.= '" target="_blank" >Textos Completos</a></div>';
		$cuerpo.= '</div>';
		$cuerpo.= '<div id="footer" style="background:#38A2FE; color:#000000; font-size:0.7em; padding:0 0 4px 0; border-top:1px solid #d0d0d0; border-bottom:1px solid #d0d0d0; text-align:center;"><b>Biblioteca Martín Zapata</b></div>';
		$cuerpo.= '</div></body></html>';
		$correo = $encabezado.$cuerpo;
		$mail->Body = $correo;
		//ENVIAR
		if($mail->Send()){echo 1;}
		else{echo 0;}
	}else{//($doctrina!="" OR $fallos!="")
		echo "-1"; 		
	}//($doctrina!="" OR $fallos!="")
}

?>
