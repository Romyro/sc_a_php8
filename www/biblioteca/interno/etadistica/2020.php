<!DOCTYPE html>
<html>
<head>
<title>2020</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<script type="text/javascript" src="funciones/ajax.js"></script>
<style>
table{width:98%;  }
td{border:1px solid #000000; text-align:center; padding:5px; }
</style>
</head>

<body>
PRUEBA
<div id="top">top</div>
<div id="main">
<table width="700" border="0" cellspacing="0" cellpadding="0">
   <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table


></div>


<div id="pie">PIE</div>







<script language="javascript">


var C = ["1-Enero-31","2-Febrero-29","3-Marzo-31","4-Abril-30","5-Mayo-31","6-Junio-30","7-Julio-31","8-Agosto-31","9-Septiembre-30","10-Octubre-31","11-Noviembre-30","12-Diciembre-31"];
var F = ["Consulta con Retiro de Obra",
"Devoluci&oacute;n de Obra"];


var hoy = new Date();
var aaa = hoy.getFullYear();
var tabla = "<p>" + aaa +  "</p>";


for(var i=0;i<C.length;i++){ //alert(C.length);
	var Cc = C[i].split("-");
	var orden = Cc[0]-1; //alert(orden);
	var mes = Cc[1]; //alert(mes); //return;
	var cant = Cc[2];


	//var linea1 = '<tr><td>&nbsp;</td><td colspan="'+cant+'">'+ mes + ' - ' + aaa + '</td></tr>';
	var linea = "";
	linea = "<tr><td>"+ mes + " - " + aaa + "</td>";
	linea+= "<tr><td>&nbsp;</td>";
	for(var i=0; i< F.length; i++){
		linea+= "<tr><td>" + F[i] + "</td>";
	}
	//var linea3 = "<tr><td>Consulta con Retiro de Obra</td>";
	//var linea4 = "<tr><td>Devoluci&oacute;n de Obra</td>";
	/*var linea5 = "<tr><td>Bolet&iacute;n Fallos</td>";
	var linea6 = "<tr><td>Bolet&iacute;n Doctrina</td>";
	var linea7 = "<tr><td>Bolet&iacute;n Mendoza</td>";	
	var linea8 = "<tr><td>SC - Sala Uno</td>";
	var linea9 = "<tr><td>CC - Camaras</td>";	
	var linea10 = "<tr><td>Doctrina Biblioteca</td>";
	var linea11 = "<tr><td>Consulta SIN Retiro de Obra</td>";*/
	//var linea7 = "<tr><td>Bolet&iacute;n Fallos</td>";
	
	//tabla+= "<p>" + mes + "</p>";
	
	
	for(var j=0; j<cant; j++){
		var d = new Date(aaa,orden,j+1);
		var nombreD = nombreDia(d);
		linea1+= "<td>" + nombreD + "</td>";
		linea2+= "<td>" + (j+1) + "</td>";
		linea3+= '<td id="pr'+ (orden + 1) + (j+1) + '"> </td>'; // pr = prestamos
		linea4+= '<td id="de'+ (orden + 1) + (j+1) + '"> </td>'; // de = devolucion
		
		/*linea4+= '<td id="bf'+ (orden + 1) + (j+1) + '"> </td>'; // bf = boletín fallos
		linea5+= '<td id="bd'+ (orden + 1) + (j+1) + '"> </td>'; // bd = boletín doctrina
		linea6+= '<td id="bm'+ (orden + 1) + (j+1) + '"> </td>'; // bm = boletín mendoza
		linea7+= '<td id="sc'+ (orden + 1) + (j+1) + '"> </td>'; // sc = jurisp. corte
		linea8+= '<td id="cc'+ (orden + 1) + (j+1) + '"> </td>'; // cc = jurisp. camaras
		linea9+= '<td id="do'+ (orden + 1) + (j+1) + '"> </td>'; // do = carga de doctrina*/
		linea11+= '<td> </td>'; // 
	}//for j

linea1+= "</tr>";
linea2+= "</tr>";
linea3+= "</tr>";
linea4+= "</tr>";
/*linea5+= "</tr>";
linea6+= "</tr>";
linea7+= "</tr>";
linea8+= "</tr>";
linea9+= "</tr>";*/
linea11+= "</tr>";
tabla+= "<table>" + linea1 + linea2 + linea3 + linea4 + linea11 +  "</table> <p>&nbsp;</p>";
}//for i
$('main').innerHTML = tabla;

function nombreDia(d) {
  var semana = new Array(7);
  semana[0] = "Do";
  semana[1] = "Lu";
  semana[2] = "Ma";
  semana[3] = "Mi";
  semana[4] = "Ju";
  semana[5] = "Vi";
  semana[6] = "Sa";
  var n = semana[d.getDay()];
  return n;
}

consulta(aaa,mes,orden,cant);

function consulta(aaa,mes,orden,cant){
	orden++;
	var parametros  = "funcion=consulta";
	parametros+= "&aaa=" + encodeURIComponent(aaa); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/2020.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			var resp = ajax.responseText;  
			
			var R = resp.split("##");	
			for(var i=0;i<R.length; i++){
				var D = R[i].split("|");
				var id = D[0];
				var va = D[1];
				if($(id)){
					$(id).innerHTML = va; 
				}
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
		
	
	
}


</script>
</body>
</html>
