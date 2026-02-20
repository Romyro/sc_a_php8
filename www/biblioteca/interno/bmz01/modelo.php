<?php /*echo "<H1>DISCULPE LAS MOLESTIAS<BR>La p&aacute;gina se encuentra fuera de servicio debido a la actualizaci&oacute;n de Servidores</H1>";
exit;*/
//header("Location: http://www2.jus.mendoza.gov.ar"); exit;
include('funciones/ip.php'); 
$vale=0;
$nivel="";
$msg="";
if (isset($_POST['clave']) AND $_POST['clave']!="") {
    $clave = $_POST['clave']; //echo $clave; exit;
    $Vale = array();
	$Vale = verificaIp($db,$clave); 
	//print_r($Vale); exit;
	$vale = $Vale[0];
	$nivel = $Vale[1];
	$msg = $Vale[2];
	//if($vale==0){header("Location: http://www2.jus.mendoza.gov.ar"); exit; }
	//if($nivel==""){header("Location: http://www2.jus.mendoza.gov.ar"); exit; }
   //exit;
   if($vale==0 OR $nivel==""){header("Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/bmz01/error.php"); exit;  }
}

?>
<!--<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
-->
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<title>BIBLIOTECA MARTIN ZAPATA | Doctrina</title>
	<!--<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"/>-->
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/formularios.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/abm.js"></script>
	<link href="/biblioteca/interno/bmz/css/layout_styling_content.css" rel="stylesheet" type="text/css"/>
	<!--[if lte IE 7]>
	<link href="css/patches/patch_styling_content.css" rel="stylesheet" type="text/css" />
	<![endif]-->
</head>
<body>
<?php
if (!isset($_POST['clave']) OR $_POST['clave']=="") {

?>

<form action="modelo.php" method="post">
<input name="clave" id="clave" type="text">
<input type="submit" value="aceptar">
</form>


<?php exit; } ?>
<div class="page_margins">
<div class="page">
  	
<div id="topnav">
  <a class="skip" href="#navigation">skip to navigation</a><span class="hideme">.</span>
  <a class="skip" href="#content">Skip to the content</a><span class="hideme">.</span>
  <span><?php echo $msg; ?></span> <span id="nivel"><?php echo $nivel; ?></span>
</div><!--fin id="topnav"-->
	
<div id="header">
  <h1>Doctrina | Biblioteca Mart&iacute;n Zapata </h1>
  <span>Poder Judicial de la Provincia de Mendoza</span>
</div><!--fin id="header"-->
	
<div id="nav">
	<div class="hlist">
	   <!--<ul>       	
		  <li><a href="#">Cargar</a></li>
		  <li><a href="#">Modificar</a></li>          
		</ul>-->       
	</div><!--fin class="hlist"-->
</div><!--fin id=nav-->

<div id="main">
  <div id="col1">
  <div id="col1_content" class="clearfix">
  	<h6 class="vlist">CONSULTAR</h6>
    <ul class="vlist">
		<?php if($nivel=="T"){?>
    	<li><a href="#" onclick="pedirInv('consultaUn'); return false; ">LIBRO o REVISTA</a></li>	
		<?php } ?>
		<?php if($nivel=="L"){?>
    	<li><a href="#" onclick="pedirInv('consultaUn'); return false; ">LIBRO</a></li>	
		<?php } ?>
		<?php if($nivel=="R"){?>
    	<li><a href="#" onclick="pedirInv('consultaUn'); return false; ">REVISTA</a></li>	
		<?php } ?>
		<li><a href="#" onclick="consBa(); return false; ">BAJAS</a></li>		
    </ul>
	<h6 class="vlist">ALTAS</h6>
	<ul class="vlist">
		<?php if($nivel=="T" OR $nivel=="L"){?>
    	<li><a href="#" onclick="altaLibro(); return false; ">LIBRO</a></li>
		<?php } if($nivel=="T" OR $nivel=="R"){?>		
        <li><a href="#" onclick="altaRevista(); return false; ">REVISTA</a></li>
		<?php } ?>
		<li><a href="#" onclick="pedirInv('altaT'); return false; ">TEMARIO</a></li>		
		<?php if($nivel=="T"){?>	
		<li><a href="#" onclick="pedirInv('altaD'); return false; ">UNIDAD REPETIDA</a></li>					
		<li><a href="#" onclick="pedirInv('altaDconInv'); return false; ">UNIDAD (con n&deg; de Inventario anterior)</a></li>	
		<?php } ?>
	</ul>
    <h6 class="vlist">MODIFICACIONES</h6>
    <ul class="vlist">
		<?php if($nivel=="T"){?>
    	<li><a href="#" onclick="pedirInv('modU'); return false; ">LIBRO o REVISTA</a></li>
		<?php } ?>
		<?php if($nivel=="L"){?>
		<li><a href="#" onclick="pedirInv('modU'); return false; ">LIBRO</a></li>
		<?php } ?>
		<?php if($nivel=="R"){?>
		<li><a href="#" onclick="pedirInv('modU'); return false; ">REVISTA</a></li>
		<?php } ?>		
		<li><a href="#" onclick="pedirInv('modT'); return false; ">TEMARIO</a></li>	
		<?php if($nivel=="T"){?>		
		<!--<li><a href="#" onclick="pedirInv('bajaU'); return false; ">BAJA (Libro o Revista)</a></li>-->
		<?php } ?>		
		
	</ul>
	<h6 class="vlist">ELIMINAR</h6>
	<ul class="vlist">
		<?php if($nivel=="T"){?>		
		<li><a href="#" onclick="pedirInv('eliU'); return false; ">LIBRO o REVISTA</a></li>
		<?php } ?>
		<?php if($nivel=="L"){?>		
		<li><a href="#" onclick="pedirInv('eliU'); return false; ">LIBRO</a></li>
		<?php } ?>
		<?php if($nivel=="R"){?>		
		<li><a href="#" onclick="pedirInv('eliU'); return false; ">REVISTA</a></li>
		<?php } ?>
		<li><a href="#" onclick="pedirInv('eliT'); return false; ">TEMARIO</a></li>			
		<?php if($nivel=="T"){?>
			<li><a href="#" onclick="pedirInv('eliD'); return false; ">UNIDAD REPETIDA (Desvincular)</a></li>	
		<?php } ?>	
	</ul>
  </div><!--fin id="col1_content" class="clearfix"-->	
  </div><!--fin id="col1"-->
  
  
  <div id="col3">
    <div id="col3_content" class="clearfix">
      <!--datosIni-->
      <div id="sombraDatIni">
        <div class="sombra1">
          <div class="sombra2">
            <div class="sombra3">
              <div id="datosIni" class="contGris">
                <label>&Uacute;ltimo Inv.:&nbsp;</label>
                <span id="ultimoInv"></span>&nbsp;|&nbsp;
                <label>Inv. Actual:&nbsp;</label>
                <span id="actualInv"></span>&nbsp;|&nbsp;
                <label>&Uacute;ltimo Mfn:&nbsp;</label>
                <span id="ultimoMfn"></span>&nbsp;|&nbsp;
                <label>Mfn Actual:&nbsp;</label>
                <span id="actualMfn"></span>&nbsp;|&nbsp;
                <label>Estado:&nbsp;</label>
                <span id="actualEst"></span>&nbsp;|&nbsp; </div>
              <!--fin id="datosIni" class="contGris"-->
            </div>
            <!--sombra3-->
          </div>
          <!--sombra2-->
        </div>
        <!--sombra1-->
      </div>
      <!--sombraDatIni-->
      <!--esTitulo-->
      <div id="esTitulo"></div>
      <!--esEspera-->
      <div id="esEspera">Espere...</div>
      <!--sonDatos-->
      <div id="sonDatos">
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
        </div>
        <!--subcolumns-->
        <!--dInv-->
        <div id="dInv" class="subcolumns">
          <div class="c20l">
            <div class="subcr">N&ordm; Inventario:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="inventario" type="text" id="inventario" disabled="true" readonly="true" tabindex="1" />
            </div>
            <!--subcl-->
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns dInv-->
        <!--dRev-->
        <div id="dRev" class="subcolumns" >
          <div class="c20l">
            <div class="subcr">Revista:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="revista" type="text" id="revista" />
            </div>
          </div>
        </div>
        <!--subcolumns dRev-->
        <!--dAut-->
        <div id="dAut">
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr">Autor:</div>
            </div>
            <div class="c36l">
              <div class="subcl"><span class="menor">Apellido</span><br />
                  <input name="apellidoA" type="text" id="apellidoA" class="mayu" />
              </div>
            </div>
            <div class="c36l">
              <div class="subcl"><span class="menor">Nombre</span><br />
                  <input name="nombreA" type="text" id="nombreA" class="capi" />
              </div>
            </div>
            <div class="c07r">
              <div class="subcc"><span class="menor">M&aacute;s</span><br />
                  <span class="mayor"><a href="#" onClick="agregaAut('aut'); return false; ">&nbsp;+&nbsp;</a></span></div>
            </div>
          </div>
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr"></div>
            </div>
            <div class="c80r">
              <div class="subcl" id="autor"></div>
            </div>
          </div>
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr">Director:</div>
            </div>
            <div class="c36l">
              <div class="subcl"> <span class="menor">Apellido</span><br />
                  <input name="apellidoD" type="text" id="apellidoD" class="mayu" />
              </div>
            </div>
            <div class="c36l">
              <div class="subcl"> <span class="menor">Nombre</span><br />
                  <input name="nombreD" type="text" id="nombreD" class="capi"  />
              </div>
            </div>
            <div class="c07r">
              <div class="subcc"> <span class="menor">M&aacute;s</span><br />
                  <span class="mayor"><a href="#" onClick="agregaAut('dir'); return false; ">&nbsp;+&nbsp;</a></span> </div>
            </div>
          </div>
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr"></div>
            </div>
            <div class="c80r">
              <div class="subcl" id="director"></div>
            </div>
          </div>
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr">Coordinador:</div>
            </div>
            <div class="c36l">
              <div class="subcl"> <span class="menor">Apellido</span><br />
                  <input name="apellidoC" type="text" id="apellidoC" class="mayu"  />
              </div>
            </div>
            <div class="c36l">
              <div class="subcl"> <span class="menor">Nombre</span><br />
                  <input name="nombreC" type="text" id="nombreC" class="capi"  />
              </div>
            </div>
            <div class="c07r">
              <div class="subcc"> <span class="menor">M&aacute;s</span><br />
                  <span class="mayor"><a href="#" onClick="agregaAut('coo'); return false; ">&nbsp;+&nbsp;</a></span> </div>
            </div>
          </div>
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr"></div>
            </div>
            <div class="c80r">
              <div class="subcl" id="coordinador"></div>
            </div>
          </div>
        </div>
        <!--subcolumns dAut-->
        <!--dTit-->
        <div id="dTit" class="subcolumns">
          <div class="c20l">
            <div class="subcr">T&iacute;tulo:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="titulo" type="text" id="titulo" onKeyUp="tabular(event,this.id)"  />
            </div>
          </div>
        </div>
        <!--subcolumns dTit-->
        <!--dEdi-->
        <div id="dEdi" class="subcolumns">
          <div class="c20l">
            <div id="nomEdi" class="subcr"></div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="editorial" type="text" id="editorial" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns dEdi-->
        <!--dEdicion-->
        <div id="dEdicion" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Edici&oacute;n:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="edicion" type="text" id="edicion" maxlength="4" onKeyUp="soloNumeros('edicion')" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns dAa-->
        <!--dAa-->
        <div id="dAa" class="subcolumns">
          <div class="c20l">
            <div class="subcr">A&ntilde;o:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="aa" type="text" id="aa" maxlength="4" onKeyUp="soloNumeros('aa')" />
            </div>
          </div>
        </div>
        <!--subcolumns dAa-->
        <!--dTom-->
        <div id="dTom" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Tomo:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="tomo" type="text" id="tomo" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns dTom-->
        <!--dPags-->
        <div id="dPags" class="subcolumns">
          <div class="c20l">
            <div class="subcr">P&aacute;ginas:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="paginas" type="text" id="paginas" onKeyUp="soloNumeros('paginas')"/>
            </div>
          </div>
        </div>
        <!--subcolumns dPags-->
        <!--dUbi-->
        <div id="dUbi" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Ubicaci&oacute;n:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="ubicacion" type="text" id="ubicacion" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns dUbi-->
        <!--dNumR-->
        <div id="dNumR" class="subcolumns">
          <div class="c20l">
            <div class="subcr">N&ordm; Revista:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="numrevista" type="text" id="numrevista" onKeyUp="soloNumeros('numrevista')" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dIsbn-->
        <div id="dIsbn" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Isbn:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="isbn" type="text" id="isbn" onKeyUp="tabular(event,this.id)"  />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dTemU-->
        <div id="dTemU" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Tema Referencia:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <textarea name="temaU" cols="" rows="" id="temaU"></textarea>
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dObsU-->
        <div id="dObsU" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Observaciones:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <textarea name="observacion" cols="" rows="" id="observacion"></textarea>
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dOri-->
        <div id="dOri" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Origen:</div>
          </div>
          <!--c20l-->
          <div class="c40l">
            <div class="subcl"> <span class="menor">Seleccionar</span><br />
                <select name="sOrigen" id="sOrigen" onChange="limpiaValeDona()">
                  <option value="0">Seleccionar...</option>
                  <option value="Donacion">Donaci&oacute;n</option>
                  <option value="Compra">Compra</option>
                </select>
            </div>
          </div>
          <!--c40r-->
          <div class="c40r">
            <div class="subcl"> <span class="menor" id="datoOrigen" >Valor en Pesos $</span><br />
                <input name="valeDona" type="text" id="valeDona" />
            </div>
          </div>
          <!--c40r-->
        </div>
        <!--subcolumns-->
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dBAltas-->
        <div id="dBAltas" class="dBotones">
          <input name="bAltas" type="button" id="bAltas" value="Grabar" class="boton" onClick="" />
        </div>
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
      </div>
      <!--fin sonDatos-->
      <!--esInventario-->
      <div id="esInventario">
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dInAn-->
        <div id="dInAn" class="subcolumns">
          <div class="c20l">
            <div class="subcr">N&ordm; Inventario:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="inv" type="text" id="inv" onKeyUp="soloNumeros('inv')"  />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns dInv-->
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
        </div>
        <!--subcolumns-->
        <!--bBuscaInv-->
        <div id="bBuscaInv"></div>
        <!--bBuscaInv-->
      </div>
      <!--fin esInventario-->
      <!--esMensaje-->
      <div id="esMensaje">&nbsp;esMensaje</div>
      <!--esEjemplar-->
      <br />
      <div id="esEjemplar">&nbsp;Ejemplar&nbsp;</div>
      <!--losTemas-->
      <div id="losTemas">losTemas</div>
      <!--losTemas-->
      <!--esTemario-->
      <div id="esTemario">
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dAuTem-->
        <div id="dAuTem" class="subcolumns">
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr">Autor:</div>
            </div>
            <!--c20l-->
            <div class="c36l">
              <div class="subcl"><span class="menor">Apellido</span><br />
                  <input name="apellidoT" type="text" id="apellidoT" class="mayu" />
              </div>
            </div>
            <div class="c36l">
              <div class="subcl"><span class="menor">Nombre</span><br />
                  <input name="nombreT" type="text" id="nombreT" class="capi" />
              </div>
            </div>
            <div class="c07r">
              <div class="subcc"> <span class="menor">M&aacute;s</span><br />
                  <span class="mayor"> <a href="#" onClick="agregaAut('tem'); return false; ">&nbsp;+&nbsp;</a></span> </div>
            </div>
          </div>
          <div class="subcolumns">
            <div class="c20l">
              <div class="subcr"></div>
            </div>
            <!--c20l-->
            <div class="c80r">
              <div class="subcl" id="autorT"></div>
            </div>
            <!--c80r-->
          </div>
        </div>
        <!--dAuTem-->
        <!--dTiTem-->
        <div id="dTiTem" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Tema:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="tituloT" type="text" id="tituloT" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--dTiTem-->
        <!--dTemaRef-->
        <div id="dTemaRef" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Tema/s Referencia:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <textarea name="temaRef" cols="" rows="" id="temaRef"></textarea>
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--dTemaRef-->
        <!--dPaTem-->
        <div id="dPaTem" class="subcolumns">
          <div class="c20l">
            <div class="subcr">P&aacute;gina:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="paginaT" type="text" id="paginaT" onKeyUp="soloNumeros('paginaT')"/>
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--dPaTem-->
        <!--dRevTem-->
        <div id="dRevTem" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Revista:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="revistaT" type="text" id="revistaT">
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--dObTem-->
        <div id="dObTem" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Observaciones:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <textarea name="observacionesT" cols="" rows="" id="observacionesT"></textarea>
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="dBotones" id="botonTemario"></div>
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
      </div>
      <!--fin esTemario-->
      <!--esDuplicado-->
      <div id="esDuplicado">
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">A&ntilde;o:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="aaaaDu" type="text" id="aaaaDu" />
            </div>
            <!--subcl-->
          </div>
          <!--c80r-->
        </div>
        <!--duTomo-->
        <div id="duTomo" class="subcolumns">
          <div class="c20l">
            <div class="subcr">Tomo:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="tomoDu" type="text" id="tomoDu" />
            </div>
          </div>
        </div>
        <!--duNumRev-->
        <div id="duNumRev" class="subcolumns">
          <div class="c20l">
            <div class="subcr">N&deg; Revista:</div>
          </div>
          <div class="c80r">
            <div class="subcl">
              <input name="numRevDu" type="text" id="numRevDu" />
            </div>
          </div>
        </div>
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">Edicion:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="edicionDu" type="text" id="edicionDu" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">Ubicacion:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="ubicacionDu" type="text" id="ubicacionDu" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">Origen:</div>
          </div>
          <!--c20l-->
          <div class="c40l">
            <div class="subcl"> <span class="menor">Seleccionar</span><br />
                <select name="sOrigenDu" id="sOrigenDu" >
                  <option value="0">Seleccionar...</option>
                  <option value="Donacion">Donaci&oacute;n</option>
                  <option value="Compra">Compra</option>
                </select>
            </div>
          </div>
          <!--c40r-->
          <div class="c40r">
            <div class="subcl"> <span class="menor" id="datoOrigenDu" >Valor en Pesos $</span><br />
                <input name="valeDonaDu" type="text" id="valeDonaDu" />
            </div>
          </div>
          <!--c40r-->
        </div>
        <!--subcolumns-->
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="dBotones" id="bDuplicado"></div>
      </div>
      <!--fin esDuplicado-->
      <div id="esEliminable">esEliminable</div>
      <!--esEliminable-->
      <!--esBaja-->
      <div id="esBaja">
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--motivos-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">Motivo de la Baja:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <textarea name="motivos" cols="" rows="" id="motivos"></textarea>
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="dBotones">
          <input name="bBajas" type="button" id="bBajas" value="Grabar Baja" class="boton" onClick="daBajaU()" />
        </div>
      </div>
      <!--fin esBaja-->
      <!--esConocido-->
      <div id="esConocido">
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">N&deg; Inventario:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="inventarioC" type="text" id="inventarioC" />
              <!--inventarioC = inventario conocido -->
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">Tipo:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <select name="sTipoC" id="sTipoC" onChange="cbiaTipoC" >
                <option value="r">Revista</option>
                <option value="l">Libro</option>
              </select>
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">Ubicaci&oacute;n:</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">
              <input name="ubicacionC" type="text" id="ubicacionC" value="R" />
            </div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <!--espacio-->
        <div class="subcolumns">
          <div class="c20l">
            <div class="subcr">&nbsp;</div>
          </div>
          <!--c20l-->
          <div class="c80r">
            <div class="subcl">&nbsp;</div>
          </div>
          <!--c80r-->
        </div>
        <!--subcolumns-->
        <div class="dBotones">
          <input name="bGrabaC" type="button" id="bGrabaC" value="Grabar" class="boton" onClick="grabaC()" />
        </div>
      </div>
      <!--fin esConocido-->
      <!--sonBajas-->
      <div id="sonBajas">SonBajas</div>
    </div>
    <!--fin id="col3_content" class="clearfix"-->
</div>
  <!--fin id="col3"-->

</div><!--fin id="main"-->

<div id="pie">Diseñado y Programado por: Ing. Amira Eluani&nbsp;&nbsp;</div>	  

	
</div><!--fin class="page" -->
</div><!--fin class="page_margins"-->

</body>
</html>

<script language="javascript" type="text/javascript">
limpiaTodo();
noVe();
datosIni();

var cajas = document.getElementsByTagName('input');
var areas = document.getElementsByTagName('textarea');
var longitud = cajas.length; //alert(longitud);
var longitud2= areas.length; //alert(longitud2);
for(i=0;i<longitud;i++){
	var j= i+1;
	//cajas[i].tabIndex = j; //alert(cajas[i]);
	cajas[i].onkeyup = tabular;
}
for(i=0;i<longitud2;i++){	
	areas[i].onkeyup = tabular;
}

function limpiaValeDona(){
	var sOrigen = document.getElementById('sOrigen').value;
	if(sOrigen=="0"){ 
		document.getElementById('valeDona').value = "";
		document.getElementById('valeDona').focus();
	}
}

function cbiaTipoC(){
	var tipoC = document.getElementById('sTipoC').value;
	if(tipoC=="r"){document.getElementById('ubicacionC').value = "R"; }
	if(tipoC=="l"){
		document.getElementById('ubicacionC').value = "";
		document.getElementById('ubicacionC').focus();
	}
}

function siguiente(elEvento) {
  var evento = elEvento || window.event;
  var caracter = evento.keyCode;
  var t = e.target
  if(caracter==13){
      document.getElementById('libre').focus();
      //comenzar();
  }
  else{ return;  }
}

function tabular(e) {
 if (!e) var e = window.event;
 	var caracter = e.keyCode;
	var tg = (window.event) ? e.srcElement : e.target;	
	var esId = tg.id; //alert(esId);	
	if(caracter==13){
		switch(esId){
			//LIBROS Y REVISTAS
			case "revista": document.getElementById('editorial').focus(); break;	
			case "apellidoA": document.getElementById('nombreA').focus(); break;
			case "nombreA": document.getElementById('apellidoD').focus(); break;
			case "apellidoD": document.getElementById('nombreD').focus(); break;
			case "nombreD": document.getElementById('apellidoC').focus(); break;
			case "apellidoC": document.getElementById('nombreC').focus(); break;
			case "nombreC": document.getElementById('titulo').focus(); break;
			case "titulo": document.getElementById('editorial').focus(); break;
			case "editorial": 
				var d = document.getElementById('dEdicion').style.display;
				if(d=="block"){document.getElementById('edicion').focus(); }
				else{document.getElementById('aa').focus(); break; }
			break;
			case "edicion": document.getElementById('aa').focus(); break;
			case "aa": document.getElementById('tomo').focus(); break;
			case "tomo": 
				var d = document.getElementById('dPags').style.display;
				if(d=="block"){document.getElementById('paginas').focus(); }
				else{
					dd = document.getElementById('dNumR').style.display
					if(dd=="block"){document.getElementById('numrevista').focus();	}										
				}
			break;			
			case "paginas": document.getElementById('ubicacion').focus(); break;
			case "ubicacion": 
				var d = document.getElementById('numrevista').style.display;
				if(d=="block"){document.getElementById('numrevista').focus(); }
				else{document.getElementById('isbn').focus(); break; }
			break;
			case "numrevista": document.getElementById('isbn').focus(); break;
			case "isbn": document.getElementById('temaU').focus(); break;
			case "temaU": document.getElementById('observacion').focus(); break;
			case "observacion": document.getElementById('sOrigen').focus(); break;
			case "sOrigen": document.getElementById('valeDona').focus(); break;
			case "valeDona": document.getElementById('bAltas').focus(); break;
			//INVENTARIO
			case "inv": document.getElementById('buscarInv').focus(); break;
			//TEMARIOS
			case "apellidoT": document.getElementById('nombreT').focus(); break;
			case "nombreT": document.getElementById('tituloT').focus(); break;
			case "tituloT": document.getElementById('temaRef').focus(); break;
			case "temaRef": document.getElementById('paginaT').focus(); break;
			case "paginaT": document.getElementById('revistaT').focus(); break;
			case "revistaT": document.getElementById('observacionesT').focus(); break;
			case "observacionesT": document.getElementById('bGraTem').focus(); break;
			//DUPLICADOS
			case "aaaaDu": document.getElementById('tomoDu').focus(); break;
			case "tomoDu": document.getElementById('edicionDu').focus(); break;
			case "edicionDu": document.getElementById('ubicacionDu').focus(); break;
			case "ubicacionDu": document.getElementById('sOrigenDu').focus(); break;
			case "valeDonaDu": document.getElementById('bGraDu').focus(); break;
			//BAJAS
			case "motivos": document.getElementById('bBajas').focus(); break;
		}
	}
}

</script>