<?php

//	..................... VARIABLES DE INGRESO PARA EL QUERY ..............
if ($accion == "buscar") { 
	$lin = "";
	if ($Btexto)  { 
		$Btexto = trim($Btexto);
		$Stexto = explode(" ",$Btexto);
		for ($i=0;$i<count($Stexto);$i++) {
				if ($Stexto[$i]) { 
									if ($lin) {$lin .= "&";}
									$lin .= $Stexto[$i];
									}
				} // fin del for		

		$Sql = " texto_idx @@ to_tsquery( '" .$lin ."' ) "; 
		} // cadena a buscar full text
	
	if ($Bexpediente) {
						while (strlen($Bexpediente) < 12 ) {$Bexpediente = '0' .$Bexpediente;}
						$Bexpediente = "P" .$Bexpediente;
						$lin = " nro_expte = '$Bexpediente' ";
						if ($Sql) {$Sql = " AND " .$lin; }
						else {$Sql = $lin;}
						} // busqueda por expediente
				

$Sql = " WHERE " .$Sql;
// $query_buscar = "SELECT * FROM escritos $Sql";
} // fin armado del query
?><?php
$Total = $totalRows_buscar;

?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
function Buscar() {
location.href = "consultas.php";
}
//-->
</script>
<link href="../ventanas_estilos.css" rel="stylesheet" type="text/css">
</head>

<body>

<div id="Layer2" style="position:absolute; left:20px; top:61px; width:698px; height:310px; z-index:2">
  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td align="center" class="Letra_10">&nbsp;</td>
    </tr>
    <tr>
      <td align="center" class="Letra_10">
  </td>
    </tr>
  </table><br>
  <table width="100%"  border="0" cellpadding="0" cellspacing="0" class="Letra_Verdana_10">
    <tr>
      <td width="20%" align="right">N&ordm; Ingerno: &nbsp;</td>
      <td width="80%">&nbsp;<?php echo $buscar->Fields('id_escritos'); ?></td>
    </tr>
    <tr>
      <td align="right">Nombre Escrito:&nbsp; </td>
      <td>&nbsp;<?php echo $buscar->Fields('nom_escrito'); ?></td>
    </tr>
    <tr>
      <td align="right">Tribunal:&nbsp;</td>
      <td>&nbsp;<?php echo $buscar->Fields('nomenclador'); ?></td>
    </tr>
    <tr>
      <td align="right">N&ordm; Expediente:&nbsp; </td>
      <td>&nbsp;<?php echo $buscar->Fields('nro_expte'); ?></td>
    </tr>
    <tr align="center">
      <td colspan="2">TEXTO</td>
    </tr>
    <tr>
      <td colspan="2"><?php echo $buscar->Fields('texto'); ?></td>
    </tr>
    <tr>
      <td colspan="2"><hr></td>
    </tr>
    <tr>
      <td colspan="2">&nbsp;</td>
    </tr>
  </table>
</div>
<div id="Layer1" style="position:absolute; left:50px; top:2px; width:607px; height:11px; z-index:3; background-color: #6699CC; layer-background-color: #6699CC; border: 1px none #000000;">
  <table width="100%"  border="0" cellpadding="0" cellspacing="0" class="Letra_Verdana_10">
    <tr>
      <td width="29%">Resultados de su Consulta </td>
      <td width="62%" align="center">Total Resultado: <strong>
	  <?php echo $Total ?> para Visualizar. </strong></td>
      <td width="9%" align="center"><input name="Submit" type="button" class="Botton_chico" value="Buscar" onclick="Buscar()"></td>
    </tr>
  </table>
</div>


</body>
</html>
<?php
$buscar->Close();
?>
