<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
/*mysql_select_db($database_juris_carga, $juris_carga);
$query_prueba = "SELECT * FROM dvds_unidades";
$prueba = mysql_query($query_prueba, $juris_carga) or die(mysql_error());
$row_prueba = mysql_fetch_assoc($prueba);
$totalRows_prueba = mysql_num_rows($prueba);
*/
mysql_select_db($database_juris_carga, $juris_carga);
$query_sql_dvds = "SELECT * FROM dvds";
$sql_dvds = mysql_query($query_sql_dvds, $juris_carga) or die(mysql_error());
$row_sql_dvds = mysql_fetch_assoc($sql_dvds);
$totalRows_sql_dvds = mysql_num_rows($sql_dvds);

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Resultados de su Consulta ...:: Audiencias ::...</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<link href="../funciones/ventanas_estilos.css" rel="stylesheet" type="text/css">
<script language="javascript" src="../funciones/funciones.js"></script>
<script language="JavaScript" type="text/JavaScript">
<!--
var contrae = 0;
var filas = "103" * 1;
var filas = filas + 1;
arra = new Array();
for (i=1;i< filas;i++) {arra["M"+i] = 0;}

function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);

function Salir() {
location.href = "../index.php?accion=camaras";
return;
}

function Ocultar(x,y) {
var fil = "M" + x;
var dis = '';
	if (y == 0) {dis = 'none';}
	document.getElementById(fil).style.display = dis;
	}

var vmostrar = 0;
function Mostrar(x) {
if (arra["M"+x] == 0) {
		//if (vmostrar != 0) {Ocultar(vmostrar,0);}
		Ocultar(x,1);
		arra["M"+x] = 1;
		}
else {
		Ocultar(x,0);
		arra["M"+x] = 0;
		}
}

function Expandir() {
var mensaje = new Array();
	mensaje[0] = "Contraer";
	mensaje[1] = "Expandir";
var i;
var dis = '';
for (i==1;i<filas;i++) {
	if (arra["M"+i] == 0) {document.getElementById("M"+i).style.display = '';}
}
if (contrae == 0) {
		dis = '';var c = 1;
		for (i=1;i< filas;i++) {arra["M"+i] = 1;}
		}
if (contrae == 1) {
		dis = 'none';
		var c = 0;
		for (i=1;i< filas;i++) {arra["M"+i] = 0;}
		}
	
for (i=1;i<filas;i++) {
	document.getElementById("M"+i).style.display = dis;
	} // fin del for
document.getElementById("E1").innerHTML = mensaje[contrae];
contrae = c;
}
//-->
</script>
</head>

<body>

<div id="resultados" style="position:absolute; left:11px; top:103px; width:762px; height:93px; z-index:2">
  <table id="tabla" width="100%"  border="0" cellpadding="0" cellspacing="2" class="Letra_Verdana_8">
    <tr>
      <td colspan="9"><table width="100%"  border="0" cellpadding="0" cellspacing="0" class="Letra_Verdana_8">
          <tr>
            <td width="13%" height="18" nowrap><strong>Rango solicitado:&nbsp;</strong></td>

            <td width="28%">&nbsp;17-04-2000 <=> 17-05-2007</td>
            <td width="14%" align="center" >&nbsp;</td>
            <td width="14%" align="center" >&nbsp;</td>
            <td width="19%" align="center" >&nbsp;</td>
            <td width="12%" align="center" class="Celda_Menu" id="E1" onclick="Expandir()" onmouseover="MenuSobre(this.id)"  onmouseout="MenuSobre(this.id)">Expandir</td>
          </tr>
          <tr>

            <td height="18" colspan="6" nowrap>
			
			<table width="100%"  border="0" cellpadding="0" cellspacing="0" class="Letra_Verdana_8">
              <tr>
                <td align="right" bgcolor="#F3F3F3"><span class="borde_inferior"><em><strong>Total de Audiencias ( <b>SEPTIMA camaras en lo criminal</b>):&nbsp;</strong></em></span></td>
                <td align="right" bgcolor="#F3F3F3"><span class="borde_inferior"><em><em><strong>103</strong></em></em></span></td>
              </tr>
            </table></td>
          </tr>

      </table>
	  </td>
    </tr>
	
    <tr align="center" bgcolor="#DFDFFF">
      <td width="4%"><strong>#</strong></td>
      <td width="30%"><strong>Título</strong></td>
      <td width="20%"><strong>Autor/es</strong></td>
      <td width="15%"><strong>Ubicación</strong></td>
	  <td width="15%"><strong>Formato</strong></td>
      <td width="10%"><strong>Copias</strong></td>
      <td width="6%"><strong>Ver</strong></td>
    </tr>
    
	<?php do { ?>
	<tr id="F1" onMouseOver="Ccolor(this.id)" onMouseOut="Ccolor(this.id)">
      <td height="20" align="center" bgcolor="#DFDFFF" class="borde_inferior"><?php echo $row_sql_dvds['id_dvd']; ?></td>
      <td align="center" class="borde_inferior"><?php echo $row_sql_dvds['titulo']; ?></td>
      <td align="center" class="borde_inferior"><?php echo $row_sql_dvds['autor']; ?></td>
      <td class="borde_inferior"><?php echo $row_sql_dvds['ubicacion']; ?></td>
      <td class="borde_inferior"><?php echo $row_sql_dvds['formato']; ?></td>
      <td align="center" class="borde_inferior"><?php echo $row_sql_dvds['copias']; ?></td>
      <td id="1" align="center" class="borde_inferior" onClick="Mostrar(this.id)"><img src="../imagenes/ver_ficha.gif" alt="Ver Detalle Completo" width="16" height="14" class="cursor_mano"></td>
    </tr>
		
    <tr id="M1" style="display:'none'">
      <td height="20" colspan="8">
    
	  	<table width="85%"  border="0" align="center" cellpadding="0" cellspacing="3" class="Letra_Verdana_8">
          <tr align="center" bgcolor="#F3F3F3">
            <td colspan="3"><em></em><em></em></td>
          </tr>
          <tr>
            <td width="24%" align="right" valign="middle" bgcolor="#F3F3F3" class="borde_inferior"><em><strong>Unidad:&nbsp;</strong></em></td>
            <td width="76%" nowrap class="borde_inferior"></td>
          </tr>             
		      
          <tr>
            <td align="center">&nbsp; </td>
            <td colspan="2" align="center">&nbsp;</td>
          </tr>
          <tr>
            <td colspan="3"><hr></td>
          </tr>
    
   	  </table></td>
    </tr>
    <?php } while ($row_sql_dvds = mysql_fetch_assoc($sql_dvds)); ?>


    <tr>
      <td colspan="9" align="right">&nbsp;</td>
    </tr>
    <tr bgcolor="#999999">
      <td colspan="7" align="right" bgcolor="#F3F3F3" class="borde_inferior"><em><strong>Total de Audiencias ( <b>SEPTIMA camaras en lo criminal</b>):&nbsp;</strong></em></td>

      <td colspan="2" align="center" bgcolor="#F3F3F3" class="borde_inferior"><em><strong>103</strong></em></td>
    </tr>
    <tr>
      <td colspan="7" align="right">&nbsp;</td>
      <td colspan="2" align="center">&nbsp;</td>
    </tr>
    <tr>
      <td colspan="9"><table width="40%"  border="0" align="right" cellpadding="0" cellspacing="0" class="Letra_Verdana_8">

        <tr>
          <td colspan="2" align="center" class="borde_inferior">&nbsp;</td>
          </tr>
        <tr align="center" valign="middle">
          <td width="48%" height="26" class="borde_inferior"><a href="#"><img src="../imagenes/subir.jpg" alt="Inicio de P&aacute;gina" width="14" height="16" border="0"> Subir </a></td>
          <td width="52%" class="borde_inferior"><a href="javascript:Salir()"><img src="../imagenes/salir.png" alt="Salir" width="14" height="16" border="0">&nbsp;Men&uacute; Principal</a></td>

          </tr>
      </table></td>
    </tr>
  </table>
  <br>
  <table width="100%"  border="0" cellpadding="0" cellspacing="0" class="Letra_Verdana_8">
    <tr>
      <td height="65" valign="top">Sr. Usuario: La direcci&oacute;n de Inform&aacute;tica del Poder Judicial le informa que la recopilaci&oacute;n de informaci&oacute;n se realiza en forma autom&aacute;tica todos los d&iacute;as entre 14hs. y 15horas.&nbsp;Por lo tanto los Debates fijados durante el d&iacute;a de la fecha aparecer&aacute;n en el listado a partir de las 15 horas.</td>

    </tr>
    <tr>
      <td><table width="100%"  border="0" align="center" cellpadding="0" cellspacing="0" class="Letra_Verdana_8">
        <tr>
          <td width="30%"><hr></td>
          <td width="34%" align="center"><img src="../imagenes/debates_peq.png" width="255" height="58"></td>
          <td width="36%"><hr></td>
        </tr>
      </table></td>

    </tr>
  </table>
  <br>
</div>
<script>
InsertFecha();
</script>	

</body>
</html>
<?php
mysql_free_result($sql_dvds);
?>
