<?php
$coneccion = "juris_consulta";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
   $SC=$jurisprudencia->Execute("SELECT * FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $SC_numRows=0;
   $SC__totalRows=$SC->RecordCount();
?><?php
   $CC=$jurisprudencia->Execute("SELECT * FROM cc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $CC_numRows=0;
   $CC__totalRows=$CC->RecordCount();
?><?php
   $normas=$jurisprudencia->Execute("SELECT *  FROM juris_norma order by tipo") or DIE($jurisprudencia->ErrorMsg());
   $normas_numRows=0;
   $normas__totalRows=$normas->RecordCount();
?>
<html>
<head>
<title>Consultas de Jurisprudencia</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function ayuda(z) {
if (z=='0') {help.style.visibility='hidden';}
if (z=='1') {help.style.visibility='visible';}
}
function salir() {
location.href="../index.php?usuario=<?php echo $clave;?>";
}
function verifica() {
var estado = 0;

if (form1.cv.checked) {
	if (!form1.voces.value) {estado = 1;}
	}
if (form1.cc.checked) {
	if (!form1.expediente.value && !form1.actor.value && !form1.demandado.value) {estado = 2;}	
	}
if (form1.cn.checked) {
	if (!form1.norma.value && !form1.nnumero.value && !form1.narticulo.value) {estado = 5;}
	}
if (form1.fecha.value == 'otra') {
	if (!form1.ano.value) {estado = 3;}
	}
if (!form1.cv.checked && !form1.cc.checked && !form1.cn.checked) {estado = 4;}
if (estado == 0) {return true;}
else {
	if (estado ==1) {lin="ERROR...\n\nEl campo VOCES no puede estar VACIO.";}
	if (estado ==2) {lin="ERROR...\n\nEs necesario llenar Nº de Expediente, Actor o Demandado.";}
	if (estado ==3) {lin="ERROR...\n\nEs necesario indicar el año a Buscar.";}
	if (estado ==4) {lin="ERROR...\n\nNo es ha Indicado que buscar.";}
	if (estado ==5) {lin="Error...\n\n Debe indicar que Referencias Normativa se deberá buscar.";}
	alert(lin);
	return false;
	}
}
function borra(x) {
if (x==0) {apaga();}
if (x==1 || x==0) {
		form1.voces.value='';
		if (x==1) {form1.voces.focus();}}
if (x==2 || x==0) {
		form1.expediente.value='';
		if (x==2) {form1.expediente.focus();}}
if (x==3 || x==0) {
		form1.actor.value='';
		if (x==3) {form1.actor.focus();}}
if (x==4 || x==0) {
		form1.demandado.value='';
		if (x==4) {form1.demandado.focus();}}
if (x==5 || x==0) {
			form1.norma.value='0';
			form1.nnumero.value='';
			form1.nano.value='';
			}
if (x==6 || x==0) {
			form1.narticulo.value='';
			form1.ninciso.value='';
			}
if (x==0) {
			form1.fecha.value ='0';
			form1.ano.value ='';
			form1.ano.style.visibility='hidden';
			}
}
function apaga() {
			form1.voces.style.visibility = 'hidden';
			form1.expediente.style.visibility = 'hidden';
			form1.actor.style.visibility = 'hidden';
			form1.demandado.style.visibility = 'hidden';
			form1.norma.style.visibility = 'hidden';
			form1.nnumero.style.visibility = 'hidden';
			form1.nano.style.visibility = 'hidden';
			form1.narticulo.style.visibility = 'hidden';
			form1.ninciso.style.visibility = 'hidden';
				form1.bv.style.visibility = 'hidden';
				form1.ayuda_1.style.visibility='hidden';
				form1.bn.style.visibility = 'hidden';
				form1.ba.style.visibility = 'hidden';
				form1.bd.style.visibility = 'hidden';
				form1.bn1.style.visibility = 'hidden';
				form1.bn2.style.visibility = 'hidden';
form1.cv.checked = 0;
form1.cc.checked = 0;
form1.cn.checked = 0;
}
function enciende(zz) {
var lin = "form1." + zz + ".checked=true";
apaga();
eval(lin);
if (zz=='cv') {
				form1.voces.style.visibility='visible';
				form1.voces.focus();
				form1.bv.style.visibility='visible';
				form1.ayuda_1.style.visibility='visible';
			}
if (zz=='cc') {
				form1.expediente.style.visibility = 'visible';
				form1.actor.style.visibility = 'visible';
				form1.demandado.style.visibility = 'visible';
				form1.expediente.focus();
					form1.bn.style.visibility = 'visible';
					form1.ba.style.visibility = 'visible';
					form1.bd.style.visibility = 'visible';
			}
if (zz=='cn') {
				form1.norma.style.visibility = 'visible';
				form1.nnumero.style.visibility = 'visible';
				form1.nano.style.visibility = 'visible';
				form1.narticulo.style.visibility = 'visible';
				form1.ninciso.style.visibility = 'visible';
					form1.bn1.style.visibility = 'visible';
					form1.bn2.style.visibility = 'visible';
			}
}
function chequea(x) {
var chec 	= "form1." + x + ".checked";
var prende 	= "form1." + x + ".checked=1";

if (eval(chec)) {
				eval(prende);
				enciende(x);
				}
 else {apaga(x);}
}
function Vfecha() {
if (form1.fecha.value == 'otra') {
				form1.ano.style.visibility='visible';
				//form1.ano.style.background="#FFFFFF";
				form1.ano.focus();
				}
	else {
			form1.ano.value = '';
			form1.ano.style.visibility='hidden';
			}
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
.ventana_1 {  background-color: #E7DBC2; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
.ventana_2 {  background-color: #AABBB3; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
-->
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="titulos" style="position:absolute; left:239px; top:19px; width:470px; height:37px; z-index:9"> 
  <p align="center"> <font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="4">Sistema 
    de Consultas de Jurisprudencia</font></b><br>
    <font size="2" color="#660000"><b>SUPREMA CORTE - CAMARAS</b></font></font></p>
</div>
<div id="logo" style="position:absolute; left:-9px; top:4px; width:186px; height:70px; z-index:7"><img src="../../../../imagenes/escu_mediano.gif" width="200" height="68"></div>
<div id="titulo2" style="position:absolute; left:30px; top:60px; width:127px; height:15px; z-index:8"> 
  <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="2">Poder 
    Judicial</font></b></font></div>
</div>
<div id="pais" style="position:absolute; left:5px; top:73px; width:171px; height:22px; z-index:5"> 
  <h3 align="center"><img src="../../../../imagenes/bandera.gif" width="150" height="26"></h3>
</div>
<div id="buscar" style="position:absolute; left:27px; top:111px; width:732px; height:300px; z-index:10; background-color: #E7DBC2; layer-background-color: #E7DBC2; border: 1px none #000000" class="ventana_1"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#CBC0AB">
    <tr> 
      <td> 
        <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>Sistema 
          de Consultas de Jurisprudencia - BUSCAR POR:</b></font></div>
      </td>
    </tr>
  </table>
  <br>
  <form name="form1" method="post" action="resultados.php" onSubmit="return verifica()">
    <table width="94%" border="1" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td height="40" width="12%" nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Voces 
          <input type="checkbox" name="cv" value="1" onclick="chequea('cv')" >
          </font></td>
        <td colspan="5" height="40" align="center" valign="middle" nowrap> 
          <p> 
            <input type="text" name="voces" size="70" style="visibility:hidden" value="<?php echo $voces;?>">
            <script>
		  if (form1.voces.value) {form1.cv.checked="1";}
		  if (form1.cv.checked) {form1.voces.style.visibility='visible';}
		  </script>
            <input type="button" name="bv" value="x" style="font-size: 9px; visibility: hidden; background-color:#DAC6BC" onClick="borra(1)" title="Borrar Contenido">
            <script>
		  if (form1.cv.checked) {
		  			form1.bv.style.visibility='visible';
					form1.ayuda_1.style.visibility='visible';
					}
		  </script>
            <br>
            <font face="Arial, Helvetica, sans-serif" size="2"> 
            <input type="button" name="ayuda_1" value="No utilice * en la b&uacute;squeda" style="font-size: 9px; visibility: hidden; background-color:#DAC6BC" onClick="ayuda(1)" title="Ayuda en L&iacute;nea">
            </font></p>
          </td>
      </tr>
      <tr> 
        <td width="12%" rowspan="2" nowrap align="right"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Car&aacute;tula</font> 
          <input type="checkbox" name="cc" value="2" onclick="chequea('cc')">
        </td>
        <td align="center" width="11%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">N&uacute;mero 
          </font></td>
        <td align="center" colspan="2"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Actor</font></td>
        <td align="center" colspan="2"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Demandado</font> 
        </td>
      </tr>
      <tr> 
        <td align="center" width="11%" nowrap> 
          <input type="text" name="expediente" size="10" style="visibility:hidden" value="<?php echo $expediente;?>">
          <input type="button" name="bn" value="x" style="font-size: 9px; visibility: hidden; background-color:#DAC6BC" onclick="borra(2)">
        </td>
        <td align="center" nowrap colspan="2"> 
          <input type="text" name="actor" size="30" style="visibility:hidden" value="<?php echo $actor;?>">
          <input type="button" name="ba" value="x" style="font-size: 9px; visibility: hidden; background-color:#DAC6BC" onclick="borra(3)">
        </td>
        <td align="center" colspan="2" nowrap> 
          <input type="text" name="demandado" size="30" style="visibility:hidden" value="<?php echo $demandado;?>">
          <input type="button" name="bd" value="x" style="font-size: 9px; visibility: hidden; background-color:#DAC6BC" onclick="borra(4)">
          <script>
		  if (form1.expediente.value || form1.actor.value || form1.demandado.value) 
		  		{form1.cc.checked="1";}
		  if (form1.cc.checked) {
		  					form1.expediente.style.visibility='visible';
							form1.actor.style.visibility='visible';
							form1.demandado.style.visibility='visible';
							form1.bn.style.visibility='visible';
							form1.ba.style.visibility='visible';
							form1.bd.style.visibility='visible';
							}
		  </script>
        </td>
      </tr>
      <tr> 
        <td width="12%" align="right" nowrap rowspan="2"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000"> 
          Normativas 
          <input type="checkbox" name="cn" value="3" onclick="chequea('cn')">
          </font></td>
        <td colspan="3"><font color="#660000" face="Arial, Helvetica, sans-serif" size="2">Norma:</font> 
          <select name="norma" style="visibility:hidden">
            <option value="0" checked>..... Seleccione Norma .....</option>
            <?php
  if ($normas__totalRows > 0){
    $normas__index=0;
    $normas->MoveFirst();
    WHILE ($normas__index < $normas__totalRows){
?>
            <OPTION VALUE="<?php echo $normas->Fields("norma")?>"> 
            <?php echo $normas->Fields("tipo");?>
            </OPTION>
            <?php
      $normas->MoveNext();
      $normas__index++;
    }
    $normas__index=0;  
    $normas->MoveFirst();
  }
?>
          </select>
          <br>
        </td>
        <td colspan="2"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">N&uacute;mero:</font> 
          <input type="text" name="nnumero" size="6" maxlength="6" style="visibility:hidden">
          <font color="#660000" face="Arial, Helvetica, sans-serif" size="2">A&ntilde;o:</font> 
          <input type="text" name="nano" size="4" maxlength="4" style="visibility:hidden">
          <input type="button" name="bn1" value="x" style="font-size: 9px; visibility: hidden; background-color:#DAC6BC" onClick="borra(5)">
        </td>
      </tr>
      <tr> 
        <td colspan="5"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Art&iacute;culo: 
          </font> 
          <input type="text" name="narticulo" size="4" maxlength="4" style="visibility:hidden">
          <font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Inciso/apartado:</font> 
          <input type="text" name="ninciso" size="10" style="visibility:hidden">
          <input type="button" name="bn2" value="x" style="font-size: 9px; visibility: hidden; background-color:#DAC6BC" onClick="borra(6)">
        </td>
      </tr>
      <tr> 
        <td colspan="6" align="center" valign="middle"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000"><b>Otras 
          Opciones</b></font></td>
      </tr>
      <tr> 
        <td rowspan="2" align="right" valign="middle"><font face="Arial, Helvetica, sans-serif" size="2"><font color="#660000">Base 
          de Datos</font></font></td>
        <td align="center" width="11%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Suprema 
          Corte </font></td>
        <td align="center" width="26%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">C&aacute;maras</font></td>
        <td align="center" width="17%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Todas</font></td>
        <td align="center" width="11%"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Fecha</font></td>
        <td height="10" nowrap width="23%" align="center"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">Indique 
          A&ntilde;o</font></td>
      </tr>
      <tr> 
        <td align="center" width="11%" height="19"> 
          <input type="radio" name="basec" value="corte" 
				<?php if ($basec=='corte') {echo "checked";}?>
				>
        </td>
        <td align="center" width="26%" height="19"> 
          <input type="radio" name="basec" value="camaras" 
		  <?php if ($basec=='camaras') {echo 'checked';}?>
		  >
        </td>
        <td align="center" width="17%" height="19"> 
          <input type="radio" name="basec" value="todas" disabled="true">
        </td>
        <td align="center" width="11%" height="19"> 
          <select name="fecha" onchange="Vfecha()">
            <option value="0" selected>... Todas ...</option>
            <option value="1979">Desde 1980</option>
            <option value="1989">Desde 1990</option>
            <option value="1999">Desde 2000</option>
            <option value="otra">Otra</option>
          </select>
          <script>
			var ff = "<?php echo $fecha;?>";
			if (ff) {form1.fecha.value = ff;}
				else {form1.fecha.value = '0';}
			</script>
        </td>
        <td height="19" nowrap width="23%" align="center"> 
          <input type="text" name="ano" size="4" maxlength="4" style="visibility:hidden" value="<?php echo $ano;?>">
		<script>
		if (form1.fecha.value == 'otra') {form1.ano.style.visibility='visible';}
		</script>		  
        </td>
      </tr>
      <tr align="center" valign="bottom"> 
        <td colspan="6" height="50"> 
          <input type="hidden" name="nombre" value="<?php echo $nombre?>">
          <input type="hidden" name="clave" value="<?php echo $clave?>">
          <input type="hidden" name="accion" value="buscar">
          <input type="submit" name="Submit" value="Buscar" style="font-size: 9px; background-color:#DAC6BC">
          <input type="button" name="Submit2" value="Borrar" style="font-size: 9px; background-color:#DAC6BC" onclick="borra(0)">
          <input type="button" name="Submit3" value="Salir"style="font-size: 9px; background-color:#DAC6BC" onclick="salir()">
        </td>
      </tr>
    </table>
  </form>
  
</div>
<div id="bienvenida" style="position:absolute; left:332px; top:60px; width:277px; height:17px; z-index:17"> 
  <div align="center"> <font face="Verdana, Arial, Helvetica, sans-serif"> <font size="2"> 
    <?php
  if ($nombre) {echo "<b>Usuario: </b>" .$nombre;}
	?>
    </font> </font> </div>
</div>
<div id="help" style="position:absolute; left:170px; top:177px; width:450px; height:137px; z-index:18; visibility: hidden" class="ventana_2"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td width="98%"> 
        <div align="center"><font face="Arial, Helvetica, sans-serif" size="2" color="#660000"><b>B&uacute;squeda 
          de Jurisprudencia por VOCES JURIDICAS</b></font></div>
      </td>
      <td width="2%" align="center" valign="middle"> 
        <input type="button" name="Submit4" value="x" onclick="ayuda(0)">
      </td>
    </tr>
  </table>
  <br>
  <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <p><font face="Arial, Helvetica, sans-serif" size="2">El sistema de consultas 
          por Voces Jur&iacute;dicas es de escritura directa: </font></p>
        <p align="left"><font face="Arial, Helvetica, sans-serif" size="2">Ej..: 
          </font><font color="#660000" face="Arial, Helvetica, sans-serif" size="2">(a) 
          caducidad instancia - (b) regulación honorarios abogado</font></p>
        <p align="center"><font face="Arial, Helvetica, sans-serif" size="2"><b>No 
          se utilizan s&iacute;mbolos como: <font size="3">* + -.-</font></b></font></p>
      </td>
    </tr>
  </table>
</div>
</body>
</html>
<?php
  $SC->Close();
?><?php
  $CC->Close();
?><?php
  $normas->Close();
?>
