// JavaScript Document
var T = ["0|Todas",
		 "ACO|Acordada",
		 "RES|Resolución de Presidencia",
		 "MPF|Ministerio Público Fiscal",
		 "MPD|Ministerio Público Defensa",
		 "GCI|Civil: Unidad de Gestión y Control",
		 "FPC|Penal: Fuero Penal Colegiado",
		 "PJJ|Penal: Juicios por Jurados",
		 "GPE|Penal: Unidad de Gestión y Control",
		 "GFA|Familia: Unidad de Gestión y Control"
		 ];

var Aco = ["bis|bis", "ter|ter", "cuar|cuar"];
var Res = ["9001|C.P. Civil Comercial y Tributario", "9040|C.P. Penal", "9099|C. Contrav.","9120|C.P. Familia"];





function opTipos(){
	borraHijos($('tipo'));
	for(var i=0; i < T.length; i++){
		var t = T[i].split("|");
		
		x = document.createElement("OPTION");
		x.setAttribute("value", t[0]);
		t = document.createTextNode(t[1]);
		x.appendChild(t);
		$("tipo").appendChild(x);
	}//for
	return;
}



function selTipo2(){
	var subn = 0;
	borraHijos($('subnum'));
	/*var x = document.createElement("OPTION");
	x.setAttribute("value", "0");
	var t = document.createTextNode(" ");
	x.appendChild(t);
 	$("subnum").appendChild(x);	*/
	
	
	if($('tipo').value=="ACO"){var Vector = Aco; subn=1; }
	if($('tipo').value=="RES"){var Vector = Res; subn=1; }	
	
	if($('tipo').value=="FPC"){var Vector = ["9040|C.P.Penal"]; subn=1; }
	if($('tipo').value=="PJJ"){var Vector = ["9106|Juicios por Jurados"]; subn=1; }
	
	if(subn==1){
		
		var x = document.createElement("OPTION");
		x.setAttribute("value", "0");
		var t = document.createTextNode("Seleccionar");
		x.appendChild(t);
		$("subnum").appendChild(x);	
		
		for(var i=0; i< Vector.length; i++){
			var v = Vector[i].split("|");
			x = document.createElement("OPTION");
			x.setAttribute("value", v[0]);
			if($('tipo').value=="ACO"){t = document.createTextNode(v[1]);}
			else{t = document.createTextNode("Ley " + v[0] + " - " + v[1]); }
			x.appendChild(t);
			$("subnum").appendChild(x);
			if(Vector.length==1){$("subnum").selectedIndex = "1"; }	
			if(Vector.length>1){$("subnum").selectedIndex = "0"; }
		}	
	}//if

	
	

		/*	
		case "MPF": break;
		case "MPD": break;
		case "GCI": break;*/
		
		
	
			
	return;
}

