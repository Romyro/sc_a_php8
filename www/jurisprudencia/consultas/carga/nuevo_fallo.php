<?php
/**
	................ VARIABLE DE INGRESO .........................
			$SID : sesion activa;
	..............................................................
**/
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			header("location:index.htm");
			exit;
			}
header("Cache-Control: no-cache, must-revalidate");           // HTTP/1.1
header("Pragma: no-cache");                                 // HTTP/1.0  
$coneccion = "juris_carga";
$alta = date("Y-m-d H:i:s");
// en la declaracion:$MM_editRedirectUrl = "../php/carga.php?hacer=atras&fallo=$ffal";
// en la salida		:$MM_editRedirectUrl = "../php/carga.php?hacer=atras&fallo=$ffal";

require("/dat/php/biblioteca.php");
?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php
header("Cache-Control: no-cache, must-revalidate");           // HTTP/1.1
header("Pragma: no-cache");                                 // HTTP/1.0  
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
   $MM_editTable  = "sc_fallos";
   $MM_editRedirectUrl = "crear_oref.php?SID=$SID&alta=$alta&fallo=$ffal";
   $MM_fieldsStr = "fecha|value|expediente|value|actor|value|demandado|value|objeto|value|magistrados|value|disidentes|value|publicacion|value|sala|value|tipo|value|libro|value|fojas|value|alta|value";
   $MM_columnsStr = "fecha|',none,NULL|expediente|',none,''|actor|',none,''|demandado|',none,''|objeto|',none,''|magistrados|',none,''|disidentes|',none,''|publicacion|',none,''|sala|',none,''|tipo|',none,''|libro|',none,''|fojas|',none,''|alta|',none,''";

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
// *** Bloqueo de Tablas ***
	$link=abrir("juris_carga");
	$bloqueo ="lock TABLES sc_numfal READ, sc_numfal WRITE, sc_fallos WRITE";
	$result = mysql_query($bloqueo,$link);
	$num_fal=$jurisprudencia->Execute("SELECT * FROM sc_numfal where ano='$ano'") or DIE($jurisprudencia->ErrorMsg());
		$nnum = $num_fal->Fields("numero") + 1;
		$ffal = substr($ano,2,2) .$num_fal->Fields("numero");
		$agrega = "update sc_fallos set fallo='$ffal' where libro='$libro' and fojas='$fojas'";
	$result = mysql_query($agrega,$link);
    	$cambia = "update sc_numfal set numero='$nnum' where ano='$ano'";
	$result = mysql_query($cambia,$link);
		$desbloqueo = "unlock tables";
		$result = mysql_query($desbloqueo,$link);

	$MM_editRedirectUrl = "crear_oref.php?SID=$SID&alta=$alta&fallo=$ffal";

	if ($MM_editRedirectUrl) {
      header ("Location: $MM_editRedirectUrl");		
    }
  }
}
?><?php
   $fallos=$jurisprudencia->Execute("SELECT * FROM sc_fallos") or DIE($jurisprudencia->ErrorMsg());
   $fallos_numRows=0;
   $fallos__totalRows=$fallos->RecordCount();
?><?php
   $num_fal=$jurisprudencia->Execute("SELECT * FROM sc_numfal") or DIE($jurisprudencia->ErrorMsg());
   $num_fal_numRows=0;
   $num_fal__totalRows=$num_fal->RecordCount();
?><?php
   $instancia=$jurisprudencia->Execute("SELECT * FROM juris_origen") or DIE($jurisprudencia->ErrorMsg());
   $instancia_numRows=0;
   $instancia__totalRows=$instancia->RecordCount();
?>
<html>
<head>
<title>crear fallo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";
function salir() {
location.href="carga.php?SID=" + SID;
}
function checa() {
f1.tipo.value = f1.stipo.value;
var estado = 0;
var lib = f1.libro.value;
if (lib.indexOf('S') >= 0 && f1.tipo.value=='A') {estado = 1;}
if (lib.indexOf('A') >= 0 && f1.tipo.value =='S') {estado = 1;}
if (lib.indexOf('A') >= 0 && f1.tipo.value =='P') {estado = 1;}
if (!f1.tipo.value) {estado = 2;}
if (estado ==1) {
		alert("ERROR....\nEl TIPO DE FALLO no coincide con el Libro del FALLO");}
if (estado ==2) {alert("ERROR... El campo Tipo no puede estar EN BLANCO");}
}
function carga() {
var estado=0;
var dd = f1.dia.value;
var mm = f1.mes.value;
var yy = f1.ano.value;
if (dd && mm && yy) {f1.fecha.value=yy + '/' + mm + '/' + dd;}
	else {f1.fecha.value='** fecha **';}
f1.dia.focus();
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

function MM_validateForm() { //v4.0
  var i,p,q,nm,test,num,min,max,errors='',args=MM_validateForm.arguments;
  for (i=0; i<(args.length-2); i+=3) { test=args[i+2]; val=MM_findObj(args[i]);
    if (val) { nm=val.name; if ((val=val.value)!="") {
      if (test.indexOf('isEmail')!=-1) { p=val.indexOf('@');
        if (p<1 || p==(val.length-1)) errors+='- '+nm+' debe contener una dirección de e-mail.\n';
      } else if (test!='R') {
        if (isNaN(val)) errors+='- '+nm+' debe contener un NUMERO.\n';
        if (test.indexOf('inRange') != -1) { p=test.indexOf(':');
          min=test.substring(8,p); max=test.substring(p+1);
          if (val<min || max<val) errors+='- '+nm+' debe contener un NUMERO entre '+min+' y '+max+'.\n';
    } } } else if (test.charAt(0) == 'R') errors += '- '+nm+' es requerido.\n'; }
  } if (errors) alert('ERROR..............:\n'+errors);
  document.MM_returnValue = (errors == '');
}
//-->
</script>
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000" onload="carga()";>
<div id="cargafallo" style="position:absolute; left:88px; top:0px; width:555px; height:310px; z-index:2"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#AAB4B7">
    <tr>
      <td align="center"><font color="#FFFFFF" size="4"><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#000000">Crear 
        NUEVO FALLO Ubicado en: 
        <?php echo "$libro - $fojas";?>
        </font><font face="Verdana, Arial, Helvetica, sans-serif" size="3"> </font></font></td>
    </tr>
  </table>
  <form method="POST" action="<?php echo $MM_editAction?>" name="f1" onSubmit="MM_validateForm('ano','','RisNum','fecha','','R','expediente','','R','actor','','R','objeto','','R','magistrados','','R');return document.MM_returnValue">
    <table border=0 cellpadding=2 cellspacing=0 align="center" width="491" height="296">
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Fecha 
          del Fallo:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> d&iacute;a: 
          <select name="dia" onchange="carga()" tabindex="1">
            <option selected>---</option>
            <option value="01">1</option>
            <option value="02">2</option>
            <option value="03">3</option>
            <option value="04">4</option>
            <option value="05">5</option>
            <option value="06">6</option>
            <option value="07">7</option>
            <option value="08">8</option>
            <option value="09">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
            <option value="13">13</option>
            <option value="14">14</option>
            <option value="15">15</option>
            <option value="16">16</option>
            <option value="17">17</option>
            <option value="18">18</option>
            <option value="19">19</option>
            <option value="20">20</option>
            <option value="21">21</option>
            <option value="22">22</option>
            <option value="23">23</option>
            <option value="24">24</option>
            <option value="25">25</option>
            <option value="26">26</option>
            <option value="27">27</option>
            <option value="28">28</option>
            <option value="29">29</option>
            <option value="30">30</option>
            <option value="31">31</option>
          </select>
          mes: 
          <select name="mes" onchange="carga()" tabindex="2">
            <option> ---</option>
            <option value="01">1</option>
            <option value="02">2</option>
            <option value="03">3</option>
            <option value="04">4</option>
            <option value="05">5</option>
            <option value="06">6</option>
            <option value="07">7</option>
            <option value="08">8</option>
            <option value="09">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
          </select>
          a&ntilde;o: 
          <input type="text" name="ano" size="6" maxlength="4" onchange="carga()" onmouseover="carga()" tabindex="3">
          <input type="text" name="fecha" style="background-color: #C0C0C0" size="10" maxlength="10" onfocus="blur()">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Nº 
          Expediente:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> 
          <input type="text" name="expediente" value="" size="20" tabindex="4">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Actor:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> 
          <input type="text" name="actor" value="" size="52" tabindex="5">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Demandado:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> 
          <input type="text" name="demandado" value="" size="52" tabindex="6">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Objeto:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> 
          <input type="text" name="objeto" value="" size="52" tabindex="7">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Magistrados:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> 
          <input type="text" name="magistrados" value="" size="52" tabindex="8">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Disidentes:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> 
          <input type="text" name="disidentes" value="" size="52" tabindex="9">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10">Publicaci&oacute;n:</td>
        <td bgcolor="#EEDDB9" colspan="2" class="Letra_10"> 
          <input type="text" name="publicacion" value="" size="52" tabindex="11">
        </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right" width="99" bgcolor="#EEDDB9" class="Letra_10" height="42">Instancia:</td>
        <td bgcolor="#EEDDB9" width="70" class="Letra_10" height="42"> 
          <input type=text name=instancia style='background-color: #C0C0C0' value='SC' size=3 onfocus='blur()'>
        </td>
        <td bgcolor="#EEDDB9" width="310" class="Letra_10" height="42" align="center">Sala: 
          <select name="sala" tabindex="12">
            <option>---</option>
            <option value='1'>1</option>
            <option value='2'>2</option>
          </select>
          Tipo: 
          <select name="stipo" onChange="checa()" tabindex="13">
            <option> --------------------</option>
            <option value="A">Auto</option>
            <option value="S">Sentencia</option>
            <option value="CP">Corte en Pleno</option>
            <option value="P">Plenario</option>
          </select>
          <input type="hidden" name="tipo">
        </td>
      </tr>
      <tr valign="baseline" bgcolor="#E4CAAF"> 
        <td nowrap align="center" valign="middle" colspan="3" class="Letra_10"> 
          <input type="submit" value="Guardar" name="submit" onMouseOver="checa()" tabindex="14" class="Botton_chico">
          <input type="reset" value="Borrar" name="borrar" tabindex="15" class="Botton_chico">
          <input type="button" value="Cancelar" name="cancelar" tabindex="16" onclick="salir()" class="Botton_chico">
          <input type="hidden" name="MM_insert" value="true">
          <input type="hidden" name="circunscripcion">
          <input type="hidden" name="alta" value="<?php echo $alta;?>">
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="hidden" name="fojas" size="8" maxlength="8" style='background-color: #C0C0C0' onFocus='blur()' value='<?php echo $fojas;?>'>
          <input type="hidden" name="libro" size="8" maxlength="8" style='background-color: #C0C0C0' onFocus='blur()' value='<?php echo $libro;?>'>
        </td>
      </tr>
    </table>
  </form>
</div>
</body>
</html>
<?php
  $fallos->Close();
?><?php
  $num_fal->Close();
?><?php
  $instancia->Close();
?>
