<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
<script language="javascript" type="text/javascript" src="funciones/prestamos.js"></script>
<title>DOCTRINA | CONSULTA</title>


<style type='text/css'>
* {color:#355564;}
html, body{ 
 margin:0; 
 padding:0; 
 text-align:center; 
 font-family: verdana,sans-serif;
 font-size: 14px;
} 

.pagina{
   margin: 0px auto;
   width: 780px;
   background-color:#ffF;
   text-align:left;
   margin-left:auto;
   margin-right:auto;
}

.header{
   margin:5px 0px 0px 0px;
   padding:0px;
   width: 100%;   
   background-color: #ffffff;
   text-align:center;
}
.content{
   margin:0px;
   padding:0px;
   width: 100%;
   background-color: #ffffff
}
.footer{
   width: 100%;
   height: 65px;
   background-color: #00a8aa
}
body {
   padding: 0px;
   margin: 0px;
   font-size: 90%;
   background-color:#F4F4F4;
}

/* ENCABEZADO */
#bloque{
   border:3px solid #747883;
   color:#fff;
   font-family:Georgia,"Times New Roman",Times,serif;
   margin:0px;
   padding:20px;
}  

#bloque h2{
    /*background:#ECD078;*/
	background:#E4E5E9;
    color:#542437;
    font-size:160%;
    font-style:normal;
    font-weight:bold;
    letter-spacing:-1px;
    line-height:115%;
    margin-top:7px;
	margin-bottom:5px;
	padding:3px 0px;
}
#bloque p.details{
   /*background:#542437;*/
   	margin-top:7px;
	background:#747883;
	padding:2px 0px;
}
#bloque .fechaTop {
    background:#FFF;
    border:1px solid #ECD078;
    color:#542437;
    float:left;
    font-style:italic;
    height:62px;
    margin:0 10px;
    overflow:hidden;
    padding:0;
    width:72px;
}
#bloque .dia {
    font-size:22px;
    font-weight:normal;
    padding:7px 0 0;
    text-align:center;
}
#bloque .mes {
    font-size:11px;
    padding:2px 0 0;
    text-align:center;
    text-transform:uppercase;
}
/* DIVS */
#sonDatos, #sonPrestamos, #esRespuesta{margin:1% 3%; }

#sonDatos, #sonPrestamos{text-align:center; }

#sonDatos{
	background: #3C6172 url(images/azfondo.gif) repeat-x scroll left top;
}

#sonPrestamos{
	background: #86C341 url(images/vefondo.png) repeat-x scroll left top;
}

/*TABLA DATOS*/
.iD{text-align:right; padding:1px 2px; color:#FFF; }
.dD{text-align:left; padding:1px 2px; }

.dD input {margin:0 5% 0 1%; padding:0 0.5%; width:93%; }
.dD select{margin:0 3% 0 1%; padding:0 0.5%; width:95%; }

#listaBus{margin:0 4% 0 1%; width:95%; overflow:auto; height:55px;}
#listaBus > a {margin: 0 1%; color:#FFF; }

.titulo{
	border-bottom:2px solid #CAD8E9;
	color:#26A097;
	font-size:160%;
	font-weight:bold;
	padding:3px 5px 5px 3px;
}


.tipo{
	text-align:right; 
	padding:0px 20px 0px 20px; 
	font-weight:bold;
	font-size:80%;
	color:#337873;
	font-weight:bold;
}
	
	
.dato {
	margin:0;
	border-bottom:1px solid #CAD8E9;
	padding:3px 5px 3px 15px;
	text-align:justify;
	font-size:100%;
}

.uni{
	font-weight:bold;
}

.eti{font-weight:normal; color:#86B89C; font-size:90%; }

.tiTem{
	margin:0;
	border-bottom:2px solid #CAD8E9;
	padding:3px 5px 5px 10px;
	color:#355564;
	font-weight:bold;
	font-size:90%;
}

.navega, .navega2{		
		/*border-top:1px solid #CAD8E9;*/
		background-color:#EEF3F6;
		font-size:90%;
		/*background-color:#EEF3F6;*/
		text-align:right;
		color:#355564;
		/*color:#003366;*/
		padding-top:2px;
		padding-bottom:2px;
		padding-right:10px;
		margin-bottom:0px;
		/*border-bottom:1px solid #CAD8E9;*/
}

.navega > a, .navega > a:link, 
.navega > a:active, .navega > a:visited,
.navega > a:hover, 
label > a, label > a:link,
label > a:active, label > a:visited,
label > a:hover
{
	font-size:100%;		
	padding:1px 3px;
	color:#0000FF;
	text-decoration:underline;		
}

.navega > a:hover, label > a:hover {color:#0000FF; font-weight:bold; }
		
.verde{
	color:#86B89C; font-weight:bold;
}

.fondoA{background-color:#FFC973; } /*fondo autor: amarillo*/
.fondoTi{background-color:#9FEE00; } /*fondo titulo: verde*/
.fondoTe{background-color:#FC717B; } /*fondo tema_referencia: rosado*/

</style>
</head>
<body>
<div class="pagina">

    <div class="header">
      <div id="bloque">
          <div class="fechaTop">
              <div class="dia">4</div>
              <div class="mes">Mar/09</div>
          </div><!--fechaTop-->
          <h2>Biblioteca Mart&iacute;n Zapata | Doctrina</h2>
          <p class="details">Poder Judicial de la Provincia de Mendoza</p>
      </div><!--bloque-->
    </div><!--header-->
    
    <div class="content">
        
      <div id="sonDatos">      
        <table width="100%" border="0" cellspacing="1" cellpadding="0">
          <tr><td colspan="2">&nbsp;</td></tr>
          <tr>
            <td width="20%" class="iD">Buscar Por:</td>
            <td width="80%" class="dD">          							
              <select name="sBusqueda" id="sBusqueda" onChange="cbiaBusqueda()">
                <option value="todo">Autor, T&iacute;tulo, Tema</option> 
                <option value="autor">Autor</option>
                <option value="titulo">T&iacute;tulo</option>
                <option value="tema">Tema</option>				  
                <option value="inventario">Inventario</option>  				  
                <option value="ubicacion">Ubicaci&oacute;n</option>
              </select>            
            </td>
          </tr>
          <tr>
            <td class="iD">Dato a Buscar:</td>
            <td class="dD"><input name="dato" type="text" id="dato"></td>
          </tr>
          <tr id="divAno">
            <td class="iD">Desde:</td>
            <td class="dD" id="ano"><input name="aaaa" type="text" id="aaaa"></td>
          </tr>
          <tr id="divSusBus">
            <td class="iD">Sus B&uacute;quedas:</td>
            <td class="dD">
              <div id="listaBus" ></div> 
            </td>
          </tr>
          <tr><td colspan="2">&nbsp;</td></tr>
          <tr>
            <td colspan="2">
              <input name="botBus" type="button" id="botBus" value="Buscar" class="boton" onClick="validar()">
              <input name="botLimp" type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()">
            </td>
          </tr>
          <tr><td colspan="2">&nbsp;</td></tr>
        </table>
      </div><!--sonDatos-->
        
      <div id="esRespuesta" style="display:none; ">
        <div id="esCantidad" style="display:none; " ></div>
        <div id="esListado">&nbsp;</div>                
      </div><!--esRespuesta-->	  
      
      
      <div id="sonPrestamos">
          <div id="esRecibe"> 
              
          <table width="100%" border="0" cellspacing="1" cellpadding="0">
            <tr>
              <td width="20%">&nbsp;</td>
              <td width="80%">&nbsp;</td>
            </tr>
            <tr>
              <td class="iD">Apellido:</td>
              <td class="dD"><input name="apellido" type="text" id="apellido" ></td>
            </tr>
            <tr>
              <td class="iD">Nombre:</td>
              <td class="dD"><input name="nombre" type="text" id="nombre" ></td>
              
            </tr>
            <tr>
              <td class="iD">Direcci&oacute;n:</td>
              <td colspan="2" class="dD"><input name="direccion" type="text" id="direccion"></td>
            </tr>
            <tr>
              <td class="iD">Tel&eacute;fono:</td>
              <td class="dD"><input name="telefono" type="text" id="telefono"></td>
            </tr>
            <tr>
              <td class="iD">Fecha:</td>
              <td class="dD"><input name="fechaP" type="text" id="fechaP"></td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td colspan="2"><input name="bGraPres" type="button" id="bGraPres" value="Grabar Préstamos" class="boton"></td>
            </tr>
            <tr>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
          </table>
        </div><!--esRecibe-->	
        
        <div id="sePrestan"></div><!--sePrestan-->	          

      </div><!--sonPrestamos-->
        
        
        
        
        
    </div><!--content-->
    <div class="footer">footer</div>
        
    
</div><!--pagina-->
</body>
</html>

<script language="javascript" type="text/javascript">
busAntes();
ano();
document.getElementById('dato').focus();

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



function ano(){
	var hoy = new Date();
	var aa = hoy.getFullYear();
	var year = "";
	for(i=aa;i>1936;i--){
		year+= '<option value="' + i + '">' + i + '</option>';		
	}	
	y = '<select name="sA" id="sA">';
	y+= '<option value="1936" selected >Todos</option>';
	y+= year;		
	y+= '</select>';
	document.getElementById('ano').innerHTML = y;
	return;	
}


function cbiaBusqueda(){
	var campo = document.getElementById('sBusqueda').value;
	campo = campo.toLowerCase();
	if(campo=="inventario" || campo=="ubicacion"){
		document.getElementById('ano').style.visibility = "hidden";
	}else{document.getElementById('ano').style.visibility = "visible"; }
	
	//document.getElementById('dato').value = "";
	document.getElementById('dato').focus();
	
	return;	
}

function limpiar(){
	document.getElementById('esRespuesta').style.display = "none";
	document.getElementById('esListado').innerHTML = "";
	document.getElementById('esCantidad').innerHTML = "";
	document.getElementById('sBusqueda').value = "todo";
	document.getElementById('ano').style.visibility = "visible";
	document.getElementById('sA').value = "1936";
	document.getElementById('dato').value = "";
	document.getElementById('dato').focus();
}


</script>
                            