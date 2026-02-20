<?php
error_reporting(E_ALL);
// Variables de ingreso: usuario || clave; ***
if(isset($Vid)){ 
	$us = $Vid;
	$id = $Vid;
}
$coneccion = "juris_consulta";


?>
<?php

  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../adodb/adodb.inc.php");
  require("./../../../Connections/jurisprudencia.php");
?>
<?php
if (isset($lin)){
   $ingreso=$jurisprudencia->Execute("SELECT * FROM extraer_usuarios $lin") or DIE($jurisprudencia->ErrorMsg());
   $ingreso_numRows=0;
   $ingreso__totalRows=$ingreso->RecordCount(); 
   }
?>
<?php
if(isset($det)){
   $Detalle=$jurisprudencia->Execute("SELECT * FROM extraer_detalle $det") or DIE($jurisprudencia->ErrorMsg());
   $Detalle_numRows=0;
   $Detalle__totalRows=$Detalle->RecordCount();
}
?>
<?php
   $TSCorte=$jurisprudencia->Execute("SELECT count(*)  FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $TSCorte_numRows=0;
   $TSCorte__totalRows=$TSCorte->RecordCount();
?>
<?php
   $TSCam=$jurisprudencia->Execute("SELECT count(*)  FROM cc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $TSCam_numRows=0;
   $TSCam__totalRows=$TSCam->RecordCount();
?>
<?php
if ($clave && $usuario) {
	$lin = " WHERE usuario_1='$usuario' and clave_1='$clave' ";
   $ingreso=$jurisprudencia->Execute("SELECT * FROM extraer_usuarios $lin") or DIE($jurisprudencia->ErrorMsg());
   $ingreso_numRows=0;
   $ingreso__totalRows=$ingreso->RecordCount();
	$us = $ingreso->Fields("id"); 
	$det = " WHERE usuario='$us' ORDER BY ingreso DESC";
   $Detalle=$jurisprudencia->Execute("SELECT * FROM extraer_detalle $det") or DIE($jurisprudencia->ErrorMsg());
   $Detalle_numRows=0;
   $Detalle__totalRows=$Detalle->RecordCount();
   }
?>
<?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $Detalle_numRows = $Detalle_numRows + $Repeat1__numRows;
?>
<html>
<head>
<title>Estad&iacute;sticas Usuarios Externos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function transfiere(x) {
var usuario = "<?php echo $usuario;?>";
var id="<?php echo $us;?>";
var accion ="";
if (x==1) {accion = "camara";}
if (x==2) {accion = "corte";}
if (x==3) {accion = "todo";}
location.href = "archivos/transfiere.php?accion=" + accion + "&usuario=" + usuario + "&id=" + id;
}
function extraer(x) {
var usuario = "<?php echo $usuario;?>";
var clave = "<?php echo $clave;?>";
if (x==1) {var tabla='cam';}
if (x==2) {var tabla='cor';}
var id="<?php echo $us;?>";
location.href="extraer.php?id=" + id + "&tabla=" + tabla + "&usuario=" + usuario + "&clave=" + clave;
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_showHideLayers() { //v3.0
  var i,p,v,obj,args=MM_showHideLayers.arguments;
  for (i=0; i<(args.length-2); i+=3) if ((obj=MM_findObj(args[i]))!=null) { v=args[i+2];
    if (obj.style) { obj=obj.style; v=(v=='show')?'visible':(v='hide')?'hidden':v; }
    obj.visibility=v; }
}
//-->
</script>
<link rel="stylesheet" href="../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="error" style="position:absolute; left:200px; top:181px; width:419px; height:131px; z-index:2; visibility: hidden" class="ventana_ayuda"> 
  <p align="center"> <b><font color="#660000">... ERROR ...</font></b><br>
    <br>
    <font face="Arial, Helvetica, sans-serif" size="2">Usuario y/o Clave no encontrado.<br>
    Por favor ingrese nuevamente el nombre de usuario y clave de acceso.- </font> 
  </p>
  <hr width="80%">
  <div align="center"> 
    <input type="button" name="Button" value="Salir" onclick="javascript:location.href='index.php'">
  </div>
</div>
<div id="grafico" style="position:absolute; left:19px; top:20px; width:750px; height:480px; z-index:1; background-image: url(../imagenes/error.gif); layer-background-image: url(../imagenes/error.gif); border: 1px none #000000; visibility: hidden"></div>
<div id="ingreso" style="position:absolute; left:221px; top:125px; width:491px; height:297px; z-index:3; overflow: auto; visibility: hidden" class="ventana_marcos"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" bgcolor="#CFD2C8" colspan="2"><font face="Arial, Helvetica, sans-serif" size="2"><b>Bienvenidos 
        a Inform&aacute;tica Documental - Poder Judicial, Mendoza</b></font></td>
    </tr>
  </table>
  <br>
  <table width="71%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center" colspan="4"><font face="Arial, Helvetica, sans-serif" size="2"><b><font color="#660000">Total 
        de Sumarios al :</font></b> <b> 
        <?php
	  echo date("d-m-Y / H:i:s");
	  ?>
        </b> </font></td>
    </tr>
    <tr> 
      <td align="center" colspan="2"><font face="Arial, Helvetica, sans-serif" size="2"><b>Base 
        de C&aacute;maras</b></font></td>
      <td align="center" colspan="2"><font face="Arial, Helvetica, sans-serif" size="2"><b>Base 
        de Corte</b></font></td>
    </tr>
    <tr> 
      <td align="center" width="27%" height="20"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $TSCam->Fields("count(*)")?>
        </font></td>
      <td align="center" width="16%" height="20" valign="middle"> 
        <input type="button" name="Button" value="Extraer" style="font-size:9px; background:#A5B9C9" onclick="extraer(1);MM_showHideLayers('Icamara','','show')">
      </td>
      <td align="center" width="41%" height="20"> <font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $TSCorte->Fields("count(*)")?>
        </font></td>
      <td align="center" width="16%" height="20" valign="middle"> 
        <input type="button" name="Button2" value="Extraer" style="font-size:9px; background:#A5B9C9"  onclick="extraer(2);MM_showHideLayers('Icorte','','show')">
      </td>
    </tr>
  </table>
  <br>
  <table width="87%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr align="center"> 
      <td colspan="3"><b><font face="Arial, Helvetica, sans-serif" size="2" color="#660000">
      Usuario:</font><font face="Arial, Helvetica, sans-serif" size="2"> 
        <?php echo $ingreso->Fields("nusuario")?>
        </font></b></td>
    </tr>
    <tr align="center"> 
      <td width="20%"><b><font face="Arial, Helvetica, sans-serif" size="2">Fecha</font></b></td>
      <td width="38%"><b><font face="Arial, Helvetica, sans-serif" size="2">Base 
        Consultada</font></b></td>
      <td width="42%"><b><font face="Arial, Helvetica, sans-serif" size="2">Total 
        sumarios extra&iacute;dos</font></b></td>
    </tr>
    <?php while (($Repeat1__numRows-- != 0) && (!$Detalle->EOF)) 
   { 
?>
    <tr align="center"> 
      <td width="20%"> 
        <?php 
		list($yy,$mm,$dd) = explode("-",$Detalle->Fields("ingreso"));
		echo $dd ."-" .$mm ."-" .$yy;
		?>
      </td>
      <td width="38%"> 
        <?php echo $Detalle->Fields("base")?>
      </td>
      <td width="42%"> 
        <?php echo $Detalle->Fields("total_extraccion")?>
      </td>
    </tr>
    <?php
  $Repeat1__index++;
  $Detalle->MoveNext();
}
?>
  </table>
  <br>
</div>
<div id="ayuda" style="position:absolute; left:9px; top:124px; width:209px; height:251px; z-index:11; visibility: hidden" class="ventana_ayuda"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center">Como bajar archivos</td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td height="157"> 
        <table width="98%" border="0" cellspacing="0" cellpadding="0">
          <tr> 
            <td height="116">
              <p align="justify"><font size="2" face="Arial, Helvetica, sans-serif"><b>1.</b> 
                Extraer informaci&oacute;n: Pulse sobre el bot&oacute;n &quot;Extraer&quot; 
                de la base que corresponda.<br>
                <b>2.</b> En la ventana de Informaci&oacute;n seleccione &quot;Transferir&quot;, 
                este proceso puede demorar algunos minutos ya que se genera un 
                archivo .zip con toda la informaci&oacute;n de las bases seleccionadas 
                y posteriormente activa la transferencia del archivo compactado 
                .zip</font></p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
<div id="barrita" style="position:absolute; left:277px; top:78px; width:399px; height:15px; z-index:10"><img src="../../../imagenes/viejas/separ.gif" width="398" height="17"></div>
<div id="titulos" style="position:absolute; left:190px; top:4px; width:574px; height:37px; z-index:9"> 
  <p align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="4"> 
    <font color="#660000">INFORMATICA DOCUMENTAL</font></font><b><font size="4"><br>
    PODER JUDICIAL, MENDOZA</font></b><br>
    <font size="2"><b>Jurisprudencia de Corte y C&aacute;maras</b></font></font></p>
</div>
<div id="titulo2" style="position:absolute; left:30px; top:62px; width:127px; height:15px; z-index:8"> 
  <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="2">Poder 
    Judicial</font></b></font></div>
</div>
<div id="logo" style="position:absolute; left:-9px; top:4px; width:186px; height:70px; z-index:7"><font size="2" face="Arial, Helvetica, sans-serif"> 
  </font><img src="../../../imagenes/escu_mediano.gif" width="200" height="68"></div>
<div id="pais" style="position:absolute; left:9px; top:75px; width:171px; height:22px; z-index:5"> 
  <h3 align="center"><img src="../../../imagenes/bandera.gif" width="150" height="26"></h3>
</div>
<div id="Icorte" style="position:absolute; left:274px; top:250px; width:342px; height:111px; z-index:12; visibility: hidden" class="ventana_consultas"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td align="center"><font color="#660000" size="2" face="Arial, Helvetica, sans-serif">Un 
        momento por favor.....</font></td>
    </tr>
  </table>
  <br>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td colspan="2" align="center"><b><font size="2" face="Arial, Helvetica, sans-serif">Generando 
        archivos de Jurisprudencia de Corte</font></b></td>
    </tr>
  </table>
  <table width="30%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td width="49%"><b><font face="Arial, Helvetica, sans-serif" size="2">cofal</font></b></td>
      <td width="51%"><b><font face="Arial, Helvetica, sans-serif" size="2">.txt</font></b></td>
    </tr>
    <tr> 
      <td width="49%"><b><font face="Arial, Helvetica, sans-serif" size="2">cosum</font></b></td>
      <td width="51%"><b><font face="Arial, Helvetica, sans-serif" size="2">.txt</font></b></td>
    </tr>
    <tr> 
      <td width="49%"><b><font face="Arial, Helvetica, sans-serif" size="2">coref</font></b></td>
      <td width="51%"><b><font face="Arial, Helvetica, sans-serif" size="2">.txt</font></b></td>
    </tr>
  </table>
</div>
<div id="Itransfiere" style="position:absolute; left:274px; top:250px; width:342px; height:63px; z-index:12; visibility: hidden" class="ventana_consultas"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"><font color="#660000" size="2" face="Arial, Helvetica, sans-serif">Un 
        momento por favor.....</font></td>
    </tr>
  </table>
  <br>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td colspan="2" align="center"><b><font size="2" face="Arial, Helvetica, sans-serif">Generando 
        archivos Zip y Transfiriendo</font></b></td>
    </tr>
  </table>
  
</div>
<div id="Icamara" style="position:absolute; left:274px; top:250px; width:342px; height:111px; z-index:12; visibility: hidden" class="ventana_consultas"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"><font color="#660000" size="2" face="Arial, Helvetica, sans-serif">Un 
        momento por favor.....</font></td>
    </tr>
  </table>
  <br>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td colspan="2" align="center"><b><font size="2" face="Arial, Helvetica, sans-serif">Generando 
        archivos de Jurisprudencia de C&aacute;mara</font></b></td>
    </tr>
  </table>
  <table width="30%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td width="49%"><b><font face="Arial, Helvetica, sans-serif" size="2">cafal</font></b></td>
      <td width="51%"><b><font face="Arial, Helvetica, sans-serif" size="2">.txt</font></b></td>
    </tr>
    <tr> 
      <td width="49%"><b><font face="Arial, Helvetica, sans-serif" size="2">casum</font></b></td>
      <td width="51%"><b><font face="Arial, Helvetica, sans-serif" size="2">.txt</font></b></td>
    </tr>
    <tr> 
      <td width="49%" height="18"><b><font face="Arial, Helvetica, sans-serif" size="2">caref</font></b></td>
      <td width="51%" height="18"><b><font face="Arial, Helvetica, sans-serif" size="2">.txt</font></b></td>
    </tr>
  </table>
</div>

<div id="informe" style="position:absolute; left:9px; top:124px; width:209px; height:276px; z-index:11; visibility: hidden" class="ventana_ayuda"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center"><font size="2" face="Arial, Helvetica, sans-serif" color="#660000"><b>Archivos 
        Generados</b><br>
        <?php
		echo date("d-m-Y  h:m:s");
		
		?>
        </font></td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td height="157"> 
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr> 
            <td align="center" bgcolor="#B4C2BD"><font size="2" face="Arial, Helvetica, sans-serif"><font color="#660000"><b>Archivos 
              de C&aacute;mara</b></font></font></td>
          </tr>
          <tr> 
            <td><font size="2" face="Arial, Helvetica, sans-serif"> 
    <?php
	$abre=opendir('/dat/www/documental/jurisprudencia/descarga/archivos');
	$Ecam = 0;
	while (($file = readdir($abre))!==false) {
			if (substr($file,-3) =="txt") {
				$pos = strpos($file,"_");
				$us = substr($file,0,$pos);
				if ($us == $id) {
					if (substr($file,3,2) =="ca") {
					$Ecam = 1;
						if (substr($file,2) =='cafal.txt') {echo $file ." - Fallos<br>";}
						if (substr($file,2) =='casum.txt') {echo $file ." - Sumarios<br>";}
						if (substr($file,2) =='caref.txt') {echo $file ." - Referencias Norm.<br>";}
						} // fin del ca
					}	// fin del id				
				} // fin del txt
			} // fin del while
	closedir($abre); 
	  ?>
              </font></td></tr>
	<?php
		if ($Ecam== 1) { ?>
              
          <tr> 
            <td align="center" height="37"> <a href="javascript:transfiere(1)" onClick="MM_showHideLayers('Itransfiere','','show')"><font face="Arial, Helvetica, sans-serif" size="2">Transferir 
              C&aacute;mara</font></a></td>
			  </tr>
		<?php } ?>
			  
          
          <tr> 
            <td align="center" bgcolor="#B4C2BD"><font size="2" face="Arial, Helvetica, sans-serif" color="#660000"><b>Archivos 
              de Corte</b></font></td>
          </tr>
          <tr> 
            <td height="4"><font size="2" face="Arial, Helvetica, sans-serif"> 
              <?php
	$abre=opendir('/dat/www/documental/jurisprudencia/descarga/archivos');
	$Ecor = 0;
	while (($file = readdir($abre))!==false) {
			if (substr($file,-3) =="txt") {
			$pos = strpos($file,"_");
			$us = substr($file,0,$pos);
			if ($us == $id) {
				if (substr($file,3,2) =="co") {
					$Ecor = 1;
					if (substr($file,2) =='cofal.txt') {echo $file ." - Fallos<br>";}
					if (substr($file,2) =='cosum.txt') {echo $file ." - Sumarios<br>";}
					if (substr($file,2) =='coref.txt') {echo $file ." - Referencias Norm.<br>";}
					}
				}					
				}
			}
	closedir($abre); 
	  ?>
              </font></td></tr> 
	<?php
		if ($Ecor == 1) { ?>
              <tr>
			  
            <td align="center" height="38"> <a href="javascript:transfiere(2)" onClick="MM_showHideLayers('Itransfiere','','show')">Transferir 
              Corte</a></td>
          	</tr>
		<?php } ?><?php
		$Etotal = $Ecam + $Ecor;
		if ($Etotal == 2) { ?>
          <tr> 
            <td align="center" height="2" valign="bottom"><hr>
              <input type="button" name="Button32" value="Transferir Todo" onClick="transfiere(3);MM_showHideLayers('Itransfiere','','show')" style="font-size:9px">
              </td>
          </tr>
		<?php } ?>
        </table>
      </td>
    </tr>
  </table>
</div>
<?php
	if ($ingreso__totalRows ==0) {
		echo "<script>";
		echo "error.style.visibility   = 'visible';";
		echo "grafico.style.visibility = 'visible';";
		echo "ayuda.style.visibility = 'hidden';";
		echo "</script>";
		}
else {
		echo "<script>";
		echo "ingreso.style.visibility = 'visible';";
		echo "ayuda.style.visibility = 'visible';";
		echo "</script>";
if(!isset($accion)){$accion="extraer"; }
		if ($accion == "extraer") {
			echo "<script>";
			echo "informe.style.visibility = 'visible';";
			echo "ayuda.style.visibility = 'hidden';";
			echo "location.href='archivos/" .$activar ."'";
			echo "</script>";
			}
		
		}
?><?php
if(isset($estado)){ ?>
	<!--if ($estado) { ?> -->
<script>
//informe.style.visibility = "visible";
//ayuda.style.visibility = "hidden";
</script>
<?php } ?>


</body>
</html>
<?php
  $ingreso->Close();
?>
<?php
  $Detalle->Close();
?>
<?php
  $TSCorte->Close();
?>
<?php
  $TSCam->Close();
?>
