// JavaScript Document
function buscaI(dato){
	var parametros = "funcion=buscaFI";
	var Dato = dato.split("&");
	var lonD = Dato.length; //alert(lonD);
	for(i=0;i<lonD;i++){
		var par = Dato[i];
		var Par = par.split("=");
		parametros+= "&"+Par[0]+ "=" +encodeURIComponent(Par[1]);
	}	
	//alert(parametros); return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarI.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp==""){
				document.getElementById('fecha').value = "";
				document.getElementById('caratula').value = "";
				document.getElementById('juez').value = "";
				document.getElementById('ubicacion').value = "";
				document.getElementById('www').value = "";
				document.getElementById('edad').value = "";
				document.getElementById('fecha').focus();
			}else{
			//$f = $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;			
				var re = resp.split("&&");
				document.getElementById('idI').innerHTML = re[0];
				var r = re[1].split("@@");
				
				document.getElementById('fecha').value = r[2];
				document.getElementById('caratula').value = r[4];
				document.getElementById('juez').value = r[5];
				document.getElementById('ubicacion').value = r[6];
				document.getElementById('www').value = r[7];
				if(re[0]==0){document.getElementById('edad').focus(); }
				else{
				//$f.= eda."@@".$sex."@@".$cap."@@".$ocu."@@".$eci."@@".$hij."@@".$mon."@@".$por."@@". $les."@@".$sec."@@".$lug."@@".$esp."@@".$obs;
					document.getElementById('edad').value = r[10];
					document.getElementById('sexo').value = r[11];
					document.getElementById('capacitacion').value = r[12];
					document.getElementById('ocupacion').value = r[13];
					document.getElementById('estadocivil').value = r[14];
					document.getElementById('hijos').value = r[15];
					document.getElementById('monto').value = r[16];
					document.getElementById('porcentaje').value = r[17];
					document.getElementById('tipolesion').value = r[18];
					document.getElementById('secuelas').value = r[19]; 
					document.getElementById('lugar').value = r[20];
					document.getElementById('especifico').style.display = "block";
					verEspecifico("");
					document.getElementById('especifico').value = r[21];
					for(j=0;j<22;j++){
						var e = r[j];
						alert(j+" "+e);
					}
				}

				
						
			}
		}//(ajax.readyState==4 && ajax.status==200)]
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}
/*
//Buscar Fallos y Sumarios Asociados
function buscarFS(){
	var parametros = "funcion=armarFS";
	var tribunal= document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR GRAVE: no existe tribunal.\n"); return;	}
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);		
	var voces = document.getElementById('vocesB').value;
	parametros+= "&voces=" + encodeURIComponent(voces);	
	var caratula = document.getElementById('caratulaB').value;
	parametros+= "&caratula=" + encodeURIComponent(caratula);	
	var next_p = document.getElementById('siguiente').innerHTML;	
	parametros+= "&next_p=" + encodeURIComponent(next_p);		
	var encontrados = document.getElementById('encontrados').innerHTML;	
	parametros+= "&encontrados=" + encodeURIComponent(encontrados);	
	//var sql = document.getElementById('esSql').innerHTML;	
	//if(sql!=""){parametros+= "&sql=" + encodeURIComponent(sql);	}
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			document.getElementById('esFallo').style.display = "block";
			document.getElementById('encontrados').innerHTML = encontrados;
			document.getElementById('esFallo').innerHTML = resp;
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}

function buscarF(){
	var parametros = "funcion=buscarF";	
	parametros+="&accion=listar";
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	
	var fecha = document.getElementById('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		document.getElementById('lanzador').focus;
		return;
	}else{parametros+="&fecha=" + encodeURIComponent(fecha);}
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			document.getElementById('esFallo').innerHTML = resp;
			document.getElementById('sonDatosF').style.display = "none";
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
		
}

function editaF(){
	var idF = document.getElementById('idF').innerHTML;
	if(idF>0){
		document.getElementById('esFallo').style.display = "none";
		document.getElementById('sonSumarios').style.display = "none";
		document.getElementById('sonDatosF').style.display = "block";		
		editarF(idF); 
		
	}
	else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }
}

function editarF(idF){	
	var parametros = "funcion=buscarF";
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	parametros+="&accion=editar";
	parametros+= "&id_fallo="+ idF;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp!=""){// $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;
				
				var babmF = document.getElementById('babmF');
				babmF.value = "Grabar";
				eval('babmF.onclick= function(){abmF("m")}');
				r=resp.split("@@");
				document.getElementById('idF').innerHTML = r[0];
				document.getElementById('fecha').value = r[2];
				document.getElementById('numero').value = r[3];
				document.getElementById('caratula').value = r[4];
				document.getElementById('juez').value = r[5];	
				document.getElementById('ubicacion').value = r[6];	
				document.getElementById('www').value = r[7];
				
		
			}//(resp!="")
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}
*/