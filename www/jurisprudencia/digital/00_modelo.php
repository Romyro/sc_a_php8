<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Modelo</title>

<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; }
body{width:96%; margin:0 auto; border:1px solid #000;}
#contenedor{margin:5px 0px 5px 0px; }
#top{position:fixed; width:96%; top:0; background-color:#CCFFFF; display:block; margin:0; padding:0; font-size:75%; }

#caratula{border-bottom:1px solid #EAEAEA; padding:10px 12px; background-color:#FFFFFF; text-align:left;			color:#000000; font-weight:bold; }



/*
p{font-size:87.5%; text-indent:50px; text-align:justify; margin:15px 0; }
p.derecha{text-align:right; font-weight:bold; margin:15px 0 50px 0;  }
p.izquierda{text-align:left; }
p.firma{text-align:right; margin:10px 0 50px 0; font-style:italic; font-size:75%;  font-weight:bold; }
table{width:99%; margin:30px 0px;  }
table tr td{width:33%; text-align:center; padding:20px; font-size:75%; font-weight:bold; }
p.origen{text-align:center; font-weight:bold; font-size:150%; padding:20px 0 30px 0; color:#ED7C0A; margin-top:105px; }
*/

/* MENU HORIZONTAL */
ul.menuh {list-style-type: none; margin:0; padding: 0; overflow: hidden; background-color:#ED7C0A; }
ul.menuh li{float:left; border-right:1px solid #FFFFFF;}
ul.menuh li a {display: block; color: white; text-align: center; padding: 10px 12px; text-decoration: none; font-weight:bold; }
ul.menuh li a:hover:not(.active){
background-color:#FFFFFF; color:#ED7C0A; }
.active{background-color:#FFFFFF; text-align:left; color:#000000; }
/*fin menu horizontal*/

.sentencia{padding:30px 20px 20px 20px; border-bottom:1px solid #000; }
.sentencia .origen{text-align:center; font-weight:bold; }

.sentencia .info{margin:30px 0 10px 0; padding:5px 5px;  }
.sentencia .info .descripcion{margin:10px 0; display:none; padding:5px 10px; }
.sentencia .info .barra{font-weight:normal; color:#0000FF; cursor:pointer; }

p{margin:10px 0 5px 0; text-align:justify; text-indent:50px;}
p.derecha{text-align:right; font-weight:bold; margin:15px 0 30px 0; text-indent:0; }
p.sintab{text-indent:0; }
p.constancia{text-indent:0; }
b{font-size:inherit; font-weight:bold; }
i{font-size:inherit; font-style:italic; }
u{font-size:inherit; text-decoration:underline; }

table{width:99.9%; margin:30px 0px;  }
table tr td{width:33%; text-align:center; padding:20px 10px; font-weight:bold; }

iframe{width:100%; height:100%; border:0; margin:10px 0; padding:0; }
</style>




</head>

<body>
<div id="contenedor">	
	<div id="top">
		<ul class="menuh">
  			<li><a href="#rfecha01">30/09/2014 - Suprema Corte</a></li>
 			<li><a href="#rfecha02">09/12/2014 - Suprema Corte</a></li>
			<li><a href="#rfecha03">01/01/2016 - Suprema Corte</a></li>
  		</ul>	
		<div id="caratula">Caratula</div>
		<div style="clear:left;  "></div>
	</div><!--top-->
	
	<div id="contenido">
	<a id="rfecha01" name="rfecha01"></a>
	<div id="fecha01" class="sentencia">
		<div class="origen">ORIGEN</div>
		
		<div class="info">
			<a id="afecha01" class="barra" onClick="cbiaVer(this.id)">[+] <span style="color:#999999; font-size:75%; ">&nbsp;&nbsp;&nbsp;Informaci&oacute;n</span></a>
			<div id="dfecha01" class="descripcion">Descripción
				<p>párrafo</p>
			</div>
		</div><!--info-->
		
		<p class="derecha">párrafos derecha</p>
		<p>párrafos de la sentencia</p>
		<table class="firma">
			<tr><td>juez 1</td>
				<td>&nbsp;</td>
				<td>juez 2</td>
			</tr>
			<tr><td>&nbsp;</td>
				<td>juez 1</td>
				<td>&nbsp;</td>
			</tr>
		</table>
	</div><!--id="fecha01"-->
		
	<div id="fecha2" class="sentencia">
		<a id="rfecha02" name="rfecha02"></a>
		<div class="origen">ORIGEN</div>
		<div class="info">			
			<a id="afecha02" class="barra" onClick="cbiaVer(this.id)">[+] <span style="color:#999999; font-size:75%; ">&nbsp;&nbsp;&nbsp;Informaci&oacute;n</span></a>
			<div id="dfecha02" class="descripcion">Descripción
				<p>párrafo</p>
			</div>
		</div><!--info-->
		<p class="derecha">párrafos derecha</p>
		<p>párrafos de la sentencia</p>
		<table class="firma">
			<tr><td>juez 1</td>
				<td>&nbsp;</td>
				<td>juez 2</td>
			</tr>
			<tr><td>&nbsp;</td>
				<td>juez 1</td>
				<td>&nbsp;</td>
			</tr>
		</table>
	</div><!--id="fecha02"-->
	
		
	<div id="fecha3" class="sentencia">
		<a id="rfecha03" name="rfecha03"></a>
		<div class="origen">ORIGEN</div>
		<div class="info">			
			<a id="afecha03" class="barra" onClick="cbiaVer(this.id)">[+] <span style="color:#999999; font-size:75%; ">&nbsp;&nbsp;&nbsp;Informaci&oacute;n</span></a>
			<div id="dfecha03" class="descripcion">				
				<p><b>Auto Definitivo. Excepci&oacute;n previa: hace lugar</b></p>		
				<p><b>1. </b>Es definitivo y causa estado agotando la v&iacute;a, el acto emanado del Gobernador de la Provincia que no se dicta de oficio, sino dentro de un procedimiento en que el administrado intervino, raz&oacute;n por la cual resulta formalmente improcedente prolongar al respecto la v&iacute;a recursiva en el &aacute;mbito de la Administraci&oacute;n.</p>
			</div>
		</div><!--info-->
		<p class="derecha">fs. 100<br>CUIJ: 13-02123512-6((012174-11264501))</p>		
		<p>&nbsp;</p>
		<p class="sintab">Mendoza, 30 de Septiembre de 2014.<br></p>

<p><b>VISTOS:</b></p>
<p>El llamado al acuerdo de fs. 137,</p>
<p><b>CONSIDERANDO:</b></p>
<p><b>I.- Antecedentes.</b></p>
<p>Que a fs. 116/120 la demandada directa interpone excepci&oacute;n previa de caducidad de la acci&oacute;n por haber sido &eacute;sta presentada fuera del plazo legal. En tal sentido, afirma que se le dio intervenci&oacute;n en el procedimiento administrativo a la aqu&iacute; actora cuando, mediante notificaci&oacute;n por c&eacute;dula y en el expediente el d&iacute;a 11.09.2012, se le dio vista de las actuaciones para ejercer su derecho de defensa, en relaci&oacute;n al sumario iniciado para investigar irregularidades en el servicio concesionado de transporte del Grupo 400. Por ello, afirma que resulta sobreabundante la interposici&oacute;n posterior del recurso administrativo de revocatoria, que le fue t&aacute;citamente denegado por la demandada; y que en todo caso debi&oacute; demandar dentro del plazo legal contado desde la notificaci&oacute;n del Decreto n&deg; 943/13, acaecida en julio de 2013, que es el acto definitivo emanado del Gobernador, en virtud del cual se dispuso la caducidad de la concesi&oacute;n oportunamente otorgada a la impugnante.</p>
<p>A fs. 123 y vta. se hace parte Fiscal&iacute;a de Estado por intermedio de su Director de Asuntos Judiciales, quien manifiesta que estar&aacute; a lo que resuelva el Tribunal al respecto.</p>
<p><b><u>RESUELVE</u>:</b></p>
<p>1) No conceder el Recurso Extraordinario Federal interpuesto a fs. 149/170, con costas.</p>
<p>2) Regular honorarios del siguiente modo: Francisco R. LOSADA en la suma de PESOS CUATRO MIL ($4.000); Dr. Carlos G. GAL&Aacute;N en la suma de PESOS CUATRO MIL ($4.000); Dr. Pedro A. GARC&Iacute;A ESPETXE en la suma de PESOS DOS MIL ($2.000); Dra. Alicia L&Oacute;PEZ en la suma de PESOS DOS MIL ($2.000); y Dra. M. Estela EL&Iacute;AS en la suma de PESOS CINCO MIL SEISCIENTOS ($5.600). (Arts. 3, 13, 15, 16, 31 y ccs. de Ley n&deg; 3641).</p>
<p>Reg&iacute;strese. Notif&iacute;quese.</p>
<p>&nbsp;</p>
		
		
		<table>
			<tr><td>DR. ALEJANDRO PEREZ HUALDE<br>Ministro</td>
		<td>&nbsp;</td>
		<td>DR. OMAR ALEJANDRO PALERMO<br>Ministro</td>
	</tr>
	<tr><td>&nbsp;</td>
		<td>DR. JORGE HORACIO NANCLARES<br>Ministro</td>
		<td>&nbsp;</td>
	</tr>
		</table>
		
<p class="constancia">CONSTANCIA: La presente resoluci&oacute;n no es suscripta por el Dr. OMAR PALERMO por encontrarse en uso de licencia, art. 88 ap. III C.P.C. Secretar&iacute;a, 09 de diciembre de 2014.</p>
	</div>

<!----------------------------------------->	
	<a id="rfecha01" name="rfecha01"></a>
	<div id="fecha01" class="sentencia">
		<div class="origen">ORIGEN</div>
		
		<div class="info">
			<a id="afecha01" class="barra" onClick="cbiaVer(this.id)">[+] <span style="color:#999999; font-size:75%; ">&nbsp;&nbsp;&nbsp;Informaci&oacute;n</span></a>
			<div id="dfecha01" class="descripcion">Descripción
				<p>párrafo</p>
			</div>
		</div><!--info-->
		
		<iframe src="/fallos/csjn/Montivero.pdf"></iframe>
		<br>
		<iframe src="/fallos/csjn/Montivero_mpf.pdf"></iframe>
		
	</div><!--id="fecha01"-->
<!-------------------------------------------------------------------------------------------------->	
	
	</div><!--contenido-->

</div><!--contenedor-->

<script language="javascript" type="text/javascript">
function $(element) {
	var element = document.getElementById(element);
  	return element;
}

window.onload = function(){			
	var alto = $('top').offsetHeight;	
	$('contenido').style.marginTop = alto +"px";
}

function cbiaVer(id){
	if(id.charAt(0)=="a"){
		var d = id.replace("a", "d"); 		
		var enlace = $(id).innerHTML; 
		var actual = enlace.substr(0, 3);
		if(actual=="[+]"){			//alert("si"); //return;	
			$(d).style.display = "block";
			$(id).innerHTML = enlace.replace("[+]", "[-]")
		}else{
			$(d).style.display = "none";
			$(id).innerHTML = enlace.replace("[-]", "[+]")
		}		
	}
	return;
}

</script>
</body>
</html>
