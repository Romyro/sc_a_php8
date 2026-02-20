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