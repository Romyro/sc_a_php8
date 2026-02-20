<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BIBLIOTECA - ANEXO</title>
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/ejemplares.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>

<style>

#info{text-align:right; padding:3px 5px; }
.subcolumns{padding:3px 0; }
select, input{font-size:12px; }
.subcolumns div select{width:97.4%; }
.subcolumns div input{width:97.1%;}
#editorial{width:48.5%; }
#sEditorial{margin-left:10px; }
.subcolumns div textarea {width:97.1%; }
#aaaa, #mes{width:94.4%; }
#ubica, #tomo{width:94.1%; }
.subcolumns div input.boton{width:30%; }
.botonera{margin:10px 0; padding:10px 0; text-align:center; border-top:1px solid #000000; }

#ManejaAutor{padding:15px 5px; border:1px solid #7F9DB9; }
#ManejaAutor legend{padding:0 10px 0 5px; font-size:13px; font-weight:bold; }
#ManejaAutor input{margin-bottom:5px; }
#ManejaAutor input.boton{margin-top:5px; width:32%;  }
</style>
</head>

<body>
<div id="top">
	<img src="/biblioteca/interno/axo1/images/logo.png">
	<div id="menuH"> menuH</div><div id="menuH2"><a onClick='SabmC("alta")'>Altas</a> <a onClick='SabmC("baja")'>Bajas</a> <a onClick='SabmC("modifica")'>Modificaciones</a> </div>
</div><!--top-->

<div id="cuerpo">
<div id="contenido">
	<h1>COLECCIONES</h1>
	<div id="info"><label>&Uacute;ltimo inventario: </label><span id="infoInv"></span> | <label>&Uacute;ltima ubicaci&oacute;n: </label><span id="infoUbi"></span></div>
	
	
	<div id="busInv">
		<div class="subcolumns"><div class="c100l"><label>Inventario</label>
		<br><input id="bus_inventario" type="text"></div></div>
		
		<div class="subcolumns botonera" >
			<div class="c100l">
				<input name="Buscar" type="button" value="Buscar" class="boton" id="botBus">
				<input type="button" value="Limpiar" class="boton" >
				<input name="Cancelar" type="button" value="Cancelar" class="boton">
		</div></div>
	</div><!--id=esInv-->
	
	
	
	<div id="esRevista">
		
		<div id="esCol" class="subcolumns"><div class="c100l"><label>Revista</label><br>	
			<select id="sRevistas" onChange="esColeccion()" >
				<option selected="selected" value="0">Seleccionar</option>
				<option value='3'>COLECCION TEMAS DE DERECHO LABORAL | ERREPAR</option>
				<option value='5'>COMPENDIO JURIDICO | ERREPAR</option>
				<option value='6'>COMPENDIO JURIDICO TEMAS DE DERECHO LABORAL | ERREPAR</option>
				<option value='7'>CONSULTOR TRIBUTARIO | ERREPAR</option>
				<option value='15'>CONVENIOS COLECTIVOS DE TRABAJO | LA LEY</option>
				<option value='8'>DOCTRINA LABORAL Y PREVISIONAL | ERREPAR</option>
				<option value='11'>INFOJUS - DERECHO DEL TRABAJO | MINISTERIO DE JUSTICIA Y DERECHOS HUMANOS</option>
				<option value='16'>LA REVISTA DEL FORO DE CUYO | EDICIONES DIKE</option>
				<option value='9'>LIQUIDACION DE SUELDOS | ERREPAR</option>
				<option value='10'>REVISTA DERECHO DEL TRABAJO | LA LEY</option>
				<option value='1'>REVISTA DERECHO LABORAL Y SEGURIDAD SOCIAL | ABELEDO - PERROT</option>
				<option value='14'>REVISTA DE DERECHO LABORAL | RUBINZAL - CULZONI</option>
				<option value='2'>TRABAJO Y SEGURIDAD SOCIAL | EL DERECHO</option>
				<option value='otra'>OTRA...</option>
			</select>		
			</div>
		</div><!--id=esCol-->
		<div id="esInv" class="subcolumns"><div class="c100l"><label>Inventario</label>
			<br><input id="inventario" type="text"></div>
		</div><!--id=esInv-->
		<div id="esEdi" class="subcolumns"><div class="c100l"><label>Editorial</label><br>
			<input id="editorial" type="text"><label id="sEditorial"></label><br>
			<div id="listaEditoriales"></div>
		</div>
		</div><!--esEdi-->
		<div id="esTit" class="subcolumns"><div class="c100l"><label>T&iacute;tulo</label><br>
			<input id="titulo" type="text"></div>
		</div><!--esTit-->	
		<div id="esTem" class="subcolumns"><div class="c100l"><label>Tema</label><br>			
			<textarea id="tema" cols="" rows=""></textarea></div>
		</div><!--esTit-->	
		
		<div id="esDir" class="subcolumns"><div class="c100l"><label>Director/s</label><br>
			<input id="director" type="text"></div>
		</div><!--esCoor-->	
		<div class="subcolumns" id="liautorD">
			<div class="c50l"><div class="subcl"><div id="listaAutorD"></div></div></div>
			<div class="c50r"><div class="subcl"><ul id="sAutorD"></ul></div></div>			
		</div>
		
		<div id="esCoor" class="subcolumns"><div class="c100l"><label>Coordinador/s</label><br>
			<input id="coordinador" type="text"></div>
		</div><!--esCoor-->	
		
		<div class="subcolumns" id="liautorC">
			<div class="c50l"><div class="subcl"><div id="listaAutorC"></div></div></div>
			<div class="c50r"><div class="subcl"><ul id="sAutorC"></ul></div></div>			
		</div>
			
		
		<div id="esAut" class="subcolumns"><div class="c100l"><label>Autor/s</label><br>
			<input id="autor" type="text"></div>
		</div><!--esAut-->	
		<div class="subcolumns" id="liautor">
			<div class="c50l"><div class="subcl"><div id="listaAutor"></div></div></div>
			<div class="c50r"><div class="subcl"><ul id="sAutor"></ul></div></div>			
		</div>
		
		
		
		
		
		
		<div id="esFec" class="subcolumns">
			<div class="c50l"><label>A&ntilde;o</label><br><select id="aaaa"></select></div>
			<div class="c50r"><label>Mes</label><br><select id="mes"></select></div>
		</div>
		<div id="esRen" class="subcolumns">
			<div class="c50l"><label>Ubicaci&oacute;n</label><br><input id="ubica" type="text"></div>
			<div class="c50r"><label id="tor">Revista</label><br><input id="tomo" type="text"></div>	
		</div> <!--tor = tomo o revista -->		
		<div id="esIsb" class="subcolumns"><div class="c100l"><label>Isbn / Issn</label><br>			
			<input id="isbn" type="text"></div>
		</div><!--esObs-->			
		<div id="esObs" class="subcolumns"><div class="c100l"><label>Observaciones</label><br>			
			<textarea id="observaciones" cols="" rows="1"></textarea></div>
		</div><!--esObs-->			
		<div class="subcolumns botonera" >
			<div class="c100l">
				<input id="abmC" name="Grabar" type="button" value="Grabar" class="boton">
				<input type="button" value="Limpiar" class="boton" onClick="limpiaC();">
				<input name="Cancelar" type="button" value="Cancelar" class="boton">
		</div></div>
		
	</div><!--esRevista-->
	<div id="esRespuesta"></div>
	
	<div id="esIndice">
		<div class="subcolumns" id="idE"><div class="c100l"><label>id_ejemplar</label>
			<br><input type="text" id="id_ejemplar" disabled=""></div>
		</div>
		<div class="subcolumns" id="esinAut">
			<div class="c100l"><label>Autor</label><br><input type="text" id="in_autor"></div>
		</div>	
		<div class="subcolumns" id="listainautor">
				<div class="c50l"><div class="subcl"><div id="listaAutorI"></div></div></div>
				<div class="c50r"><div class="subcl"><ul id="sAutorI"></ul></div></div>			
		</div>
		
		
		<div class="subcolumns" id="esPag"><div class="c100l">
			<label>P&aacute;gina</label><br><input type="text" id="pagina"></div>
		</div>
		<div class="subcolumns" id="esinTit"><div class="c100l">
			<label>T&iacute;tulo</label><br><input type="text" id="in_titulo"></div>
		</div>
		<div class="subcolumns" id="esinTem"><div class="c100l"><label>Tema</label><br>			
			<textarea rows="1" cols="" id="in_tema"></textarea></div>
		</div>
		
		<div class="subcolumns botonera" >
			<div class="c100l">
				<input id="b_abmI" name="Grabar" type="button" value="Grabar" class="boton" onClick="abmI()">
				<input type="button" value="Limpiar" class="boton" onClick="limpiaI();">
				<input name="Cancelar" type="button" value="Cancelar" class="boton">
		</div></div>
	</div><!--esIndice-->
	
</div><!--contenido-->

</div><!--cuerpo-->
<div id="pie"><p>© </p></div>

<script type="text/javascript" language="javascript">
window.onload = function(){		
	limpiaC();	
	buscar("info","","","","","");	
	$('titulo').disabled = true;
	$('editorial').disabled = true;
	$('esTem').style.display = "none";
	$('mes').disabled = true;
	$('tomo').disabled = true;
	$('autor').disabled = true;	
	
	$('esDir').style.display = "none";
	$('liautorD').style.display = "none";
	$('esCoor').style.display = "none";
	$('liautorC').style.display = "none";
	$('esAut').style.display = "none";
	$('liautor').style.display = "none";
	$('busInv').style.display = "none";
	$('esRevista').style.display = "none";
	$('esIndice').style.display = "none";
	
	//$('editorial').onkeypress = 
	/*$('editorial').onkeyup = function(){
		$('sEditorial').innerHTML = "";
		var e = $('editorial').value.trim();
		var le = e.length; 
		if(le>0){buscaEditorial("listar",e); }	
		else{$('listaEditoriales').innerHTML = ""; }
	}*/
	$('autor').onkeypress = soloLetras;
	$('autor').onkeyup = function(){		
		var a = $('autor').value;
		var la = a.length; 
		if(la>0){
			$('autor').value = a;
			buscarA(a,"listarA","autor");	//autores.js
		}else{borraHijos($('listaAutor')); }
	}
	
	$('coordinador').onkeypress = soloLetras;
	$('coordinador').onkeyup = function(){
		var a = $('coordinador').value;
		var la = a.length; 
		if(la>0){
			$('coordinador').value = a;
			buscarA(a,"listarA","coordinador");	//autores.js
		}else{borraHijos($('listaAutorC')); }
	}
	$('director').onkeypress = soloLetras;
	$('director').onkeyup = function(){
		var a = $('director').value;
		var la = a.length; 
		if(la>0){
			$('director').value = a;
			buscarA(a,"listarA","director");	//autores.js
		}else{borraHijos($('listaAutorD')); }
	}
	
	$('in_autor').onkeypress = soloLetras;
	$('in_autor').onkeyup = function(){
		var ia = $('in_autor').value;
		var lia = ia.length; 		
		if(lia>0){
			//$('in_autor').value = ia;			
			buscarA(ia,"listarA","indice");	//autores.js
		}else{borraHijos($('listaAutorI')); }
		
	}
	

}
//** EDITORIALES

function eligeE(id,editorial){
	$('sEditorial').innerHTML = editorial;
	$('editorial').value = editorial;
	borraHijos($('listaEditoriales'));
	$('editorial').focus();
}

function buscaEditorial(accion,dato){
	var parametros = "funcion=buscaEditorial";
	parametros+= "&accion=" + accion;
	parametros+= "&editorial=" + dato;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/editoriales.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$can."@@".$e
			var resp = ajax.responseText; //alert(resp); //return;
			resp = resp.trim();
			var r = resp.split("@@");
			if(accion=="listar"){
				$('listaEditoriales').innerHTML = r[1];
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
}
// fin editoriales

function esColeccion(){
	var idR = $('sRevistas').value; //alert(idR);
	esAaa();	
	$('esDir').style.display = "none";
	$('liautorD').style.display = "none";
	$('esCoor').style.display = "none";
	$('liautorC').style.display = "none";
	$('esAut').style.display = "none";
	$('liautor').style.display = "none";
	
	
	if(idR==15){
		$('esAut').style.display = "block";
		$('liautor').style.display = "block";
	}
	
	if(idR=="11"){	
		$('esCoor').style.display = "block";
		$('liautorC').style.display = "block";
	}
		
	if(idR=="otra"){		
		
		$('esDir').style.display = "block";
		$('liautorD').style.display = "block";
		$('esCoor').style.display = "block";
		$('liautorC').style.display = "block";
		$('esAut').style.display = "block";
		$('liautor').style.display = "block";
		
		$('editorial').value = ""; 
		$('editorial').disabled = false;
		$('titulo').value = ""; 
		$('titulo').disabled = false;
		$('autor').value = ""; 
		$('autor').disabled = false;
		$('mes').disabled = false;
		$('tomo').disabled = false;
		$('editorial').focus();
		return;
	}//otra
	
	$('esTem').style.display = "none";
	$('mes').disabled = true;
	$('tomo').disabled = true;
	$('autor').disabled = true;
	
	var texto = $('sRevistas').options[$('sRevistas').selectedIndex].text;
   	var t = texto.split(" | ");
	$('titulo').value = t[0]; 
	$('editorial').value = t[1];
	//$('sEditorial').
	if(idR==1){
		$('tor').innerHTML = "Tomo";
		$('tomo').disabled = false; 
	}else{$('tor').innerHTML = "Revista"; }
	
	if(idR==3 || idR==5 || idR==7 || idR==8 || idR==9 || idR==11 || idR==16){
		$('tomo').disabled = false; 
		$('mes').disabled = false; 
	}	

	if(idR==6 || idR==10 || idR==14 || idR==15){$('mes').disabled = false; }
	
	if(idR==10){
	 var option = document.createElement("OPTION");  
	 option.value = 13;
	 option.text = "Anuario";
	 $('mes').appendChild(option);     
	}
	if((idR==3 || idR==11 || idR==14 || idR==15)){$('esTem').style.display = "block"; } 
	else{$('esTem').style.display = "none";  }
	
	if(idR==15){		
		$('autor').value = ""; 
		$('autor').disabled = false;
	}
	
	if(idR==16){
	}
	
}


function SabmC(accion){
	buscar("info","","","","","");		
	limpiaC();
	limpiaI();
	$('esTem').style.display = "none";
	if(accion=="alta"){
		var boton = $('abmC');				
		$('busInv').style.display = "none";
		$('esRevista').style.display = "block";
		$('esIndice').style.display = "none";	
		boton.value = "Grabar";	
		eval('boton.onclick= function(){validarC(accion)}'); 	
		$('inventario').value = parseInt($('infoInv').innerHTML) + 1;
		$('inventario').disabled = true;
		if(parseInt($('infoUbi').innerHTML > 0)){
			$('ubica').value = parseInt($('infoUbi').innerHTML) + 1;		
		}
		
	}
	if(accion=="baja"){
		boton.value = "Eliminar";	
		//eval('boton.onclick= function(){validarC()}'); 		
	}
	if(accion=="modifica"){		
		$('esRevista').style.display = "none";
		$('esIndice').style.display = "none";	
		$('busInv').style.display = "block";
		var boton = $('botBus');
		boton.value = "Buscar";	
		eval('boton.onclick= function(){editarR()}'); 		
		
	}
}

function editarR(){//editar Revista
	var dato = $('bus_inventario').value.trim();
	if(dato==""){$('bus_inventario').focus(); return; }
	buscar("editarR","all","inventario",dato,"",""); //ejemplares.js
}

function validarC(accion){// alert(accion);
	var autor = "";
	var idR = $('sRevistas').value; //alert(idR);
	var inventario = $('inventario').value;
	var editorial = $('editorial').value;
	var titulo = $('titulo').value;
	var tema = $('tema').value;
	var director = leerAutores("sAutorD");
	if(director!=""){autor = director; }
	var coordinador = leerAutores("sAutorC");
	if(coordinador!=""){
		if(autor==""){autor = coordinador; }
		else{autor+= " - " + coordinador; }
	}
	var autores = leerAutores("sAutor");
	if(autores!=""){
		if(autor==""){autor = autores; }
		else{autor+= " - " + autores; }
	}
	
	var aaaa = $('aaaa').value;
	var mes = $('mes').value; //alert(mes);
	//var ubica = $('ubica').value;
	var ubica = "";
	var tomo = $('tomo').value;
	var isbn = $('isbn').value;
	var observaciones = $('observaciones').value.trim();
	$('observaciones').value = $('observaciones').value.trim();
	
	if(idR=="0"){$('sRevistas').focus(); return; }
	
	if(aaaa=="0"){
		alert("\nIngresar Año.\n");
		$('aaaa').focus();
		return;
	}
	
	if(idR==1){		
		tomo = tomo.toUpperCase();
		$('tomo').value = tomo;
		if(tomo!="A" && tomo!="B" ){
			alert("\nTomo debe ser \'A\' o \'B\'\n");
			$('tomo').focus();
			return;
		}
	}
	
	if(idR>2 && idR<16){		
		if(mes=="0"){
			alert("\Seleccionar Mes.\n"); 
			$('mes').focus(); 
			return; 
		}				
	}
	
	if(idR==16){
		if(tomo=="Repertorio"){
			mes=0;
		}
	}
	
	//if(idR>2 && idR<12)
	if(idR==3 || idR==5 || idR==7 || idR==8 || idR==9 || idR==11 || idR==16){
		if(idR!=16){
			if(isNaN(tomo)==true || tomo==""){
				alert("\nIngresar número de Revista. \n");
				$('tomo').focus(); 
				return;
			}
		}
	}
	
	if(idR==3 || idR==11 || idR==14 || idR==15 ){
		if(tema.trim()==""){
			alert("\nIngresar Tema.\n"); 
			$('tema').focus();
			return;
		}
	}
	
	if(accion=="alta"){
		if(idR==6 && mes!="0"){
			var m = parseInt(mes); //alert(m); return;
			var nm = Meses[m-1]; //alert(nm); return;
			tomo = nm.slice(0,3);
		}//(idR==6 && mes!="0")
		
		if((idR==10 || idR==14 || idR==15) && mes!="0"){
			var m = parseInt(mes); 
			if(m==13){tomo="Anuario"; }
			else{tomo=m;}
		}
	}
	//alert(tomo); return;
	abmC(accion,"",idR,inventario,titulo,tema,autor,editorial,ubica,tomo,aaaa,mes,isbn,observaciones);
	
}


function abmC(accion,idE,idR,inventario,titulo,tema,autor,editorial,ubica,tomo,aaaa,mes,isbn,observaciones){
	var parametros = "funcion=abmC";
	parametros+= "&accion=" + accion; 
	parametros+= "&idE=" + idE; 
	parametros+= "&idR=" + idR;
	parametros+= "&inventario=" + inventario;
	parametros+= "&titulo=" + encodeURIComponent(titulo);
	parametros+= "&tema=" + encodeURIComponent(tema);
	parametros+= "&autor=" + encodeURIComponent(autor);
	parametros+= "&editorial=" + encodeURIComponent(editorial);
	parametros+= "&ubica=" + ubica;
	parametros+= "&tomo=" + tomo;
	parametros+= "&aaaa=" + aaaa;
	parametros+= "&mes=" + mes;
	parametros+= "&isbn=" + encodeURIComponent(isbn);
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);
	//alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/abm_revistas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText;  
			resp = resp.trim(); 
			var r = resp.split("@@");	
			var msg = "";
			if(accion=="alta"){//$can."@@".$afe."@@".$salida;
				limpiaC();
				$('esRevista').style.display = "none";
				if(r[0]>0){msg = "\nLa revista ya existe\n"; }			
				if(r[0]==0 && r[1]==0){msg = "\nERROR: Ejemplar no grabado.\n"; }
				$('esRespuesta').innerHTML = '<div class="aviso">' + msg + '</div>' + r[2];				
				buscar("info","","","","","");	
				
			}//alta
					
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}

function limpiaC(){
	$('sRevistas').value="0";
	$('inventario').value="";
	$('editorial').value="";
	$('titulo').value="";
	$('tema').value="";	
	$('director').value="";	
	$('coordinador').value="";	
	$('in_autor').value="";	
	$('autor').value="";	
	$('ubica').value="";
	$('tomo').value=""; 
	$('isbn').value="";
	$('observaciones').value="";
	borraHijos($(listaAutorD));
	borraHijos($(listaAutorC));
	borraHijos($(listaAutor));
	borraHijos($(listaAutorI));
	esAaa();
	return;
}

//INDICE

function agregarI(idE,idI,inv){
	var b = $('b_abmI');
	eval('b.onclick= function(){validarI(\""+ idE + "\",\"" + idI + "\",\"" + inv + "\",\"alta\")}');
	$('esIndice').style.display = "block";
	$('id_ejemplar').value = idE;
	$('in_autor').focus();
	return;	
}

function validarI(idE,idI,inv,accion){
//alert("idE " + idE);
//alert("idI " + idI);
//alert("inv " + inv);
//alert(accion);
	if(accion==""){alert("ERROR DEL PROGRAMA: FALTA variable accion"); return; }
	if(idE==""){alert("ERROR DEL PROGRAMA: FALTA variable idE - id_ejemplar"); return; }
	if(inv==""){alert("ERROR DEL PROGRAMA: FALTA variable inv - inventario"); return; }
	var in_autor = leerAutores("sAutorI");
	if(in_autor==""){
		$('in_autor').focus(); return; 
	}	
	var pagina = $('pagina').value.trim();
	if(pagina==""){
		$('pagina').focus(); return; 
	}	
	var in_titulo = $('in_titulo').value.trim();
	if(in_titulo==""){
		$('in_titulo').focus(); return; 
	}	
	var in_tema = $('in_tema').value.trim();	
	abmI(idE,idI,inv,in_autor,in_titulo,in_tema,pagina,accion);
}


//INDICES
function abmI(idE,idI,inv,in_autor,in_titulo,in_tema,pagina,accion){
	var parametros = "funcion=abmI&accion=" +  encodeURIComponent(accion);
	parametros+="&id_ejemplar=" + idE;
	parametros+="&inventario=" + inv;
	parametros+="&id_indice=" + idI;
	parametros+="&in_autor=" +  encodeURIComponent(in_autor);
	parametros+="&in_titulo=" +  encodeURIComponent(in_titulo);
	parametros+="&in_tema=" + encodeURIComponent(in_tema);
	parametros+="&pagina=" + pagina;
	//alert(parametros); //return;
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/indices.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;  //alert(resp);   return;
			var r = resp.split("@@");
			if(accion=="alta"){//$afe."@@".$salida;
				limpiaI();
				$('esIndice').style.display = "none";
				//if(r[0]==0 && r[1]==1){msg = "La revista ya existe"; }				
				$('esRespuesta').innerHTML = r[2];
				
			}//alta
								
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}

function limpiaI(){
	$('id_ejemplar').value = "";
	$('in_autor').value = "";
	borraHijos($('listaAutorI'));
	borraHijos($('sAutorI'));
	$('pagina').value = "";
	$('in_titulo').value = "";
	$('in_tema').value = "";
	return;
}

//Fin indice
</script>

<script language="javascript" type="text/javascript">
function esAaa(){//listas años y meses
	//Listar Años 
	hoy = new Date();
	var aa = hoy.getYear();
	if(aa < 1000){aa+=1900; }
	var aaa = ''; //'<option value="0"> </option>';
	
	for(i=aa;i>2000;i--){
		aaa+= '<option value="' + i + '">' + i + '</option>';
	}
	var mm= '<option value="0"> </option>';
	for (i=1;i<13;i++){
		if(i<10){mm+= '<option value="0' + i + '">' + i + '</option>'; }
		else{mm+= '<option value="' + i + '">' + i + '</option>'; }
	}	
	$('aaaa').innerHTML = aaa;
	$('mes').innerHTML = mm; 
	return; //fe;
}



</script>

<script language="javascript" type="text/javascript">
	/*var e = '<? echo $_GET[expediente]; ?>';
	var t = '<? echo $_GET[t]; ?>';
	if(e!="" && t!=""){
		$('expediente').value = e;
		sMenu(t);
		valida(t);
	}*/
</script>


</body>
</html>
