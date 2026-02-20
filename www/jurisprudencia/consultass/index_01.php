<?php
$coneccion = "juris_consulta";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../adodb/adodb.inc.php");
  require("./../../../Connections/jurisprudencia.php");
?><?php
   $Camara_fallos=$jurisprudencia->Execute("SELECT count(*) as total_fallos  FROM cc_fallos") or DIE($jurisprudencia->ErrorMsg());
   $Camara_fallos_numRows=0;
   $Camara_fallos__totalRows=$Camara_fallos->RecordCount();
?><?php
   $Camara_sumarios=$jurisprudencia->Execute("SELECT count(*) as total_sumarios  FROM cc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $Camara_sumarios_numRows=0;
   $Camara_sumarios__totalRows=$Camara_sumarios->RecordCount();
?><?php
   $Corte_fallos=$jurisprudencia->Execute("SELECT count(*) as total_fallos  FROM sc_fallos") or DIE($jurisprudencia->ErrorMsg());
   $Corte_fallos_numRows=0;
   $Corte_fallos__totalRows=$Corte_fallos->RecordCount();
?><?php
   $Corte_sumarios=$jurisprudencia->Execute("SELECT count(*) as total_sumarios  FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $Corte_sumarios_numRows=0;
   $Corte_sumarios__totalRows=$Corte_sumarios->RecordCount();
?><?php
   $Digesto_AC=$jurisprudencia->Execute("SELECT count(*)  FROM acres where tipo_fallo='lac'") or DIE($jurisprudencia->ErrorMsg());
   $Digesto_AC_numRows=0;
   $Digesto_AC__totalRows=$Digesto_AC->RecordCount();
?><?php
   $Digesto_resoluciones=$jurisprudencia->Execute("SELECT count(*)  FROM acres where tipo_fallo='lrp' OR tipo_fallo='lra'") or DIE($jurisprudencia->ErrorMsg());
   $Digesto_resoluciones_numRows=0;
   $Digesto_resoluciones__totalRows=$Digesto_resoluciones->RecordCount();
?><?php
   $Digesto_autos=$jurisprudencia->Execute("SELECT count(*)  FROM aa_fallos ") or DIE($jurisprudencia->ErrorMsg());
   $Digesto_autos_numRows=0;
   $Digesto_autos__totalRows=$Digesto_autos->RecordCount();
?><?php
   $usuarios=$jurisprudencia->Execute("SELECT *  FROM usuarios  WHERE documento = '$usuario'") or DIE($jurisprudencia->ErrorMsg());
   $usuarios_numRows=0;
   $usuarios__totalRows=$usuarios->RecordCount();
?><?php
$Unombre = $usuarios->Fields("nombre");
$Uclave = $usuarios->Fields("documento");
?><?php
$T_camaras = $Camara_fallos->Fields("total_fallos") + $Camara_sumarios->Fields("total_sumarios");
$T_corte   = $Corte_fallos->Fields("total_fallos") +  $Corte_sumarios->Fields("total_sumarios");
$T_digesto = $Digesto_AC->Fields("count(*)") + $Digesto_resoluciones->Fields("count(*)") + $Digesto_autos->Fields("count(*)");

?>
<html>
<head>
<title>sistema de consultas de jurisprudencia</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
<!--
function veresta() {
estadistica.style.visibility="visible";
}
function cerrar() {
estadistica.style.visibility="hidden";
infcorte.style.visibility="hidden";
infcamara.style.visibility="hidden";
infdigesto.style.visibility="hidden";
}
function activar(x) {
cerrar();
if (x==0) {veresta();}
if (x==1) {infcorte.style.visibility='visible';}
if (x==2) {infcamara.style.visibility='visible';}
if (x==3) {infdigesto.style.visibility='visible';}
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_nbGroup(event, grpName) { //v3.0
  var i,img,nbArr,args=MM_nbGroup.arguments;
  if (event == "init" && args.length > 2) {
    if ((img = MM_findObj(args[2])) != null && !img.MM_init) {
      img.MM_init = true; img.MM_up = args[3]; img.MM_dn = img.src;
      if ((nbArr = document[grpName]) == null) nbArr = document[grpName] = new Array();
      nbArr[nbArr.length] = img;
      for (i=4; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
        if (!img.MM_up) img.MM_up = img.src;
        img.src = img.MM_dn = args[i+1];
        nbArr[nbArr.length] = img;
    } }
  } else if (event == "over") {
    document.MM_nbOver = nbArr = new Array();
    for (i=1; i < args.length-1; i+=3) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = (img.MM_dn && args[i+2]) ? args[i+2] : args[i+1];
      nbArr[nbArr.length] = img;
    }
  } else if (event == "out" ) {
    for (i=0; i < document.MM_nbOver.length; i++) {
      img = document.MM_nbOver[i]; img.src = (img.MM_dn) ? img.MM_dn : img.MM_up; }
  } else if (event == "down") {
    if ((nbArr = document[grpName]) != null)
      for (i=0; i < nbArr.length; i++) { img=nbArr[i]; img.src = img.MM_up; img.MM_dn = 0; }
    document[grpName] = nbArr = new Array();
    for (i=2; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = img.MM_dn = args[i+1];
      nbArr[nbArr.length] = img;
  } }
}

function MM_callJS(jsStr) { //v2.0
  return eval(jsStr)
}

function MM_openBrWindow(theURL,winName,features) { //v2.0
features = "top=50,letf=50";
  window.open(theURL,winName,features);
}
//-->
</script>
<style type="text/css">
<!--
.tabla { clip:   rect(   ); text-indent: 3pt; border-style: outset; border-top-width: 2px; border-right-width: 2px; border-bottom-width: 2px; border-left-width: 2px; background-color: #CC9999}
.celda { border-style: outset; border-top-width: 1px; border-right-width: 1px; border-bottom-width: 1px; border-left-width: 1px}
-->
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000" onLoad="MM_preloadImages('../imagenes/consultas_camaras_r1_c2_f3.gif','../imagenes/consultas_camaras_r1_c2_f2.gif','../imagenes/consultas_digesto_r2_c2_f3.gif','../imagenes/consultas_digesto_r2_c2_f2.gif','../imagenes/consultas_corte_r1_c2_f3.gif','../imagenes/consultas_corte_r1_c2_f2.gif')">
<div id="corte" style="position:absolute; left:161px; top:91px; width:77px; height:80px; z-index:1"> 
  <table border="0" cellpadding="0" cellspacing="0" width="90">
    <!-- fwtable fwsrc="consultas_corte.png" fwbase="consultas_corte.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
    <tr> 
      <td><img src="../imagenes/spacer.gif" width="7" height="1" border="0" name="undefined_2"></td>
      <td><img src="../imagenes/spacer.gif" width="75" height="1" border="0" name="undefined_2"></td>
      <td><img src="../imagenes/spacer.gif" width="8" height="1" border="0" name="undefined_2"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="1" border="0" name="undefined_2"></td>
    </tr>
    <tr> 
      <td rowspan="2"><img name="consultas_corte_r1_c1" src="../imagenes/consultas_corte_r1_c1.gif" width="7" height="111" border="0"></td>
      <td><a href="buscar/consultas.php?basec=corte&clave=<?php echo $Uclave;?>&nombre=<?php echo $Unombre?>" onMouseOut="MM_nbGroup('out');"  onMouseOver="MM_nbGroup('over','consultas_corte_r1_c2','../imagenes/consultas_corte_r1_c2_f2.gif','../imagenes/consultas_corte_r1_c2_f3.gif',1);"  onClick="MM_nbGroup('down','navbar1','consultas_corte_r1_c2','../imagenes/consultas_corte_r1_c2_f3.gif',1);" ><img name="consultas_corte_r1_c2" src="../imagenes/consultas_corte_r1_c2.gif" width="75" height="75" border="0" onMouseOver="MM_callJS('activar(1)')" onMouseOut="MM_callJS('activar(0)')" alt="Ingreso a Corte"></a></td>
      <td rowspan="2"><img name="consultas_corte_r1_c3" src="../imagenes/consultas_corte_r1_c3.gif" width="8" height="111" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="75" border="0" name="undefined_2"></td>
    </tr>
    <tr> 
      <td><img name="consultas_corte_r2_c2" src="../imagenes/consultas_corte_r2_c2.gif" width="75" height="36" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="36" border="0" name="undefined_2"></td>
    </tr>
  </table>
</div>
<div id="camara" style="position:absolute; left:342px; top:92px; width:75px; height:93px; z-index:1"> 
  <table border="0" cellpadding="0" cellspacing="0" width="90">
    <!-- fwtable fwsrc="consultas_camaras.png" fwbase="consultas_camaras.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
    <tr> 
      <td><img src="../imagenes/spacer.gif" width="7" height="1" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="77" height="1" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="6" height="1" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="1" border="0"></td>
    </tr>
    <tr> 
      <td rowspan="2"><img name="consultas_camaras_r1_c1" src="../imagenes/consultas_camaras_r1_c1.gif" width="7" height="104" border="0"></td>
      <td><a href="buscar/consultas.php?basec=camaras&clave=<?php echo $Uclave;?>&nombre=<?php echo $Unombre?>%20" onMouseOut="MM_nbGroup('out');"  onMouseOver="MM_nbGroup('over','consultas_camaras_r1_c2','../imagenes/consultas_camaras_r1_c2_f2.gif','../imagenes/consultas_camaras_r1_c2_f3.gif',1);"  onClick="MM_nbGroup('down','navbar1','consultas_camaras_r1_c2','../imagenes/consultas_camaras_r1_c2_f3.gif',1);" ><img name="consultas_camaras_r1_c2" src="../imagenes/consultas_camaras_r1_c2.gif" width="77" height="77" border="0" onMouseOver="MM_callJS('activar(2)')" onMouseOut="MM_callJS('activar(0)')" alt="Ingreso a C&aacute;maras"></a></td>
      <td rowspan="2"><img name="consultas_camaras_r1_c3" src="../imagenes/consultas_camaras_r1_c3.gif" width="6" height="104" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="77" border="0"></td>
    </tr>
    <tr> 
      <td><img name="consultas_camaras_r2_c2" src="../imagenes/consultas_camaras_r2_c2.gif" width="77" height="27" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="27" border="0"></td>
    </tr>
  </table>
</div>
<div id="digesto" style="position:absolute; left:539px; top:92px; width:71px; height:103px; z-index:1"> 
  <table border="0" cellpadding="0" cellspacing="0" width="85">
    <!-- fwtable fwsrc="consultas_digesto.png" fwbase="consultas_digesto.gif" fwstyle="Dreamweaver" fwdocid = "742308039" fwnested="0" -->
    <tr> 
      <td><img src="../imagenes/spacer.gif" width="4" height="1" border="0" name="undefined_3"></td>
      <td><img src="../imagenes/spacer.gif" width="80" height="1" border="0" name="undefined_3"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="1" border="0" name="undefined_3"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="1" border="0" name="undefined_3"></td>
    </tr>
    <tr> 
      <td colspan="3"><img name="consultas_digesto_r1_c1" src="../imagenes/consultas_digesto_r1_c1.gif" width="85" height="1" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="1" border="0" name="undefined_3"></td>
    </tr>
    <tr> 
      <td rowspan="2"><img name="consultas_digesto_r2_c1" src="../imagenes/consultas_digesto_r2_c1.gif" width="4" height="102" border="0"></td>
      <td><a href="digesto/index.php"><img name="consultas_digesto_r2_c2" src="../imagenes/consultas_digesto_r2_c2.gif" width="80" height="73" border="0" onMouseOver="MM_callJS('activar(3)')" onMouseOut="MM_callJS('activar(0)')" alt="Ingreso al Digesto Administrativo"></a></td>
      <td rowspan="2"><img name="consultas_digesto_r2_c3" src="../imagenes/consultas_digesto_r2_c3.gif" width="1" height="102" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="73" border="0" name="undefined_3"></td>
    </tr>
    <tr> 
      <td><img name="consultas_digesto_r3_c2" src="../imagenes/consultas_digesto_r3_c2.gif" width="80" height="29" border="0"></td>
      <td><img src="../imagenes/spacer.gif" width="1" height="29" border="0" name="undefined_3"></td>
    </tr>
  </table>
</div>
<div id="logo" style="position:absolute; left:-9px; top:4px; width:186px; height:70px; z-index:7"><img src="../../../imagenes/escu_mediano.gif" width="200" height="68"></div>
<div id="titulo2" style="position:absolute; left:30px; top:60px; width:127px; height:15px; z-index:8"> 
  <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="2">Poder 
    Judicial</font></b></font></div>
</div>
<div id="pais" style="position:absolute; left:5px; top:73px; width:171px; height:22px; z-index:5"> 
  <h3 align="center"><img src="imagenes/bandera.gif" width="150" height="26"></h3>
</div>
<div id="titulos" style="position:absolute; left:239px; top:19px; width:470px; height:37px; z-index:9"> 
  <p align="center"> <font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="4">Sistema 
    de Consultas de Jurisprudencia</font></b><br>
    <font size="2" color="#660000"><b>Suprema Corte-Cámaras-Digesto Administrativo</b></font></font> 
  </p>
</div>
<div id="linea" style="position:absolute; left:238px; top:59px; width:471px; height:14px; z-index:10"> 
  <hr>
</div>
<div id="infdigesto" style="position:absolute; left:154px; top:245px; width:597px; height:144px; z-index:12; visibility: hidden"> 
  <p align="center"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#660000"><u>Acordadas 
    - Autos Administrativos - Resoluciones de Presidencia</u></font></b></p>
  <dl> 
    <ul>
      <li>Se podr&aacute; consultar la Base de C&aacute;maras a partir de las 
        Voces principales y sub-voces.</li>
      <li>B&uacute;squeda Libre.</li>
      <li>Localice informaci&oacute;n por n&uacute;mero de acordada, resoluci&oacute;n, 
        fecha, etc.</li>
      <li>Podr&aacute; marcar los resultados para imprimirlos posteriormente.</li>
    </ul>
    <br>
    <hr>
  </dl>
</div>
<div id="infcorte" style="position:absolute; left:123px; top:245px; width:613px; height:144px; z-index:12; visibility: hidden"> 
  <p align="center"><b><font color="#660000"><u><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Jurisprudencia 
    - Suprema Corte</font></u></font></b></p>
  <dl> 
    <ul>
      <li>Se podr&aacute; consultar la Base de Corte a partir del Thesauro (voces 
        principales y sub-voces).</li>
      <li>B&uacute;squeda Libre.</li>
      <li>B&uacute;squeda avanzada filtrando la informaci&oacute;n por n&uacute;mero 
        de expediente, car&aacute;tula, fecha, Sala, etc.</li>
      <li>Podr&aacute; marcar los resultados para imprimirlos posteriormente.</li>
    </ul>
    <br>
    <hr>
  </dl>
</div>
<div id="estadistica" style="position:absolute; left:162px; top:270px; width:634px; height:83px; z-index:14; visibility: hidden"> 
  <p align="justify"><font size="2">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;En el nuevo 
    sistema de JURISPRUDENCIA usted dispone de una nueva opción en el &nbsp;menú 
    principal<br>
    &nbsp;&nbsp;&nbsp;&nbsp; <b>"PERSONALIZADA"</b>.&nbsp; En ella encontrará 
    un listado de las consultas que usted &nbsp;haya guardado pre-<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;viamente.&nbsp; Este beneficio es solo para 
    &nbsp;usuarios registrados. &nbsp;Si a&uacute;n no lo &nbsp;ha hecho &nbsp;Reg&iacute;strese 
    aqu&iacute;..<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; La registraci&oacute;n es gratuita y &nbsp;sin 
    condicionamiento alguno, solo deber&aacute; ingresar su nombre y apellido<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; y elegir una clave de ingreso. Aconsejamos 
    utilizar el documento de identidad como clave de ingreso.</font></p>
  <table border="0" cellspacing="0" cellpadding="0" width="91%">
    <tr> 
      <td width="7%" bgcolor="#D9DBD7">&nbsp;</td>
      <td width="26%" align="center" nowrap bgcolor="#D9DBD7"><b><font size="2">&nbsp;&nbsp;</font></b><font size="2" color="#660000">Jurisprudencia 
        Suprema Corte</font><b><font size="2">&nbsp;&nbsp;</font></b></td>
      <td width="3%" align="center" nowrap bgcolor="#D9DBD7"></td>
      <td width="25%" align="center" nowrap bgcolor="#D9DBD7"><b><font size="2">&nbsp;&nbsp;</font></b><font size="2" color="#660000">Jurisprudencia 
        de C&aacute;maras &nbsp;&nbsp;</font></td>
      <td width="4%" align="center" bgcolor="#D9DBD7"></td>
      <td colspan="2" align="center" bgcolor="#D9DBD7"><font size="2" color="#660000">Digesto 
        Administrativo</font></td>
      <td align="center" width="2%" bgcolor="#D9DBD7">&nbsp;&nbsp;</td>
    </tr>
    <tr> 
      <td width="7%" bgcolor="#EAE4E1" align="right"><font size="2" color="#660000">Fallos:</font></td>
      <td width="26%" align="center"><font size="2"> 
        <?php echo $Corte_fallos->Fields("total_fallos")?>
        </font></td>
      <td width="3%" bgcolor="#D9DBD7" align="center"></td>
      <td width="25%" align="center"><font size="2"> 
        <?php echo $Camara_fallos->Fields("total_fallos")?>
        </font></td>
      <td width="4%" bgcolor="#D9DBD7"></td>
      <td width="15%" nowrap align="right" bgcolor="#EBF0F3"><font size="2" color="#660000">Acordadas:</font></td>
      <td width="27%" align="center"><font size="2"> 
        <?php echo $Digesto_AC->Fields("count(*)")?>
        </font></td>
      <td width="2%" align="center" bgcolor="#D9DBD7"></td>
    </tr>
    <tr> 
      <td width="7%" bgcolor="#EAE4E1" align="right" height="2"><font size="2" color="#660000">Sumarios:</font></td>
      <td width="26%" align="center" height="2"><font size="2"> 
        <?php echo $Corte_sumarios->Fields("total_sumarios")?>
        </font></td>
      <td width="3%" align="center" bgcolor="#D9DBD7" height="2"></td>
      <td width="25%" align="center" height="2"><font size="2"> 
        <?php echo $Camara_sumarios->Fields("total_sumarios")?>
        </font></td>
      <td width="4%" bgcolor="#D9DBD7"></td>
      <td width="15%" nowrap height="2" align="right" bgcolor="#EBF0F3"><font size="2" color="#660000">Resoluciones:</font></td>
      <td width="27%" align="center" height="2"><font size="2"> 
        <?php echo $Digesto_resoluciones->Fields("count(*)")?>
        </font></td>
      <td width="2%" align="center" height="2" bgcolor="#D9DBD7"></td>
    </tr>
    <tr> 
      <td width="7%" bgcolor="#EAE4E1" align="center" height="11"><b><font size="2">***</font></b></td>
      <td width="26%" align="center" height="11"><font size="2">*** </font></td>
      <td width="3%" align="center" bgcolor="#D9DBD7" height="11"></td>
      <td width="25%" align="center" height="11"><font size="2">*** </font></td>
      <td width="4%" bgcolor="#D9DBD7" height="11"></td>
      <td width="15%" nowrap align="right" bgcolor="#EBF0F3" height="11"><font size="2" color="#660000">Autos:</font></td>
      <td width="27%" align="center" height="11"><font size="2"> 
        <?php echo $Digesto_autos->Fields("count(*)")?>
        </font></td>
      <td width="2%" align="center" bgcolor="#D9DBD7" height="11"></td>
    </tr>
    <tr> 
      <td width="7%" bgcolor="#D9DBD7" align="right"><b><font size="2" color="#660000">Totales:</font></b></td>
      <td width="26%" align="center" bgcolor="#D9DBD7"><b><font size="2"> 
        <?
echo "<b>$T_corte</b>";
?>
        </font></b></td>
      <td width="3%" align="center" bgcolor="#D9DBD7"><b></b></td>
      <td width="25%" align="center" bgcolor="#D9DBD7"><b><font size="2"> 
        <?
echo "<b>$T_camaras</b>";
?>
        </font></b></td>
      <td width="4%" bgcolor="#D9DBD7"><b></b></td>
      <td width="15%" nowrap align="right" bgcolor="#D9DBD7"><b><font size="2" color="#660000">Total:</font></b></td>
      <td width="27%" align="center" bgcolor="#D9DBD7"><b><font size="2"> 
        <?
echo "<b>$T_digesto</b>";
?>
        </font></b></td>
      <td width="2%" align="center" bgcolor="#D9DBD7"></td>
    </tr>
  </table>
</div>
<div id="menu" style="position:absolute; left:1px; top:150px; width:141px; height:209px; z-index:15; visibility: hidden"> 
  <table border="0" cellpadding="0" cellspacing="2" width="97%" align="center" class="tabla">
    <tr> 
      <td class="celda" width="100%"  valign="middle" align="center" height="6"><font size="2"><a href="javascript:void(0)" onClick="MM_openBrWindow('registro.php?accion=registrado','Registro','width=600,height=450')">Usuarios 
        Registrados</a></font></td>
    </tr>
    <tr> 
      <td class="celda" width="100%"  valign="middle" align="center" height="6"><font size="2"><a href="javascript:void(0)" onClick="MM_openBrWindow('registro.php','Registro','width=600,height=450')">Registrarse 
        Ahora </a></font></td>
    </tr>
    <tr> 
      <td width="100%"  valign="middle" align="center" height="6"></td>
    </tr>
    <tr> 
      <td width="100%"  valign="middle" align="center" height="6"> <font size="1">*** 
        </font><font size="2"><b>Buscar por </b><font size="1">***</font><b> </b></font> 
      </td>
    </tr>
    <tr> 
      <td  valign="top" height="6" onmouseout="javascript:this.style.background='#CC9999'"  onmouseover="javascript:this.style.background='#CCCCCC'" id="1" class="celda"> 
        <font size="2"> Thesauro</font></td>
    </tr>
    <tr> 
      <td  valign="top" height="6" onmouseout="javascript:this.style.background='#CC9999'"  onmouseover="javascript:this.style.background='#CCCCCC'" id="1" class="celda">&nbsp;</td>
    </tr>
    <tr> 
      <td  valign="middle" height="22" onmouseout="javascript:this.style.background='#CC9999'"  onmouseover="javascript:this.style.background='#CCCCCC'" id="1" align="center"><font size="2"><b>Personalizada</b></font></td>
    </tr>
    <tr> 
      <td  valign="top" height="6" onmouseout="javascript:this.style.background='#CC9999'"  onmouseover="javascript:this.style.background='#CCCCCC'" id="1" class="celda"> 
        <font size="2"> 
        <?php 
		if ($usuarios->Fields("documento")) {echo "Mis Búsquedas";}
		else {echo "<center>*****</center>";}
		?>
        </font> </td>
    </tr>
  </table>
</div>
<div id="bienvenida" style="position:absolute; left:332px; top:70px; width:277px; height:17px; z-index:17"> 
  <div align="center"> <font face="Verdana, Arial, Helvetica, sans-serif"> <font size="2"> 
    <?php
  if ($usuarios->Fields("nombre")) {echo "<b>Bienvenido </b>" .$usuarios->Fields("nombre");}
	?>
    </font> </font> </div>
</div>
<script>veresta()</script>
<div id="infcamara" style="position:absolute; left:123px; top:245px; width:597px; height:144px; z-index:12; visibility: hidden"> 
  <p align="center"><b><font color="#660000"><u><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Jurisprudencia 
    - C&aacute;maras: Civiles, Laborales, Penales</font></u></font></b></p>
  <dl> 
    <ul>
      <li>Se podr&aacute; consultar la Base de C&aacute;maras a partir del Thesauro 
        (voces principales y sub-voces).</li>
      <li>B&uacute;squeda Libre.</li>
      <li>B&uacute;squeda avanzada filtrando la informaci&oacute;n por n&uacute;mero 
        de expediente, car&aacute;tula, fecha, por c&aacute;mara espec&iacute;fica, 
        etc.</li>
      <li>Podr&aacute; marcar los resultados favorables para imprimirlos posteriormente.</li>
    </ul>
    <br>
    <hr>
  </dl>
</div>
</body>
</html>
<?php
  $Camara_fallos->Close();
?><?php
  $Camara_sumarios->Close();
?><?php
  $Corte_fallos->Close();
?><?php
  $Corte_sumarios->Close();
?><?php
  $Digesto_AC->Close();
?><?php
  $Digesto_resoluciones->Close();
?><?php
  $Digesto_autos->Close();
?><?php
  $usuarios->Close();
?>
