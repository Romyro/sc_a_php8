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

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/g,"");
	s = s.replace(/\s{1,}/g," ");	
	return s;
}

String.prototype.comillas = function(){
	//comillas
	var c = /(\u201C|\u2018|\u201D|\u2019|\u201E|\u201F)/g;
	var s = this.replace(c,'"');
	//lineas -
	var l = /(\u2010|\u2011|\u2012|\u2013|\u2014|\u2015)/g;
	s = s.replace(l,'-');
	// &hellip; tres punto ...
	s = s.replace(/\u2026/g,'...')
	//VACIAR href de links
	//s = s.replace(/href=\"(.*)\"/g,'href=""');
	return s;
}

function borraHijos(node){
    if (!node) return;
    while(node.hasChildNodes()){
        borraHijos(node.firstChild);
        node.removeChild(node.firstChild);
    }
} 

