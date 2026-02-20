function armarMenuH(idUs){
	//var origen = window.location.pathname; //alert(origen);
	//if(idUs == 0 || idUs == ""){return; }
	
	var parametros = "funcion=armarMenuH";
	//parametros+= "&idUs=" + encodeURIComponent(idUs);
	//parametros+= "&origen=" + encodeURIComponent(origen);
			
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();		
		//var url = "funciones/menu.php";		
		var url = '/bib/interno/funciones/menu2.php';		
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);
  				if(resp!=""){
					$('menuH').innerHTML = resp;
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