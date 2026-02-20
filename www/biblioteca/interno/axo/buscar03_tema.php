<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
	<title>BUSCAR POR TITULO / AUTOR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_buscar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">BUSCAR POR TEMA / &Iacute;NDICE</p><br>
		<label>Tema / &Iacute;ndice :</label>
		<input name="tema" type="text" class="texto" id="tema" onKeyPress="return submitenter(this,event)"><br><br>	
	  	<div align="center">
        	<input name="buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="Buscar03()">			
	        <input name="borrar" type="button" class="boton" id="borrar" value="Borrar" onClick="form.tema.value=''; document.getElementById('respuesta').innerHTML=''; document.getElementById('respuesta').style.visibility='hidden'; form.tema.focus();">
	    </div>
		<br>		
		
		<div id="esCarga" style="visibility:hidden;display:none;" align="center">Buscando...</div>
		<div id="respuesta" align="center" class="scroll" style="height:300px; visibility:hidden "></div>
		
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">
document.form.tema.focus();

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		Buscar03()
		//myfield.form.submit();
		return false;
   }else{return true;}
}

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

function Buscar03(){
	var tema = document.getElementById("tema").value;	
	document.getElementById("respuesta").innerHTML = "";
	document.getElementById("respuesta").style.visibility = "hidden";
	//alert(tema);	
	if(tema==""){
		alert("ERROR: Ingresar Tema.");
		document.getElementById("tema").focus();
	}else{
		//document.getElementById('esCarga').style.display='block'
		document.getElementById('esCarga').style.visibility = 'visible';
		document.getElementById('esCarga').style.display = 'block';
		XMLHttp = crearInstancia();
		if(XMLHttp){
			url="funciones/php_buscar.php?tema=" + tema + "&funcion=buscar03";
			XMLHttp.open("POST", url, true);
			XMLHttp.onreadystatechange=eBuscar03;
			XMLHttp.send(null);
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
	}	
}

function eBuscar03(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		var vect = new Array();
		vect = resp.split("@");
		var valor = vect[0];
		var tabla = vect[1];
		if(valor==0){
			document.getElementById('esCarga').style.visibility = 'hidden';
			var mensaje = "NO EXISTEN COINCIDENCIAS.";				
			alert(mensaje);
			form.tema.focus();						
		}else{			
			document.getElementById("respuesta").style.visibility="visible"; 
			document.getElementById("respuesta").innerHTML = tabla;
			document.getElementById('esCarga').style.visibility = 'hidden';
		}
		
		
	}
}	

function abrir(id_ejemplar, pantallacompleta, herramientas, direcciones, estado, barramenu, barrascroll, cambiatamano, ancho, alto, sustituir){
	//alert(id_ejemplar);
    var izquierda = (screen.availWidth - ancho) / 2;
    var arriba = (screen.availHeight - alto) / 2;

    var opciones = "fullscreen=" + pantallacompleta +
                 ",toolbar=" + herramientas +
                 ",location=" + direcciones +
                 ",status=" + estado +
                 ",menubar=" + barramenu +
                 ",scrollbars=" + barrascroll +
                 ",resizable=" + cambiatamano +
                 ",width=" + ancho +
                 ",height=" + alto +
                 ",left=" + izquierda +
                 ",top=" + arriba;
	var pagina = "ver.php?id_ejemplar="+id_ejemplar; 		
	//alert(opciones);		
    var ventana = window.open(pagina,"ventana",opciones,sustituir);

}                     
</script>