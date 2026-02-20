<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
<script language="javascript" type="text/javascript" src="funciones/prestamos.js"></script>
<title>DOCTRINA | CONSULTA</title>
<!-- add your meta tags here -->

<link href="css/busqueda.css" rel="stylesheet" type="text/css" />
<!--[if lte IE 7]>
<link href="css/patches/patch_my_layout.css" rel="stylesheet" type="text/css" />
<![endif]-->
</head>
<body>
  <div class="page_margins">
    <!-- start: skip link navigation--> 
    <a class="skip" title="skip link" href="#navigation">Skip to the navigation</a><span class="hideme">.</span>
    <a class="skip" title="skip link" href="#content">Skip to the content</a><span class="hideme">.</span>
    <!-- end: skip link navigation -->
    <div class="page">
      
<div id="header"><h1>DOCTRINA | Biblioteca Mart&iacute;n Zapata</h1></div>
      <div id="nav">
        <!-- skiplink anchor: navigation -->
        <a id="navigation" name="navigation"></a>
        
        <div class="hlist">
          <!-- main navigation: horizontal list 
          <ul>
            <li class="active"><strong>Button 1</strong></li>
            <li><a href="#">Button 2</a></li>
            <li><a href="#">Button 3</a></li>
            <li><a href="#">Button 4</a></li>
            <li><a href="#">Button 5</a></li>
          </ul>-->
          <input name="bPrestamos" type="button" id="bPrestamos" value="Préstamos" disabled onClick="verPrestamos()">
        </div><!--class="hlist"-->
      </div><!--nav-->
      
      <div id="main">
<a id="arriba" name="arriba"></a>
		<div id="linDoble"></div>
<!--sonDatos-->
		<div id="sombraDat">
			<div class="sombra1">
				<div class="sombra2">		
					<div class="sombra3">
						<div id="sonDatos" class="contAzul">         	 
						 <div class="subcolumns">
						  <div class="c20l">
							<div class="subcr">Buscar Por:</div>
						  </div><!--c20l--> 			 
						  <div class="c80r">
							<div class="subcl">								
								<select name="sBusqueda" id="sBusqueda" onChange="cbiaBusqueda()">
								  <option value="todo">Autor, T&iacute;tulo, Tema</option> 
								  <option value="autor">Autor</option>
								  <option value="titulo">T&iacute;tulo</option>
								  <option value="tema">Tema</option>				  
								  <option value="inventario">Inventario</option>  				  
								  <option value="ubicacion">Ubicaci&oacute;n</option>
								</select>            
							</div>
						  </div><!--c80r-->
						 </div><!--subcolumns-->   
				   <!--dato--> 	 
						 <div class="subcolumns">
						  <div class="c20l">
							<div class="subcr">Dato a Buscar:</div>
						  </div><!--c20l--> 			 
						  <div class="c80r">
							<div class="subcl"><input name="dato" type="text" id="dato"></div>
						  </div><!--c80r-->
						 </div><!--subcolumns-->    
					<!--ano--> 	 
						 <div class="subcolumns" id="divAno">
						  <div class="c20l">
							<div class="subcr">Desde el A&ntilde;o:</div>
						  </div><!--c20l--> 			 
						  <div class="c80r">
							<div class="subcl" id="ano"><input name="aaaa" type="text" id="aaaa"></div>
						  </div><!--c80r-->
						 </div><!--subcolumns-->      
					<!--busquedas anteriores--> 	 
						 <div class="subcolumns" id="divSusBus">
						  <div class="c20l">
							<div class="subcr">Sus B&uacute;quedas:</div>
						  </div><!--c20l--> 			 
						  <div class="c80r">
							<div class="subcl" id="busHechas">
								<div id="listaBus" ></div>
								<!--<div id="busBot"><hr>Botones</div>		-->
							</div>
						  </div><!--c80r-->
						 </div><!--subcolumns-->  						  
					<!--botones--> 
						 <div class="subcolumns" style="text-align:center; padding:7px 0; ">
							<input name="botBus" type="button" id="botBus" value="Buscar" class="boton" onClick="validar()">
							<input name="botLimp" type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()">
						 </div><!--subcolumns--> 		     
						</div>
						<!--sonDatos class=contenedor-->
					<!--</div>
				</div>
			</div>
		</div>-->
		
<!--esRespuesta con sombra
		<div id="sombraRes">
			<div class="sombra1">
				<div class="sombra2">		
					<div class="sombra3">-->
						<div id="esRespuesta" class="contBlanco" style="display:none; ">
						  <div id="esCantidad" style="display:none; " ></div>
						  <div id="esListado">&nbsp;</div>                
						</div>
						<!--esRespuesta-->						
					</div><!--class="sombra3">-->
				</div><!--class="sombra2"-->
			</div><!-- class="sombra1"-->
		</div><!--id="sombra"-->
		<br>
<!--sonPrestamos con sombra-->
		<div id="sombraPre">
			<div class="sombra1">
				<div class="sombra2">		
					<div class="sombra3">		
						<div id="sonPrestamos" class="contNaranja" style="display:block; " >			
							<div id="esRecibe">			
						<!--dApeNom1-->	
							<div id="dApeNom" class="subcolumns" style="background-color:#FFCC66; ">
									<div class="c20l">
										<div class="subcr">&nbsp;</div>
									</div><!--c20l--> 		
									<div class="c40l">
										<div class="subcl">							
											<div class="subind" >Apellido</div>
										</div>
									</div><!--c40l--> 				 
									<div class="c40r">
										<div class="subcl">							
											<div class="subind">Nombre</div>
										</div>
									</div><!--c40r-->
								</div><!--subcolumns--> 		
						<!--dApeNom2-->
								<div id="dApeNom" class="subcolumns" style="background-color:#FFCC66; ">
									<div class="c20l">
										<div class="subcr">&nbsp;</div>
									</div><!--c20l--> 		
									<div class="c40l">
										<div class="subcl">							
											<input name="apellido" type="text" id="apellido" style="width:96% " >
										</div>
									</div><!--c40l--> 				 
									<div class="c40r">
										<div class="subcl">							
											<input name="nombre" type="text" id="nombre" style="width:96% " >
										</div>
									</div><!--c40r-->
								</div><!--subcolumns-->   
						<!--div dDom-->			
								<div id="dDom" class="subcolumns" style="background-color:#FFCC66; " >
									<div class="c20l">
										<div class="subcr">Direcci&oacute;n:</div>
									</div><!--c20l--> 			 
									<div class="c80r">
										<div class="subcl"><input name="direccion" type="text" id="direccion"></div>
									</div><!--c80r-->
								</div><!--subcolumns-->     
						<!--div dTel-->			
								<div id="dDom" class="subcolumns" style="background-color:#FFCC66; ">
									<div class="c20l">
										<div class="subcr">Tel&eacute;fono:</div>
									</div><!--c20l--> 			 
									<div class="c80r">
										<div class="subcl"><input name="telefono" type="text" id="telefono"></div>
									</div><!--c80r-->
								</div><!--subcolumns-->   
						<!--div dFec-->			
								<div id="dDom" class="subcolumns" style="background-color:#FFCC66; ">
									<div class="c20l">
										<div class="subcr">Fecha:</div>
									</div><!--c20l--> 			 
									<div class="c80r">
										<div class="subcl"><input name="fechaP" type="text" id="fechaP"></div>
									</div><!--c80r-->
								</div><!--subcolumns-->   
								
								<div class="subcolumns" style="text-align:center; padding:7px 0; background-color:#FFCC66; "><input name="bGraPres" type="button" id="bGraPres" value="Grabar Préstamos" class="boton"></div> 		  
							
							</div><!--esRecibe-->	
							<div id="sePrestan"></div><!--sePrestan-->	
						</div>
						<!--sonPrestamos-->				
					</div><!--class="sombra3">-->
				</div><!--class="sombra2"-->
			</div><!-- class="sombra1"-->
		</div><!--id="sombra"-->
		
		<br><br>
		

		
		
		
		
		
		
      </div><!--main-->
     
      <div id="footer">Layout based on <a href="http://www.yaml.de/">YAML</a></div>
      
      <div id="esVentana" style="display:none; " >
      	<div id="barraSup" class="barra">
         	<div class="subcolumnsB">
              <div class="c80l">
                <div class="subcc">
                  <label>|&lt;&lt;</label>&nbsp;&nbsp;
                  <label>&lt;</label>&nbsp;&nbsp;
                  <label>&gt;</label>&nbsp;&nbsp;
                  <label>&gt;&gt;|</label>&nbsp;&nbsp;
                </div>
              </div><!--c80l-->              		 
              <div class="c20r">
                <div id="cierraS" class="subcr"><a href="#" onClick="cerrarVentana();" title="Cerrar">Cerrar&nbsp;&nbsp;|x|&nbsp;&nbsp;</a></div>
              </div><!--c20r-->
          </div><!--subcolumnsB-->            
        </div><!--barraSup-->
        
        <div id="esUT"></div><!--esUT-->
        
        <div id="barraInf" class="barra">
         	<div class="subcolumnsB">
              <div class="c80l">
                <div class="subcc">
                  <label>|&lt;&lt;</label>&nbsp;&nbsp;
                  <label>&lt;</label>&nbsp;&nbsp;
                  <label>&gt;</label>&nbsp;&nbsp;
                  <label>&gt;&gt;|</label>&nbsp;&nbsp;
                </div>
              </div><!--c80l-->              		 
              <div class="c20r">
                <div id=cierraI class="subcr"><a href="#" onClick="cerrarVentana();" title="Cerrar">Cerrar&nbsp;&nbsp;|x|&nbsp;&nbsp;</a></div>
              </div><!--c20r-->
          </div><!--subcolumnsB-->   
        </div><!--barraInf-->
      </div><!--esVentana-->
      <div id="esFondo"></div><!--esFondo-->

      
      
    </div><!--class="page"-->
  </div><!--class="page_margins"-->
</body>
</html>


<script language="javascript" type="text/javascript">
busAntes();


var cajas = document.getElementsByTagName('input');
var longitud = cajas.length; //alert(longitud);
for(i=0;i<longitud;i++){cajas[i].onkeyup = siguiente; }
var seleccion = document.getElementsByTagName('select');
var longitud2 = seleccion.length;
for(i=0;i<longitud2;i++){seleccion[i].onkeyup = siguiente; }

function siguiente(elEvento) {
  var e = elEvento || window.event;
  var caracter = e.keyCode;
  var t = e.target
  if(caracter==13){document.getElementById('botBus').focus();}
  else{ return;  }
}


ano();
function ano(){
	var hoy = new Date();
	var aa = hoy.getFullYear();
	var year = "";
	for(i=aa;i>1936;i--){
		year+= '<option value="' + i + '">' + i + '</option>';		
	}	
	y = '<select name="sA" id="sA">';
	y+= year;
	y+= '<option value="1936" selected >Todos</option>';		
	y+= '</select>';
	document.getElementById('ano').innerHTML = y;
	return;	
}
document.getElementById('dato').focus();

function cbiaBusqueda(){
	var campo = document.getElementById('sBusqueda').value;
	campo = campo.toLowerCase();
	if(campo=="inventario" || campo=="ubicacion"){
		document.getElementById('divAno').style.display = "none";
	}else{document.getElementById('divAno').style.display = "block"; }
	
	//document.getElementById('dato').value = "";
	document.getElementById('dato').focus();
	
	return;	
}

function limpiar(){
	document.getElementById('esRespuesta').style.display = "none";
	document.getElementById('esListado').innerHTML = "";
	document.getElementById('esCantidad').innerHTML = "";
	document.getElementById('sBusqueda').value = "todo";
	document.getElementById('divAno').style.display = "block";
	document.getElementById('sA').value = "1936";
	document.getElementById('dato').value = "";
	document.getElementById('dato').focus();
}
</script>
                            