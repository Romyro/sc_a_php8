//--CREAR INSTANCIA AJAX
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
	var s = this.replace(/^\s+|\s+$/g, ''); 
	s = s.replace(/\s+/g,' ');
	return s;
}

String.prototype.guion = function(){
	var s = this
	s = s.replace(/^-+|-+$/g,"");
	s = s.replace(/-{1,}/g," - ");	
	s = s.replace(/\s{1,}/g," ");
	return s;
}


function removeChildrenRecursively(node){
    if (!node) return;
    while(node.hasChildNodes()){
        removeChildrenRecursively(node.firstChild);
        node.removeChild(node.firstChild);
    }
} 


// --- EVENTOS
function soloNumeros(elEvento){
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode; //alert("la tecla pulsada es: " + tecla);	
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
	//var tipo = origen.nodeType; alert("Tipo: " + tipo);
	//var valor = origen.nodeValue; alert("Valor: " + valor);
	//var nombre = origen.nodeName; alert("Nombre: " + nombre);
	//var ide = origen.id; alert("Id: " +ide);
	var dato = origen.value; //alert("dato: " + dato);	
	if(tecla==13 && dato!=""){		
		var divCarVer = document.getElementById('divCar').style.display;
		if(divCarVer=="none"){document.getElementById('botonF').focus();			
		}else{
			if(divCarVer=="block"){document.getElementById('caratula').focus(); return;}
		}
	}else{return (tecla <= 13 || (tecla >= 48 && tecla <= 57));	}
}
