<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php $id_ejemplar = $_POST[id_ejemplar]; ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>INDICE - MODIFICAR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
	<style>
		#t2{
			width:98%;
			height:auto;
			text-align:left;
			margin-left:10px;			
		}
		.cabezat2{
			width:100%;
			height:25px;
			background-color:#FFFFFF;			
		}
		.c1t2{
			width:25%;
			height:15px;
			background-color:#FFFFFF;
			float:left;
		}
		.c2t2{
			width:75%;
			height:15px;
			background-color:#FFFFFF;
			float:right;
		}
		
		#t3{
			width:98%;
			height:auto;
			text-align:left;
			margin:5px;
			background-color:#FFFCF0;			
		}
		.cabeza1t3{
			clear:both;
			float:left;
			width:10%;
			background-color:#CCCCCC;
			color:#003366;
			font-weight:bold;
			/*border-right:0.5% solid;*/
			text-align:center;
			}
		
		.cabeza2t3{
			/*clear:both;*/
			float:left;
			width:70%;
			background-color:#CCCCCC;
			color:#003366;
			font-weight:bold;			
			text-align:center;
			}
		.cabeza3t3{
			float:right;
			width:20%;
			height:auto;
			background-color:#CCCCCC;
			color:#003366;
			font-weight:bold;
			text-align:center;			
		}
		
		.c1t3{
			clear:both;
			float:left;
			width:10%;
			border-top:3px solid;
			border-top-color:#FFFFFF;
			text-align:center;
			}
		.c2t3{
		
			float:left;
			width:72%;
			height:auto;			
			border-top:3px solid;
			border-top-color:#FFFFFF;		
		}
		.c3t3{
			clear:both;
			float:right;
			width:18%;
			height:auto;						
			border-top:3px solid;
			border-top-color:#FFFFFF;
			text-align:right;	
		}
		
		c4t3{
			clear:both;
			float:right;
			width:20%;
			height:auto;
			background-color:#F2F3F7;				
			border-top:3px solid;
			border-top-color:#FFFFFF;			
		}
			
		
	</style>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="64%"><p class="titulo" style="text-decoration:none">MODIFICAR ÍNDICE</p></td>
    <td width="36%"><div align="right">
        <!--  <input type="button" name="menu" value="Atr&aacute;s" onClick="form.action='in_modinv.php';form.submit();" class="boton">
        &nbsp;&nbsp;&nbsp;&nbsp; --></div></td>
  </tr>
  <tr>
    <td colspan="2"><hr></td>
  </tr>
</table>
		<br>
		<input name="id_ejemplar" type="hidden" class="texto" id="id_ejemplar" value="<?php echo $id_ejemplar; ?>">
		
		<div id="caja">
			<div id="t2"></div>
			<hr>			
			<div id="t3"></div>
			<div id="inModificar"></div>			
			<div id="capa2" style="position:static; margin:5px;background-color:#F0F5FF;visibility:hidden">
				<br>
				<input name="id_i" type="hidden" class="texto" id="id_i" value=""><br>
				<label>Página:</label><input name="pag" type="text" class="texto" id="pag"><br>
				<label>Título:</label><input name="tit" type="text" class="texto" id="tit"><br>
				<label>Tema:</label><input name="tem" type="text" class="texto" id="tem"><br><br>
				<div align="center">
					<input name="modificar" type="button" class="boton" value="Modificar" onClick="modIndice()">
					<input name="esconder" type="button" class="boton" value="Ocultar" onClick="ocultar();">
				</div>				
			</div>			
		</div>		
	</form>
</div>
</body>
</html>
<script type="text/javascript" language="javascript">

function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}

//function buscarEjemplar(){
	var id_ejemplar = form.id_ejemplar.value;
	//alert(id_ejemplar);
	XMLHttp = crearInstancia();
		if(XMLHttp){
			url="funciones/php_funciones.php?id_ejemplar=" + id_ejemplar + "&funcion=buscarEjemplar";
			//alert(url);					
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eBuscarEjemplar;
			XMLHttp.send(null)			
			
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}			
//	}
//}

function eBuscarEjemplar(){
	var resp;
	var result;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);
		document.getElementById("t2").innerHTML=resp;
				
		url2="funciones/php_funciones.php?id_ejemplar=" + id_ejemplar + "&funcion=inBusIndice";		
		XMLHttp.open("POST", url2, true)
		XMLHttp.onreadystatechange=eBusIndice;
		XMLHttp.send(null)	
		
		
	}
}


function eBusIndice(){
	
	var result;
	if(XMLHttp.readyState==4){
		result = XMLHttp.responseText;				
//		alert(result);
		document.getElementById("t3").innerHTML=result;
		//document.form.inventario.value=resp;
	}
}



function modIndice(){
   //Validar Campos
   var pagina = form.pag.value;
   var titulo = form.tit.value;
   var tema = form.tem.value;
   var id_indice = form.id_i.value;
   //alert(id_indice);
   
   if(pagina==""){
      validar=false;
	  alert("ERROR: Ingresar Número de Página");
	  form.pag.focus();
	  return;
   }else{
      validar=true;
	  var esNum=Numero(pagina);
	  if(esNum==false){
	     validar=false;
		 alert("ERROR: Página Debe Ser Mayor o Igual a 1.");
		 form.pag.focus();
		 return;
	  }else{
	  	 validar=true;
		 if(titulo==""){
		 	validar=false;
			alert("ERROR: Ingresar Título.");
			form.tit.focus();
			return;
		 }else{validar=true;}
	  }
   }
   if(validar==true){
      XMLHttp = crearInstancia();
	  if(XMLHttp){
			url="funciones/php_funciones.php?id_indice=" + id_indice + "&pagina=" + pagina + "&in_titulo=" + titulo + "&tema=" + tema + "&funcion=modificarIndice";
			//alert(url);					
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eModificarIndice;
			XMLHttp.send(null)					
	  }else{alert("ERROR de Conexión - No se puede crear la instancia");}			
   }
   
}

function eModificarIndice(){
	var resp;
	var result;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);		
		document.getElementById("t3").innerHTML="";
		document.getElementById("t3").innerHTML=resp;
		//return;
		ocultar();
		form.action="in_modificar.php";
		form.submit();
	}
}

function Numero(numero){
   //Sacamos los posibles puntos
   var i;
   var nume;
   nume = "";
   for(i=0;i<numero.length;i++){
		  valor = numero.charAt(i);
		  if(valor!="." && valor!=""){nume=nume+valor;}
   }//endfor(i=0;i<numero.length;i++)
   numero = nume;
   //Verificar que sea un número
   if(isNaN(numero)){numero = false;}
   return (numero);   
}
	
	
	
	
function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){valGrabAutor();}
}

function datos(){
	var id_i = form.id_i.value;
	var pag = form.pag.value;
	if(id_i!="" && pag!=""){
		XMLHttp = crearInstancia();
		if(XMLHttp){
			url="funciones/php_funciones.php?id_indice=" + id_i + "&pagina=" + pag + "&funcion=busIndice";
			//alert(url);				
			XMLHttp.open("POST", url, true);
			XMLHttp.onreadystatechange=eBusIndices;
			XMLHttp.send(null);
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}	
	
	}
}

function eBusIndices(){
	var resp;	
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);
		var vect = new Array();
		vect = resp.split("@");
		tit=vect[0];
		tit=trim(tit);
		form.tit.value=Acentos(tit);
		form.tem.value=Acentos(vect[1]);
	}
}

function Acentos(cade){
	//cade = "HAY &aacute;cento; m&aacute;s de uno"
	cade = cade.replace(/&aacute;/g, "á");
	cade = cade.replace(/&eacute;/g, "é");
	cade = cade.replace(/&iacute;/g, "í");
	cade = cade.replace(/&oacute;/g, "ó");
	cade = cade.replace(/&uacute;/g, "ú");
	cade = cade.replace(/&Aacute;/g, "Á");
	cade = cade.replace(/&Eacute;/g, "É");
	cade = cade.replace(/&Iacute;/g, "Í");
	cade = cade.replace(/&Oacute;/g, "Ó");
	cade = cade.replace(/&Uacute;/g, "Ú");
	//alert(cade);
	return cade;
}

function mostrar(){
document.getElementById('capa2').style.visibility="visible";
form.pag.focus();
}
function ocultar(){
document.getElementById('capa2').style.visibility="hidden";
} 

function trim(s) {
return s.replace( /^\s*/, "" ).replace( /\s*$/, "" );
}
</script>


