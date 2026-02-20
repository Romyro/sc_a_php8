<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8">

<link href="css/base.css" rel="stylesheet" type="text/css" >
<!--[if lte IE 6]>
<style type="text/css" media="screen">
	form label {
			background: #fff;
	}
	
	.content{height:300px;}
</style>
<![endif]-->
<title>DOCTRINA | CONSULTA</title>
<script language="javascript" type="text/javascript" >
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
    	
		
    </div><!--content-->
		
		
    <div class="footer">
		   Dise&ntilde;o y Programaci&oacute;n: Ing. Amira Eluani&nbsp;
	</div>          	
    
</div><!--pagina-->

 
</body>
</html>

<script language="javascript" type="text/javascript">

/*busAntes(); //cookies.js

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
*/
fecha();

</script>
                            