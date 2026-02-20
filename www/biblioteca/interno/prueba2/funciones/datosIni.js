// JavaScript Document
//***************************************************************
// DATOS INICIALES DE inventario y mfn
//***************************************************************
function datosIni(){
	var parametros = "funcion=datosIni";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/datosIni.php";
	  ajax.onreadystatechange=eDatosIni;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}
}

function eDatosIni(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText;//alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	var mfn = re[0];
	document.getElementById('ultimoMfn').innerHTML = mfn;
	var inventario = re[1];
	document.getElementById('ultimoInv').innerHTML = inventario;	
  }
}
