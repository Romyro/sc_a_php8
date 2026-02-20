// MENU 
var Menu = new Array(
	"INSTITUCIONAL_http://jusmendoza.gob.ar/",
	"DEPENDENCIAS_1",
	"FUEROS_1",
	"INFORMACION_1",
	"PROFESIONALES_1",
	"LINKS DE INTERES_http://jusmendoza.gob.ar/linksdeinteres/",
	"DATOS ABIERTOS_http://jusmendoza.gob.ar/portal-datos-abiertos/",
	"INTRANET_http://www.jus.mendoza.gov.ar/inicio?p_p_state=maximized&p_p_mode=view&saveLastPath=false&_58_struts_action=%2Flogin%2Flogin&p_p_id=58&p_p_lifecycle=0&_58_redirect=%2Fusuario"			  
);
	
var DEPENDENCIAS = new Array(
	"Oficinas Administrativas|http://supremacorte.jusmendoza.gob.ar/",
	"Registros P&uacute;blicos y Archivo Judicial|http://jusmendoza.gob.ar/direccion-de-registros-publicos-y-archivo-judicial/",
	"Consejo de la Magistratura|http://consejomagistratura.jusmendoza.gob.ar/",
	"Junta Electoral|#",
	"Jury de Enjuiciamiento|#"
);
								 
var FUEROS = new Array("Civil|#",
	"Concursal|#",
	"Contravencional y de Paz|#",
	"Familia|#",
	"Laboral|http://jusmendoza.gob.ar/fuero-laboral-%c2%b7-inicio-micrositio/",
	"Paz|#",
	"Penal Colegiado|http://jusmendoza.gob.ar/fuero-penal-inicio/",
	"Penal Juvenil|#",
	"Tributario|#"
);	




function menuPpal(){								 
	var i = 0;
	var j = 0;							 
								 
	for(i=0; i < Menu.length; i++){
		var M = Menu[i].split("_");
		if(isNaN(M[1])){
			var a = document.createElement("a");
			a.setAttribute('href', M[1]);
			a.setAttribute('target', '_self');	
			var t = document.createTextNode(M[0]); 	
			a.appendChild(t); //agrego nombre
			$('esTopnav').appendChild(a);
		}else{	
			var div = document.createElement("div");
			div.setAttribute('class','dropdown');	
			//var sub_id = "";
			//sub_id = M[0].toLowerCase(); //alert(sub_id);
			var button = document.createElement("button");
			button.setAttribute('class','dropbtn');
			//button.setAttribute('id',sub_id);
			var t = document.createTextNode(M[0]); 
			button.appendChild(t);
			div.appendChild(button);			
			
			div2 = document.createElement("div");
			//div2.setAttribute('id',"div_"+sub_id),
			div2.setAttribute('class','dropdown-content');
			
			var S = new Array(); // S=submenu
			switch(M[0]){
				case "DEPENDENCIAS": S = DEPENDENCIAS; break;
				case "FUEROS": S = FUEROS; break;
				default: var S = new Array(); break;
			}
			
			for(j=0; j < S.length; j++){
				var Sub = S[j].split("|");
				var a2 = document.createElement("a");
				a2.setAttribute('href', Sub[1]);
				var t2 = document.createTextNode(Sub[0]);
				//a2.innerHTML = Sub[0]; //agrego nombre
				a2.appendChild(t2);
				div2.appendChild(a2);
			} // for j
			
			div.appendChild(div2);	
						
			$('esTopnav').appendChild(div);
		}
	} // for i
	var a = document.createElement("a");
	a.setAttribute('href','javascript:void(0)');
	a.setAttribute('class','icon');
	a.onclick = function(){menuResponsive();}
	var ii = document.createElement("i");
	ii.setAttribute('class','fas fa-bars');
	a.appendChild(ii);
	$('esTopnav').appendChild(a);
	return;
}

function menuResponsive(){
	var x = document.getElementById("esTopnav");
  	if(x.className === "topnav") {x.className += " responsive"; } 
	else{x.className = "topnav"; }
}