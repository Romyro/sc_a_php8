<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd" >
<html>
<head>
<title>BIBLIOTECA MART&Iacute;N ZAPATA</title>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<link rel="stylesheet" href="css/base.css" type="text/css" />

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
<script language="javascript" type="text/javascript" src="funciones/fun.js"></script>

</head>
<body>
<div id="pagina" >
	<div id="header" >	
		<h1>BIBLIOTECA MART&Iacute;N ZAPATA<br>- VIDEOTECA -</h1>
        <!--<div id="bloque">
            <div class="fechaTop">
              <div class="dia" id="dia">4</div>
              <div class="mes" id="mes">Mar/09</div>
            </div>
            <h2>Biblioteca Mart&iacute;n Zapata | Doctrina</h2>
            <p class="details">Poder Judicial de la Provincia de Mendoza</p>
        </div>-->
	</div>
	
	<div id="contenedor" class="clearfix" > 
		<div id="derecha" >
			<div id="esBusqueda">
				<h2><br>&nbsp;&nbsp;&nbsp;BUSCAR</h2>
				<!--espacio-->		 
				<div class="subcolumns">
					<div class="c20l"><div class="subcr">&nbsp;</div></div> 			 
					<div class="c80r"><div class="subcl">&nbsp;</div></div>
				</div><!--subcolumns-->			
				<div class="subcolumns">
					<div class="c20l"><div class="subcr"><h6>Autor:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl"><input name="autorBus" type="text" id="autorBus" /></div><!--subcl-->
					</div><!--c80r-->
				</div><!--subcolumns-->
				 
				<div class="subcolumns" >
					<div class="c20l"><div class="subcr"><h6>T&iacute;tulo:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl"><input name="tituloBus" type="text" id="tituloBus" /></div>
					</div>
				</div><!--subcolumns-->
				 
				<div class="subcolumns" >
					<div class="c20l"><div class="subcr"><h6>Ubicaci&oacute;n:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl"><input name="ubicacion" type="text" id="ubicacion" /></div>
					</div>
				</div><!--subcolumns-->
				
				<div class="botones">
					<input name="bBuscar" type="button" id="bBuscar" value="Buscar" class="boton" onclick="validaBus()" />
					<input name="bLimpiarB" type="button" id="bLimpiarB" value="Borrar" class="boton" onclick='verBuscar("s")' />
				</div>
				 
				<div class="subcolumns">
					<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l-->			 
					<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
				</div><!--subcolumns-->
				
			</div><!-- Fin esBusqueda -->
<!--sonDatos-->			
			<div id="sonDatos">
				<h2 id="actualiza"></h2>
				<div class="subcolumns">
					<div class="c20l"><div class="subcr">&nbsp;</div></div><!--c20l-->			 
					<div class="c80r"><div class="subcl">&nbsp;</div></div><!--c80r-->
				</div><!--subcolumns-->
				<div id="divId" class="subcolumns">
					<div class="c20l"><div class="subcr"><h6>Ubicacion:</h6></div></div>		 
					<div class="c80r"><div class="subcl"><input name="identificador" type="text" id="identificador" /></div></div>
				</div>	
				<div id="divTit" class="subcolumns" >
					<div class="c20l"><div class="subcr"><h6>T&iacute;tulo:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl"><input name="tituloAct" type="text" id="tituloAct" /></div>
					</div>
				</div><!--subcolumns-->
				<div id="divAut" class="subcolumns" >
					<div class="c20l"><div class="subcr"><h6>Autor/es:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl"><input name="autorAct" type="text" id="autorAct" /></div>
					</div>
				</div><!--subcolumns-->
				<div id="divUbi" class="subcolumns" >
					<div class="c20l"><div class="subcr"><h6>Ubicaci&oacute;n:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl"><input name="ubicaAct" type="text" id="ubicaAct" disabled /></div>
					</div>
				</div><!--subcolumns-->
				<div id="divCop" class="subcolumns" >
					<div class="c20l"><div class="subcr"><h6>Copias:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl">
							<select name="copiasAct" id="copiasAct">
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
							</select>
						</div>
					</div>
				</div><!--subcolumns-->
				<div id="divFor" class="subcolumns" >
					<div class="c20l"><div class="subcr"><h6>Formato:</h6></div></div>			 
					<div class="c80r">
						<div class="subcl">
							<select name="formaAct" id="formaAct">
							  <option value="D.V.D.">D.V.D.</option>
							  <option value="C.D.">C.D.</option>
							</select>
						</div>
					</div>
				</div><!--subcolumns-->							
				<div id="botActualizar" class="botones"></div><!--botActualizar-->			
			</div><!-- Fin sonDatos -->
			
<!--esRespuesta-->			
			<div id="esRespuesta">&nbsp;</div><!--esRespuesta-->
			
<!--esPrestamo-->			
			<div id="esPrestamo">			
				<div id="divApe" class="subcolumns">
					<div class="c20l"><div class="subcr"><h6>Apellido:</h6></div></div>		 
					<div class="c80r"><div class="subcl"><input name="apellido" type="text" id="apellido" /></div></div>
				</div>			
				<div id="divNom" class="subcolumns">
					<div class="c20l"><div class="subcr"><h6>Nombre:</h6></div></div>		 
					<div class="c80r"><div class="subcl"><input name="nombre" type="text" id="nombre" /></div></div>
				</div>			
				<div id="divDom" class="subcolumns">
					<div class="c20l"><div class="subcr"><h6>Domicilio:</h6></div></div>		 
					<div class="c80r"><div class="subcl"><input name="domicilio" type="text" id="domicilio" /></div></div>
				</div>			
				<div id="divTel" class="subcolumns">
					<div class="c20l"><div class="subcr"><h6>Tel&eacute;fono:</h6></div></div>		 
					<div class="c80r"><div class="subcl"><input name="telefono" type="text" id="telefono" /></div></div>
				</div>	
				<div id="botPrestar" class="botones"><input id="bPrestar" name="bPrestar" type="button" class="boton" value="Prestar" ></div><!--botPrestar-->			
			
			</div><!--esPrestamo-->
			
			
		
		</div><!--derecha-->
		
		<div id="izquierda" >
			<div id="esMenu"></div>
		</div><!--izquierda-->
	</div><!--contenedor-->
	<div id="pie" > Footer </div><!--pie-->
</div><!--pagina-->



<script language="javascript" type="text/javascript">
menu(); //menu.js
noVer();
</script>
</body>

</html>
