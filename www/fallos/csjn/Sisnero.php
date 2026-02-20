<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>CSJN 337:611</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; font-size:16px; box-sizing:border-box; }
body{width:100%; margin:0px auto;  }
p{text-align:justify; }

iframe{width:100%; height:490px; border:0; margin:auto;  } 

#top{overflow:hidden; position:fixed; top:0; width:100%; }

#top h1{display:block; background-color:#023E68; padding:10px 20px; color:#FFFFFF; font-size:20px; }

.menuh{list-style-type:none; overflow:hidden; background-color:#034F84; }

ul.menuh li{float:left; }

ul.menuh li a {
  display:block; color:white; text-align:center; padding:5px 10px; text-decoration:none;
}

ul.menuh li a:hover {
  background-color: #ddd;
  color: black;
}

.datos{background-color:#FFFFFF; padding:10px 20px; color:#000000; margin-bottom:10px; }

#contenido {
  padding:16px;
  /*margin-top: 30px;*/
  height: 1500px; /* Used in this example to enable scrolling */
}

#sumarios{
}


</style>


</head>

<body>
<div id="top">
	<h1>CORTE SUPREMA DE JUSTICIA DE LA NACI&Oacute;N ARGENTINA</h1>
	<ul class="menuh">
		  <li><a id="Asum" href="#sumA" onClick="ir(this)">Sumarios</a></li>
		  <li><a id="Acsj" href="#csjA" onClick="ir(this)">Fallo CSJN</a></li>
		  <li><a id="Apro" href="#proA" onClick="ir(this)">Dictamen Procuración</a></li>		 
	</ul>
	
	<div class="datos">
		<p>SISNERO MIRTHA GRACIELA Y OTROS c/ TALDELVA SRL Y OTROS s/AMPARO</p>
		<p>S. 932. XLVI. RHE</p> 
		<p>20/05/2014</p>  <br>
	    <p>Fallos: 337:611</p>
		<p>Informaci&oacute;n Descargada el 22/03/2018, de <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/consultaSumarios/buscarTomoPagina.html?tomo=337&pagina=611" target="_blank" title="CSJN"> CSJN - Jurisprudencia</a> </p>
	</div>
</div><!--top-->
		
<a id="sumA" name="sumA"></a>	
<div id="contenido">
		
	<p>&nbsp;</p><p>&nbsp;</p>
	<div id="sumarios" >	
		<h2>Sumarios</h2>
		<p>ACTOS DISCRIMINATORIOS - CONTRATO DE TRABAJO - TRABAJO DE MUJERES O NI&Ntilde;OS - CARGA DE LA PRUEBA - JURISPRUDENCIA - CORTE SUPREMA</p>
		<p>Cabe dejar sin efecto la sentencia que revoc&oacute; la decisi&oacute;n que hab&iacute;a admitido la demanda de amparo y ordenado el cese de la discriminaci&oacute;n por razones de g&eacute;nero, disponiendo que las empresas de transporte p&uacute;blico demandadas deber&iacute;an contratar personal femenino hasta alcanzar un treinta por ciento de la planta de choferes, pues al concluir el a quo en que no se hab&iacute;a acreditado un acto discriminatorio, no valor&oacute; adecuadamente la prueba obrante en el expediente ni respet&oacute; los criterios del Tribunal en materia de cargas probatorias, por lo que las dogm&aacute;ticas explicaciones esbozadas por las empresas resultan inadmisibles para destruir la presunci&oacute;n de que las demandadas han incurrido en conductas y pr&aacute;cticas discriminatorias contra las mujeres en general y contra la actora en particular.</p>  
		<p>&nbsp;</p><p>&nbsp;</p>
		
		<p>ACTOS DISCRIMINATORIOS - CARGA DE LA PRUEBA</p>
		<p>Para la parte que invoca un acto discriminatorio, es suficiente con la acreditaci&oacute;n de los hechos que, prima facie evaluados, resulten id&oacute;neos para inducir su existencia, caso en el cual corresponder&aacute; al demandado, a quien se reprocha la comisi&oacute;n del trato impugnado, la prueba de que &eacute;ste tuvo como causa un motivo objetivo y razonable ajeno a toda discriminaci&oacute;n, y si el reclamante puede acreditar la existencia de hechos de los que pueda presumirse su car&aacute;cter discriminatorio, corresponder&aacute; al demandado la prueba de su inexistencia. </p>
		<p>&nbsp;</p><p>&nbsp;</p>		  
	</div><!--sumarios-->
		
		<a id="csjA" name="csjA"></a>
		<div id="csjn"><p>&nbsp;</p><p>&nbsp;</p>
			<h2>Fallo CSJN</h2>
			<iframe src="/fallos/csjn/Sisnero_Csjn.pdf"></iframe>
		</div>
		
		<a id="proA" name="proA"></a>
		<div id="procuracion"><p>&nbsp;</p><p>&nbsp;</p>
			<h2>Dictamen Ministerio Público Fiscal</h2>
			<iframe src="/fallos/csjn/Sisnero_Proc.pdf"></iframe>
		</div>
</div><!--contenido-->

<div id="pie">PIE</div>

<script>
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
	

}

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
