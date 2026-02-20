// JavaScript Document


function menufijo() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
  }
}


function crearMenuD(){
var d = '<a href="#arriba"><img vspace="1" border="0" src="images/subir.gif"></a><br>';
	d+='<a href="#abajo"><img vspace="1" border="0" src="images/bajar.gif"></a><br>';
	$('menuD').innerHTML = d;
	return;
}


function menuBib(){
	var Subs = ["Biblioteca|Inicio|#", 
				"Boletines|Boletines Diarios", 
				"Doctrina Laboral|Doctrina|consultas.php", 
				"Préstamos|Gestión Interna|prestamos.php", 
				"Devoluciones|Gestión Interna|devoluciones.php", 
				"Más|"];
	
	for(var i=0; i<Subs.length; i++){
		var e = Subs[i].split("|");
		var A = document.createElement("A");
		A.title = e[1];
		A.href = e[2];
		if(i==0){
			var I = document.createElement("I");
			I.className = "fas fa-home";
			A.appendChild(I);
			var tt = document.createTextNode(" ");
			A.appendChild(tt);
		}
		var t = document.createTextNode(e[0]);
		A.appendChild(t);
		$('navbar').appendChild(A);
	}//for
	
}