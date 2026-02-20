// ***************************************************************************************************************
// BUSQUEDAS
// ***************************************************************************************************************

function armaSqlJ(){	
	borraHijos($('sTe'));
	$('sTe').style.display = "none";
	var libre = $('libre').value.trim(); 
	$('libre').value = libre;
	var tesauro = elegidosT();
	var tribunal = $('tribunal').value; 
	if(libre=="" && tesauro=="" && tribunal=="0"){
		alert("\nERROR: Ingresar algún Valor.\n");
		$('libre').focus();
		return;
	}
	
	var parametros = "funcion=sqlJ";
	parametros+= "&libre=" + encodeURIComponent(libre); 	
	parametros+= "&tesauro=" + encodeURIComponent(tesauro); 
	parametros+= "&tribunal=" + encodeURIComponent(tribunal); 
	
	$('bEspere').style.display = "block";
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");
			if(r[1]>0){
				$('esSql').innerHTML = r[0];
				$('encontrados').innerHTML = r[1];
				buscarJ("");
			}else{
				$('bEspere').style.display = "none";
				alert("Sin coincidencias"); 
			}			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}


function buscarJ(next_p){
	var libre = $('libre').value; 
	var tesauro = elegidosT(); 
	var sql = $('esSql').innerHTML;	//alert("sql: " + sql); //return;
	var encontrados = $('encontrados').innerHTML;
	var mostrar = $('mostrar').value;	
	
	var parametros = "funcion=buscaJ";
	parametros+= "&tesauro=" + encodeURIComponent(tesauro); 	
	parametros+= "&libre=" + encodeURIComponent(libre); 
	parametros+= "&next_p=" + encodeURIComponent(next_p); 	
	parametros+= "&sql=" + encodeURIComponent(sql); 
	parametros+= "&encontrados=" + encodeURIComponent(encontrados); 		
	parametros+= "&mostrar=" + encodeURIComponent(mostrar); 	
	if(sql=="" && encontrados=="" && mostrar=="" && next_p==""){
		alert("\nERROR GRAVE: función buscar.\n");
		return;
	}
	//alert(parametros); return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp!=""){
				$('bEspere').style.display = "none";
				$('sonDatos').style.display = "none";				
				$('esRespuesta').style.display = "block";				
				var re = resp.split("@@"); //alert(re[0]); return;
				
				$('botNav1').innerHTML = $('botNav2').innerHTML = re[0];
				$('sonFichas').innerHTML = re[1];	
				$('info1').innerHTML = $('info2').innerHTML = re[2];
								
				var botNeo ='<a onclick="nuevaConsulta()" href="#" class="neoconsulta"><code>Nueva Consulta</code></a>';
				$('botNeo1').innerHTML = $('botNeo2').innerHTML = botNeo;
				
				verificaEleccion();
			}					
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}


function nuevaConsulta(){
	borraHijos($('sonFichas'));
	$('info1').innerHTML = $('info2').innerHTML = "";	
	$('esRespuesta').style.display = "none";
	$('sonDatos').style.display = "block";
	$('esSql').innerHTML = "";
	$('encontrados').innerHTML = "";
	$('libre').focus();
}

