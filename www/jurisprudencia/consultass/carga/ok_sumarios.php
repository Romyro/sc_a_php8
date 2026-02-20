<?php
/**
			.....................  VARIABLES DE INGRESO  ....................
			$SID = sesión activa
			.................................................................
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
   $MM_editTable  = "sc_referencias";
   $MM_editRedirectUrl = "";
   $MM_fieldsStr = "norma|value|numero|value|articulo|value|tipo|value|ano|value|inciso|value|provincia|value|sumario|value";
   $MM_columnsStr = "norma|',none,''|numero|none,none,NULL|articulo|none,none,NULL|tipo|',none,''|ano|',none,''|inciso|',none,''|provincia|',none,''|sumario|none,none,NULL";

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
/**
		........ COMANDOS DE CONECCION .................
Acceso a un registro:	$fallos->Fields("fallo") 
Acceso a la conección:	$jurisprudencia->_connectionID;		
...........................................................
**/
?><?php
   $sumarios=$jurisprudencia->Execute("SELECT max(sumario) as tot FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $sumarios_numRows=0;
   $sumarios__totalRows=$sumarios->RecordCount();
?><?php
   $fallos=$jurisprudencia->Execute("SELECT * FROM sc_fallos where fallo='$fallo'") or DIE($jurisprudencia->ErrorMsg());
   $fallos_numRows=0;
   $fallos__totalRows=$fallos->RecordCount();
?><?php
   $juris_norma=$jurisprudencia->Execute("SELECT * FROM juris_norma") or DIE($jurisprudencia->ErrorMsg());
   $juris_norma_numRows=0;
   $juris_norma__totalRows=$juris_norma->RecordCount();
?><?php
   $referencias=$jurisprudencia->Execute("SELECT * FROM sc_referencias") or DIE($jurisprudencia->ErrorMsg());
   $referencias_numRows=0;
   $referencias__totalRows=$referencias->RecordCount();
?><?php $link=$jurisprudencia->_connectionID;?>
<html>
<head>
<title>ok sumarios</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function Salir() {
var fallo = "<?php echo $fallo;?>";
location.href="../php/carga.php?SID=" + SID + "&hacer=atras&fallo=" + fallo;
}
function norm(x) {
var est = Fref.norma.value;
var prov = '';
if (est =='CCI' || est =='CCO' || est =='CPE' || est =='CJM' || est =='CAD') {
		prov ='C';
		Fref.provincia.value = prov;
		}
if (x==0) 
{
if (est =='DEC' || est =='DLE') {
	if (!Fref.ano.value) {alert("     Ha ingresado una norma:" + est + "\n - Es necesario cargar el año de la Norma");}	
	}
if (est =='LEY' && !Fref.numero.value && !Fref.articulo.value) {
		alert("Ha ingresado una LEY\n - Es necesario que cargue más información.\n - Imposible continuar");
		}
}	
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);

function MM_showHideLayers() { //v3.0
  var i,p,v,obj,args=MM_showHideLayers.arguments;
  for (i=0; i<(args.length-2); i+=3) if ((obj=MM_findObj(args[i]))!=null) { v=args[i+2];
    if (obj.style) { obj=obj.style; v=(v=='show')?'visible':(v='hide')?'hidden':v; }
    obj.visibility=v; }
}

function MM_findObj(n, d) { //v4.0
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && document.getElementById) x=document.getElementById(n); return x;
}
//-->
</script>
<style type="text/css">
<!--
div {  background-color: #CCCCCC; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
.dialogos {  background-color: #000099}
-->
</style>
<link rel="stylesheet" href="dialogo_uno.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="estado" style="position:absolute; left:125px; top:14px; width:570px; height:156px; z-index:1"> 
  <h4 class="Duno" align="center"><font color="#FFFFFF">REGISTRO GUARDADO SATISFACTORIAMENTE</font></h4>
  <table width="100%" border="0" cellspacing="0" cellpadding="0" height="70">
    <tr> 
      <td> 
        <table width="83%" border="1" cellspacing="0" cellpadding="0" align="center" height="38">
          <tr> 
            <td> 
              <p align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="2"> 
                Sumario Creado</font></b></font><font size="2"><b>: </b> </font> 
                <font color="#990033"> <b> - 
                <?php 
				  $sum = $sumarios->Fields("tot");
				  echo $sumarios->Fields("tot")?>
                - </b> </font> </p>
              <p align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2"><b>N&uacute;mero 
                de Fallo:</b></font> 
                <?php echo $fallo?>
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <br>
  <table width="75%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td valign="middle" align="center"> 
        <p>Sumarios Relacionados: 
          <?php echo $fallos->Fields("relacionados");?>
        </p>
      </td>
    </tr>
  </table>
</div>
<div id="referencias" style="position:absolute; left:261px; top:189px; width:274px; height:148px; z-index:2"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center" height="17" bgcolor="#000099"> <b><font color="#FFFFFF">Referencias 
        Normativas Sumario</font></b> </td>
    </tr>
  </table>
  <table width="85%" border="1" cellspacing="0" cellpadding="0" height="97" align="center">
    <tr> 
      <td valign="middle" height="116" align="center"> 
        <p>Desea Cargar <b>Referencias Normativas</b> para el Sumario: 
          <?php echo $sum;?>
        </p>
        <p> 
          <input type="button" name="Button" value="  Si  " onClick="MM_showHideLayers('estado','','hide','referencias','','hide','cargaRef','','show')">
          <input type="button" name="Button2" value="  No  " onClick="Salir()">
        </p>
      </td>
    </tr>
  </table>
</div>
<div id="cargaRef" style="position:absolute; left:150px; top:31px; width:450px; height:304px; z-index:3; background-color: #CCCCCC; layer-background-color: #CCCCCC; border: 1px none #000000; visibility: hidden"> 
  <p class="Duno" align="center"><font color="#FFFFFF">Ingreso de Referencias 
    Normativas</font></p>
  <form method="POST" action="<?php echo $MM_editAction?>" name="Fref">
    <table border=0 cellpadding=2 cellspacing=0 align="center" width="320">
      <tr valign="baseline"> 
        <td nowrap align="right">Norma:</td>
        <td> 
          <select name="norma" tabindex="1" onchange="norm(1)" onmouseover="norm(1)">
            <?php
  if ($juris_norma__totalRows > 0){
    $juris_norma__index=0;
    $juris_norma->MoveFirst();
    WHILE ($juris_norma__index < $juris_norma__totalRows){
?>
            <option value="<?php echo $juris_norma->Fields("norma")?>"> 
            <?php echo $juris_norma->Fields("tipo");?>
            </option>
            <?php
      $juris_norma->MoveNext();
      $juris_norma__index++;
    }
    $juris_norma__index=0;  
    $juris_norma->MoveFirst();
  }
?>
          </select>
        </td>
        <td>&nbsp; </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Numero:</td>
        <td> 
          <input type="text" name="numero" value="" size="6" maxlength="6" tabindex="2">
        </td>
        <td>&nbsp; </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Articulo:</td>
        <td> 
          <input type="text" name="articulo" value="" size="4" maxlength="4" tabindex="3">
          <select name="tipo">
            <option value="" selected>..........</option>
            <option value="Bis">Bis</option>
            <option value="Ter">Ter</option>
            <option value="Quater">Quater</option>
          </select>
        </td>
        <td>&nbsp; </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">A&ntilde;o:</td>
        <td> 
          <input type="text" name="ano" size="4" maxlength="4" tabindex="6" >
        </td>
        <td>&nbsp; </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Inciso:</td>
        <td> 
          <input type="text" name="inciso" value="" size="10" tabindex="7">
        </td>
        <td>&nbsp; </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Provincia:</td>
        <td> 
          <select name="provincia">
            <option selected>----------</option>
            <option value="C">Naci&oacute;n</option>
            <option value="M">Mendoza</option>
          </select>
        </td>
        <td>&nbsp; </td>
      </tr>
      <tr valign="baseline"> 
        <td nowrap align="right">Sumario:</td>
        <td> 
          <input type="text" name="sumario" value="<?php echo $sum;?>" size="32" onfocus="blur()" style="background-color:#CCCCCC">
        </td>
        <td>&nbsp; </td>
      </tr>
      <tr valign="bottom" align="center"> 
        <td nowrap colspan="3" height="37"> 
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="hidden" name="MM_insert" value="true">
          <input type="submit" value="Guardar" name="submit" onmouseover="norm(0)">
          <input type="reset" value="Borrar" name="submit2">
          <input type="button" value="Cancelar" name="submit3" onClick="MM_showHideLayers('estado','','show','referencias','','show','cargaRef','','hide')">
        </td>
      </tr>
    </table>
  </form>
</div>
<?php
if ($accion == 'crear') {
	print("
	<script>
	cargaRef.style.visibility='visible';
	referencias.style.visibility='hidden';
	estado.style.visibility='hidden';
	</script>
	");
	}
?>
</body>
</html>
<?php 
	$sumarios->Close();
?><?php 
	$fallos->Close();
?><?php
	$juris_norma->Close();
?><?php
  $referencias->Close();
?>
