// JavaScript Document
function validaSum(){	
	var materia = document.getElementById('materia').value.trim();
	//alert(materia);
	var voces = document.getElementById('voces').value;
	voces = voces.trim();
	//voces = voces.guion();
	voces = voces.toUpperCase();
	document.getElementById('voces').value = voces;
	var texto = document.getElementById('texto').value;
	texto = texto.trim();
	document.getElementById('texto').value = texto;
	var sumario = document.getElementById('sumario').value.trim();
	
	if(materia=="0"){
		alert("ERROR: Seleccionar Materia.\n");
		document.getElementById('materia').focus();
		return;
	}else{//(materia=="0")
		if(voces==""){
			alert("ERROR: Ingresar Voces.\n");
			document.getElementById('voces').focus();
			return;
		}else{//(voces=="")
			if(texto==""){
				alert("ERROR: Ingresar Texto.\n");
				document.getElementById('texto').focus();
				return;
			}else{//(texto=="")
				if(sumario==""){grabaSum()}
				if(sumario!=""){modificaSum()}
			}//(texto=="")
		}//(voces=="")
	}//(materia=="0")
}

function buscaSum(){
	var id = document.getElementById('id').value;
	var parametros = "funcion=buscaSum"
	parametros += "&id=" + id;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaSum;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		re = re.split("@");
		var cantidad = re[0];
		//alert("cantidad: "+cantidad);
		var sumarios = re[1];	
		document.getElementById('cantSum').innerHTML = "Sumarios del Fallo: "+cantidad;
		document.getElementById('esResultado').innerHTML = sumarios;		
	}
}

function grabaSum(){
	var id = document.getElementById('id').value;
	var materia = document.getElementById('materia').value.trim();
	var voces = document.getElementById('voces').value.trim();
	var texto = document.getElementById('texto').value.trim();
	var parametros = "funcion=grabaSum"
	parametros += "&id=" + id;
	parametros += "&materia=" + materia;
	parametros += "&voces=" + voces;
	parametros += "&texto=" + texto;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaSum;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		re = re.split("@");
		var afectados = re[0];
		var sumario = re[1];
		if(afectados==1){
			if(sumario!=""){
			
			//actualizar el campo relacionados de 
			//la tabla cor_fallos agregando el id del sumario agregado
			incluyeSum(sumario);//Incluir nuevo sumario en tabla fallos
			alert("GRABACIÓN EXITOSA.\n");
			//alert(incluyo);
			document.f1.action="falloExiste.php";
			document.f1.submit();
			}else{alert("ERROR.\n");}
		}else{
			alert("ERROR AL GRABAR SUMARIO.\n");
		}
		/*re = re.split("@");
		var cantidad = re[0];
		var sumarios = re[1];	
		document.getElementById('cantSum').innerHTML = "Sumarios: "+cantidad;
		document.getElementById('Sum').innerHTML = sumarios;
		*/
	}
}

function editaSum(){
	var sumario = document.getElementById('sumario').value;
	var parametros = "funcion=editaSum";
	parametros+= "&sumario="+sumario;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEditaSum;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEditaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//$materia."@".$voces."@".$texto;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		re = re.split("@");		
		var materia = re[0].trim();
		var voces = re[1].trim();
		var texto = re[2].trim();
		if(voces!=""){
			document.getElementById('materia').value = materia;
			document.getElementById('voces').value = voces;
			document.getElementById('texto').value = texto;
		}//(voces!="")
	}
}

function modificaSum(){
	var materia = document.getElementById('materia').value.trim();	
	var voces = document.getElementById('voces').value.trim();	
	var texto = document.getElementById('texto').value.trim();
	var sumario = document.getElementById('sumario').value.trim();
	var parametros = "funcion=modificaSum";
	parametros+= "&materia="+materia;
	parametros+= "&voces="+voces;
	parametros+= "&texto="+texto;
	parametros+= "&sumario="+sumario;

	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eModificaSum;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eModificaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//$materia."@".$voces."@".$texto;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		if(re==1){
			alert("\nMODIFICACIÓN EXISTOSA.\n");
			document.f1.action="falloExiste.php";
			document.f1.submit();			
		}else{
			alert("\nERROR: Sumario no Modificado.\n");
		}
	}
}

function eliminaSum(sumario,id){
	//alert("sumario: "+sumario);
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var parametros = "sumario=" + sumario;
		parametros += "&id=" + id;
		parametros += "&funcion=eliminaSum";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/sumario.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eEliminaSum;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{
		alert("NOOO!!!");
	}
}

function eEliminaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("ELIMINACIÓN EXITOSA");			
			buscaSum();
		}else{
			alert("\nERROR: Sumario sin Eliminar.\n");				  
		}		
	}
}

function esSumario(){
	var sumario = document.getElementById('sumario').value;
	var parametros = "funcion=esSumario";
	parametros+= "&sumario="+sumario;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEsSumario;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEsSumario(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		//re = re.split("@");
		//var cantidad = re[0];
		//alert("cantidad: "+cantidad);
		//var sumarios = re[1];	
		document.getElementById('esSumario').innerHTML = re;		
	}
}


String.prototype.guion = function(){
	var s = this.replace(/-{1,}/g," - ");
	s = s.replace(/-{1,}/g," ");	
	return s;
}