<?php error_reporting(E_ALL);
session_start(); 
header('Content-Type: text/html; charset=UTF-8');
?>
<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
}  //exit;
?>
<?php
if ( $funcion=="armar_header" ){
	$menu = '';	
	$menu.= '<header>';
		$menu.= '<h1>JURISPRUDENCIA</h1>';		
		$menu.= '<nav>';
			$menu.= '<div class="header-right" id="navMenu">';
				
				$menu.= '<a id="menu_carga_interna" href="https://juriscorte.jus.mendoza.gov.ar/jur/interno/carga_sc/carga_sc.php">Cargar</a>';
				
				if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] == "100" ){
					$menu.= '<a id="menu_historial" href="historial_sc.php" target="_blank">Historial</a>';
				}
				
				$menu.= '<a id="menu_consulta_avanzada" href="https://juriscorte.jus.mendoza.gov.ar/jur/interno/busca_sc/search.php" target="_blank">Buscar</a>';
				
				$menu.= '<a id="menu_consultar" href="https://juriscorte.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">Externo</a>';
			
			if ( isset($_SESSION['SC[usuario]']) && $_SESSION['SC[usuario]'] != "" ){			
				$menu.= '<a id="menu_perfil" href="../carga_sc/perfil.php">';
					$menu.= '<i class="fa-solid fa-user"></i> ';
					$menu.= $_SESSION['SC[usuario]']; 
				$menu.= '</a>';
			}
			//$menu.= '<a href="#" id="logoutBtn"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>';
			
			$menu.= '</div>';
			// Botón hamburguesa para menú en móviles 
			$menu.= '<a href="javascript:void(0);" id="menu_responsive" class="icon"><i class="fa fa-bars"></i></a>';
		$menu.'</nav>';
	$menu.= '</header>';
	
	//$menu.= '</div>';
	
	echo $menu; 
}
?>