<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf8-8">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
<script language="javascript" type="text/javascript" src="funciones/prestamos.js"></script>

<link href="css/busqueda.css" rel="stylesheet" type="text/css" >
<!--[if lte IE 6]>
<style type="text/css" media="screen">
	form label {
			background: #fff;
	}
	
	.content{height:300px;}
</style>
<![endif]-->
<title>DOCTRINA | CONSULTA</title>


</head>
<body>
<div class="pagina">
    <div class="header">
        <div id="bloque">
            <div class="fechaTop">
              <div class="dia" id="dia">4</div>
              <div class="mes" id="mes">Mar/09</div>
            </div><!--fechaTop-->
            <h2>Biblioteca Mart&iacute;n Zapata | Doctrina</h2>
            <p class="details">Poder Judicial de la Provincia de Mendoza</p>
        </div><!--bloque-->
    </div><!--header-->
    
    <div class="content">
    	
		<a name="navigation"></a>
		
        <div id="sonDatos"> 
          <!--tipo de búsqueda-->
            <div class="subcolumns">
                <div class="c20l">
                  <div class="subcr">Buscar Por:</div>
                </div><!--c20l--> 			 
                <div class="c80r">
                  <div class="subcl">								
                    <select name="sBusqueda" id="sBusqueda" onChange="cbiaBusqueda()">
                      <option value="todo">Autor, T&iacute;tulo, Tema</option>
					  <!--<option value="sala">Autor, T&iacute;tulo, Tema - Sólo Sala De Lectura</option> 
					  <option value="bibli">Autor, T&iacute;tulo, Tema - Sin Sala De Lectura</option>--> 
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
                <div class="subcr">Desde:</div>
              </div><!--c20l--> 			 
              <div class="c80r">
                <div class="subcl" id="ano"><input name="aaaa" type="text" id="aaaa"></div>
              </div><!--c80r-->
            </div><!--subcolumns-->      
		  <!--busquedas anteriores--> 	 
			<div class="subcolumns" id="divSusBus">
				<div class="c20l"><div class="subcr">Sus B&uacute;quedas:</div></div><!--c20l-->
				<div class="c80r">
					<div class="subcl" id="busHechas">
						<div id="listaBus" ></div>
						<!--<div id="busBot"><hr>Botones</div>		-->
					</div>
				</div><!--c80r-->
			</div><!--subcolumns-->  
                    
          <!--botones--> 
            <div class="subcolumnsB" >              
              <input name="botBus" type="button" id="botBus" value="Buscar" class="boton" onClick="validar()">
              <input name="botLimp" type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()">
            </div><!--subcolumnsB-->
        
        </div><!--sonDatos-->
                
        <div id="sonPrestamos" style="display:none; ">
        
          <div id="esRecibe">	
          <!--blanco-->
            <div class="subcolumns">
              <div class="c20l">&nbsp;&nbsp;</div><!--c20l--> 			 
              <div class="c80r">&nbsp;&nbsp;</div><!--c80r-->
            </div><!--subcolumns-->     	  
		  <!--div dApe-->
			<div id="dApe" class="subcolumns">
				<div class="c20l"><div class="subcr">Apellido:</div></div><!--c20l--> 			
				<div class="c80r">
					<div class="subcl"><input name="apellido" type="text" id="apellido"></div>
				</div><!--c80r-->
			</div><!--subcolumns-->		  
		  <!--div dNom-->
			<div id="dNom" class="subcolumns">
				<div class="c20l"><div class="subcr">Nombre:</div></div><!--c20l--> 			
				<div class="c80r">
					<div class="subcl"><input name="nombre" type="text" id="nombre"></div>
				</div><!--c80r-->
			</div><!--subcolumns-->
		  <!--div dDom-->
			<div id="dDom" class="subcolumns">
				<div class="c20l"><div class="subcr">Direcci&oacute;n:</div></div><!--c20l--> 			
				<div class="c80r">
					<div class="subcl"><input name="direccion" type="text" id="direccion"></div>
				</div><!--c80r-->
			</div><!--subcolumns-->
		<!--div dTel-->	
			<div id="dTel" class="subcolumns">
				<div class="c20l"><div class="subcr">Tel&eacute;fono:</div></div><!--c20l--> 			 
				<div class="c80r">
					<div class="subcl"><input name="telefono" type="text" id="telefono"></div>
				</div><!--c80r-->
			</div><!--subcolumns-->   
		<!--div dFec-->			
			<div id="dFec" class="subcolumns">
				<div class="c20l"><div class="subcr">Fecha:</div></div><!--c20l--> 			 
				<div class="c80r">
					<div class="subcl"><input name="fechaP" type="text" id="fechaP"></div>
				</div><!--c80r-->
			</div><!--subcolumns--> 	
          <!--blanco-->
            <div class="subcolumns">
              <div class="c20l">&nbsp;&nbsp;</div><!--c20l--> 			 
              <div class="c80r">&nbsp;&nbsp;</div><!--c80r-->
            </div><!--subcolumns-->
		  <!--botones-->	
			<div class="subcolumns" style="text-align:center; padding:7px 0; ">
				<input name="bGraPres" type="button" id="bGraPres" value="Grabar Préstamos" class="boton">
			</div> 		   	
          <!--blanco-->
            <div class="subcolumns">
              <div class="c20l">&nbsp;&nbsp;</div><!--c20l--> 			 
              <div class="c80r">&nbsp;&nbsp;</div><!--c80r-->
            </div><!--subcolumns--> 

          </div><!--esRecibe-->	
          
          <div id="sePrestan"></div><!--sePrestan-->	          
        
        </div><!--sonPrestamos-->
		
		<div id="esRespuesta" style="display:none; ">
      		<div id="esCantidad" style="display:none; " ></div>
      		<div id="esListado" ></div>                
    	</div><!--esRespuesta-->
    </div><!--content-->
		
		
    <div class="footer">
		   Dise&ntilde;o y Programaci&oacute;n: Ing. Amira Eluani&nbsp;
	</div>          	
    
</div><!--pagina-->

 
</body>
</html>

<script language="javascript" type="text/javascript">

busAntes(); //cookies.js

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

fecha();
function fecha(){
	var hoy = new Date();
	var dd = hoy.getDate(); 
	document.getElementById('dia').innerHTML = dd;
	var mm = parseInt(hoy.getMonth()) + 1 ; //alert(mm)
	var aa = hoy.getFullYear(); 
	var hh = hoy.getHours(); ;
	var meses = new Array ("ENE","FEB","MAR","ABR","MAY","JUN","JUL","AGO","SEP","OCT","NOV","DIC");
 	document.getElementById('mes').innerHTML =  meses[hoy.getMonth() + 1] + "/" + aa;
}
</script>
                            