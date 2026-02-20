<?php
if($_GET[funcion]=="armaTopTabs"){
	$top = '<p>Servicio de Informaci&oacute;n Jur&iacute;dica:';
	$top.= '<a class="activetoptab" href="http://www.jus.mendoza.gov.ar">Inicio</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/organismos/biblioteca/index.php">Biblioteca</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/organismos/fallos_judiciales/index.htm">Fallos Judiciales</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/documental/jurisprudencia/consultas/index.php">Jurisprudencia</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/guia/oficina.php?param_oficina=11470000">Inform&aacute;tica Documental</a></p>';
	echo $top;
}

if($_GET[funcion]=="armaNavitabs"){
	$pag= $_GET[pag];
	//echo $pag;
	//exit;
	
	switch($pag){		
		case "indice":
			$tabs = '<h2 class="hide">Site menu:</h2>';
			$tabs.= '<a class="activenavitab" href="index.php">Bolet&iacute;n Diario</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="doctrina.php">Doctrina</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="fallos.php">Fallos</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="boletinVer.php">Ver Bolet&iacute;n</a><span class="hide"> | </span>';			
			$tabs.= '<a class="navitab" href="especial.php">Bolet&iacute;n Especial</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="novedad.php">Novedades</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">M&aacute;s...</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">Etc. ....</a>';
		break;		
		case "doctrina":
			$tabs = '<h2 class="hide">Site menu:</h2>';
			$tabs.= '<a class="navitab" href="index.php">Bolet&iacute;n Diario</a><span class="hide"> | </span>';
			$tabs.= '<a class="activenavitab" href="doctrina.php">Doctrina</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="fallos.php">Fallos</a><span class="hide"> | </span>';			
			$tabs.= '<a class="navitab" href="boletinVer.php">Ver Bolet&iacute;n</a><span class="hide"> | </span>';			
			$tabs.= '<a class="navitab" href="especial.php">Bolet&iacute;n Especial</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="novedad.php">Novedades</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">M&aacute;s...</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">Etc. ....</a>';
		break;
		case "fallo":
			$tabs = '<h2 class="hide">Site menu:</h2>';
			$tabs.= '<a class="navitab" href="index.php">Bolet&iacute;n Diario</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="doctrina.php">Doctrina</a><span class="hide"> | </span>';
			$tabs.= '<a class="activenavitab" href="fallos.php">Fallos</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="boletinVer.php">Ver Bolet&iacute;n</a><span class="hide"> | </span>';			
			$tabs.= '<a class="navitab" href="especial.php">Bolet&iacute;n Especial</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="novedad.php">Novedades</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">M&aacute;s...</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">Etc. ....</a>';
		break;
		case "boletin":
			$tabs = '<h2 class="hide">Site menu:</h2>';
			$tabs.= '<a class="navitab" href="index.php">Bolet&iacute;n Diario</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="doctrina.php">Doctrina</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="fallos.php">Fallos</a><span class="hide"> | </span>';
			$tabs.= '<a class="activenavitab" href="boletinVer.php">Ver Bolet&iacute;n</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="especial.php">Bolet&iacute;n Especial</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="novedad.php">Novedades</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">M&aacute;s...</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">Etc. ....</a>';
		break;
		case "especial":
			$tabs = '<h2 class="hide">Site menu:</h2>';
			$tabs.= '<a class="navitab" href="index.php">Bolet&iacute;n Diario</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="doctrina.php">Doctrina</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="fallos.php">Fallos</a><span class="hide"> | </span>';			
			$tabs.= '<a class="navitab" href="boletinVer.php">Ver Bolet&iacute;n</a><span class="hide"> | </span>';			
			$tabs.= '<a class="activenavitab" href="especial.php">Bolet&iacute;n Especial</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="novedad.php">Novedades</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">M&aacute;s...</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">Etc. ....</a>';
		break;
		case "novedad":
			$tabs = '<h2 class="hide">Site menu:</h2>';
			$tabs.= '<a class="navitab" href="index.php">Bolet&iacute;n Diario</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="doctrina.php">Doctrina</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="fallos.php">Fallos</a><span class="hide"> | </span>';			
			$tabs.= '<a class="navitab" href="boletinVer.php">Ver Bolet&iacute;n</a><span class="hide"> | </span>';			
			$tabs.= '<a class="navitab" href="especial.php">Bolet&iacute;n Especial</a><span class="hide"> | </span>';
			$tabs.= '<a class="activenavitab" href="novedad.php">Novedades</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">M&aacute;s...</a><span class="hide"> | </span>';
			$tabs.= '<a class="navitab" href="#">Etc. ....</a>';
		break;
	}//switch	
	echo $tabs;
}

if($_GET[funcion]=="armaDiario"){}

if($_GET[funcion]=="menuDoctrina"){
	$sidebar = '<p>';
	//$sidebar.= '<h3>Doctrina</h3><br>';
	$sidebar.= '<br>';
	$sidebar.= '<a class="sidelink" href="doctCarga.php">Cargar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctModifica.php">Modificar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctBorra.php">Eliminar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctConsulta.php">Consultar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctTodos.php">Ver Todos</a><span class="hide"> | </span>';
	$sidebar.= '</p>';
	$sidebar.= '<br>';
	echo $sidebar;
}

if($_GET[funcion]=="menuFallos"){	
	$sidebar = '<p>';
	//$sidebar.= '<h3>Fallos</h3>';
	$sidebar.= '<br>';
	$sidebar.= '<a class="sidelink" href="falloCarga.php">Cargar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloModifica.php">Modificar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloBorra.php">Eliminar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloConsulta.php">Consultar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloTodos.php">Ver Todos</a>';
	$sidebar.= '</p>';
	$sidebar.= '<br>';
	echo $sidebar;
}


if($_GET[funcion]=="menuIndex"){	
	$sidebar = '<br>';
	$sidebar.= '<h3>Doctrina</h3>';
	$sidebar.= '<p>';
	$sidebar.= '<a class="sidelink" href="doctCarga.php">Cargar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctModifica.php">Modificar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctBorra.php">Eliminar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctConsulta.php">Consultar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="doctTodos.php">Ver Todos</a><span class="hide"> | </span>';
	$sidebar.= '</p>';
	$sidebar.= '<br>';
	
	$sidebar.= '<h3>Fallos</h3>';
	$sidebar.= '<p>';
	$sidebar.= '<a class="sidelink" href="falloCarga.php">Cargar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloModifica.php">Modificar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloBorra.php">Eliminar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloConsulta.php">Consultar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="falloTodos.php">Ver Todos</a>';
	$sidebar.= '</p>';
	$sidebar.= '<br>';
	echo $sidebar;
}

if($_GET[funcion]=="menuEspecial"){	
	$sidebar = '<p>';
	//$sidebar.= '<h3>Fallos</h3>';
	$sidebar.= '<br>';
	$sidebar.= '<a class="sidelink" href="espCarga.php">Cargar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="espModifica.php">Modificar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="espBorra.php">Eliminar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="espConsulta.php">Consultar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="espTodos.php">Ver Todos</a>';
	$sidebar.= '</p>';
	$sidebar.= '<br>';
	echo $sidebar;
}

if($_GET[funcion]=="menuNovedad"){	
	$sidebar = '<p>';
	//$sidebar.= '<h3>Fallos</h3>';
	$sidebar.= '<br>';
	$sidebar.= '<a class="sidelink" href="novCarga.php">Cargar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="novModifica.php">Modificar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="novBorra.php">Eliminar</a><span class="hide"> | </span>';
	//$sidebar.= '<a class="sidelink" href="novConsulta.php">Consultar</a><span class="hide"> | </span>';
	$sidebar.= '<a class="sidelink" href="novTodos.php">Ver Todos</a>';
	$sidebar.= '</p>';
	$sidebar.= '<br>';
	echo $sidebar;
}
?>
