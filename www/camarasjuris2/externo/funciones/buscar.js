// JavaScript Document
function ver(t){//t:tipo j=jurisprudencia, in=indemnizaciones
	document.getElementById('esFSasociado').style.display = "none"; 	
	document.getElementById('esJurisprudencia').style.display = "none";
	document.getElementById('sonIndemni').style.display = "none";
	switch(t){
		case "ju": 			
			var f = document.getElementById('sonFichas');
			borraHijos(f);			
			document.getElementById('esJurisprudencia').style.display = "block";			
			document.getElementById('esRespuesta').style.display = "none";
			document.getElementById('sonDatos').style.display = "block";			
			document.getElementById('tes').focus();
		break;
		case "in":
			document.getElementById('sonIndemni').style.display = "block"; 			
		break;
	}
}


function armaSqlJ(){
	var parametros = "funcion=sqlJ";	
	var libre = document.getElementById('libre').value; 
	libre = libre.trim(); 
	document.getElementById('libre').value = libre;
	parametros+= "&libre=" + encodeURIComponent(libre); 
	var tesauro = elegidosT();
	parametros+= "&tesauro=" + encodeURIComponent(tesauro); 
	//var datosF = document.getElementById('datos').value;  
	//datosF = datosF.trim();
	//parametros+= "&datosF=" + encodeURIComponent(datosF); 
	var tribunal = document.getElementById('tribunal').value; 
	parametros+= "&tribunal=" + encodeURIComponent(tribunal); 
	if(libre=="" && tesauro=="" && tribunal==""){
		alert("\nERROR: Ingresar algún Valor.\n");
		document.getElementById('tes').focus();
		return;
	}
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
				document.getElementById('esSql').innerHTML = r[0];
				document.getElementById('encontrados').innerHTML = r[1];
				buscarJ("");
			}else{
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
	var parametros = "funcion=buscaJ";
	var tesauro = elegidosT();
	parametros+= "&tesauro=" + encodeURIComponent(tesauro); 
	var libre = document.getElementById('libre').value; 
	parametros+= "&libre=" + encodeURIComponent(libre); 
	parametros+= "&next_p=" + encodeURIComponent(next_p); 
	var sql=document.getElementById('esSql').innerHTML;	//alert("sql: " + sql); //return;
	parametros+= "&sql=" + encodeURIComponent(sql); 
	var encontrados=document.getElementById('encontrados').innerHTML;
	parametros+= "&encontrados=" + encodeURIComponent(encontrados); 	
	var mostrar = document.getElementById('mostrar').value;
	parametros+= "&mostrar=" + encodeURIComponent(mostrar); 	
	if(sql=="" && encontrados=="" && mostrar=="" && next_p==""){
		alert("\nERROR GRAVE: función buscar.\n");
		return;
	}
	//alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			//var r = resp.split("@@");
			if(resp!=""){
				document.getElementById('sonDatos').style.display = "none";				
				document.getElementById('esRespuesta').style.display = "block";
				var re = resp.split("@@");
				document.getElementById('botNav1').innerHTML= re[0];
				//$('navega2').style.display = "block";
				document.getElementById('botNav2').innerHTML= re[0];
				var botNeo ='<a onclick="nuevaConsulta()" href="#" class="neoconsulta"><code>Nueva Consulta</code></a>';
				document.getElementById('botNeo1').innerHTML = botNeo;
				document.getElementById('botNeo2').innerHTML = botNeo;
				document.getElementById('sonFichas').innerHTML = re[1];		
				//$('esGif').style.display = "none";
				document.getElementById('info1').innerHTML = re[2];
				document.getElementById('info2').innerHTML = re[2];
			}					
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}


function buscarS(id_sumario,event){			
	var evento = window.event || event; //alert(evento);
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	
	var xx = event.pageX; //alert(xx);// event.clientX; 	
	var yy = event.pageY; //alert(yy);
	
	var parametros = "funcion=buscaSF";	
	parametros+= "&x=" + encodeURIComponent(xx);
	parametros+= "&y=" + encodeURIComponent(yy);
	parametros+= "&id_sumario=" + encodeURIComponent(id_sumario);	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarSF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 			
			if(resp==""){
				alert("\nNO EXISTEN COINCIDENCIAS.\n");				
			}else{
				var r = resp.split("@@");
				//document.getElementById('esAsociado').innerHTML = r[0];					
				//document.getElementById('esFSCierra').innerHTML = r[1];
				//document.getElementById('esFSasociado').style.display = "block";
				//document.getElementById('esFSasociado').style.visibility = "visible";
				//document.getElementById('esFSasociado').style.top = yy + "px";
				var id = "aso" + id_sumario
				document.getElementById(id).style.display = "block";
				document.getElementById(id).innerHTML = resp;
				//document.getElementById('esFSasociado').style.paddingTop = (yy) + "px";
			//	document.getElementById('esFSCierra').style.marginTop = "" +(yy-200) + "px";
				//document.getElementById('esFSasociado').style.height = (topPie) + "px";
			}
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  			
	//window.moveTo(0,700);
}


function nuevaConsulta(){
	//cierraAsociado('','');
	var a = document.getElementById('sonFichas');
	borraHijos(a);
	document.getElementById('info1').innerHTML = "";
	document.getElementById('info2').innerHTML = "";	
	document.getElementById('esRespuesta').style.display = "none";
	document.getElementById('sonDatos').style.display = "block";
	document.getElementById('tes').focus();
}
/*
function buscarExpte(e){
	var parametros = "funcion=buscaFS";
	parametros+= "&numero=" + encodeURIComponent(e);
	var tribunal= document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR GRAVE: no existe tribunal.\n"); return;	}
	else{parametros+= "&tribunal=" + encodeURIComponent(tribunal); }
	var fecha = document.getElementById('fecha').value;
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");
			if(r[0]!=""){
				document.getElementById('sonDatosF').style.display = "none";
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('sonSumarios').style.display = "block";
				document.getElementById('elFallo').innerHTML = r[0];
				document.getElementById('losSumarios').innerHTML = r[1];
			}else{
				var f = document.getElementById('fecha').value;
				if(f==""){document.getElementById('fecha').focus(); }
				else{
					document.getElementById('caratula').focus();
					return true; 
				}
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}
*/
