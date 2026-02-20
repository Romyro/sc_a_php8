// JavaScript Document
//function normativa(){ //método GET
//    var parametros = "funcion=normativa";
//    ajax = crearInstancia();   
//    if(ajax){
//	  ajax.abort();
//	   var url = "funciones/normativa.php?" + parametros;
//	  ajax.onreadystatechange=eNormativa;
//	  ajax.open("GET",url,true);       
//	  ajax.send(null);       
//    }else{alert("No se pudo crear la instancia");}    
//	return;
//}
//
//function eNormativa(){//método GET
//    if(ajax.readyState==4){
//        if(ajax.status==200){
//            resp= ajax.responseText;
//			document.getElementById('esNormativa').innerHTML = resp;
//        }
//    }
//}

function cbiaNorma(){
	document.getElementById('numero').value = "";
	document.getElementById('articulo').value = "";
	var valor = document.getElementById('sNorma').value;
	//alert(valor);
	var v = valor.split("@@");
	var norma = v[0];
	var descripcion = v[1];
	var numero = v[2];
	if(norma!="0"){
		if(numero=="0" && (norma!='CON' && norma!='CONM')){
			document.getElementById('numero').disabled = false;			
			document.getElementById('articulo').disabled = false;
			document.getElementById('numero').focus();
		}else{
			document.getElementById('numero').disabled = true;		
			document.getElementById('articulo').disabled = false;			
			document.getElementById('numero').value = numero;
			document.getElementById('articulo').focus();
		}		
	}else{
		document.getElementById('numero').value = "";
		document.getElementById('articulo').value = "";
		document.getElementById('numero').disabled = true;
		document.getElementById('articulo').disabled = true;
	}
}

