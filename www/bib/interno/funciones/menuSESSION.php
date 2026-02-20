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
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>

<?php


if($funcion=="armarMenuH"){
	$sale = "";
	
	$sql = "SELECT up.id_up, up.id_pagina, up.nivel, 
			m.web, m.menu, m.icono, m.submenu 
			FROM uni_usepag AS up 
			LEFT JOIN uni_menu AS m ON up.id_pagina = m.id_pagina 
			WHERE up.id_usuario LIKE '".$_SESSION['id_user']."' "; //echo $sql;	exit;	
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	
		
	//echo $can; exit;	
	if($can> 0){
		while(!$res->EOF){
			$id_pagina = $web = $menu = $icono = $submenu = "";
			
			$me = $idm = "";
			
			if(isset($res->fields['id_pagina']) AND $res->fields['id_pagina']!=""){$id_pagina = trim($res->fields['id_pagina']); }
			if(isset($res->fields['web']) AND $res->fields['web']!=""){$web = trim($res->fields['web']); }
			if(isset($res->fields['menu']) AND $res->fields['menu']!=""){$menu = trim($res->fields['menu']); }			
			if(isset($res->fields['icono']) AND $res->fields['icono']!=""){$icono = trim($res->fields['icono']); }		
			if(isset($res->fields['submenu']) AND $res->fields['submenu']!=""){$submenu = trim($res->fields['submenu']); }	
			
			if($submenu == "s"){
				/*$sale.=  '<div class="subnav">
							<button class="subnavbtn">'.$menu.' <i class="fa fa-caret-down"></i></button>
							<div class="subnav-content">
								<a href="#company">Company</a>
								<a href="#team">Team</a>
								<a href="#careers">Careers</a>
							</div>
						  </div>'; 
				$sale.= '<div class="dropdown">
							<button class="dropbtn" onClick="window.location.assign(\''.$web.'\')">'.$menu.' <i class="fa fa-caret-down"></i></button>';
							if($menu=="Jurisp."){
								$sale.= '<div class="dropdown-content">';
								  $sale.= '<a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/cargaF/cargaF.php">Cargar</a>';
								  $sale.= '<a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/cargaF/buscaF.php?accion=alta">Cargar2</a>';
								  $sale.= '<a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/cargaF/buscaF.php">Buscar</a>
										   <a href="#">Link 2</a>
										   <a href="#">Link 3</a>';
								$sale.= '</div>';
							}
				$sale.= '</div>'; */
							
  
			}else{
				
				
				
				
				$sale.= '<a href="'.$web.'" ';							
				if($menu!=""){$sale.= 'title="'.$menu.'" '; }
			
				$sale.= '>';
				if($icono != ""){$sale.= '<i class="'.$icono.'"></i>&nbsp;'; }
				if($menu != ""){$sale.= $menu; }
				else{$sale.= $web; }
			
				$sale.= '</a>';
			} // $submenu == "s"
			
			
			$res->MoveNext();	
		
		} //while
		
		$sale.= '<a id="seguridad"></a>';
		$sale.= '<a href="javascript:void(0);" style="font-size:15px;" class="icon" onclick="myMenu()">&#9776;d</a>';

	} // $can> 0	
	
	
	$sql = "SELECT up.nivel FROM uni_usepag AS up 
			WHERE up.id_usuario LIKE '".$_SESSION['id_user']."' 
			AND up.id_pagina LIKE '".$_SESSION['id_pagina']."' "; //echo $sql;	exit;	
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	
	
	if($can == 1){
		if(isset($res->fields['nivel']) AND $res->fields['nivel'] > 0){$_SESSION['nivel'] = $res->fields['nivel']; }	
	}
	
	
	
	
	$hoy = date('Ymd');
	//$prestados = $vencidos = $vencenhoy = $venceran = "";
	$sqlc = "SELECT DISTINCT p.id_prestamo FROM uni_prestamos AS p 
			WHERE p.vence = '".$hoy."' "; //echo $sql;	exit;	
	
	$resc = $db->Execute($sqlc) or die("Error en consulta: $sqlc. " . $db->ErrorMsg());
	$canc = $resc->RecordCount();
			
	
	$_SESSION['debenhoy'] = $canc;
	echo utf8_encode($sale);
	
}



		

?>