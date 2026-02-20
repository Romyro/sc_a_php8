<?php
/**
	VARIABLES DE INGRESO
	$alta   = fecha y hora del servidor cuando se creo el fallo.
	$origen = modifica // cuando es llamado desde MODIFICA FALLO
	$id     = id del fallo original
	$SID	= sesión activa
**/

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
   $MM_editTable  = "sc_r_fallos";
   $MM_editRedirectUrl = "";
   $MM_fieldsStr = "fojas|value|observaciones|value|libro|value|id_fallo|value";
   $MM_columnsStr = "fojas|',none,''|observaciones|',none,''|libro|',none,''|id_fallo|none,none,NULL";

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
    if ($MM_editRedirectUrl) {
      header ("Location: $MM_editRedirectUrl");		
    }
  }
}
?><?php
if ($origen == "modifica") {$ll = " id = '$id' ";}
else {$ll = "alta ='$alta' ";}


?><?php
   $Alta=$jurisprudencia->Execute("SELECT *  FROM sc_fallos  WHERE $ll") or DIE($jurisprudencia->ErrorMsg());
   $Alta_numRows=0;
   $Alta__totalRows=$Alta->RecordCount();
?><?php




?>
<html>
<head>
<title>Crear Otras Referencias</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";
function Verifica() {
var men = "";
if (form2.tipo.value == 0)     {men  = "Tipo de Libro\t: Debe Seleccionar una Opción (s/a).\n";}
if (!form2.numero.value)       {men += "Número de Libro\t: No puede estar en Blanco.\n";}
if (isNaN(form2.numero.value)) {men += "Número de Libro\t: Debe contener un NUMERO VALIDO.\n";}
if (!form2.fojas.value)        {men += "Numero de Fojas\t: No puede estar en BLANCO.\n";}
if (isNaN(form2.fojas.value))  {men += "Número de Fojas\t: Debe contener un NUMERO VALIDO.\n";}
if (men) {
		men = "\t.......... PRECAUCION ..........\n\nSe han encontrado los siguientes ERRORES\n\n" + men;
		alert(men);
		return false;
		}
		
if (!men) {
			while (form2.numero.value.length < 3) {form2.numero.value = "0" + form2.numero.value;}
			while (form2.fojas.value.length < 3) {form2.fojas.value = "0" + form2.fojas.value;}
			form2.libro.value = form2.tipo.value + form2.numero.value;
			if (form2.otro.value != 0 ) {form2.libro.value += form2.otro.value;}
			form2.crear.value = "si";
			return true;
			}
}
function salir() {
var ss = "<?php echo $origen;?>";
if (ss == "modifica") {
		if (form2.crear.value == "si") {opener.location.reload();}
		window.close();
		}
if (ss != "modifica") {
	location.href = "../php/carga.php?SID=" + SID + "&hacer=atras&fallo=<?php echo $fallo;?>";
	}
}
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->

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
<link rel="stylesheet" href="dialogo_uno.css" type="text/css">
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="Nref" style="position:absolute; left:94px; top:60px; width:489px; height:226px; z-index:2; visibility: visible" class="mensajes"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#0000FF">
    <tr> 
      <td align="center"><font color="#FFFFFF" face="Verdana, Arial, Helvetica, sans-serif" size="2">Crear 
        Enlaces a otros Fallos a partir del Libro y Fojas de Ubicaci&oacute;n.</font></td>
    </tr>
  </table>
  <form name="form2" method="POST" action="<?php echo $MM_editAction?>" onSubmit="return Verifica()">
    <table width="90%" border="1" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td colspan="2" align="center"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#990000">Fallo 
          Actual: 
          <?php echo $Alta->Fields("fallo")?>
          </font></b></td>
        <td align="center" colspan="2"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="2" color="#990000">ID: 
          <?php echo $Alta->Fields("id")?>
          </font></b></td>
      </tr>
      <tr> 
        <td colspan="4" height="22" align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Otras 
          Referencias</font></td>
      </tr>
      <tr> 
        <td width="28%" align="center" nowrap><b><font face="Arial, Helvetica, sans-serif" size="2">Tipo 
          de Libro (s/a)</font></b></td>
        <td width="20%" align="center" nowrap><b><font face="Arial, Helvetica, sans-serif" size="2">N&ordm; 
          de Libro</font></b></td>
        <td width="19%" align="center" nowrap><b>Otro</b></td>
        <td width="33%" align="center" nowrap><b><font face="Arial, Helvetica, sans-serif" size="2">Fojas</font></b></td>
      </tr>
      <tr> 
        <td width="28%" align="center" height="36" nowrap> <b><font face="Arial, Helvetica, sans-serif" size="2"> 
          <select name="tipo">
            <option value="0" selected>....................</option>
            <option value="A">Autos</option>
            <option value="S">Sentencias</option>
          </select>
          </font></b></td>
        <td width="20%" align="center" height="36" nowrap> <b><font face="Arial, Helvetica, sans-serif" size="2"> 
          <input type="text" name="numero" size="3" maxlength="3">
          </font></b></td>
        <td width="19%" align="center" height="36" nowrap> <b><font face="Arial, Helvetica, sans-serif" size="2"> 
          <select name="otro">
            <option value="0" selected>..........</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
          </select>
          </font></b></td>
        <td width="33%" align="center" height="36" nowrap><b><font face="Arial, Helvetica, sans-serif" size="2"> 
          <input type="text" name="fojas" size="3" maxlength="3">
          </font></b></td>
      </tr>
      <tr> 
        <td align="center" height="48" width="28%"><font face="Arial, Helvetica, sans-serif" size="2"><b>Observaciones:</b></font></td>
        <td colspan="3" height="48" align="center"> 
          <input type="text" name="observaciones" size="40">
        </td>
      </tr>
      <tr> 
        <td colspan="4" height="53" align="center"> 
          <input type="submit" name="Submit" value="Guardar">
          <input type="reset" name="Submit3" value="Borrar">
          <input type="button" name="Submit4" value="Salir" onClick="salir()">
          <input type="hidden" name="fallo" value="<?php echo $Alta->Fields("fallo")?>">
          <input type="hidden" name="MM_insert" value="true">
          <input type="hidden" name="libro" size="4" maxlength="4">
          <input type="hidden" name="id_fallo" value="<?php echo $Alta->Fields("id")?>" size="5">
          <input type="hidden" name="alta" value="<?php echo $alta;?>">
          <input type="hidden" name="crear" size="5" value="<?php echo $crear;?>">
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="Layer1" style="position:absolute; left:235px; top:11px; width:235px; height:24px; z-index:3"><b><font face="Verdana, Arial, Helvetica, sans-serif" size="4">OTRAS 
  REFERENCIAS</font></b> </div>
</body>
</html>
<?php
  $Alta->Close();
?>
