// JavaScript Document
//var x = document.getElementById("myBtn");
if (window.addEventListener) {
    window.addEventListener("load", inicio);
} else if (window.attachEvent) {
    window.attachEvent("onclick", inicio);
}

function inicio() {
  $('sonDatos').style.display = "none";
  $('tipo').value = '0';
  $('tipo').addEventListener("change", cbiaTipo);

}

//document.getElementById("myBtn").addEventListener("click", function(){alert("Hello World!"); });



Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});
																 
																 
/*
var x = document.getElementById("myBtn");

$('tipo').onchange = cbiaTipo;
$('numero').onkeypress = soloNumeros;
*/
function cbiaTipo(){		
	var sel = $('tipo').value.toUpperCase(); //alert(sel);
	var tit = $('titulo').innerHTML;
	
	switch(sel) {
		case "0": break;					 
    	case "ACO":
			$('esNum').style.display = "block";
			$('esOrden').style.display = "block";			
			$('numero').focus();
        break;
		default: $('esOrden').style.display = "none"; break;
	} //switch
	
	
	
	/*
	$('subnum').value = "0";
	if(sel=="0"){		
		if(tit=="ELIMINAR" || tit=="CARGAR" || tit=="MODIFICAR"){
			limpiar();
			$('esNum').style.display = "none";
			$('esOrden').style.display = "none";
			$('sonBot').style.display = "none";
			$('esFec').style.display = "none";
			$('esTem').style.display = "none";
		}//if($('titulo').innerHTML=="ELIMINAR"){
	}else{
		$('esNum').style.display = "block";
		//$('esOrden').style.display = "block";
		$('sonBot').style.display = "block";
		/*if(sel=="ACO"){
			$('subnum').style.display = "inline";
			$('numero').style.width ="89.5%";
		}else{//(sel=="ACO")
			$('subnum').style.display = "none";
			$('numero').style.width ="99.5%";		
		}//(sel=="ACO")*/
		/*if(tit=="CARGAR"){			
			$('esFec').style.display = "block";
			$('esTem').style.display = "block";
		}
		$('numero').focus();
	}*/
}

function consultar(n){alert(n); 
	$('sonDatos').style.display = "block";
	ocultarDatos();
	$('esTip').style.display = "block";
	var abm = $('bAbm');
	/*limpiar(); 
	
	
	
	*/
	switch(n) {
    	/*case "a":
        	$('titulo').innerHTML = "CARGAR";			
			abm.value = "Grabar";
        break;
    	case "b":
			$('titulo').innerHTML = "ELIMINAR";
			abm.value = "Buscar";  
        break;
		case "m":
			$('titulo').innerHTML = "MODIFICAR";
			abm.value = "Buscar";			
		break;*/
		case "c": //CONSULTAR
			$('titulo').innerHTML = "BUSCAR";
			$('esNum').style.display = "block";
			
			if($('tipo').value.toUpperCase()=="ACO"){
				$('esOrden').style.display = "block";
			}
			
			
			abm.value = "Buscar";			
			
			$('sonBot').style.display = "block";
		break;
    	default: return; break;
	} //switch
	
	eval('abm.onclick= function(){leerDatos(n)}'); 
	$('tipo').focus();	

}

function ocultarDatos(){
	$('esTip').style.display = "none";
	$('esNum').style.display = "none";
	$('esOrden').style.display = "none";
	$('esFec').style.display = "none";
	$('esTem').style.display = "none";
	$('sonBot').style.display = "none";
	
}

function mostrarDatos(){
	/*$('esTip').style.display = "block";
	$('esNum').style.display = "block";
	$('esFec').style.display = "block";
	$('esTem').style.display = "block";
	$('sonBot').style.display = "block";
	*/
	
}

function limpiar(){
	$('tipo').value = "0";
	$('numero').value = "";
	$('subnum').value = "0";
	$('fecha').value = ""; 
	$('tema').value = "";
	if($('esNum').style.display=="block"){$('numero').focus(); }
	return;
}

function borra(n){	alert(n);
	var estipo = $(n).type; 	alert(estipo);
	
	if(estipo=="select-one"){$(n).value = "0"; }
 	if(estipo=="textarea" || estipo=="text"){$(n).value = ""; }
	
	switch(n) {
    	case "tipo": 
			$('esOrden').style.display="none";
			limpiar(); 
		break;
	}
	
	/*
	if(n=="numero"){
		$(n).value = "";
		$('subnum').value = '0';
	}else{
		if(n=="fecha"){$(n).value = ""; }
		if(estipo=="select-one"){$(n).value = "0"; }
 		if(estipo=="textarea"){$(n).value = ""; }
	}	
	if(estipo!="select-one" && n!="fecha"){$(n).focus(); }
	if(n=="fecha"){$('lanzador').focus();}
	*/
	
	
}


function consultarA(){}	
function cargarA(){}
function modificarA(){}
function borrarA(){}
function grabarA(){}
function editarA(){}
function eliminarA(){}
function buscarA(){}

function leerDatos(n){	//alert(n); 
	var tipo = $('tipo').value;
	var numero = $('numero').value;
	if(numero==""){
			alert("\nIngresar Número.\n");
			$('numero').focus();
			return;
	}
	var subnum =  "";
	subnum = $('subnum').value;
	var fecha = "";
	var tema = "";
	if(n=="a"){	
		fecha = $('fecha').value;
		if(fecha==""){	
			alert("\nIngresar Fecha.\n");
			$('lanzador').focus();
			return;
		}
			
		tema = $('tema').value;
		if(tema==""){	
			alert("\nIngresar Tema.\n");
			$('tema').focus();
			return;
		}
	}//(n=="a")	
	principal(n,'',tipo,numero,subnum,fecha,tema);
}


function principal(accion,idA,tipo,numero,subnum,fecha,tema){
	var parametros = "funcion=principal";
	parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&idA=" + encodeURIComponent(idA); 
	parametros+= "&tipo=" + encodeURIComponent(tipo);
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&subnum=" + encodeURIComponent(subnum);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&tema=" + encodeURIComponent(tema);
	alert(parametros);	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText;  
			resp = resp.trim(); alert(resp); return;
			var r = resp.split("@@");	
			var msg = "";
			/*if(accion=="altaE" || accion=="gestion"){//$can."@@".$afe."@@".$salida;
				limpiaE();
				$('esEjemplar').style.display = "none";
				$('esRespuesta').innerHTML = r[2];				
				buscar("info","","","","","");					
			}//alta
			
			if(accion=="modificaE"){
				var ms = "";
				limpiaE();
				limpiaI();				
				$('esEjemplar').style.display = "none";
				if(r[1]==1){ms ='<div class="aviso">Modificación Exitosa</div>'; }
				$('esRespuesta').innerHTML = ms + r[3];
				
			}//(accion=="modificaE")
			
			if(accion=="editaE"){				
				//$can, $afe, $inventario, $tipo, $tomo, $revista, $titulo, $tema, $autor, $ubicaE, 
				//$editorial, $aaaa, $paginas, $isbn, $idR, $mes, $idE
				var error = false;
				var msg = "\nERROR en function abmE, accion = editaE:\n";
				borraHijos($('esRespuesta'));
				$('esEjemplar').style.display = "block";
				
				var inventario = r[2];
				var tipo = r[3];
				var tomo = r[4];
				var revista = r[5];
				var titulo = r[6];
				var tema = r[7];
				var autor = r[8];
				var ubicaE = r[9];
				var editorial = r[10];
				var aaaa = r[11];
				var paginas = r[12];
				var isbn = r[13];
				var idR = r[14];
				var mes = r[15];
				var idE = r[16];			
				
				if(idE=="" || idE=="0"){msg+= "var. idE = vacia.\n"; error = true; }
				if(inventario=="" || inventario=="0"){msg+="var. inventario = vacia.\n"; error=true; }				
				if(tipo!="Libro" && tipo!="Revista"){msg+= "var. tipo = vacio.\n"; error = true; }
				if(titulo==""){msg+= "var. titulo = vacio.\n"; error = true; }
				if(aaaa==""){msg+= "var. año = 0.\n"; error = true; }
				
				if(error==true){alert(msg); return;	}
				
				$('sTipo').value = tipo;
				veTipo();
				if(tipo=="Revista"){
					if(idR>0){$('sRevistas').value = idR; }
					else{$('sRevistas').value = "otra"; }
					esColeccion();
				}
				if(tomo!=""){$('tomo').value = tomo; }					
								
				if(idR=="" || idR=="0"){
					$('titulo').value = titulo; 
					$('editorial').value = editorial;
					$('sEditorial').innerHTML = editorial
				}
				
				$('inventario').value = inventario;
				$('tema').value = tema;				
				$('ubica').value = ubicaE;
				$('aaaa').value = aaaa;
				$('paginas').value = paginas;
				$('isbn').value = isbn;
				if(mes!="0"){$('mes').value = mes; }
				//Procesar autor
				if(autor.trim()!=""){
					var a = autor.split("##");	
					if(a[0].trim()!=""){$('sAutorD').innerHTML = a[0];}
					if(a[1].trim()!=""){$('sAutor').innerHTML = a[1];}
				}
				accion="modificaE";
				var boton = $('abmE');
				boton.value = "Modificar"
				eval('boton.onclick= function(){validaE(idE,tipo)}'); 					
			}//(accion=="editaE")
					*/
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	

}


//*** EVENTOS 
function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	patron = /^[0123456789]+$/;
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32){return true; }
	return patron.test(te);
}






/*
function ocultaDivs(){
	document.getElementById('esConsulta').style.display = "none";
	document.getElementById('esConsulta').style.visibility = "hidden";
	document.getElementById('resCantidad').style.display = "none";
	document.getElementById('resCantidad').style.visibility = "hidden";
	document.getElementById('resCantidad').innerHTML = "";
	document.getElementById('resConsulta').style.display = "none";
	document.getElementById('resConsulta').style.visibility = "hidden";
	//document.getElementById('esVerTo').style.display = "none";
	//document.getElementById('esVerTo').style.visibility = "hidden";
	document.getElementById('esCargar').style.display = "none";
	document.getElementById('esCargar').style.visibility = "hidden";
	document.getElementById('esBorrar').style.display = "none";
	document.getElementById('resBorra').style.visibility = "hidden";
	document.getElementById('resBorra').style.display = "none";
	document.getElementById('esBorrar').style.visibility = "hidden";
	document.getElementById('esModificar').style.display = "none";
	document.getElementById('esModificar').style.visibility = "hidden";
	document.getElementById('esEditar').style.display = "none";
	document.getElementById('esEditar').style.visibility = "hidden";
	document.getElementById('resEditar').style.display = "none";
	document.getElementById('resEditar').style.visibility = "hidden";
	document.getElementById('resModificado').style.display = "none";
	document.getElementById('resModificado').style.visibility = "hidden";
}

function validaConsulta(){
	var numero = document.getElementById('numero').value;
	var orden  = document.getElementById('sNum').value;
	var tema = document.getElementById('tema').value;
	var promulgacion = document.getElementById('ano1').value;
	var publicacion = document.getElementById('ano2').value;
	if(numero=="" && orden=="0" && tema=="" && promulgacion=="" && publicacion==""){
		alert("\nERROR: Ingresar Algún Dato.\n");
		document.getElementById('numero').focus();
		return;		
	}else{//(numero=="" && orden=="0" && tema=="" && promulgacion=="" && publicacion=="")
		if(numero!=""){
			numero = numero.trim();
			numero = parseInt(numero);
			if(isNaN(numero)!=true){
				if(numero < 0 || numero > 1000000){
					alert("\nERROR: Ingresar Número Válido.\n");
					document.getElementById('numero').focus();
					return;		
				}else{document.getElementById('numero').value = numero;}
			}else{
				alert("\nERROR: Número Es Un Número Mayor a 0.\n");
				document.getElementById('numero').focus();
				return;		
			}
		}//(numero!="")
		
		tema = tema.trim();
		
		if(tema!=""){document.getElementById('tema').value = tema;}		
		
		if(promulgacion!=""){
			promulgacion = promulgacion.trim();
			promulgacion = parseInt(promulgacion);			
			if(isNaN(promulgacion)!=true){
				aa=aactual()
				if(promulgacion > aa || promulgacion < 1900){
					alert("\nERROR: Ingresar Año \nEntre 1900 y " + aa + ".\n");
					document.getElementById('ano1').focus();
					return;		
				}else{document.getElementById('ano1').value = promulgacion;}
			}else{
				alert("\nERROR: Sólo Números En Año de Promulgación");
				document.getElementById('ano1').focus();
				return;		
			}
		}//(promulgacion!="")
		
		if(publicacion!=""){
			publicacion = publicacion.trim();
			publicacion = parseInt(publicacion);
			if(isNaN(publicacion)!=true){
				aa=aactual()
				if(publicacion > aa || publicacion < 1900){
					alert("\nERROR: Ingresar Año \nEntre 1900 y " + aa + ".\n");
					document.getElementById('ano2').focus();
					return;		
				}else{document.getElementById('ano2').value = publicacion; }
			}else{//(publicacion!="")		
				alert("\nERROR: Sólo Números En Año De Pulicación ");
				document.getElementById('ano2').focus();
				return;		
			}		
		}
		var pedido = "consultar"
		buscarAco(pedido);			
	}//(numero=="" && orden=="0" && tema=="" && promulgacion=="" && publicacion=="")
}

function aactual(){
	var miFecha=new Date();
	var aa=miFecha.getYear();
	if (aa < 1000){aa+=1900;}
	return aa;
}


function buscarAco(accion){
	document.getElementById('esProceso').style.display = "block";
	document.getElementById('esProceso').style.visibility = "visible";
	switch(accion){
		case "consultar":
			var numero = document.getElementById('numero').value;
			var orden  = document.getElementById('sNum').value;
			var tema = document.getElementById('tema').value;
			var promulgacion = document.getElementById('ano1').value;
			var publicacion = document.getElementById('ano2').value;
			
			var parametros = "funcion=buscarAco";
			parametros+= "&numero=" + numero;
			parametros+= "&orden=" + encodeURIComponent(orden);
			parametros+= "&tema=" + encodeURIComponent(tema);
			parametros+= "&promulgacion=" + promulgacion;
			parametros+= "&publicacion=" + publicacion;
		break;
		case "verTo":
			var parametros = "funcion=buscarTodo";
		break;		
	}
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscarAco;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscarAco(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			document.getElementById('resCantidad').innerHTML = "";
			document.getElementById('resConsulta').innerHTML = "";
			resp = ajax.responseText;
			re = resp.split("@@");
			var cant = re[0]; //alert(cant);
			var acor = re[1];			
			document.getElementById('esProceso').style.display = "none";
			document.getElementById('esProceso').style.visibility = "hidden";
			if(cant > 0){
				document.getElementById('resConsulta').style.display = "block";
				document.getElementById('resConsulta').style.visibility = "visible";
				document.getElementById('resCantidad').style.display = "block";
				document.getElementById('resCantidad').style.visibility = "visible";
				document.getElementById('resCantidad').innerHTML = "Encontradas: "+cant;
				document.getElementById('resConsulta').innerHTML = acor;
			}else{alert("NO EXISTEN COINCIDENCIAS");}//cant > 0
		}
	}
}


function validaGrabar(){
	var numero = document.getElementById('carNumero').value; //alert(numero);
	var orden = document.getElementById('carSNum').value;
	var promulga = document.getElementById('fecha1').value;
	var publica = document.getElementById('fecha2').value;
	var tema = document.getElementById('carTema').value;
	if(numero==""){
		alert("\nERROR: Ingresar Número.\n");
		document.getElementById('carNumero').focus();
		return;
	}else{//(numero=="")
		numero = numero.trim();
		 document.getElementById('carNumero').value = numero;
		if(publica==""){
			alert("\nERROR: Ingresar Fecha de Publicación.\n");
			document.getElementById('fecha2').focus();
			return;
		}else{//(promulga=="")
			if(tema==""){
				alert("\nERROR: Ingresar Tema.\n");
				document.getElementById('carTema').focus();
				return;
			}else{//(tema=="")
				tema = tema.trim();
				document.getElementById('carTema').value = tema;
				grabarAco();
			}//(tema=="")
		}//(promulga=="")
	}//(numero=="")	
}

function grabarAco(){
	var numero = document.getElementById('carNumero').value;
	var orden = document.getElementById('carSNum').value;
	var promulga = document.getElementById('fecha1').value;
	var publica = document.getElementById('fecha2').value;
	var tema = document.getElementById('carTema').value;
	
	var parametros;
	parametros = "funcion=grabar";
	parametros+= "&numero=" + numero;
	parametros+= "&orden=" +  encodeURIComponent(orden);
	parametros+= "&promulga=" +  encodeURIComponent(promulga);
	parametros+= "&publica=" +  encodeURIComponent(publica);
	parametros+= "&tema=" +  encodeURIComponent(tema);//alert(parametros);
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabarAco;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
}

function eGrabarAco(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			//document.getElementById('resCantidad').innerHTML = "";
			//document.getElementById('resConsulta').innerHTML = "";
			resp = ajax.responseText;
			//alert(resp);
			re = parseInt(resp);
			//alert(re);return;
			if(resp==1){				
				document.getElementById('esCargar').style.display = "none";
				document.getElementById('esCargar').style.visibility = "hidden";				
				ultimoId();//consultar id del último registro grabado;
			}
		}
	}
}

function ultimoId(){//id último registro
	var parametros = "funcion=ultimoId";ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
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
			//document.getElementById('resCantidad').innerHTML = "";
			//document.getElementById('resConsulta').innerHTML = "";
			resp = ajax.responseText;
			//alert(resp);
			re = resp.split("@@");
			var cant = re[0]; cant=parseInt(cant);
			var acor = re[1];			
			document.getElementById('esProceso').style.display = "none";
			document.getElementById('esProceso').style.visibility = "hidden";
			if(cant==1){				
				document.getElementById('resConsulta').innerHTML = "";
				document.getElementById('resConsulta').style.display = "block";
				document.getElementById('resConsulta').style.visibility = "visible";
				document.getElementById('resCantidad').innerHTML = "";
				document.getElementById('resCantidad').style.display = "block";
				document.getElementById('resCantidad').style.visibility = "visible";
				document.getElementById('resCantidad').innerHTML = "<hr>GRABACIOÓN EXITOSA <hr><br>";
				document.getElementById('resConsulta').innerHTML = acor;				
			}else{alert("\nERROR: Más de un registro con el mismo id.\n");}//cant == 1				
		}
	}
}

function validarBorra(){
	var numero = document.getElementById('borNumero').value;
	var orden = document.getElementById('borSNum').value;
	if(numero==""){
		alert("\nERROR: Ingresar Número.\n");
		document.getElementById('borNumero').focus();
		return;	
	}else{
		var accion = "borrar";
		buscaNumero(accion);
	}
}

function buscaNumero(accion){
	switch(accion){
		case "borrar":
			var numero = document.getElementById('borNumero').value;
			var orden = document.getElementById('borSNum').value;
		break;
		case "modificar":
			var numero = document.getElementById('modNumero').value;
			var orden = document.getElementById('modSNum').value;
		break;
		//case "modificado":
			//var numero = document.getElementById('ediNumero').value;
			//var orden = document.getElementById('ediSNum').value;
		//break;
		default: alert("ERROR EN EL NAVEGADOR. REINICIAR"); return; break;
	}
	
	var parametros = "funcion=buscaNumero";
	parametros+= "&numero=" + numero;
	parametros+= "&orden=" + orden;
	parametros+= "&accion=" + accion;
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscarNumero;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
}

function eBuscarNumero(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			document.getElementById('resCantidad').innerHTML = "";
			document.getElementById('resBorra').innerHTML = "";
			resp = ajax.responseText;
			re = resp.split("@@");
			var cant = re[0]; //alert(cant);
			var acor = re[1];			
			document.getElementById('esProceso').style.display = "none";
			document.getElementById('esProceso').style.visibility = "hidden";
			if(cant > 0){				
				document.getElementById('resCantidad').style.display = "block";
				document.getElementById('resCantidad').style.visibility = "visible";
				document.getElementById('resCantidad').innerHTML = "Encontradas: "+cant;
				document.getElementById('resBorra').style.display = "block";
				document.getElementById('resBorra').style.visibility = "visible";
				document.getElementById('resBorra').innerHTML = acor;
			}else{alert("NO EXISTEN COINCIDENCIAS");}//cant > 0
		}
	}
}

function borraAcordada(id){
	var parametros = "funcion=borraAcordada";
	parametros+= "&id=" + id; //alert(parametros);
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBorraAcordada;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}		
}

function eBorraAcordada(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			document.getElementById('resCantidad').innerHTML = "";
			document.getElementById('resBorra').innerHTML = "";
			resp = ajax.responseText;
			re = parseInt(resp);
			//alert(re);
			if(re==1){
				alert("\nELIMINACIÓN EXITOSA.\n");				
				var accion = "borrar";
				buscaNumero(accion);
			}else{alert("\nERROR AL ELIMINAR.\n");}
		}
	}
}

function validarModifica(){
	var numero = document.getElementById('modNumero').value;
	var orden = document.getElementById('modSNum').value;
	if(numero==""){
		alert("\nERROR: Ingresar Número.\n");
		document.getElementById('modNumero').focus();
		return;	
	}else{
		var accion = "modificar";
		buscaNumero(accion);
		//document.getElementById('esModificar').style.display = "none";
		//document.getElementById('esModificar').style.visibility = "hidden";
	}
}

function editaAcordada(id){
	document.getElementById('esEditar').style.display = "block";
	document.getElementById('esEditar').style.visibility = "visible";
	document.getElementById('resBorra').style.display = "none";
	document.getElementById('resBorra').style.visibility = "hidden";
	document.getElementById('id_acordada').value = "";
	var parametros = "funcion=editaAcordada";
	parametros+= "&id=" + id; //alert(parametros);
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEditaAcordada;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}		
}

function eEditaAcordada(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			document.getElementById('esModificar').style.display = "none";
			document.getElementById('esModificar').style.visibility = "hidden";
			document.getElementById('resCantidad').innerHTML = "";
			document.getElementById('resBorra').innerHTML = "";
			resp = ajax.responseText;
			//$cant."@@".$id."@@".$numero."@@".$tema."@@".$promulgacion."@@".$publicacion;
			re = resp.split("@@");
			var cant = re[0]; cant = parseInt(cant); //alert(cant);
			var id = re[1];	id = parseInt(id);
			var numero = re[2];			
			var orden = re[3];			
			var tema = re[4];			
			var promulgacion = re[5];			
			var publicacion = re[6];			
			if(cant==1){
				document.getElementById('id_acordada').value = id;
				document.getElementById('ediNumero').value = numero;
				document.getElementById('ediSNum').value = orden;
				document.getElementById('ediTema').value = replaceChars(tema);
				document.getElementById('ediFecha1').value = promulgacion;
				document.getElementById('ediFecha2').value = publicacion;
			}			
		}
	}
}

function validaModifi(){
	var numero = document.getElementById('ediNumero').value; //alert(numero);
	var orden = document.getElementById('ediSNum').value; //alert(orden);
	var publicacion = document.getElementById('ediFecha2').value; //alert(publicacion);
	var tema = document.getElementById('ediTema').value; //alert(tema);
	var promulgacion = document.getElementById('ediFecha1').value; //alert(promulgacion);
	if(numero==""){
		alert(".\nERROR: Ingresar Número.\n");
		document.getElementById('ediNumero').focus();
		return;
	}else{//(numero=="")
		numero = numero.trim();
		document.getElementById('ediNumero').numero;
		if(tema==""){
			alert(".\nERROR: Ingresar Tema.\n");
			document.getElementById('ediTema').focus();
			return;
		}else{//(tema=="")
			tema = tema.trim();
			document.getElementById('ediTema').value = tema;
			if(publicacion==""){
				alert(".\nERROR: Ingresar Fecha Publicación.\n");
				document.getElementById('ediFecha2').focus();
				return;
			}else{//(publicacion=="")
				document.getElementById('esModificar').style.display = "none";
				document.getElementById('esModificar').style.visibility = "hidden";
				document.getElementById('esEditar').style.display = "none";
				document.getElementById('esEditar').style.visibility = "hidden";
				modificaAco()
			}//(publica=="")
		}//(tema=="")
	}//(numero=="")
}

function modificaAco(){
	document.getElementById('esEditar').style.display = "none";
	document.getElementById('esEditar').style.visibility = "hidden";	
	
			
	var id = document.getElementById('id_acordada').value; //alert(numero);
	if(id==""){alert("ERROR: id_acordada desconocido");return;}
	var numero = document.getElementById('ediNumero').value; //alert(numero);
	var orden = document.getElementById('ediSNum').value; //alert(orden);
	var publicacion = document.getElementById('ediFecha2').value; //alert(publicacion);
	var tema = document.getElementById('ediTema').value; //alert(tema);
	var promulgacion = document.getElementById('ediFecha1').value; //alert(promulgacion);
	
	var parametros = "funcion=modificaAco";
	parametros+= "&id=" + id;
	parametros+= "&numero=" + numero;
	parametros+= "&orden=" + encodeURIComponent(orden);
	parametros+= "&publicacion=" + publicacion;
	parametros+= "&tema=" + encodeURIComponent(tema);
	parametros+= "&promulgacion=" + promulgacion;
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eModificaAco;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}		
}

function eModificaAco(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}	
	if(ajax.readyState==4){		
		if(ajax.status==200){
			document.getElementById('esEditar').style.display = "none";
			document.getElementById('esEditar').style.visibility = "hidden";
			document.getElementById('resCantidad').innerHTML = "";
			document.getElementById('resBorra').innerHTML = "";
			resp = ajax.responseText; //alert(resp);
			var re = parseInt(resp);
			if(re==1){
				alert("\nMODIFICACÓN EXITOSA.\n");
				var id = document.getElementById('id_acordada').value;
				if(id!="" && id > 0){buscaId(id);}
				else{alert("\nERROR: Imposible actualizar datos.\n");}				
			}else{
				if(re==0){
					alert("\nNo se han realizado cambios.\n");
					var id = document.getElementById('id_acordada').value;
					if(id!="" && id > 0){buscaId(id);}
					else{alert("\nERROR: Imposible actualizar datos.\n");}		
				}
			}
			//$cant."@@".$id."@@".$numero."@@".$tema."@@".$promulgacion."@@".$publicacion;
			//re = resp.split("@@");
		}
	}
}

function buscaId(id){
	var parametros = "funcion=buscaId";
	parametros+= "&id=" + id;
	
	document.getElementById('esProceso').style.display = "block";
	document.getElementById('esProceso').style.visibility = "visible";
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/acordadas.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaId;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}		
}

function eBuscaId(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}	
	if(ajax.readyState==4){		
		if(ajax.status==200){			
			resp = ajax.responseText; //alert(resp);
			re = resp.split("@@");
			var cant = re[0]; 
			cant = parseInt(cant);//alert(cant);
			var acor = re[1];			
			document.getElementById('esProceso').style.display = "none";
			document.getElementById('esProceso').style.visibility = "hidden";
			if(cant==1){			
				document.getElementById('id_acordada').value="";
				document.getElementById('resCantidad').style.display = "block";
				document.getElementById('resCantidad').style.visibility = "visible";
				document.getElementById('resCantidad').innerHTML = "<hr>Acordada Modificada<hr><br>";
				document.getElementById('resModificado').style.display = "block";
				document.getElementById('resModificado').style.visibility = "visible";
				document.getElementById('resModificado').innerHTML = acor;
			}else{alert("ERROR al actualizar");}//cant > 0
		}
	}
}
/*



re = resp.split("@@");
			var cant = re[0]; //alert(cant);
			var acor = re[1];			
			document.getElementById('esProceso').style.display = "none";
			document.getElementById('esProceso').style.visibility = "hidden";
			if(cant > 0){				
				document.getElementById('resCantidad').style.display = "block";
				document.getElementById('resCantidad').style.visibility = "visible";
				document.getElementById('resCantidad').innerHTML = "<hr>Encontradas: "+cant+"<hr><br>";
				document.getElementById('resBorra').style.display = "block";
				document.getElementById('resBorra').style.visibility = "visible";
				document.getElementById('resBorra').innerHTML = acor;
			}else{alert("NO EXISTEN COINCIDENCIAS");}//cant > 0
			
			
function verFal(){
	var fecha = document.getElementById('hFecha').value; 
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/fallos.php?funcion=verFal&fecha="+fecha;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eVerFal;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}

function eVerFal(){
	if(XMLHttp.readyState==4){
		if(XMLHttp.status==200){
			resp = XMLHttp.responseText;		
			re = resp.replace(/\n/g, "");
			document.getElementById('sonFallos').innerHTML = "";
			if(re!="0"){
				var tit = '<span style="font-weight:bold;text-decoration:underline;font-size:130%;">'
				tit += 'FALLOS</span><br><br>';
				document.getElementById('sonFallos').innerHTML = tit+re;
			}
			
			document.getElementById('espera').style.visibility = "hidden";
			document.getElementById('espera').style.display = "none";
		}
	}
	return;
}

function abrirFal(id){
	// if(ventana_secundaria){ventana_secundaria.close();}
	 var URL = "fallo.php?id=" + id;
	 //guardo la referencia de la ventana para poder utilizarla luego
	 ventana_secundaria = window.open(URL,"miventana","width=750,height=500,top=25,left=5,menubar=yes,directories=no,location=yes,status=no,toolbar=no,scrollbars=yes")
}

function buscaFal(id){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/fallos.php?funcion=buscaFal&id="+id;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscaFal;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}	
}

function eBuscaFal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		re = resp.replace(/\n/g, "");
		re = re.split("@");
		var datos = re[0];
		var texto = re[1];
		document.getElementById('sonDatos').innerHTML = datos;
		document.getElementById('esTexto').innerHTML = texto;
	}
}
*/