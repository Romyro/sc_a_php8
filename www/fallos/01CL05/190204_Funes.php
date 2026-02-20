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
<title>Funes</title>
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
		<p class="origen">C&Aacute;mara 5a del Trabajo de Mendoza</p>
	   	<p class="caratula">Funes, Rodrigo Maximiliano c. Galeno A.R.T. S.A. s/ accidente <br>
   	    &bull; 04/02/2019 </p>
		<p class="editorial">Thomsom Reuters - La Ley - Cita Online: AR/JUR/186/2019</p>
	
		<p><br></p>
		<p><label>Voces:</label> 
		ACCIDENTE DE TRABAJO - ACCIDENTE IN ITINERE - ASEGURADORA DE RIESGOS DEL TRABAJO - DENUNCIA DEL ACCIDENTE DE TRABAJO - PERITO - PRUEBA PERICIAL</p>	
  </div>
  
  <div id="hechos" >
  	<div id="phechos" class="subcolumns">
		<div class="c90l"><p class="tit">HECHOS</p></div>
		<div class="c10r"><div class="subcr"><a id="ahechos" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
   	<p class="txt" id="dhechos">Un trabajador tuvo un accidente vial cuando volv&iacute;a de su trabajo. Interpuso una demanda contra la ART.  Fue acogida..</p>
  </div>
  
  <div id="sumarios">
	<div id="psumari" class="subcolumns">
		<div class="c90l"><p class="tit">SUMARIOS</p></div>
		<div class="c10r"><div class="subcr"><a id="asumari" class="barra" onClick="cbiaVer(this.id)">[-]</a></div></div>
	</div>
	<div id="dsumari">
		<p class="txt">1 - La ART acept&oacute; el accidente in itinere denunciado por el trabajador, toda vez que recibi&oacute; la denuncia e inmediatamente brind&oacute; las prestaciones m&eacute;dicas correspondientes, sin haber notificado en el plazo legal estipulado el rechazo del accidente. </p>
		<p class="txt">2 - La prueba pericial debe descartarse como prueba &uacute;til a fin de acreditar los hechos controvertidos, ya que el experto falt&oacute; a su deber como auxiliar de la justicia realizando un informe que no se presenta como objetivo y cient&iacute;ficamente fundado; a lo que se suma que no inform&oacute; que era el c&oacute;nyuge de la m&eacute;dica que expidi&oacute; el certificado m&eacute;dico del actor.</p>
	</div>
  </div>
  
  <div id="resolucion">
  	<p class="tit">TEXTO COMPLETO</p>
	
   <p>CUIJ: 13-03810181-6((010405-153739)) </p>
<p><strong>2&ordf; Instancia</strong>.- Mendoza, febrero 4 de 2019. </p>
<p><em>Resulta: </em>I. A fs. 33/42 interpuso demanda el se&ntilde;or Rodrigo Maximiliano Funes por intermedio de su apoderada la Dra. M. C. M. contra Galeno ART SA por $361.330,71, o lo que en m&aacute;s o menos resulte de las probanzas, en concepto de indemnizaci&oacute;n por incapacidad laboral como consecuencia de un accidente in itinere. </p>
<p>Relat&oacute; que su mandante trabaja en Mendo Reggio SRL como empleado de comercio. Denunci&oacute; que el d&iacute;a 7 de agosto de 2014 cuando volv&iacute;a del trabajo tuvo un accidente vial y que como consecuencia del mismo tuvo policontusiones varias, fractura de tibia y peron&eacute; de miembro inferior derecho, por lo que fue intervenido quir&uacute;rgicamente y se le realiz&oacute; osteos&iacute;ntesis. Relat&oacute; los tr&aacute;mites ante la aseguradora, la Comisi&oacute;n M&eacute;dica y las prestaciones m&eacute;dicas brindadas. Sostuvo que no puede correr ni caminar largos trayectos, ni realizar deportes ya que siente fuertes dolores que le impiden continuar. Aleg&oacute; que tiene un 35% de incapacidad y lo fund&oacute; en el certificado m&eacute;dico de parte que acompa&ntilde;&oacute;. Plante&oacute; la inconstitucionalidad de los art&iacute;culos 6, 8, 21, 22, 46 y 49 de la Ley 24.557. Asimismo plante&oacute; la inconstitucionalidad de la ley 7198. Formul&oacute; liquidaci&oacute;n. Fund&oacute; en derecho. Ofreci&oacute; prueba y solicit&oacute; en consecuencia. </p>
<p>A fs. 48 la actora amplia demanda, acompa&ntilde;a dictamen de Comisi&oacute;n M&eacute;dica y denuncia la percepci&oacute;n de un pago por la suma de $182.573,53. Reformula liquidaci&oacute;n. Solicita el adicional previsto en el art&iacute;culo 3 de la ley 26.773. </p>
<p>II. A fs. 50 se orden&oacute; correr traslado de la demanda y su ampliaci&oacute;n, compareci&oacute; Galeno ART SA (fs. 62/76), consinti&oacute; la competencia del Tribunal. Ratific&oacute; el pago. Ofreci&oacute; prueba. Subsidiariamente solicit&oacute; compensaci&oacute;n. Formul&oacute; negativa general y particular de los hechos invocados en la demanda. Impugn&oacute; la liquidaci&oacute;n. Contest&oacute; los planteos de inconstitucionalidad. Solicit&oacute; la aplicaci&oacute;n de la ley 24.307 y 24.432. Ofreci&oacute; prueba, solicit&oacute; en consecuencia. Formul&oacute; reserva del caso federal. </p>
<p>III. A fs. 77 se corri&oacute; traslado del art. 47 de CPL; que contest&oacute; la actora a fs. 78/79, hizo una negativa general y particular, ratific&oacute; la demanda en todos sus t&eacute;rminos. A fs. 81 se expidi&oacute; Fiscal&iacute;a de C&aacute;maras respecto a las inconstitucionalidades deducidas. </p>
<p>A fs. 83 se hizo lugar al planteo de inconstitucionalidad de los art&iacute;culos 8, 21, 22 y 46 de la ley 24.557. A fs. 85 obra auto de sustanciaci&oacute;n. A fs. 88 acept&oacute; el cargo el perito m&eacute;dico traumat&oacute;logo Dr. L. M.. A fs. 89 acept&oacute; el cargo el perito m&eacute;dico L. G.. A fs. 99/101 se present&oacute; la pericia m&eacute;dica traumatol&oacute;gica. A fs. 103 el demandado impugn&oacute; la pericia, observaci&oacute;n que fue contestada por el perito a fs. 105. A fs. 19 renunci&oacute; al cargo la Dra. G., a fs. 113 se practic&oacute; nuevo sorteo y a fs. 115 acept&oacute; el cargo el Dr. G. Qui&eacute;n present&oacute; la pericia a fs. 120/122. A fs. 127 el demandado impugn&oacute; la pericia m&eacute;dica. A fs. 133 acept&oacute; el cargo el perito contador y present&oacute; la pericia a fs. 134/136. A fs. 142 la actora desisti&oacute; de su prueba pendiente y solicit&oacute; se emplace a la demandada a producir su prueba, esta &uacute;ltima inform&oacute; que no ten&iacute;a prueba pendiente. A fs. 150 se fij&oacute; audiencia de vista de causa. La que tuvo lugar conforme fs. 155 y a fs. 156 se llam&oacute; autos para sentencia. </p>
<p>De conformidad con lo dispuesto en el art. 69 del C.P.L. el Tribunal se plantea las siguientes cuestiones a resolver: </p>
<p>1&ordf; Existencia de la relaci&oacute;n laboral. Relaci&oacute;n de Aseguramiento 2&ordf; Procedencia de los rubros reclamados. 3&ordf; Costas </p>
<p>1&ordf; cuesti&oacute;n. - La doctora <em>Funes</em> dijo: </p>
<p>El v&iacute;nculo laboral invocado por la actora surge acreditado con los bonos de sueldo acompa&ntilde;ados, los que dan cuenta que el Sr. Funes se desempe&ntilde;aba para Mendo Reggio SRL (fs. 17/31). V&iacute;nculo que adem&aacute;s ha sido reconocido en el responde de la Aseguradora. Frente al c&uacute;mulo probatorio descripto, queda plenamente acreditada la efectiva prestaci&oacute;n del servicio (art. 45 in fine C.P.L), realizadas por el actor para el Mendo Reggio SRL. </p>
<p>Del mismo modo, el contrato de afiliaci&oacute;n entre el principal del actor y la demandada ha sido tambi&eacute;n expresamente reconocido a fs. 62 de la contestaci&oacute;n de la demanda, raz&oacute;n por la cual, no siendo este tampoco un hecho controvertido entre los litigantes, tengo por demostrado en la especie que entre el empleador del demandante y la accionada, exist&iacute;a un contrato de afiliaci&oacute;n en los t&eacute;rminos de la Ley 24.557 que las vinculaba jur&iacute;dicamente conforme dicho cuerpo legislativo. Ello se ve reforzado a partir de la prueba instrumental que luce a fs. 5, 7/16 (constancia de denuncia, ficha de rehabilitaci&oacute;n, constancia de atenci&oacute;n m&eacute;dica y fin de tratamiento) y fs. 45/47 (carta documento de fs. 45 y dictamen m&eacute;dico de la Superintendencia de Riesgos del Trabajo). </p>
<p>En cuanto a la competencia del Tribunal y los planteos de inconstitucionalidad los mismos fueron resueltos a fs. 83. </p>
<p>As&iacute; voto. </p>
<p>2&ordf; cuesti&oacute;n. - La doctora <em>Funes</em> dijo: </p>
<p>Admitida la relaci&oacute;n laboral corresponde expedirse sobre la procedencia de la indemnizaci&oacute;n demandada para lo cual ser&aacute; necesario determinar la existencia del accidente in itinere; la existencia de la dolencia reclamada y su relaci&oacute;n causal con el accidente de trabajo sufrido y el grado de incapacidad que le produce. </p>
<p>I. Accidente in itinere. </p>
<p>a. La existencia del accidente in itinere fue probada con la constancia emitida por la Oficina Fiscal de Godoy Cruz N&deg; 4 (fs. 4) que dio cuenta del accidente vial en el cual particip&oacute; el actor. Hecho que dio origen a los autos N&deg; 81834/14/08. </p>
<p>Por otro lado, la aceptaci&oacute;n del accidente in itinere por parte de la aseguradora se acredit&oacute; con la copia de la denuncia del siniestro (ver fs. 5) y las prestaciones en especie otorgadas por Galeno ART, tales como resonancia magn&eacute;tica, fisioterapia y tratamiento quir&uacute;rgico. La aceptaci&oacute;n tambi&eacute;n luce acreditada con el pago de las prestaciones dinerarias por la incapacidad del 14,30% determinada por la Comisi&oacute;n M&eacute;dica (ver fs. 45/47). </p>
<p>b. A mayor abundamiento, el art&iacute;culo 6 del decreto 717/1996 (modificado por el decreto 1475/2015) establece la obligaci&oacute;n a cargo de las aseguradoras de recibir las denuncias, contando con un plazo de 10 d&iacute;as de recibidas las mismas para aceptar o rechazar el siniestro con pr&oacute;rroga de igual plazo cuando existan circunstancias objetivas que imposibiliten el conocimiento acabado de la pretensi&oacute;n. Por lo que ante el silencio de la aseguradora se entender&aacute; como aceptada la pretensi&oacute;n. </p>
<p>En el caso, conforme a la prueba instrumental acompa&ntilde;ada a fs. 09/10, Provincia ART SA recibi&oacute; la denuncia e inmediatamente brind&oacute; las prestaciones m&eacute;dicas correspondientes, sin haber notificado en el plazo legal estipulado el rechazo del accidente, lo que implic&oacute; la aceptaci&oacute;n del mismo. En similar sentido se ha expedido el Superior Tribunal Provincial en los autos N&deg; 107.613 &ldquo;Zapata&rdquo; (05/02/2014) y expediente N&deg; 13-03898371-1/1, &ldquo;Tejada&rdquo; (08/03/2017). </p>
<p>II. Existencia de la dolencia reclamada y su relaci&oacute;n causal con el accidente de trabajo sufrido. </p>
<p>1. Incapacidad. Pruebas producidas en el proceso. </p>
<p>a. Certificado m&eacute;dico. </p>
<p>Respecto de la dolencia objeto de reclamo verifico que el actor reclam&oacute; un 35% de incapacidad parcial y permanente en funci&oacute;n de la fractura de tibia y peron&eacute; del miembro inferior derecho. El actor intent&oacute; acreditar este extremo con un certificado m&eacute;dico suscripto por la Dra. E. A. M., que rola a fs. 3. </p>
<p>Considero que dicho certificado m&eacute;dico de parte presenta un valor probatorio relativo, requiriendo otros medios para poder generar convicci&oacute;n, ello en virtud de que, a mi entender, se trata de un instrumento en que la contraria no ha tenido intervenci&oacute;n ni participaci&oacute;n en su elaboraci&oacute;n ni en sus conclusiones y tampoco ha podido ejercer acto alguno de contralor en su confecci&oacute;n, reduciendo su valor probatorio en el proceso. </p>
<p>Pero m&aacute;s all&aacute; de lo expuesto, la m&eacute;dica certificante no indica los valores de la limitaci&oacute;n funcional que constata y el porcentaje de incapacidad calculado no coincide con el baremo legal. Por lo que las falencias detectadas impiden otorgarle valor dirimente respecto de los extremos objeto de controversia. </p>
<p>b. Acta de audiencia m&eacute;dica de la Superintendencia de Riesgos de Trabajo. </p>
<p>La Comisi&oacute;n M&eacute;dica N&deg; 4 para fecha 12/05/2015 -luego del an&aacute;lisis de los estudios m&eacute;dicos y el examen f&iacute;sico del actor- diagnostic&oacute; traumatismo de tobillo derecho con fractura de pil&oacute;n tibial y mal&eacute;olo peroneo operada (ver fs. 13/14). </p>
<p>En consecuencia con lo antes dicho para fecha 29/09/2015 formaliz&oacute; un dictamen m&eacute;dico por el cual diagnostic&oacute; como lesi&oacute;n: fractura bimaleolar derecha con congruencia articular determinando un 12% de incapacidad, adicion&aacute;ndole un 2,3% de incapacidad por los factores de ponderaci&oacute;n (ver fs. 46/47) </p>
<p>c. Pericia m&eacute;dica traumatol&oacute;gica del Dr. L. M., matr&iacute;cula ... (fs. 99/101). </p>
<p>El informe dio cuenta de las limitaciones funcionales. Efectu&oacute; el examen cl&iacute;nico y concluy&oacute; que el actor padeci&oacute; traumatismo de pierna derecha con fractura desplazada de mal&eacute;olos tibial y peroneo con escoriaciones. </p>
<p>En coincidencia con el dictamen de la Comisi&oacute;n M&eacute;dica determin&oacute; un 12% de incapacidad por la fractura de mal&eacute;olos tibial y peron&eacute; con congruencia articular. Luego adicion&oacute; un 3% por la limitaci&oacute;n en la movilidad constatada. M&aacute;s un 3% por la dificultad leve en la realizaci&oacute;n de las tareas habituales y por la edad del trabajador al momento del accidente (factores de ponderaci&oacute;n). En definitiva, determin&oacute; un 18% de incapacidad de la total obrera. </p>
<p>Cabe resaltar que el baremo legal (decreto 659/1996) estable un rango de incapacidad para la lesi&oacute;n de fractura bimaleolar con congruencia articular entre el 10% y el 15%. Por lo que el porcentaje del 12% dispuesto por el perito luce acorde al baremo y adem&aacute;s es coincidente con el dictamen de la Comisi&oacute;n M&eacute;dica. </p>
<p>Sin embargo, yerra el perito cuando adiciona al porcentaje de incapacidad (12%) la limitaci&oacute;n en la movilidad. N&oacute;tese que expresamente la tabla de incapacidades laborales dispone que a la incapacidad (factura bimaleolar) no debe adicionarse la correspondiente a repercusi&oacute;n funcional y acortamiento del miembro. Por lo que me apartar&eacute; de la pericia en este aspecto. </p>
<p>Nuestro m&aacute;ximo Tribunal tiene dicho que &ldquo;la aplicaci&oacute;n de la tabla de evaluaci&oacute;n de incapacidades laborales (T.E.I.L.) no puede ser obviado...teniendo en cuenta que la ley de riesgos del trabajo constituye un sistema jur&iacute;dico cerrado, que se encuentra integrado por su propia tabla de incapacidades (causa N&deg; 13-01941852-3/1 &ldquo;Barrera&rdquo;, 04/09/2017). </p>
<p>Tal es as&iacute;, que el art. 9 de la ley 26.773 ha recogido ese criterio antes expuesto al disponer que: &ldquo;Para garantizar el trato igual a los damnificados cubiertos por el presente r&eacute;gimen, los organismos administrativos y los tribunales competentes deber&aacute;n ajustar sus informes, dict&aacute;menes y pronunciamientos al Listado de Enfermedades Profesionales previsto como Anexo I del Decreto 658/1996 y a la Tabla de Evaluaci&oacute;n de Incapacidades prevista como Anexo I del Decreto 659/1996 y sus modificatorios, o los que los sustituyan en el futuro&rdquo;. </p>
<p>En lo que respecta a los factores de ponderaci&oacute;n, evaluando las tareas normales del actor (que implican permanecer de pie por ser vendedor) considero -en coincidencia con el perito traumat&oacute;logo- que tiene dificultad leve para la realizaci&oacute;n de las tareas habituales por lo que le corresponde un 1,2% (12*10%) de incapacidad. No se acredit&oacute; que la dolencia amerite recalificaci&oacute;n. Y le corresponde un 3% de incapacidad atento a que el momento del accidente el actor ten&iacute;a 24 a&ntilde;os. En definitiva, considero probado que el actor padece un 16,2% de incapacidad. </p>
<p>d. Pericia m&eacute;dica J. G., matr&iacute;cula ... </p>
<p>d.1. En primer lugar, advierto que el certificado m&eacute;dico que sirve de base para la presente demanda (ver fs. 3), ha sido confeccionado y suscripto por la Dra. E. A. M., la que ostenta un v&iacute;nculo familiar con el perito m&eacute;dico (esposos). </p>
<p>La omisi&oacute;n de denunciar el v&iacute;nculo familiar con la Dra. E. A. M. por parte del perito G. ha privado a las partes y al Tribunal de la posibilidad de recusarlo. En una clara violaci&oacute;n -como auxiliar t&eacute;cnico del Poder Judicial- a los deberes de probidad y lealtad procesal que pesan sobre &eacute;l por tratarse de una funci&oacute;n p&uacute;blica que cumple como auxiliar del Poder Judicial (art&iacute;culos 12, 14, 19 y 22 CPCyT). </p>
<p>Cabe resaltar que no es la primera vez que se da esta situaci&oacute;n. La Primera C&aacute;mara de Trabajo de la Primera Circunscripci&oacute;n Judicial ha advertido la misma situaci&oacute;n en autos N&deg; 49403, 153.112 y 152.158 por lo que conforme las facultades previstas en el art&iacute;culo 46 del CPCyT y en el entendimiento de que el perito ha faltado a los deberes de probidad y lealtad en una clara violaci&oacute;n a lo dispuesto por el art&iacute;culo 22 del CPCyT se remitir&aacute; compulsa a la Sala II, a la Sala III de la Suprema Corte de Justicia; a la Oficina de Profesionales y al Consejo Deontol&oacute;gico para que ponderen si la reiterada conducta del perito amerita sanci&oacute;n. </p>
<p>d. 2. En cuanto a la pericia practicada en autos, adelanto que el an&aacute;lisis objetivo de este informe t&eacute;cnico (fs. 120/122) impide otorgarle valor dirimente respecto de los extremos objeto de controversia. Explicar&eacute; porqu&eacute;. </p>
<p>Teniendo en cuenta la necesaria fundamentaci&oacute;n objetiva que debe contar toda pericia judicial, observo que el perito basa su informe, entre otras cosas, en el examen cl&iacute;nico del actor donde constata limitaciones funcionales que difieren de las constatadas por el perito traumat&oacute;logo y por la Comisi&oacute;n M&eacute;dica. </p>
<p>En efecto, tanto el perito traumat&oacute;logo como la Comisi&oacute;n m&eacute;dica coinciden en la limitaci&oacute;n funcional otorgada, lo que por lo menos, hace sospechar a esta magistrada de la veracidad de la limitaci&oacute;n funcional constata por el perito m&eacute;dico Dr. G. Sin perjuicio de lo expuesto, como se dijo, el porcentaje contemplado por el baremo legal incluye la repercusi&oacute;n funcional y el acortamiento del miembro. </p>
<p>Luego, el perito transcribe informaci&oacute;n de una supuesta bibliograf&iacute;a m&eacute;dica que no cita y que resulta tan gen&eacute;rica que es imposible saber si se refiere al actor. </p>
<p>Por &uacute;ltimo, cuantifica la incapacidad en un 25% apart&aacute;ndose del baremo legal, baremo que como se dijo, resulta de aplicaci&oacute;n obligatoria. </p>
<p>En conclusi&oacute;n, la pericia m&eacute;dica no aporta ninguna informaci&oacute;n objetiva. Por otro lado, tampoco contest&oacute; las observaciones efectuadas por la demandada (fs. 127/128). </p>
<p>d.3. Arazi, explica que el perito debe suministrar los antecedentes y explicaciones que justifiquen su convicci&oacute;n sobre los puntos en que se expide para asesorar al juez a quien le corresponde valorar el acierto de las conclusiones periciales&rdquo; (Arazi, Roland &ldquo;Derecho Procesal Civil y Comercial&rdquo;, T. I., Ed. Rubinzal Culzoni, 1999, p. 482). </p>
<p>Nuestro Superior Tribunal tiene dicho, con el voto preopinante de la Dra. Kemelmajer de Carlucci quien cita a Bueres, que la prueba pericial no es prueba legal ni vinculante para el magistrado, y que &eacute;l est&aacute; dotado de amplias facultades para apreciarla con los l&iacute;mites objetivos que le imponen las reglas de la sana cr&iacute;tica; &eacute;l puede apartarse de conclusiones del experto si son equ&iacute;vocas, poco fundadas, oscuras, contradictorias. (LS 411-129). En similar sentido ver causa N&deg; 13-00847413-8/1 &ldquo;Nieto&rdquo; 22/06/2016. </p>
<p>La Corte Federal ha dicho, en el Caso &ldquo;Migoya, Carlos&rdquo; que &ldquo;...los dict&aacute;menes periciales en nuestro sistema no revisten el car&aacute;cter de prueba legal y est&aacute;n sujetos a la valoraci&oacute;n de los jueces con arreglo a las pautas del Art&iacute;culo 477 del C&oacute;d. Proc. Civ. y Com. de la Naci&oacute;n, esto es, teniendo en cuenta la competencia del perito, los principios cient&iacute;ficos o t&eacute;cnicos en que se funda, la concordancia de su aplicaci&oacute;n con las reglas de la sana cr&iacute;tica, las observaciones formuladas por los consultores t&eacute;cnicos o los letrados y los dem&aacute;s elementos de convicci&oacute;n que la causa ofrezca&rdquo;. </p>
<p>Y contin&uacute;a: &ldquo;De ah&iacute; que los dict&aacute;menes periciales no sean obligatorios para los jueces cuando las circunstancias objetivas de la causa aconsejan no aceptar plenamente sus conclusiones (conf. &ldquo;Klia SA c. Administraci&oacute;n Nacional de Aduanas&rdquo;, Fallos: 317:1716) o bien cuando el dictamen carece de una explicaci&oacute;n fundada que las justifique (causa &ldquo;Diprom SACIFI c. Santa Cruz, Provincia de&rdquo;, Fallos: 318:1632), situaciones que se configuran en el presente caso. </p>
<p>Por lo que &ldquo;los dict&aacute;menes periciales no son obligatorios para los jueces cuando las circunstancias objetivas de la causa aconsejan no aceptar plenamente sus conclusiones -Fallos: 317:1716- o bien cuando el dictamen carece de una explicaci&oacute;n fundada que las justifique -Fallos: 318:1632; 334:1821- (ver considerando 20, caso &ldquo;Migoya&rdquo;), situaciones que se configuran en el presente caso&rdquo;. (CS, &ldquo;Consultora Megator SA c. Estado Nacional s/ ordinario, 09/12/2015). </p>
<p>En el mismo sentido se ha pronunciado la Suprema Corte de Justicia de Buenos Aires, quien ha dicho que &ldquo;...carece de valor probatorio el dictamen pericial que no se funda en motivaciones valederas...&rdquo; (SCJBA, &ldquo;Calix SA c. Provincia de Buenos Aires&rdquo;, 12/04/2006). </p>
<p>Por las razones expuestas y antecedentes jurisprudenciales citados juzgo que la pericia resulta inoficiosa y la descarto como prueba &uacute;til a fin de acreditar los hechos controvertidos. El Dr. J. A. G., matricula ..., falt&oacute; a su deber como auxiliar de la justicia realizando un informe que no re&uacute;ne los requisitos del art. 183 ap. III del C.PCCyT ni se presenta como objetivo y cient&iacute;ficamente fundado, sin sustento t&eacute;cnico, impreciso que lo descalifica como prueba en la causa, resultando inoficioso para la misma y carente de toda utilidad; en raz&oacute;n de ello, con fundamento en lo dispuesto por el art. 183 inc. I y IV del CPC (art. 108 CPL), corresponde apartarme del informe pericial rendido y disponer la p&eacute;rdida del derecho a honorarios del perito designado en la causa. </p>
<p>En similar sentido se resolvi&oacute; en la causa &ldquo;Moral, Ricardo C. c. Cotax Vivienda y Cr&eacute;d. para Prop. de autom&oacute;viles de Alquiler y Afines Ltda.&rdquo; 21/09/1989 T. 312, P. 1816 y la SCJM, Sala I en el caso N&deg; 89.461 &ldquo;Chiapini&rdquo;, del 30/08/2008. </p>
<p>Asimismo, en el caso &ldquo;D&iacute;az&rdquo; nuestro Superior Tribunal provincial dijo que una pericia era directamente descartable por falta de fundamentaci&oacute;n t&eacute;cnica y f&aacute;ctica (20/12/2004; LS 311-67). </p>
<p>2. Por lo que coincido con el perito traumat&oacute;logo y la Comisi&oacute;n M&eacute;dica en la determinaci&oacute;n del 12% de incapacidad, porcentaje que incluye la limitaci&oacute;n funcional. En definitiva considero probado que como consecuencia del accidente in itinere sufrido por el Sr. Rodrigo Maximiliano Funes padece una incapacidad parcial y definitiva de 16,2% (12% m&aacute;s el 4,2% por los factores de ponderaci&oacute;n). </p>
<p>3. Nexo causal </p>
<p>Entiendo acreditado que la incapacidad que sufre el actor ha sido provocada como causa inmediata y directa del accidente in itienere, accidente que fue reconocido por la aseguradora conforme lo expuesto en la primera cuesti&oacute;n. </p>
<p>De acuerdo con el denominado &ldquo;principio de la evidencia&rdquo;, seg&uacute;n el cual, se utiliza la razonabilidad, la l&oacute;gica, la experiencia y hasta el sentido com&uacute;n como pautas integrativas de las reglas de la sana cr&iacute;tica racional (art. 69 C.P.L.) me resulta plausible que siendo el actor protagonista en un choque automovil&iacute;stico, en el cu&aacute;l estaba al mando de una motocicleta y habiendo colisionado con un auto Renault Sandero Stepway (ver fs. 4) puede razonablemente producir la factura denunciada. </p>
<p>Por lo que concluyo que existe relaci&oacute;n causal entre el accidente y la dolencia reclamada. </p>
<p>4. C&aacute;lculo de la indemnizaci&oacute;n. </p>
<p>a. Leyes 24.557 y 26.773 </p>
<p>A los efectos de establecer el monto indemnizatorio que la ART responsable deber&aacute; abonar al actor, corresponde aplicar el r&eacute;gimen indemnizatorio previsto en la ley 26.773 en tanto la primera manifestaci&oacute;n invalidante tuvo lugar el d&iacute;a 07/08/2014 cuando sucedi&oacute; el accidente in itinere. A tal fin utilizar&eacute; el ingreso base mensual determinado por el perito contador en la suma de $8523,93, los recibos de sueldo acompa&ntilde;ados y la pericia contable que no fue observada por la demandada. </p>
<p>F&oacute;rmula del art. 14 de la ley 24.557: 53 x $8523,93 x 16,2% x 65/24 resulta la suma de $197.603,44. </p>
<p>Monto que supera el piso previsto por el art&iacute;culo 2 de la resoluci&oacute;n 3/2014 (521.883 * 16,2%: $85.545,04). </p>
<p>Por lo que la suma por la que proceder&iacute;a la demanda ser&iacute;a de $197.603,44. </p>
<p>b. Adicional previsto en el art&iacute;culo 3 de la ley 26.773 </p>
<p>b.1. En cuanto al adicional previsto en el art&iacute;culo 3 de la ley 26.773 reclamado por la actora a fs. 48/49, la Suprema Corte de Justicia de Mendoza en autos &ldquo;Mu&ntilde;oz&rdquo; y &ldquo;Morales&rdquo; -entre otros-, tiene dicho que &ldquo;resulta necesario determinar el alcance de la norma a los efectos de dilucidar si el accidente in itinere constituye uno de los supuestos comprendidos en la misma. Esto es, si la condici&oacute;n de procedencia establecida por el art&iacute;culo 3 &ldquo;mientras el trabajador se encuentre a disposici&oacute;n del empleador&rdquo;, incluye al evento s&uacute;bito y violento ocurrido en el trayecto entre el domicilio del trabajador y su lugar de trabajo y a la inversa. Tal interrogante fue resuelto por la Corte Suprema de Justicia de la Naci&oacute;n en la causa &ldquo;Esp&oacute;sito&rdquo; (07/06/2016) y en la reciente &ldquo;P&aacute;ez Alfonzo, Matilde y otro c. Asociart A.R.T SA y otro s/ indemnizaci&oacute;n por fallecimiento&rdquo; (27/09/2018). En &ldquo;Esp&oacute;sito&rdquo; el Tribunal Superior, no obstante resolver como cuesti&oacute;n central la relativa a la aplicaci&oacute;n temporal de la ley 26.773, se pronunci&oacute; expresamente sobre el tema en cuesti&oacute;n en forma negativa, y textualmente resolvi&oacute;: "...en octubre de 2012 la ley 26.773 introdujo nuevas modificaciones sustanciales en el r&eacute;gimen de reparaci&oacute;n de los da&ntilde;os derivados de los riesgos del trabajo. Entre dichas modificaciones, interesa destacar que el art. 3&deg; de esta &uacute;ltima ley dispuso que, cuando se tratara de un verdadero infortunio o enfermedad laboral, y no de un accidente "in itinere", el trabajador damnificado o sus derechohabientes percibir&iacute;an, adem&aacute;s de las prestaciones dinerarias antes mencionadas, una indemnizaci&oacute;n adicional -en compensaci&oacute;n de cualquier otro da&ntilde;o no reparado por las tarifas- equivalente al 20% del monto de ellas...&rdquo; (Fallos: 339:781). Por su parte en el fallo dictado en la causa &ldquo;P&aacute;ez&rdquo;, donde efectivamente se otorg&oacute; expreso tratamiento a la cuesti&oacute;n en estudio, resolvi&oacute; que correspond&iacute;a atenerse a la literalidad del precepto, el cual permite concluir que la intenci&oacute;n del legislador fue la de circunscribir el beneficio a los infortunios laborales producidos u originados en el &aacute;mbito del establecimiento laboral y no a los accidentes in itinere. Agreg&oacute; que tal inteligencia de la norma -que puede inferirse del fallo dictado en la causa "Esp&oacute;sito"- es la que proporciona una razonable y justificada respuesta al interrogante acerca de porqu&eacute; la ley 26.773 ha querido intensificar la responsabilidad de las ART cuando el siniestro se produce en el lugar de trabajo propiamente dicho. Es en ese &aacute;mbito donde las aseguradoras tienen la posibilidad de ejercer un control mayor y de adoptar todo tipo de medidas tendientes a alcanzar la prevenci&oacute;n de accidentes y la reducci&oacute;n de la siniestralidad&rdquo; (autos N&deg; 13-02056798-2/1 &ldquo;Mu&ntilde;oz&rdquo;, 22/02/2018 y autos N&deg; 13-03941908-9/1, "Morales&rdquo; 18/10/2018). </p>
<p>b.2. Este criterio fue adoptado tambi&eacute;n por Superior Tribunal de Justicia de C&oacute;rdoba, en la causa &ldquo;Ybarra&rdquo; (12/10/2017) al expresar que &ldquo;Si el deceso del dependiente aconteci&oacute; en momentos en que &eacute;ste volv&iacute;a de prestar servicios..., no se verifica un accidente en el cual el trabajador se encuentra &ldquo;en el lugar de trabajo&rdquo; o fuera de &eacute;l pero mientras est&aacute; &ldquo;a disposici&oacute;n del empleador&rdquo;, que son los requisitos condicionantes de la norma del art. 3 de la Ley n&deg; 26.773 para la procedencia del pago &uacute;nico en compensaci&oacute;n por cualquier otro da&ntilde;o no reparado en las f&oacute;rmulas de la Ley de Riesgos del Trabajo... Por lo tanto, no corresponde la inclusi&oacute;n de dicha prestaci&oacute;n complementaria en la condena.&rdquo; (Resoluci&oacute;n N&deg; 146, 12/10/2017). </p>
<p>b.3. En similar sentido se pronunci&oacute; la Suprema Corte de Justicia de Buenos Aires en la causa &ldquo;Carabajal&rdquo; al decir que &ldquo;la norma examinada, al adicionarles a las indemnizaciones sist&eacute;micas un monto equivalente al 20%, evidencia el prop&oacute;sito de restringir o eliminar las diferencias habidas -en cuanto a sus valores- entre dichas reparaciones y las fundadas en el derecho com&uacute;n. Siendo ello as&iacute;, la finalidad de la disposici&oacute;n legal, la intenci&oacute;n de estimular la promoci&oacute;n de las acciones que persiguen los resarcimientos previstos en el r&eacute;gimen especial por sobre las que puedan entablarse al amparo de la ley civil, posibilita interpretar que el accidente in itinere no se encuentra alcanzado por la norma, la raz&oacute;n emerge manifiesta: es sabido que en estos casos devienen improcedentes los reclamos que pretenden encontrar sustento en una supuesta responsabilidad civil del empleador&rdquo; (SCJBA, &ldquo;Carabajal&rdquo;, 25/04/2018). </p>
<p>b.4. Por lo que, compartiendo los argumentos expuestos por la Corte Suprema de la Naci&oacute;n, la Suprema Corte de Mendoza, la Suprema Corte de C&oacute;rdoba y la Suprema Corte de Buenos Aires, considero que el adicional previsto en el art&iacute;culo 3 de la ley 26.773 no resulta procedente cuando se trata de un accidente in itienere y por lo tanto debe ser rechazado por la suma de $43.359,68. </p>
<p>c. Tasa de intereses: </p>
<p>En relaci&oacute;n a la tasa de inter&eacute;s, en la causa N&deg; CUIJ N&deg; 13-00844567-7/1 caratulada: &ldquo;Galeno ART SA en J&deg; N&deg; 26.349 &ldquo;Cruz, Pedro J. c. Mapfre ART SA p/ accidente&rdquo; s/ recurso extraordinario de casaci&oacute;n&rdquo; la Sala Segunda de la Suprema Corte de Justicia de Mendoza sostuvo que &ldquo;...el art&iacute;culo 1&deg; de la Resoluci&oacute;n 414/1999 S.R.T., en cuanto adopta la &ldquo;tasa activa mensual que percibe el Banco de la Naci&oacute;n Argentina para las operaciones de descuento de documentos&rdquo;, se ha tornado inconstitucional a partir de la confrontaci&oacute;n de la misma con el costo real del dinero en el mercado financiero. Sostuvo por el voto de la mayor&iacute;a que &ldquo;... la tasa establecida por el art&iacute;culo 1&deg; de la Resoluci&oacute;n 414/1999 S.R.T. no supera el test de constitucionalidad&rdquo;. Estableci&oacute; la tasa para pr&eacute;stamos de &ldquo;libre destino&rdquo; a 36 meses que cobra el Banco de la Naci&oacute;n Argentina SA. </p>
<p>En atenci&oacute;n a lo expuesto y las directivas del fallo de nuestro Superior Tribunal Provincial, atendiendo las constancias de la causa, considero que corresponde declarar la inconstitucionalidad del Res.414/99 de la SRT y aplicar al caso la tasa para pr&eacute;stamos de &ldquo;libre destino&rdquo; a 36 meses que cobra el Banco de la Naci&oacute;n Argentina SA a partir del 07/08/2014 fecha en que ocurri&oacute; el accidente in itinere (art. 2 ley 26.773) hasta el efectivo pago. </p>
<p>d. Pago parcial. </p>
<p>Como se dijo, si bien corresponder&iacute;a condenar a la demandada por la suma de $197.603,44 el expediente presenta una particularidad que incide en la determinaci&oacute;n de la indemnizaci&oacute;n. Ello porque el actor percibi&oacute; la suma de $182.573,53 en concepto de indemnizaci&oacute;n por el 14,30% conforme lo denunciado por el actor a fs. 45/49. </p>
<p>Nuestra Corte -en un caso de similares caracter&iacute;sticas- ha revocado una sentencia cuando, ante pagos parciales, los jueces han descontado directamente la suma percibida por el demandante sin recurrir a ning&uacute;n m&eacute;todo de actualizaci&oacute;n equivalente (ver autos N&deg; 150892, &ldquo;P&eacute;rez Santill&aacute;n, 26/07/2018&rdquo;). </p>
<p>Por ello, conforme las directivas de la Suprema Corte de Justicia en la causa &ldquo;P&eacute;rez Santill&aacute;n&rdquo; lo que corresponde es proceder al c&aacute;lculo de la indemnizaci&oacute;n -con la cabal incapacidad detectada- a la fecha de la mora (07/08/2014 conforme art. 2 del 26.773) y hacer correr los intereses legales hasta el momento del pago parcial (02/10/2015, fecha de pago denunciada por la actora,) y as&iacute; descontar la suma abonada comenzando con los intereses. Luego sobre el resto -con exclusi&oacute;n de los intereses- calcular los intereses moratorios hasta la fecha de la presente sentencia. </p>
<p>A tal fin realizar&eacute; los c&aacute;lculos matem&aacute;ticos: </p>
<p>I. Capital </p>
<p>Monto indemnizaci&oacute;n al 07/08/2014 $197.603,44 </p>
<p>T.prest.lib.36 meses Bco. Naci&oacute;n al 02/10/2015 $74.081,53 </p>
<p>37,49 % </p>
<p>$271.684,97 </p>
<p>Menos pago -$182.573,53 $89.111,44 </p>
<p>T.prest.lib.36 meses vigente Bco. Naci&oacute;n al 04/02/2019 $120.407,38 </p>
<p>135,12 % </p>
<p>Total al 04/02/2019 $209.518,82 </p>
<p>En consecuencia, la demanda prospera por la suma de $209.518,82 al momento de la presente resoluci&oacute;n. </p>
<p>En cuanto al rubro por el que se rechaza la demanda (art. 3 ley 26.773), la suma de $43.359,68 debe actualizarse con la misma tasa de inter&eacute;s (172,61%), lo que nos da un total de $118.202,82 ($43.359,68+74.843,14). En definitiva la demanda se rechaza por la suma de $118.202,82, al momento de la presente resoluci&oacute;n. </p>
<p>As&iacute; voto. </p>
<p>3&ordf; cuesti&oacute;n. - La doctora <em>Funes</em> dijo: </p>
<p>En consideraci&oacute;n con el principio chiovendano de la derrota las costas por lo que procede la demanda ser soportadas por la demandada vencida Galeno ART SA (art. 31 C.P.L. y 36 C.P.C.). </p>
<p>En cuanto al monto rechazado -adicional previsto art&iacute;culo 3 ley 26.773- corresponde imponer las costas en el orden causado por tratarse de una cuesti&oacute;n debatida en doctrina y jurisprudencia, y que con posturas dis&iacute;miles que demuestran que la actora ha litigado con raz&oacute;n probable y buena fe (arts. 31 CPL 36 CPCCyT.). </p>
<p>As&iacute; voto. </p>
<p>El Tribunal en sala Unipersonal resuelve: I. Declarar la inconstitucionalidad de la resoluci&oacute;n 414/1999 de la Superintendencia de Riesgos de Trabajo. II. Hacer lugar a la demanda, condenando a Galeno Art SA a pagar al Sr. Rodrigo Maximiliano Funes la cantidad de pesos doscientos nueve mil quinientos dieciocho con 82/100 ($209.518,82), integrativa de los rubros derivados por las prestaciones dinerarias de la LRT, calculados hasta la fecha de la presente resoluci&oacute;n. Sin perjuicio de los intereses que corresponden para el caso de incumplimiento hasta su efectivo pago. III. Las costas son a cargo de la demandada en lo que prospera y en el orden causado en lo que se rechaza (art. 31 C.P.L. y 36 C.P.C), conforme lo resuelto en la tercera cuesti&oacute;n. IV. Regular los honorarios profesionales por lo que prospera, teniendo en cuenta la labor desarrollada de los Dres. D. S. en la suma de $...; M. C. M. en la suma de $...; M. L. L. en la suma de $...; A. E. A. en la suma de $...; F. L. en la suma de $... (arts. 2, 3, 31 Ley 9131). Regular los honorarios de los peritos Dr. L. J. M. y V. C. por lo que prospera la demanda en la suma de $... conforme las pautas establecidas por la Suprema Corte de Justicia en autos 108585 "J.M.F. SA" (17/02/2014). V. Regular los honorarios profesionales por lo que se rechaza la demandada, teniendo en cuenta la labor desarrollada de los Dres. D. S. en la suma de $...; M. C. M. en la suma de $...; M. L. L. en la suma de $...; A. E. A. en la suma de $...; F. L. en la suma de $... (arts. 2, 3, 31 Ley 9131). Regular los honorarios de los peritos Dr. L. J. M. y V. C. por lo que prospera la demanda en la suma de $... conforme las pautas establecidas por la Suprema Corte de Justicia en autos 108585 "J.M.F. SA " (17/02/2014). VI. Declarar inoficiosa y carente de valor probatorio la Pericia M&eacute;dica del Dr. J. A. G. disponiendo la p&eacute;rdida del derecho a sus honorarios, conforme lo resuelto en la Segunda Cuesti&oacute;n. VII. Por secretar&iacute;a confecci&oacute;nese los siguientes oficios: a la Sala II, a la Sala III de la Suprema Corte de Justicia; a la Oficina de Profesionales y al Consejo Deontol&oacute;gico para que ponderen si la reiterada conducta del perito amerita sanci&oacute;n, a tal fin deber&aacute; transcribirse en el oficio la parte pertinente de la sentencia que da tratamiento a la conducta desplegada por el perito, quedando a disposici&oacute;n de los organismos citados el expediente para su remisi&oacute;n. VIII. Emplazar a la demandada en Treinta d&iacute;as, para que abone en autos la Tasa de Justicia por $6.285,56 y en Diez d&iacute;as por $4.190,37 en concepto de Aportes de la Ley 5059 y a los profesionales intervinientes en $... correspondientes a Derecho Fijo, debiendo acompa&ntilde;ar los respectivos comprobantes de pago, todo bajo apercibimiento de ley. IX. Emplazar a la actora en Treinta d&iacute;as, para que abone en autos la Tasa de Justicia por $3564,08 y en Diez d&iacute;as por $2.376,05 en concepto de Aportes de la Ley 5059 y a los profesionales intervinientes en $... correspondientes a Derecho Fijo, debiendo acompa&ntilde;ar los respectivos comprobantes de pago, todo bajo apercibimiento de ley. Notif&iacute;quese a la S.R.T., Administraci&oacute;n Tributaria Mendoza (A.T.M.), A La Caja Forense y al Colegio de Abogados<em>. - Mar&iacute;a E. Funes. </em> </p>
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
