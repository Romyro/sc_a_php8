// JavaScript Document
function buscarI(accion){//accion="M":mostrar; accion="E":editar; accion="B":borrar
	var inv = document.getElementById('inventario').value;
	inv = inv.trim();
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inventario').focus();
		return;
	}else{
		var parametros = "funcion=buscarI";
		parametros = "&accion=" + encodeURIComponent(accion);
		parametros+= "&inventario=" + encodeURIComponent(inv);
		
    	ajax = crearInstancia();   
		if(ajax){
        	ajax.abort();
            var url = "funciones/buscar.php";
            ajax.open("POST",url,true); 
            ajax.onreadystatechange=function(){
              if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				alert(resp);
              }//(ajax.readyState==4 && ajax.status==200)
            }//function()
            ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
            ajax.send(parametros);   
            return;
        }else{alert("No se pudo crear la instancia");}     
	}
}