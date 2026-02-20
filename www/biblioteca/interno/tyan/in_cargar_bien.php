<?php session_start(); ?>
<?php if(!$_SESSION['usuario']){header("Location: index.php");} ?>
<?php // if(!$usuario){header("Location: index.php");} ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php 
$id_ejemplar = $_POST[id_ejemplar];
//echo"<br>id_ejemplar: ".$id_ejemplar."<br>";
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>INDICE - CARGAR</title>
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
			width:9.5%;
			background-color:#CCCCCC;
			color:#003366;
			font-weight:bold;
			border-right:0.5% solid;
			text-align:center;
			}
		.cabeza2t3{
			float:right;
			width:90%;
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
		
			float:right;
			width:90%;
			height:auto;			
			border-top:3px solid;
			border-top-color:#FFFFFF;		
		}
		.c3t3{
			clear:both;
			float:right;
			width:90%;
			height:auto;
			background-color:#F2F3F7;			
		}
		
			
		
	</style>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">CARGAR ÍNDICE</p><br>
		<input name="id_ejemplar" type="hidden" class="texto" id="id_ejemplar" value="<?php echo $id_ejemplar; ?>">
		
		<div id="caja">
			<div id="t2"></div>
			<hr><br>
			<label>Página:</label><input name="pagina" type="text" class="texto" id="pagina"><span class="gris">&nbsp;*&nbsp;</span><br>
			<label>Título:</label><input name="titulo" type="text" class="texto" id="titulo"><span class="gris">&nbsp;*&nbsp;</span><br>
			<label>Tema:</label><input name="tema" type="text" class="texto" id="tema"><span class="gris">&nbsp;*&nbsp;</span><br>
			<label></label><span class="gris">* Campos Obligatorios</span><br><br>
		  <div align="center">
              <input name="grabar" type="button" class="boton" id="grabar" value="Grabar" onClick="grabarIndice()">				
		  </div>
			<br>
			<div id="t3">
			</div>
		</div>
	</form>
</div>

<script type="text/javascript" language="javascript">

form.pagina.focus();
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

function eBuscarEjemplar(){
	var resp;
	var result;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);
		document.getElementById("t2").innerHTML=resp;
		url2="funciones/php_funciones.php?id_ejemplar=" + id_ejemplar + "&funcion=buscarIndice";
		XMLHttp.open("POST", url2, true)
		XMLHttp.onreadystatechange=eBuscarIndice;
		XMLHttp.send(null)	
	}
}

function eBuscarIndice(){
	
	var result;
	if(XMLHttp.readyState==4){
		result = XMLHttp.responseText;				
		//alert(resp);
		document.getElementById("t3").innerHTML=result;
		//document.form.inventario.value=resp;
	}
}

function grabarIndice(){
   //Validar Campos
   var pagina = form.pagina.value;
   var titulo = form.titulo.value;
   var tema = form.tema.value;
   
   if(pagina==""){
      validar=false;
	  alert("ERROR: Ingresar Número de Página");
	  form.pagina.focus();
	  return;
   }else{
      validar=true;
	  var esNum=Numero(pagina);
	  if(esNum==false){
	     validar=false;
		 alert("ERROR: Página Debe Ser Mayor o Igual a 1.");
		 form.pagina.focus();
		 return;
	  }else{
	  	 validar=true;
		 if(titulo==""){
		 	validar=false;
			alert("ERROR: Ingresar Título.");
			form.titulo.focus();
			return;
		 }else{
		 	validar=true;
			if(tema==""){
				validar=false;
				alert("ERROR: Ingresar Tema.");
				form.tema.focus();
				return;
			}
		 }
	  }
   }
   if(validar==true){
      XMLHttp = crearInstancia();
	  if(XMLHttp){
			url="funciones/php_funciones.php?id_ejemplar=" + id_ejemplar + "&pagina=" + pagina + "&in_titulo=" + titulo + "&tema=" + tema + "&funcion=grabarIndice";
			//alert(url);		
			
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eGrabarIndice;
			XMLHttp.send(null)		
			
	  }else{alert("ERROR de Conexión - No se puede crear la instancia");}			
   }
   
}

function eGrabarIndice(){
	var resp;
	var result;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		//alert(resp);
		document.getElementById("t3").innerHTML=resp;
		form.pagina.value="";
		form.titulo.value="";
		form.tema.value="";
		form.pagina.focus();
		//document.form.inventario.value=resp;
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

</script>
</body>
</html>

