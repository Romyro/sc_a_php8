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
			WHERE up.id_usuario LIKE '".$_SESSION['id_usuario']."' "; //echo $sql;	exit;	
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	
		
	//echo $can; exit;	
	if($can> 0){
		while(!$res->EOF){
			$web = $menu = $icono = $submenu = "";
			
			$me = $idm = "";
		
			if(isset($res->fields['web']) AND $res->fields['web']!=""){$web = trim($res->fields['web']); }
			if(isset($res->fields['menu']) AND $res->fields['menu']!=""){$menu = trim($res->fields['menu']); }			
			if(isset($res->fields['icono']) AND $res->fields['icono']!=""){$icono = trim($res->fields['icono']); }		
			if(isset($res->fields['submenu']) AND $res->fields['submenu']!=""){$submenu = trim($res->fields['submenu']); }			
				
			
			
			
			//$sale.= "sub ". $submenu."<br>"; //exit;
			//$sale.= '';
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
				/*if($menu!=""){
					$pos = "";
					$pos = strpos($web, $origen);
					if ($pos != false){$sale.= 'class="active" '; }
				} */
							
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
	
	
	echo utf8_encode($sale);
	
}



		

?>