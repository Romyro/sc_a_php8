<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="erreius";
$edi="ij";
//$edi="laley";
//$edi="microjuris";
//$edi="rubinzal";
$Ip = getRealIpAddr();
//$Ip=1;
switch($edi){
	case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
	case "eldial": $web="https://www.eldial.com"; break;
	case "erreius": $web="https://www.erreius.com/"; break;
	case "ij": $web="https://ar.ijeditores.com/"; break;
	//case "laley": $web="informacionlegal.com.ar"; $mas=""; break;
	case "microjuris": $web = "http://ar.microjuris.com"; break;
	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
}//end switch
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Andrada</title>

<style>

*{box-sizing:border-box; font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }
body{width:90%; margin:2px auto; padding:0 20px;  }

#top{background-color:#023E68; color:#FFFFFF; }
#top h1, #top h2{display:block; }
#top h1{background-color:#023E68; padding:10px 20px; font-size:22px; font-weight:bold; }
#top h1 .poju{font-size:19px; font-weight:normal; }
#top h2{background-color:#034F84; padding:5px 20px; font-size:18px; font-weight:normal; text-align:right; }

#pie p{text-align:right; font-size:12px; color:#012640; }
#pie p .mas{font-size: 10px; }
#pie p .mas a{font-size: inherit; color: inherit; }

p{font-size:15px; text-align:justify; }
b{font-family:inherit; font-size:inherit; font-weight:bold; color:inherit; }
.centro{text-align:center; }

.datos{margin:5px 0 10px 0; padding:15px 40px 0px 40px; border:1px solid #EEEEEE; }

.expediente, .fecha, .tribunal{font-weight:bold; padding:5px 0; }
.expediente{font-size:20px;  text-transform:uppercase; }
.tribunal{text-transform:uppercase; }

#ediOrigen div p{padding:5px 0 5px 0; }

p > a{font-size:16px; font-weight:bold; text-decoration:none; color:inherit; }
p .cita{font-size:14px; }

#actualidad, #eldial, #ij, #microjuris, #rubinzal{margin-top:20px; line-height:100%; }

#ediOrigen div .sumarios{margin:5px 0; padding:5px 0; }
#ediOrigen div .sumarios p{margin:10px 0; }

#actualidad .rojo {color:#A1161A; }

#eldial .rojo{color:#BF2126; }
#eldial .azul{color:#08517C; }
#eldial .celeste{color:#3A77BB; }
#eldial .sumarios{border-top:1px dotted #CCCCCC; margin:15px 0 10px 0; }

#erreius > p:nth-child(2){margin:10px 0; padding:10px 5px; border-top:1px solid #666666; border-bottom:1px solid #666666; font-size:14px; font-style:italic; font-weight:bold; }

#ij .rojo{color:#B93020; }
#ij .sumarios ol{font-size:15px; }
#ij .sumarios ol li{text-align:justify; font-size:15px; }
#ij .sumarios ol li{margin:0px 16px; padding: 0 5px;}
#ij p label{font-size:inherit; }

#microjuris .azul{color:#075084;  }
#microjuris .celeste{color:#01adf2; }

#rubinzal .azul, #rubinzal .sumarios h4{color:#337AB7; padding-top:15px; }
#rubinzal .sumarios p{line-height:120%; }

#texto p{line-height:150%; padding:10px 0; }

</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Jurisprudencia</h2>
</div>

<div class="datos">	
	<div class="expediente">Car&aacute;tula</div>
	<div class="fecha">28/06/2018</div>
	<div class="tribunal">Suprema Corte de Justicia, Sala Segunda, Mendoza </div>
		
	<div id="ediOrigen">
		
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: IJ-XDIII-219</span></p>
			<p><label>Voces: </label>Daño - Eximentes de la Responsabilidad - Deber de Seguridad - Responsabilidad del Banco</p>
			<p class="centro";><img src="SC/ij.png" alt="cuantificaci&oacute;n"></p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ul>
				  <li> Corresponde condenar a un banco a indemnizar por da&ntilde;os a un cliente   que fue asaltado y herido luego de extraer dinero en una de sus   sucursales, en tanto se acredit&oacute; que el accionante fue <em>marcado</em>&nbsp;cuando   extra&iacute;a efectivo dentro del establecimiento y lo siguieron hasta la   empresa en la que trabajaba, por lo que el banco desatendi&oacute; su deber de   seguridad, ya que el hecho de no advertir que alguien deambulara por el   lugar sin destino concreto fue un eslab&oacute;n no menor en el iter delictivo   que concluy&oacute; en el lamentable hecho, m&aacute;xime cuando la modalidad de robo   empleada por los delincuentes no puede ser alegada como un hecho   imprevisible por la accionada, pues resulta de p&uacute;blico conocimiento que   existen bandas que, aprovech&aacute;ndose justamente de las falencias de las   entidades bancarias, ingresan a las sucursales con el &uacute;nico objetivo de <em>marcar</em>&nbsp;a los clientes para luego asaltarlos.</li>
			  </ul>
				<br>
                <ul>
                  <li> El banco privado, como profesional y protagonista de la planificaci&oacute;n   de sus funciones, se encuentra impedido de alegar, en general, el caso   fortuito o de fuerza mayor como situaciones de imprevisi&oacute;n, dado que   debe realizar una mayor evaluaci&oacute;n de riesgos, lo que le permite   advertir los inconvenientes funcionales propios de su actividad, como   que cuando cualquier persona pod&iacute;a observar los movimientos de los   clientes en la caja de la sucursal, un atraco a la salida del banco   resulta previsible.</li>
                </ul>
                <br>
                <ul>
                  <li> El asalto a mano armada, luego de la salida de un banco, aun cuando   &eacute;ste ocurra a distancia del mismo no configura por s&iacute; solo una   circunstancia eximente de responsabilidad, sobre todo teniendo en cuenta   la frecuencia de este tipo de hechos, que los torna previsibles. Para   considerar configurado un eximente, debe tratarse de situaciones   excepcionales; por ejemplo, hechos de vandalismo, robos en banda, que   son hechos abruptos y extraordinarios que no pueden resistirse.</li>
                </ul>
                <p>&nbsp;</p>
			
		  </div>
		</div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		

		
<div id="texto" class="datos">
	<p>PEGAR TEXTO DEL FALLO</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>


</body>
</html>
