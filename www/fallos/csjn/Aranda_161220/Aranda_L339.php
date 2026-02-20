<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Aranda</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }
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

#contenido{margin-top:130px; padding:10px 5%;}

iframe{width:100%; height:500px; border:0; margin:auto;  } 

#pie{background-color:#668AA4; padding:3px 20px; color:#FFFFFF; }
#pie p{text-align:right; font-size:12px;  }
#pie p .mas{font-size:10px; }
#pie p .mas a{font-size:inherit; color:inherit; }
#pie p .mas a:hover{color:#6bc0fc; }
/*p{text-align:justify; }





.datos{background-color:#FFFFFF; padding:10px 20px; color:#000000; margin-bottom:10px; }


#sumarios{
}
*/

</style>


</head>

<body>
<div id="top">
	<h1>CORTE SUPREMA DE JUSTICIA DE LA NACI&Oacute;N ARGENTINA</h1>
  <p>20/12/2016 - FTU 716878/1989/1/RH001 - Fallos: 339:1722<br>
    ELENA MARGARITA ARANDA Y OTRO C/ LUIS &Aacute;NGEL FERREYRA Y/O BATALL&Oacute;N DE INGENIEROS DE COMBATE 141 E.A. S/ BENEFICIO DE LITIGAR SIN GASTOS - INDEM. POR DA&Ntilde;OS Y PERJUICIOS - DA&Ntilde;O MORAL<br>
    <span style="text-align:right; display:block; font-size:13px; ">Info. descargada el 19/11/2019 de la <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/fallos/consulta.html" title="Corte Suprema de Justicia de la Nación" target="_blank">CSJN</a></span></p>
	<ul class="menuh">
		  <!--<li><a id='Ares' href='#' onClick='setIframeSrc("res")'>Rese&ntilde;a</a></li>-->
		  <li><a id='Acsj' href='#' onClick='setIframeSrc("csjn")'>Fallo CSJN</a></li>
		  <li><a id='Apro' href='#' onClick='setIframeSrc("proc")'>Dictamen de Procuraci&oacute;n</a></li>	
		  <!-- <li><a id='Ares' href='#' onClick='setIframeSrc("res")'>Rese&ntilde;a</a></li>-->	
		  <li><a id='Apro' href='#' onClick='setIframeSrc("sum")'>Sumarios</a></li> 
	</ul>
	
	<!--<div class="datos">
		<p></p>
		<p>S. 932. XLVI. RHE</p> 
		<p>20/05/2014</p>  <br>
	    <p>Fallos: 337:611</p>
		<p>Informaci&oacute;n Descargada el 22/03/2018, de <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/consultaSumarios/buscarTomoPagina.html?tomo=337&pagina=611" target="_blank" title="CSJN"> CSJN - Jurisprudencia</a> </p>
  </div> -->
</div><!--top-->
		

<div id="contenido">		
		
		<div id="csjn"><p>&nbsp;</p><p>&nbsp;</p>
			<h2 id="pdf">Fallo CSJN</h2>
			<iframe id="if" src="Aranda_fallo.pdf"></iframe>
		</div>
		
				
</div><!--contenido-->

<div id="pie">
  <p>Biblioteca  Mart&iacute;n Zapata - Inform&aacute;tica Documental<br><span class="mas">Desarrollo y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></span></p>
</div><!--pie-->
<script>
// 3 ways to load a document into an iframe using JavaScript '
// from http://www.dyn-web.com/tutorials/iframes/load/
//function setIframeSrc(id, url) {
function setIframeSrc(id){
	document.getElementById('if').src = "/fallos/cargando.php";
	var url = "";
	var tit = "";
	if(id=="csjn"){
		url = 'Aranda_fallo.pdf'; 
		tit = 'Fallo CSJN';	
	}
	if(id=="proc"){
		url = 'Aranda_dictamen.pdf';
		tit = 'Dictamen de Procuraci&oacute;n';
	}
	/*if(id=="res"){
		url = 'Afip_resumen.pdf'; 
		tit = 'Rese&ntilde;a';
	}*/
	if(id=="sum"){
		url = 'Aranda_sum.pdf'; 
		tit = 'Sumarios';
	}
	document.getElementById('pdf').innerHTML= tit;
    document.getElementById('if').src = url;
	
	
}
/*
function setIframeLoc(nm, url) {
    window.frames[nm].location = url;
}

function replaceIframeURL(nm, url) {
    window.frames[nm].location.replace(url);
}

// can call like so:
// setIframeSrc('ifrm', 'code.html');
/*
var a = document.getElementById("top").offsetHeight;
document.getElementById("contenido").style.marginTop = a + "px";
//document.getElementById("Asum").onclick = 

function ir(n){
	//var a = document.getElementById("top").offsetHeight;
	//document.getElementById("contenido").style.marginTop = "0px";
	//document.getElementById("contenido").style.paddingTop = "10px";
	//document.getElementById("sumarios").style.marginTop =  "10px";
	//document.getElementById("csjn").style.marginTop =  "10px";
	//document.getElementById("procuracion").style.marginTop =  "10px";
	/*var o =  n.href.search("#");
	var res = n.href.substr(o+1,3); //alert(res);
	switch (res){
		case "sum":
		document.getElementById("sumarios").style.marginTop =  a + "px";
		break;
		//case "csj": document.getElementById("csjn").style.marginTop =  a + "px";
		break;
		//case "pro": document.getElementById("procuracion").style.marginTop =  a + "px";
		break;
	}
	
	*/
	

//}

/*window.onscroll = function() {myFunction()};


var header = document.getElementById("fijo");
var sticky = header.offsetTop;

function myFunction() {
  if (window.pageYOffset >= sticky) {
    header.classList.add("sticky");
  } else {
    header.classList.remove("sticky");
  }
  alert(window.pageYOffset);
}*/
</script>

</body>
</html>
