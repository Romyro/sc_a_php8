// JavaScript Document
var psiquis = new Array("Atención","Sensopercepción","Pensamiento","Memoria","Cociencia","Afectividad","Actividad","Dos o más"); 
var cabeza = new Array("Cráneo","Cara","Ojos","Boca","Nariz","Orejas","Cerebro y cerebelo","Cuero cabelludo","Cuello");
var sentidos = new Array("Vista","Gusto","Olfato","Oido","Equilibrio","Tacto","Voz");

var miembro_sup = new Array("Hombro","Antebrazo","Codo","Brazo","Muñeca","Mano","Pulgar","Otros dedos","Dos o más miembros superiores");
var miembro_inf = new Array("Cadera","Muslo","Rodilla","Tibia","Perone","Tobillo","Pie","Talón","Dedos","Dos o más miembros inferiores");
var glandulas = new Array("Hipófisis","Tiroides", "Paratiroides","Timo","Mamarias","Páncreas","Vesícula biliar","Suprarenales","Sistema Inmunológico incluye SIDA","Gonadas y Procreación","Sexualidad","Dos o más") ;
var tronco = new Array("Columna vertebral","Espalda","Costilla","Clavícula","Esternón","Omóplato","Tórax","Cervical","Abdomen","Diafragma","Pelvis","Sacro y coxis","Lumbar");
var organos = new Array("Laringe","Faringe","Corazón","Pulmón","Esófago","Estómago","Intestino","Hígado","Vesícula Biliar","Aparato genito-urinarinario","Riñon y vejiga","Bazo","Dos o más");
var Vector = new Array();

function abm(t){//t=a:alta, t=b:baja, m:modificacion
	if(t=="a"){var parametros = "funcion=alta";}		
	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var numero = document.getElementById('numero').value; numero = numero.trim();	
	if(numero==""){alert("\nERROR: Ingresar Numero.\n");
		document.getElementById('numero').focus();
		return;
	}else{parametros+="&numero=" + encodeURIComponent(numero);}
	
	var fecha = document.getElementById('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		document.getElementById('fecha').focus;
		return;
	}else{//(fecha=="")
		//validar fecha
		var ff = fecha.split("/");
		if(ff.length!=3){
			alert("\nERROR: Ingresar Fecha con Formato dd/mm/aaaa.\n");
			document.getElementById('fecha').focus;
			return;
		}else{//(ff.length!=3)
			var hoy = new Date();
			var fe = true;
			var mensaje = "";
			var dd = ff[0]; dd = dd.replace(/^0/ig,""); //alert(dd); //return;
			var mm = ff[1]; mm = mm.replace(/^0/ig,""); 
			var aa = ff[2];
			// 1- validar día
			//dd = parseInt(dd);
			if(dd>0 && dd < 32){
				if(dd.length == 1){dd = '0' + String(dd);}
				else{dd = String(dd); };
				
			}else{
				mensaje+= "El DÍA debe ser menor a 31 y mayor a 0.\n";
				fe = false;				
			}
			//alert(dd); 
			
			if(mm >0 && mm<13){
				if(mm.length==1){mm ="0" + String(mm); }
				else{mm = String(mm); }				
			}else{
				mensaje+= "El MES debe ser menor a 12 y mayor a 0.\n";
				fe = false;		
			}			
			//alert(mm);
			var aa_hoy = hoy.getFullYear(); 
			if(aa>1980 && aa < aa_hoy + 1){
				aa = aa.toString();				
			}else{
				mensaje+= "El AÑO debe ser menor a " + aa_hoy + " y mayor a 1980.\n";
				fe = false;		
			}
			//alert(aa);
			document.getElementById('fecha').value = dd+"/"+mm+"/"+aa; 
			var fecha = document.getElementById('fecha').value;
			if(fe==false){
				mensaje = "\n" + mensaje;
				alert(mensaje);
				document.getElementById('fecha').focus();
				return;
			}			
			
		}//(ff.length!=3)	
		parametros+="&fecha=" + encodeURIComponent(fecha);
	}//(fecha=="")
		
	var caratula = document.getElementById('caratula').value;
	caratula = caratula.trim();
	caratula = caratula.toUpperCase();	
	if(caratula==""){
		alert("\nERROR: Ingresar Carátula.\n");
		document.getElementById('caratula').focus();
		return;
	}else{
		document.getElementById('caratula').value = caratula;
		parametros+="&caratula=" + encodeURIComponent(caratula);
	}
	
	var juez = document.getElementById('juez').value;
	juez = juez.trim();
	if(juez!=""){
		juez = juez.toUpperCase();
		document.getElementById('juez').value = juez;
	}
	parametros+="&juez=" + encodeURIComponent(juez);
	
	var ubicacion = document.getElementById('ubicacion').value;
	ubicacion = ubicacion.trim();
	ubicacion = ubicacion.toUpperCase();
	document.getElementById('ubicacion').value = ubicacion;
	parametros+="&ubicacion=" + encodeURIComponent(ubicacion);
		
	var www = document.getElementById('www').value;		
	www = www.trim();
	document.getElementById('www').value = www;
	parametros+="&www=" + encodeURIComponent(www);	
	
		/*var numero = document.getElementById('numero').value;
		if(numero==""){alert("\nERROR: Ingresar Número.\n");
			document.getElementById('numero').focus();
			return;
		} parametros+= "&numero=" + encodeURIComponent(numero);		
		
		var fecha = document.getElementById('fecha').value;
		if(numero==""){alert("\nERROR: Ingresar Fecha.\n");
			document.getElementById('fecha').focus();
			return;
		} parametros+= "&fecha=" + encodeURIComponent(fecha);
		
		var caratula = document.getElementById('caratula').value; caratula = caratula.trim();		
		if(caratula==""){alert("\nERROR: Ingresar Caratula.\n");
			document.getElementById('caratula').focus();
			return;
		} parametros+= "&caratula=" + encodeURIComponent(caratula);
		
		var web = document.getElementById('web').value; web = web.trim();		
		parametros+= "&web=" + encodeURIComponent(web);
	*/
	var edad = document.getElementById('edad').value;		
	parametros+= "&edad=" + encodeURIComponent(edad);
		
	var sexo = document.getElementById('sexo').value; sexo = sexo.trim();			
	parametros+= "&sexo=" + encodeURIComponent(sexo);
		
	var capacitacion = document.getElementById('capacitacion').value; capacitacion = capacitacion.trim();			
	parametros+= "&capacitacion=" + encodeURIComponent(capacitacion);
		
	var ocupacion = document.getElementById('ocupacion').value; ocupacion = ocupacion.trim();	
	parametros+= "&ocupacion=" + encodeURIComponent(ocupacion);
		
	var ecivil = document.getElementById('estadocivil').value; ecivil = ecivil.trim();		
	parametros+= "&e_civil=" + encodeURIComponent(ecivil);
		
	var hijos = document.getElementById('hijos').value;	
	parametros+= "&hijos=" + encodeURIComponent(hijos);
		
	var monto = document.getElementById('monto').value;	
	parametros+= "&monto=" + encodeURIComponent(monto);
		
	var porcentaje = document.getElementById('porcentaje').value;		
	parametros+= "&porcentaje=" + encodeURIComponent(porcentaje);
		
	var tipolesion = document.getElementById('tipolesion').value; tipolesion = tipolesion.trim();		
	parametros+= "&lesion=" + encodeURIComponent(tipolesion);
		
	var secuelas = document.getElementById('secuelas').value; secuelas = secuelas.trim();		
	parametros+= "&secuelas=" + encodeURIComponent(secuelas);
		
	var lugar = document.getElementById('lugar').value; lugar = lugar.trim();		
	parametros+= "&lugar=" + encodeURIComponent(lugar);
		
	var especifico = document.getElementById('especifico').value; especifico = especifico.trim();		
	parametros+= "&especifico=" + encodeURIComponent(especifico);
		
	//alert(parametros);
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmI.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; alert(resp); // return;
			if(resp=="" || resp=="0"){alert("\nERROR al grabar.\n"); }
			else{
				
			}			
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
		
	
}



function verEspecifico(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; 
	var tipo = document.getElementById('lugar').value; tipo = tipo.toLowerCase(); alert(tipo);	
	var especifico = document.getElementById('especifico');
	borraHijos(especifico);
	var opt = document.createElement("option");
	opt.value = " ";
	opt.text = "Seleccionar";	
	try{// for IE earlier than version 8
		especifico.add(opt,especifico.options[null]);
  	}catch(e){especifico.add(opt,null); }
	especifico.style.display = "block";
	var longi = 0;
	switch(tipo){
		case "psiquis": Vector = psiquis; break;
		case "cabeza": Vector = cabeza; break;
		case "sentidos": Vector = sentidos; break;
		case "miembro superior diestro": Vector = miembro_sup; break;
		case "miembro superior no diestro": Vector = miembro_sup; break;
		case "miembro inferior diestro": Vector = miembro_inf; break;
		case "miembro inferior no diestro": Vector = miembro_inf; break;
		case "glandulas": Vector = glandulas; break;
		case "tronco": Vector = tronco; break;
		case "organos": Vector = organos; break;
		default: Vector = ""; especifico.style.display = "none"; break;		
	}	
	longi = Vector.length; //alert(longi);
	
	if(longi>0){
		Vector.sort();
		for(i=0;i<longi;i++){
			var ele = Vector[i];			
			opt = document.createElement("option");
			opt.value = ele;
			opt.text = ele;						
			try{especifico.add(opt,especifico.options[null]);// for IE earlier than version 8
  			}catch(e){especifico.add(opt,null); }	
		}//for			
	}//(longi>0)		
}

function verTribunal(t){
	var nom = ""
	var tri = "";
	switch(t){
		case "1CM1": nom = "Cámara de Apelaciones de Familia - Primera Circunscripción Judicial"; break;		
		case "1CC1": nom = "Primera Cámara en lo Civil - Primera Circunscripción Judicial"; break;		
		case "1CC2": nom = "Segunda Cámara en lo Civil - Primera Circunscripción Judicial"; break;
		case "1CC3": nom = "Tercera Cámara en lo Civil - Primera Circunscripción Judicial"; break;
		case "1CC4": nom = "Cuarta Cámara en lo Civil - Primera Circunscripción Judicial"; break;
		case "1CC5": nom = "Quinta Cámara en lo Civil - Primera Circunscripción Judicial";break;
		default: nom = "ERROR EN TRIBUNAL funcion verTribunal" ; break;		
	}
	document.getElementById('nombreTri').innerHTML = nom;
	document.getElementById('tribunal').innerHTML = t;
	return;
}