//--CREAR INSTANCIA AJAX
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

function $(element) {
	var element = document.getElementById(element);
  	return element;
}

String.prototype.capitalizar = function() {
    return this.toLowerCase().replace(/(^|\s)([a-z])/g, function(m, p1, p2) { return p1 + p2.toUpperCase(); });
};



function sinAcentos(cadena){
	//http://know-how.com.es/reemplazar-acentos-con-javascript-gracias-forosdelweb/
	/*return s = s.replace(/?|?|?|?|?|?|?|?|?|?/ig,function(str,offset,s){
	  var str = str=="?"?"a":str=="?"?"e":str=="?"?"i":str=="?"?"o":str=="?"?"u":str=="?"?"A":str=="?"?"E":str=="?"?"I":str=="?"?"O":str=="?"?"U":str; return(str); })*/
	/*cadena = cadena.replace(/?/gi,"a");
	cadena = cadena.replace(/?/gi,"e");
	cadena = cadena.replace(/?/gi,"i");
	cadena = cadena.replace(/?/gi,"o");
	cadena = cadena.replace(/?/gi,"u");
	
	cadena = cadena.replace(/?/gi,"A");
	cadena = cadena.replace(/?/gi,"E");
	cadena = cadena.replace(/?/gi,"I");
	cadena = cadena.replace(/?/gi,"O");
	cadena = cadena.replace(/?/gi,"U");*/
	cadena = cadena.replace(/u00D3/ig,"O");
	return cadena;	
}

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/ig,"");
	s = s.replace(/\n/ig,"");
	s = s.replace(/\s{2,}/ig," ");	
	
	//Sacar comillas
	//s = s.replace(/?/gi,'"');
	//s = s.replace(/?/gi,'"');
	//s = s.replace(/"/gi,'"');
	//s = s.replace(/'/gi,'"');
	return s;
}

//function signos(s){
	
String.prototype.signos = function(){
	//comillas
	var s = this;
	//var c = /(\u2018|\u2019|\u201A|\u201B|\u201C|\u201D|\u201E|\u201F|\u2032|\u2033|\u2034|\u2035|\u2036|\u2037)/g;
	var c = /(\u2018|\u2019|\u201A|\u201B|\u201C|\u201D|\u201E|\u201F|\u2032|\u2033|\u2034|\u2035|\u2036|\u2037)/g;
	s = s.replace(c,'"');
	var cc = /(\u02B9|\u02BA|\u02BB|\u02BC|\u02BD|\u02BE|\u02BF)/g;
	s = s.replace(cc,'"');
	//lineas -
	var l = /(\u2010|\u2011|\u2012|\u2013|\u2014|\u2015)/g;
	s = s.replace(l,'-');
	s = s.replace(/-{1,}/g,"-");	
	s = s.replace(/-\s-{1,}/g,"--");	
	s = s.replace(/- -{1,}/g,"--");
	s = s.replace(/--{1,}/g,"-");
	// &hellip; tres punto ...
	s = s.replace(/\u2026/g,'...')
	//VACIAR href de links
	//s = s.replace(/href=\"(.*)\"/g,'href=""');
	return s;
}

String.prototype.guionUTF8 = function(){
	/*var s = this.replace(/?/gi,"-");
	s = s.replace(/\s?+/gi,"-");
	s = s.replace(/ -+/gi,"-");
	s = s.replace(/-\s+/gi,"-");
	s = s.replace(/- +/gi,"-");
	s = s.replace(/?/gi,"\"");
	s = s.replace(/?/gi,"\"");
	s = s.replace(/-{1,}/g,"-");	
	s = s.replace(/-\s-{1,}/g,"--");	
	s = s.replace(/- -{1,}/g,"--");
	s = s.replace(/--{1,}/g,"-");
	s = s.replace(/^-+|-+$/g,"");
	s = s.replace(/-{1,}/g,"-");	
	s = s.replace(/^-+|-+$/g,"");
	s = s.replace(/^\s+|\s+$/g,"");
	s = s.replace(/-/gi," - ");
	return s;*/
}



String.prototype.capitalize = function(){//http://www.forgottenprojects.com/capitalize-string-en-javascript/
    return this.replace(/\w+/g, function(a){
        return a.charAt(0).toUpperCase() + a.slice(1).toLowerCase();
    });
};

function borraHijos(node){	
    if (!node) return;
	node.innerHMTL = '';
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



String.prototype.comillas = function(){
	//comillas
	var s = this;
	//var c = /(\u2018|\u2019|\u201A|\u201B|\u201C|\u201D|\u201E|\u201F|\u2032|\u2033|\u2034|\u2035|\u2036|\u2037)/g;
	var c = /(\u2018|\u2019|\u201A|\u201B|\u201C|\u201D|\u201E|\u201F|\u2032|\u2033|\u2034|\u2035|\u2036|\u2037)/g;
	s = s.replace(c,'"');
	var cc = /(\u02B9|\u02BA|\u02BB|\u02BC|\u02BD|\u02BE|\u02BF)/g;
	s = s.replace(cc,'"');
	//lineas -
	var l = /(\u2010|\u2011|\u2012|\u2013|\u2014|\u2015)/g;
	s = s.replace(l,'-');
	s = s.replace(/-{1,}/g,"-");	
	s = s.replace(/-\s-{1,}/g,"--");	
	s = s.replace(/- -{1,}/g,"--");
	s = s.replace(/--{1,}/g,"-");
	// &hellip; tres punto ...
	s = s.replace(/\u2026/g,'...')
	//VACIAR href de links
	//s = s.replace(/href=\"(.*)\"/g,'href=""');
	return s;
		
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
                "Car?cter pulsado: " + String.fromCharCode(evento.charCode);
 
  alert(mensaje)
}
*/
function esHoy(){
	//Poner Fecha Autom?ticamente
	hoy = new Date();
	var dd = hoy.getDate();
	var mm = hoy.getMonth();
	var mm = mm + 1;
	//alert(mm);
	var aa = hoy.getYear();
	if(aa < 2000){aa += 1900;}
	
	if(dd<10){dd="0"+dd;}
	if(mm<10){mm="0"+mm;}	
	var fe= dd + "/" + mm + "/" + aa;	
	return fe;
}

function fechaActual(){
	var fecha=new Date();
	var aa=fecha.getYear();
	if(aa < 1000){aa+=1900; }
	var dd=fecha.getDay();
	var mm=fecha.getMonth(); mm = mm + 1;
	if(mm<10){mm="0"+mm; }
	var ddm=fecha.getDate();
	if(ddm<10){ddm="0" + ddm; } 
	var ddarray=new Array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","S?bado");
	var mmarray=new Array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	document.getElementById('fecha').value = ddm + "/" + mm + "/" + aa;
	return;
	//document.write(""+ddm+" de "+mmarray[mm]+" de "+aa+"");
}
