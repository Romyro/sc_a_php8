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


function borraHijos(node){
    if (!node) return;
    while(node.hasChildNodes()){
        borraHijos(node.firstChild);
        node.removeChild(node.firstChild);
    }
} 

