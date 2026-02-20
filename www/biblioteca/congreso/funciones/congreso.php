<?php
require("../../PHPMailer_v5.0.2/class.phpmailer.php");

?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}
//exit;

if($funcion=="correo"){
	$mensaje = 'Ocupación<b>:  '.$ocupacion.'</b><br>'; 
	$mensaje.= 'Se desempeña en bibliotecas que participen en la Jurired?<b>:  '.$jurired.'</b><br>'; //echo $mensaje; exit;
	$mensaje.= 'Asociado a la ACBJ?<b>:  '.$asociado.'</b><br><hr>';
	$mensaje.= 'Nombre<b>:  '.$nombre.'</b><br>';
	$mensaje.= 'Apellido<b>:  '.$apellido.'</b><br>';
	$mensaje.= 'Institución de Procedencia<b>:  '.$institucion .'</b><br>';
	$mensaje.= 'Cargo<b>:  '.$cargo.'</b><br>';
	$mensaje.= 'País<b>:  ' . $pais.'</b><br>';
	$mensaje.= 'Provincia<b>:  ' . $provincia . '</b><br>';
	$mensaje.= 'Ciudad<b>:  ' . $ciudad . '</b><br>';
	$mensaje.= 'Código Postal<b>:  ' . $copostal . '</b><br>';
	$mensaje.= 'Teléfono<b>:  ' . $telefono . '</b><br>';
	$mensaje.= 'E-mail<b>:  ' . $email . '</b><br>';
	$mensaje.= 'Necesita Nota de Invitación?<b>:  ' . $invitacion . '</b><br>';
	$mensaje.= 'Nota dirigida a<b>:  ' . $dirigida . '</b><br>';
	$mensaje.= 'Visita a Bodega<b>:  ' . $bodega . '</b><br>';	
	$mensaje.= 'Cena de Cierre<b>:  ' . $cena . '</b><br>';
	$mensaje.= 'Observaciones<b>:  '.$observaciones . '</b><br>';
	//$mensaje = utf8_encode($mensaje);
	
	$mail = new PHPMailer();
	$mail->From = $email;
	$mail->FromName = $apellido.', '.$nombre;
	//$mail->AddAddress("aeluani@jus.mendoza.gov.ar", "Amira Eluani"); //destino
	$mail->AddAddress("scarniello@jus.mendoza.gov.ar", "Susana Carniello"); //destino
	$mail->AddCC("biblioteca@jus.mendoza.gov.ar", "Biblioteca"); 	
	$mail->AddBCC("roeluani@gmail.com", "Ro"); 
	$mail->Subject = "XI ENCUENTRO DE BIBLIOTECAS JURIDICAS";
	$mail->WordWrap = 50;
	$mail->IsHTML(true);   // Activamos el formato HTML
	$mail->Body = $mensaje;
	if($mail->Send()){echo 1;}
	else{echo 0;}
	
	/*$oculta = split("#",$oculto);
	$long = count($oculta);
	for($i=0;$i<$long;$i++){
		echo $oculta[$i];
		$mail->AddAddress($oculta[$i]); //destino
		$mail->Send;
	}
	
	/*
	if($doctrina!="" OR $fallos!=""){
		//FORMATO del Mail: HTML
		

//$mail->AddAddress("aeluani@jus.mendoza.gov.ar", "Amira Eluani"); //destino
//$mail->AddAddress("biblioteca@jus.mendoza.gov.ar");  // El nombre es opcional


		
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
	*/
}

?>
