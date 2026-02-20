<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
"http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>

</head>

<body>

<p><a href="javascript:abrirVentanas()">Ver Ejemplo Abrir 3 Ventanas</a>
<p><a href="#" onClick="cerrar()" >Cerrar todas las Ventanas</a>


<script language="javascript" type="text/javascript" >

function abrirVentanas(){
  a= window.open("http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2","Abeledo Perrot",
  "width=385,height=180,top=0,left=0',status,toolbar=1,scrollbars,location");
  
  b= window.open("http://www.ijeditores.com.ar/index.php?login_auto=1&pHash=607149d775b00c4a66062187c5cad0c3","IJ Editores",
  "width=385,height=180,top=0,left=395,status,toolbar=1,scrollbars,location");
  
  c= window.open("http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1","La Ley Online",
  "width=385,height=180,top=0,left=395,status,toolbar=1,scrollbars,location");
}

//VARIABLES
var webs = new Array();
webs[0] = "http://www.ijeditores.com.ar/index.php?login_auto=1&pHash=607149d775b00c4a66062187c5cad0c3";
webs[1] = "http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2";
webs[2] = "http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1";
var ventanas = ["IJ","Abeledo","LaLey"];
var destinos = ["v1","v2","v3"];

function abrir(){	
	for(var i=0; i<webs.length; i++) {
		ventana = ventanas[i];
		var web = webs[i];
		ventana = window.open(web,'');
		ventana.opener.document.write("<p>Bien!</p>");
		destinos[i] = ventana;
		
	}
} 


function cerrar(){
	for(var i=0; i<webs.length; i++) {
		var destino = destinos[i];
		var web = webs[i];
		destino.close();
	}
}

abrir();
</script>
</body>
</html>
