// JavaScript Document


function valeBusq(){
	document.getElementById('sql').value="";
	document.getElementById('m').value="";
	document.getElementById('total').value="";
	document.getElementById('esResultado').innerHTML = "";
	document.getElementById('esNavega').innerHTML = "";
	var voces = document.getElementById('voces').value; 
	voces = voces.trim(); 
	document.getElementById('voces').value = voces;	//alert('voces: '+ voces);	
	var texto = document.getElementById('texto').value; 
	texto = texto.trim(); 
	document.getElementById('texto').value = texto; //alert('texto: '+ texto);
	var materia = document.getElementById('materia').value; 
	//materia = materia.trim();
	//document.getElementById('materia').value = materia; //alert('materia: '+materia);	
	var numero = document.getElementById('numero').value; //alert('numero: '+numero);
	var caratula = document.getElementById('caratula').value; 
	caratula = caratula.trim();
	document.getElementById('caratula').value = caratula; //alert('caratula: '+caratula);
	var cota = document.getElementById('cota').value; //alert('cota: '+ cota);exit;
	var fecha = document.getElementById('fecha').value; //alert('fecha: '+ fecha);
	if(cota!="0" && fecha==""){document.getElementById('cota').value="0";}
	if(cota=="0" && fecha!=""){//sacar fecha
		document.getElementById('cota').value="0";
		document.getElementById('fecha').value="";
	}
	var libro = document.getElementById('libro').value; //alert('libro: '+libro);	
	var fojas = document.getElementById('fojas').value; //alert('fojas: '+fojas);
	var preopinante = document.getElementById('preopinante').value; 
	preopinante = preopinante.trim();
	document.getElementById('preopinante').value = preopinante;//alert('peropinante: '+preopinante);
	
	if(voces=="" && texto=="" && materia=="0" && numero=="" && caratula=="" && fecha=="" && libro=="" && preopinante==""){
			alert("\nERROR: Debe ingresar algún parámetro de búsqueda.\n");
	}else{
		armaSql();
	}
}


function armaSql(){
	var voces = document.getElementById('voces').value; 
	var texto = document.getElementById('texto').value; 
	var materia = document.getElementById('materia').value; 
	var numero = document.getElementById('numero').value; 
	var caratula = document.getElementById('caratula').value; 
	var cota = document.getElementById('cota').value;
	var fecha = document.getElementById('fecha').value; 
	var libro = document.getElementById('libro').value;	
	//alert(libro);
	var fojas = document.getElementById('fojas').value;
	var preopinante = document.getElementById('preopinante').value; 	
	var sala = "";
	if(document.getElementById('sala')){
		sala = document.getElementById('sala').value;
	}
	var parametros = "funcion=armaSql";
	parametros += "&voces="+voces;
	parametros += "&texto="+texto;
	parametros += "&materia="+materia;
	parametros += "&numero="+numero;
	parametros += "&caratula="+caratula;
	parametros += "&cota="+cota;
	parametros += "&fecha="+fecha;
	parametros += "&libro="+libro;	
	parametros += "&fojas="+fojas;
	parametros += "&preopinante="+preopinante;
	parametros += "&sala="+sala;
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/busqueda.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eArmaSql;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
}

function eArmaSql(){
	if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
		ajax.setRequestHeader('Content-Type','application/x-www-form-urlencoded;charset=UTF-8');
		document.getElementById('espera').style.visibility = "visible";
		document.getElementById('espera').style.display = "block";
	}
	
	if(ajax.readyState==4){
		document.getElementById('espera').style.visibility = "hidden";
		document.getElementById('espera').style.display = "none";
		//document.getElementById('espera').style.margin_top = "-250px";
		resp = ajax.responseText;	
		re = resp.replace(/\n/g, "");//alert(re);//re = re.split("@");var diario = re[0];
		//alert(re);
		document.getElementById('sql').value = re;		
		if(re!=""){consultar();}
	}
	
}

function consultar(){	
	var sql = document.getElementById('sql').value;	
	//alert(sql);
	var total = document.getElementById('total').value;
	var registro = document.getElementById('registro').value;//alert("registro: "+registro);
	if(sql==""){
		var msg = "\nERROR GRAVE: No se pudo armar la consulta.\n";
		msg+= "CIERRE EL NAVEGADOR E INTENTE NUEVAMENTE.\n";
		return;
	}else{//($sql=="")
		var parametros = "funcion=consulta";
		parametros+= "&sql="+encodeURIComponent(sql);		
		parametros+= "&total="+encodeURIComponent(total);
		parametros+= "&registro="+encodeURIComponent(registro);
		//parametros = encodeURIComponent(parametros);
		ajax = crearInstancia();			
		if(ajax){
			var url = "funciones/consulta.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eConsultar;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}
}

function eConsultar(){
	if(ajax.readyState==1){
		ajax.setRequestHeader('Content-Type','application/x-www-form-urlencoded;charset=UTF-8');
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		re = resp.replace(/\r/g, ""); //alert(re);
		document.getElementById('esResultado').innerHTML =re;
		// $total."@".$fila."@".$navega."@".$m;		
		re = re.split("@");
//		alert(re);
		var total = re[0];		
		var fila = re[1];
		var navega = re[2];		
		var m = re[3];
		document.getElementById('total').value = total;
		document.getElementById('m').value = m;
		if(total=="0"){			
			//document.getElementById('sql').value="";
			document.getElementById('sonDatos').style.display = "block";
			document.getElementById('m').value="";
			document.getElementById('total').value="";
			//document.getElementById('sql').value = "";
			//document.getElementById('registro').value = "";
			document.getElementById('esResultado').innerHTML = "";
			document.getElementById('esNavega').innerHTML = "";
			alert("\nNO EXISTEN COINCIDENCIAS.\n");
			return;
		}else{//(total=="0")
			document.getElementById('sonDatos').style.display = "none";
			document.getElementById('esResultado').innerHTML = fila;
			document.getElementById('esNavega').innerHTML = navega;
		}//(total=="0")			
	}
}

function nav(e){//estado
	var sql = document.getElementById('sql').value;	
	var total = document.getElementById('total').value;
	var m = document.getElementById('m').value;
	//alert(total)
	
	
	//var query=document.getElementById('query').innerHTML;
	//query = encodeURIComponent(query);
	//var tabla=document.getElementById('hTabla').value;
	//var total=document.getElementById('txtTotal').value;
	//var registro = document.getElementById('txtM').value;
	m = parseInt(m);
	m=m+1;
	total = parseInt(total);
	//alert(m);
	if(e=="p"){m = "";}
	if(e=="a"){m = m-2;}
	if(e=="u"){m = total-1;}
	
	
	var parametros = "funcion=consulta";
	parametros += "&sql="+encodeURIComponent(sql);
	parametros += "&total="+encodeURIComponent(total);
	parametros += "&registro="+encodeURIComponent(m);
	
	ajax = crearInstancia();			
	if(ajax){
		var url = "funciones/consulta.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eConsultar;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}


function nuevaConsulta(){
	document.getElementById('sonDatos').style.display = "block";
	document.getElementById('total').value="";
	//document.getElementById('sql').value = "";
	document.getElementById('m').value = "";
	document.getElementById('registro').value = "";
	document.getElementById('esResultado').innerHTML = "";
	document.getElementById('esNavega').innerHTML = "";
	document.getElementById('respuesta').display = "none";
	
}