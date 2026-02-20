
//--CREAR INSTANCIA AJAX
var patronNumero =/^(0|[1-9][0-9]*)$/;
function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}


function $(element) {
  if (element!=""){element = document.getElementById(element);}
  return element;
}

function borraHijosRecursiva(node){
    if (!node) return;
    while(node.hasChildNodes()){
        borraHijosRecursiva(node.firstChild);
        node.removeChild(node.firstChild);
    }
} 

function borrarNodo(nodo){	
// Obtenemos el padre de dicho elemento on la propiedad “parentNode”
	var padre = nodo.parentNode;
	// Eliminamos el hijo (el) del elemento padre
	padre.removeChild(nodo);
}


String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/g,"");
	s = s.replace(/\s{1,}/g," ");	
	return s;
}

// --- EVENTOS
/*function soloNumeros(elEvento){
	var evento = window.event || elEvento;
	var key = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + key);	
	//var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
	//alert(origen.id);
	//var tipo = origen.nodeType; alert("Tipo: " + tipo);
	//var valor = origen.nodeValue; alert("Valor: " + valor);
	//var nombre = origen.nodeName; alert("Nombre: " + nombre);
	//var ide = origen.id; alert("Id: " +ide);
	//var dato = origen.value; alert("dato: " + dato);	
	return (key <= 13 || (key >= 48 && key <= 57) || (key >= 96 && key <= 105) );
}
*/
	





/*
//********MENU****************/////
/*function menu(){
	var menu = '<div class="buttons">';
	menu+= '<a href="falloDatos.php">Cargar</a>';
	menu+= '<a href="falloBuscar.php">Buscar</a>';
	menu+= '<a href="#">Consultar</a>';
	menu+= '<a href="../index.php">Salir</a>';
	menu+= '</div>';
	document.getElementById('izquierda').innerHTML = menu;
}
/*
//solo números
var nav4 = window.Event ? true : false;
function acceptNum(evt){	
	// NOTE: Backspace = 8, Enter = 13, '0' = 48, '9' = 57	
	var key = nav4 ? evt.which : evt.keyCode;	
	if(!(key <= 13 || (key >= 48 && key <= 57))){
		alert("Ingresar sólo números.\n");
	}
	   return (key <= 13 || (key >= 48 && key <= 57));
}

function completaCeros(c,n){//c=cadena; n=longitud final
	//alert(c);
	var long = c.length;
	var t = n-long;
	var i=0;
	//alert(i);
	if(long==n){return c;}
	else{
		var agrega = "";
		for(i;i<t;i++){agrega+="0";}		
		c = agrega + c;
		return c;
	}	
}


String.prototype.guion = function(){
	var s = this
	s = s.replace(/^-+|-+$/g,"");
	s = s.replace(/-{1,}/g," - ");	
	s = s.replace(/\s{1,}/g," ");
	return s;
}

String.prototype.sinAcentos = function(){
	var cadena = this;
	cadena = cadena.replace(/[á|Á]/g,"a");
	cadena = cadena.replace(/[é|É]/g,"e");
	cadena = cadena.replace(/[í|Í]/g,"i");
	cadena = cadena.replace(/[ó|Ó]/g,"o");
	cadena = cadena.replace(/[ú|Ú]/g,"u");
	return cadena;
}
/**** MASCARA PARA FECHA ***/
/*Función en Javascript para la inserción de fechas
Función para la introducción de fechas con formato dd/mm/aaaa.
29/4/05 - La siguiente es una funcion que realice para hacer mas facil la escritura de campos fecha con formatos de dd/mm/aaaa y una pequeña validacion, tambien les mando una pequeña funcion para saber si un valor es numerico:
1 debemos terner un formulario html con un campo con la siguiente forma:
<input name="fecha" type="text" size="10" maxlength="10" onKeyUp = "this.value=formateafecha(this.value);">
Aqui se puede observar que hacemos un llamado a la funcion: formateafecha
2- en el mismo html colocamos los javascript con las funciones o lo ponemos aparte en un archivo.js hacien donde deberiamos hacerle un llamado.
*/
/*
function IsNumeric(valor)
{
var log=valor.length; var sw="S";
for (x=0; x<log; x++)
{ v1=valor.substr(x,1);
v2 = parseInt(v1);
//Compruebo si es un valor numérico
if (isNaN(v2)) { sw= "N";}
}
if (sw=="S") {return true;} else {return false; }
}

var primerslap=false;
var segundoslap=false;

function formateafecha(fecha)
{
var long = fecha.length;
var dia;
var mes;
var ano;

if ((long>=2) && (primerslap==false)) { dia=fecha.substr(0,2);
if ((IsNumeric(dia)==true) && (dia<=31) && (dia!="00")) { fecha=fecha.substr(0,2)+"/"+fecha.substr(3,7); primerslap=true; }
else { fecha=""; primerslap=false;}
}
else
{ dia=fecha.substr(0,1);
if (IsNumeric(dia)==false)
{fecha="";}
if ((long<=2) && (primerslap=true)) {fecha=fecha.substr(0,1); primerslap=false; }
}
if ((long>=5) && (segundoslap==false))
{ mes=fecha.substr(3,2);
if ((IsNumeric(mes)==true) &&(mes<=12) && (mes!="00")) { fecha=fecha.substr(0,5)+"/"+fecha.substr(6,4); segundoslap=true; }
else { fecha=fecha.substr(0,3);; segundoslap=false;}
}
else { if ((long<=5) && (segundoslap=true)) { fecha=fecha.substr(0,4); segundoslap=false; } }
if (long>=7)
{ ano=fecha.substr(6,4);
if (IsNumeric(ano)==false) { fecha=fecha.substr(0,6); }
else { if (long==10){ if ((ano==0) || (ano<1900) || (ano>2100)) { fecha=fecha.substr(0,6); } } }
}

if (long>=10)
{
fecha=fecha.substr(0,10);
dia=fecha.substr(0,2);
mes=fecha.substr(3,2);
ano=fecha.substr(6,4);
// Año no viciesto y es febrero y el dia es mayor a 28
if ( (ano%4 != 0) && (mes ==02) && (dia > 28) ) { fecha=fecha.substr(0,2)+"/"; }
}
return (fecha);
} 
/**** FIN MASCARA FECHA ***/

/*
UTF8 = {
	encode: function(s){
		for(var c, i = -1, l = (s = s.split("")).length, o = String.fromCharCode; ++i < l;
			s[i] = (c = s[i].charCodeAt(0)) >= 127 ? o(0xc0 | (c >>> 6)) + o(0x80 | (c & 0x3f)) : s[i]
		);
		return s.join("");
	},
	decode: function(s){
		for(var a, b, i = -1, l = (s = s.split("")).length, o = String.fromCharCode, c = "charCodeAt"; ++i < l;
			((a = s[i][c](0)) & 0x80) &&
			(s[i] = (a & 0xfc) == 0xc0 && ((b = s[i + 1][c](0)) & 0xc0) == 0x80 ?
			o(((a & 0x03) << 6) + (b & 0x3f)) : o(128), s[++i] = "")
		);
		return s.join("");
	}
};


UTF8.encode(s: String): String
    		Converts from ANSI to UTF-8
			s - string to be converted
	
UTF8.decode(s: String): String
    		Converts from UTF-8 to ANSI
			s - string to be converted
			
EJEMPLO
var s = "aáéíóúe";
document.write(
    ('UTF8.encode("' + s + '") = ').bold(), UTF8.encode(s), "<br />",
    ('UTF8.decode(UTF8.encode("' + s + '"))) = ').bold(), UTF8.decode(UTF8.encode(s))
);
*/