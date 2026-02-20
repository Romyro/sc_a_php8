// JavaScript Document


function menuH(actual){
	var M = ["Inicio","Carga","Consulta","Pautas"];
	var i = 0;
//	var lista = document.createElement("UL");

	for(i=0; i<M.length; i++){
//		var lis = document.createElement("LI");
		var enlace = document.createElement("A");
		enlace.title = M[i];
		enlace.href = M[i].toLowerCase() + ".php";
		if(M[i].toLowerCase()==actual.toLowerCase()){
			var att = document.createAttribute("class"); 
			att.value = "activo"; 
			enlace.setAttributeNode(att);   
		}
		var texto = document.createTextNode(M[i]);
		enlace.appendChild(texto);		
//		lis.appendChild(enlace);
//		lista.appendChild(lis);		
		$('menuh').appendChild(enlace);
	}//for
	
	
	//$('menuh').appendChild(lista);
	return;
	
}


	
function sonAa(){	
	var hoy = new Date();
	var aa = hoy.getYear(); 	
	if(aa < 2000){aa += 1900;}
	var a_ini = aa - 6;
	var i = a_ini;
	
	var lista = document.createElement("UL");
	var lis = document.createElement("LI");
	var enlace = document.createElement("A");
	var texto = document.createTextNode("Fallos Cargados: ");
	enlace.style.fontWeight = "bold";
	enlace.appendChild(texto);	
	//$('menuLista').appendChild(enlace);
	lis.appendChild(enlace);
	lista.appendChild(lis);	
	
	for(i=a_ini; i<aa+1 ;i++){
		var lis = document.createElement("LI");		
		var enlace = document.createElement("A");
		enlace.title = i;
		enlace.id = "aa" + i;
		var texto = document.createTextNode(i);
		enlace.appendChild(texto);	
				
		//EVENTO
		if(enlace.addEventListener){enlace.addEventListener("click",myFunction); } // For all major browsers, except IE 8 and earlier 			
		else if(enlace.attachEvent){enlace.attachEvent("onclick", myFunction); }   // For IE 8 and earlier versions
        //FIN EVENTO
		lis.appendChild(enlace);
		lista.appendChild(lis);		
		//$('menuLista').appendChild(enlace);
	}//for
	
	var lis = document.createElement("LI");
	lis.style.float = "right";
	var enlace = document.createElement("A");
	var texto = document.createTextNode("X");
	enlace.appendChild(texto);
	enlace.setAttribute("id", "closeLista");
	enlace.style.display = "block";
	enlace.style.color = "red";
	enlace.style.fontWeight = "bold";
	//EVENTO
	if(enlace.addEventListener){enlace.addEventListener("click",cierraLista); } // For all major browsers, except IE 8 and earlier 			
	else if(enlace.attachEvent){enlace.attachEvent("onclick", cierraLista); }   // For IE 8 and earlier versions
        //FIN EVENTO
	
	
	lis.appendChild(enlace);
	lista.appendChild(lis);	
	$('menuLista').appendChild(lista);
	//$('menuLista').appendChild(enlace);
	return;
	
	
}

function myFunction(event){
	var evento = window.event || event; 
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;	
	manejaLista(id);
	var aa = id.substr(2, 4);
	//alert(s);
	buscaFS('',aa,'','',s,'','','','','listado'); 	
}

