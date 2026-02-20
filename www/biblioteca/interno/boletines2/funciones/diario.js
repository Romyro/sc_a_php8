// JavaScript Document
function verDiario(){
	var nodo = document.getElementById('esListadoD');
	borraHijos(nodo);
	document.getElementById('esListadoD').style.display = "block";
	var parametros = "funcion=verDiario";
	var fecha = document.getElementById('fecha2').value;
	if(fecha==""){
		alert("\nERROR: Ingresar Fecha.\n");
		document.getElementById('lanzador2').focus();	
		return;
	}else{parametros+="&fecha="+encodeURIComponent(fecha);}
			
	ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		var url = "funciones/diario.php";
		ajax.open("POST",url,true); 
	    ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				var r = resp.split("@@");
				var cant = r[0];				
				if(cant > 0){
					document.getElementById('esListadoD').innerHTML = r[1];
					document.getElementById('bCorreo').disabled= false;
				}else{
					document.getElementById('esListadoD').innerHTML = "<br>&nbsp;&nbsp;&nbsp;NO EXISTEN COINCIDENCIAS<br>&nbsp;<br>"; 
					document.getElementById('bCorreo').disabled= true;
				}
			}//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia");}  	
}