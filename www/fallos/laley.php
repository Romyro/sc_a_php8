<?php
include("../funciones/ip.php");
$edi="laley";
$Ip = getRealIpAddr();
//$Ip=1;
switch($edi){
	case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
	case "eldial": $web="https://www.eldial.com"; break;
	case "erreius": $web="https://www.erreius.com/"; break;
	case "ij": $web="https://ar.lejister.com/index.php"; break;
	case "laley": $web="https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1"; $mas=""; break;
	case "microjuris": $web = "http://ar.microjuris.com"; break;
	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
}//end switch
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>...</title>
<link href="/fallos/css/tablas.css" rel="stylesheet" type="text/css"/>
<style>
*{font-family:Arial, Helvetica, sans-serif; margin:0; padding:0; font-size:14px; }

body{width:99%; margin:5px auto; border:1px solid #000; }

#contenedor{
margin:1px; 
border:1px solid #CCCCCC;
background-color:#FFFFFF;
color:#000000;
}

#descarga{
margin:0;
padding:5px 15px;
text-align:right;
/*border-top:6px solid #1E9DD0;
background-color:#1881AB;
*/
border-top:6px solid #666666;

background-color:#FF8000;
color:#FFFFFF;
}

#div.vetexto{
/*font-size:87.5%;*/
padding:20px;
text-align:justify;
border-top:0px solid #CCCCCC;
background-color:#FFFFFF;
}

#pie{
text-align:right;
font-size:68.8%;
padding:5px;}

div.cuadro{border:1px solid #ccc; width:90%; margin:20px auto; }
table{border:0px solid #000; width:100%; }

table tbody tr td{text-align:center; font-size:13px;
padding:2px 1px; border:1px solid #CCC; line-height:115%; border-bottom:0;}


#datos, #sumarios, #fallo, #hechos, #resolucion{padding:15px 4%; }
p{text-align:justify; }

p.origen{color:#FF8000; font-weight:bold; text-transform:uppercase; font-size:143%; padding:10px 0;  }
p.caratula{color:000000; font-weight:bold; text-transform:uppercase; font-size:120%; line-height:130%; padding:10px 0; }
p.editorial{color:#00000; font-weight:bold; padding:10px 0; font-size:120%; }
#fallo p/*, #sumarios p*/{line-height:150%; margin:2em 0; }
#datos p label{color:#999999; font-size:12px; font-weight:bold; }
#datos p a{color:#1881AB; font-size:inherit; font-weight:bold; }
div.tit{text-align:center; background-color:#1881AB; color:#FFFFFF; padding:5px 0; width:90%; margin:20px auto;  border:1px solid #1881AB; }
b{font-weight:bold; font-size:inherit; }

tr.encabeza{color:#0E4961; background-color:#E2E7E9;}
tr.encabeza td{padding:7px 0; border-bottom:0; }


p.tit{padding:5px 10px; color:#FFFFFF; }
p.txt{padding:10px; }
.subcr a{padding:10px; color:#FFFFFF; }

#resolucion p.tit{padding:10px; margin-bottom:10px; font-weight:bold; }
html body div#contenedor div#resolucion p{padding:5px; line-height:140%; }

#resolucion p.tit{color:#000000; font-size:120%; }
div div.subcolumns{background-color:#FFA200; }
.subcolumns .c10r .subcr a{cursor:pointer; }
</style>
</head>

<body>
<div id="contenedor">
	<div id="descarga">BIBLIOTECA MART&Iacute;N ZAPATA</div>
	<div id="datos">
		<p class="origen">Juzgado de Familia Nro. 2 de Mendoza</p>
	   	<p class="caratula">M. M. C. y M. G. J. y R. F. N. s/ medidas autosatisfactivas <br>&bull; 06/09/2017</p>
		<p class="editorial">Thomsom Reuters - La Ley - Cita Online: AR/JUR/60950/2017 </p>
	
		<p><br></p>
		<p><label>Voces:</label> 
		DERECHO INTERNACIONAL HUMANITARIO - DERECHOS HUMANOS - DETERMINACION DE LA MATERNIDAD - FACULTADES DE LOS JUECES - FILIACION - LAGUNA DEL DERECHO - MATERNIDAD SUBROGADA - PROTECCION DE LA FAMILIA - TECNICAS DE REPRODUCCION HUMANA ASISTIDA - VOLUNTAD PROCREACIONAL</p>	
  </div>
  
  <div id="hechos" >
  	<div id="phechos" class="subcolumns">
		<div class="c90l"><p class="tit">HECHOS</p></div>
		<div class="c10r"><div class="subcr"><a id="ahechos" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
   	<p class="txt" id="dhechos">Se solicit&oacute; autorizaci&oacute;n judicial para una pr&aacute;ctica de gestaci&oacute;n por sustituci&oacute;n y posterior determinaci&oacute;n de la filiaci&oacute;n del nasciturus, estableciendo que su madre era la mujer que hab&iacute;a tenido la voluntad procreacional. La pr&aacute;ctica se realiz&oacute;, previo al pronunciamiento del juez interviniente, y sucedido el nacimiento, este se pronunci&oacute; en relaci&oacute;n a la cuesti&oacute;n filiatoria.</p>
  </div>
  
  <div id="sumarios">
	<div id="psumari" class="subcolumns">
		<div class="c90l"><p class="tit">SUMARIOS</p></div>
		<div class="c10r"><div class="subcr"><a id="asumari" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
	<div id="dsumari">
		<p class="txt">1 - En ausencia de regulaci&oacute;n, la t&eacute;cnica de la gestaci&oacute;n por sustituci&oacute;n debe analizarse desde una perspectiva integradora del Derecho, teniendo en el derecho a la vida familiar y en particular a la conformaci&oacute;n de la familia, puesto que este, as&iacute; como la protecci&oacute;n de la familia constituyen uno de los derechos esenciales garantizados por la normativa y la jurisprudencia del Sistema Interamericano de Derechos Humanos.</p>
		<p class="txt">2 - La voluntad procreacional es la fuente de creaci&oacute;n del v&iacute;nculo en la reproducci&oacute;n humana asistida; el art. 562 C&oacute;d. Civil y Comercial, en cuanto no reconoce la maternidad de la mujer comitente que ha expresado su voluntad procreacional mediante el consentimiento informado, sino la de la mujer gestante, constituye en el caso de gestaci&oacute;n por sustituci&oacute;n una barrera para el ejercicio de derechos humanos y fundamentales reconocidos en los instrumentos internacionales de derechos humanos de la m&aacute;xima jerarqu&iacute;a jur&iacute;dica, tanto de personas adultas como menores de edad, lo que torna ese texto normativo inaplicable.</p>
	</div>
  </div>
  
  <div id="resolucion">
  	<p class="tit">TEXTO COMPLETO</p>
	
    <p>Expte. N&deg; 3099/16</p>
    <p>1&ordf; Instancia.- Mendoza, septiembre 6 de 2017.</p>
    <p>Resulta:</p>
    <p>Que a fs. 98/120 se presenta el Ab. R. en representaci&oacute;n de F. N. R., M. C. M. y G. J. M. e interpone una acci&oacute;n declarativa de certeza con medida autosatisfactiva para requerir autorizaci&oacute;n judicial a fin de iniciar t&eacute;cnica m&eacute;dica de gestaci&oacute;n por sustituci&oacute;n, y que se determine la filiaci&oacute;n del o los bebes que nazcan.</p>
	<p>&nbsp;</p>
  </div>
  
  
</div><!--contenedor-->
<script language="javascript" type="text/javascript">
function $(element) {
	var element = document.getElementById(element);
 	return element;
}
function cbiaVer(id){
	if(id.charAt(0)=="a"){
		var d = id.replace("a", "d"); 
		var p = id.replace("a", "p"); 
		var enlace = $(id).innerHTML; 
		var actual = enlace.substr(0, 3);
		if(actual=="[+]"){			//alert("si"); //return;	
			$(d).style.display = "block";
			$(id).innerHTML = enlace.replace("[+]", "[-]");
			$(p).style.backgroundColor = "#FFA200";
		}else{
			$(d).style.display = "none";
			$(id).innerHTML = enlace.replace("[-]", "[+]");
			$(p).style.backgroundColor = "#CCCCCC";
			
			
		}		
	}
	return;
}
</script>

</body>
</html>
