<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="verify-v1" content="l7JELgEzg8EoXw6LnrmsyH/r5kkgiFZlkxQ8JVAwGy8=" >
<title>JURISPRUDENCIA - PODER JUDICIAL DE MENDOZA - ARGENTINA</title>
   <link rel="stylesheet" type="text/css" href="estilo_inicial.css"/>
   <meta name="keywords" content="jurisprudencia,Mendoza,Amira,Eluani"/>
   <meta name="description" content="Jurisprudencia de la Provincia de Mendoza República Argentina" />

   <script language="JavaScript" type="text/JavaScript">
<!--

	// Array de los meses
	var monthNames = new makeArray(12);
	monthNames[0] = "Enero";
	monthNames[1] = "Febrero";
	monthNames[2] = "Marzo";
	monthNames[3] = "Abril";
	monthNames[4] = "Mayo";
	monthNames[5] = "Junio";
	monthNames[6] = "Julio";
	monthNames[7] = "Agosto";
	monthNames[8] = "Septiembre";
	monthNames[9] = "Octubre";
	monthNames[10] = "Noviembre";
	monthNames[11] = "Diciembre";

	// Array de los días
	
	var dayNames = new makeArray(7);
	dayNames[0] = "Domingo";
	dayNames[1] = "Lunes";
	dayNames[2] = "Martes";
	dayNames[3] = "Mi&eacute;rcoles";
	dayNames[4] = "Jueves";
	dayNames[5] = "Viernes";
	dayNames[6] = "S&aacute;bado";

	var now = new Date();
	var year = now.getYear();

	if (year < 2000) year = year + 1900;

	function makeArray(len)
	{
	for (var i = 0; i < len; i++) this[i] = null;
	this.length = len;
	}	


	function mueveReloj(){
	    momentoActual = new Date()
	    hora = momentoActual.getHours()
	    minuto = momentoActual.getMinutes()
	    segundo = momentoActual.getSeconds()

	    str_segundo = new String (segundo)
	    if (str_segundo.length == 1)
	       segundo = "0" + segundo
		   str_minuto = new String (minuto)
	    if (str_minuto.length == 1)
           minuto = "0" + minuto
	       str_hora = new String (hora)
	    if (str_hora.length == 1)
           hora = "0" + hora

    	horaImprimible = hora + ":" + minuto + ":" + segundo + " hs.";
	    document.form_reloj.reloj.value = horaImprimible
	    setTimeout("mueveReloj()",1000)
	} 



function ventanaSecundaria (URL){ 
   window.open(URL,"ventana1","width=120,height=300,scrollbars=NO") 
} 

function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_nbGroup(event, grpName) { //v6.0
  var i,img,nbArr,args=MM_nbGroup.arguments;
  if (event == "init" && args.length > 2) {
    if ((img = MM_findObj(args[2])) != null && !img.MM_init) {
      img.MM_init = true; img.MM_up = args[3]; img.MM_dn = img.src;
      if ((nbArr = document[grpName]) == null) nbArr = document[grpName] = new Array();
      nbArr[nbArr.length] = img;
      for (i=4; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
        if (!img.MM_up) img.MM_up = img.src;
        img.src = img.MM_dn = args[i+1];
        nbArr[nbArr.length] = img;
    } }
  } else if (event == "over") {
    document.MM_nbOver = nbArr = new Array();
    for (i=1; i < args.length-1; i+=3) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = (img.MM_dn && args[i+2]) ? args[i+2] : ((args[i+1])? args[i+1] : img.MM_up);
      nbArr[nbArr.length] = img;
    }
  } else if (event == "out" ) {
    for (i=0; i < document.MM_nbOver.length; i++) {
      img = document.MM_nbOver[i]; img.src = (img.MM_dn) ? img.MM_dn : img.MM_up; }
  } else if (event == "down") {
    nbArr = document[grpName];
    if (nbArr)
      for (i=0; i < nbArr.length; i++) { img=nbArr[i]; img.src = img.MM_up; img.MM_dn = 0; }
    document[grpName] = nbArr = new Array();
    for (i=2; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = img.MM_dn = (args[i+1])? args[i+1] : img.MM_up;
      nbArr[nbArr.length] = img;
  } }
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
//-->
    </script>
</head>

<body onload="MM_preloadImages('Imagenes/sc_03.png','Imagenes/cc_03.png','Imagenes/cp_03.png','Imagenes/cm_02.png','Imagenes/cl_02.png','Imagenes/jco_02.png','Imagenes/simple_02.png','Imagenes/ayuda_00.png','Imagenes/home_00.png','Imagenes/mail_00.png'); mueveReloj()">
 <div id="contenedor">
   <!--<div id="separador"></div>-->
   <div id="izquierda"></div>
   <div id="centro"></div>
   <div id="derecha"></div>
   <!--<div id="separador"></div>-->
   <div id="menu">
         <a href="sc_datos.php" target="_top" onclick="MM_nbGroup('down','group1','sc','',1)" onmouseover="MM_nbGroup('over','sc','Imagenes/menu/sc_02.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/menu/sc_01.png" alt="Suprema Corte" name="sc" id="mmboton" onload="" /></a><br/>
	     <a href="cc_datos.php" target="_top" onclick="MM_nbGroup('down','group1','cc','',1)" onmouseover="MM_nbGroup('over','cc','Imagenes/menu/cc_02.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/menu/cc_01.png" alt="Cámaras  Civiles" name="cc" id="mmboton" onload="" /></a><br />
	     <a href="cp_datos.php" target="_top" onclick="MM_nbGroup('down','group1','cp','',1)" onmouseover="MM_nbGroup('over','cp','Imagenes/menu/cp_02.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/menu/cp_01.png" alt="Cámaras Penales" name="cp" id="mmboton" onload="" /></a><br />
	     <a href="cm_datos.php" target="_top" onclick="MM_nbGroup('down','group1','cm','',1)" onmouseover="MM_nbGroup('over','cm','Imagenes/menu/cm_02.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/menu/cm_01.png" alt="Cámaras Menores" name="cm" id="mmboton" onload="" /></a><br />
	     <a href="cl_datos.php" target="_top" onclick="MM_nbGroup('down','group1','cl','',1)" onmouseover="MM_nbGroup('over','cl','Imagenes/menu/cl_02.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/menu/cl_01.png" alt="Cámaras Laborales" name="cl" id="mmboton" onload="" /></a><br />
	     <a href="jco_datos.php" target="_top" onclick="MM_nbGroup('down','group1','jco','',1)" onmouseover="MM_nbGroup('over','jco','Imagenes/menu/jco_02.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/menu/jco_01.png" alt="Jdos. Correccionales" name="jco" id="mmboton" onload="" /></a><br />
	     <a href="simple_datos.php" target="_top" onclick="MM_nbGroup('down','group1','simple','',1)" onmouseover="MM_nbGroup('over','simple','Imagenes/menu/simple_02.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/menu/simple_01.png" alt="Búsqueda Simple" name="simple" id="mmboton" onload="" /></a><br />
		 
		 <div id="fecha">
		 	<script language="JavaScript">
			<!--
			document.write( dayNames[now.getDay()] + " " + now.getDate() + " de " + monthNames[now.getMonth()] + " " +" de " + year);
			// -->
			</script>
		 </div>
		 
		 <div id="reloj">
		 	<form name="form_reloj">
			<input type="text" name="reloj" size="9" onfocus="window.document.form_reloj.reloj.blur()">
			</form> 
		 </div>
   
   </div>
   <div id="imagen"></div>
   <!--<div id="separador"></div>-->
   <div id="izq"></div>
   <div id="pie">
    <div id="texto_link">Webmaster:&nbsp;<a href="mailto:aeluani@jus.mendoza.gov.ar">Ingeniera Amira Eluani</a>&nbsp;-&nbsp;Tel.:&nbsp;02614493202</div>
   </div>
   <!--<div id="der"></div>-->

 </div>
</body>
</html>
