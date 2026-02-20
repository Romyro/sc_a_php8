<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>RICA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }
body{width:100%; margin:0px auto;  }
#top{overflow:hidden; position:fixed; top:0; width:100%;}
#top h1{display:block; background-color:#023E68; padding:10px 20px; color:#FFFFFF; font-size:20px; }
#top p{background-color:#023E68; padding:10px 20px; color:#FFFFFF; font-size:15px; }
.menuh{list-style-type:none; overflow:hidden; background-color:#034F84; }
ul.menuh li{float:left; }
ul.menuh li a{display:block; color:white; text-align:center; padding:5px 10px; text-decoration:none; }

ul.menuh li a:hover {background-color: #ddd; color:black; }

#contenido{margin-top:100px; padding:10px 5%;}

iframe{width:100%; height:490px; border:0; margin:auto;  } 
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
	<p>24/04/2018 - R. 9. L. RHE<br>RICA, CARLOS MART&Iacute;N C/ HOSPITAL ALEM&Aacute;N Y OTROS S/DESPIDO</p>
	<ul class="menuh">
		  <li><a id='Ares' href='#' onClick='setIframeSrc("res")'>Rese&ntilde;a</a></li>
		  <li><a id='Acsj' href='#' onClick='setIframeSrc("csjn")'>Fallo CSJN</a></li>
		  <li><a id='Apro' href='#' onClick='setIframeSrc("proc")'>Dictamen</a></li>		 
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
			<h2 id="pdf">Rese&ntilde;a</h2>
			<iframe id="if" src="/fallos/csjn/RHE_sumario.pdf"></iframe>
		</div>
		
				
</div><!--contenido-->

<div id="pie">PIE</div>
<script>
// 3 ways to load a document into an iframe using JavaScript '
// from http://www.dyn-web.com/tutorials/iframes/load/
//function setIframeSrc(id, url) {
function setIframeSrc(id){
	document.getElementById('if').src = "/fallos/cargando.php";
	var url = "";
	var tit = "";
	if(id=="csjn"){
		url = '/fallos/csjn/RHE.pdf'; 
		tit = 'Fallo CSJN';
	
	}
	if(id=="proc"){
		url = '/fallos/csjn/RHE_mpf.pdf'; 
		tit = 'Dictamen de Procuraci&oacute;n';
	}
	if(id=="res"){
		url = '/fallos/csjn/RHE_sumario.pdf'; 
		tit = 'Rese&ntilde;a';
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
