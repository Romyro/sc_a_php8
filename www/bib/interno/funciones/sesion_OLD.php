<?php error_reporting(E_ALL);
//print_r($_SESSION);// exit;
//echo time(); exit;

if(!isset($_SESSION['biblioteca']) || time() - $_SESSION['expira'] > $_SESSION['duracion']){
?><script type="text/javascript" language="javascript">window.location.assign('http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php');</script><?php
}else{$_SESSION['expira'] = time();}?>
