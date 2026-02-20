<?php error_reporting(E_ALL);
session_save_path('/var/lib/php5/');
$duracion = 18000;
if(!isset($_SESSION['biblioteca'])){$_SESSION['biblioteca'] = 1; }
if(!isset($_SESSION['id_pagina'])){$_SESSION['id_pagina'] = 0; }	
$_SESSION['duracion'] = $duracion;	
if(!isset($_SESSION['id_user'])){$_SESSION['id_user'] = ""; }		
if(!isset($_SESSION['user'])){$_SESSION['user'] = ""; }
if(!isset($_SESSION['uname'])){$_SESSION['uname'] = ""; }
if(!isset($_SESSION['nivel'])){$_SESSION['nivel'] = ""; }
setcookie('Bib','',0,'/bib/');
setcookie('Bib[biblioteca]','1',0,'/bib/');	
setcookie('Bib[id_pagina]','0',0,'/bib/');

?>