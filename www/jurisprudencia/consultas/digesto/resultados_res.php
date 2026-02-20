<?php

/**
.....................Variables de Ingreso......................
			$thesauro	= voz principal separada por @;
			$SID		= Sessión activa
			$buscar		= indica tipo de búsqueda
...............................................................
**/
//	.............. VOCES PRINCIPALES THESAURO ........................
if ($thesauro) {
			$Vprincipal = explode("@",$thesauro);
			$buscar = "Vprincipal";
			}
if (!SID) {exit;}
if ($SID) {
			session_id($SID);
			session_start();
			$visible = $_SESSION['visible'];
			$_SESSION['Sbuscar']	= $buscar;
			$_SESSION['Sletra']		= $letra;			
			$_SESSION['Svoces']		= $voces;
			$_SESSION['Stipo']		= $tipo;
			$_SESSION['Svigentes']	= $vigentes;
			$_SESSION['Smes']		= $mes;
			$_SESSION['Sano']		= $ano;
			$_SESSION['Sfallonumero']= $fallonumero;
			$_SESSION['Stnumero']	= $tnumero;	
			}

//	..................................................................

$coneccion = "juris_consulta";

?>
<?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?>
<?php
// ................................ BUSQUEDA POR VOCES THESAURO............................
if ($buscar == "Vprincipal") {
	for ($k=0;$k<count($Vprincipal);$k++) {
			if ($lin) {$lin .= " OR ";}
			$lin .= " thesauro='$Vprincipal[$k]' ";
			if ($k>0) {$buscando .="-";}
			$buscando .= $Vprincipal[$k];
			}
	$search = " WHERE " .$lin;
	$tipo = "0";
	}

// ................................ BUSQUEDA POR SUB-VOCES ............................
if ($buscar == 'voces') {
		$voces = trim($voces);
		$buscando = $voces;
		$bus = explode(" ",$voces);
	if ($palabras == "frase") {$lin = " (voces='$voces' OR voces like('%$voces%') ";}
	if ($palabras == "todas" || $palabras == "algunas") {
		for ($i=0;$i<count($bus);$i++) {
			if ($i==0) {$lin = "(";}
			if ($bus[$i]) {
				if ($i>0) {
					if ($palabras == "todas")	{$lin .=" AND ";}
					if ($palabras == "algunas")	{$lin .=" OR ";}
					}
				$lin .= "voces LIKE('%$bus[$i]%')";
				} // que tenga información el array
			} // fin del for
		}
	$lin .= " ) ";
	$search =" WHERE " .$lin;
} //fin de voces

// ........................... BUSQUEDA POR LIBRO ........................
if ($buscar == 'libro') {
	$buscando = "Libro/Fojas: " .$tipo .$nlibro ."/" .$nfojas;
	if ($nlibro) {
		if ($tipo =='0') {$search=" WHERE SUBSTRING(libro,4) = $nlibro ";}
		if ($tipo !='0')  {
					$search=" WHERE libro='" .$tipo .$nlibro ."' ";
					$tipo='0';
					}
		}
	if ($nfojas) {
				if ($search) {$search .=" AND fojas='$nfojas' ";}
				else {$search=" WHERE fojas='$nfojas' ";}
				}

} // fin busqueda por libro

// .......................... BUSQUEDA POR NUMERO DE FALLO ......................
if ($buscar == 'numero') {
	if ($tnumero != '0') {$search = " WHERE numero='$fallonumero " .$tnumero ."'";}	
	else {$search = " WHERE numero = '$fallonumero' ";}

	$buscando="Número: " .$fallonumero ." " .$tnumero;
} // fin busqueda por numero de resolucion

// .......................... BUSQUEDA TOTAL O POR LAC/LRP/ ......................
if ($buscar == 'todo') {
if ($datos == "lac") {$buscando=" Acordadas";}
if ($datos == "lrp") {$buscando=" Resoluciones de Presidencia";}
if ($datos == "lra") {$buscando=" Resoluciones de Administración General";}
if ($datos == "0")   {$buscando=" Ver Toda la Base ";}
$search = " WHERE situacion='$vigentes' ";
if ($datos != '0')			{$search .= " AND tipo_fallo='$datos' ";}
// ..... analásis de la situación .....
if ($vigentes=="GV")	{$sit = "General Vigentes";}
if ($vigentes=="GVCM")	{$sit = "General Vigentes con Modificaciones";}
if ($vigentes=="NV")	{$sit = "No Vigentes";}
$buscando .=" - " .$sit;
$tipo = '0';
$vigentes = '0';
$ordenado = 'ok';

} // fin buscar todo

// ...........................AGREGA A LA BUSQUEDA EL TIPO DE FALLO ................
if ($tipo != '0') {
if ($tipo == "lac") {$ll=" Acordadas";}
if ($tipo == "lrp") {$ll=" Resoluciones de Presidencia";}
if ($tipo == "lra") {$ll=" Resoluciones de Administración General";}
			$search .= " AND tipo_fallo='$tipo' ";
			$buscando .="  -  " .$ll;
			}
// ...........................AGREGA A LA BUSQUEDA LA FECHA .........................
if (!$mes) {$mes = 0;}
if (!$ano) {$ano = 0;}
if ($mes || $ano) {$search .= " And ( ";}
	if ($mes != 0) {
			if ($Bfecha=="exacta")		{$search .= " month(fecha) = '$mes' ";}
			if ($Bfecha=="enadelante")	{$search .= " month(fecha) >= '$mes' ";}
			$buscando .=" - Mes: " .$mes;
			}
	if ($ano != 0) {
			if ($mes) {$search .= " AND ";}
			if ($Bfecha=="exacta")		{$search .= " year(fecha) = '$ano' ";}
			if ($Bfecha=="enadelante")	{$search .= " year(fecha) >= '$ano' ";}
			$buscando .=" - Año: " .$ano;
			}
if ($mes || $ano) {$search .= " ) ";}

//	....................... AGREGA SITUACION DE LA RESOLUCION ......................
if ($vigentes && $vigentes != "0") {$search .= " AND (situacion = '$vigentes')";}
// ........................ AGREGA FILTRO POR TIPO DE USUARIO ......................
if ($visible == 0) {
	$search .= " AND visible='1' ";
	}
if (!$ordenado) {$search .= " ORDER BY fecha desc";}
if ($buscar == "todo") {
	if ($orden=='sfecha')		{$search .= " ORDER BY fecha desc";}
	if ($orden=='snumero')		{$search .= " ORDER BY numero";}
	if ($orden=='fechanumero')	{$search .= " ORDER BY fecha desc,numero";}
	}
//echo "Mes:$mes<br>Año:$ano<br>Tipo:$Bfecha<br>Search:$search";exit;
?>
<?php

$sel  = "SELECT acres.id, acres.tipo_fallo, acres.numero, ";
$sel .= "acres.fecha, acres.libro, acres.fojas, ";
$sel .= "acres.situacion, acres.thesauro, ";
$sel .= "acres.voces, acres.magistrados, ";
$sel .= "acres.sumario, acres.referencias, ";
$sel .= "acres.ftexto, acres.expediente, ";
$sel .= "acres.caratula, acres.sobre, acres.alta, ";
$sel .= "acres_textos.id AS id_2, ";
$sel .= "acres_textos.acres_id, acres_textos.texto ";
$sel .= "FROM acres acres LEFT OUTER JOIN acres_textos acres_textos ON ";
$sel .= "(acres_textos.acres_id = acres.id) ";
$sel .= $search;	 
?>
<?php
//echo $sel;exit;
   $digesto=$jurisprudencia->Execute($sel) or DIE($jurisprudencia->ErrorMsg());
   $digesto_numRows=0;
   $digesto__totalRows=$digesto->RecordCount();
?>
<?php
   $ref=$jurisprudencia->Execute("SELECT * FROM ad_referencias $bus") or DIE($jurisprudencia->ErrorMsg());
   $ref_numRows=0;
   $ref__totalRows=$ref->RecordCount();
?>
<?php
   $modificatorias=$jurisprudencia->Execute("SELECT * FROM ad_modificaciones") or DIE($jurisprudencia->ErrorMsg());
   $modificatorias_numRows=0;
   $modificatorias__totalRows=$modificatorias->RecordCount();
?>
<?php
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $ref_numRows = $ref_numRows + $Repeat1__numRows;
?>
<?php
   $Repeat2__numRows = -1;
   $Repeat2__index= 0;
   $modificatorias_numRows = $modificatorias_numRows + $Repeat2__numRows;
?>
<?php
   $Repeat3__numRows = -1;
   $Repeat3__index= 0;
   $modificatorias_numRows = $modificatorias_numRows + $Repeat3__numRows;
?>
<?php
$Totales = $digesto__totalRows;

?>
<?php
  // *** Recordset Stats, Move To Record, and Go To Record: declare stats variables
  
  // set the record count
  $digesto_total = $digesto->RecordCount();
  
  // set the number of rows displayed on this page
  if ($digesto_numRows < 0) {            // if repeat region set to all records
    $digesto_numRows = $digesto_total;
  } else if ($digesto_numRows == 0) {    // if no repeat regions
    $digesto_numRows = 1;
  }
  
  // set the first and last displayed record
  $digesto_first = 1;
  $digesto_last  = $digesto_first + $digesto_numRows - 1;
  
  // if we have the correct record count, check the other stats
  if ($digesto_total != -1) {
    $digesto_numRows = min($digesto_numRows, $digesto_total);
    $digesto_first  = min($digesto_first, $digesto_total);
    $digesto_last  = min($digesto_last, $digesto_total);
  }
  ?>
<?php
  // *** Recordset Stats: if we don't know the record count, manually count them
 
     // set the number of rows displayed on this page
    if ($digesto_numRows < 0 || $digesto_numRows > $digesto_total) {
      $digesto_numRows = $digesto_total;
    }
  
    // set the first and last displayed record
   $digesto_last  = min($digesto_first + $digesto_numRows - 1, $digesto_total);
    $digesto_first = min($digesto_first, $digesto_total);
?>
<?php $MM_paramName = ""; ?>
<?php
// *** Move To Record and Go To Record: declare variables

$MM_rs	  = &$digesto;
$MM_rsCount   = $digesto_total;
$MM_size      = $digesto_numRows;
$MM_uniqueCol = "";
$MM_paramName = "";
$MM_offset = 0;
$MM_atTotal = false;
$MM_paramIsDefined = ($MM_paramName != "" && isset($$MM_paramName));
?>
<?php
// *** Move To Record: handle 'index' or 'offset' parameter

if (!$MM_paramIsDefined && $MM_rsCount != 0) {

	// use index parameter if defined, otherwise use offset parameter
	if(isset($index)){
		$r = $index;
	} else {
		if(isset($offset)) {
			$r = $offset;
		} else {
			$r = 0;
		}
	}
	$MM_offset = $r;

	// if we have a record count, check if we are past the end of the recordset
	if ($MM_rsCount != -1) {
		if ($MM_offset >= $MM_rsCount || $MM_offset == -1) {  // past end or move last
			if (($MM_rsCount % $MM_size) != 0) {  // last page not a full repeat region
				$MM_offset = $MM_rsCount - ($MM_rsCount % $MM_size);
			}
			else {
				$MM_offset = $MM_rsCount - $MM_size;
			}
		}
	}

	// move the cursor to the selected record
	for ($i=0;!$MM_rs->EOF && ($i < $MM_offset || $MM_offset == -1); $i++) {
		$MM_rs->MoveNext();
	}
	if ($MM_rs->EOF) $MM_offset = $i;  // set MM_offset to the last possible record
}
?>
<?php
// *** Move To Record: if we dont know the record count, check the display range

if ($MM_rsCount == -1) {

  // walk to the end of the display range for this page
  for ($i=$MM_offset; !$MM_rs->EOF && ($MM_size < 0 || $i < $MM_offset + $MM_size); $i++) {
    $MM_rs->MoveNext();
  }

  // if we walked off the end of the recordset, set MM_rsCount and MM_size
  if ($MM_rs->EOF) {
    $MM_rsCount = $i;
    if ($MM_size < 0 || $MM_size > $MM_rsCount) $MM_size = $MM_rsCount;
  }

  // if we walked off the end, set the offset based on page size
  if ($MM_rs->EOF && !$MM_paramIsDefined) {
    if (($MM_rsCount % $MM_size) != 0) {  // last page not a full repeat region
      $MM_offset = $MM_rsCount - ($MM_rsCount % $MM_size);
    } else {
      $MM_offset = $MM_rsCount - $MM_size;
    }
  }

  // reset the cursor to the beginning
  $MM_rs->MoveFirst();

  // move the cursor to the selected record
  for ($i=0; !$MM_rs->EOF && $i < $MM_offset; $i++) {
    $MM_rs->MoveNext();
  }
}
?>
<?php
// *** Move To Record: update recordset stats

// set the first and last displayed record
$digesto_first = $MM_offset + 1;
$digesto_last  = $MM_offset + $MM_size;
if ($MM_rsCount != -1) {
  $digesto_first = $digesto_first<$MM_rsCount?$digesto_first:$MM_rsCount;
  $digesto_last  = $digesto_last<$MM_rsCount?$digesto_last:$MM_rsCount;
}

// set the boolean used by hide region to check if we are on the last record
$MM_atTotal = ($MM_rsCount != -1 && $MM_offset + $MM_size >= $MM_rsCount);
?>
<?php
// *** Go To Record and Move To Record: create strings for maintaining URL and Form parameters

// create the list of parameters which should not be maintained
$MM_removeList = "&index=";
if ($MM_paramName != "") $MM_removeList .= "&".strtolower($MM_paramName)."=";
$MM_keepURL="";
$MM_keepForm="";
$MM_keepBoth="";
$MM_keepNone="";

// add the URL parameters to the MM_keepURL string
reset ($HTTP_GET_VARS);
while (list ($key, $val) = each ($HTTP_GET_VARS)) {
	$nextItem = "&".strtolower($key)."=";
	if (!stristr($MM_removeList, $nextItem)) {
		$MM_keepURL .= "&".$key."=".urlencode($val);
	}
}

// add the URL parameters to the MM_keepURL string
if(isset($HTTP_POST_VARS)){
	reset ($HTTP_POST_VARS);
	while (list ($key, $val) = each ($HTTP_POST_VARS)) {
		$nextItem = "&".strtolower($key)."=";
		if (!stristr($MM_removeList, $nextItem)) {
			$MM_keepForm .= "&".$key."=".urlencode($val);
		}
	}
}

// create the Form + URL string and remove the intial '&' from each of the strings
$MM_keepBoth = $MM_keepURL."&".$MM_keepForm;
if (strlen($MM_keepBoth) > 0) $MM_keepBoth = substr($MM_keepBoth, 1);
if (strlen($MM_keepURL) > 0)  $MM_keepURL = substr($MM_keepURL, 1);
if (strlen($MM_keepForm) > 0) $MM_keepForm = substr($MM_keepForm, 1);
?>
<?php
// *** Move To Record: set the strings for the first, last, next, and previous links

$MM_moveFirst="";
$MM_moveLast="";
$MM_moveNext="";
$MM_movePrev="";
$MM_keepMove = $MM_keepBoth;  // keep both Form and URL parameters for moves
$MM_moveParam = "index";

// if the page has a repeated region, remove 'offset' from the maintained parameters
if ($MM_size > 1) {
  $MM_moveParam = "offset";
  if (strlen($MM_keepMove)> 0) {
    $params = explode("&", $MM_keepMove);
    $MM_keepMove = "";
    for ($i=0; $i < sizeof($params); $i++) {
      list($nextItem) = explode("=", $params[$i]);
      if (strtolower($nextItem) != $MM_moveParam)  {
        $MM_keepMove.="&".$params[$i];
      }
    }
    if (strlen($MM_keepMove) > 0) $MM_keepMove = substr($MM_keepMove, 1);
  }
}

// set the strings for the move to links
if (strlen($MM_keepMove) > 0) $MM_keepMove.="&";
$urlStr = $PHP_SELF."?".$MM_keepMove.$MM_moveParam."=";
$MM_moveFirst = $urlStr."0";
$MM_moveLast  = $urlStr."-1";
$MM_moveNext  = $urlStr.($MM_offset + $MM_size);
$MM_movePrev  = $urlStr.(max($MM_offset - $MM_size,0));
?>
<?php
if ($digesto->Fields("tipo_fallo") == "lac") {$Tfallo = "ACORDADA ";}
if ($digesto->Fields("tipo_fallo") == "lrp") {$Tfallo = "RESOLUCION ";}
list($yy,$mm,$dd) = explode("-",$digesto->Fields("fecha"));
$fecha = $dd ."-" .$mm ."-" .$yy;
?>
<html>
<head>
<title>Resultados Consulta Digesto</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
<script language="JavaScript">
<!--
var SID    = "<?php echo $SID;?>";
var Origen = "<?php echo $origen;?>";
var Buscar = "<?php echo $buscar;?>";

function llamado(nn,bb,tt) {
var nn = nn + " " + bb;
var archivo = "resultados_res.php?SID=" + SID + "&origen=nueva&fallonumero=" + nn + "&tipo=" + tt + "&buscar=numero&base=acores";
var modify=window.open(archivo,"Modifica","resize=1,statusbar=0,toolbar=0,scrollbars=1,width=780,height=400,top=0,left=0");
}
function salir() {
if (Origen == "nueva") {window.close();}
if (!Origen) {location.href="index.php?SID=" + SID;}
}

function MostrarTexto(l) {
var id		=	"<?php echo $digesto->Fields('id');?>";
var num		=	"<?php echo $digesto->Fields('numero');?>";
var fec		=	"<?php echo $fecha; ?>";
var Tfallo	=	"<?php echo $Tfallo;?>";
var archivo = "VerTexto.php?estado=" + l + "&id=" + id + "&num=" + num + "&fec=" + fec + "&Tfallo=" + Tfallo;
var opcion = "toolbar=no,resizable=yes,scrollbars=yes,statusbar=no,width=760,height=300,top=0,left=0";
var ventana=window.open(archivo,"Full_Text",opcion);

}

function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="nones" style="position:absolute; left:150px; top:226px; width:490px; height:89px; z-index:22; visibility: hidden" class="ventana_consultas"> 
  <div align="center"><font face="Arial, Helvetica, sans-serif" size="2">No se 
    han ENCONTRADO REGISTROS para la consulta realizada.<br>
    <b>Total de Registros encontrados: 0</b></font></div>
  <p align="center"> 
    <input type="submit" name="Submit" value="Cerrar" onClick="salir()">
  </p>
</div>
<div id="Layer1" style="position:absolute; left:0px; top:-5px; width:741px; height: 121px"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_10">
    <tr> 
      <td colspan="3"><img src="../imagenes/barra_logo.jpg" width="770" height="83"></td>
    </tr>
    <tr> 
      <td bgcolor="buttonface" width="60%"> Su B&uacute;squeda: 
        <?php
		if (strlen($buscando) > 60) {echo substr($buscando,0,55) .".....";}
		else {echo $buscando;}
		?>
      </td>
      <td bgcolor="buttonface" width="30%"> Total de Registros Encontrados:&nbsp; 
        <?php echo $digesto__totalRows;?>
      </td>
      <td bgcolor="buttonface" width="10%"> 
        <input name="Submit2" type="submit" class="Botton_chico" onClick="salir()" value="Salir">
      </td>
    </tr>
  </table>
</div>
<?php
	if ($Totales == 0 || !$Totales) { ?>
<script>
//resulta.style.visibility='hidden';
nones.style.visibility='visible';
</script>
<?php exit;} ?>
<div id="resulta" style="position:absolute; left:9px; top:124px; width:755px; height:612px; z-index:21;"> 
  <div align="center"></div>
  <table border="0" width="50%" align="center">
    <tr> 
      <td colspan="4" align="center" class="Letra_Verdana_10"><b>Visualizando</b> 
        <?php echo $digesto_first?>
        de 
        <?php echo $digesto_total?>
      </td>
    </tr>
    <tr> 
      <td width="23%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_moveFirst?>"><img src="../imagenes/First.gif" border=0 width="18" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="31%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_movePrev?>"><img src="../imagenes/Previous.gif" border=0 width="14" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveNext?>"><img src="../imagenes/Next.gif" border=0 width="14" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveLast?>"><img src="../imagenes/Last.gif" border=0 width="18" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
    </tr>
  </table>
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_12">
    <tr> 
      <td width="20%" align="right" nowrap bgcolor="#E8E8E8" colspan="2"><b><u> 
        <?php 
		if ($digesto->Fields("tipo_fallo") == "lac") {$TipoResolucion = "Acordada ";}
		if ($digesto->Fields("tipo_fallo") == "lrp") {$TipoResolucion = "Resolución Presidencia ";}
		if ($digesto->Fields("tipo_fallo") == "lra") {$TipoResolucion = "Resolución Adm.General ";}
		echo $TipoResolucion;
		?>
        </u></b></td>
      <td bgcolor="#F4F4F4" colspan="5"> &nbsp;&nbsp;&nbsp;N&uacute;mero:&nbsp; 
        <?php 
		$NumeroResolucion = $digesto->Fields("numero");
		echo $NumeroResolucion;
		?>
        &nbsp;&nbsp;&nbsp; <font color="#660000">Fecha:&nbsp;&nbsp;</font> <b> 
        <?php 
		list($yy,$mm,$dd) = explode("-",$digesto->Fields("fecha"));
		echo $dd ."-" .$mm ."-" .$yy;
		?>
        </b>&#149; 
        <?php 
		$sit = $digesto->Fields("situacion");
		switch ($sit) {
			case "GV"	: 
							$est = "<b>General Vigente</b>";
							break;
			case "GVCM"	:
							$est = "<b>Gral.Vigente c/ Modificaciones</b>";
							break;
			case "PV"	:
							$est = "<b>Particular Vigente</b>";
							break;
			case "NV"	:
							$est = "<b>No Vigente</b>";
							break;
			case "NL"	:
							$est = "<b>No Localizada</b>";
							break;
		} // fin del switch
		echo "<< " .$est ." >>";
		?>
        <input id="vtexto" name="botontexto" type="button" class="Botton_chico" value="Ver Texto" onClick="MostrarTexto('<?php echo $est;?>')">
        <?php 
		if ($digesto->Fields("ftexto") < 1) {
				echo "<script>";
				echo "document.body.all('vtexto').disabled = 1;";
				echo "</script>";
				}
		?>
      </td>
    </tr>
    <?php
	if ($digesto->Fields("expediente") || $digesto->Fields("caratula") ) { ?>
    <tr> 
      <td colspan="7" height="2">&nbsp;</td>
    </tr>
    <tr> 
      <td height="5" align="right" bgcolor="#E8E8E8"><font color="#660000">Datos 
        Expediente:</font></td>
      <td height="5">&nbsp;</td>
      <td height="5" colspan="5" bgcolor="#F4F4F4"> Expediente Nº: 
        <?php 
			echo $digesto->Fields("expediente") ." " .$digesto->Fields("caratula");
		 	if ($digesto->Fields("sobre")) {echo " p/ " .$digesto->Fields("sobre");}
		?>
      </td>
    </tr>
    <?php } ?>
    <tr> 
      <td nowrap height="5" colspan="7">&nbsp;</td>
    </tr>
    <tr> 
      <td width="20%" align="right" nowrap bgcolor="#E8E8E8" height="2" colspan="2"><font color="#660000">Voces:&nbsp;&nbsp;</font></td>
      <td bgcolor="#F4F4F4" height="2" colspan="5"><b> 
        <?php echo strtoupper($digesto->Fields("thesauro"))?>
        </b> : 
        <?php 
		$arra = explode("-",$digesto->Fields("voces"));
		for ($i=0;$i < count($arra);$i++) {
			echo ucwords($arra[$i]) ." - ";
		} // fin del for
		?>
      </td>
    </tr>
    <tr> 
      <td colspan="7" height="5">&nbsp; </td>
    </tr>
    <tr> 
      <td align="right" width="20%" nowrap bgcolor="#E8E8E8" colspan="2"> <b><font color="#660000">Sumario:&nbsp;&nbsp;</font></b></td>
      <td bgcolor="#F4F4F4" colspan="5"> 
        <p align="justify"> 
          <?php echo($digesto->Fields("sumario"));?>
        </p>
      </td>
    </tr>
    <tr> 
      <td colspan="7" height="5">&nbsp;  </td>
    </tr>
    <tr> 
      <td width="20%" align="right" nowrap bgcolor="#E8E8E8" colspan="2"><font color="#660000">Ubicaci&oacute;n 
        (libro/fojas):&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="5"> &nbsp; <font color="#660000">&nbsp;</font> 
        <?php echo $digesto->Fields("libro")?>
        - 
        <?php echo $digesto->Fields("fojas")?>
      </td>
    </tr>
    <tr> 
      <td height="5" colspan="7" nowrap><font color="#660000">&nbsp;</font> &nbsp; 
        &nbsp; </td>
    </tr>
    <tr> 
      <td width="20%" align="right" nowrap bgcolor="#E8E8E8" colspan="2"><font color="#660000">Magistrados 
        Firmantes:&nbsp;&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="5"> <b> 
        <?php echo $digesto->Fields("magistrados")?>
        </b></td>
    </tr>
    <?php
		if ($digesto->Fields("referencias")) { ?>
    <tr> 
      <td width="20%" align="right" nowrap bgcolor="#E8E8E8" colspan="2"><font color="#660000">Referencias 
        Internas:&nbsp;&nbsp;</font></td>
      <td bgcolor="#F4F4F4" colspan="5"> 
        <?php 
		$ref = explode("-",$digesto->Fields("referencias"));
		for ($i=0;$i < count($ref);$i++) {
			list($nn,$bb) = explode(" ",$ref[$i]);
			$nn = substr($nn,3,strlen($nn));
			$tt = substr($ref[$i],0,3);
			echo "<a href=\"javascript:llamado('$nn','$bb','$tt')\">" .$ref[$i] ."</a> -";
		} //fin del for
		?>
      </td>
    </tr>
    <?php } ?><?php
$nfallo = $digesto->Fields("numero");
$tfallo = $digesto->Fields("tipo_fallo");
$bus = " WHERE resolucion='" .$tfallo .$nfallo ."'";
   $ref=$jurisprudencia->Execute("SELECT * FROM ad_referencias $bus") or DIE($jurisprudencia->ErrorMsg());
   $ref_numRows=0;
   $ref__totalRows=$ref->RecordCount();
 ?><?php 
	if ($ref__totalRows > 0) { 
	?>
    <tr> 
      <td colspan="7" align="center" nowrap bgcolor="#E8E8E8"><font color="#660000"><b>Referencias 
        Normativas:</b></font></td>
    </tr>
    <tr> 
      <td nowrap width="20%" colspan="2" align="center" bgcolor="#E8E8E8">Tipo 
        Norma</td>
      <td nowrap width="19%" align="center" bgcolor="#E8E8E8">N&uacute;mero</td>
      <td nowrap align="center" bgcolor="#E8E8E8">Art&iacute;culo</td>
      <td nowrap width="13%" align="center" bgcolor="#E8E8E8">Inc./Parr./Apart.</td>
      <td nowrap width="14%" align="center" bgcolor="#E8E8E8">A&ntilde;o</td>
      <td nowrap width="14%" align="center" bgcolor="#E8E8E8">Provincia</td>
    </tr>
    <?php while (($Repeat1__numRows-- != 0) && (!$ref->EOF)) 
   { 
?>
    <tr> 
      <td width="20%" nowrap bgcolor="#F4F4F4" colspan="2" align="center"><b> 
        <?php echo $ref->Fields("norma")?>
        </b></td>
      <td bgcolor="#F4F4F4" width="19%" align="center"> 
        <?php 
			if ($ref->Fields("numero")) {echo $ref->Fields("numero");}
				else {echo "***";}
		?>
      </td>
      <td bgcolor="#F4F4F4" align="center"> 
        <?php 
			if ($ref->Fields("articulo")) {echo $ref->Fields("articulo");}
			else {echo "***";}
		?>
        &nbsp; </td>
      <td bgcolor="#F4F4F4" width="13%" align="center"> 
        <?php 
			if ($ref->Fields("inciso")) {echo $ref->Fields("inciso");}
			else {echo "***";}
		?>
      </td>
      <td bgcolor="#F4F4F4" width="14%" align="center"> 
        <?php 
			if ($ref->Fields("ano")) {echo $ref->Fields("ano");}
			else {echo "***";}
		?>
      </td>
      <td bgcolor="#F4F4F4" width="14%" align="center"> 
        <?php
			if ($ref->Fields("provincia")) {echo $ref->Fields("provincia");}
			else {echo "***";}
		?>
      </td>
    </tr>
    <?php
  $Repeat1__index++;
  $ref->MoveNext();
}
 ?>
    <tr> 
      <td colspan="7" nowrap bgcolor="#FFFFFF">&nbsp; </td>
    </tr>
    <?php }?><?php
$nfallo = $digesto->Fields("numero");
$tfallo = $digesto->Fields("tipo_fallo");
$modif = " WHERE modificado_por='" .$tfallo .$nfallo ."' ";
   $modificatorias=$jurisprudencia->Execute("SELECT * FROM ad_modificaciones $modif") or DIE($jurisprudencia->ErrorMsg());
   $modificatorias_numRows=0;
   $modificatorias__totalRows=$modificatorias->RecordCount();
?><?php
	if ($modificatorias__totalRows > 0) { ?>
    <tr> 
      <td colspan="7" align="center" nowrap bgcolor="#E8E8E8"><font color="#660000"><b><font color="#333333"><u>
	  <?php echo "$TipoResolucion  $NumeroResolucion - "; ?>
	  Modifica A:</u></font></b></font></td>
    </tr>
    <tr> 
      <td nowrap align="center" bgcolor="#E8E8E8"><font color="#660000"><b>N&uacute;mero</b></font></td>
      <td nowrap align="center" bgcolor="#E8E8E8">&nbsp;</td>
      <td colspan="5" nowrap align="center" bgcolor="#E8E8E8"><font color="#660000"><b>Detalle 
        de modificaciones</b></font></td>
    </tr>
    <?php while (($Repeat2__numRows-- != 0) && (!$modificatorias->EOF)) 
   { 
?>
    <tr> 
      <td nowrap bgcolor="#F4F4F4" align="center"> 
        <?php 
		$dat =$modificatorias->Fields("modificado_el");
		list($nn,$bb) = explode(" ",$dat);
		$nn = substr($nn,3,strlen($nn));
		$tt = substr($dat,0,3);
		echo "<a href=\"javascript:llamado('$nn','$bb','$tt')\">" .$dat ."</a>";
		?>
		</td>
      <td nowrap bgcolor="#F4F4F4" align="center">&nbsp;</td>
      <td colspan="5" bgcolor="#F4F4F4"> 
        <?php echo "<p align='justify'>" .$modificatorias->Fields("observaciones") ."</p>";?>
      </td>
    </tr>
	<tr><td colspan="3" height="10">&nbsp;</td></tr>
    <?php
  $Repeat2__index++;
  $modificatorias->MoveNext();
}
?><?php } ?><?php
$nfallo = $digesto->Fields("numero");
$tfallo = $digesto->Fields("tipo_fallo");
$modif = " WHERE modificado_el='" .$tfallo .$nfallo ."' ";
   $modificatorias=$jurisprudencia->Execute("SELECT * FROM ad_modificaciones $modif") or DIE($jurisprudencia->ErrorMsg());
   $modificatorias_numRows=0;
   $modificatorias__totalRows=$modificatorias->RecordCount();
?><?php
	if ($modificatorias__totalRows > 0) { ?>
    <tr> 
      <td colspan="7" nowrap bgcolor="#FFFFFF" align="center">&nbsp;      </td>
    </tr>
    <tr> 
      <td colspan="7" align="center" nowrap bgcolor="#E8E8E8"><font color="#660000"><b><font color="#000000"><u>
	  <?php echo "$TipoResolucion  $NumeroResolucion - "; ?>
	  Modificada POR:</u></font></b></font></td>
    </tr>
    <tr> 
      <td align="center" nowrap bgcolor="#E8E8E8"><b><font color="#660000">N&uacute;mero</font></b></td>
      <td align="center" nowrap bgcolor="#E8E8E8">&nbsp;</td>
      <td colspan="5" align="center" nowrap bgcolor="#E8E8E8"><b><font color="#660000">Detalle 
        de modificaciones</font></b></td>
    </tr>
    <?php while (($Repeat3__numRows-- != 0) && (!$modificatorias->EOF)) 
   { 
?>
    <tr> 
      <td nowrap bgcolor="#F4F4F4" align="center"> 
        <?php
		$dat =$modificatorias->Fields("modificado_por");
		$nn = substr($dat,3,strlen($dat));
		$tt = substr($dat,0,3);
		echo "<a href='resultados_res.php?SID=" .$SID ."&origen=nueva&fallonumero=" .$nn ."&tipo=" .$tt ."&buscar=numero&base=acores' target='_blank'>" .$dat ."</a> -";
		?>
      </td>
      <td nowrap bgcolor="#F4F4F4" align="center">&nbsp;</td>
      <td colspan="5" bgcolor="#F4F4F4"> 
        <?php echo $modificatorias->Fields("observaciones")?>
      </td>
    </tr>
    <?php
  $Repeat3__index++;
  $modificatorias->MoveNext();
}
?><?php } ?>
  </table>
  <div align="center"> 
    <hr>
  </div>
  <table border="0" width="50%" align="center">
    <tr> 
      <td colspan="4" align="center" class="Letra_Verdana_10"><b>Visualizando:</b> 
        <?php echo $digesto_first?>
        de 
        <?php echo $digesto_total?>
      </td>
    </tr>
    <tr> 
      <td width="23%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_moveFirst?>"><img src="../imagenes/First.gif" border=0 width="18" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="30%" align="center"> 
        <?php if ($MM_offset != 0) { ?>
        <a href="<?php echo $MM_movePrev?>"><img src="../imagenes/Previous.gif" border=0 width="14" height="13"></a> 
        <?php } // end $MM_offset != 0 ?>
      </td>
      <td width="24%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveNext?>"><img src="../imagenes/Next.gif" border=0 width="14" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
      <td width="23%" align="center"> 
        <?php if (!$MM_atTotal) { ?>
        <a href="<?php echo $MM_moveLast?>"><img src="../imagenes/Last.gif" border=0 width="18" height="13"></a> 
        <?php } // end !$MM_atTotal ?>
      </td>
    </tr>
  </table>
</div>
</body>
</html>
<?php
  $digesto->Close();
?><?php
  $ref->Close();
?><?php
  $modificatorias->Close();
?>
