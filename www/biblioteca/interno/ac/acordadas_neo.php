<?php header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/acordadas/acordadas.php'); exit; ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Acordadas</title>
<link rel="stylesheet" href="css/tables.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<!----CALENDARIO---->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
<!--FIN CALENDARIO-->
	
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; box-sizing:border-box; font-size:14px; }
body{width:98%; margin:0 auto; border:1px solid #000; }
#menu{float:left; width:24%; background-color:#6699CC; }
#contenido{float:right; width:75%; background-color:#FFFF99; padding:0 5px;  }

#titulo{font-size:26px; padding:5px;  }
#tipo, #tema{width:99.7%; padding:2px; }
#numero, #fecha{width:89.5%; padding:2px; }

#subnum{width:9.5%; }
input.bot{width:20%; }

input:enabled{background-color:#FFFFFF; }
input:disabled{background-color:#DDDDDD; }

.botX, #lanzador{  
  background-image:url(images/borrar.png);
  background-repeat:no-repeat;
  background-color:#FFFFFF;
  height:22px;
  width:22px;
  background-position:center;
  margin-left:-2px;
  text-align:center;
}

#lanzador{
  background-image:url(images/calendar.png);
  margin-left:2px;
  width:9.5%;  
}

/** MENU HORIZONTAL **/

.menuv{width:99.9%; }
.menuv a{background-color:transparent; color:black; display:block; padding:12px; text-decoration:none; }
.menuv a:hover{background-color:#ccc; }



</style>
</head>

<body>
<div id="cuerpo">
<div id="top">TOP</div>
<div id="menu">
	<div class="menuv">
		<a href='#' onClick='consultar("c")'>Consultar</a>
		<a href="#" onClick="verTodo()">Ver Todas</a>
		<a href='#' onClick='consultar("a")'>Cargar</a>
		<a href='#' onClick='consultar("b")'>Borrar</a>
		<a href='#' onClick='consultar("m")'>Modificar</a>
	</div><!--menuv-->

</div><!--menu-->

<div id="contenido">
	<h1 id="titulo">TITULO</h1>
	<div id="sonDatos">
		<!--<div class="subcolumns">
			<div class="c15l"><div class="subr"><label>etiqueta:</label></div></div>
			<div class="c80l"><div class="subl">Dato</div></div>
			<div class="c05r"><div class="subc">Borra</div></div>
		</div>-->		
		
		<div id="esTip" class="subcolumns">
			<div class="c15l"><div class="subr"><label>Tipo</label> </div></div>
			<div class="c80l"><div class="subl"><select id="tipo">
			  <option value="0">Seleccionar </option>
			  <option value="aco">Acordada</option>
			  <option value="rf">Ministerio P&uacute;blico Fiscal</option>
			  <option value="rd">Ministerio P&uacute;blico Defensa</option>
			  <option value="rp">Presidencia</option>
			  <option value="ug">Unidad de Gesti&oacute;n y Control</option>
			</select></div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("tipo")'></div></div>
		</div>
		
		<div id="esNum" class="subcolumns">
			<div class="c15l"><div class="subr"><label>N&uacute;mero</label> </div></div>
			<div class="c80l"><div class="subl"><input id="numero" type="text">
			    <select id="subnum">
			      <option value="0">&nbsp;</option>
			      <option value="bis">bis</option>
			      <option value="ter">ter</option>
			      <option value="cuar">cuar</option>
		          </select>
			</div>
			</div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("numero")'></div></div>
		</div>
		
		<div id="esFec" class="subcolumns">
			<div class="c15l"><div class="subr"><label>Fecha</label> </div></div>
			<div class="c80l"><div class="subl"><input id="fecha" type="text" disabled><input id="lanzador"  type="button"></div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("fecha")'></div></div>
		</div>
		
		<div id="esTem" class="subcolumns">
			<div class="c15l"><div class="subr"><label>Tema</label> </div></div>
			<div class="c80l"><div class="subl"><textarea cols="" rows="5" id="tema" ></textarea></div></div>
			<div class="c05r"><div class="subc"><input type="button" class="botX" onClick='borra("tema")'></div></div>
		</div>
		
		<div id="sonBot" class="subcolumns">
			<div class="c15l"><div class="subr">&nbsp;</div></div>
			<div class="c85r"><div class="subc">
				<input id="bAbm" value="Grabar" type="button" class="bot">
				<input value="Limpiar" onclick="limpiar()" type="button" class="bot">
			</div></div>			
		</div>
		
		<div style="clear:both; ">&nbsp;</div>	
	</div><!--sonDatos-->

</div><!--contenido-->
<div style="clear:both; ">&nbsp;</div>

<div id="pie">PIE</div>

</div><!--cuerpo-->
<script language="javascript" type="text/javascript">

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
	ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
	button         :    "lanzador"   // el id del botón que lanzará el calendario
});

$('tipo').onchange = cbiaTipo;
$('numero').onkeypress = soloNumeros;

function cbiaTipo(){		
	var sel = $('tipo').value; //alert(sel);
	var tit = $('titulo').innerHTML;
	$('subnum').value = "0";
	if(sel=="0"){		
		if(tit=="ELIMINAR" || tit=="CARGAR" || tit=="MODIFICAR"){
			limpiar();
			$('esNum').style.display = "none";
			$('sonBot').style.display = "none";
			$('esFec').style.display = "none";
			$('esTem').style.display = "none";
		}//if($('titulo').innerHTML=="ELIMINAR"){
	}else{
		$('esNum').style.display = "block";
		$('sonBot').style.display = "block";
		if(sel=="aco"){
			$('subnum').style.display = "inline";
			$('numero').style.width ="89.5%";
		}else{//(sel=="aco")
			$('subnum').style.display = "none";
			$('numero').style.width ="99.5%";		
		}//(sel=="aco")
		if(tit=="CARGAR"){			
			$('esFec').style.display = "block";
			$('esTem').style.display = "block";
		}
		$('numero').focus();
	}
}

function consultar(n){alert(n); 
	var abm = $('bAbm');
	limpiar(); 
	ocultarDatos();
	$('sonDatos').style.display = "block";
	$('esTip').style.display = "block";
	switch(n) {
    	case "a":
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
		break;
		case "c": //CONSULTAR
			$('titulo').innerHTML = "BUSCAR";
			$('esNum').style.display = "block";
			abm.value = "Buscar";
		break;
    	default: return; break;
	} //switch
	
	eval('abm.onclick= function(){leerDatos(n)}'); 	

}

function ocultarDatos(){
	$('esTip').style.display = "none";
	$('esNum').style.display = "none";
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
	
}

function borra(n){	
	var estipo = $(n).type; 	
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
</script>
</body>
</html>
