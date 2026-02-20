<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Mor&oacute;n</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }
body{width:100%; margin:0px auto;  }
#top{overflow:hidden; position:fixed; top:0; width:100%;}
#top h1{display:block; background-color:#023E68; padding:10px 20px; color:#FFFFFF; font-size:20px; }
#top p{background-color:#023E68; padding:5px 25px; color:#FFFFFF; font-size:15px; border-bottom:1px solid #999999 }
#top > p > span > a{font-size:inherit; color:inherit; }
#top > p > span > a:hover{color:#6bc0fc; }


.menuh{list-style-type:none; overflow:hidden; background-color:#034F84; }
ul.menuh li{float:left; padding-left:15px; }
ul.menuh li a{display:block; color:white; text-align:center; padding:7px 10px; text-decoration:none; font-size:15px; font-weight:bold; }

ul.menuh li a:hover {background-color: #ddd; color:black; text-decoration:none; }

#contenido{margin-top:130px; padding:10px 20px;}

iframe{width:100%; height:450px; border:0; margin:auto;/* padding:0 50px*/;  } 

#pie{background-color:#668AA4; padding:3px 20px; color:#FFFFFF; }
#pie p{text-align:right; font-size:12px;  }
#pie p .mas{font-size:10px; }
#pie p .mas a{font-size:inherit; color:inherit; text-decoration:none;  }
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
	<h1>MORON, CARLOS FABIAN Y OTS. C/ NAVARRETE, ELSA ALEJANDRA P/ D. Y P. (CON EXCEP. CONTR. ALQ.)</h1>

	
	
	<ul class="menuh">
		  <!--<li><a id='Ares' href='#' onClick=''>Rese&ntilde;a</a></li>-->
		  <li><a id='Acsj' href='#' onClick='setIframeSrc("020519")'>02/05/2019 - 2&deg; C&aacute;m. Civil</a></li>
		  <li><a id='Apro' href='#' onClick='setIframeSrc("070218")'>07/02/2018 - 2&deg; Trib. Gest. Asociada</a></li>	
	</ul>
	
	<p style="display:block; background-color:#FFFFFF; padding:20px 30px; color:#000000;  font-size:14px; line-height:150%; font-weight:bold"><span style="color:#666; ">Voces: </span>RESPONSABILIDAD CIVIL - RELACIONES DE VECINDAD - DA&Ntilde;OS Y PERJUICIOS - INMISIONES - NORMAL TOLERANCIA - DA&Ntilde;OS EN EL INMUEBLE - FILTRACIONES DE HUMEDAD - CONDUCTAS INAPROPIADAS E INVASION A LA INTIMIDAD: DISTINCI&Oacute;N - DA&Ntilde;O MORAL
	<br>
	Sentencia de Primera Instancia: Confirmada por la Segunda C&aacute;mara en lo Civil </p>
	
</div><!--top-->
		

<div id="contenido">		
		
		<div id="csjn"><p>&nbsp;</p><p>&nbsp;</p>
			<!--<h2 id="pdf">Segunda C&aacute;mara en lo Civil</h2>
			<iframe id="if" src="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6760905195"></iframe>-->
			<iframe id="if" src="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=5924880282"></iframe>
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
	
	var url = "";
	var tit = "";
	if(id=="020519"){
		url = 'http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6760905195'; 
		url = 'http://www2.jus.mendoza.gov.ar/fallos/01JC/190502_Moron_CC.html';
	//	tit = 'Segunda C&aacute;mara en lo Civil';	
	}
	if(id=="070218"){
		url = 'http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=5924880282';
		//tit = 'Segundo Tribunal de Gesti&oacute;n Asociada';
	}
	/*if(id=="res"){
		url = '/fallos/csjn/RHE_sumario.pdf'; 
		tit = 'Rese&ntilde;a';
	}
	if(id=="sum"){
		url = '/fallos/csjn/Centro/Centro_Sum.php'; 
		tit = 'Sumarios';
	}*/
	//document.getElementById('pdf').innerHTML= tit;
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
