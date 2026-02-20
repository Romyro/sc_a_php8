// MENU 
function armarM(p){
	//var p = 0;
	var E = new Array("Síntesis","Jurispru.<br>Mendoza","Doctrina<br>Mendoza","Listas<br>Mendoza", "Infojus", "Infoleg", "Laboral");
	var lE = 0;
	lE = E.length;
	var W = new Array('www.jus.mendoza.gov.ar/curso/','www.jus.mendoza.gov.ar/curso/jurismza.php','www.jus.mendoza.gov.ar/curso/doctrina.php','www.jus.mendoza.gov.ar/curso/listas.php', 'www.jus.mendoza.gov.ar/curso/infojus.php', 'www.jus.mendoza.gov.ar/curso/infoleg.php', 'www.jus.mendoza.gov.ar/curso/laboral.php');
	var lW = 0;
	lW = W.length;
//	alert(lE); 	alert(lW);
	if(lE!=lW){alert("\nERROR"); return; }
	
	for(i=0;i<lE;i++){
		var w = W[i];
		if(w!="#"){w = "http://" + w; }
		
		//nuevo elemento a
		var a = document.createElement("a");
		a.setAttribute('href', w);
		a.setAttribute('target', '_self');		
		a.innerHTML = E[i]; //agrego nombre
		//a.appendChild(document.createTextNode(E[i])); //si va <br> no es TextNode
		if (i==p){a.setAttribute('class', 'current');	}
		//nuevo elemento li
		var li = document.createElement("li");		
		if(i==(lE-1)){li.setAttribute('class', 'last');	}
		li.appendChild(a); //agrego enlace
		var ul = document.getElementById('esMenu');
		ul.appendChild(li);
	}
	return;
	
}
	
function menuPpal(){
	
	var Menu = new Array("INSTITUCIONAL_http://jusmendoza.gob.ar/",
					  "DEPENDENCIAS_1",
					  "FUEROS_1",
					  "INFORMACION_1",
					  "PROFESIONALES_1",
					  "LINKS DE INTERES_1",
					  "DATOS ABIERTOS_1",
					  "INTRANET_1"			  
					  );
	
	var DEPENDENCIAS = new Array("Oficinas Administrativas|http://supremacorte.jusmendoza.gob.ar/",
								 "Registros Públicos y Archivo Judicial|http://jusmendoza.gob.ar/direccion-de-registros-publicos-y-archivo-judicial/",
								 "Consejo de la Magistratura|http://consejomagistratura.jusmendoza.gob.ar/",
								 "Junta Electoral|#",
								 "Jury de Enjuiciamiento|#"
							     );
								 
 	var FUEROS = new Array("Civil|#");
								 
								 
	var i = 0;
	var j = 0;							 
								 
	for(i=0; i < 3; i++){
		var M = Menu[i].split("_");
		if(isNaN(M[1])){
			//nuevo elemento a
			var a = document.createElement("a");
			a.setAttribute('href', M[1]);
			a.setAttribute('target', '_self');		
			a.innerHTML = M[0]; //agrego nombre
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
			//button.addEventListener ("click", function(){esSubmenu(this)});
			div.appendChild(button);			
			
			div2 = document.createElement("div");
			//div2.setAttribute('id',"div_"+sub_id),
			div2.setAttribute('class','dropdown-content');
			
						
			//button.onclick = function(){$(id).classList.toggle("show"); }
				
			
			//return;
			
			
			
			
			var S = new Array(); // S=submenu
			switch(M[0]){
				case "DEPENDENCIAS": S = DEPENDENCIAS; break;
				case "FUEROS": S = FUEROS; break;
				default: var S = new Array(); break;
			}
			
			
			
			for(j=0; j < S.length; j++){
				//alert(S[j]); //return;
				var Sub = S[j].split("|");
				var a2 = document.createElement("a");
				a2.setAttribute('href', Sub[1]);
				
				var t2 = document.createTextNode(Sub[0]); 
				a2.appendChild(t2); //agrego nombre
				//a2.innerHTML = Sub[0]; 
				div2.appendChild(a2);
			} // for j
			div.appendChild(div2);	
			
			
			
			
			/**/
			
			
			$('esTopnav').appendChild(div);
			//return;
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
	//<a href="javascript:void(0);" class="icon" onclick="menuResponsive()"><i class="fas fa-bars"></i></a>
}



/*
	
	
	
	
	var m = "";
	m = ul>
                <li><a target="_self" href="http://www.jus.mendoza.gov.ar/curso/">S&iacute;ntesis</a></li>
                <li><a class="current" target="_self" href="#">Jurispru.<br>Mendoza</a></li>
				<li><a target="_self" href="http://www.jus.mendoza.gov.ar/curso/doctrina.php">Doctrina<br>Mendoza</a></li>
				<li><a target="_self" href="#">Listas<br>Mendoza</a></li>
              	<li><a target="_self" href="#">Infojus</a></li>
				<li><a target="_self" href="http://www.jus.mendoza.gov.ar/curso/infoleg.php">Infoleg</a></li>
                <li class="last"><a target="_self" href="#">Laboral</a></li>
            </ul>
*/