<?php
/**
	.......................... VARIABLES DE INGRESO .....................
				$SID	:	sesion de ingreso
	.....................................................................
**/

if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			header("location:../carga/index.htm");
			exit;
			}

?><html>
<head>
<title>carga - Jurisprudencia</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function refresh() {
location.href="<?php echo $PHP_SELF;?>";
}
function nuevo(libl,fojasf) {
location.href="../carga/nuevo_fallo.php?SID=" + SID + "&libro=" + libl + "&fojas=" + fojasf;
}
function llamar(x) {
if (x==1) {location.href="../carga/carga.php?SID=" + SID;}
if (x==2) {history.back();}
}
function Festa() {
Festa.style.visibility=visible;
}

function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
<style type="text/css">
<!--
.iitabla {  border-style: groove; border-top-width: 2px; border-right-width: 2px; border-bottom-width: 2px; border-left-width: 2px}
-->
</style>
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>

<body bgcolor="#F7F7F7" text="#000000">
<? php;
// print("Inicio - Libro: $libro - Número: $numero - Fojas: $fojas");exit;
require("/dat/php/biblioteca.php");
require("/dat/php/bases.php");
// ...............................................
$accion = $hacer;

// ****************** CUERPO DEL PROGRAMA *****************

		// .........................................
			$link=abrir("juris_carga");
		// .........................................

if ($accion=='inicial' || $accion=='atras') {
if ($accion=='inicial') {
while (strlen($numero)<3) {$numero = '0' . $numero;}
while (strlen($fojas)<3) {$fojas   = '0' . $fojas;}
				$l = $libro .$numero .$otro;
				$f = $fojas;
				$buscar = "select * from sc_fallos where libro='$l' and fojas='$f'";
				}

if ($accion=='atras') {$buscar = "select * from sc_fallos where fallo='$fallo'";}
$result = mysql_query($buscar,$link);
$total = mysql_num_rows($result);
if (1 < $total) {
print("<script>
alert('ERROR...(Nº100)... Más de UN Fallo con el mismo LIBRO Y FOJAS - por favor comuníquese con Ricardo Moyano. Tome nota del LIBRO Y FOJAS QUE HA INGRESADO: LIBRO: $l - $fojas');
llamar(1);
</script>");
exit;}

// ........... HAY UN FALLO PARA MOSTRAR ......

if ($total==1) {
$hay = mysql_fetch_array($result);
$fal = $hay["fallo"];
$di  = $hay["id"];
	$resulta = mysql_query("SELECT * from sc_r_fallos where id_fallo='$di' ",$link);
	$tot  = mysql_num_rows($resulta);
	while ($regis = mysql_fetch_array($resulta)) {
		if ($ll) {$ll .=";";}
		$ll .= $regis["libro"] ."-" .$regis["fojas"];
		}
	
print("<div id='Layer1' style='position:absolute; left:70px; top:0px; width:600px; 
height:360px; z-index:1; background-color: #EBF5F5;layer-background-color: #CCCCCC; 
overflow: auto; border: 2px raise #000000'>\n<br>
<table width='100%' border='1'>
	<tr> <td colspan=4 align=center>FALLO ENCONTRADO - (" .$hay['id'] .")</td>
	<td align=center colspan=3><input type=button class='Botton_chico' name=crear value='Crear Sumario' 
	onclick='javascript:location.href=\"../carga/nuevo_sumario.php?SID=$SID&fallo=" .$hay['fallo'] ."&id=" .$hay['id'] ."\"'>
	<input type=button class='Botton_chico' name=modifica value=Modificar onclick='javascript:
	var modify=window.open(\"../carga/modificaciones.php?SID=$SID&nfallo=$fal&id=$di\",\"Modifica\",\"statusbar=0,toolbar=0,scrollbar=0,width=780,height=570,top=0,left=0\")'>
	</td>
	</tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' rowspan='2' 
		bgcolor='#CCCC99' nowrap><font face='Verdana' size='1'><b>Fecha</b></font></td>
    <td colspan='2' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
		<font face='Verdana' size='1'><b>Libro</b></font></td>
    <td bgcolor='#CCCC99' class='iitabla' align='center' colspan='3' nowrap>
		<font face='Verdana' size='1'><b>Instancia</b></font></td>
    <td bgcolor='#CCCC99' class='iitabla' align='center' rowspan='2' nowrap width='36%'>
		<font face='Verdana' size='1'><b>Fallo N&ordm;</b> </font></td>
  </tr>
  <tr> 
    <td width='12%' class='iitabla' align='center' bgcolor='#CCCCCC' nowrap>
	<font face='Verdana' size='1'>N&ordm;</font></td>
    <td width='13%' class='iitabla' align='center' bgcolor='#CCCCCC' nowrap>
		<font face='Verdana' size='1'>Fojas</font></td>
    <td width='14%' align=center class='iitabla' bgcolor='#CCCCCC' nowrap>
		<font face='Verdana' size='1'>Trib.</font></td>
    <td width='11%' align=center class='iitabla' bgcolor='#CCCCCC' nowrap>
		<font face='Verdana' size='1'>Sala</font></td>
    <td width='11%' align=center class='iitabla' bgcolor='#CCCCCC' nowrap>
		<font face='Verdana' size='1'>Circ.</font></td>

  </tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' nowrap>" 
	.$hay['fecha'] ."</td>
    <td width='12%' align=center class='iitabla'>" .$hay['libro'] ."</td>
    <td width='13%' align=center class='iitabla'>" .$hay['fojas'] ."</td>
    <td width='14%' align=center class='iitabla'>" .$hay['instancia'] ."</td>
    <td width='11%' align=center class='iitabla'>");
	if ($hay['sala']!='') {echo $hay['sala'];} else {echo "**";}
print("</td>
	<td width='11%' align=center class='iitabla'>" .$hay['circunscripcion'] ."</td>
    <td width='36%' align=center class='iitabla'>" .$hay['fallo'] ."</td>
  </tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>N&ordm; Expte.</b></font></td>
    <td colspan='6' class='iitabla'>" .$hay['expediente'] ."</td>
  </tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>Actor</b></font></td>
    <td colspan='6' class='iitabla'>" .strtolower($hay['actor']) ."</td>
  </tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>Demandado</b></font></td>
    <td colspan='6' class='iitabla'>");
	if ($hay['demandado']) {echo strtolower($hay['demandado']);} else {echo "***";}
print("</td>
  </tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>Sobre</b></font></td>
    <td colspan='6' class='iitabla'>");
	if ($hay['objeto']) {echo strtolower($hay['objeto']);} else {echo "***";}
print("</td>
  </tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>Magistrados</b></font></td>
    <td colspan='6' class='iitabla'>" .strtolower($hay['magistrados']) ."</td>
  </tr>
  <tr> 
    <td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>Disidentes</b></font></td>
    <td colspan='6' class='iitabla'>");
	if ($hay['disidentes']) {echo $hay['disidentes'];} else {echo "***";}
print("</td>
  </tr>
  <tr> 
  	<td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>Referencias</b></font></td>
	<td colspan='6' class='iitabla'>");
	// ojo
	if ($ll) {echo $ll;} else {echo "***";}
print("</td>
	</tr>
	<tr>	
    <td width='14%' class='iitabla' align='center' bgcolor='#CCCC99' nowrap>
	<font face='Verdana' size='1'><b>Sumarios</b></font></td>
    <td colspan='6' class='iitabla'>");
$sum = explode('-',$hay['relacionados']);
for ($i=0;$i<count($sum);$i++) {
print("<a href='javascript:void(0)' 
onclick='javascript:sum$i.style.visibility=\"visible\"'>" .$sum[$i] ."</a> - ");}
print("</td></tr></table>\n</div>");

// ******************** DIV PARA SUMARIOS RELACIONADOS ****************************

for ($i=0;$i<count($sum);$i++) {
$bsum = "select * from sc_sumarios where sumario='" .$sum[$i] ."'";
	$re = mysql_query($bsum,$link);
		$ss = mysql_fetch_array($re);
$rsum = "select * from sc_referencias where sumario='" .$sum[$i] ."'";
	$rr = mysql_query($rsum,$link);
	$rtot=mysql_num_rows($rr);

print("<div id=sum$i style='visibility: hidden; position:absolute; left:20px; top:15px; 
width:750px; height:300px; z-index:1; background-color: #FFE8DD; 
layer-background-color: #CCCCCC; border: 2px double #000000; overflow: auto'>
<center><b>VISUALIZACION DE SUMARIOS RELACIONADOS</b>&nbsp;&nbsp;&nbsp;&nbsp;
<input type=button name=cerrar value='Cerrar' onclick='javascript:
sum$i.style.visibility=\"hidden\"'>
<table width='100%' border='1'>
  <tr align='center'> 
    <td bgcolor='#CCCCCC' class='iitabla' width='13%'><b>Fallo N&ordm;</b></td>
    <td bgcolor='#CCCCCC' class='iitabla' width='17%'><b>Sumario N&ordm;</b></td>
    <td bgcolor='#CCCCCC' class='iitabla' width='18%'><b>Fichero</b></td>
    <td bgcolor='#CCCCCC' class='iitabla' width='52%'><b>Materia</b></td>
  </tr>
  <tr> 
    <td align=center class='iitabla' width='13%'>" .$hay['fallo'] ."</td>
    <td align=center class='iitabla' width='17%'>" .$ss['sumario'] ."</td>
    <td align=center class='iitabla' width='18%'>" .$ss['fichero'] ."</td>
    <td align=center class='iitabla' width='52%'>" .$ss['materia'] ."</td>
  </tr>
  <tr align='center'> 
    <td colspan='4' class='iitabla' bgcolor='#CCCCCC'><b>Voces</b> </td>
  </tr>
  <tr> 
    <td colspan='4' class='iitabla'><b>" .$ss['thesauro'] .":</b> " .$ss['voces'] ."</td>
  </tr>
  <tr align='center'> 
    <td colspan='4' class='iitabla' bgcolor='#CCCCCC'><b>Referencias Normativas</b></td>
  </tr>
  <tr> 
    <td colspan='4' class='iitabla'>");
	if (0<$rtot	) {
		for ($a=0;$a<$rtot;$a++) {
		$ref = mysql_fetch_array($rr);
		echo $ref['norma'];
		if ($ref['numero']!=0)		{echo "&nbsp;" .$ref['numero'];}
		if ($ref['articulo']!=0)	{echo " Art.: " .$ref['articulo'] ." " .$ref['tipo'];}
		if ($ref['inciso']!=0)		{echo " Inc.: " .$ref['inciso'];}
		if ($ref['ano']!='') {echo " Año: " .$ref['ano'];}
		if ($ref['provincia']!='')	{echo " Prov.: " .$ref['provincia'];}
		if ($a<$rtot) {echo "<br>";}
		} // for
	} // si hay referencias
print("</td>
  </tr>
  <tr align='center'> 
    <td colspan='4' class='iitabla' bgcolor='#CCCCCC'><b>Texto</b></td>
  </tr>
  <tr> 
    <td class='iitabla' colspan='4'>" .$ss['texto'] ."</td>
  </tr>
</table>
\n</div>");}
} // (=1)

} // total mayor 0

if ($total==0) {
	PRINT("<br><br><br><center><h1>INGRESANDO AL AREA DE NUEVOS FALLOS</h1>\n<br>\n
		<b>Aguarde un momento, por favor....</center></b>
		<form name='sale'>
		<input type='hidden' value=" .$l ." name='libre'>
		<input type=hidden value=" .$f ." name=fojass>
		</form>
		<script>setTimeout('nuevo(sale.libre.value,sale.fojass.value)',2200)</script>");
	}
?>
</body>

</html>
