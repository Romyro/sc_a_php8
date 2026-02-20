// JavaScript Document
/*
// Variables que comienzan con mayúsculas son vectores
*/
var Dec = new Array(); //campos de la tabla bib_decretos
Dec[0] = "id_decreto";
Dec[1] = "dec_numero";
Dec[2] = "tema";
Dec[3] = "ministerio";
Dec[4] = "fecha";
Dec[5] = "pagina";

function valeBusca(){
	ocultaNavega();
	document.getElementById('desde').value = "0";
	document.getElementById('total').value = "0";
	document.getElementById('encontrados').value = "0";
	var accion = document.getElementById('accion').value;	
	var id = document.getElementById('id_decreto').value;
	var num = document.getElementById('numero').value;	
	if(num!=""){
		num=num.trim();
		document.getElementById('numero').value = num;
		num=parseInt(num);		
		if(isNaN(num)==true){
			alert("ERROR: Ingresar Número.\n");
			document.getElementById('numero').focus();
			return;
		}
	}		
	var 
	sOr = document.getElementById('sOrden').value; //alert("sOr: "+sOr);
	if(sOr != "0"){num += " "+sOr;} //alert(num);
	
	var tem = document.getElementById('tema').value;
	tem=tem.trim();
	if(tem!=""){document.getElementById('tema').value = tem;}
	var mini = document.getElementById('sMinisterio').value;
	
	if(accion=="consultar"){
		if(id=="" && num=="" && tem=="" && mini=="0"){
				alert("\nERROR: Ingresar Algún Dato.\n");
				document.getElementById('numero').focus;
				return;
		}else{busca();}//(id=="" && num=="" && tem=="" && mini=="0" && fec=="" && pag=="")
	}
	
	if(accion=="cargar" || accion=="editar"){
		if(num==""){
			alert("\nERROR: Número Es Obligatorio.\n");
			document.getElementById('numero').focus();
			return;
		}else{
			if(tem==""){
				alert("\nERROR: Tema Es Obligatorio.\n");
				document.getElementById('tema').focus();
				return;
			}else{actualiza();}
		}
	}
	
	if(accion=="modificar" || accion=="borrar"){
		if(num==""){
			alert("\nERROR: Número Es Obligatorio.\n");
			document.getElementById('numero').focus();
			return;
		}else{
			busca();			
		}
	}	
}

function actualiza(){//grabar o modificar
	var accion =document.getElementById('accion').value;
	var pa = document.getElementById('pagina').value;
	pa = pa.trim();
	
	document.getElementById('pagina').value = pa;
	var parametros = "funcion=actualiza";
	parametros+= "&accion="+accion;
	parametros+= sonParametros(); //alert(parametros);
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/decretos.php";	
		ajax.onreadystatechange=eActualiza;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eActualiza(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			var accion = document.getElementById('accion').value;			
			var msg = "";
			
			ve('esProceso','n','0');
			ve('esCantidad','s','b');
						
			resp = ajax.responseText;
			re = parseInt(resp);
			if(re==1){
				limpia();
				if(accion=="cargar"){ultimoId();}
				if(accion=="editar"){
					document.getElementById('accion').value = "consultar";
					busca();
				}
			}
			else{//(re==1)
				if(re==0){
					if(accion=="cargar"){msg="\nError: Decreto Sin Grabar.\n";}
					if(accion=="editar"){msg="\nDecreto Sin Modificaciones.\n";}
					document.getElementById('esCantidad').innerHTML = msg;
				}
			}//(re==1)
		}
	}
}

function ultimoId(){//id último registro
	ve('esProceso','s','b');
	var parametros = "funcion=ultimoId";
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/decretos.php";	
		ajax.onreadystatechange=eUltimoId;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eUltimoId(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			var msg = "";
			var accion = document.getElementById('accion').value;
			resp = ajax.responseText;
			//alert(resp);
			re = resp.split("@@");
			var cant = re[0]; cant=parseInt(cant);
			var decr = re[1];			
			ve('esProceso','n','0');
			if(cant==1){				
				ve('sonDatos','n','0');		
				ve('esRespuesta','s','b');
				document.getElementById('esRespuesta').innerHTML = decr;
				if(accion=="cargar"){msg="GRABACIÓN EXITOSA.";}
				if(accion=="modificar"){msg="MODIFICACIÓN EXITOSA.";}
				document.getElementById('esCantidad').innerHTML = msg;
			}else{alert("\nERROR: Más de un registro con el mismo id.\n");}//cant == 1				
		}
	}
}

function leerDatos(){
	var Vale = new Array();
	var id = document.getElementById('id_decreto').value;
	Vale[0] = id;
	var num = document.getElementById('numero').value;
	var sOr = document.getElementById('sOrden').value; //alert("sOr: "+sOr);
	if(sOr != "0"){num += " "+sOr;} //alert(num);
	Vale[1] = num;
	var tem = document.getElementById('tema').value;
	Vale[2] = tem;
	var mini = document.getElementById('sMinisterio').value;
	Vale[3] = mini;
	var fec = document.getElementById('fecha').value;
	Vale[4] = fec;
	var pag = document.getElementById('pagina').value;
	Vale[5] = pag;
	return Vale;	
}

function busca(){
	ve('esProceso','s','b');
	//ve('sonDatos','n','0');
	document.getElementById('esRespuesta').innerHTML = "";	
	var accion = document.getElementById('accion').value;	
	var mostrar = document.getElementById('mostrar').value; //limite de registros por pantalla
	var desde = document.getElementById('desde').value; //posicion inicial de cada pantalla
	
	var parametros = "funcion=busca";
	parametros+= "&accion=" + encodeURIComponent(accion);
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);
	parametros+= "&desde=" + encodeURIComponent(desde);
	parametros+= sonParametros(); //alert(parametros);
		
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/decretos.php";	
		if(accion!="editar"){
			ajax.onreadystatechange=eBusca;	
		}else{
			ajax.onreadystatechange=eEdita;
		}
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBusca(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			var accion = document.getElementById('accion').value;
			
			ve('esProceso','n','0');
			if(accion!="consultar"){ve('sonDatos','n','0');}
			ve('esCantidad','s','b');
			ve('esRespuesta','s','b');
			
			var obEsCantidad=document.getElementById('esCantidad');			
			var obTotal=document.getElementById('total');
			var obEncontrados=document.getElementById('encontrados');
			var obEsRespuesta=document.getElementById('esRespuesta')
			
			//$total."@@".$encontrados."@@".$decreto;
			resp = ajax.responseText;
			re = resp.split("@@"); //return;
			var total = re[0]; //alert(total);
			var encontrados = re[1]; //alert(decr);
			var decreto = re[2];			
			
			var obEsCantidad=document.getElementById('esCantidad');			
			var obTotal=document.getElementById('total');
			var obEncontrados=document.getElementById('encontrados');
			var obEsRespuesta=document.getElementById('esRespuesta')
			
			obTotal.value = total;
			obEncontrados.value = encontrados;
			msg = mensajes(total);
			obEsCantidad.innerHTML = msg;
			obEsRespuesta.innerHTML = decreto;	
			navega();	
		}
	}
}


function eEdita(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			
			ve('esProceso','n','0');
			//$id."@@".$numero."@@".$tema."@@".$ministerio."@@".$fecha."@@".$pagina."@@".$carga;
			
			ve('sonDatos','s','b');
			ve('nu','s','tt');
			ve('te','s','tt');
			ve('mi','s','tt');
			ve('fe','s','tt');
			ve('pa','s','tt');
			ve('bo','s','tt');
			ve('bBuscar','n','0');
			ve('bModificar','s','i');
			ve('bLimpiar','s','i');
			ve('botNavega','n','0');
						
			resp = ajax.responseText;
			//resp = decodeURIComponent(resp);
			re = resp.split("@@"); //return;
			var id = re[0]; //alert(total);
			var numero = re[1]; //alert(decr);
			var nume = numero.split(" ");
			var n = nume[0];
			document.getElementById('numero').value = n;
			var o = nume[1];
			document.getElementById('sOrden').value = o;
			var tema = re[2];		
			tema = replaceChars(tema);
			document.getElementById('tema').value = tema;
			var ministerio = re[3];	
			document.getElementById('sMinisterio').value = ministerio;
			var fecha = re[4];		
			document.getElementById('fecha').value = fecha;
			var pagina = re[5];		
			document.getElementById('pagina').value = pagina;
			var carga = re[6];			
		}
	}
}


function navega(){
	var m = document.getElementById('mostrar').value;
	m=parseInt(m);
	var t = document.getElementById('total').value;
	t=parseInt(t);
	var d = document.getElementById('desde').value; 
	d=parseInt(d);
	var e = document.getElementById('encontrados').value;	
	//var d = 0; //desde
	//d = d + parseInt(e);
	//Calcular Vistas
	var v = 0; var vc = 0; var vi = 0; //v= vistas, vc=vistas completas, vi=vistas incompletas
	var mo = 0; //módulo
	vc = t/m; vc = parseInt(vc);
	mo = t%m;
	if(mo==0){vi=0;}
	else{vi=1;}
	v = vc + vi;
	
	//Calcular upi,última posición de inicio, upi= total - módulo;
	var upi = t-mo;
	if(upi==t){upi=t-m;}
	/*var res = "";	res+= "m: " + m + "\n";	res+= "t: " + t + "\n";	//res+= "d: " + d + "\n";		res+= "vc: " + vc + "\n";	res+= "mo: " + mo + "\n";	res+= "vi: " + vi + "\n";	res+= "v: " + v + "\n";	res+= "upi: " + upi + "\n";*/	//alert(res);		
	if(t==0){ocultaNavega();}
	if(t > 0){
		if(t < m){ocultaNavega();}
		if(t==m){ocultaNavega();}
		if(t > m){
			if(v<1){ocultaNavega();}
			if(v==1){ocultaNavega();}
			if(v>1){
				ve('bAnt','s','i');	ve('bSig','s','i'); ve('bPri','s','i');	ve('bUlt','s','i');
				if(d==0){
					habil('bPri','n');
					habil('bAnt','n');	
					habil('bSig','s');
					habil('bUlt','s');
				}
				if(d==upi){					
					habil('bPri','s');
					habil('bAnt','s');	
					habil('bSig','n');
					habil('bUlt','n');
				}
				if(d>0 && d<upi){
					habil('bPri','s');
					habil('bAnt','s');	
					habil('bSig','s');
					habil('bUlt','s');
				}
			}//(v>1)
		}
	}else{//(t > 0)
	}//(t > 0)
}

function habil(nombre,h){
	var valor = true;
	if(h=="s"){valor = false;}
	else{valor=true;}
	document.getElementById(nombre).disabled = valor;
	return;
}

function ocultaNavega(){
	ve('bPri','n','0');//ti="b"; display div b= block; i=inline;
	ve('bAnt','n','0');
	ve('bSig','n','0');
	ve('bUlt','n','0');
	return;
}

function muestraNavega(){
	ve('bPri','s','i');//ti="b"; display div b= block; i=inline;
	ve('bAnt','s','i');
	ve('bSig','s','i');
	ve('bUlt','s','i');
	return;
}

function irPri(){
	document.getElementById('desde').value = "0";
	busca();
}

function irAnt(){
	var desde = document.getElementById('desde').value;
	var mostrar = document.getElementById('mostrar').value;
	desde = parseInt(desde);
	desde = desde - mostrar;
	document.getElementById('desde').value = desde;
	busca();
}

function irSig(){
	var d = document.getElementById('desde').value;
	var m = document.getElementById('mostrar').value;
	m = parseInt(m);
	d = parseInt(d);
	d = d + m;
	document.getElementById('desde').value = d;
	busca();
}

function irUlt(){
	var t = document.getElementById('total').value;
	t = parseInt(t);
	var m = document.getElementById('mostrar').value;
	m = parseInt(m);
	var mo = t%m; //módulo	
	//Calcular upi,última posición de inicio, upi= total - módulo;
	var upi = t-mo;
	if(upi==t){upi=t-m;}	
	document.getElementById('desde').value = upi;
	busca();
}

function mensajes(c){
	var accion = document.getElementById('accion').value;
	var m = "";
	switch(accion){
		case "consultar": 
			m = "Coincidencias: " + c; 
		break;
		case "modificar": 
			m = "Coincidencias: " + c; 
		break;
		case "verTo": 
			m = "Decretos Cargados: " + c;
		break;
	}
	c=parseInt(c);
	if(c > 0){
		var d = document.getElementById('desde').value;
		d = parseInt(d);
		var e = document.getElementById('encontrados').value;
		e = parseInt(e);
		var ini = 0; var fin = 0;
		ini = d + 1;
		fin = d + e;
		m+="<br>Visualizando: " + ini.toString() + " a " + fin.toString() + " de " + c.toString();		
	}
	return m;
}

function sonParametros(){
	var Valores = new Array();
	Valores = leerDatos();
	var par = "";
	for(i=0; i<Valores.length; i++){
		par+="&";
		par+=Dec[i];
		par+="=";
		par+=encodeURIComponent(Valores[i]);
	}
	return par;
}

function editaDecreto(id){
	//limpia();	
	document.getElementById('id_decreto').value = id;
	document.getElementById('accion').value = "editar";
	document.getElementById('esCantidad').innerHTML = "";
	busca();	
}

function borraDecreto(id){	
	ve('esProceso','s','b');
	ve('sonDatos','s','b');
	
	var parametros = "funcion=borraDecreto";
	parametros+= "&id=" + id;	
		
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/decretos.php";			
		ajax.onreadystatechange=eBorra;			
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBorra(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){			
			ve('esProceso','n','0');
			resp = ajax.responseText;
			re=parseInt(resp,10);
			if(re==1){busca();}
			else{alert("ERROR AL BORRAR");}
		}
	}
}