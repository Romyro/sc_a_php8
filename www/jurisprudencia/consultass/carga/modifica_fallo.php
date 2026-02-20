<?php
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			echo "<center><b>IMPOSIBLE ABRIR LA PÁGINA SOLICITA..........</center>";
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
  // *** Update Record: set variables
  
  if (isset($MM_update) && (isset($MM_recordId))) {
  
    $MM_editConnection = $MM_jurisprudencia_STRING;
    $MM_editTable  = "sc_fallos";
    $MM_editColumn = "id";
    $MM_recordId = "" . $MM_recordId . "";
    $MM_editRedirectUrl = "";
    $MM_fieldsStr = "fallo|value|relacionados|value|fecha|value|expediente|value|actor|value|demandado|value|objeto|value|magistrados|value|disidentes|value|publicacion|value|sala|value|tipo|value|libro|value|fojas|value";
    $MM_columnsStr = "fallo|',none,''|relacionados|',none,''|fecha|',none,NULL|expediente|',none,''|actor|',none,''|demandado|',none,''|objeto|',none,''|magistrados|',none,''|disidentes|',none,''|publicacion|',none,''|sala|',none,''|tipo|',none,''|libro|',none,''|fojas|',none,''";
  
    // create the $MM_fields and $MM_columns arrays
   $MM_fields = Explode("|", $MM_fieldsStr);
   $MM_columns = Explode("|", $MM_columnsStr);
    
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
  // *** Update Record: construct a sql update statement and execute it
  
 if (isset($MM_update) && (isset($MM_recordId))) {
  
	// create the sql update statement
	$MM_editQuery = "update " . $MM_editTable . " set ";
	for ( $i=0; $i+1 < sizeof($MM_fields); ($i=$i+2)) 
	{
		$formVal = $MM_fields[$i+1];
		$MM_typesArray = Explode(",", $MM_columns[$i+1]);
		$delim =    ($MM_typesArray[0] != "none") ? $MM_typesArray[0] : "";
		$altVal =   ($MM_typesArray[1] != "none") ? $MM_typesArray[1] : "";
		$emptyVal = ($MM_typesArray[2] != "none") ? $MM_typesArray[2] : "";
		if ($formVal == "" || !isset($formVal)) 
		{
			$formVal = $emptyVal;
		} 
		else 
		{
			if ($altVal != "") 
			{
				$formVal = $altVal;
			} 
			else if ($delim == "'") 
			{ // do not escape quotes in PHP4
				$formVal = "'" .$formVal . "'";
			} 
			else 
			{
				$formVal = $delim . $formVal . $delim;
			}
		}
		if ($i != 0)
			{
				$MM_editQuery = $MM_editQuery . ", " . $MM_columns[$i] . " = " . $formVal;
			}
			else
			{
				$MM_editQuery = $MM_editQuery . $MM_columns[$i] . " = " . $formVal;
			}
		}

	$MM_editQuery = $MM_editQuery . " where " . $MM_editColumn . " = " . $MM_recordId;

	if ($MM_abortEdit != 1)
	{
		// execute the insert
		$queryrs = $jurisprudencia->Execute($MM_editQuery) or DIE($jurisprudencia->ErrorMsg());
		if ($MM_editRedirectUrl) 
		{
			header ("Location: $MM_editRedirectUrl");
		}		 
	}
}
?><?php
   $fallos=$jurisprudencia->Execute("SELECT * FROM sc_fallos WHERE id = '$id'") or DIE($jurisprudencia->ErrorMsg());
   $fallos_numRows=0;
   $fallos__totalRows=$fallos->RecordCount();
?><?php
$Fid = $fallos->Fields("id");
?><?php
   $Oref=$jurisprudencia->Execute("SELECT * FROM sc_r_fallos WHERE id_fallo='$Fid'") or DIE($jurisprudencia->ErrorMsg());
   $Oref_numRows=0;
   $Oref__totalRows=$Oref->RecordCount();
?><?php
$nfallo = $fallos->Fields("fallo");
?>
<html>
<head>
<title>Modificar Fallo determinado</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";

function CrearRef() {
var id = "<?php echo $Fid;?>";
var opcion = "toolbar=no,scrollbars=no,statusbar=no,top=10,left=10,width=650,height=340";
var ventana=window.open("crear_oref.php?SID=" + SID + "&origen=modifica&id=" + id,"Crear_Otras_Referencias",opcion);
}

function ModificaRef() {
var id = "<?php echo $Fid;?>";
var opcion = "toolbar=no,scrollbars=no,statusbar=no,top=10,left=10,width=550,height=300";
var ventana=window.open("modifica_oref.php?SID=" + SID + "&id=" + id,"listados",opcion);
}
function sigue(x) {
if (x==1) {form1.expediente.focus();}
}
function borrar() {
var ok = confirm("\t.......... PRECAUCIÓN ..........\n\nSe ELIMINARA el fallo: <?php echo $fallos->Fields('fallo')?> y todos sus SUMARIOS\n\n\tEstá seguro de Continuar?");
if (ok) {location.href="../php/borrar.php?SID=" + SID + "&sobre=fallo&fallo=<?php echo $fallos->Fields('fallo')?>";}
}

function captura() {
if ('<?php echo $refresh;?>' == 'actualizar') {
	parent.derecho.location.href="modifica_sumarios.php?SID=" + SID + "&nfallo=<?php echo $nfallo;?>";
	form1.expediente.focus();
	}

}
function verifica() {
var estado =0;
var men = 0;
var msg = '';
var num = Number(form3.nano.value);
if (isNaN(num)) {estado=1;}
if (!form3.ndia.value && !form3.nmes.value && !form3.nano.value) {estado = 2;}
if ('<?php echo $fallos->Fields("fecha")?>' == form3.nano.value + "-" + form3.nmes.value + "-" + form3.ndia.value) {estado=3;}
if (estado ==0) {
if (!form3.nano.value) {form3.nano.value = form3.vano.value;men=1;}
if (form3.nano.value == form3.vano.value) {men=1;}
if (form3.nano.value != form3.vano.value) {men=2;}
if (!form3.nmes.value) {form3.nmes.value = form3.vmes.value;}
if (!form3.ndia.value) {form3.ndia.value = form3.vdia.value;}
if (men !=0) {form3.accion.value=form3.accion.value + "-" + men;}
form3.submit();}
else {
if (estado==1) {
	alert("\t!!!...PRECAUCION...!!!\n\n .El campo AÑO debe contener un Número Válido");
	}
if (estado==2) {
	alert("\t!!!...PRECAUCION...!!!\n\n -Los campos Día,Mes y Año están Vacios");
	}
if (estado==3) {
	alert("\t     !!!...FECHAS IGUALES...!!!\n\n -La Fecha original del Fallo es igual a la Nueva Fecha Ingresada.\n\n\t     Operación Cancelada");
	}
}
}
function pregunta(x) {
var ok = confirm("\t     !!!...PRECAUCION...!!!\n.Si ha realizado cambios en el Fallo ESTOS SE PERDERÁN.\n\n En tal caso:\n\t 1. Pulse Cancelar (esta ventana)\n\t 2. Pulse Guardar el documento.\n\t 3. Pulse Modificar nuevamente\n\nCaso Contrario:\n\t -Pulse Aceptar (esta ventana)");
if (ok) {
	if (x==2) {
				cambiarlibro.style.visibility='visible';
				ffallos.style.visibility='hidden';
				}
	if (x==1) {
				cambiarfecha.style.visibility='visible';
				ffallos.style.visibility='hidden';
				}
	}
}
function verificadatos() {
var estado=0;
var msg ='';
var num = '';
var foj = '';
foj = Number(form2.nfojas.value);
num = Number(form2.nnumero.value);
if (!form2.nlibro.value) {estado=1;}
if (!form2.nfojas.value) {estado=2;}
if (isNaN(foj)) {estado=3;}
if (isNaN(num)) {estado=4;}
	if (estado==0) {form2.submit();}
	else {
		if (estado==1) {msg="Es necesario indicar Tipo de Libro";}
		if (estado==2) {msg="Es necesario indicar Fojas del Libro";}
		if (estado==3) {msg="El campo Fojas no contiene Información válida";}
		if (estado==4) {msg="El campo Número de Libro no contiene Información válida";}
		alert("ERROR.....\n -" + msg);
			}
}
function checa(x) {
var estado = 0;
var lib = form1.libro.value;
if (x==0) {form1.stipo.value = form1.tipo.value;}
form1.tipo.value = form1.stipo.value;
if (lib.indexOf('S') >= 0 && form1.tipo.value=='A') {estado = 1;}
if (lib.indexOf('A') >= 0 && form1.tipo.value =='S') {estado = 1;}
if (lib.indexOf('A') >= 0 && form1.tipo.value =='P') {estado = 1;}
if (!form1.tipo.value) {estado = 2;}
if (estado ==1) {
		alert("ERROR....\nEl TIPO DE FALLO no coincide con el Libro del FALLO");}
if (estado ==2) {alert("ERROR... El campo Tipo no puede estar EN BLANCO");}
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

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}
//-->
</script>
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000" onload="captura()">
<div id="ffallos" style="position:absolute; left:9px; top:4px; width:345px; height:320px; z-index:2; background-color: #CEBEBB; layer-background-color: #CEBEBB; border: 1px none #000000"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#E9E9C0">
    <tr> 
      <td height="17" align="center"><font face="Arial, Helvetica, sans-serif" size="2">Registro: 
        N&ordm; 
        <?php echo $fallos->Fields("id")?>
        / Libro: 
        <?php echo $fallos->Fields("libro")?>
        - 
        <?php echo $fallos->Fields("fojas")?>
        </font> </td>
    </tr>
  </table>
  <div align="center"></div>
  <br>
  <table width="95%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <form method="POST" action="<?php echo $MM_editAction?>" name="form1">
          <table border=0 cellpadding=2 cellspacing=0 align="center">
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Número Fallo:</td>
              <td colspan="2"> 
                <input type="text" name="fallo" value="<?php echo $fallos->Fields("fallo")?>" size="10" style="background-color:#CCCCCC" onfocus="sigue(1)" >
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Sumarios Rel.:</td>
              <td colspan="2"> 
                <input type="text" name="relacionados" value="<?php echo $fallos->Fields("relacionados")?>" size="32" onfocus="sigue(1)" style="background-color:#CCCCCC">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Fecha:</td>
              <td colspan="2"> 
                <input type="text" name="fecha" value="<?php echo $fallos->Fields("fecha")?>" size="10" maxlength="10" onfocus="sigue(1)" style="background-color:#CCCCCC">
                <input type="button" name="Button" value="Modifica Fecha" style="background-color:#9AAAAB; font size:9px" onclick="pregunta(1)" class="Botton_chico">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Expediente:</td>
              <td colspan="2"> 
                <input type="text" name="expediente" value="<?php echo $fallos->Fields("expediente")?>" size="10" tabindex="1">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Actor:</td>
              <td colspan="2"> 
                <input type="text" name="actor" value="<?php echo $fallos->Fields("actor")?>" size="32" tabindex="2">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Demandado:</td>
              <td colspan="2"> 
                <input type="text" name="demandado" value="<?php echo $fallos->Fields("demandado")?>" size="32" tabindex="3">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Objeto:</td>
              <td colspan="2"> 
                <input type="text" name="objeto" value="<?php echo $fallos->Fields("objeto")?>" size="32" tabindex="4">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Magistrados:</td>
              <td colspan="2"> 
                <input type="text" name="magistrados" value="<?php echo $fallos->Fields("magistrados")?>" size="32" tabindex="5">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Disidentes:</td>
              <td colspan="2"> 
                <input type="text" name="disidentes" value="<?php echo $fallos->Fields("disidentes")?>" size="32" tabindex="6">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97" height="26">Referencias:</td>
              <td colspan="2" height="26"> 
                <input type="text" name="referencias" size="10" tabindex="7" readonly="true">
                <script>
			  var tt = "<?php echo $Oref__totalRows; ?>";
			  form1.referencias.value = tt + " Ref.";			  
			  </script>
                <input type="button" name="Bmodifica" value="Modificar"style="font-size:9px" onClick = "ModificaRef()" class="Botton_chico">
                <input type="button" name="Bcrear" value="Crear" style="font-size:9px" onclick = "CrearRef()" class="Botton_chico">
                <?php
				if ($Oref__totalRows == 0) { ?>
                <script>form1.Bmodifica.disabled = 1;</script>
                <?php } ?>
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Publicaci&oacute;n:</td>
              <td colspan="2"> 
                <input type="text" name="publicacion" value="<?php echo $fallos->Fields("publicacion")?>" size="32" tabindex="8">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Sala:</td>
              <td colspan="2"> 
                <input type="text" name="sala" value="<?php echo $fallos->Fields("sala")?>" size="2" maxlength="2" tabindex="9">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Tipo de Fallo:</td>
              <td colspan="2"> 
                <select name="stipo" onChange="checa(1)" tabindex="10">
                  <option> --------------------</option>
                  <option value="A">Auto</option>
                  <option value="S">Sentencia</option>
                  <option value="CP">Corte en Pleno</option>
                  <option value="P">Plenario</option>
                </select>
                <input type="hidden" name="tipo" value="<?php echo $fallos->Fields("tipo")?>" size="5" maxlength="1" onchange="checa(1)">
                <input type="hidden" name="SID" value="<?php echo $SID;?>">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Libro:</td>
              <td width="88"> 
                <input type="text" name="libro" value="<?php echo $fallos->Fields("libro")?>" size="10" onfocus="blur()"  style="background-color:#CCCCCC">
              </td>
              <td align="center" rowspan="2" valign="middle" width="80"> 
                <input type="button" name="Button" value="Modificar Libro" onclick="pregunta(2)" style="background-color:#9AAAAB; font size=9px" tabindex="11" class="Botton_chico">
              </td>
            </tr>
            <tr valign="baseline"> 
              <td nowrap align="right" width="97">Fojas:</td>
              <td width="88"> 
                <input type="text" name="fojas" value="<?php echo $fallos->Fields("fojas")?>" size="10" onfocus="blur()" style="background-color:#CCCCCC">
              </td>
            </tr>
            <?php if (!$menu) {?>
            <tr valign="baseline"> 
              <td nowrap align="center" colspan="3" height="33"> 
                <hr>
                <input type="hidden" name="MM_update" value="true">
                <input type="hidden" name="MM_recordId" value="<?php echo $fallos->Fields("id") ?>">
                <input type="hidden" name="index" value="<?php echo $indice;?>">
                <input type="hidden" name="archivo" value="<?php echo $archivo;?>">
                <input type="hidden" name="voz" value="<?php echo $voz;?>">
                <input type="submit" value="Guardar" name="submit" onmouseover="checa(1)" tabindex="12" style="font size=9px" class="Botton_chico">
                <input type="reset" value="Restaurar" name="submit2" tabindex="13" style="font size=9px;font size=9px" class="Botton_chico">
                <input type="button" value="     Borrar" name="submit3" onclick="borrar()" style="background-color:#DAC6BC;  font size=9px; background-image: url(../../imagenes/peligro_5.gif);background-repeat: no-repeat; background-position: left center" tabindex="14" class="Botton_chico">
              </td>
            </tr>
            <?php }?>
          </table>
        </form>
      </td>
    </tr>
  </table>
</div>
<div id="cambiarlibro" style="position:absolute; left:38px; top:50px; width:279px; height:279px; z-index:3; background-color: #D2C6C1; layer-background-color: #D2C6C1; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#0099CC">
    <tr> 
      <td>Modificar Datos de Ubicaci&oacute;n del Fallo</td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <p><font size="2">L</font><font size="2">a Nueva Ubicaci&oacute;n ser&aacute; 
          verificada dentro del bancode datos de jurisprudencia. En caso de existir 
          NO SE PERMITIRA GUARDAR LOS CAMBIOS. Caso Contrario se guardar&aacute;n 
          los cambios en el registro respectivo.-</font></p>
      </td>
    </tr>
  </table>
  <table width="80%" border="0" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center"><font size="2">Ubicaci&oacute;n Original Libro: <b>
        <?php echo $fallos->Fields("libro") ." Fs. " .$fallos->Fields("fojas")?>
        </b> </font></td>
    </tr>
  </table>
  <br>
  <form name="form2" method="post" action="../php/verifica_datos.php">
    <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td align="center" colspan="2"><b>Nueva Ubicaci&oacute;n</b></td>
      </tr>
      <tr> 
        <td width="44%" align="right" height="27"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Libro:</font></td>
        <td width="56%" height="27"> 
          <select name="nlibro">
            <option selected>..............................</option>
            <option value="A">Autos</option>
            <option value="S">Sentencias</option>
          </select>
        </td>
      </tr>
      <tr> 
        <td width="44%" align="right">N&ordm; de Libro:</td>
        <td width="56%"> 
          <input type="text" name="nnumero" size="10" maxlength="3">
        </td>
      </tr>
      <tr> 
        <td width="44%" align="right"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Fojas:</font></td>
        <td width="56%"> 
          <input type="text" name="nfojas" size="10" maxlength="3">
        </td>
      </tr>
      <tr> 
        <td colspan="2" align="center" height="48"> 
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="hidden" name="id" value="<?php echo $fallos->Fields("id")?>">
          <input type="hidden" name="accion" value="ubicacion">
          <input type="button" name="Button" value="Verificar" onclick="verificadatos()" class="Botton_chico">
          <input type="reset" name="Submit2" value="Borrar" class="Botton_chico">
          <input type="button" name="Submit3" value="Cancelar" onClick="MM_showHideLayers('ffallos','','show','cambiarlibro','','hide')" class="Botton_chico">
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="cambiarfecha" style="position:absolute; left:24px; top:94px; width:313px; height:193px; z-index:4; background-color: #D2C6C1; layer-background-color: #D2C6C1; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#0099CC">
    <tr> 
      <td>Modificar Fecha del Fallo</td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center">Fecha Original: 
        <?php echo $fallos->Fields("fecha")?>
      </td>
    </tr>
  </table>
  <form name="form3" method="post" action="../php/verifica_datos.php">
    <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
      <tr align="center"> 
        <td colspan="3">Nueva Fecha 
          <?php list($aa,$mm,$dd) = split("[-/]",$fallos->Fields("fecha"));?>
          <input type="hidden" name="vdia" value="<?php echo $dd;?>">
          <input type="hidden" name="vmes" value="<?php echo $mm;?>">
          <input type="hidden" name="vano" value="<?php echo $aa;?>">
        </td>
      </tr>
      <tr align="center"> 
        <td width="40%"><b><font size="2">D&iacute;a</font></b></td>
        <td width="28%"><b><font size="2">Mes</font></b></td>
        <td width="32%"><b><font size="2">A&ntilde;o</font></b></td>
      </tr>
      <tr align="center"> 
        <td width="40%" height="34"> 
          <select name="ndia">
            <option selected>........</option>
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
        </td>
        <td width="28%" height="34"> 
          <select name="nmes">
            <option selected>........</option>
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
        </td>
        <td width="32%" height="34"> 
          <input type="text" name="nano" size="4" maxlength="4">
        </td>
      </tr>
      <tr align="center"> 
        <td colspan="3" height="34"> 
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="hidden" name="id" value="<?php echo $fallos->Fields("id")?>">
          <input type="hidden" name="accion" value="cambiarfecha">
          <input type="hidden" name="vfallo" value="<?php echo $fallos->Fields("fallo")?>">
          <input type="button" name="Button" value="Cambiar" onclick="verifica()" class="Botton_chico">
          <input type="reset" name="Submit4" value="Borrar" class="Botton_chico">
          <input type="button" name="Submit5" value="Cancelar" onClick="MM_showHideLayers('ffallos','','show','cambiarfecha','','hide')" class="Botton_chico">
        </td>
      </tr>
    </table>
  </form>
</div>
<script>checa(0)</script>
</body>
</html>
<?php
  $fallos->Close();
?><?php
  $Oref->Close();
?>
