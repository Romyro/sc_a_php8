<?php
/**
		................. VARIABLES DE INGRESO .................
		$SID = session actia
		........................................................
**/
	$coneccion = "juris_carga";
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
   $voces=$jurisprudencia->Execute("SELECT voces  FROM sc_voces  WHERE voces like('%$voces%') group by voces  ORDER BY voces") or DIE($jurisprudencia->ErrorMsg());
   $voces_numRows=0;
   $voces__totalRows=$voces->RecordCount();
?><?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $voces_numRows = $voces_numRows + $Repeat1__numRows;
?>
<html>
<head>
<title>buscador voces</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";
function creavoz() {
location.href="crea_voz.php?SID=" + SID;
}
function sale() {
opener.form2.svoces.value='';
opener.form2.svoces.focus();
window.close();
}
function acepta(str) {
if ('<?php echo $origen;?>' == 'modifica') {
	opener.form1.thesauro.value = str;
	opener.Fsumarios.style.visibility='visible';
	opener.contenedor.style.visibility='visible';
	opener.thesaurus.style.visibility='hidden';
	opener.form2.svoces.value = '';
	window.close();

	}
else {
	opener.form1.principal.value = str;
	opener.uno.style.visibility='visible';
	opener.thesauru.style.visibility='hidden';
	opener.form2.svoces.value = '';
	window.close();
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
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000" class="ventana_buttonface" >
<div id="Layer1" style="position:absolute; left:225px; top:63px; width:338px; height:320px; z-index:1; overflow: auto"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#0000FF">
    <tr>
      <td class="Letra_Verdana_10"><font color="#FFFFFF">Voces Encontradas</font></td>
    </tr>
  </table>
  <table width="90%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr bgcolor="#A6C4E1"> 
      <td bgcolor="#A6C4E1" class="Letra_10"> 
        <div align="center">Selecci&oacute;n de Voces</div>
      </td>
    </tr>
    <?php while (($Repeat1__numRows-- != 0) && (!$voces->EOF)) 
   { 
?>
    <tr bgcolor="#CFDFEF"> 
      <td bgcolor="#CFDFEF" class="Letra_10"> 
        <a href="javascript:acepta('<?php echo $voces->Fields("voces")?>')"> 
        <?php echo $voces->Fields("voces")?>
        </a> </td>
    </tr>
    <?php
  $Repeat1__index++;
  $voces->MoveNext();
}
?>
  </table>
</div>
<div id="Layer2" style="position:absolute; left:13px; top:130px; width:201px; height:134px; z-index:2" class="ventana_ayuda"> 
  <div align="center"> 
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr> 
        <td class="Letra_10" colspan="2"><b>* </b>Seleccione una Voz pulsando 
          sobre la misma.</td>
      </tr>
      <tr> 
        <td class="Letra_10" colspan="2"><b>*</b> Pulse sobre cancelar para salir 
          sin seleccionar voces.</td>
      </tr>
      <tr> 
        <td class="Letra_10" colspan="2">&nbsp;</td>
      </tr>
      <tr align="center"> 
        <td class="Letra_10" height="51"> 
          <input type="button" name="Button2" value="Cancelar" onClick="sale()" class="Botton_chico">
        </td>
        <td class="Letra_10" height="51"> 
          <input type="button" name="Button" value="Crear Voz" onClick="creavoz()" class="Botton_chico">
        </td>
      </tr>
    </table>
  </div>
</div>
<div id="Layer3" style="position:absolute; left:75px; top:6px; width:380px; height:12px; z-index:3" class="Letra_Verdana_12"> 
  <div align="center"><b>VOCES PRINCIPALES</b></div>
</div>
</body>
</html>
<?php
  $voces->Close();
?>
