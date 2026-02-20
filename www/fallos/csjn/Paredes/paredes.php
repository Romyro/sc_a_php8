<!DOCTYPE html>
<html>
<head>
<title>Paredes</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Documento Sin título</title>
<style>

*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; box-sizing: border-box; font-size:100%; }
body{width:100%; margin:0px auto;  }
#top{overflow:hidden; position:fixed; top:0; width:100%;}
#top h1{display:block; background-color:#023E68; padding:10px 20px; color:#FFFFFF; font-size:20px; }
#top p{background-color:#023E68; padding:5px 25px; color:#FFFFFF; font-size:15px; }
#top > p > span > a{font-size:inherit; color:inherit; }
#top > p > span > a:hover{color:#6bc0fc; }


.menuh{list-style-type:none; overflow:hidden; background-color:#034F84; }
ul.menuh li{float:left; padding-left:15px; }
ul.menuh li a{display:block; color:white; text-align:center; padding:5px 10px; text-decoration:underline; }

ul.menuh li a:hover {background-color: #ddd; color:black; text-decoration:none; }

.contenido{/*margin-top:130px; padding:10px 5%; width:100%;*/}

iframe{width:100%;  border:0; margin:auto;  } 

.pie{background-color:#668AA4; padding:3px 20px; color:#FFFFFF; }
.pie p{text-align:right; font-size:12px;  }
.pie p .mas{font-size:10px; }
.pie p .mas a{font-size:inherit; color:inherit; }
.pie p .mas a:hover{color:#6bc0fc; }

.row {  
  display: flex;
  flex-wrap: wrap;
}
</style>
</head>

<body>
<div id="top">
  <h1>CORTE SUPREMA DE JUSTICIA DE LA NACI&Oacute;N ARGENTINA</h1>
  <p>24/08/2000 - F 312 XXXIV - Fallos: 323:2161<br>
    FISCO NACIONAL (ADMINISTRACIÓN FEDERAL DE INGRESOS PÚBLICOS. DIRECCIÓN GENERAL IMPOSITIVA) C/ PAREDES, JULIO CÉSAR<br>
    <span style="text-align:right; display:block; font-size:13px; ">Info. descargada el 14/12/2018 de la <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/fallos/consulta.html" title="Corte Suprema de Justicia de la Nación" target="_blank">CSJN</a></span></p>
	<ul class="menuh">
		  <!--
		  <li><a id='Ares' href='#' onClick='setIframeSrc("res")'>Rese&ntilde;a</a></li>
		  <li><a id='Apro' href='#' onClick='setIframeSrc("proc")'>Dictamen de Procuraci&oacute;n</a></li>		
		  -->
		  
		  <li><a href='#' onClick='setIframeSrc("csjn")'>Fallo CSJN</a></li>
		  
		  <li><a href='#' onClick='setIframeSrc("sum")'>Sumarios</a></li> 
	</ul>
</div>

<div class="row">

			<h2 id="pdf">Fallo CSJN</h2>
			<iframe id="if" src="/fallos/csjn/Paredes/paredes_sen.pdf"></iframe>
		
<!--		
<div class="contenido">					
</div>contenido-->




</div>

<!-- Footer -->
<div class="pie" id="pie">
  <p>Biblioteca  Mart&iacute;n Zapata - Inform&aacute;tica Documental<br><span class="mas">Desarrollo y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></span></p>
</div>

<script>
// 3 ways to load a document into an iframe using JavaScript '
// from http://www.dyn-web.com/tutorials/iframes/load/
//function setIframeSrc(id, url) {
function setIframeSrc(id){
	document.getElementById('if').src = "/fallos/cargando.php";
	var url = "";
	var tit = "";
	if(id=="csjn"){
		url = '/fallos/csjn/Paredes/paredes_sen.pdf'; 
		tit = 'Fallo CSJN';	
	}
	/*if(id=="proc"){
		url = '/fallos/csjn/Paredes/paredes_Mpf.pdf';
		tit = 'Dictamen de Procuraci&oacute;n';
	}
	if(id=="res"){
		url = '/fallos/csjn/RHE_sumario.pdf'; 
		tit = 'Rese&ntilde;a';
	}*/
	if(id=="sum"){
		url = '/fallos/csjn/Paredes/paredes_sum.pdf'; 
		tit = 'Sumarios';
	}
	document.getElementById('pdf').innerHTML= tit;
    document.getElementById('if').src = url;
	
	
}
var x = document.defaultView; alert(x);
var w = x.innerWidth;  alert(w);
var h = x.innerHeight; alert(h);

var t = document.getElementById('top'); alert(t);
var wt = t.offsetWidth; alert(wt);
var ht = t.offsetHeight; alert(ht);

var p = document.getElementById('pie'); alert(t);
var wp = p.offsetWidth; alert(wp);
var hp = p.offsetHeight; alert(hp);

var hh = h - (ht + hp); alert(hh);
document.getElementById('if').style.height = h + "px";

</script>


</body>
</html>
