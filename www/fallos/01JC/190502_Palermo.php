<?php
header ('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="../../minionpro/fuentes.css" rel="stylesheet">
<!--<link href="../../css/editoriales.css" rel="stylesheet">-->


<title>Palermo</title>
<style>
:root{background-color:#E1E1E1; }

*{box-sizing:border-box; margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; }

body{width:90%; margin:0 auto; padding:0 70px; background-color:#FFFFFF; 
border-top:4px solid #5480B9; border-bottom:4px solid #5480B9;}

#top{background-image:url(../images/logo51x70.png); background-repeat:no-repeat; background-position:15px 1px; 
border:hidden; padding:3px 0 7px 70px; font-family:'Minion Pro';}
#top h1{color:#000000; display:inline; border-bottom:3px solid #e1e6f0; 
font-size:1.5em !important; font-family:'Minion Pro'; }
#top h2{color:#1B60AD; font-size:1em !important; font-weight:bold; margin-top:1px;  font-family:'Minion Pro';}

h1, h2, h3, h4, h5, h6{font-weight:bold; }
h1{font-size:2em; /*margin:.67em 0;*/ }
h2{font-size:1.5em;  /*margin:.75em 0 */}
h3{font-size:1.17em;/*margin:.83em 0*/ }
h4{font-size:1em; /*margin:1.12em; 0*/ }
h5{font-size:.83em;  /*margin:1.5em 0*/ }
h6{font-size:.75em; /* margin:1.67em 0 */}

#pie{background-color:#3F3F3F; padding:1px 10px; }
#pie p{text-align:right; font-size:11px; color:#696969; padding:0px; }
#pie p .mas{font-size: 10px; }
#pie p .mas a{font-size: inherit; color: inherit; }


p{font-size:15px; }

.datos{padding:10px 30px 5px 30px; color:#0E3660; border-top:1px solid #F9F9FA;  }

.frm, #fr{padding:0 0 0 0; }
#fr{border:1px solid #3F3F3F; }
.frm{background-color:#3F3F3F; /*background-color:#FFFFFF;*/ }
.expediente, .fecha, .tribunal{font-weight:bold; padding:5px 0; }
.expediente{font-size:1.5em; }
.tribunal{font-size:1.17em; }
.fecha{font-size:1.1em; }

.voces{padding:15px 30px 15px 35px; background-color:#F9F9FA; border-bottom:1px solid #E1E1E1; border-top:1px solid #E1E1E1;  }

.voces p{color:#1B60AD; font-weight:600; margin-bottom:1px; }


</style>

</head>

<body>
<script language="javascript">

String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/g,"");
	s = s.replace(/\s{1,}/g," ");	
	return s;
}
	
String.prototype.puntuacion = function(){
	//comillas
	var c = /(\u201C|\u2018|\u201D|\u2019|\u201E|\u201F)/g;
	var s = this.replace(c,'"');
	//lineas -
	var l = /(\u2010|\u2011|\u2012|\u2013|\u2014|\u2015)/g;
	s = s.replace(l,'-');
	// &hellip; tres punto ...
	s = s.replace(/\u2026/g,'...')
	//VACIAR href de links
	//s = s.replace(/href=\"(.*)\"/g,'href=""');
	return s;
}
</script>

<!--http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6831807286-->

<div id="contenedor" style="background-color:#FFFFFF">
<div id="top">
	<h1>PODER JUDICIAL MENDOZA</h1>
	<h2>BIBLIOTECA &quot;MART&Iacute;N ZAPATA&quot;</h2>
</div><!--top-->	

<!--http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6760055232-->

<div class="datos">	
	<div class="expediente">Palermo Jorge C/ Formento Fernando Manuel P/ Acciones Posesorias y de Tenencia</div>
	<div class="tribunal">Segundo Tribunal de Gestión Asociada, Mendoza </div>
	<div class="fecha">02/05/2019</div>
</div><!-- datos -->		

		
<div class="voces">	 	
	<p id="voces">IMPROPONIBILIDAD DE LA DEMANDA - OPORTUNIDAD DEL PLANTEO - RECHAZO POR MOTIVOS SUSTANCIALES - ACCIONES REALES - USUCAPION - ART 2273 - 2247 del CCCN</p>  
</div>
	
	
<div class="frm"><iframe id="fr" src="190502_Palermo.pdf"  width="100%" ></iframe></div>

<div id="pie">
 <p>Biblioteca  Mart�n Zapata - Inform�tica Documental<br><span class="mas"><!--Desarrollo y Programaci�n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>
</div><!--contenedor-->
<script language="javascript" type="text/javascript">

var v = document.getElementById('voces').innerHTML;
if(v!=""){
	document.getElementById('voces').innerHTML = v.puntuacion();
}
	


// BIEN
var x = document.defaultView; //alert(x);
var w = x.innerWidth; //alert(w);
var h = x.innerHeight; //alert(h);
document.getElementById('fr').style.height = h + "px";

</script>

</body>
</html>
