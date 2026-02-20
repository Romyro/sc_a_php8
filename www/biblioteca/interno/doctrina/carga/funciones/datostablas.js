// JavaScript Document
function sonDatosIni(){
	var parametros = "funcion=datosIni";
	ajax = crearInstancia();   
		if(ajax){
        	ajax.abort();
            var url = "funciones/datostablas.php";
            ajax.open("POST",url,true); 
            ajax.onreadystatechange=function(){
              if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				var re = resp.split("@@");
				document.getElementById('ultimoInv').innerHTML = re[0];
				document.getElementById('ultimoMfn').innerHTML = re[1];
              }//(ajax.readyState==4 && ajax.status==200)
            }//function()
            ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
            ajax.send(parametros);   
            return;
        }else{alert("No se pudo crear la instancia");}     
}