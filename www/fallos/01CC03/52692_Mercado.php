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
<title>Mercado</title>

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
	<div class="expediente">MERCADO, ELIANA Y OTROS C/ PASSALACQUA, RAFAEL M. P/ RENDICI&Oacute;N DE CUENTAS</div>
	<div class="fecha">14/03//2018</div>
	<div class="tribunal">TERCERA C&Aacute;MARA EN LO CIVIL - MENDOZA </div>
		
	<div id="ediOrigen">
		<div id="ij">
			<p><a href="<?php echo $web; ?>" title="IJ Editores" target="_blank" ><span class="rojo">IJ Editores</span></a> - <span class="cita rojo">Cita: 	IJ-DXXXVIII-616</span></p>
			<p><label>Voces: </label>
Sociedad No Constituida Regularmente - Liquidaci&oacute;n de la Sociedad - Sociedad de Hecho - Reconocimiento de Deuda</p>
			<div class="sumarios">
				<p><b>Sumarios</b></p>
				<ol>
					 <li> Corresponde ordenar la rendici&oacute;n de cuentas como liquidador de la sociedad de hecho que integraba junto al c&oacute;nyuge y padre de los actores hasta su disoluci&oacute;n por fallecimiento, en tanto luego de 15 a&ntilde;os de actividad societaria el causante de los actores falleci&oacute;, y el accionado prosigui&oacute; desarrollando la actividad comercial incluso en el mismo local en que lo hac&iacute;a con su socio.&nbsp;</li>
					 <li> Debe realizarse la rendici&oacute;n de cuentas practicando un balance en debida forma y liquidando la sociedad, teniendo en cuenta el valor del fondo de comercio como activo de esa sociedad de hecho</li><li> Las sociedades de hecho con objeto comercial se liquidan seg&uacute;n las normas de los arts. 101 a 112 de la Ley N&deg; 19.550, y en el caso, no se ha cumplido con el procedimiento de liquidaci&oacute;n establecido en dicha ley.</li><li> Disuelta una sociedad de hecho, el proceso liquidatorio es necesario, no hacerlo implicar&iacute;a otorgar a sus socios un beneficio con el que no cuentan las sociedades regularmente constituidas.&nbsp;</li><li> La rendici&oacute;n de cuentas debe consistir en un informe amplio, explicativo y descriptivo, con la prueba y la documentaci&oacute;n correspondientes y contener todas las explicaciones y referencias que sean necesarias para dar a conocer los procedimientos y resultados de la gesti&oacute;n, exponiendo ordenadamente los ingresos y egresos, con los comprobantes respectivos.<br>&nbsp;<br></li>
				</ol>
	  		</div>
	  </div>
				
	</div><!--ediOrigen-->		
</div><!-- datos -->

		
		
		
		
		

		

		
<div id="texto" class="datos">
<p style="text-align:center;">&nbsp;<br><b><u>C&aacute;mara en lo Civil, Comercial, Minas, de Paz y Tributaria de Mendoza - C&aacute;mara Tercera</u></b></p>
 <p style="text-align:right;"> Mendoza, 14 de Marzo de 2018.-</p>
<p>PRIMERA CUESTI&Oacute;N:</p>
<p>&iquest;Es justa la sentencia apelada? SEGUNDA CUESTI&Oacute;N:</p>
<p>Costas.</p>
<p>A LA PRIMERA CUESTI&Oacute;N, EL DR. SEBASTI&Aacute;N M&Aacute;RQUEZ LAMEN&Aacute; DIJO:</p>
<p>I. Contra la sentencia que hace lugar a la demanda y ordena al demandado rendir cuentas como liquidador de la sociedad de hecho que giraba bajo el nombre de fantas&iacute;a "Ital &amp; Com", el Sr. Passalacqua deduce apelaci&oacute;n expresando los siguientes agravios:</p>
<p>a) El juez hace un an&aacute;lisis parcial de la prueba rendida. Lo acusa de haber omitido toda la prueba aportada por su parte. No consider&oacute; prueba fundamental que acredita que era Rafael Passalacqua, y no Ital &amp; Com, el representante de Ital Vinil S.A. en Mendoza. Ello surge del testimonio de uno de los due&ntilde;os de esa sociedad an&oacute;nima obrante a fs. 855/856 y de los documentos de fs. 332/333. Se trata de prueba irrefutable, por sobre la declaraci&oacute;n de un simple testigo (refiri&eacute;ndose a Iv&aacute;n Soria) que no da raz&oacute;n de sus dichos.</p>
<p>b) La sentencia rechaza el balance de cierre elaborado por la contadora Estela Meli, por no cumplir con la resoluci&oacute;n t&eacute;cnica n&deg; 7 de la Federaci&oacute;n Argentina de Ciencias Econ&oacute;micas, sin advertir que se trata de una sociedad de hecho que no lleva libros contables y que dicha resoluci&oacute;n se refiere a auditor&iacute;a de balance. No se puede efectuar una auditor&iacute;a sin libros. Silencia el juzgador que el trabajo de la contadora tuvo en cuenta el libro de IVA compras e IVA ventas, &uacute;nicos instrumentos con los que contaba para hacer el balance. Debi&oacute; el juez valorar el testimonio de esta contadora.</p>
<p>c) El fallo desconoce la decisi&oacute;n de esta C&aacute;mara acerca del hecho nuevo que su parte hab&iacute;a invocado (ver fs. 779/780). El juez, para eludir dicha resoluci&oacute;n, ordena formular un nuevo balance a valores del 04 de julio de 2.011, incorporando el "valor llave" y sin considerar la deuda con ATM.</p>
<p>d) El juez no valor&oacute; la impugnaci&oacute;n hecha por su parte a la pericia contable, experticia que incluy&oacute; el valor llave y los par&aacute;metros tenidos en cuenta para su determinaci&oacute;n. Tambi&eacute;n se cuestion&oacute; en esa oportunidad la falta de tratamiento del hecho nuevo, pues nada se dijo del pasivo determinado. Reprocha adem&aacute;s la falta de consideraci&oacute;n del juez sobre el punto.</p>
<p>e) El fallo parece dar a entender que las utilidades se deben distribuir por partes iguales. Hay que considerar los aportes que cada socio hizo a los efectos de la liquidaci&oacute;n. Se prob&oacute; que el Sr. Piccin solo aport&oacute; su trabajo personal, con lo que en la distribuci&oacute;n le corresponde a sus herederos un 10 % del excedente que resulte luego de cubrir las deudas. No pueden confundirse retiros de fondos con distribuci&oacute;n de dividendos.</p>
<p>En definitiva, reclama que se revoque la sentencia y que se rechace la demanda, declar&aacute;ndose que las cuentas ya fueron rendidas.</p>
<p>II. La parte actora, por las razones que expresa al responder los agravios, pide el rechazo del recurso en tr&aacute;mite.</p>
<p>III. Veamos los hechos principales del caso.</p>
<p>La Sra. Eliana Mercado, por s&iacute; y por sus hijos menores, demanda que se declare disuelta una sociedad de hecho bajo el nombre de fantas&iacute;a "Ital &amp; Com" y que se ordene al demandado que rinda cuentas de la liquidaci&oacute;n de la sociedad.</p>
<p>Explic&oacute; que quien fuera su esposo, el Sr. Daniel Piccin, junto al accionado, formaron dicha sociedad. Piccin, que falleci&oacute; el 04 de julio de 2011, aport&oacute; una importante cantidad de clientes. Dijo que Passalacqua se encarg&oacute; de la contabilidad y de la vinculaci&oacute;n con una f&aacute;brica de suministros para redes de gas (Italvinil San Luis S.A.I.C.). El accionado respondi&oacute; a la demanda acompa&ntilde;ando documentaci&oacute;n entre la que se encuentra un inventario y balance de liquidaci&oacute;n al d&iacute;a 4 de julio de 2011, el cual exhibe como resultado un patrimonio neto negativo de casi $ 65.000. Se&ntilde;al&oacute; que comenz&oacute; su actividad en 1992 como agente de comercio de dos sociedades, entre ellas Italvinil San Luis S.A. Uno de sus clientes era Ermegas SRL, cuyo due&ntilde;o era el se&ntilde;or Adolfo Gasco. En dicha empresa trabajaban Ram&oacute;n Avaria como gasista matriculado y Daniel Piccin como empleado administrativo. En 1995 los cuatro convinieron realizar trabajos juntos, comprando materiales a trav&eacute;s de Ermegas S.R.L. El dinero fue aportado por Gasco y por &eacute;l, mientras que Avaria y Piccin aportaron su trabajo personal.</p>
<p>Seg&uacute;n el propio accionado, la sociedad de hecho constituida por cuatro socios fue alter&aacute;ndose en su composici&oacute;n. Primero sali&oacute; de ella el Sr. Gasco. Luego, con la muerte de Avaria, solo quedaron Piccin y Passalacqua. Lo relevante es que Ital &amp; Com qued&oacute; integrada por estos dos &uacute;ltimos y que dicha sociedad de hecho es, independientemente de las relaciones f&aacute;cticas anteriores, una sociedad diferente a aqu&eacute;llas. Esto es as&iacute; fruto del car&aacute;cter intuitu personae de las sociedades de hecho (v&eacute;ase: Etcheverry, Ra&uacute;l A., "La disolubilidad de la sociedad no constituida regularmente. La causa de muerte de un socio &iquest;Cu&aacute;ndo modificaremos estas sociedades?", LLBA 1995, 365).</p>
<p>Resumiendo, las partes est&aacute;n de acuerdo en que Ital &amp; Com estuvo compuesta por dos socios: el causante de los actores (Daniel Piccin) y el demandado (Rafael Passalacqua). No se debate en que, con la muerte de Piccin, la sociedad qued&oacute; disuelta. Ello es l&oacute;gico desde que qued&oacute; reducido a uno el n&uacute;mero de socios (art. 94, inciso 8, Ley 19550) y que la subsistencia de la sociedad de personas (aun si se tratase de una sociedad regular) no es posible cuando queda un solo socio (ver: Alegr&iacute;a, H&eacute;ctor, "La sociedad unipersonal", L. L. Online 0021/000001).</p>
<p>La sociedad de hecho es aquella conformada entre socios en virtud de relaciones f&aacute;cticas y que no se encuentra instrumentada en un documento o instrumento org&aacute;nico a trav&eacute;s del cual se regulen los derechos, obligaciones y relaciones entre dichos socios. Se trata de una sociedad cuya existencia no requiere de documento ni instrumento alguno y en la que los socios han prestado su consentimiento en forma verbal o a trav&eacute;s de cualquiera de los modos por los cuales puede expresarse su voluntad -incluyendo acciones de hecho- para realizar bajo el r&eacute;gimen de sociedad una determinada actividad comercial, participando en los beneficios y soportando las p&eacute;rdidas (V&iacute;tolo, Daniel Roque, "Las sociedades civiles, irregulares y de hecho en el Proyecto de C&oacute;digo", L. L. 2012D, 1216).</p>
<p>Las sociedades irregulares y las de hecho cuentan con una personalidad jur&iacute;dica propia, aunque precaria. Entre los atributos de su personalidad, cuentan con una denominaci&oacute;n social que las distingue del nombre de sus integrantes y que sirve para particularizar su actuaci&oacute;n societaria frente a terceros (ver: Grispo, Jorge Daniel, "La banalizaci&oacute;n de las sociedades de hecho", L. L. 2011C, 378; Martorell, Ernesto E., "Sociedades irregulares o de hecho", L. L. 1991A, 298; Migliardi, Francisco N., "Personalidad de la sociedad de hecho", L. L. 1981D, 322; CNCom., Sala C, "Moreno, Miguel A. c/ Corzo, Antonio", 27/noviembre/1987, L. L. Online: AR/JUR/2013/1987). Ese rasgo se da aqu&iacute;: el nombre de fantas&iacute;a "Ital &amp; Com".</p>
<p>Las sociedades de hecho con objeto comercial se liquidan seg&uacute;n las normas de la Ley 19550 (v&eacute;ase: Rouillon, Adolfo - Alonso, Daniel, C&oacute;digo de Comercio anotado y comentado, Tomo III, Buenos Aires, L. L., 2006, p. 51). La actividad de la sociedad era la de venta al por mayor y menor de suministros para redes de agua y de gas. As&iacute; se lee en el balance presentado como prueba por el accionado (ver fs. 101) y lo confirman los dichos de las partes. Fue un claro objeto comercial (art. 8, incisos 1 y 2, del C&oacute;digo de Comercio vigente en la &eacute;poca).</p>
<p>Disuelta la sociedad de hecho, el proceso liquidatorio es necesario. De lo contrario, implicar&iacute;a otorgar a sus socios un beneficio con el que no cuentan las sociedades regularmente constituidas. A tal fin, deben cumplirse las disposiciones contenidas en los arts. 101 a 112 de la Ley 19550. La principal obligaci&oacute;n de los liquidadores es extinguir el pasivo social para lo cual deber&aacute;n aplicarse los bienes incorporados al patrimonio social sea como aportaciones de los socios o por su posterior adquisici&oacute;n por parte de la sociedad. De aqu&iacute; que mientras no est&eacute; extinguido el pasivo social no es posible, l&iacute;citamente, efectuar una partici&oacute;n entre los socios. S&oacute;lo una vez confeccionado el balance final (art. 110, Ley 19550) es posible presentar el proyecto de distribuci&oacute;n que variar&aacute; seg&uacute;n el resultado de ese balance pues no ser&iacute;a extra&ntilde;o que en vez de super&aacute;vit el balance arrojare p&eacute;rdidas en cuyo caso se distribuir&iacute;an deudas en vez de bienes (Farina, Juan Mar&iacute;a, "Personalidad de la sociedad de hecho. Necesidad del proceso liquidatorio", L. L. 1988E, 242).</p>
<p>En el caso que nos convoca, es claro que no se ha cumplido con el procedimiento de liquidaci&oacute;n que regula la Ley 19550. El Sr. Juez de primera instancia bien hace en advertirlo y lo soluciona construyendo una decisi&oacute;n razonablemente justificada (art. 3, C&oacute;digo Civil y Comercial), mandando al liquidador de hecho a que rinda cuentas y confeccione inventario y balance. Justamente la doctrina mayoritariamente sostiene que el balance final del art. 109 de la Ley 19550 tiene m&aacute;s de rendici&oacute;n de cuentas que de balance propiamente dicho (v&eacute;ase: Zunino, Jorge O., R&eacute;gimen de sociedades comerciales, 15&deg; edici&oacute;n actualizada y ampliada, Buenos Aires, Astrea, 1996, p. 150; Rouillon, Adolfo - Alonso, op. cit., p. 256257).</p>
<p>Con los t&eacute;rminos se&ntilde;alados y con los alcances de la sentencia que nos toca revisar, encuentro que las cr&iacute;ticas del apelante carecen de sustento. Veamos.</p>
<p>El perito contador designado en autos se&ntilde;al&oacute; no solo que el documento que hallamos a s. 101 y siguientes no cumple con la Resoluci&oacute;n T&eacute;cnica n&deg; 7 de la Federaci&oacute;n Argentina de Consejos Profesionales de Ciencias Econ&oacute;micas, sino que concluye que no es un balance, sino que es solamente una "acumulaci&oacute;n de datos" (fs. 799).</p>
<p>En t&eacute;rminos generales, la rendici&oacute;n de cuentas es la obligaci&oacute;n que contrae quien ha realizado actos de administraci&oacute;n o de gesti&oacute;n por cuenta o en inter&eacute;s de un tercero, y en cuya virtud debe suministrar a &eacute;ste un detalle circunstanciado y documentado acerca de las operaciones realizadas, estableciendo, eventualmente, el saldo deudor o acreedor resultante en contra o a favor del administrador o gestor (Palacio, Lino Enrique, Derecho Procesal Civil, Tomo VI, pp. 255 y sig.).</p>
<p>Debe consistir en un informe amplio, explicativo y descriptivo, con la prueba y la documentaci&oacute;n correspondientes y contener todas las explicaciones y referencias que sean necesarias para dar a conocer los procedimientos y resultados de la gesti&oacute;n, exponiendo ordenadamente los ingresos y egresos, con los comprobantes respectivos. Si bien la rendici&oacute;n de cuentas no se halla sujeta a f&oacute;rmulas sacramentales, debe ser precisa y debidamente explicativa, debiendo el cuentadante adem&aacute;s acompa&ntilde;ar los comprobantes de las operaciones efectuadas. En definitiva, la rendici&oacute;n de cuentas no s&oacute;lo debe ser clara y detalladamente explicativa, sino tambi&eacute;n documentada (Cuarta C&aacute;mara Civil, expte. N&deg; 24.338, "Manzano, Miguel c/Cooperativa de Transportes Automotores TAC p/Rendici&oacute;n de cuentas", 13/08/1999, LS 151184).</p>
<p>El perito contador expres&oacute; que ese pretendido balance no tiene documentaci&oacute;n de respaldo, sino "un c&uacute;mulo de fotocopias sin un informe de auditor&iacute;a que lo avale". Agreg&oacute; que solo el informe fue firmado por una contadora, pero no as&iacute; el propio inventario y balance (fs. 799), aunque luego el juez relaciona que se encuentra firmada por la contadora una copia.</p>
<p>Ciertamente esa Resoluci&oacute;n T&eacute;cnica n&deg; 7 contiene normas en materia de auditor&iacute;a. El punto es que el recurrente no se hace cargo de que el reproche t&eacute;cnico que el perito contador hace va m&aacute;s all&aacute;: el balance no es m&aacute;s que una acumulaci&oacute;n de datos y solo halla el respaldo de documentaci&oacute;n en fotocopias.</p>
<p>El perito tiene por misi&oacute;n asesorar al magistrado sobre materias que no son de conocimiento espec&iacute;fico de &eacute;ste. Su opini&oacute;n es fruto del examen de circunstancias de hecho, de la aplicaci&oacute;n a la misma de principios cient&iacute;ficos inherentes a su especialidad y de los razonamientos que sigue para dar respuesta a los temas sometidos a su dictamen (C&aacute;m. Nac. Esp. Civ. y Com., Sala 1&ordf;, 4/2/1987, "Stiavetti, Aldo v. Schmoisman, Jaime s/da&ntilde;os y perjuicios", expte. 76079).</p>
<p>El perito contador informa al Tribunal que lo presentado por el demandado no puede ser calificado como balance y que solo se trata de una acumulaci&oacute;n de datos sin respaldo documental. Tenemos entonces que no se puede t&eacute;cnicamente validar lo presentado, con lo que es suficiente como para restar eficacia a esos dichosos estados contables.</p>
<p>La declaraci&oacute;n de la contadora Meli no revierte dicha observaci&oacute;n. En su testimonial de fs. 555/556 no abona que su tarea haya sido conforme a normas t&eacute;cnicas. Si un perito judicial debe dar explicaci&oacute;n de los principios t&eacute;cnicos y cient&iacute;ficos en los que funda su labor (art. 192, CPC), no se puede aceptar que un testigo t&eacute;cnico pueda convencer sin dar explicaciones del mismo orden.</p>
<p>Pero hay m&aacute;s. El apelante sostiene que no se pueden aplicar normas de auditoria a la labor contable efectuada. Esto me genera una reflexi&oacute;n y una observaci&oacute;n. Reflexiono que solo es posible aplicar el procedimiento t&eacute;cnico de auditor&iacute;a a un balance e inventario que es, a su tiempo, una rendici&oacute;n de cuentas. De lo contrario, bastar&iacute;a que Passalacqua presentare cualquier tipo de informaci&oacute;n. A su vez, observo que el propio informe que vemos a fs. 113 se presenta como auditor&iacute;a. Entonces, dados los elementos considerados, me decido por darle m&aacute;s cr&eacute;dito al perito contador que es un auxiliar imparcial del juez.</p>
<p>Que una sociedad de hecho no tenga la obligaci&oacute;n de presentar estados contables, no implica que no tenga la obligaci&oacute;n de llevar contabilidad. Con toda l&oacute;gica, la Corte de Mendoza ha se&ntilde;alado -apoy&aacute;ndose en un fallo de la Corte Nacional que "la circunstancia de tratarse de una sociedad de hecho no la exime de la obligaci&oacute;n de contar con una organizaci&oacute;n contable fiable en la cual se expresen sus relaciones internas y las del ente con terceros, m&aacute;s all&aacute; de la existencia o no de libros rubricados que su propia situaci&oacute;n jur&iacute;dica le impide llevar pues tal precariedad societaria, voluntariamente elegida por la demandada, no la puede colocar en mejores condiciones que si se tratara de una sociedad regularmente constituida, o de un comerciante individual" (ver: CUIJ 13037515773/1((01030551382)) "Naves, Osvaldo Jos&eacute; en j&deg; 1000684/51382 Ferrer Roberto Armando y ot. c/ Osvaldo Jos&eacute; Naves p/ disoluci&oacute;n de sociedad y rendici&oacute;n de cuentas p/ rec. ext. de inconstit - casaci&oacute;n", sentencia del 28 de septiembre de 2.016).</p>
<p>Tambi&eacute;n precis&oacute; la Corte Provincial en ese fallo que la obligaci&oacute;n de rendir cuentas no existe en una sociedad regularmente constituida, pero si la sociedad es irregular y se encuentra en proceso de liquidaci&oacute;n la rendici&oacute;n de cuentas se erige como un requisito ineludible (ver adem&aacute;s: Suprema Corte de Justicia de C&oacute;rdoba "Gauna Luis Alberto c/ Ren&eacute; Jos&eacute; Antonio Villanueva s/ ordinario p/ Recurso de Casaci&oacute;n, 25/09/2008). Se&ntilde;ala nuestro Superior Tribunal en ese decisorio que "si los libros no se llevan con regularidad, los informes no se suministran y los balances no se ponen a consideraci&oacute;n de los socios, individualmente o en asamblea, seg&uacute;n corresponda, la rendici&oacute;n de cuentas "instruida y documentada", puede ser exigida a los administradores".</p>
<p>Esas apreciaciones son muy pertinentes en este caso.</p>
<p>El accionado, quien sin dudas tuvo la tarea de realizar activos y cancelar pasivos, debe dar pormenorizada explicaci&oacute;n de su labor, m&aacute;s a&uacute;n cuando despleg&oacute; tal actividad con autonom&iacute;a.</p>
<p>Al absolver posiciones, Passalacqua confes&oacute; que luego de la muerte de Piccin sigui&oacute; Ital &amp; Com en giro, a los efectos de liquidarla, aclar&oacute;. Expres&oacute; que liquid&oacute; los activos sin consultar a los herederos del socio fallecido, es decir, sin consultar a la Sra. Mercado, por s&iacute; y por sus hijos menores. Y dijo en esa audiencia: "no ten&iacute;a que consultarle(,) ten&iacute;a que manejar el negocio" (fs. 546 y vta.). Ah&iacute; es donde el demandado se equivoca. Todo liquidador debe estar sujeto a las instrucciones de los socios (art. 105, segundo p&aacute;rrafo, Ley 19550).En la etapa liquidatoria los socios tienen una mayor participaci&oacute;n en la administraci&oacute;n que durante la vida ordinaria de la sociedad (cfme: RouillonAlonso, op. ci.t, p. 253). Los herederos de Piccin no son socios, pues la calidad de socio de este tipo de entes no se transmite, pero son los sucesores universales de quien tuviera tal calidad, con lo que no debieron quedar al margen de las decisiones ya que son quienes detentan el contenido patrimonial de dicha relaci&oacute;n.</p>
<p>Tenemos entonces que la actora no fue consultada acerca de la liquidaci&oacute;n y que los estados contables de corte que se le presentaron no pueden ser considerados como tales. As&iacute; las cosas, cuesta que me convenza que lo decidido por nuestro colega de la instancia precedente (rendir cuentas con presentaci&oacute;n de inventario y balance) es algo improcedente.</p>
<p>El recurrente se queja de que la sentencia se&ntilde;ale que el inventario y balance deben hacerse al 04 de julio de 2011. Argumenta que con ello se pretende desconocer ese hecho nuevo que esta C&aacute;mara admiti&oacute; como tal a fs. 779/780: impuesto a los Ingresos Brutos determinados por Rentas de la Provincia (hoy, ATM).</p>
<p>Es un error entender que el juez ignora ese pasivo determinado por el Fisco. El magistrado se&ntilde;ala esa fecha porque fue la de la muerte de Daniel Piccin y de la consecuente disoluci&oacute;n societaria. La doctrina ha se&ntilde;alado con toda claridad que, aun cuando en el sistema de la Ley 19550 se haya hasta cancelado la inscripci&oacute;n de una sociedad liquidada, si apareciese un pasivo exigible o un activo sin realizar, el procedimiento liquidatorio debe reabrirse (ver: RouillonAlonso, op. cit., p. 260 y las m&uacute;ltiples citas de doctrina se&ntilde;aladas en la nota 50). Con mayor raz&oacute;n si ese pasivo se conoci&oacute; durante el proceso liquidatorio.</p>
<p>La cr&iacute;tica relativa a la falta de consideraci&oacute;n de la impugnaci&oacute;n del recurrente del dictamen pericial contable tampoco cambia la soluci&oacute;n. Como bien se apunta en la sentencia, a fs. 804/806 Passalacqua cuestion&oacute; el valor que el perito le asignara al fondo de comercio al 4 de julio de 2011. El agravio luce como abstracto pues, en la sentencia apelada, nada se decide acerca del valor del fondo de comercio ni de ninguno de sus componentes.</p>
<p>Es asunto que, en todo caso, podr&aacute; dar lugar a discusiones futuras.</p>
<p>No alcanzo a comprender bien la queja en cuanto al an&aacute;lisis parcial de prueba que el apelante esgrime. El problema es que &eacute;l manifiesta remitirse a lo dicho en los alegatos, lo que no constituye una cr&iacute;tica concreta y razonada, tornando desierta la apelaci&oacute;n (art. 137, CPC). As&iacute; lo ha considerado la Corte de Mendoza: la deserci&oacute;n del recurso de apelaci&oacute;n se produce cuando el apelante se remiti&oacute; exclusivamente a presentaciones anteriores (causa n&deg; 105.673 caratulada: "Mairan, Gladys del Valle en j&deg; 13.658/238 Mairan, Gladys del Valle en j&deg; 117.563 Mairan, Pablo p/ suces. p/ incid. s/ inc. cas.", sentencia del 04 de septiembre de 2013).</p>
<p>Lo &uacute;nico que alcanzo a divisar en el ac&aacute;pite identificado como a) de su memorial (ver fs. 929 y vta.) es que postula que se priorice el testimonio de Gabriel La Letta como para sostener que Passalacqua siempre ha sido el representante de Ital Vinil San Luis S.A. en Mendoza. Ya me referir&eacute; a ese testimonio.</p>
<p>Lo relevante en la sentencia es que ordena se tenga en cuenta el valor del fondo de comercio como activo de esa sociedad de hecho. Y es una decisi&oacute;n que est&aacute; justificada en el hecho de que Passalacqua continu&oacute; desarrollando la misma actividad comercial que operaba la sociedad de hecho. Iv&aacute;n Soria declar&oacute; que en el local de calle Brasil 264 funcionaba Ital &amp; Com y que all&iacute; sigui&oacute; ejerciendo la misma actividad el Sr.</p>
<p>Passalacqua luego de la muerte del Sr. Piccin (ver fs. 252 y vta.). Se podr&aacute; pensar que lo que este testigo vio fue la etapa de liquidaci&oacute;n de la sociedad de hecho, pero no.</p>
<p>Marciano Gasco declar&oacute; a fs. 550/551 como testigo. Dijo ser el propietario de ese inmueble de calle Brasil 264 de Ciudad. All&iacute; funcionaba Ital &amp; Com. Este testigo reconoci&oacute; que Passalacqua era el locatario, pero a la vez dijo que Piccin era el fiador de dicha relaci&oacute;n locativa. Poco interesa si hubo baja municipal del comercio Ital &amp; Com, de lo que da cuenta la contadora Meli a fs. 555 vta. Lo destacable es que en ese mismo local est&aacute; hoy el accionado desplegando la misma actividad que la sociedad realizaba. Lo dice Gasco, pero tambi&eacute;n lo afirma el propio Passalacqua al responder a la demanda.</p>
<p>Puede que Passalacqua haya ampliado los rubros del comercio, como dice el testigo Gasco. Pero la base es el mismo negocio anterior y eso es lo que evidencia la sentencia cuando se refiere al "valor llave".</p>
<p>La existencia del valor empresa en marcha, tambi&eacute;n llamado "valor llave", es una realidad como integrante del activo de muchas unidades econ&oacute;micas. El valor llave consiste en una serie de factores inmateriales que hacen que una empresa ya instalada tenga mejores probabilidades de lograr ganancias respecto de otra empresa que reci&eacute;n se inicia. Dichos elementos inmateriales consisten en el nombre, la clientela, los proveedores, el cr&eacute;dito, la capacitaci&oacute;n del personal, los m&eacute;todos de producci&oacute;n o la difusi&oacute;n de la empresa que se hubiera realizado mediante publicidad de &eacute;sta o de sus productos, entre otros (cfme: Suprema Corte de Mendoza, causa n&deg; 101.589 "Sar Sar Roberto Mario en j&deg; 45.704/35.505 Sar Sar Roberto Mario c/ Hemodi&aacute;lisis San Martin SRL p/ receso p/ ordinario s/ inc. cas.", sentencia del 21 de diciembre de 2.011).</p>
<p>Oportunamente entonces habr&aacute; que deslindar cu&aacute;nto de lo que hubo en Ital &amp; Com benefici&oacute; al actual establecimiento del demandado. De lo contrario, se corre el riesgo de ocultar un eventual enriquecimiento sin causa por parte del accionado.</p>
<p>&iquest;Por qu&eacute; digo eventual enriquecimiento? Pues porque puede que el balance final resulte negativo. Puede que la actora, en lugar de obtener el reconocimiento de un cr&eacute;dito del sucesorio de su esposo, termine logrando la cristalizaci&oacute;n de una deuda. No lo descarto. No lo sabemos. Es justamente eso lo que se develar&aacute; con el cumplimiento de la sentencia.</p>
<p>Claro que, como plantea Passalacqua en su responde, el hecho de que su socio haya fallecido no implica la muerte de ambos ni que &eacute;l deba cesar en esa actividad comercial (ver fs. 495 vta.). Lo que sucede es que deben ponerse las cuentas en orden, lo que incluye que &eacute;l no obtenga para s&iacute; un beneficio de esa sociedad extinta que no est&eacute; debidamente compensado con los herederos de quien fuera su copart&iacute;cipe.</p>
<p>Finalmente, el &uacute;ltimo agravio tampoco puede prosperar. El apelante pretende que, como resultado liquidatorio, los herederos de quien fuera su socio reciban no m&aacute;s del 10 por ciento del remanente. Sin embargo, cuando el recurrente respondi&oacute; a la demanda se empe&ntilde;&oacute; en sostener que -como no hubo acuerdo en otro sentido cada uno de los socios debe soportar las p&eacute;rdidas por partes iguales (ver fs. 494). La ley de sociedades se&ntilde;ala que si no se acuerda el modo de distribuir las utilidades y soportar las p&eacute;rdidas, estas operaciones se hacen en proporci&oacute;n a los aportes. Precisa adem&aacute;s que si hay una regla para soportar las p&eacute;rdidas y no la hay para distribuir las utilidades, para &eacute;stas se usa la medida de aqu&eacute;llas y viceversa (art. 11, inciso 7).</p>
<p>Salvo disposici&oacute;n contractual en contrario, el excedente resultante del proyecto de distribuci&oacute;n se reparte en proporci&oacute;n a la participaci&oacute;n de cada socio en las ganancias (art. 109, Ley 19550). No me cabe duda que la distribuci&oacute;n de ganancias era por partes iguales, en funci&oacute;n de los siguientes elementos: a) Passalacqua sostiene que &eacute;l y Piccin soportaban las p&eacute;rdidas por igual; b) si no hay prueba de porcentual de participaci&oacute;n, se entiende que cada socio participa por partes iguales; c) el argumento de distinta participaci&oacute;n es extempor&aacute;neo, pues es un planteo f&aacute;ctico formulado en segunda instancia. No form&oacute; parte de los hechos presentados en la primera instancia.</p>
<p>Yo no alcanzo a ver prueba de distinta participaci&oacute;n entre los socios. Si no, &iquest;por qu&eacute; Piccin y Passalacqua soportaban las p&eacute;rdidas por igual? Tampoco aprecio que haya prueba que acredite desproporci&oacute;n de aportes entre los socios. Me queda claro que Passalacqua era y es el representante de Ital Vinil San Luis S.A. en Mendoza (ver testimonio de Gabriel La Letta a fs. 855/856). Ahora bien, en la misma demanda la parte actora reconoce que dicho v&iacute;nculo era de Passalacqua al formar la sociedad (ver fs. 51). Seguramente, durante toda la vida de esa sociedad, la actividad representativa se canaliz&oacute; a trav&eacute;s de Ital &amp; Com. De lo contrario, ser&iacute;a asumir que Passalacqua hizo actividad en competencia con la sociedad, algo que no se ha ventilado en este pleito.</p>
<p>Lo que est&aacute; claro es que en 1.996 formaron una sociedad que se llam&oacute; Ital &amp; Com. Ya el Sr. Gasco no trabajaba con ellos (ver su declaraci&oacute;n de fs. 558). Fueron 15 a&ntilde;os de actividad societaria hasta que Piccin falleci&oacute;. Iv&aacute;n Soria, quien trabaj&oacute; en ese negocio por cerca de cuatro a&ntilde;os, se&ntilde;al&oacute; que Daniel Piccin se encargaba de la parte comercial y Rafael Passalacqua de la parte administrativa, pero que tambi&eacute;n invert&iacute;an sus funciones (fs. 552). En el a&ntilde;o 2000 se establecieron en el local de calle Brasil 264 de Ciudad (ver testimonio de Marciano Gasco a fs. 550) y en ese mismo lugar hoy prosigue desarrollando la actividad comercial el accionado. Pues la rendici&oacute;n de cuentas se impone, practicando un balance en debida forma y liquidando la sociedad. Contabilizando activos y pasivos sociales podr&aacute; verificarse si hay excedentes que distribuir. Todo debe hacerse de forma instruida y documentada, como indica la sentencia, que no es sino el modo en que la ley aplicable lo estableciera (art. 70, C&oacute;digo de Comercio).</p>
<p>En definitiva, me pronuncio por el rechazo del recurso, con lo que mi voto por la primera cuesti&oacute;n es por la afirmativa.</p>
<p>Sobre la primera cuesti&oacute;n, los Dres. Gustavo Colotto y Graciela Mastrascusa adhieren por sus fundamentos al voto precedente.</p>
<p>SOBRE LA SEGUNDA CUESTI&Oacute;N EL DR. SEBASTI&Aacute;N M&Aacute;RQUEZ LAMEN&Aacute; DIJO:</p>
<p>Las costas del recurso deben ser impuestas al apelante por resultar vencido, en raz&oacute;n del principio de la derrota (art. 36I, CPC).</p>
<p>As&iacute; voto.</p>
<p>Sobre la misma cuesti&oacute;n, los Dres. Gustavo Colotto y Graciela Mastrascusa adhieren por sus fundamentos al voto precedente.</p>
<p style="text-align:center;"><b>S E N T E N C I A</b></p>
<p>El acuerdo que antecede, el Tribunal RESUELVE:</p>
<p>1&deg;) Rechazar el recurso de apelaci&oacute;n de fs. 924. 2&deg;) Costas a cargo del apelante.</p>
<p>3&deg;) Regular los honorarios de segunda instancia del siguiente modo: a los Dres. Susana Da Dalt de Rey en la suma de pesos diez mil ($ 10.000), Pablo Arcan&aacute; en la suma de pesos dos mil cien ($ 2.100) y Germ&aacute;n Arcan&aacute; en la suma de pesos siete mil ($ 7.000), sin perjuicio de la adici&oacute;n de IVA de corresponder (arts. 3, 10, 15 y 31, Ley 3641).</p>
<p>NOTIF&Iacute;QUESE Y BAJEN.</p>
</div>
		
<div id="pie" class="datos">
 <p>Biblioteca  Martín Zapata - Informática Documental<br><span class="mas"><!--Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a>--></span></p>
</div>

<script language="javascript" type="text/javascript">
//var ide = '<?php //echo $edi; ?>';
//alert(ide);

function $(element) {
	var element = document.getElementById(element);
  	return element;
}


if('<?php echo $edi; ?>'=="ij"){$('sumarios').style.backgroundColor="#f4f9fd"; }


var Divs = $('ediOrigen').getElementsByTagName('DIV');
var i;
var id;
for(i=0; i < Divs.length; i++) {
   id = Divs[i].id; //alert(id);
   if('<?php echo $edi; ?>' != id){
   		borraHijos($(id));
   }
}

$('<?php echo $edi; ?>').style.display = "block";


function borraHijos(node){	
    if (!node) return;
	node.innerHMTL = '';
    while(node.hasChildNodes()){
        borraHijos(node.firstChild);
        node.removeChild(node.firstChild);
    }
}


</script>

</body>
</html>
