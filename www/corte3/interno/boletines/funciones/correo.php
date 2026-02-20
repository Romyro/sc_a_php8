<?php 
//include("basicas.php"); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
require("class.phpmailer.php");
header("Cache-Control: no-store, no-cache, must-revalidate"); 
//header("Content-Type: text/html; charset=iso-8859-1");
?>
<?php
//Archivo Clase para crear una instancia de la clase


?>
<?php
echo "hola";
/*foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	echo $clave." = ".$valor."\n";
}*/
?>
<?php
/*
if($funcion=="vaMail"){
echo "entro";
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];	
	$mail = new PHPMailer();
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$mail = new PHPMailer();
	//Consultar Doctrina
	$queryD = "SELECT doc_titulo, doc_autor, doc_fecha FROM bol_doctrinas WHERE doc_fecha = '".$fecha."'";	
	echo $queryD; exit;
	$resultD = $db->Execute($queryD) or die("ERROR en:  $query." . $db->ErrorMsg());
	if($resultD->RecordCount()==0){//echo "0";		
	}else{//$rDoctrina->RecordCount()=0
		if($resultD->RecordCount()>0){
			while (!$resultD->EOF){
				$titulo = $resultD->fields['doc_titulo'];				
				$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
				$autor = $resultD->fields['doc_autor'];
				$autor = strtolower($autor);
				$autor = "<span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
				$fuente = $resultD->fields['doc_fuente'];
				$fuente = "<span style='color:#999999;' >-Fuente: ".$fuente."</span></li><br>";
				
				$mostrar .= $titulo.$autor.$fuente;
				$resultD->MoveNext();
			}//end while (!$resultD->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			$doctrina = "<span style='font-size:medium; font-weight:bold; text-decoration:underline;' >";
			$doctrina.= "DOCTRINA<br></span>".$inicio.$mostrar.$fin;
		}else{//$resultD->RecordCount()>0
		}//$resultD->RecordCount()>0
	}//$resultD->RecordCount()=0	
	//echo $doctrina; exit;
	//Consultar Fallos
	$queryF = "SELECT voces, numero, caratula, origen, fuente ";
	$queryF.= "FROM bol_fallos WHERE fecha = '".$fecha."'";
	$resultF = $db->Execute($queryF) or die("ERROR en:  $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){//echo "0";		
	}else{//$resultF->RecordCount()=0
		if($resultF->RecordCount()>0){
			while (!$result->EOF){
				//$id = $result->fields['id_fallo'];
				$voces = $resultF->fields['voces'];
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
				$mostrar .= $voces."<br>".$numero.$caratula."<br>".$origen."<br>".$fuente."<br><br><br>";
				$result->MoveNext();
			}//end while (!$result->EOF)
			$fallos = "<span style='font-size:medium; font-weight:bold; text-decoration:underline;' > ";
			$fallos.= "FALLOS<br><br></span>".$mostrar;
		}else{//$resultF->RecordCount()>0
		}//$resultF->RecordCount()>0
	}//$resultF->RecordCount()=0
	
	if($doctrina!="" OR $fallos!=""){
		//FORMATO del Mail: HTML
		$mail->IsHTML(true);
		//IMAGEN EMBEBIDA
		//$imagen = "../images/logo.gif";
		$mail->AddEmbeddedImage("../images/logo.gif", "logo", "logo.gif", "base64", "image/gif" );
		//PROPIEDADES del Mensaje
		$mail->Host = "localhost";
		$mail->From = "aeluani@jus.mendoza.gov.ar";
		$mail->FromName = "Biblioteca";
		$mail->Subject = "BOLETIN DIARIO";
		$mail->AddAddress("aeluani@mail.jus.mendoza.gov.ar","Romy");
		//CUERPO del Mensaje		
		$encabezado = '<html><head>';
		$encabezado.= '<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />';
		$estilo = '<style type="text/css">';
		$estilo.= 'body{padding:0; margin:0; font:76% tahoma, verdana, sans-serif; ';
		$estilo.= 'font-family:Verdana, Arial, Helvetica, sans-serif; color:#303030; '; 
		$estilo.= 'z-index:1; }';
		$estilo.= '#container{width:730px; padding:0px 20px 5px 20px; background:#ffffff;}';
		$estilo.= '#container{width:730px; padding:0px 20px 5px 20px; background:#ffffff;}';
		$estilo.= '.arriba{height:auto; vertical-align:middle; color:#000000; text-align:center; }';
		$estilo.= '.diaIzq{width:46%; text-align:justify; font-size:80%; padding:1% 2% 1% 2%;';
		$estilo.= 'margin:0; float:left; }';
		$estilo.= '.diaDer{width:46%; text-align:justify; font-size:80%; padding:1% 2% 1% 2%;';
		$estilo.= '.margin:0; float:right; }';
		$estilo.= '#footer{clear:both; background:#fafafa; color:#808080; font-size:0.9em;';
		$estilo.= 'padding:4px 0 4px 0; border-top:1px solid #d0d0d0; border-bottom:1px solid #d0d0d0;';
		$estilo.= 'text-align:center; }';
		$encabezado.= $estilo."</head>";
		$cuerpo = '<body><div id="container">';
		$cuerpo.= '<div class="arriba"><br><img src="cid:logo" alt="Logo" width="664" height="155"></div><hr>';
		$cuerpo.= '<div id="esDiario">';
		$cuerpo.= '<div id="sonDoctrinas" class="diaIzq">'.$doctrina.'</div>';
		$cuerpo.= '<div id="sonFallos" class="diaDer">'.$fallos.'</div>';
		$cuerpo.= '</div><br>';
		$cuerpo.= '<div id="footer">Biblioteca Martín Zapata</div>';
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
/*
'
	
		<!--ENCABEZADO-->			
		
		<!--FIN ENCABEZADO-->';
$body.= '
		
	;




$mail->Body = $body;
//ENVIAR
if($mail->Send()){echo 1;}
else{echo 0;}


?>
*/
