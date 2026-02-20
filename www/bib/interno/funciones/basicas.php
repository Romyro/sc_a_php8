<?php error_reporting(E_ALL);
session_start();
include("../../../biblioteca/adodb/adodb.inc.php");
include("../../../Connections/bibli.php");
header('Content-Type: text/html; charset=UTF-8');
$db = NewADOConnection("mysql");
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!");
?>
<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php
if($funcion=="validarUser"){	
	$duracion = 18000; // 5 horas = 1 minuto * 60 segundos - 1 hora = 60 minutos por 60 segundos * 5 horas
	$id_user = $user = $apellido = $nombre = "";
	$Ip = "";	
	$Ip = getRealIpAddr();
	if($Ip === ""){
		$sale.= "#Error: IP: ".$Ip." inválida. ";
		echo utf8_encode($sale); exit;
	}else{
		$_SESSION['ip'] = $Ip; 
		setcookie('Bib[ip]',$Ip,0,'/bib/');
	}		
	$sql = "SELECT uu.id_usuario AS id_user, uu.apellido, uu.nombre
			FROM uni_users AS uu 
			WHERE uu.usuario LIKE '".$uname."' 
			AND AES_DECRYPT(pass,'genesis2022') LIKE '".$psw."' "; //echo $sql;	exit;	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();				
	if($can==1){
		if(isset($res->fields['id_user'])){$id_user = $res->fields['id_user']; }
		if(isset($res->fields['apellido'])){$apellido = $res->fields['apellido']; }		
		if(isset($res->fields['nombre'])){$nombre = $res->fields['nombre']; }		
		$user = strtoupper($apellido).", ".strtoupper($nombre);	
		$_SESSION['id_user'] = $id_user;
		$_SESSION['user'] = $user;
		$_SESSION['uname'] = $uname;
		// Crear Cookie
		setcookie('Bib[id_user]',$id_user,0,'/bib/'); //echo "<br>id_user". $_COOKIE['id_user'];
		setcookie('Bib[user]',$user,0,'/bib/'); //echo "<br>user". $_COOKIE['user'];
		setcookie('Bib[uname]',$uname,0,'/bib/'); //echo "<br>uname". $_COOKIE['uname'];			
	}else{$uname=0;}
	echo utf8_encode($uname);	
}


if($funcion=="logout"){
	session_destroy(); 
	setcookie('Bib','',0,'/bib/');
	setcookie('Bib[biblioteca]','1',0,'/bib/');	
	setcookie('Bib[id_pagina]','0',0,'/bib/');
	setcookie('Bib[id_user]','0',0,'/bib/');
	setcookie('Bib[user]','','0','/bib/');
	setcookie('Bib[uname]','0',0,'/bib/');
	setcookie('Bib[nivel]','0',0,'/bib/');
	setcookie('Bib[ip]','0',0,'/bib/');
	setcookie('Bib[debenhoy]','0',0,'/bib/');
}

	
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	return $ip; exit;
}	

if($funcion=="armarMenuH"){
	$sale = "";
			
	$sql = "SELECT * FROM uni_menu AS m";
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;	
	if($can> 0){
		while(!$res->EOF){
			$id_pagina = $web = $menu = $icono = $submenu = "";			
			$me = $idm = "";			
			if(isset($res->fields['id_pagina']) AND $res->fields['id_pagina']!=""){$id_pagina = trim($res->fields['id_pagina']); }
			if(isset($res->fields['web']) AND $res->fields['web']!=""){$web = trim($res->fields['web']); }
			if(isset($res->fields['menu']) AND $res->fields['menu']!=""){$menu = trim($res->fields['menu']); }			
			if(isset($res->fields['icono']) AND $res->fields['icono']!=""){$icono = trim($res->fields['icono']); }		
			if(isset($res->fields['submenu']) AND $res->fields['submenu']!=""){$submenu = trim($res->fields['submenu']); }	
			//echo $submenu; exit;
			
			$sale.= '<a href="'.$web.'" ';							
				if($menu!=""){$sale.= 'title="'.$menu.'" '; }	
				if($id_pagina == $_COOKIE['Bib']['id_pagina']){$sale.= 'class="active" '; }		
			$sale.= '>';
			if($icono != ""){$sale.= '<i class="'.$icono.'"></i>&nbsp;'; }
			if($menu != ""){$sale.= $menu; }
			else{$sale.= $web; }			
			$sale.= '</a>';
			
			$res->MoveNext();			
		} //while
		
		$sale.= '<a id="seguridad"></a>';
		$sale.= '<a href="javascript:void(0);" style="font-size:15px;" class="icon" onclick="myMenu()">&#9776;d</a>';
	} // $can> 0	
	
	
	/*
	$sql = "SELECT up.nivel FROM uni_usepag AS up 
			WHERE up.id_usuario LIKE '".$_COOKIE['Bib']['id_user']."' 
			AND up.id_pagina LIKE '".$_COOKIE['Bib']['id_pagina']."' "; //echo $sql;	exit;	

	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	
//echo $sale; exit;
	if($can == 1){
		if(isset($res->fields['nivel']) AND $res->fields['nivel'] > 0){
			$_SESSION['nivel'] = $res->fields['nivel'];
			setcookie('Bib[nivel]',$res->fields['nivel'],0,'/bib/');
		}	
	}	*/

	$hoy = date('Ymd');
	$sqlc = "SELECT DISTINCT p.id_prestamo FROM uni_prestamos AS p 
			WHERE p.vence = '".$hoy."' "; //echo $sql;	exit;	
	
	$resc = $db->Execute($sqlc) or die("Error en consulta: $sqlc. " . $db->ErrorMsg());
	$canc = $resc->RecordCount();	
	$_SESSION['debenhoy'] = $canc;	
	setcookie('Bib[debenhoy]',$canc,0,'/bib/');
		
	echo utf8_encode($sale);
	
}


if($funcion=="totales"){
	$hoy = date('Ymd');
	$prestados = $vencidos = $vencenhoy = $venceran = $msg = "";
	$sql = "SELECT 
				COUNT(*) AS prestados, 
    			COUNT(IF(vence < '".$hoy."', 1, NULL)) 'vencidos', 
    			COUNT(IF(vence = '".$hoy."', 1, NULL)) 'vencenhoy',
    			COUNT(IF(vence > '".$hoy."', 1, NULL)) 'venceran'
			FROM uni_prestamos AS p ";
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can > 0){
		if(isset($res->fields['prestados'])){$prestados = $res->fields['prestados']; }
		if(isset($res->fields['vencidos'])){$vencidos = $res->fields['vencidos']; }
		if(isset($res->fields['vencenhoy'])){$vencenhoy = $res->fields['vencenhoy']; }
		if(isset($res->fields['venceran'])){$venceran = $res->fields['venceran']; }
		
		if($prestados > 0){
			$msg = 'Pr&eacute;stamos Totales: '.$prestados;
			$msg.= ' | <span class="rojo">Vencidos: '.$vencidos.'</span>'; 
			$msg.= ' | <span class="naranja">Vencen hoy: '.$vencenhoy.'</span>'; 
			$msg.= ' | <span class="azul">Por vencer: '.$venceran.'</span>'; 			
		}
	}	
	$_SESSION['debenhoy'] = $vencenhoy;	
	setcookie('Bib[debenhoy]',$vencenhoy,0,'/bib/');
	echo utf8_encode($msg);
}

?>