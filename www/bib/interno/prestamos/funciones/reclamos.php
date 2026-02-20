<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('funciones.php');
include('mov_reg.php');
require('class.phpmailer.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
}  //exit;
?>

<?php

if($funcion=="reclamos"){
	// $idP $idC $hoy $metodo , $accion
	$salida = "";
	$h = date("d/m/Y",time());
	$h2 = implode('', array_reverse(explode('/', $h)));
	
	if($accion == "porMail"){
		$sql = "SELECT p.id_prestamo, p.id_usuario, p.fecha AS fecp, p.inventario, p.prevista, p.ra, p.ip AS ipp, 
				p.vence, p.alta AS altap, p.areclamar, 
				c.*,
				u.autor, u.titulo, u.tomo, u.revista, u.ubicacion, u.repetido, u.relaciona_a AS relaciona
				FROM uni_prestamos AS p 
				LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
				LEFT JOIN unidades AS u ON p.inventario = u.inventario 
				WHERE u.pagina LIKE '0' 
				AND p.id_usuario LIKE '".$idC."' ";
		$sql.= "AND p.vence <= '".$h2."' 
				AND (p.areclamar <> '".$h2."' OR p.areclamar IS NULL)  
				ORDER BY p.inventario ASC "; //echo $sql."<br>"; //exit;
	} // $accion == "porMail"
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	if($can > 0){$salida = sonRegistros($db,$res,$can,$accion); } // $can > 0	
	echo utf8_encode($salida);	
}

if($funcion == "armarMail"){
	// $idC, $inv_idP, $apenomC, $destinatario, $cuerpo, $canU // unidades reclamadas
	//echo $cuerpo; exit;
	
	$rtramito = $_COOKIE['Bib']['uname'];
	
	$host = 'mail.jus.mendoza.gov.ar';
	$subject = 'Aviso de Vencimiento';
	
	
	$medirijo = '<p>Estimado/a: <b>'.$apenomC.'</b></p>';
	$medirijo.= '<p>Tengo el agrado de dirigirme a Ud. a fin de solicitarle la devoluci&#243;n ';
	$medirijo.= 'de los ejemplares detallados a continuaci&#243;n.</p>'; 
	$medirijo.= '<p>Unidades '.$canU.'</p>'; 
	$medirijo.= '<p>&nbsp;</p>';
	$medirijo = utf8_encode($medirijo);
	
	
	$alta = date('Ymd');
	$ipe = ""; // inventrio, id_prestamo, enviado
	$enviado = $canEnviado = 0;
	$cantR = 0;
	$pos = strpos($inv_idP,"#");
	$IPr = array();				
	if($pos !== false){$IPr = explode("#",$inv_idP); }
	else{array_push($IPr,$inv_idP); }
	
	for($i=0; $i < count($IPr); $i++){
		$A = explode("_",$IPr[$i]); // $A auxiliar
		$inv = $A[0];
		$idP = $A[1];
		// Verificar por las dudas 
		$sql = "SELECT p.id_prestamo FROM uni_prestamos AS p 
				WHERE p.id_prestamo LIKE '".$idP."' 
				AND p.inventario LIKE '".$inv."' 
				AND p.id_usuario LIKE '".$idC."' ";
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		if($can==1){$cantR++; }
	} // for
	
	if($cantR == count($IPr)){				
		$mail = new PHPMailer();
		$mail->IsSMTP(); // iniciar validación por SMTP: 
		$mail->SMTPAuth = true; // True para que verifique autentificación de la cuenta 
		$mail->Host = $host; 
		$mail->Subject = $subject;

		// Prueba con mi correo como destinatario		
	/*	
		$mail->Username = "aeluani@jus.mendoza.gov.ar"; // Cuenta de e-mail 
		$mail->Password = "Romynext5"; // Password 
		$mail->From = "aeluani@jus.mendoza.gov.ar"; 
		$mail->FromName = "Amira Eluani"; 
		$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
		//$mail->AddAddress("scarniello@jus.mendoza.gov.ar","Susana Carniello"); 
	
	*/
		$mail->Username = "biblioteca@jus.mendoza.gov.ar"; // Cuenta de e-mail 
		$mail->Password = "Libros2015"; // Password 
		$mail->From = "biblioteca@jus.mendoza.gov.ar"; 
		$mail->FromName = "Biblioteca Mar�n Zapata"; 
		//$mail->AddAddress("biblioteca@jus.mendoza.gov.ar","Biblioteca"); 
		//$mail->AddAddress("aeluani@jus.mendoza.gov.ar","Amira Eluani"); 
			$mail->AddAddress($destinatario,$apenomC); 

//////////////////////////////////////////////////////////////////////////////////////
 
		$mail->WordWrap = 50; 
		$mail->IsHTML(true);   // Activar formato HTML
		
		$body = '<html><head>';
		$body.= '<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">';
		//$body.= '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';
		//$body.= '<title>BOLET&Iacute;N DIARIO</title>';
		$body.= '<style>';
		$body.= 'p {padding:1px 20px 1px 30px; border-bottom:1px solid #CAD8E9; text-align: justify; } ';
		$body.= 'div {width: 99%; margin: 0px auto;  }';
		$body.= '</style>';
		$body.= '</head>';
		$body.= '<body style="width:97%; margin:1px auto; padding:0; background-color:#FFF;">';
		$body.= '<div>';
		$body.= $medirijo;
		$body.= utf8_encode($cuerpo);
		$body.= '</div>';
		$body.= '</body></html>';
		$mail->Body = $body; 
		//echo $body; exit;
		// Notificar al usuario estado del mensaje
		if(!$mail->Send()){ 
   			$enviado = 0;
		}else{ 
			$enviado = 1;
			// Grabar en las respectivas tablas
			for($i=0; $i < count($IPr); $i++){
				$A = explode("_",$IPr[$i]); // $A auxiliar
				$inv = $A[0];
				$idP = $A[1];
				
				$sql = "INSERT INTO uni_reclamos(id_prestamo, id_usuario, fmail, r_tramito) ";
				$sql.= "VALUES('$idP', '$idC', '$alta', '$rtramito') "; // echo $sql; exit;				
				$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
				$afe = $db->Affected_Rows(); //echo $afe;
				if($afe == 1){
					$canEnviado++; 
					$res2 = $afe2 = 0;
					//$areclamar = AddDays(date('d/m/Y'),5);
					$sql2 = "UPDATE uni_prestamos SET areclamar = '$alta' 
							 WHERE id_prestamo LIKE '".$idP."' 
							 AND id_usuario LIKE '".$idC."' "; //echo $sql2; //exit;
					$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
					$afe2 = $db->Affected_Rows(); //echo $afe2;		 
				}
				if($ipe != ""){$ipe.= "#"; }
				$ipe.= $IPr[$i]."_".$afe;				
			} // for
			
		}  
	
	}//else{echo "Mal"; }
	
	echo $enviado."@@".$canEnviado."@@".$ipe;
	//exit;
}



?>
