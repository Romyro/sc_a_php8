// JavaScript Document


function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }
	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
}



function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}



function verMenu(){
	var n = $('navbar');
	var A =  n.querySelectorAll("a");
	var i = 0;
	for(i=0; i<A.length; i++){
		var C = A[i].className.split(" ");
		if(C.indexOf("responsive") == -1){
			A[i].className += " responsive";
		}else{
			A[i].className = A[i].className.replace(/\bresponsive\b/g, "");
		}
	}
}


function esNavbar(id){
	var nb = "";
	nb += '<a id="nb_ini" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/ini.php"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>';
	nb += '<a id="nb_bol" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/bol.php">Boletines Diarios</a>';
	nb += '<a id="nb_mza" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/mza.php">Destacados de Mendoza</a>';
	nb += '<a id="nb_edi" href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/edi.php">Editoriales</a>';
	nb += '<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina">Doctrina</a>';
	nb += '<a href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Juriprudencia">Jurisprudencia</a>';
	nb += '<a href="http://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>';
	nb += '<a href="http://www.jus.mendoza.gov.ar/inicio" title="Inicio Poder Judicial"><img id="imgSalir" src="base/images/layout_icon.png">Poder Judicial</a>';
	nb += '<a href="#" class="icon" onclick="verMenu()"><i class="fas fa-align-justify"></i></a>';

	$('navbar').innerHTML = nb; 
	
	$(id).className="active"; 
	return;
}









/*
window.onload = function(){
	esNavbar(); 
	
}

window.onscroll = function(){menufijo(); };

*/
/*
function esNavbar(){
	var nb = '';
	nb+= '<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/uno.php" title="Biblioteca" id="abi"><i class="fas fa-home"></i>&nbsp; Biblioteca</a>';
	nb+= '<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/boletines2/index.php" title="Biblioteca Martín Zapata" target="_blank">VIGENTE Biblioteca</a>';
	//nb+= '<a href="http://wwwjuri.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina">Doctrina</a>';
//	nb+= '<a href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Juriprudencia">Jurisprudencia</a>';
//	nb+= '<a href="http://wwwjuri.jus.mendoza.gov.ar/organismos/fallos_judiciales/plenarios_2010/INDICE_TOMO_I.htm" title="Plenarios">Plenarios</a>';
	nb+= '<a href="http://www.jus.mendoza.gov.ar/inicio" title="Inicio Poder Judicial"><img src="base/images/layout_icon.png" width="17" height="17">&nbsp;Poder Judicial</a>';
	
	$('navbar').innerHTML = nb; 
	return;
	  
}
*/


/*

function menufijo(){

	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }
	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
}


function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}*/