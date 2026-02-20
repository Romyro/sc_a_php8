<?php
//$arriba = "PODER JUDICIAL DE LA PROVINCIA DE MENDOZA<br>";
//$arriba.= "Servicio de Informaci&oacute;n Jur&iacute;dica";
$menu = "<div id='menu'>";
$menu.= "<p class='te'>JURISPRUDENCIA</p>";
$menu.= '<a href="index.php" id="SC" onclick="sMenu(\'SC\'); return false">Suprema Corte</a>';
$menu.= '<a href="index.php" id="CCI" onclick="sMenu(\'CCI\'); return false" >C&aacute;maras Civiles</a>';
$menu.= '<a href="index.php" id="CCR" onclick="sMenu(\'CCR\'); return false" >C&aacute;maras Penales</a>';
$menu.= '<a href="index.php" id="CAC" onclick="sMenu(\'CAC\'); return false" >Apelaci&oacute;n en lo Criminal</a>';							
$menu.= '<a href="index.php" id="TPM" onclick="sMenu(\'TPM\'); return false" >Trib. Penales Menores</a>';
$menu.= '<a href="index.php" id="LAB" onclick="sMenu(\'LAB\'); return false" >C&aacute;maras Laborales</a>';					
$menu.= '<a href="index.php" id="JCO" onclick="sMenu(\'JCO\'); return false" >Jdos. Correccionales</a>';
$menu.= '<a href="index.php" id="SIMPLE" onclick="sMenu(\'SIMPLE\'); return false" >Búsqueda Simple</a>';
$menu.= '<p class="te">FALLOS DE PRIMERA INSTANCIA</p>';
$menu.= '<a href="index.php?" id="JCI" onclick="sMenu(\'JCI\'); return false">Juzgados Civiles</a>';
$menu.= '<a href="index.php?" id="JQU" onclick="sMenu(\'JQU\'); return false" >Juzgados Concursales</a>';
$menu.= '</div><!--menu-->';
//$pie = 'Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202';
//echo utf8_encode($menu."@@".$pie."@@".$arriba);
echo $menu;
?>
