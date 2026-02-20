//-- DOM

function $(element){
	var element = document.getElementById(element);
  	return element;
}

//-- AJAX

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
	if(ajax){ajax.abort(); ajax = null; }
	if(ajax2){ajax2.abort(); ajax2 = null; }	
	return;
}

//-- DOM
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

//-- 

String.prototype.capitalizar = function() {
    return this.toLowerCase().replace(/(^|\s)([a-z])/g, function(m, p1, p2) { return p1 + p2.toUpperCase(); });
};

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/ig,"");
	s = s.replace(/\s{2,}/ig," ");	
	return s;
}

function addslashes(str) {//http://javascript.about.com/library/bladdslash.htm
	str=str.replace(/\\/g,'\\\\');
	str=str.replace(/\'/g,'\\\'');
	str=str.replace(/\"/g,'\\"');
	return str;
}

function stripslashes(str) {
	str=str.replace(/\\'/g,'\'');
	str=str.replace(/\\"/g,'"');
	str=str.replace(/\\\\/g,'\\');
	return str;
}

//-- FECHA
function esHoy(){
	//Poner Fecha Automáticamente
	hoy = new Date();
	var dd = hoy.getDate();
	var mm = hoy.getMonth();
	var mm = mm + 1;	//alert(mm);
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
	var ddarray=new Array("Domingo","Lunes","Martes","Miercoles","Jueves","Viernes","Sábado");
	var mmarray=new Array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	document.getElementById('fecha').value = ddm + "/" + mm + "/" + aa;
	return;
	//document.write(""+ddm+" de "+mmarray[mm]+" de "+aa+"");
}

/*function sinAcentos(s){
	//http://know-how.com.es/reemplazar-acentos-con-javascript-gracias-forosdelweb/
	return s = s.replace(/á|é|í|ó|ú|Á|É|Í|Ó|Ú/ig,function(str,offset,s){
	  var str = str=="á"?"a":str=="é"?"e":str=="í"?"i":str=="ó"?"o":str=="ú"?"u":str=="Á"?"A":str=="É"?"E":str=="Í"?"I":str=="Ó"?"O":str=="Ú"?"U":str; return(str); })
}*/

/*
function muestraInformacion(elEvento) {
  var evento = window.event || elEvento;
 
  var mensaje = "Tipo de evento: " + evento.type + "<br>" +
                "Propiedad keyCode: " + evento.keyCode + "<br>" +
                "Propiedad charCode: " + evento.charCode + "<br>" +
                "Carácter pulsado: " + String.fromCharCode(evento.charCode);
 
  alert(mensaje)
}
/*
String.prototype.guionUTF8 = function(){
	var s = this.replace(/—/gi,"-");
	s = s.replace(/\s–+/gi,"-");
	s = s.replace(/ -+/gi,"-");
	s = s.replace(/-\s+/gi,"-");
	s= s.replace(/- +/gi,"-");
	s = s.replace(/“/gi,"\"");
	s = s.replace(/”/gi,"\"");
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
*/
/*
//FUNCIONES PARA PODER SELECCIONAR NEGRITA, SUBRAYADO E ITALICA
function instag(tag){
	var input = document.getElementById('txtVoces');
	if(tag=="e"){
		tag = 'br';
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		input.value = input.value.substr(0, start) + '' + insText + '<'+tag+'>'+ input.value.substr(end);
		input.focus();
		input.setSelectionRange(start+2+tag.length+insText.length+3+tag.length,start+2+tag.length+insText.length+3+tag.length);
		return;
	}
	if(typeof document.selection != 'undefined' && document.selection) {
		var str = document.selection.createRange().text;
		input.focus();
		var sel = document.selection.createRange();
		sel.text = "<" + tag + ">" + str + "</" +tag+ ">";
		sel.select();
		return;
	}else if(typeof input.selectionStart != 'undefined'){
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		input.value = input.value.substr(0, start) + '<'+tag+'>' + insText + '</'+tag+'>'+ input.value.substr(end);
		input.focus();
		input.setSelectionRange(start+2+tag.length+insText.length+3+tag.length,start+2+tag.length+insText.length+3+tag.length);
		return;
	}else{
		input.value+=' <'+tag+'>Reemplace este texto</'+tag+'>';
		return;
	}
}
*/
/*
function inslink(){
	var input = document.form1.contenido;
	if(typeof document.selection != 'undefined' && document.selection) {
		var str = document.selection.createRange().text;
		input.focus();
		var my_link = prompt("Enter URL:","http://");
		if (my_link != null) {
			if(str.length==0){
				str=my_link;
			}
			var sel = document.selection.createRange();
			sel.text = "[a href=\"" + my_link + "\"]" + str + "[/a]";
			sel.select();
		}
		return;
	}else if(typeof input.selectionStart != 'undefined'){
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		var my_link = prompt("Enter URL:","http://");
		if (my_link != null) {
			if(insText.length==0){
				insText=my_link;
			}
		input.value = input.value.substr(0, start) +"[a href=\"" + my_link +"\"]" + insText + "[/a]"+ input.value.substr(end);
		input.focus();
		input.setSelectionRange(start+11+my_link.length+insText.length+4,start+11+my_link.length+insText.length+4);
		}
		return;
	}else{
		var my_link = prompt("Ingresar URL:","http://");
		var my_text = prompt("Ingresar el texto del link:","");
		input.value+=" [a href=\"" + my_link + "\"]" + my_text + "[/a]";
		return;
	}
}
*/