// JavaScript Document
function buscaMat(){
	var parametros = "funcion=buscaMat"
	abortarAjax()
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/materia.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;
			  document.getElementById('sonMaterias').innerHTML = resp;					 
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}
