<?php
//	........ captura del ip del cliente .........
if ($SID) {
			session_id($SID);
			session_start();
			$NomUsu	=	$_SESSION['NomUsu'];
			$usr	= 	$_SESSION['visible'];
			if ($buscar=="Vprincipal") {
					$_SESSION['Sbuscar'] = $buscar;
					$_SESSION['Sletra']  = $letra;
					$buscar = "";
					$letra = "";
					}
			if (!$buscar) {$buscar = $_SESSION['Sbuscar'];}
			$tipo = $_SESSION['Stipo'];
			if ($buscar == "Vprincipal") {$letra = $_SESSION['Sletra'];}
			if ($buscar == "bibliorato") {
						$Libro		=	$_SESSION['Slibro'];
						$LibroBis	=	$_SESSION['SlibroBis'];
						$Fojas		=	$_SESSION['Sfojas'];
						$FojasBis	=	$_SESSION['SfojasBis'];
						}
			if ($buscar == "expediente") {
						$nexpte		=	$_SESSION['Snexpte'];
						$actor		=	$_SESSION['Sactor'];
						$sobre		=	$_SESSION['Ssobre'];
						}
			if ($buscar == "SVautos") {
						$subvoces	=	$_SESSION['Svoces'];		
						$sub_mes	=	$_SESSION['Smes'];
						$sub_ano	=	$_SESSION['Sano'];
						}
			if ($buscar == "voces") {
						$voces		=	$_SESSION['Svoces'];		
						$vigentes	=	$_SESSION['Svigentes'];
						$mes		=	$_SESSION['Smes'];
						$ano		=	$_SESSION['Sano'];
						}
			if ($buscar == "numero") {
						$fallonumero=	$_SESSION['Sfallonumero'];
						$tnumero	=	$_SESSION['Stnumero'];
						}
			}

if (!$SID) {
			$ipp  = $REMOTE_ADDR;
			$inf = explode(".",$ipp);
			$usuario = $inf[0];
			//$usuario = '5'; // simulación de usuario externo no logueado
			if ($usuario == '10') {$usr = 1;}
			if ($usuario != '10') {$usr = 0;}
			session_start();
			$SID = session_id();
			$_SESSION['visible'] = $usr;

			}
//	.................... ANALISIS DE LAS VARIABLES DE SESSION ......................
if (!$tipo)					{$tipo = "0";}
if (!$vigentes)				{$vigentes = "GV";}
if (!$mes)					{$mes = "0";}
if (!$ano || $ano == "0") 	{$ano = "";}
if (!$tnumero)				{$tnumero = "0";}

//	................................................................................
$hoy = date("d-m-Y");
if ($letra=="todas") {$letra = "";}

$coneccion = "juris_consulta";
if ($usuario ==10) {$visible = 1;}

?><?php


  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../../adodb/adodb.inc.php");
  require("./../../../../Connections/jurisprudencia.php");
?><?php

if ($letra) {$lin = " WHERE thesauro like('$letra%') ";}
if (!$letra) $lin = " WHERE thesauro != '.' ";
if ($usr == 0) {
		if ($lin) {$lin .= " AND ";}
		else {$lin = " WHERE ";}
		$lin .= " visible = '1' ";
		$estad = " AND visible = '1' ";
		}
?><?php
   $Taco=$jurisprudencia->Execute("SELECT date_format(max(fecha),'%d-%m-%Y') as Ultima, count(*) as Total FROM acres WHERE tipo_fallo='lac' $estad group by tipo_fallo") or DIE($jurisprudencia->ErrorMsg());
   $Taco_numRows=0;
   $Taco__totalRows=$Taco->RecordCount();
?><?php
   $Trep=$jurisprudencia->Execute("SELECT date_format(max(fecha),'%d-%m-%Y') as Ultima, count(*) as Total FROM acres WHERE tipo_fallo='lrp' $estad group by tipo_fallo") or DIE($jurisprudencia->ErrorMsg());
   $Trep_numRows=0;
   $Trep__totalRows=$Trep->RecordCount();
?><?php
   $Trea=$jurisprudencia->Execute("SELECT date_format(max(fecha),'%d-%m-%Y') as Ultima, count(*) as Total FROM acres WHERE tipo_fallo='lra' $estad group by tipo_fallo") or DIE($jurisprudencia->ErrorMsg());
   $Trea_numRows=0;
   $Trea__totalRows=$Trea->RecordCount();
?><?php
   $Taua=$jurisprudencia->Execute("SELECT date_format(max(fecha),'%d-%m-%Y') as Ultima, count(*) as Total FROM aa_fallos") or DIE($jurisprudencia->ErrorMsg());
   $Taua_numRows=0;
   $Taua__totalRows=$Taua->RecordCount();
?><?php
   $thesauro=$jurisprudencia->Execute("SELECT thesauro,count(*) as total FROM acres $lin group by thesauro") or DIE($jurisprudencia->ErrorMsg());
   $thesauro_numRows=0;
   $thesauro__totalRows=$thesauro->RecordCount();
?><?php
   $tautos=$jurisprudencia->Execute("SELECT thesauro as VPpal,count(*) as total  FROM jurisprudencia.aa_sumarios  group by thesauro") or DIE($jurisprudencia->ErrorMsg());
   $tautos_numRows=0;
   $tautos__totalRows=$tautos->RecordCount();
?><?php
$Tac	=	$Taco->Fields("Total");
$Uac	=	$Taco->Fields("Ultima");
$Trp	=	$Trep->Fields("Total");
$Urp	=	$Trep->Fields("Ultima");
$Tra	=	$Trea->Fields("Total");
$Ura	=	$Trea->Fields("Ultima");
$Taa	=	$Taua->Fields("Total");
$Uaa	=	$Taua->Fields("Ultima");
if (!$Tra) {
			$Tra = 0;
			$Ura="***";
			}
		
$Total_1=	$Tac + $Trp + $Tra;
?>
<html>
<head>
<title>Consultas Digesto Administrativo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
<script language='javascript' SRC="funciones/menu_func.js"></script>
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";
var laletra = "<?php echo $letra;?>";
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);

//-->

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
<style type="text/css">
<!--
.Menu_Celdas_Over {  color: #FFFFFF; background-color: #6699CC; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin; cursor: hand}
.Menu_Celdas_Clik { background-color: #CCCCCC; border-style: inset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
-->
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="Barra" style="position:absolute; left:0px; top:-5px; width:700; height:70px; z-index:23"><img src="../imagenes/barra_logo.jpg" width="770" height="83"></div>
<div id="Menu" style="position:absolute; left:11px; top:93px; width:184px; height:329px; z-index:19" class="ventana_buttonface"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td bgcolor="#CCCCCC" align="center" class="Letra_10"><u>Buscar Informaci&oacute;n</u></td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center" height="121">
    <tr> 
      <td height="99"> 
        <table width="91%" border="0" cellspacing="2" cellpadding="0" align="center" class="Letra_10">
          <tr> 
            <td class="Letra_10" height="23" align="center"><b>Acordadas y Resoluciones</b></td>
          </tr>
          <tr> 
            <td class="V_buttonface_Cursor"  onclick="ActivaPrograma(this.id)" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)" id="1">&nbsp;Voces 
              Principales</td>
          </tr>
          <tr> 
            <td class="V_buttonface_Cursor"  onclick="ActivaPrograma(this.id)"  id="2" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)" >&nbsp;Sub 
              Voces</td>
          </tr>
          <tr> 
            <td class="V_buttonface_Cursor"  onclick="ActivaPrograma(this.id)"  id="3" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)" >&nbsp;N&uacute;mero 
              de Resoluci&oacute;n</td>
          </tr>
          <tr> 
            <td class="V_buttonface_Cursor" id="4" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)"  onclick="ActivaPrograma(this.id)" >&nbsp;Ver 
              Toda la Informaci&oacute;n</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center" height="103">
    <tr> 
      <td> 
        <table width="91%" border="0" cellspacing="2" cellpadding="0" align="center" class="Letra_10">
          <tr> 
            <td class="Letra_10" align="center" height="21"><b>Autos Administrativos</b></td>
          </tr>
          <tr> 
            <td class="V_buttonface_Cursor" id="5" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)"   onclick="ActivaPrograma(this.id)" >&nbsp;Voces 
              Principales</td>
          </tr>
          <tr> 
            <td class="V_buttonface_Cursor" id="6" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)"   onclick="ActivaPrograma(this.id)">&nbsp;Sub 
              Voces</td>
          </tr>
          <tr> 
            <td class="V_buttonface_Cursor" id="7" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)"   onclick="ActivaPrograma(this.id)">&nbsp;Otras 
              B&uacute;squedas</td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
  <br>
  <table width="85%" border="0" cellspacing="2" cellpadding="0" class="Letra_10" align="center">
    <tr>
      <td id="100" class="V_buttonface_Cursor" align="center" onclick="ActivaPrograma(this.id)" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)">Login Usuarios </td>
    </tr>
    <tr> 
      <td id="10" class="V_buttonface_Cursor" align="center" onclick="ActivaPrograma(this.id)" onmouseout="ActivaCelda(this.id)"  onmouseover="ActivaCelda(this.id)">Salir 
        del Digesto</td>
    </tr>
  </table>
</div>
<div id="Vprincipal" style="position:absolute; left:260px; top:90px; width:507px; height:315px; z-index:16; background-color: #D3DEEB; layer-background-color: #D3DEEB; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_Verdana_10">
    <tr> 
      <td width="96%">VOCES PRINCIPALES: Existentes en el Digesto Administrativo</td>
      <td width="4%"> 
        <input type="submit" name="Submit" value="X" class="Botton_chico"onclick="QuitaMenu()">
      </td>
    </tr>
  </table>
  <table width="100%" border="0" cellspacing="2" cellpadding="0" class="Letra_Verdana_12">
    <tr class="ventana_buttonface"> 
      <td width="50" align="center"><a href="javascript:BuscarLetras('a')">A</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('b')">B</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('c')">C</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('d')">D</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('e')">E</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('f')">F</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('g')">G</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('h')">H</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('i')">I</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('j')">J</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('k')">K</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('l')">L</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('m')">M</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('n')">N</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('ñ')">&Ntilde;</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('o')">O</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('p')">P</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('q')">Q</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('r')">R</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('s')">S</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('t')">T</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('u')">U</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('v')">V</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('w')">W</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('x')">X</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('y')">Y</a></td>
      <td width="50" align="center"><a href="javascript:BuscarLetras('z')">Z</a></td>
    </tr>
    <tr> 
      <td colspan="27"> 
        <hr width="95%">
      </td>
    </tr>
  </table>
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" width="50%" rowspan="6"> 
        <select name="voz" size="13" multiple  onchange="SelVoz()" class="Letra_9">
          <?php
  if ($thesauro__totalRows > 0){
    $thesauro__index=0;
    $thesauro->MoveFirst();
    WHILE ($thesauro__index < $thesauro__totalRows){
?>
          <option value="<?php echo $thesauro->Fields("thesauro")?>"> 
          <?php
		  $ppal = $thesauro->Fields("thesauro");
		  if (strlen($ppal) > 35) {
		  					$ppal = substr($ppal,0,35);
							$ppal .= ".....";
							}

		  echo ucwords(strtolower($ppal)) ."     (" .$thesauro->Fields("total") .")";
		  ?>
          </option>
          <?php
      $thesauro->MoveNext();
      $thesauro__index++;
    }
    $thesauro__index=0;  
    $thesauro->MoveFirst();
  }
?>
        </select>
      </td>
      <td valign="middle" width="50%" height="49" align="center" class="Letra_10"> 
        <p> 
          <?php
		if ($letra) {echo "Lista de Voces con: <b>" .strtoupper($letra) ."</b>";}
		else {echo "Voces Principales: <b>Todas</b>";}
		?>
          <br>
          Encontradas: 
          <?php echo $thesauro__totalRows;?>
        </p>
      </td>
    </tr>
    <tr> 
      <td align="center" valign="middle" width="50%" class="Letra_10" height="2" bgcolor="#D1CBC0"> 
      </td>
    </tr>
    <tr> 
      <td align="center" valign="middle" width="50%" class="Letra_10" height="24">MULTIPLE 
        SELECCION:</td>
    </tr>
    <tr> 
      <td valign="top" width="50%" class="Letra_10" height="38"><b><font color="#660000">1.</font></b> 
        Seleccione <b>una Voz</b> pulsando con el Mouse sobre la misma.</td>
    </tr>
    <tr> 
      <td valign="top" width="50%" class="Letra_10" height="68"><b><font color="#660000">2.</font></b> 
        Para seleccionar <b>M&aacute;s de una Voz</b> pulse la tecla Control (Ctrl) 
        y mant&eacute;ngala pulsada cada vez que seleccione una voz.</td>
    </tr>
    <tr> 
      <td valign="top" width="50%" class="Letra_10"><b><font color="#660000">3.</font></b> 
        Para <b>Desmarcar</b> una voz realice el mismo procedimiento del pto.-2- 
        sobre cada voz ya seleccionada.</td>
    </tr>
    <tr> 
      <td align="center" height="49" valign="middle" colspan="2"> 
        <input type="button" name="Submit3" value="Buscar" class="Botton_chico" onclick="BThesauro()">
        <input type="button" name="Submit5" value="Borrar" class="Botton_chico" onclick="EliminaSeleccion()">
        <input type="submit" name="Submit4" value="Ver Todas" class="Botton_chico" onclick="location.href='index.php?letra=todas'">
        <input type="button" name="Submit2" value="Cerrar" onclick="QuitaMenu()" class="Botton_chico">
      </td>
    </tr>
  </table>
</div>
<div id="estadisticas" style="position:absolute; left:209px; top:96px; width:551px; height:301px; z-index:26;"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_Verdana_10" align="center">
    <tr> 
      <td colspan="4" class="Letra_Verdana_10" align="center" id="Texto">
	  <?php
	  	echo "<b>&laquo;&laquo;Bienvenido <span class='Letra_10'>" .$NomUsu ."</span> al Sistema de Consultas &raquo;&raquo;</b>";
		?>
	  </td>
    </tr>
    <tr> 
      <td colspan="4">&nbsp;</td>
    </tr>
    <tr> 
      <td colspan="4">El Digesto Administrativo se encuentra dividido en dos grandes 
        Bancos de Datos:</td>
    </tr>
    <tr> 
      <td colspan="4" height="33"><b>1. </b>Acordadas - Resoluciones de Presidencia 
        - Resoluciones de Administraci&oacute;n General.</td>
    </tr>
    <tr> 
      <td colspan="4" height="2"><b>2.</b> Autos Administrativos.</td>
    </tr>
    <tr> 
      <td class="Letra_10" colspan="4" height="2" bgcolor="buttonface" align="center"></td>
    </tr>
  </table>
  <table class="Letra_10" cellpadding="0" cellspacing="0" border="0" width="93%" align="center">
    <tr> 
      <td class="Letra_Verdana_10" align="center" colspan="4" height="32"><b> 
        &laquo;&laquo; Bases de Datos &raquo;&raquo;</b></td>
    </tr>
    <tr> 
      <td class="Letra_Verdana_10" align="center" width="50%"><b>Tipo Resoluci&oacute;n</b></td>
      <td class="Letra_10" align="center" width="15%"><b>Cantidad</b></td>
      <td class="Letra_10" align="center" width="24%"><b>Ultima Almacenada</b></td>
      <td class="Letra_10" align="center" width="11%"><b>Total</b></td>
    </tr>
    <tr> 
      <td colspan="4" align="right" bgcolor="buttonface" height="2"></td>
    </tr>
    <tr> 
      <td width="50%" align="right">Acordadas:</td>
      <td width="15%" align="right"><b>&nbsp; 
        <?php echo $Tac;?>
        &nbsp;&nbsp; </b></td>
      <td width="24%" nowrap align="center">&nbsp;&nbsp; 
        <?php echo $Uac;?>
      </td>
      <td width="11%">&nbsp;</td>
    </tr>
    <tr> 
      <td width="50%" align="right">Resoluciones de Presidencia:</td>
      <td width="15%" align="right"><b>&nbsp; 
        <?php echo $Trp;?>
        &nbsp;&nbsp; </b></td>
      <td width="24%" nowrap align="center">&nbsp;&nbsp; 
        <?php echo $Urp;?>
      </td>
      <td width="11%">&nbsp;</td>
    </tr>
    <tr> 
      <td width="50%" align="right" nowrap>Resoluciones de Administraci&oacute;n 
        General:</td>
      <td width="15%" align="right"><b>&nbsp; 
        <?php echo $Tra;?>
        &nbsp;&nbsp; </b></td>
      <td width="24%" nowrap align="center">&nbsp;&nbsp; 
        <?php echo $Ura;?>
      </td>
      <td width="11%">&nbsp;</td>
    </tr>
    <tr> 
      <td width="50%" align="right">&nbsp;</td>
      <td width="15%">&nbsp;</td>
      <td width="24%">&nbsp;</td>
      <td align="right" width="11%">&nbsp;</td>
    </tr>
    <tr> 
      <td width="50%" align="right" bgcolor="buttonface">Sub-Total :</td>
      <td width="15%" bgcolor="buttonface" nowrap align="right"><b> <font color="#660000"> 
        <?php echo $Total_1;?>
        </font></b> </td>
      <td width="24%" bgcolor="buttonface" nowrap>&nbsp; </td>
      <td align="right" width="11%" bgcolor="buttonface"><b><font color="#660000"> 
        </font></b> &nbsp;</td>
    </tr>
    <tr> 
      <td colspan="4"> 
        <hr>
      </td>
    </tr>
    <tr> 
      <td width="50%" align="right">Autos Administrativos:</td>
      <td width="15%" align="right"><b> 
        <?php echo $Taa;?>
        </b>&nbsp;&nbsp;</td>
      <td width="24%" nowrap align="center">&nbsp;&nbsp; 
        <?php echo $Uaa;?>
      </td>
      <td width="11%">&nbsp;</td>
    </tr>
    <tr> 
      <td width="50%" align="right">&nbsp;</td>
      <td width="15%" align="right">&nbsp;</td>
      <td width="24%">&nbsp;</td>
      <td align="right" width="11%">&nbsp;</td>
    </tr>
    <tr> 
      <td width="50%" align="right" bgcolor="buttonface">Total de Registros al 
        <?php echo $hoy;?>
        :</td>
      <td width="15%" bgcolor="buttonface">. . . . . . . . . . . .</td>
      <td width="24%" bgcolor="buttonface">&nbsp;. . . . . . . . . . . . . . . 
        . . . . .</td>
      <td align="center" width="11%" bgcolor="buttonface"> <font color="#660000"> 
        <b> 
        <?php echo $Total_1 + $Taa;?>
        </b></font> &nbsp;</td>
    </tr>
    <tr> 
      <td colspan="4"> 
        <hr>
      </td>
    </tr>
    <tr align="center">
      <td colspan="4" class="Letra_10">&laquo;&laquo; Consultas y/o Sugerencias: <a href="mailto:digestoadm@jus.mendoza.gov.ar">digestoadm@jus.mendoza.gov.ar</a> &raquo;&raquo;</td>
    </tr>
  </table>
</div>
<div id="Vsel" style="position:absolute; left:9px; top:115px; width:203px; height:297px; z-index:17; visibility: hidden" class="ventana_buttonface"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_Verdana_10">
    <tr> 
      <td align="center" bgcolor="#D3DEEB" width="83%">Voces Seleccionadas</td>
      <td align="center" bgcolor="#D3DEEB" width="17%" valign="middle"> 
        <input type="button" name="Submit7" value="x" class="Botton_chico" onclick="QuitaMenu()">
      </td>
    </tr>
  </table>
  <br>
  <table width="80%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <div align="center"> 
          <select name="VozSeleccionada" size="15">
          </select>
        </div>
      </td>
    </tr>
  </table>
</div>
<div id="Thautos" style="position:absolute; left:207px; top:94px; width:561px; height:329px; z-index:27; background-color: #E7DCD1; layer-background-color: #E7DCD1; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_Verdana_10">
    <tr> 
      <td align="center">Listado de Voces Principales de Autos Administrativos</td>
    </tr>
  </table>
  <br>
  <table width="98%" border="1" cellspacing="0" cellpadding="0" align="center" height="280">
    <tr> 
      <td height="257"> 
        <table width="96%" border="0" cellspacing="0" cellpadding="0" class="Letra_10" align="center">
          <tr> 
            <td align="center" width="50%" rowspan="3"> 
              <select class="Letra_9" name="VPautos" size="15" multiple onChange="Conteo()">
                <?php
  if ($tautos__totalRows > 0){
    $tautos__index=0;
    $tautos->MoveFirst();
    WHILE ($tautos__index < $tautos__totalRows){
?>
                <option value="<?php echo $tautos->Fields("VPpal")?>"> 
                <?php echo $tautos->Fields("VPpal") ." (" .$tautos->Fields("total") .")";?>
                </option>
                <?php
      $tautos->MoveNext();
      $tautos__index++;
    }
    $tautos__index=0;  
    $tautos->MoveFirst();
  }
?>
              </select>
            </td>
            <td width="50%" valign="top"><b><font color="#660000">1.</font></b> 
              Seleccione <b>una Voz</b> pulsando con el Mouse sobre la misma.</td>
          </tr>
          <tr> 
            <td width="50%" valign="top"><b><font color="#660000">2.</font></b> 
              Para seleccionar <b>M&aacute;s de una Voz</b> pulse la tecla Control 
              (Ctrl) y mant&eacute;ngala pulsada cada vez que seleccione una voz.</td>
          </tr>
          <tr> 
            <td width="50%" valign="top"><b><font color="#660000">3.</font></b> 
              Para <b>Desmarcar</b> una voz realice el mismo procedimiento del 
              pto.-2- sobre cada voz ya seleccionada.</td>
          </tr>
          <tr> 
            <td align="center" width="50%">&nbsp;</td>
            <td width="50%">&nbsp;</td>
          </tr>
          <tr> 
            <td align="center" colspan="2"> 
              <input type="button" name="BVth" value="Buscar: " class="Botton_chico" onClick="BThesauro('aa')">
              <input type="button" name="Submit52" value="DesMarcar Todas" class="Botton_chico" onClick="EliminaSeleccion()">
              <input type="button" name="Submit22" value="Cerrar" onClick="QuitaMenu()" class="Botton_chico">
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
<div id="SubVoces" style="position:absolute; left:220px; top:123px; width:534px; height:228px; z-index:14; background-color: #E4E8ED; layer-background-color: #E4E8ED; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td> 
        <div align="center"><font color="#660000"><b><font face="Arial, Helvetica, sans-serif" size="2">Ingrese 
          Voces para Acordadas y Resoluciones</font></b></font></div>
      </td>
    </tr>
  </table>
  <hr>
  <form name="form1" method="post" action="resultados_res.php" onSubmit="return Verifica(0)">
    <table width="98%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td width="11%" align="right" class="Letra_10" nowrap><font color="#660000">Voces:&nbsp;</font></td>
        <td width="51%" height="30" class="Letra_10" nowrap>&nbsp; 
          <input type="text" name="voces" size="37" value="<?php echo $voces;?>">
        </td>
        <td align="center" rowspan="3" class="Letra_10" valign="top" width="38%"> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr bgcolor="#E5E5E5"> 
              <td colspan="2" class="Letra_Verdana_10" align="center"><b>Buscar 
                Resultados:</b></td>
            </tr>
            <tr bgcolor="#E5E5E5"> 
              <td colspan="2" class="Letra_10"> 
                <hr>
              </td>
            </tr>
            <tr bgcolor="#E5E5E5"> 
              <td align="right" width="84%" class="Letra_10" bgcolor="#E5E5E5" > 
                <label for="Uno">Con todas las Palabras:&nbsp;</label></td>
              <td width="16%" align="center"> 
                <input type="radio" name="palabras" value="todas" checked id="Uno">
              </td>
            </tr>
            <tr bgcolor="#E5E5E5"> 
              <td align="right" width="84%" class="Letra_10" bgcolor="#E5E5E5"> 
                <label for="Dos">Con la Frase Exacta:&nbsp;</label></td>
              <td width="16%" align="center"> 
                <input type="radio" name="palabras" value="frase" id="Dos">
              </td>
            </tr>
            <tr bgcolor="#E5E5E5"> 
              <td align="right" width="84%" nowrap class="Letra_10" > <label for="Tres">Con 
                Algunas de las Palabras:&nbsp;</label></td>
              <td width="16%" align="center"> 
                <input type="radio" name="palabras" value="algunas" id="Tres">
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr> 
        <td align="right" height="5" width="11%" class="Letra_10" nowrap><font color="#660000">Tipo 
          Res.:&nbsp;</font></td>
        <td height="30" width="51%" class="Letra_10" nowrap>&nbsp; 
          <select name="tipo">
            <option value="0" selected>. . . . . . . Todas . . . . . . .</option>
            <option value="lac">Acordadas</option>
            <option value="lrp">Resoluci&oacute;n Presidencia</option>
            <option value="lra">Resoluci&oacute;n Adm. General</option>
          </select>
          <script>
		  form1.tipo.value = "<?php echo $tipo;?>";
		  </script>
        </td>
      </tr>
      <tr> 
        <td height="2" align="right" width="11%" class="Letra_10" nowrap><font color="#660000">Ver:&nbsp;</font></td>
        <td height="30" width="51%" class="Letra_10" nowrap>&nbsp; 
          <select name="vigentes">
            <option value="0">Todas</option>
            <option value="GV" selected>General Vigente</option>
            <option value="GVCM">General Vigente con Modificaciones</option>
            <option value="PV">Particular Vigente</option>
            <option value="NV">No Vigentes</option>
          </select>
          <script>
		  form1.vigentes.value = "<?php echo $vigentes;?>";
		  </script>
        </td>
      </tr>
      <tr> 
        <td colspan="3" class="Letra_10"> 
          <hr>
        </td>
      </tr>
      <tr> 
        <td colspan="2" align="center" class="Letra_10"><font color="#660000">Filtrar 
          por Fecha<b> =&gt;</b></font> <font color="#660000">Mes:</font> 
          <select name="mes">
            <option value="0" selected>.....</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
            <option value="11">11</option>
            <option value="12">12</option>
          </select>
          <script>
		  form1.mes.value = "<?php echo $mes;?>";
		  </script>
          <font color="#660000">A&ntilde;o:</font> 
          <input type="text" name="ano" size="4" maxlength="4" value="<?php echo $ano;?>">
        </td>
        <td valign="top" class="Letra_10" width="38%"> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_10">
            <tr align="center" bgcolor="#E5E5E5"> 
              <td colspan="2" class="Letra_Verdana_10"><b> Resultados:</b></td>
            </tr>
            <tr bgcolor="#E5E5E5"> 
              <td align="right"> <label for="FUno">Con fecha Exacta:&nbsp;</label></td>
              <td align="center"> 
                <input type="radio" name="Bfecha" value="exacta" id="FUno">
              </td>
            </tr>
            <tr bgcolor="#E5E5E5"> 
              <td align="right"> <label for="FDos">A partir de esta Fecha:&nbsp;</label></td>
              <td align="center"> 
                <input type="radio" name="Bfecha" value="enadelante" id="FDos" checked>
              </td>
            </tr>
          </table>
        </td>
      </tr>
      <tr> 
        <td colspan="3" valign="bottom" class="Letra_10"> 
          <hr>
        </td>
      </tr>
      <tr valign="middle"> 
        <td colspan="3" height="38" align="center" class="Letra_10"> 
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="hidden" name="buscar" value="voces">
          <input type="submit" name="Sbuscar" value="Buscar" class="Botton_chico">
          <input type="button" name="sborrar" value="Borrar" class="Botton_chico" onclick="BorrarForm(1)">
          <input type="button" name="Submit42" value="Cerrar" class="Botton_chico" onclick="QuitaMenu()">
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="Vnumero" style="position:absolute; left:249px; top:166px; width:468px; height:165px; z-index:21; background-color: #E4E8ED; layer-background-color: #E4E8ED; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td bgcolor="#D0DFDC"> 
        <div align="center"><b><font face="Arial, Helvetica, sans-serif" size="2">Ingrese 
          el N&uacute;mero de Acordada o Resoluci&oacute;n</font></b></div>
      </td>
    </tr>
    <tr> 
      <td> 
        <hr width="100%">
      </td>
    </tr>
  </table>
  <form name="form2" method="post" action="resultados_res.php" onSubmit="return Verifica(1)">
    <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td width="35%" align="center" height="33" class="Letra_Verdana_10">N&uacute;mero</td>
        <td width="25%" height="33" align="center" class="Letra_Verdana_10">Bis-Ter-Quater</td>
        <td width="40%" height="33" align="center" class="Letra_Verdana_10">Tipo 
          de Resoluci&oacute;n</td>
      </tr>
      <tr> 
        <td width="35%" align="center" height="33" class="Letra_10"> 
          <input type="text" name="fallonumero" value="<?php echo $fallonumero;?>">
        </td>
        <td width="25%" height="33" align="center" class="Letra_10"> 
          <select name="tnumero" size="1">
            <option value="0" selected>..........</option>
            <option value="Bis">Bis</option>
            <option value="Ter">Ter</option>
            <option value="Quater">Quater</option>
          </select>
          <script>
		  form2.tnumero.value = "<?php echo $tnumero;?>";
		  </script>
        </td>
        <td width="40%" height="33" align="center" class="Letra_10"> 
          <select name="tipo">
            <option value="0" selected>..... Cualquiera .....</option>
            <option value="lac">Acordada</option>
            <option value="lrp">Resoluci&oacute;n Presidencia</option>
            <option value="lra">Res. Administraci&oacute;n Gral.</option>
          </select>
          <script>
		  form2.tipo.value = "<?php echo $tipo;?>";
		  </script>
        </td>
      </tr>
    </table>
    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tr> 
        <td colspan="3" align="right" height="10" class="Letra_10"> 
          <hr width="100%">
        </td>
      </tr>
      <tr> 
        <td colspan="3" height="38" valign="middle" align="center"> 
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="hidden" name="buscar" value="numero">
          <input type="submit" name="Submit32" value="Buscar" class="Botton_chico">
          <input type="button" name="Submit222" value="Borrar" class="Botton_chico" onclick="BorrarForm(2)">
          <input type="button" name="Submit422" value="Cerrar" class="Botton_chico"  onClick="QuitaMenu()">
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="vtodo" style="position:absolute; left:239px; top:156px; width:491px; height:175px; z-index:18; background-color: #E4E8ED; layer-background-color: #E4E8ED; border: 1px none #000000; visibility: hidden;"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td class="Letra_Verdana_10" bgcolor="#DBDBDB"> 
        <div align="center">Consultar toda la Base del Digesto Administrativo</div>
      </td>
    </tr>
  </table>
  <form name="form3" method="post" action="resultados_res.php">
    <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center" class="Letra_10">
      <tr> 
        <td colspan="4" valign="bottom" height="8" nowrap align="center">Seleccione 
          la forma de ordenar la informaci&oacute;n:</td>
      </tr>
      <tr valign="middle"> 
        <td width="24%" height="35" nowrap align="center">Ordenar por: </td>
        <td height="35" nowrap width="25%" align="center"><label FOR="of">Fecha: 
          </label> 
          <input type="radio" name="orden" value="sfecha" id="of" checked>
        </td>
        <td height="35" nowrap width="24%" align="center"><label FOR="on">N&uacute;mero: 
          </label> 
          <input type="radio" name="orden" value="snumero" id="on">
        </td>
        <td height="35" nowrap width="27%" align="center"><label FOR="onf">Fecha 
          y N&uacute;mero: </label> 
          <input type="radio" name="orden" value="fechanumero" id="onf">
        </td>
      </tr>
      <tr valign="middle"> 
        <td nowrap colspan="4"> 
          <hr>
        </td>
      </tr>
      <tr valign="middle"> 
        <td align="center" height="36" nowrap colspan="4">Filtrar por: 
          <select name="vigentes">
            <option value="GV" selected>Vigentes</option>
            <option value="GVCM">Vigentes con Modificaciones</option>
            <option value="NV">No Vigentes</option>
			<?php if ($NomUsu) { ?>
			<option value="PV">Particulares Vigentes</option>
			<?php } ?>
          </select>
          <input type="hidden" name="datos">
          <input type="hidden" name="buscar" value="todo">
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
        </td>
      </tr>
      <tr valign="middle"> 
        <td nowrap colspan="4"> 
          <hr>
        </td>
      </tr>
      <tr valign="middle"> 
        <td align="center" height="45" nowrap colspan="4"> 
          <input type="button" name="aa" value="Acordadas" onClick="Vertotal(1)" class="Botton_chico">
          <input type="button" name="rr" value="Res. Presidencia" onClick="Vertotal(2)" class="Botton_chico">
          <input type="button" name="rr2" value="Res. Administraci&oacute;n" onClick="Vertotal(3)" class="Botton_chico">
          <input type="button" name="tt" value="Ver Todo" onClick="Vertotal(4)" class="Botton_chico">
          <input type="button" name="Submit6" value="Cerrar" class="Botton_chico" onclick="QuitaMenu()">
        </td>
      </tr>
    </table>
  </form>
</div>
<div id="SVautos" style="position:absolute; left:247px; top:106px; width:473px; height:287px; z-index:28; background-color: #F4E6CE; layer-background-color: #F4E6CE; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" class="Letra_Verdana_10" bgcolor="#006699"><font color="#FFFFFF">B&uacute;squeda 
        por Sub-Voces: Autos Administrativos</font></td>
    </tr>
  </table>
  <form name="form4" method="post" action="resultados_autos.php" onsubmit="return Verifica(2)">
    <table width="90%" border="0" cellspacing="0" cellpadding="0" align="center" class="Letra_10">
      <tr> 
        <td align="center" colspan="3" class="Letra_Verdana_10"> <b>Voces:</b></td>
      </tr>
      <tr> 
        <td align="center" colspan="3"> 
          <input type="text" name="subvoces" size="70">
        </td>
      </tr>
      <tr> 
        <td colspan="3" align="center">&nbsp;</td>
      </tr>
      <tr> 
        <td colspan="3" align="center" class="Letra_Verdana_10"><b>Buscar Resultados:</b></td>
      </tr>
      <tr> 
        <td align="right" width="51%" bgcolor="buttonface"> <label for="Cuatro">Con 
          todas las Palabras:&nbsp;</label></td>
        <td align="center" colspan="2" bgcolor="buttonface"> 
          <input type="radio" name="SVpalabras" value="todas" id="Cuatro" checked>
        </td>
      </tr>
      <tr> 
        <td align="right" width="51%" bgcolor="buttonface"> <label for="Cinco">Con 
          la Frase Exacta:&nbsp;</label></td>
        <td align="center" colspan="2" bgcolor="buttonface"> 
          <input type="radio" name="SVpalabras" value="frase" id="Cinco">
        </td>
      </tr>
      <tr> 
        <td align="right" width="51%" nowrap bgcolor="buttonface"> <label for="Seis">Con 
          Algunas de las Palabras:&nbsp;</label></td>
        <td align="center" nowrap colspan="2" bgcolor="buttonface"> 
          <input type="radio" name="SVpalabras" value="algunas" id="Seis">
        </td>
      </tr>
      <tr> 
        <td align="center" colspan="3">&nbsp;</td>
      </tr>
      <tr> 
        <td align="center" colspan="3" height="5" class="Letra_Verdana_10"><b>Filtrar 
          Resultados por Fecha:</b></td>
      </tr>
      <tr> 
        <td align="center" height="37" rowspan="2" width="51%"> Mes: 
          <select name="Ames">
            <option value="0" selected>. . . . .</option>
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
          A&ntilde;o: 
          <input type="text" name="Aano" size="5" maxlength="4">
          <input type="button" name="Submit11" value="&laquo; X &raquo;" class="Botton_chico" onclick="BorrarFecha(4)">
        </td>
        <td align="right" height="18" width="32%" bgcolor="buttonface"><label for="Siete">Con 
          fecha Exacta:&nbsp;</label> </td>
        <td align="center" height="18" width="17%" bgcolor="buttonface"> 
          <input type="radio" name="VAfecha" value="exacta" id="Siete">
        </td>
      </tr>
      <tr> 
        <td align="right" height="19" width="32%" bgcolor="buttonface"><label for="Ocho">A 
          partir de esta Fecha:&nbsp;</label></td>
        <td align="center" height="19" width="17%" bgcolor="buttonface"> 
          <input type="radio" name="VAfecha" value="enadelante" checked id="Ocho">
        </td>
      </tr>
      <tr valign="bottom"> 
        <td align="center" colspan="3" height="48"> 
          <input type="hidden" name="buscar" value="SVautos">
          <input type="hidden" name="SID" value="<?php echo $SID;?>">
          <input type="submit" name="Submit8" value="Buscar" class="Botton_chico">
          <input type="reset" name="Submit9" value="Borrar" class="Botton_chico" onclick="form4.subvoces.focus()">
          <input type="button" name="Submit10" value="Cerrar" class="Botton_chico" onclick="QuitaMenu()">
        </td>
      </tr>
    </table>
  </form>
  <script>
  if ("<?php echo $buscar;?>" == "SVautos" ) {
  	form4.subvoces.value = "<?php echo $subvoces;?>";
	form4.Ames.value = "<?php echo $sub_mes;?>";
	form4.Aano.value = "<?php echo $sub_ano;?>";
  	}
  </script>
</div>
<div id="Aespeciales" style="position:absolute; left:212px; top:127px; width:534px; height:270px; z-index:29; background-color: #E1E0D7; layer-background-color: #E1E0D7; border: 1px none #000000; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td align="center" class="Letra_Verdana_10" bgcolor="#6699CC"><font color="#FFFFFF">B&uacute;squedas 
        Especiales: Autos Administrativos</font></td>
    </tr>
  </table>
  <table width="100%" border="0" cellspacing="0" cellpadding="0" height="209">
    <tr align="center"> 
      <td class="Letra_Verdana_10" width="52%" height="27">Datos del Expediente</td>
      <td width="48%" class="Letra_Verdana_10" height="27">Bibliorato de Archivo</td>
    </tr>
    <tr> 
      <td style="border-right: 1px solid #CCCCCC;border-top: 1px solid #CCCCCC"" valign="middle" width="52%" height="104"> 
        <form name="form5" method="post" action="resultados_autos.php" onsubmit="return Verifica(3)">
          <table width="95%" border="0" cellspacing="0" cellpadding="0" class="Letra_10" align="center" height="148">
            <tr> 
              <td width="33%" align="right" height="40">N&ordm; Expediente:&nbsp;</td>
              <td height="40" width="67%">&nbsp; 
                <input type="text" name="Anexpte" size="10" value="<?php echo $nexpte;?>">
              </td>
            </tr>
            <tr> 
              <td width="33%" align="right" height="40">Car&aacute;tula:&nbsp;</td>
              <td height="40" width="67%">&nbsp; 
                <input type="text" name="Acaratula" size="25" value="<?php echo $actor;?>">
              </td>
            </tr>
            <tr> 
              <td height="40" align="right" width="33%">Sobre:&nbsp;</td>
              <td height="40" width="67%">&nbsp; 
                <input type="text" name="Asobre" size="25" value="<?php echo $sobre;?>">
              </td>
            </tr>
            <tr valign="bottom"> 
              <td colspan="2" align="center"> 
                <input type="submit" name="Bf5" value="Buscar" class="Botton_chico">
                <input type="button" name="Submit1322" value="Borrar" class="Botton_chico" onclick="BorrarForm(3)">
                <input type="hidden" name="SID" value="<?php echo $SID;?>">
                <input type="hidden" name="buscar" value="expediente">
              </td>
            </tr>
          </table>
        </form>
      </td>
      <td style="border-top: 1px solid #CCCCCC" width="48%" valign="middle" height="104"> 
        <form name="form6" method="post" action="resultados_autos.php" onsubmit="return Verifica(4)">
          <table width="95%" border="0" cellspacing="0" cellpadding="0" class="Letra_10" align="center">
            <tr> 
              <td width="35%" align="right" height="40">N&uacute;mero Libro:&nbsp;</td>
              <td width="27%" height="40">&nbsp; 
                <input type="text" name="Alibro" size="5" value="<?php echo $Libro;?>">
              </td>
              <td width="38%" height="40" align="center"> 
                <select name="AlibroBis">
                  <option value="0" selected>. . . . . .</option>
                  <option value="bis">Bis</option>
                  <option value="ter">Ter</option>
                  <option value="quater">Quater</option>
                </select>
				<script>
				var ll = "<?php echo $LibroBis;?>";
				if (ll)  {form6.AlibroBis.value = ll;}
				if (!ll) {form6.AlibroBis.value = "0";}
				</script>
              </td>
            </tr>
            <tr> 
              <td width="35%" align="right" height="40">Fojas:&nbsp;</td>
              <td height="40" width="27%">&nbsp; 
                <input type="text" name="Afojas" size="5" value="<?php echo $Fojas;?>">
              </td>
              <td height="40" width="38%" align="center"> 
                <select name="AfojasBis">
                  <option value="0" selected>. . . . . .</option>
                  <option value="bis">Bis</option>
                  <option value="ter">Ter</option>
                  <option value="quater">Quater</option>
                </select>
				<script>
				var ff = "<?php echo $FojasBis;?>";
				if (ff)  {form6.AfojasBis.value = ff;}
				if (!ff) {form6.AfojasBis.value = "0";}
				</script>
              </td>
            </tr>
            <tr> 
              <td colspan="3" height="40" align="center">&nbsp;</td>
            </tr>
            <tr valign="bottom"> 
              <td colspan="3" align="center"> 
                <input type="submit" name="Bf6" value="Buscar" class="Botton_chico">
                <input type="button" name="Submit132" value="Borrar" class="Botton_chico" onclick="BorrarForm(4)">
                <input type="hidden" name="SID" value="<?php echo $SID;?>">
                <input type="hidden" name="buscar" value="bibliorato">
              </td>
            </tr>
          </table>
        </form>
      </td>
    </tr>
    <tr> 
      <td style="border-right: 1px solid #CCCCCC;border-top: 1px solid #CCCCCC"" valign="middle" width="52%" height="3">&nbsp; 
      </td>
      <td style="border-top: 1px solid #CCCCCC" width="48%" valign="middle" height="3">&nbsp; 
      </td>
    </tr>
    <tr align="center"> 
      <td colspan="2">&nbsp;&nbsp;&nbsp;&nbsp; 
        <input type="button" name="Submit12222" value="Cerrar" class="Botton_chico" onclick="QuitaMenu()">
      </td>
    </tr>
  </table>
</div>
<script>
var entrada = "<?php echo $buscar;?>";
var eje;
switch (entrada) {
	case "todo"			: eje = "4";break;
	case "Vprincipal" 	: eje = "1";break;
	case "voces"		: eje = "2";break;
	case "numero"		: eje = "3";break;
	case "ThesauroAutos": eje = "5";break;
	case "SVautos"		: eje = "6";break;
	case "expediente"	: eje = "7";break;
	case "bibliorato"	: eje = "7";break;
	}
ActivaPrograma(eje);
</script>
</body>
</html>
<?php
  $thesauro->Close();
?><?php
  $tautos->Close();
?>
