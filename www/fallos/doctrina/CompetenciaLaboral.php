<?php
include("../funciones/ip.php");
//$edi="actualidad";
//$edi="eldial";
//$edi="ij";
//$edi="laley";
//$edi="microjuris";
//$edi="rubinzal";
$Ip = getRealIpAddr();
//$Ip=1;
//switch($edi){
//	case "actualidad": $web="http://www.actualidadjuridica.com.ar"; break;
//	case "eldial": $web="https://www.eldial.com"; break;
//	case "erreius": $web="https://www.erreius.com/"; break;
//	case "ij": $web="https://ar.ijeditores.com/"; break;
//	//case "laley": $web="informacionlegal.com.ar"; $mas=""; break;
//	case "microjuris": $web = "http://ar.microjuris.com"; break;
//	case "rubinzal": $web="http://www.rubinzalonline.com.ar"; break;
//	case "dike": $web=""; break;
//}//end switch
$web='http://wwww.jus.mendoza.gov.ar';
if($Ip==""){header("Location: $web"); exit; }

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Doctrina</title>
<!--<link rel="stylesheet" href="css/CerdaLopez.css" type="text/css" media="all" >-->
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

p{font-size:16px; text-align:justify; }
b{font-family:inherit; font-size:inherit; font-weight:bold; color:inherit; }
i{font-family:inherit; font-size:inherit;  color:inherit; font-style:italic; }
.centro{text-align:center; }

.datos{margin:5px 0 10px 0; padding:15px 40px 0px 40px; border:1px solid #EEEEEE; }

.expediente, .fecha, .tribunal{font-weight:bold; padding:5px 0; }
.expediente{font-size:16px; text-transform:uppercase; }
.tribunal{text-transform:uppercase; }

#ediOrigen div p{padding:5px 0 5px 0; }

p > a{font-size:16px; font-weight:bold; text-decoration:none; color:inherit; }
p .cita{font-size:14px; }


#texto p{line-height:150%; padding:10px 0; }

table{width:100%; }


p.destacado {
    margin-top: 15pt;
    margin-bottom: 10pt;
    border-bottom: 2px solid #000000;
    padding-bottom: 0pt;
    text-align: center;
    color:#C00000;
    font-weight: bold;
}

p.centrado{text-align:center; }

.cursiva{font-style:italic; font-size:inherit; }
.negrita{font-weight:bold; font-size:inherit; }
.enlace{text-decoration: underline;
    color: #0000FF;
}
.texto{}

html body div#texto.datos p.texto a{color:#0000FF; font-size:15px; font-weight:normal; }
html body div#texto.datos div.enlaces p.texto{line-height:normal; font-size:14px; }
html body div#texto.datos div.enlaces p.texto a{font-size:14px;}
div.datos:nth-child(2) > table:nth-child(3) > tbody:nth-child(1) > tr > td:nth-child(1) > p:nth-child(1){font-size:14px; }
div.datos:nth-child(2) > table:nth-child(3) > tbody:nth-child(1) > tr > td:nth-child(2) > p:nth-child(1){font-size:15px; }

</style>


</head>

<body>

<div id="top">  
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA <br><span class="poju">- PODER JUDICIAL DE MENDOZA -</span> </h1>
	<h2>Doctrina</h2>
</div>

<div class="datos">	
	<div class="expediente">LA COMPETENCIA DE LAS CAMARAS DEL TRABAJO PARA ENTENDER EN MATERIA DE INFORTUNIOS LABORALES LUEGO DE LA REFORMA AL CODIGO PROCESAL LABORAL POR LA LEY 9.190</div>
	<p>&nbsp;</p>
	
	
	<table>
        <tr><td><p class="rotulonovedades">Autor:</p></td><td><p class="rotulonovedades">CARLOS ALBERTO LIVELLARA</p></td></tr>
        <tr><td><p class="rotulonovedades">Publicaci&oacute;n:</p></td><td><p class="rotulonovedades">LA REVISTA DEL FORO - SUPLEMENTO ESPECIAL </p></td></tr>       
        
        <tr><td><p class="rotulonovedades">Editorial:</p></td><td><p class="rotulonovedades">EDICIONES DIKE - FORO DE CUYO </p></td></tr>
    </table>
	<p>&nbsp;</p>
	
</div><!-- datos -->

		
		
		
		
		
<div id="texto" class="datos">
<p class="destacado">LA COMPETENCIA DE LAS CAMARAS DEL TRABAJO PARA ENTENDER EN MATERIA DE INFORTUNIOS LABORALES LUEGO DE LA REFORMA AL CODIGO PROCESAL LABORAL POR LA LEY 9.190</p>
<p class="texto"><b><u>I- Introducci&oacute;n.</u></b></p>
<p class="texto">La ley&nbsp; 9.190 de reforma al C&oacute;digo Procesal Laboral de Mendoza, entre las&nbsp; modificaciones que imprime al art. 1 del CPL, aparece como relevante la supresi&oacute;n que practica de la competencia por materia de las C&aacute;maras del Trabajo <b>&ldquo;en las controversias que versen sobre accidentes de trabajo y enfermedades profesionales, cualquiera sea la disposici&oacute;n legal en que se funden&rdquo;</b> (art. 1, ap. 1 h) del CPL de Mendoza texto anterior a la reforma)., y en su remplazo en el inc. m) s&oacute;lo se alude a (las indemnizaciones) <b>&ldquo; las emergentes de las Leyes Nacional n&ordm; 27.348 y Ley Provincial n&deg; 9.017&rdquo;</b> y en el inc. p) &ldquo;<b>En los accidentes y enfermedades profesionales de trabajadores no registrados&rdquo;</b></p>
<p class="texto">Ello nos lleva a este breve comentario, para desentra&ntilde;ar el alcance de la reforma y ver alternativas a seguir, hasta tanto el legislador corrija el error incurrido.</p>
<p class="texto"><b><u>II- El origen de la cuesti&oacute;n</u></b>.</p>
<p class="texto">En la provincia de Mendoza, al igual que el resto del pa&iacute;s, se ha desarrollado un importante debate sobre la aplicaci&oacute;n de la Ley de Riesgos del Trabajo (LRT, Ley 24.557) que se ha visto reflejado en relevantes fallos judiciales <a id="_ftn1" href="#_ftnref1" target="_self">[1]</a>.</p>
<p class="texto">De acuerdo al texto primitivo del&nbsp; art. 46 de la LRT, (hoy modificado por la ley 27.348) las resoluciones de las comisiones m&eacute;dicas provinciales eran <i>recurribles ante el Juez federal</i> con competencia en cada provincia, ante el cual en su caso se deb&iacute;a formular la correspondiente expresi&oacute;n de agravios, o ante la Comisi&oacute;n M&eacute;dica Central a opci&oacute;n de cada trabajador. A su vez, las resoluciones del primero o las de esta &uacute;ltima eran recurribles ante la C&aacute;mara Federal&nbsp; de la Seguridad Social.</p>
<p class="texto">Evidentemente esta regulaci&oacute;n afectaba normas constitucionales en detrimento de la jurisdicci&oacute;n provincial. Seg&uacute;n la divisi&oacute;n de competencia que surge del texto del art. 75, inc. 12 de la Constituci&oacute;n Nacional, le corresponde al Congreso Federal <b>&ldquo;<i>dictar los C&oacute;digos... de Trabajo y Seguridad Social... sin que tales c&oacute;digos alteren las jurisdicciones locales, correspondiendo&nbsp; su aplicaci&oacute;n a los tribunales federales o provinciales, seg&uacute;n que las cosas o las personas cayeren bajo sus respectivas jurisdicciones&rdquo;.</i></b> En este caso se trata de temas que no tienen car&aacute;cter federal, sino com&uacute;n, y si bien las normas que los regulan deben ser sancionadas por el Congreso nacional, su aplicaci&oacute;n corresponde a los tribunales locales.</p>
<p class="texto">Por ello, una de las primeras cuestiones debatidas a nivel provincial sobre la aplicaci&oacute;n de la ley 24.557 fue lo relativo a la competencia judicial. Ya desde los primeros fallos se not&oacute; una tendencia que fue prevalente: mientras la justicia federal se declar&oacute; incompetente para intervenir en causas derivadas de la ley 24.557, las C&aacute;maras del Trabajo a nivel provincial se pronunciaron por la inconstitucionalidad del art. 46 de la LRT y se declararon competentes.</p>
<p class="texto">Al respecto, adem&aacute;s de los argumentos relativos a la constitucionalidad de las normas en cuesti&oacute;n, se tuvieron en cuenta dos antecedentes.</p>
<p class="texto">Por una parte, el C&oacute;digo Procesal Laboral de Mendoza (Ley 2144 reformada por ley 5725), en su art. 1&deg; relativo a la competencia por materia determinaba que el conocimiento de las C&aacute;maras del Trabajo <b>&ldquo;en las controversias que versen sobre accidentes de trabajo y enfermedades profesionales, cualquiera sea la disposici&oacute;n legal en que se funden&rdquo;</b> (art. 1, ap. 1 h) del CPL de Mendoza.</p>
<p class="texto">A su vez, a nivel provincial existe el plenario &ldquo;MIRAS&rdquo; de la Suprema Corte de Mendoza, dictado durante la vigencia de la ley 24.028, declara la competencia de los Tribunales laborales provinciales para intervenir en las controversias derivadas de accidentes del trabajo y enfermedades profesionales <a id="_ftn2" href="#_ftnref2">[2]</a>.</p>
<p class="texto">Como culminaci&oacute;n de un largo proceso, durante el cual la mayor&iacute;a de la doctrina y las tendencias jurisprudenciales prevalentes se inclinaron por denunciar la arbitrariedad legislativa de federalizar una cuesti&oacute;n de derecho com&uacute;n: la competencia judicial en materia atinente a la ley de riesgos del trabajo (ley 24.557) y la abierta contradicci&oacute;n existente entre el art. 46 inc. 1, de dicho cuerpo legal con el art. 75 inc. 12 de la C.N., la Corte Suprema, en la causa <b>&ldquo;Castillo, Angel Santos c/ Cer&aacute;mica Alberdi SA&rdquo;</b> <a id="_ftn3" href="#_ftnref3">[3]</a>, ha declarado la inconstitucionalidad de aquella norma, pronunci&aacute;ndose por la <b>competencia provincial</b>.</p>
<p class="texto">En definitiva, hasta la reforma de la ley 9190 al CPL mendocino, se reconoc&iacute;a la competencia de las C&aacute;maras del trabajo, tanto para los reclamos sist&eacute;micos (por aplicaci&oacute;n de la doctrina judicial de la Corte Suprema del fallo &ldquo;Castillo&rdquo;), como para los extrasist&eacute;micos, atento a que el propio CPL determinaba su competencia respecto a las controversias sobre accidentes de trabajo y enfermedades profesionales &ldquo;cualquiera sea la disposici&oacute;n legal en que se funden&rdquo; (art. 1&ordm;, ap. 1.h)</p>
<p class="texto"><b><u>III- Alcance de la reforma.</u></b></p>
<p class="texto">El primer aspecto que sorprende y del que no se conocen&nbsp; los fundamentos que tuvo el autor an&oacute;nimo <a  id="_ftn4" href="#_ftnref4">[4]</a> del proyecto del Poder Ejecutivo de reforma al C&oacute;digo Procesal Laboral de Mendoza, es el haber suprimido lo relativo a la competencia por materia de las C&aacute;maras del Trabajo <b>&ldquo;en las controversias que versen sobre accidentes de trabajo y enfermedades profesionales, cualquiera sea la disposici&oacute;n legal en que se funden&rdquo;</b> (art. 1, ap. 1 h) del CPL de Mendoza texto anterior a la reforma). Esta norma era suficientemente clara y, comprensiva de los diversos supuestos que se pod&iacute;an presentar y&nbsp; nunca en su larga vigencia tuvo cuestionamientos que justificaran su supresi&oacute;n.</p>
<p class="texto">Pero lo m&aacute;s grave es que la f&oacute;rmulas utilizadas para su reemplazo no es la m&aacute;s adecuada: en el inc.m) del art.1,CPL reformado&nbsp; se alude a (las indemnizaciones) <b>&ldquo;las emergentes de las Leyes Nacional n&ordm; 27.348 y Ley Provincial n&deg; 9.017&rdquo;</b> y en el inc. p) <b>&ldquo;<i>En los accidentes y enfermedades profesionales de trabajadores no registrados&rdquo;</i></b></p>
<p class="texto">Lo l&oacute;gico era que se hablara expresamente de la competencia de las C&aacute;mara del Trabajo para entender en los <b>reclamos judiciales derivados&nbsp; de accidentes del trabajo y de enfermedades profesionales</b>,&nbsp; y que si se quer&iacute;a invocar alg&uacute;n texto legal, lo fuera la <b>Ley sobre Riesgos del Trabajo (LRT),</b> cabeza del sistema: ley 24.557 que es la define los infortunios protegidos (art.6), las prestaciones dinerarias del sistema (cap&iacute;tulo IV) y las prestaciones en especie (cap&iacute;tulo V).</p>
<p class="texto">En cambio ,el legislador mendocino opta por aludir a la ley 27.348, que es una <b>&ldquo;Ley Complementaria de la Ley sobre de Riesgos del Trabajo&rdquo;</b>, (B.O. 24/2/17),que ha suscitado diversos estudios y comentarios de diversa &iacute;ndole <a id="_ftn5" href="#_ftnref5">[5]</a>.</p>
<p class="texto">El primer p&aacute;rrafo del art. 1&ordm; de la ley 27.348 establece:</p>
<p class="texto">&rdquo;<b>Disp&oacute;nese que la actuaci&oacute;n de las Comisiones M&eacute;dicas Jurisdiccionales creadas por el art&iacute;culo 51 de la Ley N&deg; 24.241 y sus modificatorias, constituir&aacute; la instancia administrativa previa, de car&aacute;cter obligatorio y excluyente de toda otra intervenci&oacute;n, para que el trabajador afectado, contando con el debido patrocinio letrado, solicite la determinaci&oacute;n del car&aacute;cter profesional de su enfermedad o contingencia, la determinaci&oacute;n de su incapacidad y las correspondientes prestaciones dinerarias previstas en la Ley de Riesgos del Trabajo&rdquo;.</b></p>
<p class="texto">Evidentemente la cuesti&oacute;n m&aacute;s trascendente es el car&aacute;cter que se le ha dado&nbsp; a la instancia administrativa ante la Comisi&oacute;n M&eacute;dica de <b>&nbsp;obligatorio y excluyente de toda otra&nbsp; intervenci&oacute;n.</b></p>
<p class="texto">Esta instancia, el procedimiento m&eacute;dico-administrativo ante las Comisiones M&eacute;dicas reguladas en sus arts. 21,22 y 46, de la ley 24.557&nbsp; ha sido constitucionalmente cuestionado por la Corte Suprema de Justicia de la Naci&oacute;n, en los casos &ldquo;Castillo&rdquo;, &ldquo;Obreg&oacute;n&rdquo; y otros. En efecto, en &ldquo;Castillo&rdquo; -seg&uacute;n lo dicho- la Corte declar&oacute; la inconstitucionalidad del art. 46 inc. 1 de la ley 24.557 en cuanto dispone la competencia federal para entender en los recursos deducidos contra resoluciones de las comisiones provinciales, considerando que por tratarse de materias del derecho com&uacute;n, corresponde su aplicaci&oacute;n por los tribunales provinciales (art. 75, inc. 12 CN) <a id="_ftn6" href="#_ftnref6">[6]</a></p>
<p class="texto">Para salvar este cuestionamiento el art. 4 de la Ley 27348, invita <b>&ldquo;<i>a las provincias y a la Ciudad Aut&oacute;noma de Buenos Aires a adherir al presente T&iacute;tulo.&rdquo;</i></b> Determin&aacute;ndose que tal adhesi&oacute;n<b>&rdquo; importar&aacute; la delegaci&oacute;n expresa a la jurisdicci&oacute;n administrativa nacional de la totalidad de las competencias necesarias para dar cumplimiento a lo establecido en los art&iacute;culos 1&ordm;, 2&ordm; y 3&ordm; del presente y en el apartado 1 del art&iacute;culo 46 de la Ley N&ordm; 24.557 y sus modificatorias, as&iacute; como la debida adecuaci&oacute;n, por parte de los Estados provinciales adherentes, de la normativa local que resulte necesaria&rdquo;</b></p>
<p class="texto"><b>El otro texto legal al que remite la reforma de la ley 9.190 es la ley</b> <b>9.017&nbsp; (Pcia. de Mendoza) B.O.: 2/11/170 (Mza.) Vigencia: 7/11/17, que dispone expresamente en su art.1 &ldquo;<i>la adhesi&oacute;n de la provincia de Mendoza a las disposiciones contenidas en el T&iacute;t. I de la Ley nacional 27.348 (complementaria de la Ley sobre Riesgos del Trabajo 24.557), quedando delegadas expresamente a la jurisdicci&oacute;n administrativa nacional las competencias necesarias para dar cumplimiento a lo dispuesto en los arts. 1, 2 y 3 de la norma precitada, con las modificaciones y adecuaciones que se establecen por la presente ley.&rdquo;</i></b></p>
<p class="texto">Completa la regulaci&oacute;n de la reforma de la ley 9.190, en lo relativo a la competencia de los tribunales laborares sobre&nbsp; los infortunios del trabajo, el inc. p) del art. 1,CPL que dice: &ldquo;<b>En los accidentes y enfermedades profesionales de trabajadores no registrados&rdquo;</b> Este dispositivo se relaciona con el tercer p&aacute;rrafo del art. 1&ordm; de la ley 27.348, que except&uacute;a de la obligaci&oacute;n de acudir a la instancia&nbsp; administrativa previa de la Comisi&oacute;n M&eacute;dica a los trabajadores vinculados por relaciones laborales no registradas (trabajadores no registrados),disponiendo al efecto que: <b>&ldquo;Los trabajadores vinculados por relaciones laborales no registradas con empleadores alcanzados por lo estatuido en el apartado primero del art&iacute;culo 28 de la Ley N&deg; 24.557 y sus modificatorias no est&aacute;n obligados a cumplir con lo dispuesto en el presente art&iacute;culo y cuentan con la v&iacute;a judicial expedita&rdquo;.</b></p>
<p class="texto">De tal modo se consagra una excepci&oacute;n al principio general de la instancia administrativa previa de car&aacute;cter obligatorio, y <i>los trabajadores sin registrar, de empleadores que han omitido contratar una ART</i> no tendr&aacute;n que cumplir con la referida instancia previa para demandar a su empleador y tienen la &ldquo;v&iacute;a judicial expedita&rdquo;.</p>
<p class="texto">A partir de la circunstancia que en nuestro pa&iacute;s los porcentajes de trabajadores no registrados (en negro), var&iacute;an seg&uacute;n las zonas y actividades&nbsp; entre el 30 al 40% de la poblaci&oacute;n activa, es aceptable la soluci&oacute;n&nbsp; legal.</p>
<p class="texto">Luego de esta breve presentaci&oacute;n de la nueva regulaci&oacute;n sobre la competencia de las c&aacute;maras del trabajos en materia de infortunios del trabajo, sin mencionar el tema espec&iacute;fico y sin incluir&nbsp; a la ley 24.557 columna vertebral del sistema, y s&oacute;lo aludir a la ley 27.348 (de instancia administrativa previa&nbsp; obligatoria ante la Comisi&oacute;n M&eacute;dica) y la ley provincial 9.017 (de adhesi&oacute;n a la anterior), surge la duda si todo ello se debi&oacute; a defectos de t&eacute;cnica legislativos u olvidos del autor del anteproyecto o por el contrario, este &uacute;ltimo acat&oacute; &oacute;rdenes precisas que lo &uacute;nico&nbsp; importante era priorizar el paso previo por las comisiones m&eacute;dicas .</p>
<p class="texto"><b><u>IV- C&oacute;mo queda la competencia de los tribunales laborales en materia de reclamos extrasist&eacute;micos</u></b></p>
<p class="texto">En materia de reclamos extrasist&eacute;micos (acciones civiles por da&ntilde;os y perjuicios&nbsp; derivadas de infortunios laborales), debemos recordar que el aspecto central de la reforma de la ley 26.773 (2012), est&aacute; dado por&nbsp; la reinstalaci&oacute;n de la llamada <b>opci&oacute;n excluyente con renuncia</b>. Al respecto en el art.4 p&aacute;rrafos segundo y tercero se dispone que: &ldquo;<b><i>Los damnificados podr&aacute;n optar de modo excluyente entre las indemnizaciones previstas en este r&eacute;gimen de reparaci&oacute;n o las que les pudieran corresponder con fundamento en otros sistemas de responsabilidad. Los distintos sistemas de responsabilidad no ser&aacute;n acumulables</i>&rdquo;</b>, y agrega que <b>&ldquo;El principio de cobro de sumas de dinero o la iniciaci&oacute;n de una acci&oacute;n judicial en uno u otro sistema implicar&aacute; que se ha ejercido la opci&oacute;n con plenos efectos sobre el evento da&ntilde;oso.&rdquo;</b></p>
<p class="texto">Tambi&eacute;n establece la competencia para las acciones civiles en la Capital Federal a la Justicia Civil, invitando a la provincias a hacer lo propio (art.17, inc.2), y dispone que en dicho &aacute;mbito civil no se deber&aacute;n tener en cuenta los principios del derecho del trabajo sino la legislaci&oacute;n de fondo, de forma y los principios correspondientes al derecho civil (art.4, &uacute;ltimo apartado). Al respecto se&nbsp; ha seguido&nbsp; la redacci&oacute;n&nbsp; de la ley 24.028 dictada en 1991 y ratificada por el art&iacute;culo 46 de la ley 24.557.</p>
<p class="texto">Conforme lo hemos se&ntilde;alado, hasta la reforma de la ley 9190 al CPL mendocino,&nbsp; la competencia de las C&aacute;maras del trabajo con relaci&oacute;n a los infortunios laborales se reconoc&iacute;a sin discusi&oacute;n , tanto para los reclamos sist&eacute;micos, como para los extrasist&eacute;micos (da&ntilde;os y perjuicios por encima de la tarifa legal),&nbsp; y en &eacute;ste &uacute;ltimo caso se ten&iacute;a en cuenta especialmente&nbsp; que el propio CPL determinaba su competencia respecto a las controversias sobre accidentes de trabajo y enfermedades profesionales <b>&ldquo;cualquiera sea la disposici&oacute;n legal en que se funden&rdquo;</b> (art. 1&ordm;, ap. 1.h)</p>
<p class="texto">Al haber suprimido la reforma de la ley 9190, la referencia expresa anterior a <b>&ldquo;las controversias que versen sobre accidentes de trabajo y enfermedades profesionales, cualquiera sea la disposici&oacute;n legal en que se funden&rdquo;</b> (art. 1, ap. 1 h) del CPL de Mendoza texto anterior a la reforma), se produce un vac&iacute;o legislativo sobre el tema</p>
<p class="texto">Los defensores de la <b>competencia de los tribunales civiles</b>, podr&aacute;n argumentar a su favor&nbsp; que no obstante no existir un pronunciamiento&nbsp; de la Provincia de Mendoza expreso al respecto, aqu&eacute;lla surge de los siguientes elementos de juicio: a) al suprimir el legislador de la ley 9190&nbsp; la referencia que avalaba la competencia de los tribunales laborales &nbsp;sobre accidentes de trabajo y enfermedades profesionales <b>&ldquo;cualquiera sea la disposici&oacute;n legal en que se funden&rdquo;</b> (art. 1&ordm;, ap. 1.h), ha limitado su actuaci&oacute;n en la materia a los supuestos indicados en la nueva normativa : en el inc. m) del art.1,CPL reformado&nbsp; se alude a( las indemnizaciones) <b>&ldquo;las emergentes de las Leyes Nacional n&ordm; 27.348 y Ley Provincial n&deg; 9.017&rdquo;</b> y en el inc. p) &ldquo;<b>En los accidentes y enfermedades profesionales de trabajadores no registrados&rdquo;</b>, sin incluir&nbsp; a la competencia por las acciones extrasist&eacute;micas&nbsp; y b) el C&oacute;digo Procesal Civil, Comercial y Tributario de la Provincia de Mendoza establece la competencia de los jueces civiles para las cuestiones de la responsabilidad civil (Art. 5, II,A) 1.)</p>
<p class="texto">Personalmente consideramos que&nbsp; mientras la Provincia de Mendoza no ejerza la opci&oacute;n del art.17,inc.2 de la ley 26.773, y&nbsp; establezca expresamente&nbsp; la competencia civil para las acciones civiles, derivadas de infortunios laborales ,corresponde seguir afirmando <b>la competencia de las c&aacute;maras del trabajo, tambi&eacute;n para los reclamos extrasist&eacute;micos derivados de infortunios del trabajo, a partir de la interpretaci&oacute;n amplia del inc.a, ap.I, del art.1 del CPL, que determina la competencia originaria de dichos tribunales&hellip; &ldquo;<i>en las controversias entre empleadores&nbsp; y trabajadores originados en&nbsp; un&nbsp; contrato de trabajo&hellip;&rdquo;</i><i>.</i></b> A ello se suma que la especialidad y la experiencia acumulada hasta el presente, son las mejores garant&iacute;as de justicia y equidad en la aplicaci&oacute;n de tal normativa.&nbsp;</p>


<div class="enlaces">
<p>&nbsp;</p>
<p class="texto"><a href="#_ftn1" id="_ftnref1" name="_ftnref1" title="">[1]</a> Ver: Elmelaj, Mar&iacute;a Laura, <b>Ley de Riesgos del Trabajo, Visi&oacute;n Jurisprudencial</b>, compendio sistematizado de fallos de la Suprema Corte de Justicia de la Provincia de Mendoza, Ed. Nuevo Enfoque Jur&iacute;dico, C&oacute;rdoba, 2010.</p>
<p class="texto"><a href="#_ftn2" id="_ftnref2" name="_ftnref2" title="">[2]</a> (SCMza., en pleno, 28-8-94, &ldquo;<a title='Idem 55475 Miras Rubén A. c/ José Cartellone Construcciones Civiles S.A. y Manuel Atilio Nuñez p/ Ordinario - Competencia, 22/08/16, LA.125-409, Corte en Pleno, Suprema Corte' target='_blank' href='http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?fallo=94199125&t=SC'>Miras Rub&eacute;n A. c/ Jos&eacute; Cartellone Construcciones Civiles SA y Manuel Atilio Nu&ntilde;ez, p/ Ord. s/ competencia</a>. Ver este fallo en TSS 1994-938 con nota de Carcavallo, Hugo, <b>&ldquo;Mendoza. El art. 16 de la ley 24.028 y las normas locales&rdquo;</b>.</p>
<p class="texto"><a href="#_ftn3" id="_ftnref3" name="_ftnref3" title="">[3]</a> CSJN, 07/09/2004, &ldquo;Castillo, Angel Santos c/ Cer&aacute;mica Alberdi SA&rdquo;. Revista de Derecho Laboral, n&uacute;mero extraordinario, <b>Fallos recientes de la Corte Suprema de Justicia de la Naci&oacute;n</b>, Rubinzal-Culzoni, 2004, p&aacute;gs. 167-180, con nota de Ackerman, Mario <b>&ldquo;Sobre los defectuosos pilares del antiguo &ldquo;Castillo&rdquo; comienza la reconstrucci&oacute;n de la juridicidad&rdquo;.</b></p>
<p class="texto"><a href="#_ftn4" id="_ftnref4" name="_ftnref4" title="">[4]</a> Lo denominamos &ldquo;autor an&oacute;nimo&rdquo; porque luego de la sanci&oacute;n de la Ley 9190 hemos tratado de llegar a quienes trabajaron en el proyecto que elev&oacute; el Poder Ejecutivo a la Legislatura provincial&nbsp; , y ninguno supo dar raz&oacute;n a muchas de las reformas.</p>
<p class="texto"><a href="#_ftn5" id="_ftnref5" name="_ftnref5" title="">[5]</a> Para un comentario cr&iacute;tico de la reforma ver: SCHICK, Horacio, <i>&ldquo;An&aacute;lisis y cr&iacute;tica de la ley Ley&nbsp; 27.348 y su reglamentaci&oacute;n y del DNU 54/2017&rdquo;,</i> Revista Trabajo y Seguridad Social, Marzo 2017-121. En cambio,&nbsp; en la misma revista, DABINI Gonzalo<i>, &rdquo;Hacia una soluci&oacute;n de los conflictos derivados del sistema sobre riesgos del trabajo. Comentarios a la ley 27.348</i>&rdquo;, p.165, y GIORDANO, Osvaldo y TORRES, Alejandra, <i>&ldquo;Ley Complementaria de la Ley sobre Riesgos del Trabajo .Un nuevo intento de restablecer la sustentabilidad&rdquo;</i> p.173 tienen una visi&oacute;n favorable del nuevo texto legal. Tambi&eacute;n se pronuncian&nbsp;&nbsp; en forma cr&iacute;tica: GAETAN, Julio C&eacute;sar, &ldquo;<i>Modificaciones en el sistema de riesgos del trabajo: un oportunidad perdida</i>&rdquo;, Rev. Derecho del Trabajo, Abril -2017, p .683; FERNANDEZ MADRID, Juan Carlos y CAUBET, Amanda, &ldquo;<i>La responsabilidad por da&ntilde;os Laborales y la ley 27.348&rdquo;,</i> Rev. Doctrina Laboral y Previsional, Marzo 2017, p 199. A favor de la constitucionalidad de la ley puede verse: BARBIERI, Pablo J. &ldquo;<i>Algunas consideraciones sobre la constitucionalidad de las reformas al r&eacute;gimen de riesgos del trabajo introducidas por la ley 27.348&rdquo;</i> Rev. Doctrina Laboral y Previsional, Marzo 2017,p&nbsp; 211. Respecto al DNU 54/2017 ver: GARCIA RAPP, Jorge,&nbsp; <i>&ldquo;Marchas y contramarchas en el r&eacute;gimen de reparaci&oacute;n de los riesgos del trabajo&rdquo;</i>, Diario La Ley, 8/2/2017, p.1; ROMUALDI, Emilio E. <i>&ldquo;Reformas la ley de Riesgos del Trabajo. Sobre el decreto de necesidad y urgencia N&deg; 54/2017&rdquo;,</i> Diario La Ley ,10/2/2017, p. 1.</p>
<p class="texto"><a href="#_ftn6" id="_ftnref6" name="_ftnref6" title="">[6]</a> &nbsp;(CSJN, 07/09/04, &ldquo;Castillo, Angel c/ Cer&aacute;mica Alberdi S.A.&rdquo;) &nbsp;&nbsp;&nbsp;&nbsp;</p>


</div>

</div>

		

		
<div id="pie" class="datos">
 <p class="texto">Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>


</body>
</html>
