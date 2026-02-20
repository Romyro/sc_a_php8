<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		
	<link rel="stylesheet" href="css/v4.css" type="text/css" media="screen" />
	<link rel="stylesheet" href="css/screen.css" type="text/css" media="screen" />
	<link rel="stylesheet" href="css/print.css" type="text/css" media="print" />
	<link rel="stylesheet" href="css/dosColumnas.css" type="text/css" media="screen" />
	<link rel="stylesheet" href="css/estilo.css" type="text/css" media="all">
	<link rel="stylesheet" href="css/informes.css" type="text/css" media="all">
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/datosIni.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fun.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/abm.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/informes.js"></script>
		
	<title>BIBLIOTECA MARTÍN ZAPATA | DOCTRINA</title>
</head>

<body>
<div id="oldBrowserNotice" class="hide">
	<p>Este sitio lucirá mejor en un navegador que soporte<a href="http://www.webstandards.org/upgrade/" title="Download a browser that complies with Web standards.">Web Estandards</a>, más es visible desde cualquier dispositivo con acceso a Internet.</p>
</div><!--oldBrowserNotice-->
	
<div id="pageWrapper">
	<hr class="hide" />
	<div id="masthead" class="inside"><h1>Biblioteca | Doctrina</h1></div><!--masthead-->
	<hr class="hide" />
	<div class="hnav">
		<ul>
			<li class="hide"><a class="hide" href="#"><em>Link 1</em></a><span class="divider"> : </span></li>
			<li><a href="#">Link2</a><span class="divider"> : </span></li><li><a href="#">Link3</a><span class="divider"> : </span></li><li><a href="#">Link4</a><span class="divider"> : </span></li><li><a href="#">Link5</a><span class="divider"> : </span></li><li><a href="mailto:aeluani@jus.mendoza.gov.ar">Contacto</a><span class="divider"> : </span></li>
		</ul>
	</div><!--hnav-->
			
	<div id="outerColumnContainer">
		<div id="innerColumnContainer">
			<hr class="hide" />
			<div id="leftColumn">Menu</div><!--leftColumn-->
			
			<hr class="hide" />
			<div id="rightColumn">
				<div class="inside"></div>
			</div><!--rightColumn-->
			
<!-- INICIO contentColumn-->
<div id="contentColumn"><hr class="hide" />
	<div class="inside">		
		<div id="datosIni">
			<label>&Uacute;ltimo Inv.:&nbsp;</label><span id="ultimoInv"></span>&nbsp;|&nbsp;   
			<label>Inv. Actual:&nbsp;</label><span id="actualInv"></span>&nbsp;|&nbsp;        
			<label>&Uacute;ltimo Mfn:&nbsp;</label><span id="ultimoMfn"></span>&nbsp;|&nbsp;
        	<label>Mfn Actual:&nbsp;</label><span id="actualMfn"></span>&nbsp;|&nbsp;
			<label>Estado:&nbsp;</label><span id="actualEst"></span>&nbsp;|&nbsp;
		</div><!--FIN id="datosIni"--> 
		
	<!--esTitulo-->			
		<h3 id="esTitulo">Es Titulo</h3>
	      
<!--sonDatos-->
    <div id="sonDatos">	 
		<div class="subcolumns"><!--espacio-->		
			<div class="c20l"><div class="subcr">&nbsp;</div></div> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div>
		</div><!--subcolumns-->
  	<!--dInv-->			 
		<div id="dInv" class="subcolumns">
        	<div class="c20l"><div class="subcr">N&ordm; Inventario:</div></div>			 
			<div class="c80r">
            	<div class="subcl"><input name="inventario" type="text" id="inventario" disabled="true" readonly="true" tabindex="1" /></div><!--subcl-->
			</div><!--c80r-->
		</div><!--subcolumns dInv-->
	<!--dRev-->			 
		<div id="dRev" class="subcolumns" >
        	<div class="c20l"><div class="subcr">Revista:</div></div>			 
			<div class="c80r">
            	<div class="subcl"><input name="revista" type="text" id="revista" /></div>
			</div>
		</div><!--subcolumns dRev-->
	<!--dAut-->			 
		<div id="dAut">
			<div class="subcolumns">
				<div class="c20l"><div class="subcr">Autor:</div></div>
				<div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br />
					<input name="apellidoA" type="text" id="apellidoA" class="mayu" /></div>
				</div>
				<div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br />
					<input name="nombreA" type="text" id="nombreA" class="capi" /></div>
				</div>
				<div class="c07r"><div class="subcc"><span class="menor">M&aacute;s</span><br />
					<span class="mayor"><a href="#" onclick="agregaAut('aut'); return false; ">&nbsp;+&nbsp;</a></span></div>
				</div>				  
			</div>
			<div class="subcolumns">
				<div class="c20l"><div class="subcr"></div></div>			 
				 <div class="c80r"><div class="subcl" id="autor"></div></div>
			</div>  			
		    <div class="subcolumns">
				<div class="c20l"><div class="subcr">Director:</div></div>
				<div class="c36l"><div class="subcl">
					<span class="menor">Apellido</span><br />
					<input name="apellidoD" type="text" id="apellidoD" class="mayu" />
				</div></div>				  
				<div class="c36l"><div class="subcl">
					<span class="menor">Nombre</span><br />
					<input name="nombreD" type="text" id="nombreD" class="capi"  />
				</div></div>				  
				<div class="c07r"><div class="subcc">
					<span class="menor">M&aacute;s</span><br />
					<span class="mayor"><a href="#" onclick="agregaAut('dir'); return false; ">&nbsp;+&nbsp;</a></span>
				</div></div>				  
			</div>
			<div class="subcolumns">
				<div class="c20l"><div class="subcr"></div></div>
				<div class="c80r"><div class="subcl" id="director"></div></div>
			</div>            
		    <div class="subcolumns">
				<div class="c20l"><div class="subcr">Coordinador:</div></div>
				<div class="c36l"><div class="subcl">
					<span class="menor">Apellido</span><br />
					<input name="apellidoC" type="text" id="apellidoC" class="mayu"  />
				</div></div>
				<div class="c36l"><div class="subcl">
					<span class="menor">Nombre</span><br />
					<input name="nombreC" type="text" id="nombreC" class="capi"  />
				</div></div>
				<div class="c07r"><div class="subcc">
					<span class="menor">M&aacute;s</span><br />
					<span class="mayor"><a href="#" onclick="agregaAut('coo'); return false; ">&nbsp;+&nbsp;</a></span>
				</div></div>				  
			</div>
			<div class="subcolumns">
				<div class="c20l"><div class="subcr"></div></div>			 
				<div class="c80r"><div class="subcl" id="coordinador"></div></div>
			</div>
		</div><!--subcolumns dAut-->
	<!--dTit-->			 
		<div id="dTit" class="subcolumns">
        	<div class="c20l"><div class="subcr">T&iacute;tulo:</div></div> 			 
			<div class="c80r"><div class="subcl"><input name="titulo" type="text" id="titulo" onkeyup="tabular(event,this.id)"  /></div></div>
		</div><!--subcolumns dTit-->
	<!--dEdi-->			 
		<div id="dEdi" class="subcolumns">
			<div class="c20l"><div id="nomEdi" class="subcr"></div></div>		 
			  <div class="c80r">
			  	<div class="subcl"><input name="editorial" type="text" id="editorial" /></div>
			  </div><!--c80r-->
		</div><!--subcolumns dEdi-->             
  <!--dEdicion-->			 
		<div id="dEdicion" class="subcolumns">
			<div class="c20l"><div class="subcr">Edici&oacute;n:</div></div><!--c20l--> 
			<div class="c80r">
				<div class="subcl"><input name="edicion" type="text" id="edicion" maxlength="4" onkeyup="soloNumeros('edicion')" /></div>
			</div><!--c80r-->
		</div><!--subcolumns dAa-->             
	<!--dAa-->			 
		<div id="dAa" class="subcolumns">
			<div class="c20l"><div class="subcr">A&ntilde;o:</div></div>
			<div class="c80r">
				<div class="subcl"><input name="aa" type="text" id="aa" maxlength="4" onkeyup="soloNumeros('aa')" /></div>
			</div>
		</div><!--subcolumns dAa-->
	<!--dTom-->			 
		<div id="dTom" class="subcolumns">
			<div class="c20l"><div class="subcr">Tomo:</div></div>
			<div class="c80r">
				<div class="subcl"><input name="tomo" type="text" id="tomo" /></div>
			</div><!--c80r-->
		</div><!--subcolumns dTom-->
	<!--dPags-->			 
		<div id="dPags" class="subcolumns">
			<div class="c20l"><div class="subcr">P&aacute;ginas:</div></div> 
			<div class="c80r">
				<div class="subcl"><input name="paginas" type="text" id="paginas" onkeyup="soloNumeros('paginas')"/></div>
			</div>
		</div><!--subcolumns dPags-->
	<!--dUbi-->
		<div id="dUbi" class="subcolumns">
        	<div class="c20l"><div class="subcr">Ubicaci&oacute;n:</div></div>			 
			<div class="c80r">
				<div class="subcl"><input name="ubicacion" type="text" id="ubicacion" /></div>
			</div><!--c80r-->
		</div><!--subcolumns dUbi-->
	<!--dNumR-->			 
		<div id="dNumR" class="subcolumns">
			<div class="c20l"><div class="subcr">N&ordm; Revista:</div></div>	 
			<div class="c80r">
				<div class="subcl"><input name="numrevista" type="text" id="numrevista" onkeyup="soloNumeros('numrevista')" /></div>
			</div><!--c80r-->
		</div><!--subcolumns-->
	<!--dIsbn-->			 
		<div id="dIsbn" class="subcolumns">
			<div class="c20l"><div class="subcr">Isbn:</div></div>			 
			<div class="c80r">
				<div class="subcl"><input name="isbn" type="text" id="isbn" onkeyup="tabular(event,this.id)"  /></div>
			</div><!--c80r-->
		</div><!--subcolumns--> 
	<!--dTemU-->		 
		<div id="dTemU" class="subcolumns">
			<div class="c20l"><div class="subcr">Tema Referencia:</div></div>
			<div class="c80r">
				<div class="subcl"><textarea name="temaU" cols="" rows="" id="temaU"></textarea></div>
			</div><!--c80r-->
		</div><!--subcolumns-->
	<!--dObsU-->		 
		<div id="dObsU" class="subcolumns">
			<div class="c20l"><div class="subcr">Observaciones:</div></div> 			 
			<div class="c80r">
           		<div class="subcl"><textarea name="observacion" cols="" rows="" id="observacion"></textarea></div>
			</div><!--c80r-->
		</div><!--subcolumns-->	
	<!--dOri-->			 
		<div id="dOri" class="subcolumns">
        	<div class="c20l"><div class="subcr">Origen:</div></div><!--c20l--> 			 
			<div class="c40l"><div class="subcl">
            	<span class="menor">Seleccionar</span><br />
                <select name="sOrigen" id="sOrigen" onchange="limpiaValeDona()">
               		<option value="0">Seleccionar...</option>
              		<option value="Donacion">Donaci&oacute;n</option>
                 	<option value="Compra">Compra</option>
              	</select>
             </div></div><!--c40r-->			 
			 <div class="c38l"><div class="subcl">
              	<span class="menor" id="datoOrigen" >Valor en Pesos $</span><br />
                <input name="valeDona" type="text" id="valeDona" />                
             </div></div><!--c40r-->
		</div><!--subcolumns-->				 
		<div class="subcolumns"><!--espacio-->
			<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l-->			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->
	<!--dBAltas-->
		<div id="dBAltas" class="dBotones">
			<input name="bAltas" type="button" id="bAltas" value="Grabar (nada)" class="boton" onclick="" />
		</div>		 
		<div class="subcolumns"><!--espacio-->		
        	<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l-->			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->
	</div>
<!--FIN sonDatos-->			
<!--esInventario-->
	<div id="esInventario">				 
		<div class="subcolumns">
        	<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->
	<!--dInAn-->			 			 
		<div id="dInAn" class="subcolumns">
        	<div class="c20l"><div class="subcr">N&ordm; Inventario:</div></div><!--c20l--> 			 
			<div class="c80r">
				<div class="subcl"><input name="inv" type="text" id="inv" onkeyup="soloNumeros('inv')"  /></div>
			</div><!--c80r-->
		</div><!--subcolumns dInv-->								 
		<div class="subcolumns"><!--espacio-->	
        	<div class="c20l"><div class="subcr">&nbsp;</div></div>		 
			<div class="c80r"><div class="subcl">&nbsp;</div></div>	  
		</div><!--subcolumns-->
  <!--bBuscaInv-->			 
		<div id="bBuscaInv" class="dBotones"></div><!--bBuscaInv-->
	</div>
<!--FIN esInventario-->		
<!--esMensaje-->
	<div id="esMensaje">&nbsp;esMensaje</div>	
<!--esEjemplar-->	
	<br />
	<div id="esEjemplar">&nbsp;Ejemplar&nbsp;</div>
<!--losTemas-->		  
	<div id="losTemas">losTemas</div><!--losTemas-->
<!--esTemario-->
	<div id="esTemario">				 
		<div class="subcolumns"><!--espacio-->
       		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->	
 	<!--dAuTem-->		 
		<div id="dAuTem" class="subcolumns">
			<div class="subcolumns">
           		<div class="c20l"><div class="subcr">Autor:</div></div><!--c20l--> 			
				<div class="c36l">
                	<div class="subcl"><span class="menor">Apellido</span><br />
					<input name="apellidoT" type="text" id="apellidoT" class="mayu" /></div>
               	</div>
				<div class="c36l">
                	<div class="subcl"><span class="menor">Nombre</span><br />
                    <input name="nombreT" type="text" id="nombreT" class="capi" /></div>
                </div>
				<div class="c07r"><div class="subcc">
                	<span class="menor">M&aacute;s</span><br /><span class="mayor">
					<a href="#" onclick="agregaAut('tem'); return false; ">&nbsp;+&nbsp;</a></span>
                </div></div>				  
			</div>
			<div class="subcolumns">
				<div class="c20l"><div class="subcr"></div></div><!--c20l--> 			 
				<div class="c80r"><div class="subcl" id="autorT"></div></div><!--c80r-->
			</div>   
		</div><!--dAuTem-->	
 	<!--dTiTem-->		 
		<div id="dTiTem" class="subcolumns">
         	<div class="c20l"><div class="subcr">Tema:</div></div><!--c20l--> 			 
        	<div class="c80r"><div class="subcl"><input name="tituloT" type="text" id="tituloT" /></div></div><!--c80r-->
		</div><!--dTiTem-->	
	<!--dTemaRef-->		 
		<div id="dTemaRef" class="subcolumns">
			<div class="c20l"> <div class="subcr">Tema/s Referencia:</div></div><!--c20l--> 			 
			<div class="c80r">
            	<div class="subcl"><textarea name="temaRef" cols="" rows="" id="temaRef"></textarea></div>
			</div><!--c80r-->
		</div><!--dTemaRef-->	
	<!--dPaTem-->		 
		<div id="dPaTem" class="subcolumns">
        	<div class="c20l"><div class="subcr">P&aacute;gina:</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl"><input name="paginaT" type="text" id="paginaT" onkeyup="soloNumeros('paginaT')"/></div></div><!--c80r-->
		</div><!--dPaTem-->	
	<!--dObTem-->		 
		<div id="dObTem" class="subcolumns">
        	<div class="c20l"><div class="subcr">Observaciones:</div></div><!--c20l--> 			 
			<div class="c80r">
				<div class="subcl"><textarea name="observacionesT" cols="" rows="" id="observacionesT"></textarea></div>
			</div><!--c80r-->
		</div><!--subcolumns-->		 
		<div class="dBotones" id="botonTemario"></div>		 
		<div class="subcolumns"><!--espacio-->	
    		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->	
	</div>
<!--FIN esTemario-->	
    
<!--esDuplicado-->
  	<div id="esDuplicado"> 		 
		<div class="subcolumns"><!--espacio-->	
    		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->		
		<div class="subcolumns">
       		<div class="c20l"><div class="subcr">A&ntilde;o:</div></div><!--c20l--> 			 
			<div class="c80r">
             	<div class="subcl"><input name="aaaaDu" type="text" id="aaaaDu" /></div><!--subcl-->
			</div><!--c80r-->
		</div>
	<!--duTomo-->		 
		<div id="duTomo" class="subcolumns">
        	<div class="c20l"><div class="subcr">Tomo:</div></div> 
			<div class="c80r">
				<div class="subcl"><input name="tomoDu" type="text" id="tomoDu" /></div>
			</div>
		</div>
	<!--duNumRev-->		 
		<div id="duNumRev" class="subcolumns">
        	<div class="c20l"><div class="subcr">N&deg; Revista:</div></div> 
			<div class="c80r">
             	<div class="subcl"><input name="numRevDu" type="text" id="numRevDu" /></div>
			</div>
		</div>
		<div class="subcolumns">
        	<div class="c20l"><div class="subcr">Edicion:</div></div><!--c20l--> 			 
			<div class="c80r">
        		<div class="subcl"><input name="edicionDu" type="text" id="edicionDu" /></div>
			 </div><!--c80r-->
		</div>
		<div class="subcolumns">
        	<div class="c20l"><div class="subcr">Ubicacion:</div></div><!--c20l--> 			 
			<div class="c80r">
            	<div class="subcl"><input name="ubicacionDu" type="text" id="ubicacionDu" /></div>
			</div><!--c80r-->
		</div>
        <div class="subcolumns">
        	<div class="c20l"><div class="subcr">Origen:</div></div><!--c20l--> 			 
			<div class="c40l">
             	<div class="subcl">
                	<span class="menor">Seleccionar</span><br />
                    <select name="sOrigenDu" id="sOrigenDu" >
                      <option value="0">Seleccionar...</option>
                      <option value="Donacion">Donaci&oacute;n</option>
                      <option value="Compra">Compra</option>
                    </select>
             	</div>
			  </div><!--c40r-->			 
			  <div class="c40r">
             	<div class="subcl">
                	<span class="menor" id="datoOrigenDu" >Valor en Pesos $</span><br />
                    <input name="valeDonaDu" type="text" id="valeDonaDu" />                
             	</div>
			  </div><!--c40r-->
			 </div><!--subcolumns-->			 
		<div class="subcolumns"><!--espacio-->		
    		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->			
		<div class="dBotones" id="bDuplicado"></div>	
	</div>
<!--FIN esDuplicado-->	        	
<!--esEliminable	  
	<div id="esEliminable">esEliminable</div>-->		
<!--esBaja-->	
	<div id="esBaja">			 
		<div class="subcolumns"><!--espacio-->	
    		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->	
	<!--motivos-->             	 
		<div class="subcolumns">
       		<div class="c20l"><div class="subcr">Motivo de la Baja:</div></div><!--c20l--> 			 
			<div class="c80r">
            	<div class="subcl"><textarea name="motivos" cols="" rows="" id="motivos"></textarea></div>
			</div><!--c80r-->
		</div><!--subcolumns-->					 
	<!--espacio-->		 
		<div class="subcolumns">
    		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->	
             
        <div class="dBotones">
		 	<input name="bBajas" type="button" id="bBajas" value="Grabar Baja" class="boton" onclick="daBajaU()" />
		</div> 
	</div>
<!--FIN esBaja-->			
<!--esConocido-->		
	<div id="esConocido">		
		<div class="subcolumns"><!--espacio-->		 
    		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->	
		<div class="subcolumns">
        	<div class="c20l"><div class="subcr">N&deg; Inventario:</div></div><!--c20l--> 			 
			<div class="c80r">
          		<div class="subcl"><input name="inventarioC" type="text" id="inventarioC" /><!--inventarioC = inventario conocido --></div>
			</div><!--c80r-->
		</div><!--subcolumns-->	
		<div class="subcolumns">
       		<div class="c20l"><div class="subcr">Tipo:</div></div><!--c20l--> 			 
			<div class="c80r">
          		<div class="subcl">
					<select name="sTipoC" id="sTipoC" onchange="cbiaTipoC" >
					  <option value="r">Revista</option>
					  <option value="l">Libro</option>						
					</select>
				</div>
			</div><!--c80r-->
		</div><!--subcolumns-->
		<div class="subcolumns">
 			<div class="c20l"><div class="subcr">Ubicaci&oacute;n:</div></div><!--c20l--> 			 
			<div class="c80r">
      			<div class="subcl"><input name="ubicacionC" type="text" id="ubicacionC" value="R" /></div>
			</div><!--c80r-->
		</div><!--subcolumns-->			 
		<div class="subcolumns"><!--espacio-->
    		<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l--> 			 
			<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
		</div><!--subcolumns-->
		<div class="dBotones">
			<input name="bGrabaC" type="button" id="bGrabaC" value="Grabar" class="boton" onclick="grabaC()" />
		</div>             
	</div>
<!--FIN esConocido-->	
	
<!--sonBajas-->	
	<div id="sonBajas">SonBajas</div>
	
<!--sonInformes-->		
	<div id="sonInformes" class="content">
		<div id="sonParametros">
			<div class="subcolumns">	 
				<div class="c33l">
				  <div class="subcl">
						<label>Acotar por:</label><br>
                        <select name="sCampo" onChange="cbiaCampo()" id="sCampo">
                          <option value="inventario">Inventario</option>
                          <option value="ubicacion">Ubicaci&oacute;n</option>
                          <option value="faltan">Faltantes</option>
                        </select>
</div>
				</div><!--c33l--> 			 
				<div class="c33l">
					<div class="subcl">
						<label>Desde:</label><br>
						<input name="desde" type="text" id="desde">
					</div>
				</div><!--c33l--> 		 
				<div class="c33r">
					<div class="subcl">
						<label>Hasta:</label><br>
						<input name="hasta" type="text" id="hasta">
					</div>
				</div><!--c33r-->
			</div><!--subcolumns-->					
			<div class="subcolumns">	 
				<div class="c33l"><div class="subcr">&nbsp;</div></div><!--c33l--> 			 
				<div class="c33l"><div class="subcl">&nbsp;</div></div><!--c33l--> 		 
				<div class="c33r"><div class="subcr">&nbsp;</div></div><!--c33r-->
			</div><!--subcolumns-->				
			<div class="dBotones">	
				<input name="bBuscarI" type="button" value="Buscar" onClick="validar()" id="bBuscarI" class="boton" >
			</div>
		</div><!--sonParametros-->
			
		<div id="esBusquedaI" class="ventana">
			<div class="arriba"><a href="error.php" onClick="cerrarI(); return false;">Cerrar |X|</a></div>
			<div class="abajo" id="esContenidoI">Abajo</div>
		</div><!--esBusquedaI-->
		
		<div id="esListadoI"></div>
						
	</div>
<!--Fin sonInformes-->
		
		
		
		
		

	

		
		
		
	</div><!--class="inside"-->
</div>
<!--FIN contentColumn-->				



		
			<div class="clear mozclear"></div>
		</div><!--innerColumnContainer-->
	</div><!--outerColumnContainer-->
	
	<div class="hide" id="nsFooterClear"><!-- for NS4's sake --></div>
	
	<hr class="hide" />
		
	<div id="footer" class="inside">
		<p style="margin:0;">&copy; Nobody. All CSS/HTML is released into the public domain.<br /><span style="color:#cc9;">Last updated on July 21, 2004</span></p>
	</div><!--footer-->
	
	<hr class="hide" />
</div><!--pageWrapper-->

<script language="javascript" type="text/javascript" >
	armaMenu(); //menu.js
	datosIni(); //datosIni.js
</script>

</body>
</html>