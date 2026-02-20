<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="es">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BIBLIOTECA - ANEXO</title>

<link rel="stylesheet" href="css/revistas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/revistas.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>
<style>
/*http://stackoverflow.com/questions/23688025/making-a-simple-tooltip-with-only-html-css-and-js*/

b{font-weight:bold; font-size:inherit; color:inherit; }

label{color:#3D6172; font-size:12px; font-weight:normal; }

.dato{padding:5px 4px 1px 5px; }
.tipo{font-size:12px; font-weight:bold; }
.titu{font-size:100%; font-weight:bold; text-transform:uppercase; }
.renglon{font-weight:bold; font-size:14px; }

.dere{text-align:right; }


.dere a, dere a:link, .dere a:hover, .dere a:visited, .dere a:active
{background-color:#EFECDE; padding:5px 7px; font-size:12px; text-decoration:none; color:#000000; }
.dere a:hover{color:#000099; }

#temas .dato{font-size:14px; }
#neoTema{background-color:#CAD8E9; }

.cuadroNeoT{padding:1% 10%; }
/*#neoTema{display:none; }*/

.subcolumns{padding:10px 5px; }
.bordes{border:1px solid #CCCCCC; }
.c15r .subc input{width:80%; }
.c05l .subc input{width:80%; }



.rojo{color:#FF0000; }

.cuadroNeoT div.subcolumns{padding:5px 5px 1px 5px; }

.cuadroNeoT label{font-weight:bold;}
input#apellidoT, input#nombreT, input#pagina, input#revista{width:98%; }
textarea#tituloT, textarea#temaRef, textarea#observacionesT{width:99%; font-size:14px; }

.boton{font-size:12px; margin-top:16px; background-color:transparent;}

.cuadroNeoT #autorT div{padding:3px 5px 1px 10px; font-size:14px; font-weight:bold; }
.cuadroNeoT #autorT .rojo a{color:#FF0000; text-decoration:none; }
.cuadroNeoT #autorT .rojo a:hover{color:#FF6633;}

input#b_grabaT, input#b_limpiaT, input#b_cancelaT{font-size:14px; width:20%; }
</style>

</head>
<body> 
<div id="menuD" class="fixed"></div>
<a name="arriba" id="arriba"></a>	
<div id="top">
	<div id="menuH">menuH</div>
</div><!--top-->

<div id="cuerpo">
  <div id="contenido">
  	<div id="datos">
		<div class="subcolumns">
			<div class="c100l">
				<div class="subc">
					<label for="inventario">Inventario: </label><input id="inventario" type="text">
					<input name='limpiar' type='button' value='X' onClick='borra("inventario")'>
				</div><!--subc-->
			</div><!--c100l-->
		</div><!--subcolumns-->
	</div><!--id="datos"-->
	<div id="esListado">Es listado</div>		
		
	
	<!---------------------------------->
	<!--
	<div id="neoTema" class="subcolumns" >
		<div class="c100l">
			<div class="cuadroNeoT">							
				<div class="subcolumns">
					<div class="c45l"><label>P&aacute;gina</label><br>
						<input type="text" id="pagina" ></div>
					<div class="c45l"><label>Revista</label><br>
						<input type="text" id="revista" ></div>
					<div class="c10r"><div class="subl"><input type="button" value=" x " class="boton" ></div></div>
				</div>				
				<div class="subcolumns">
					<div class="c90l"><label>Tema: </label><br>
						<textarea id="tituloT" name="tituloT"></textarea></div>
					<div class="c10r"><div class="subl"><input type="button" value=" x " class="boton" ></div></div>					
				</div>
				<div class="subcolumns">
					<div class="c45l"><label>Apellido</label><br>
						<input type="text" id="apellidoT" name="apellidoT"> 
					</div>					
					<div class="c45l"><label>Nombre</label><br>
						<input type="text" id="nombreT" name="nombreT"> 
					</div>
					<div class="c10r"><div class="subl">
						<input type="button" onClick="agregaAut('tem')" value=" + " class="boton" >						
					</div></div>
				</div>				
				<div id="autorT"></div>
				<div class="subcolumns">
					<div class="c90l"><label>Tema de Referencia</label><br>
						<textarea id="temaRef" rows="1" cols=""></textarea></div>
					<div class="c10r"><div class="subl"><input type="button" value=" x " class="boton" ></div></div>
				</div>							
				<div class="subcolumns">
					<div class="c90l"><label>Observaciones</label><br>
						<textarea id="observacionesT" rows="1" cols=""></textarea></div>	
					<div class="c10r"><div class="subl"><input type="button" value=" x " class="boton" ></div></div>
				</div>				
				<div class="subcolumns">
					<div class="c90l"><div class="subc"><br>
						<input id="b_grabaT" type="button" value="Grabar" onClick="validaT()">
						<input id="b_limpiaT" type="button" value="Limpiar" onClick="limpiaT()">
						<input id="b_cancelaT" type="button" value="Cancelar" onChange="cancelaT()">
					</div></div>
					<div class="c10r">&nbsp;</div>
				</div>
			</div>
		</div>
	</div>
	-->
	
	
	
  </div><!--contenido-->

	<div id="pie"> </div>
</div><!--cuerpo-->
<a name="abajo" id="abajo"></a>

<script>
window.onload = function(){	
	$('inventario').onkeypress = soloNumeros
	
	$('inventario').onkeyup = function(event){
		var evento = window.event || event; //alert(evento);
		var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
			if(tecla==13){
				var inv = $('inventario').value;
				var accion = "listar"
				if(inv>0){buscaUnidad(inv,accion); }
			}
	}
}

function vectorHabiles(){
	var textos = $('temas').getElementsByTagName("INPUT");
	var Habiles = [];
	for(i=0;i<textos.length;i++){
		if(textos[i].type == "text" && textos[i].disabled == false){
			var habil = textos[i].id; 
			Habiles.push(habil);   
		}
	}//for
	return Habiles;
}

function actualT(event,inventario){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); //return;
	var revista = $(id).value.trim();
	
	if(tecla==13){		
		if(revista==""){
			var habiles = [];
			habiles = vectorHabiles();
			if(habiles.length>1){
				var po = habiles.indexOf(id); 
				if((po + 1)<habiles.length){
					var sigue = habiles.indexOf(id) + 1;
					var mfn = habiles[sigue];
					$(mfn).focus();
				}
			}
		}
		
		if(revista!="" && id!=""){//alert("grabar"); 
			$(id).disabled = true;
			var R = id.split("_");
			var mfn = R[1].trim();
			var accion = "actualizar";
			var lab = "lab_" + mfn;
			$(lab).innerHTML = "Grabando"; //return;
			abmT(mfn,inventario,'',revista,'','','','',accion);
		}
	}//(tecla ==13)
}


function saltaT(event) {
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	
	var valor = $(id).value.trim();
	
	if(tecla==13 && valor==""){
		var textos = $('temas').getElementsByTagName("INPUT");
		var habiles = [];
		for(i=0;i<textos.length;i++){
			if(textos[i].type == "text" && textos[i].disabled == false){
				var habil = textos[i].id; 
				habiles.push(habil);   
			}
		}//for
		if(habiles.length>1){
			var po = habiles.indexOf(id); 
			if((po + 1)<habiles.length){
				var sigue = habiles.indexOf(id) + 1;
				var mfn = habiles[sigue];
				$(mfn).focus();
			}else{//$(id).blur();				
			}
		}	
	}//(tecla==13)	
	
}


function borra(id){
	$(id).value = "";
	$(id).focus();
	if(id=="inventario"){borraHijos($('esListado'));}
	 	
	return;
}

function borraPR(){
	$('pagina').value = "";
	$('revista').value = "";
	$('pagina').focus();
	return;
}

function limpiaT(){
 	var textos = $('neoTema').getElementsByTagName("INPUT");
	for(i=0;i<textos.length;i++){if(textos[i].type == "text"){textos[i].value = ""; } }
	var areas = $('neoTema').getElementsByTagName("TEXTAREA");
	for(i=0;i<areas.length;i++){areas[i].value = ""; }
	if($('autorT')){borraHijos($('autorT')); }
	return;
}

function canceT(inventario){
	//alert(inventario);
	limpiaT();
	borraHijos($('esListado'));
	if(inventario>0){buscaUnidad(inventario,"listar"); }
}
/*$('apellidoT').onkeyup = function(event){
		var evento = window.event || event; //alert(evento);
		var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
		if(tecla==13){$('nombreT').focus();	}	
	}
/*
$('nombreT').onkeyup = function(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	if(tecla==13){agregaAut('tem');	}	
}

$('pagina').onkeypress = soloNumeros
$('pagina').onkeyup =function(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	if(tecla==13){$('revista').focus();	}	
}

$('revista').onkeyup =function(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	if(tecla==13){$('tituloT').focus();	}	
}
*/

function validaT(mfn,inventario,accion){
	var pagina = $('pagina').value.trim();
	$('pagina').value = pagina;
	if(pagina==""){
		alert("\nERROR: Ingresar Página.\n");
		$('pagina').focus(); return;		
	}		
	var revista = $('revista').value.trim();
	$('revista').value = revista;
	var tituloT = $('tituloT').value.trim().toUpperCase(); 
	if(tituloT==""){	
		alert("\nERROR: Ingresar Tema.\n");
		$('tituloT').focus(); return;
	}
	$('tituloT').value = tituloT;
	var apeNomT = "";
	var apellidoT = $('apellidoT').value.trim();
	if(apellidoT!=""){
		apellidoT = apellidoT.toUpperCase();
		var nombreT = $('nombreT').value.trim();
		if(nombreT!=""){
			nombreT = nombreT.capitalizar();
			apeNomT = apellidoT + ", " + nombreT;
		}		
	}		
	var autorT = $('autorT').innerHTML;
	if(autorT!=""){autorT = elegidos("autorT");	}
	if(autorT!=""){
		if(apeNomT!=""){autorT = apeNomT + " - " + autorT; }
	}else{
		if(apeNomT!=""){autorT = apeNomT;}
		else{autorT=""; }
	}
	var temaRef = $('temaRef').value.trim().toUpperCase();
	$('temaRef').value = temaRef;
	var observaciones = $('observacionesT').value.trim();
	$('observacionesT').value = observaciones; 
	abmT(mfn,inventario,pagina,revista,tituloT,autorT,temaRef,observaciones,accion);
}
	
	
function abmT(mfn,inventario,pagina,revista,titulo,autor,tema,observaciones,accion){
	if(accion==""){alert("RE MAL"); return; }
	var parametros = "funcion=abmT";
	parametros+= "&mfn= " + encodeURIComponent(mfn);
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	parametros+= "&pagina=" + encodeURIComponent(pagina);	
	parametros+= "&revista=" + encodeURIComponent(revista);
	parametros+= "&titulo=" + encodeURIComponent(titulo);		
	parametros+= "&autor=" + encodeURIComponent(autor);
	parametros+= "&tema=" + encodeURIComponent(tema);	
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);
	parametros+= "&accion=" + encodeURIComponent(accion);		
	alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/revistas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);  //return;
			//var r = resp.split("@@");
			if(accion=="actualizar"){
				if(resp==1){buscaUnidad(inventario,"listar"); }
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 
	
	
}

function buscaUnidad(inventario,accion){
	if(accion=="listar"){
		var parametros = "funcion=busca";		
	}
	parametros+= "&accion=" + accion;
	parametros+= "&inventario=" + inventario;
	//alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/revistas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			//var r = resp.split("@@");
			if(resp!=""){
				$('esListado').innerHTML = resp;
				//*******************************************************************
				//** Colocar el foco en el primer texto habilitado si es que existe		
				//*******************************************************************
				if(!$('temas')){return; }
				var textos = $('temas').getElementsByTagName("INPUT");
				var habiles = [];
				var habiles = vectorHabiles();
					
				if(habiles.length>0){
					var idaux = habiles[0]; 
					$(idaux).focus();
				}	
				
				 
			}//(resp!="")
			else{$('esListado').innerHTML = "Sin Coincidencias"; }
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}

function agregaTema(inventario){
	//alert(mfn+','+inventario);
	if($('temas')){ $('temas').parentNode.removeChild($('temas')); }
	if($('encabezaT')){$('encabezaT').style.display = "none"; }
	if($('neoTema')){
		$('neoTema').style.display = "block";
		$('apellidoT').focus();
	}
	if($('b_grabaT')){
		var b = $('b_grabaT');
		b.value = "Grabar";	
		eval('b.onclick= function(){validaT(\"\",\"" + inventario + "\",\"altaT\")}');
		
		
	}else{alert("SUPER ERROR"); return; }
		
}


</script>

</body>
</html>
