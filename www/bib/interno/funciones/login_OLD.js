var iniWeb = 'http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php';
var valido = false;

function validarUser(){
	var uname = $('uname').value;
	var psw = $('psw').value;
	//alert("si"); return;
	verificarCookie();
	if(uname != "" && psw != ""){
		var parametros = "funcion=login";			
		parametros+= "&uname=" + encodeURIComponent(uname);
		parametros+= "&psw=" + encodeURIComponent(psw);		
		
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = '/bib/interno/funciones/login.php';
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				$('id01').style.display='none';
				var resp = ajax.responseText; //alert(resp);
				var r = resp.split("#"); 
				if(r[0] == 1){
					valido = true;					
					$('id01').style.display='none';
					 existeBiblioteca(r[1]);
					 armarMenuH();
				}else{
					valido = false;
					alert(r[1]);
				}// r[0] == 1
				
				return;
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");} 
			
	} // (uname != "" && psw != "")
}



function invalidarUser(){
	var parametros = "funcion=logout";	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
	  ajax.abort();	  
	  //var url = "funciones/login.php";
	  var url = '/bib/interno/funciones/login.php'; 
	  ajax.open("POST",url,true); 
	  ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; 
				verificarCookie();
				window.location.assign(iniWeb);
			}//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//else{alert("No se pudo crear la instancia");} 		
}


function existeBiblioteca(uname){
	
	if($('id01')){$('id01').style.display = "none"; }
	 
	
	if($('lUser').lastChild.nodeValue == "Acceder"){
		$('lUser').removeChild($('lUser').lastChild);
	}

	var t = document.createTextNode(uname);
	$('lUser').appendChild(t);	
	var A = document.createElement("A");
	A.setAttribute("href", "#");
	var T = document.createTextNode("Salir");
	A.appendChild(T);
	A.onclick = function(){invalidarUser(); }
	$('elUser').appendChild(A);
	$('lUser').onclick = function(){esVerUser(); }
	
}


function noExisteBiblioteca(){//window.location.assign(iniWeb);
	if($('id01')){$('id01').style.display = "block"; }
	var t = document.createTextNode("Acceder");
	$('lUser').appendChild(t);
	$('lUser').onclick = function(){window.location.assign(iniWeb); }
}


function esVerUser(){
	var c = $('elUser').className;
	var C = c.split(" ");
	var ver = 0;
	var i = 0;
	for(i = 0; i< C.length; i++){
		if(C[i]=="show"){ver = 1; }
	} // for
	if(ver == 0){$('elUser').className += " show";  }
	if(ver == 1){
		$('elUser').className = $('elUser').className.replace(/\sshow/g, ""); 
	}// For IE9 and earlier}
}


function verificarCookie() {
  var b = leerCookie("_busquedas");  
  if(b != ""){document.cookie = "_busquedas=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";}
  
  
}


function leerCookie(cname) {
  var name = cname + "=";
  var ca = document.cookie.split(';');
  for(var i = 0; i < ca.length; i++) {
    var c = ca[i];
    while (c.charAt(0) == ' ') {
      c = c.substring(1);
    }
    if (c.indexOf(name) == 0) {
      return c.substring(name.length, c.length);
    }
  }
  return "";
}
