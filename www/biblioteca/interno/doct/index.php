<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd" >
<html>
<head>
<title>BIBLIOTECA MART&Iacute;N ZAPATA</title>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<link rel="stylesheet" href="css/v4.css" type="text/css" media="screen" />
<link rel="stylesheet" href="css/screen.css" type="text/css" media="screen" />
<link rel="stylesheet" href="css/print.css" type="text/css" media="print" />
<link rel="stylesheet" href="css/twoColumnsLeft.css" type="text/css" media="screen" />

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
<script language="javascript" type="text/javascript" src="funciones/visualizar.js"></script>
<script language="javascript" type="text/javascript" src="funciones/procesos.js"></script>
<!--
<link rel="stylesheet" href="css/index.css" type="text/css" />

<script language="javascript" type="text/javascript" src="funciones/informes.js"></script>
<script language="javascript" type="text/javascript" src="funciones/fun.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm.js"></script>

-->
</head>
<body>

<div id="oldBrowserNotice" class="hide">
  <p>Este sitio lucir&aacute; mucho mejor en navegadores que soporten	
  <a href="http://www.webstandards.org/upgrade/" title="Download a browser that complies with Web standards.">est&aacute;ndares web</a>, igualmente es accesible desde cualquier dispositivo navegador de Internet.</p>
</div><!--oldBrowserNotice-->

<div id="pageWrapper">
  <hr class="hide" />
  
  <div id="masthead" class="inside"><h1>Doctrina | Biblioteca Mart&iacute;n Zapata</h1></div>
  
  <hr class="hide" />
  
  <div id="menuSup" class="hnav"><!--
	<ul><li class="hide"><a class="hide"
		href="#skipToContent"><em>Skip Navigation</em></a><span class="divider"> : </span></li><li><a
		href="../../../">Ruthsarian</a><span class="divider"> : </span></li><li><a
		href="../../">Layouts</a><span class="divider"> : </span></li><li><a
		href="../../../software/">Labs</a><span class="divider"> : </span></li><li><a
		href="http://weblog.bridgew.edu/ruthsarian/">Blog</a><span class="divider"> : </span></li><li><a
		href="mailto:ruthsarian@gmail.com">Contact</a><span class="divider"> : </span></li></ul>-->
  </div><!-- class="hnav"-->
  
  <div id="outerColumnContainer">
	<div id="innerColumnContainer">
	  <hr class="hide" />
	  
	  <div id="leftColumn">				
		<div id="menuIzq" class="inside"></div>
	  </div><!--leftColumn-->
	  
	  <hr class="hide" />

	  <div id="rightColumn">
	    <div class="inside"></div>
	  </div><!--rightColumn-->
					
	  <div id="contentColumn">
		<hr class="hide" />
		
		<div id="datosIni">
		  <label>&Uacute;ltimo Inv.:&nbsp;</label><span id="ultimoInv"></span>&nbsp;|&nbsp;   
		  <label>Inv. Actual:&nbsp;</label><span id="actualInv"></span>&nbsp;|&nbsp;        
		  <label>&Uacute;ltimo Mfn:&nbsp;</label><span id="ultimoMfn"></span>&nbsp;|&nbsp;
		  <label>Mfn Actual:&nbsp;</label><span id="actualMfn"></span>&nbsp;|&nbsp;
		  <label>Estado:&nbsp;</label><span id="actualEst"></span>&nbsp;|&nbsp;		  
		</div><!--datosIni-->		
		
<!--esTitulo-->	
		<h3 id="esTitulo">TITULO</h3>		
		
<!--sonDatosU-->
		<div id="sonDatosU">		   
		  <div class="subcolumns" id="espacio1">		
		    <div class="c20l"><div class="subcr">&nbsp;</div></div> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div>
		  </div><!--subcolumns-->
  <!--dInv-->			 
		  <div id="dInv" class="subcolumns">
		    <div class="c20l"><div class="subcr">N&ordm; Inventario:</div></div>			 
			<div class="c80r"><div class="subcl"><input name="inventario" type="text" id="inventario"  /></div></div><!--c80r-->			
		  </div><!--subcolumns dInv-->
  <!--dRev-->			 
		  <div id="dRev" class="subcolumns" >
		    <div class="c20l"><div class="subcr">Revista:</div></div>			 
			<div class="c80r"><div class="subcl"><input name="revista" type="text" id="revista" /></div></div>
		  </div><!--subcolumns dRev-->
  <!--dAut-->			 
		  <div id="dAut">
		    <div class="subcolumns">
			  <div class="c20l"><div class="subcr">Autor:</div></div>
			  <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br />
			    <input name="apellidoA" type="text" id="apellidoA" class="mayu" /></div></div>
			  <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br />
			    <input name="nombreA" type="text" id="nombreA" class="capi" /></div></div>
			  <div class="c07r"><div class="subcc"><span class="menor">M&aacute;s</span><br /><span class="mayor"><a href="#" onclick="agregaAut('aut'); return false; ">&nbsp;+&nbsp;</a></span></div></div>				  			</div>
			<div class="subcolumns">
			  <div class="c20l"><div class="subcr"></div></div>			 
			  <div class="c80r"><div class="subcl" id="autor"></div></div>
			</div>  			
			<div class="subcolumns">
			  <div class="c20l"><div class="subcr">Director:</div></div>
			  <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br /><input name="apellidoD" type="text" id="apellidoD" class="mayu" /></div></div>				  
			  <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br /><input name="nombreD" type="text" id="nombreD" class="capi"  /></div></div>				  
			  <div class="c07r"><div class="subcc"><span class="menor">M&aacute;s</span><br /><span class="mayor"><a href="#" onclick="agregaAut('dir'); return false; ">&nbsp;+&nbsp;</a></span></div></div>				  			</div>
			<div class="subcolumns">
			  <div class="c20l"><div class="subcr"></div></div>
			  <div class="c80r"><div class="subcl" id="director"></div></div>
			</div>            
			<div class="subcolumns">
			  <div class="c20l"><div class="subcr">Coordinador:</div></div>
			  <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br /><input name="apellidoC" type="text" id="apellidoC" class="mayu"  /></div></div>
			  <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br /><input name="nombreC" type="text" id="nombreC" class="capi"  /></div></div>
			  <div class="c07r"><div class="subcc"><span class="menor">M&aacute;s</span><br /><span class="mayor"><a href="#" onclick="agregaAut('coo'); return false; ">&nbsp;+&nbsp;</a></span></div></div>				  			</div>
			<div class="subcolumns">
			  <div class="c20l"><div class="subcr"></div></div>			 
			  <div class="c80r"><div class="subcl" id="coordinador"></div></div>
			</div>
		</div><!--subcolumns dAut-->
  <!--dTit-->			 
		<div id="dTit" class="subcolumns">
		  <div class="c20l"><div class="subcr">T&iacute;tulo:</div></div> 			 
		  <div class="c80r"><div class="subcl"><input name="titulo" type="text" id="titulo" /></div></div>
		</div><!--subcolumns dTit-->
  <!--dEdi-->			 
		<div id="dEdi" class="subcolumns">
		  <div class="c20l"><div id="nomEdi" class="subcr">Editorial:</div></div>		 
		  <div class="c80r"><div class="subcl"><input name="editorial" type="text" id="editorial" /></div></div><!--c80r-->
		</div><!--subcolumns dEdi-->             
  <!--dEdicion-->			 
		<div id="dEdicion" class="subcolumns">
		  <div class="c20l"><div class="subcr">Edici&oacute;n:</div></div><!--c20l--> 
		  <div class="c80r"><div class="subcl"><input name="edicion" type="text" id="edicion" maxlength="4" /></div></div><!--c80r-->
		</div><!--subcolumns dAa-->             
  <!--dAa-->			 
		<div id="dAa" class="subcolumns">
		  <div class="c20l"><div class="subcr">A&ntilde;o:</div></div>
		  <div class="c80r"><div class="subcl"><input name="aa" type="text" id="aa" maxlength="4" /></div></div>
		</div><!--subcolumns dAa-->
  <!--dTom-->			 
		  <div id="dTom" class="subcolumns">
		    <div class="c20l"><div class="subcr">Tomo:</div></div>
		    <div class="c80r"><div class="subcl"><input name="tomo" type="text" id="tomo" /></div></div>
		  </div><!--subcolumns dTom-->
  <!--dPags-->			 
		  <div id="dPags" class="subcolumns">
		    <div class="c20l"><div class="subcr">P&aacute;ginas:</div></div> 
		    <div class="c80r"><div class="subcl"><input name="paginas" type="text" id="paginas" /></div></div>
		  </div><!--subcolumns dPags-->
  <!--dUbi-->
		  <div id="dUbi" class="subcolumns">
		    <div class="c20l"><div class="subcr">Ubicaci&oacute;n:</div></div>			 
		    <div class="c80r"><div class="subcl"><input name="ubicacion" type="text" id="ubicacion" /></div></div><!--c80r-->
		  </div><!--subcolumns dUbi-->
  <!--dNumR-->			 
		  <div id="dNumR" class="subcolumns">
		    <div class="c20l"><div class="subcr">N&ordm; Revista:</div></div>	 
		    <div class="c80r"><div class="subcl"><input name="numrevista" type="text" id="numrevista" /></div></div><!--c80r-->
		  </div><!--subcolumns-->
  <!--dIsbn-->			 
		  <div id="dIsbn" class="subcolumns">
		    <div class="c20l"><div class="subcr">Isbn:</div></div>			 
		    <div class="c80r"><div class="subcl"><input name="isbn" type="text" id="isbn" /></div></div>
		  </div><!--subcolumns--> 
  <!--dTemU-->		 
		  <div id="dTemU" class="subcolumns">
		    <div class="c20l"><div class="subcr">Tema Referencia:</div></div>
		    <div class="c80r"><div class="subcl"><textarea name="temaU" cols="" rows="" id="temaU"></textarea></div></div><!--c80r-->
		  </div><!--subcolumns-->
  <!--dObsU-->		 
		  <div id="dObsU" class="subcolumns">
		    <div class="c20l"><div class="subcr">Observaciones:</div></div> 			 
		    <div class="c80r"><div class="subcl"><textarea name="observacion" cols="" rows="" id="observacion"></textarea></div></div><!--c80r-->
		  </div><!--subcolumns-->	
  <!--dOri-->			 
		  <div id="dOri" class="subcolumns">
  		    <div class="c20l"><div class="subcr">Origen:</div></div><!--c20l--> 			 
		    <div class="c40l"><div class="subcl"><span class="menor">Seleccionar</span><br /><select name="sOrigen" id="sOrigen" onchange="limpiaValeDona()"><option value="0">Seleccionar...</option><option value="Donacion">Donaci&oacute;n</option><option value="Compra">Compra</option></select></div></div>
		    <div class="c40r"><div class="subcl">
		      <span class="menor" id="datoOrigen" >Valor en Pesos $</span><br /><input name="valeDona" type="text" id="valeDona" /></div></div><!--c40r-->
		  </div><!--subcolumns-->
 		 
		  <div class="subcolumns" id="espacio2"><!--espacio-->	
			<div class="c20l"><div class="subcr">&nbsp;</div></div>			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div>
		  </div>
  <!--botonesU-->
		  <div id="botonesU" class="dBotones">	
		    <input name="bUnidades" type="button" id="bUnidades" value="Grabar (nada)" class="boton" onclick="" />
			<input name="bLimpiaU" type="button" id="bLimpiaU" value="Limpiar" class="boton" onclick="" />
			<input name="bCancelaU" type="button" id="bCancelaU" value="Cancelar" class="boton" onclick="" />
		  </div>	 
	      <div class="subcolumns">
			<div class="c20l"><div class="subcr">&nbsp;</div></div>		 
			<div class="c80r"><div class="subcl">&nbsp;</div></div>
		  </div>  
	    </div><!--fin sonDatosU-->		
	  
<!--esTemario-->
	    <div id="esTemario">		    		 
		  <div class="subcolumns"><!--espacio-->
		    <div class="c20l"><div class="subcr">&nbsp;</div></div>			 
		    <div class="c80r"><div class="subcl">&nbsp;</div></div>
		  </div>
  <!--dAuTem-->		 
		  <div id="dAuTem" class="subcolumns">
		    <div class="subcolumns">
		      <div class="c20l"><div class="subcr">Autor:</div></div><!--c20l--> 			
			  <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br /><input name="apellidoT" type="text" id="apellidoT" class="mayu" /></div></div>
			  <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br /><input name="nombreT" type="text" id="nombreT" class="capi" /></div></div>			
			  <div class="c07r"><div class="subcc"><span class="menor">M&aacute;s</span><br /><span class="mayor"><a href="#" onclick="agregaAut('tem'); return false; ">&nbsp;+&nbsp;</a></span></div>
		    </div></div>
		  <div class="subcolumns">
		    <div class="c20l"><div class="subcr"></div></div>		 
		    <div class="c80r"><div class="subcl" id="autorT"></div></div>
		  </div>   
	    </div><!--dAuTem-->	
  <!--dTiTem-->		 
        <div id="dTiTem" class="subcolumns">
	      <div class="c20l"><div class="subcr">Tema:</div></div><!--c20l--> 			 
		  <div class="c80r"><div class="subcl"><input name="tituloT" type="text" id="tituloT" /></div></div>
	    </div><!--dTiTem-->	
  <!--dTemaRef-->
  	    <div id="dTemaRef" class="subcolumns">
	      <div class="c20l"> <div class="subcr">Tema/s Referencia:</div></div><!--c20l--> 			 
		  <div class="c80r"><div class="subcl"><textarea name="temaRef" cols="" rows="" id="temaRef"></textarea></div></div><!--c80r-->
	    </div><!--dTemaRef-->	
  <!--dPaTem-->		 
	    <div id="dPaTem" class="subcolumns">
	      <div class="c20l"><div class="subcr">P&aacute;gina:</div></div><!--c20l--> 			 
		  <div class="c80r"><div class="subcl"><input name="paginaT" type="text" id="paginaT" /></div></div>
	    </div><!--dPaTem-->	
  <!--dObTem-->		 
	    <div id="dObTem" class="subcolumns">
	      <div class="c20l"><div class="subcr">Observaciones:</div></div><!--c20l--> 			 
		  <div class="c80r"><div class="subcl"><textarea name="observacionesT" cols="" rows="" id="observacionesT"></textarea></div></div><!--c80r-->
	    </div><!--subcolumns-->	
	      <div id="botonesT" class="dBotones"></div>	  
	      <div class="subcolumns">
		    <div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
		    <div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		  </div><!--subcolumns-->	
        </div><!--fin esTemario-->			
	  
		<div class="inside">		  
		
		</div><!-- class="inside"-->		
	  </div><!--contentColumn-->
	  
      <div class="clear mozclear"></div>
    </div><!--innerColumnContainer-->
  </div><!--outerColumnContainer-->
			
  <div class="hide" id="nsFooterClear"><!-- for NS4's sake --></div>			
  <hr class="hide" />			
  <div id="footer" class="inside"></div><!--footer-->  
  <hr class="hide" />
</div><!--pageWrapper-->

<script language="javascript" type="text/javascript">
  menu(); //menu.js
  inicio(); //visualizar.js
</script>
</body>
</html>