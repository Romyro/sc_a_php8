function $(element) {
	var element = document.getElementById(element);
  	return element;
}

//--CREAR INSTANCIA AJAX
var patronNumero =/^(0|[1-9][0-9]*)$/;
var ajax;
var ajax2;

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

function abortarAjax(){	
	if(ajax){ajax.abort(); ajax = ""; }
	if(ajax2){ajax2.abort(); ajax2 = ""; }	
	return;
}

String.prototype.capitalizar = function() {
    return this.toLowerCase().replace(/(^|\s)([a-z])/g, function(m, p1, p2) { return p1 + p2.toUpperCase(); });
};

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/ig,"");
	s = s.replace(/\s{2,}/ig," ");	
	
	//Sacar comillas
	s = s.replace(/“/gi,'"');
	s = s.replace(/”/gi,'"');
	s = s.replace(/"/gi,'"');
	s = s.replace(/'/gi,'"');
	return s;
}

String.prototype.guionUTF8 = function(){
	var s = this.replace(/—/gi,"-");
	s = s.replace(/\s–+/gi,"-");
	s = s.replace(/ -+/gi,"-");
	s = s.replace(/-\s+/gi,"-");
	s= s.replace(/- +/gi,"-");
	s = s.replace(/-{1,}/g,"-");	
	s = s.replace(/-\s-{1,}/g,"--");	
	s = s.replace(/- -{1,}/g,"--");
	s = s.replace(/--{1,}/g,"-");
	s = s.replace(/^-+|-+$/g,"");
	s = s.replace(/-{1,}/g,"-");	
	s = s.replace(/^-+|-+$/g,"");
	s = s.replace(/^\s+|\s+$/g,"");
	s = s.replace(/-/gi," - ");
	return s;
}
function borraHijos(node){
    if (!node) return;	
    while(node.hasChildNodes()){
        borraHijos(node.firstChild);
        node.removeChild(node.firstChild);
    }
} 


function getElementsByClass(node,searchClass,tag) {
	//http://www.dustindiaz.com/getelementsbyclass
	//http://www.MondayByNoon.com                   
	var classElements = new Array();
	if(node==null){node = document; }
	if(tag==null){tag = '*'; }
	var els = node.getElementsByTagName(tag);
	var elsLen = els.length; 
	var pattern = new RegExp("(^|\\s)"+searchClass+"(\\s|$)");
	for (i=0, j=0; i<elsLen; i++){
		if(pattern.test(els[i].className)){
			classElements[j] = els[i];
			j++;
		}
	}
	return classElements;
}


function addslashes(str) {
str=str.replace(/\\/g,'\\\\');
str=str.replace(/\'/g,'\\\'');
str=str.replace(/\"/g,'\\"');
//str=str.replace(/\0/g,'\\0');
return str;
}
function stripslashes(str) {
str=str.replace(/\\'/g,'\'');
str=str.replace(/\\"/g,'"');
//str=str.replace(/\\0/g,'\0');
str=str.replace(/\\\\/g,'\\');
return str;
}
//FUNCION PARA INGRESAR SOLAMENTE NUMEROs
/*window.onload = function() {
  document.onkeyup = muestraInformacion;
  document.onkeypress = muestraInformacion;
  document.onkeydown = muestraInformacion;
}
 
function muestraInformacion(elEvento) {
  var evento = window.event || elEvento;
 
  var mensaje = "Tipo de evento: " + evento.type + "<br>" +
                "Propiedad keyCode: " + evento.keyCode + "<br>" +
                "Propiedad charCode: " + evento.charCode + "<br>" +
                "Carácter pulsado: " + String.fromCharCode(evento.charCode);
 
  alert(mensaje)
}
*/


function fechaActual(){
	var fecha=new Date();
	var aa=fecha.getYear();
	if(aa < 1000){aa+=1900; }
	var dd=fecha.getDay();
	var mm=fecha.getMonth(); mm = mm + 1;
	if(mm<10){mm="0"+mm; }
	var ddm=fecha.getDate();
	if(ddm<10){ddm="0" + ddm; } 
	var ddarray=new Array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
	var mmarray=new Array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	document.getElementById('fecha').value = ddm + "/" + mm + "/" + aa;
	return;
	//document.write(""+ddm+" de "+mmarray[mm]+" de "+aa+"");
}