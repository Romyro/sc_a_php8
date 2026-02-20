// JavaScript Document
var mostrar = 2;
function buscarFS(){	
	var parametros = "funcion=buscaFS";
	var estado = $('estado').value;
	parametros+= "&estado=" + encodeURIComponent(estado);
	var sala= $('sala').value;
	parametros+= "&sala=" + encodeURIComponent(sala); 
	var expediente = $('expediente').value;	
	parametros+= "&expediente=" + encodeURIComponent(expediente); 
	var mes = $('mes').value;	
	parametros+= "&mes=" + encodeURIComponent(mes); 
	var aaaa = $('aaaa').value;
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	//alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/listado.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); //return;
			var r = resp.split("@@");
			if(r[0]>0){
				$('encontrados').innerHTML = r[0];
				$('esSql').innerHTML = r[1];
				listar(1);
			}	
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}

function listar(next_p){//next_p: pagina siguiente
	var parametros = "funcion=armaLista";
	parametros+= "&next_p=" + encodeURIComponent(next_p); 
	parametros+= "&mostrar=" + encodeURIComponent(mostrar); 
	var sql = $('esSql').innerHTML;
	parametros+= "&sql=" + encodeURIComponent(sql); 
	var encontrados = $('encontrados').innerHTML;
	parametros+= "&encontrados=" + encodeURIComponent(encontrados); 
	alert("PP: " + parametros); return;
	//abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/listado.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText; alert(resp); //return;
			var r = resp.split("@@");
			//$('esListado').style.display = "block";
			///$('esGif').style.display = "none";
			//$('botNav1').innerHTML = r[0];
			//$('botNav2').innerHTML= r[0];
			//$('elListado').innerHTML = r[1];
			//var botNeo ='<a onclick="nuevaConsulta()" href="#" class="neoconsulta">Nueva Consulta</a>';
			//$('botNeo1').innerHTML = botNeo;
			//$('botNeo2').innerHTML = botNeo;
			//$('info1').innerHTML = r[2];
			//$('info2').innerHTML = r[2];			
			//$('sonDatosF').style.display = "none";
			
			//$('esRespuesta').style.display = "block";				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia"); }  		
	
	
	
	
	
	
}
