<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
//print_r($_SESSION); //exit;
//echo time(); exit;
$duracion = 18000;
$iniWeb = 'http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php'; 

if(!isset($_SESSION['biblioteca'])){$_SESSION['biblioteca'] = 1; }
if(!isset($_SESSION['id_pagina'])){$_SESSION['id_pagina'] = 1; }	
$_SESSION['duracion'] = $duracion;	
if(!isset($_SESSION['id_user'])){$_SESSION['id_user'] = ""; }		
if(!isset($_SESSION['user'])){$_SESSION['user'] = ""; }
if(!isset($_SESSION['uname'])){$_SESSION['uname'] = ""; }
if(!isset($_SESSION['nivel'])){$_SESSION['nivel'] = ""; }

if($_SESSION['id_user'] == "" OR $_SESSION['user'] == "" OR $_SESSION['uname'] == ""){ 

/*
if(!isset($_COOKIE['Bib'])){
	setcookie("Bib[biblioteca]", 1);
	setcookie("Bib[id_pagina]", 1);
	setcookie("Bib[duracion]", $duracion);
	setcookie("Bib[id_user]", "");
	setcookie("Bib[user]", "");
	setcookie("Bib[uname]", 0);
	setcookie("Bib[nivel]", "");
	setcookie("Bib[ip]", "");
	setcookie("Bib[expira]", "");
	setcookie("Bib[debenhoy]", "");	
}*/
?>
	<script type="text/javascript" language="javascript">
		var iniWeb = '<?php echo $iniWeb; ?>';
		if(window.location.href !== iniWeb){
			window.location.assign(iniWeb);
		}
    </script>
<?php
}else{
	$_SESSION['expira'] = time() + $duracion;
}


/*
if(!isset($_SESSION['biblioteca']) || time() - $_SESSION['expira'] > $_SESSION['duracion']){
?><script type="text/javascript" language="javascript">window.location.assign('http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php');</script><?php
}else{$_SESSION['expira'] = time();}?>

$_SESSION['duracion'] = $duracion;
		$_SESSION['biblioteca'] = true;		
		$_SESSION['user'] = strtoupper($res->fields['apellido']).", ".strtoupper($res->fields['nombre']);
		$_SESSION['uname'] = $res->fields['usuario'];
		$_SESSION['nivel'] = $res->fields['nivel'];
		//$_SESSION['start'] = time();
		//$_SESSION['tiempo'] = time();
		//$_SESSION['expire'] = $_SESSION['start'] + (5 * 60 * 60);	
		$_SESSION['expira'] = time() + $duracion;
		
*/
?>