var iniWeb = 'http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php';
//var valido = false;
function validarUser(){
	var uname = $('uname').value;
	var psw = $('psw').value;
	//alert("si"); return;
	//verificarCookie();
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
				window.location.assign(iniWeb);
				//existeUsuario(resp.trim());
				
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
				//verificarCookie();
				window.location.assign(iniWeb);
			}//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//else{alert("No se pudo crear la instancia");} 		
}


function existeUsuario(uname){
	//alert(uname);
	//alert(iniWeb);
	$('lUser').removeChild($('lUser').lastChild);
	
	if(uname === ""){
		var t = document.createTextNode(" Registrarse");		
		
		if(iniWeb !== window.location.href){window.location.assign(iniWeb); }
		
		if(iniWeb === window.location.href){
			$('lUser').onclick = function(){	
				if($('id01')){$('id01').style.display = "block"; }	
			}
			if($('id01')){$('id01').style.display = "block"; }				
		} // iniWeb === window.location.href
		
		$('lUser').appendChild(t);
		
	} //uname === ""
	
	
	if(uname !== ""){
		var t = document.createTextNode(" " + uname);	
		$('lUser').onclick = function(){$('elUser').classList.toggle("show"); }
		var A = document.createElement("A");
		A.setAttribute("href", "#");
		var T = document.createTextNode("Salir");
		A.appendChild(T);		
		A.onclick = function(){invalidarUser(); }
		$('elUser').appendChild(A);
		$('lUser').appendChild(t);
		armarMenuH();
		
		
		
	}
	
	
	
	
	/**
	if(uname!==""){
		if($('id01')){$('id01').style.display = "none"; }
			
		if($('lUser').lastChild.nodeValue == " Registrarse"){
			$('lUser').removeChild($('lUser').lastChild);
		}
	
		var t = document.createTextNode(" " + uname);
		$('lUser').appendChild(t);	
		var A = document.createElement("A");
		A.setAttribute("href", "#");
		var T = document.createTextNode("Salir");
		A.appendChild(T);
		A.onclick = function(){invalidarUser(); }
		$('elUser').appendChild(A);
		$('lUser').onclick = function(){esVerUser(); }
	}
	
	if(uname===""){
		if(iniWeb === window.location.href){
				
		}
	*/		
			//
//			if($('lUser').lastChild.nodeValue !== " Registrarse"){
//				$('lUser').removeChild($('lUser').lastChild);
//				var t = document.createTextNode(" Registrarse");
//				$('lUser').appendChild(t);
//				
//				if(iniWeb !== window.location.href){$('lUser').onclick = function(){window.location.assign(iniWeb); }; 	
//				}else{$('lUser').onclick = function(){if($('id01')){$('id01').style.display = "block"; }}; }
//			}else{
//				if(iniWeb !== window.location.href){window.location.assign(iniWeb);}
//			}
//			
//	} // uname===""
		
	
	
}


function noExisteUsuario(){//window.location.assign(iniWeb);

alert(iniWeb);



	//if($('id01')){$('id01').style.display = "block"; }
//	var t = document.createTextNode(" Registrarse");
//	$('lUser').appendChild(t);
//	$('lUser').onclick = function(){window.location.assign(iniWeb); }
}

/*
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
/*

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
*/