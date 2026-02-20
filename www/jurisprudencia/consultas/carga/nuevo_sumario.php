<?php
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			header("location:index.htm");
			exit;
			}
$coneccion = "juris_carga";
?><?php

  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
  // *** Edit Operations: declare Tables
  $MM_editAction = $PHP_SELF;
  if ($QUERY_STRING) {
    $MM_editAction = $MM_editAction . "?" . $QUERY_STRING;
  }

  $MM_abortEdit = 0;
  $MM_editQuery = "";
?><?php
// *** Insert Record: set Variables

if (isset($MM_insert)){

   // $MM_editConnection = MM_jurisprudencia_STRING;
   $MM_editTable  = "sc_sumarios";
   $MM_editRedirectUrl = "ok_sumarios.php?fallo=$fallo&SID=$SID";
   $MM_fieldsStr = "fallo|value|fichero|value|texto|value|materia|value|principal|value|voces|value";
   $MM_columnsStr = "fallo|',none,''|fichero|',none,''|texto|',none,''|materia|',none,''|thesauro|',none,''|voces|',none,''";

  // create the $MM_fields and $MM_columns arrays
   $MM_fields = explode("|", $MM_fieldsStr);
   $MM_columns = explode("|", $MM_columnsStr);
  
  // set the form values
  for ($i=0; $i+1 < sizeof($MM_fields); ($i=$i+2)) {
    $MM_fields[$i+1] = $$MM_fields[$i];
 }

  // append the query string to the redirect URL
  if ($MM_editRedirectUrl && $QUERY_STRING && (strlen($QUERY_STRING) > 0)) {
    $MM_editRedirectUrl .= ((strpos($MM_editRedirectUrl, '?') == false)?"?":"&") . $QUERY_STRING;
  }
}
?><?php
// *** Insert Record: construct a sql insert statement and execute it
if (isset($MM_insert)) {
   // create the sql insert statement
  $MM_tableValues = "";
  $MM_dbValues = "";
  for ( $i=0; $i+1 < sizeof($MM_fields); ($i=$i+2)) {
    $formVal = $MM_fields[$i+1];
    $MM_typesArray = explode(",", $MM_columns[$i+1]);
    $delim = $MM_typesArray[0];
    if($delim=="none") $delim="";
    $altVal = $MM_typesArray[1];
    if($altVal=="none") $altVal="";
    $emptyVal = $MM_typesArray[2];
    if($emptyVal=="none") $emptyVal="";
    if ($formVal == "" || !isset($formVal)) {
      $formVal = $emptyVal;
    }
    else {
      if ($altVal != "") {
        $formVal = $altVal;
      }
      else if ($delim == "'") { // escape quotes
        $formVal = $delim . $formVal . $delim;
        //$formVal = "'" . str_replace("'","\'",$formVal) . "'";
      }
      else {
        $formVal = $delim . $formVal . $delim;
      }
    }
    if ($i == 0) {
      $MM_tableValues = $MM_tableValues . $MM_columns[$i];
      $MM_dbValues = $MM_dbValues . $formVal;
    }
    else {
      $MM_tableValues = $MM_tableValues . "," . $MM_columns[$i];
      $MM_dbValues = $MM_dbValues . "," . $formVal;
    }
  }
  $MM_editQuery = "insert into " . $MM_editTable . " (" . $MM_tableValues . ") values (" . $MM_dbValues . ")";
  if ($MM_abortEdit!=1) {
    // execute the insert
    $queryrs = $jurisprudencia->Execute($MM_editQuery) or DIE($jurisprudencia->ErrorMsg());
// colocar el nuevo sumario en el fallo
$falloss=$jurisprudencia->Execute("SELECT * FROM sc_fallos where fallo='$fallo'") or DIE($jurisprudencia->ErrorMsg());
$sumarios=$jurisprudencia->Execute("SELECT max(sumario) as ultimo FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
$sum = $sumarios->Fields("ultimo");
$link=$jurisprudencia->_connectionID;
	$rel = $falloss->Fields("relacionados");
	if ($rel) {$rel = $falloss->Fields("relacionados") ."-" .$sum;}
		else {$rel = $sum;}
$agrega = "update sc_fallos set relacionados='" .$rel ."' where fallo='" .$fallo ."'";
$result=mysql_query($agrega,$link);
$falloss->Close();
$sumarios->Close();
if ($result) {
    if ($MM_editRedirectUrl) {header ("Location: $MM_editRedirectUrl");}
	}
  }
}
?><?php
//   $sumarios=$jurisprudencia->Execute("SELECT * FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
//   $sumarios_numRows=0;
//   $sumarios__totalRows=$sumarios->RecordCount();
?><?php
   $materia=$jurisprudencia->Execute("SELECT * FROM sc_materia") or DIE($jurisprudencia->ErrorMsg());
   $materia_numRows=0;
   $materia__totalRows=$materia->RecordCount();
?><?php
//   $voces=$jurisprudencia->Execute("SELECT * FROM sc_voces") or DIE($jurisprudencia->ErrorMsg());
//   $voces_numRows=0;
//   $voces__totalRows=$voces->RecordCount();
?>
<html>
<head>
<title>crea sumario nuevo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function Tecla() {
if (event.keyCode==13) {event.returnValue=false;}
}
function Salir() {
var fallo = "<?php echo $fallo;?>";
location.href = "../php/carga.php?hacer=atras&fallo=" + fallo + "&SID=" + SID;
}

function crea_voz() {
var arch ="nueva_voz.php?origen=nuevo&SID=" + SID;
var set="statusbar=0,toolbar=0,scrollbar=0,width=780,height=500,top=0,left=0";
window.open(arch,"crea_voz",set);
}

function muestra() {
thesauru.style.visibility="visible";
uno.style.visibility = "hidden";
form2.svoces.focus();
}
function buscar() {
var archivo = "selecciona_voces.php?SID=" + SID + "&voces=" + form2.svoces.value;
var opcion = "toolbar=no,scrollbars=no,statusbar=no,top=10,left=10,width=600,height=400";
var ventana=window.open(archivo,"listados",opcion);
}

function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->

function MM_findObj(n, d) { //v4.0
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && document.getElementById) x=document.getElementById(n); return x;
}

function MM_showHideLayers() { //v3.0
  var i,p,v,obj,args=MM_showHideLayers.arguments;
  for (i=0; i<(args.length-2); i+=3) if ((obj=MM_findObj(args[i]))!=null) { v=args[i+2];
    if (obj.style) { obj=obj.style; v=(v=='show')?'visible':(v='hide')?'hidden':v; }
    obj.visibility=v; }
}
//-->
</script>
<style type="text/css">
<!--
.dialogos {  background-color: #000099}
div {  background-color: #CCCCCC; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
-->
</style>
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="uno" style="position:absolute; left:18px; top:10px; width:730px; height:344px; z-index:2"> 
  <table border="0" width="104%">
    <tr> 
      <td align="center" bgcolor="#000099" class="dialogos"><font color="#FFFFFF">INGRESO 
        DE SUMARIO NUEVO</font></td>
    </tr>
  </table>
  <form method="POST" action="<?php echo $MM_editAction?>" name="form1">
    <table border=0 cellpadding=2 cellspacing=0 align="center" bgcolor="#CCCCCC" width="581">
      <tr valign="baseline"> 
        <td nowrap align="center" valign="baseline" class="unnamed1" width="98"> 
          <p><font size="2" face="Arial, Helvetica, sans-serif">Nº Fallo:</font></p>
        </td>
        <td nowrap> 
          <?
echo "<b>$fallo</b>";
?>
        </td>
        <td align="center"> Texto / Abstract</td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="center" valign="baseline" class="unnamed1" width="98"> 
          <p><font size="2" face="Arial, Helvetica, sans-serif">Materia:</font></p>
        </td>
        <td nowrap> 
          <select name="materia" tabindex="1">
            <option value="" selected>..SELECCIONE MATERIA..</option>
            <?php
  if ($materia__totalRows > 0){
    $materia__index=0;
    $materia->MoveFirst();

    WHILE ($materia__index < $materia__totalRows){
?>
            <option value="<?php echo $materia->Fields("materia")?>"> 
            <?php echo strtolower($materia->Fields("materia"));?>
            </option>
            <?php
      $materia->MoveNext();
      $materia__index++;
    }
    $materia__index=0;  
    $materia->MoveFirst();
  }
?>
          </select>
        </td>
        <td rowspan="4" align="center" width="255"> 
          <textarea name="texto" cols="45" rows="13" tabindex="5"></textarea>
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="center" valign="baseline" class="unnamed1" width="98"> 
          <p><font size="2" face="Arial, Helvetica, sans-serif">Voz Principal:</font></p>
        </td>
        <td nowrap> 
          <input type="text" name="principal" size="35" onclick="muestra()" tabindex="2">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="center" valign="baseline" class="unnamed1" width="98"> 
          <p><font size="2" face="Arial, Helvetica, sans-serif">Fichero:</font></p>
        </td>
        <td nowrap> 
          <input type="text" name="fichero" value="" size="35" tabindex="3">
        </td>
      </tr>
      <tr> 
        <td nowrap align="center" valign="middle" class="unnamed1" height="53" width="98"> 
          <p>Voces Jur&iacute;dicas</p>
          <p><font size="2" face="Times New Roman, Times, serif" color="#666666">Separe 
            Voces con GUIONES</font></p>
        </td>
        <td nowrap valign="top" height="53"> 
          <textarea name="voces" cols="30" rows="8" tabindex="4"></textarea>
        </td>
      </tr>
      <tr valign="bottom"> 
        <td nowrap align="center" colspan="3" height="2"> 
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="hidden" name="MM_insert" value="true">
          <input type="submit" value="Guardar" name="submit" tabindex="6" class="Botton_chico">
          <input type="reset" value="Borrar" name="submit2" class="Botton_chico">
          <input type="button" value="Cancelar" name="submit22" onclick="Salir()" class="Botton_chico">
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="thesauru" style="position:absolute; left:146px; top:108px; width:325px; height:154px; z-index:4; background-color: #CCCCCC; layer-background-color: #CCCCCC; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" bgcolor="#000099"><b><font color="#FFFFFF">BUSCADOR DE 
        VOCES - THESAURUS</font></b></td>
    </tr>
  </table>
  <br>
  <table border="1" align="center" cellpadding="0" cellspacing="0" width="90%" height="80">
    <tr align="center" valign="middle"> 
      <td height="105"> 
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
          <tr> 
            <td align="center">Escriba la voz o parte de ella</td>
          </tr>
          <tr> 
            <td align="center"> 
              <form name="form2">
                <input type="text" name="svoces" onkeypress="Tecla()">
              </form>
              
            </td>
          </tr>
          <tr>
            <td align="center"> 
              <input type="button" name="aceptar" value="Buscar" onClick="buscar()" >
              <input type="button" name="cancelar" value="Cancelar" onClick="MM_showHideLayers('uno','','show','thesauru','','hide')">
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
<p>&nbsp;</p>
</body>
</html>
<?php
//  $sumarios->Close();
?><?php
  $materia->Close();
?><?php
//  $voces->Close();
?>
