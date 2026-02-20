<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Documento sin t&iacute;tulo</title>


<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }

body{width:100%; margin:0px auto;  }

#top{overflow:hidden; background-color:#333; position:fixed; top:0; width:100%; margin:0 auto; }
p{text-align:justify; }
h1{font-size:20px;}

#fijo > ul{list-style-type:none; overflow:hidden; background-color:#034F84; }

#fijo > ul > li{float:left; }

#fijo > ul > li > a{display:block; color:white; text-align:center; padding:5px 10px; text-decoration:none; }

#fijo > ul > li > a:hover:not(.active){background-color:#111; }


#fijo .datos p.celeste, #fijo .datos p a {color:#2C8BC5; }

.active{background-color:#4CAF50; }

.datos{background-color:#FFFFFF; padding:10px 20px; color:#000000; }

.header{background:#555; color:#f1f1f1; }

#top h1{display:block; }
#top h1{background-color:#023E68; padding:10px 20px; }

#pie{padding:3px 20px; background-color:rgba(2, 62, 104, 0.2); color:#023e68; }
#pie p{text-align:right; font-size:12px;  }
#pie p .mas{font-size:10px; }
#pie p .mas a{font-size:inherit; color:inherit; }
#pie p .mas a:hover{color:#6bc0fc; }



.content{background-color:#FFFFFF; margin:200px auto; padding:5px 16px; }

.sticky{position:fixed; top:0; width:100%; } /*width = body */

.sticky + .content {
  padding-top:102px;
}

.sumarios{margin:5px 5px; padding:10px 5px; }

#csjn, #procura {margin:5px auto; padding:2px;}
iframe{width:100%; height:490px; border:0; margin:auto;  } 



</style>
</head>
<body>
<!--
<div class="top-container"></div>
-->
<div id="top">
	<div id="fijo" class="header">
		
		<h1>CORTE SUPREMA DE JUSTICIA DE LA NACI&Oacute;N ARGENTINA</h1>
		<ul>
		  <li><a href="#suma">Sumarios</a></li>
		  <li><a href="#news">Fallo CSJN</a></li>
		  <li><a href="#contact">Dictamen Procuración</a></li>		 
		</ul>
	
	<div class="datos">
		<p>SISNERO MIRTHA GRACIELA Y OTROS c/ TALDELVA SRL Y OTROS s/AMPARO</p>
		<p>S. 932. XLVI. RHE</p> 
		<p>20/05/2014</p>  <br>
	    <p>Fallos: 337:611</p>
		<p>Informaci&oacute;n Descargada el 22/03/2018, de <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/consultaSumarios/buscarTomoPagina.html?tomo=337&pagina=611" target="_blank" title="CSJN"> CSJN - Jurisprudencia</a> </p>
	</div>
		
		
	</div>
</div>
	<a id="suma" name="suma"></a>
<div class="content">


	<div class="sumarios">
	
		<h2>Sumarios</h2>
		<p>ACTOS DISCRIMINATORIOS - CONTRATO DE TRABAJO - TRABAJO DE MUJERES O NI&Ntilde;OS - CARGA DE LA PRUEBA - JURISPRUDENCIA - CORTE SUPREMA</p>
		<p>Cabe dejar sin efecto la sentencia que revoc&oacute; la decisi&oacute;n que hab&iacute;a admitido la demanda de amparo y ordenado el cese de la discriminaci&oacute;n por razones de g&eacute;nero, disponiendo que las empresas de transporte p&uacute;blico demandadas deber&iacute;an contratar personal femenino hasta alcanzar un treinta por ciento de la planta de choferes, pues al concluir el a quo en que no se hab&iacute;a acreditado un acto discriminatorio, no valor&oacute; adecuadamente la prueba obrante en el expediente ni respet&oacute; los criterios del Tribunal en materia de cargas probatorias, por lo que las dogm&aacute;ticas explicaciones esbozadas por las empresas resultan inadmisibles para destruir la presunci&oacute;n de que las demandadas han incurrido en conductas y pr&aacute;cticas discriminatorias contra las mujeres en general y contra la actora en particular.</p>  
		<p>&nbsp;</p><p>&nbsp;</p>
		
		<p>ACTOS DISCRIMINATORIOS - CARGA DE LA PRUEBA</p>
		<p>Para la parte que invoca un acto discriminatorio, es suficiente con la acreditaci&oacute;n de los hechos que, prima facie evaluados, resulten id&oacute;neos para inducir su existencia, caso en el cual corresponder&aacute; al demandado, a quien se reprocha la comisi&oacute;n del trato impugnado, la prueba de que &eacute;ste tuvo como causa un motivo objetivo y razonable ajeno a toda discriminaci&oacute;n, y si el reclamante puede acreditar la existencia de hechos de los que pueda presumirse su car&aacute;cter discriminatorio, corresponder&aacute; al demandado la prueba de su inexistencia. </p>
		<p>&nbsp;</p><p>&nbsp;</p>		  
	</div><!--sumarios-->
		
		<div id="csjn">
			<iframe src="/fallos/csjn/Sisnero_Csjn.pdf"></iframe>
		</div>
		
		<div id="procura">
			<iframe src="/fallos/csjn/Sisnero_Proc.pdf"></iframe>
		</div>
	
</div><!--content-->
<div id="pie">

  <p>Biblioteca  Mart&iacute;n Zapata - Inform&aacute;tica Documental<br><span class="mas">Desarrollo y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></span></p>
</div><!--pie-->
<a id="fin" name="fin"></a>

<script>
window.onscroll = function() {myFunction()};

var header = document.getElementById("fijo");
var sticky = header.offsetTop;

function myFunction() {
  if (window.pageYOffset >= sticky) {
    header.classList.add("sticky");
  } else {
    header.classList.remove("sticky");
  }
 
}
</script>

</body>
</html>
