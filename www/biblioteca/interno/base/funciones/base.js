// JavaScript Docu
var acceso;
window.onload = function(){
	esNavbar(); 
	//esFormulario(); // login.js
	verUsuario(); 
}

window.onscroll = function(){menufijo(); };
function esNavbar(){ // id|href|title|target|texto 
	// Botones básicos del menú horizontal para todos los usuarios
	var M = ["abi|http://www2.jus.mendoza.gov.ar/biblioteca/interno/index.php|Biblioteca||  Biblioteca",
	"|http://www.jus.mendoza.gov.ar/inicio|Inicio Poder Judicial|| Poder Judicial",
	"esUsuario|#|Usuario||Entrar"
	];  
	// Resto de los botones según permisos de los usuarios
	var S = ["esAco|http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php|Acordadas|ifrm|Acordadas",
	"esBol|http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletin.php|Boletin||Boletines",
	"esJur|http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/enlaces/index.php|Jurisprudencia|_blank|Enlaces"]
	
	var i =0;
	for(i=0; i<M.length; i++){
		var boton = armarBoton(M[i]);
		if(i==0){
			var ii = document.createElement("i"); 
			ii.classList.add("fas", "fa-home");
			boton.insertBefore(ii,boton.childNodes[0]);
		};		
		if(i==1){
			var img = document.createElement("img");
			img.setAttribute('src','base/images/layout_icon.png');
			img.setAttribute('width','17');
			img.setAttribute('height','17');
			boton.insertBefore(img,boton.childNodes[0]);
		}
		$('navbar').appendChild(boton);		
	}//for
	
	
	if(acceso){
		if(acceso=="ALL"){
			for(i=0; i < S.length; i++){
				var boton = armarBoton(S[i]);
				var aux = $('navbar').childNodes.length;
				$('navbar').insertBefore(boton,$('navbar').childNodes[aux-2]);
			}
		}else{
			Ac = acceso.split("|");
			for(i=0; i<Ac.length; i++){
				if(Ac[i]=="ACO"){var boton = armarBoton(S[0]);}
				if(Ac[i]=="BOL"){var boton = armarBoton(S[1]);}
				var aux = $('navbar').childNodes.length;
				$('navbar').insertBefore(boton,$('navbar').childNodes[aux-2]);
			}
		}
	} // acceso
	return;
}


function armarBoton(d){
	var D = d.split("|"); 
	var A = document.createElement("A"); 
	if(D[0]!=""){A.setAttribute('id',D[0]); }
	if(D[1]!=""){A.setAttribute('href',D[1]); }
	if(D[2]!=""){A.setAttribute('title',D[2]); }
	if(D[3]!=""){A.setAttribute('target',D[3]); }
	if(D[4]!=""){var t = document.createTextNode(D[4]); }
	A.appendChild(t);
	return A;
	
}

function entrar(){
/*	if($('id01')){
		$('id01').style.display='block';
		$('uname').focus();
	}
	return;*/
}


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

function salirLo(){ //botón cancelar en el cuadro loguin
	/*var A = $('menuh').getElementsByTagName('A');
	//alert(A.length);
	var i=0;
	for(i=0; i<A.length - 1; i++){
		//if(A[i].id!="aCons"){A[i].setAttribute("onclick",""); }
	}
	
	document.getElementById('id01').style.display='none';
	$('usuario').innerHTML = "Permiso solo para consultar";
	return;
	//$('f1').action = "error.php";
	//$('f1').submit();*/

}