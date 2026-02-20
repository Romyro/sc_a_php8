<?php
/**
............... VARIABLES DE INGRESO: .......................
		id=		del fallo en acres
		num=	número de la resolución
		fec=	fecha de la resolución	
		Tfallo=	tipo de resolución
		Nfallo= número del fallo para Autos Administrativos
..............................................................
**/

$coneccion = "juris_consulta";
?><?php


  //    Copyright (c) El Negro Moyano 2003
  //    http://www.jus.mendoza.gov.ar

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
	$T_digesto=$jurisprudencia->Execute("SELECT texto from acres_textos WHERE acres_id='$id' ") or DIE($jurisprudencia->ErrorMsg());
	$T_digesto_numRows=0;
	$T_digesto__totalRows=$T_digesto->RecordCount();
?><?php
if ($Tfallo=="Auto") {
	$T_digesto=$jurisprudencia->Execute("SELECT texto from aa_fallos_texto WHERE fallo_id='$id' ") or DIE($jurisprudencia->ErrorMsg());
	$T_digesto_numRows=0;
	$T_digesto__totalRows=$T_digesto->RecordCount();
	} // Genera consultas de fullt-text para autos administrativos
?><?php
$text = $T_digesto->Fields("texto");
if ($Tfallo != "Auto") {
	list($dd,$mm,$aa) = explode("-",$fec);
	$mm = $mm - 1;
	$meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Setiembre","Octubre","Noviembre","Diciembre");
	for ($i=0;$i<26;$i++) {
		if ($i==0) {$busca = "RESOLUCIÓN DE PRESIDENCIA N°:";}
		if ($i==1) {$busca = "Resolución de Presidencia Nº:";}
		if ($i==2) {$busca = "RESOLUCION DE PRESIDENCIA N°:";}
		if ($i==3) {$busca = "RESOLUCIÓN DE PRESIDENCIA N:";}
		if ($i==4) {$busca = "RESOLUCION DE PRESIDENCIA Nº:";}
		if ($i==5) {$busca = "RESOLUCIÓN DE ADMINISTRACIÓN GENERAL N°:";}
		if ($i==6) {$busca = "RESOLUCIÓN ADMINISTRACIÓN GENERAL N°:";}
		if ($i==7) {$busca = "RESOLUCIÓN DE ADMINISTRACION GENERAL N°:";}
		if ($i==8) {$busca = "RESOLUCION ADMINISTRACIÓN GENERAL N°:";}
		if ($i==9) {$busca = "RESOLUCION ADMINISTRACION GENERAL N°:";}
		if ($i==10) {$busca = "ACORDADA N°:";}
	
		if ($i==11) {$busca = "RESOLUCIÓN DE PRESIDENCIA N°";}
		if ($i==12) {$busca = "RESOLUCION DE PRESIDENCIA N:";}
		if ($i==13) {$busca = "RESOLUCIÓN DE PRESIDENCIA N:";}
		if ($i==14) {$busca = "RESOLUCION PRESIDENCIA N°";}
		if ($i==15) {$busca = "RESOLUCIÓN DE ADMINISTRACIÓN GENERAL N°";}
		if ($i==16) {$busca = "RESOLUCIÓN ADMINISTRACIÓN GENERAL N°";}
		if ($i==17) {$busca = "RESOLUCIÓN DE ADMINISTRACION GENERAL N°";}
		if ($i==18) {$busca = "RESOLUCION ADMINISTRACIÓN GENERAL N°";}
		if ($i==19) {$busca = "RESOLUCION ADMINISTRACION GENERAL N°";}
		if ($i==20) {$busca = "ACORDADA N°";}
		if ($i==21) {$busca = "Acordada Nº";}
		if ($i==22) {$busca = "Acordada Nº :";}
		if ($i==23) {$busca = "Resolucin de Presidencia Nº:";}
		if ($i==24) {$busca = "Resolución de Presidencia N";}
		$len = strlen($busca);
		$inicio = strpos($text,$busca);
		if ($inicio && $inicio > 0) {
			if ($inicio < 300) {
				$arra[0] = substr($text,0,$inicio);
				$arra[1] = substr($text,$inicio + $len,strlen($text));
				$text = $arra[0] ." " .$busca ." " .$num ." " .$arra[1];		
				$i = 26;
				}
			}
		} // fin del for

// *** PROCESA FECHA DE LA RESOLUCION

	for ($i=0;$i<4;$i++) {
		if ($i==0) {$busca = "Mendoza,";}
		if ($i==1) {$busca = "Mendoza";}
		if ($i==2) {$busca = "MENDOZA,";}
		if ($i==3) {$busca = "MENDOZA";}
	
		$len = strlen($busca);
		$inicio = strpos($text,$busca);
		if ($inicio && $inicio > 0) {
			if ($inicio < 500) {
				$arra[0] = substr($text,0,$inicio);
				$arra[1] = substr($text,$inicio + $len,strlen($text));
				$text = $arra[0] ." " .$busca ." " .$dd ." de " .$meses[$mm] ." " .$aa ." " .$arra[1];		
				$i = 4;
				}
			}
		} // fin del for
	} // fin del procesamiento para acordadas y resoluciones
?>
<html>
<head>
<title>Ver Full Text</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);

function Imprime() {
document.body.all("tabla").style.visibility = "hidden";
print();
document.body.all("tabla").style.visibility = "visible";
}
//-->
</script>
<link href="../../../ventanas_estilos.css" rel="stylesheet" type="text/css">
</head>

<body>
<table width="100%" border="0" class="ventana_buttonface" id="tabla">
  <tr> 
    <td width="89%" height="26" align="center" class="Letra_10">
	<?php
	echo "Nº Interno: $id - <b>";
	if ($Tfallo != 'Auto') {echo $Tfallo;}
	else {
		echo "Auto Administrativo";
		$estado = "Fallo Nº " .$Nfallo;
		}
	echo "  " .$num ."</b>";
	echo " - Fecha: " .$fec;
	echo "  &laquo;&laquo;&nbsp;" .$estado ."&nbsp;&raquo;&raquo; ";
	?>	
	
	</td>
    <td width="11%" nowrap><input name="Button" type="button" class="Botton_chico" value="Imprimir" onclick="Imprime()"> 
      <input name="Submit2" type="button" class="Botton_chico" value="Salir" onclick="window.close()"></td>
  </tr>
</table>
<?php echo "<br><br>" .$text;?>
</body>
</html>
