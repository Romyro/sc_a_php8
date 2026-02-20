<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Silva</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }
body{width:100%; margin:0px auto;  }
#contenedor{width:100%; }
#top{overflow:hidden; /*position:fixed*/; top:0; width:100%;}
#top h1{display:block; background-color:#023E68; padding:10px 20px 2px 20px; color:#FFFFFF; font-size:18px; font-weight:normal;}
#top p{background-color:#023E68; padding:5px 25px; color:#FFFFFF; font-size:15px; }
#top > p > span > a{font-size:inherit; color:inherit; }
#top > p > span > a:hover{color:#6bc0fc; }


.menuh{list-style-type:none; overflow:hidden; background-color:#034F84; }
ul.menuh li{float:left; padding-left:15px; }
ul.menuh li a{display:block; color:white; text-align:center; padding:3px 10px; text-decoration:underline; font-size:12px; }

ul.menuh li a:hover {background-color: #ddd; color:black; text-decoration:none; }

#contenido{margin-top:130px; padding:10px 5%;}

iframe{width:100%; border:0; margin:0 auto 5px auto;  } 

#pie{position:fixed; left:0; bottom:0; width:100%;  background-color:#3f3f3f; color:#FFFFFF; }   
#pie p{text-align:right; font-size:12px; padding:5px 30px;  }
#pie p .mas{font-size:10px; }
#pie p .mas a{font-size:inherit; color:inherit; }
#pie p .mas a:hover{color:#6bc0fc; }

</style>


</head>

<body>
<div id="contenedor">
<div id="top">
	<h1>TRIBUNAL PENAL COLEGIADO N&ordm; 1 - SAN RAFAEL - MENDOZA </h1>
    <p>03/09/2018 - Sentencia 156<br>
    SILVA MACAGNO JULIETA P/ HOMICIDIO CULPOSO AGRAVADO EN FORMA INDISTINTA Y/O ALTERNATIVA C/ HOMICIDIO SIMPLE
	<ul class="menuh">
		  <!--<li><a id='Ares' href='#' onClick='setIframeSrc("res")'>Rese&ntilde;a</a></li>-->
		  <li><a id='Acsj' href='#' onClick='setIframeSrc("csjn")'>Sentencia</a></li>
		  <li><a id='Apro' href='#' onClick='setIframeSrc("proc")'>Fundamentos</a></li>		
		 <!-- <li><a id='Apro' href='#' onClick='setIframeSrc("sum")'>Sumarios</a></li> -->
	</ul>
</div><!--top-->
		
<iframe id="if" src="/fallos/02PC01/Silva_Sen.pdf"></iframe>


<div id="pie">
  <p>Biblioteca  Mart&iacute;n Zapata - Inform&aacute;tica Documental<br><span class="mas">Desarrollo y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></span></p>
</div><!--pie-->
</div><!--contenedor-->
<script>
// 3 ways to load a document into an iframe using JavaScript '
// from http://www.dyn-web.com/tutorials/iframes/load/
//function setIframeSrc(id, url) {
function setIframeSrc(id){
	document.getElementById('if').src = "/fallos/cargando.php";
	var url = "";
	var tit = "";
	if(id=="csjn"){
		url = '/fallos/02PC01/Silva_Sen.pdf'; 
	//	tit = 'Sentencia';	
	}
	if(id=="proc"){
		url = '/fallos/02PC01/Silva_Fun.pdf';
		//tit = 'Fundamentos';
	}
	/*if(id=="res"){
		url = '/fallos/csjn/RHE_sumario.pdf'; 
		tit = 'Rese&ntilde;a';
	}
	if(id=="sum"){
		url = '/fallos/csjn/Sisnero/Sisnero_sum.pdf'; 
		//tit = 'Sumarios';
	}*/
	//document.getElementById('pdf').innerHTML= tit;
    document.getElementById('if').src = url;
	
	
}

var a = document.getElementById("pie").offsetTop;
var b =document.getElementById("top").offsetHeight;
var c = a-b
document.getElementById('if').style.height = c + "px";
</script>

</body>
</html>
