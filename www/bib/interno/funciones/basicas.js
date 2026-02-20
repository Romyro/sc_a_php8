var iniWeb = 'http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php';
if(window.location.href == 'http://wwwjuri/bib/interno/index.php'){window.location.assign(iniWeb); }

function validarUser(){ 
	// datos ingresados por formularios
	var uname = $('uname').value;
	var psw = $('psw').value;
	if(uname != "" && psw != ""){
		var parametros = "funcion=validarUser";			
		parametros+= "&uname=" + encodeURIComponent(uname);
		parametros+= "&psw=" + encodeURIComponent(psw);		
		
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = '/bib/interno/funciones/basicas.php';
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){				
				var resp = ajax.responseText.trim(); //alert(resp); // devuelve uname: valor 0 si no exite, sino el nombre de usario
				if(resp == 0){
					$('userMsg').innerHTML = '<div class="centro">Error en el nombre de usuario o contraseña</div>';
				}
				if(resp != 0){
					$('id01').style.display='none';
					$('userMsg').innerHTML = "";
					$('lUser').innerHTML = '<i class="fas fa-user"></i> ' + resp; 
					existeUsuario(resp);
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");} 			
	} // (uname != "" && psw != "")
}


function existeUsuario(uname){//alert(uname); return;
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
		
		var I = document.createElement("i");
		I.setAttribute("class","fas fa-user-edit");
		A.appendChild(I);
		
		var T = document.createTextNode(" Usuario");
		A.appendChild(T);		
		A.onclick = function(){verUsuario(); }
		$('elUser').appendChild(A);		
		
		var A = document.createElement("A");
		A.setAttribute("href", "#");
		
		var I = document.createElement("i");
		I.setAttribute("class","fas fa-sign-out-alt");
		A.appendChild(I);
		
		var T = document.createTextNode(" Salir");
		A.appendChild(T);		
		A.onclick = function(){invalidarUser(); }
		$('elUser').appendChild(A);
				
		$('lUser').appendChild(t);
	}	
	armarMenuH();
}


function armarMenuH(){
	var origen = window.location.pathname; //alert(origen);
	var parametros = "funcion=armarMenuH";
	parametros+= "&origen=" + encodeURIComponent(origen);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();		
		//var url = "funciones/menu.php";		
		var url = '/bib/interno/funciones/basicas.php';		
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);
  				if(resp!=""){
					$('menuH').innerHTML = resp;
					if($('info')){totales(); } // totales.js					
				}
		  }//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	} // else{alert("No se pudo crear la instancia");} 			
}


function myMenu() {
  var x = document.getElementById("myTopnav");
  if (x.className === "topnav") {
    x.className += " responsive";
  } else {
    x.className = "topnav";
  }
}


function invalidarUser(){
	var parametros = "funcion=logout";	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
	  ajax.abort();	  
	  //var url = "funciones/login.php";
	  var url = '/bib/interno/funciones/basicas.php'; 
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


function totales(){
	var parametros = "funcion=totales";	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "/bib/interno/funciones/basicas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('info').innerHTML = resp;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 			
}
