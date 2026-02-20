<?php 
$edi="ij";
include("../funciones/ip.php");
$Ip = esPodJud($edi);
if($Ip==""){header("Location: https://ar.ijeditores.com/"); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento Sin título</title>
</head>

<body>
<div onclick="bShow=true" id="p_calendar" style="z-index:+999;position:absolute;visibility:hidden;">
  <table style="font-family:arial;font-size:11px;border-width:1;border-style:solid;border-color:#a0a0a0;font-family:arial; font-size:11px}" width="220" bgcolor="#ffffff">
    <tbody>
      <tr bgcolor="#0000aa">
        <td><table width="218">
          <tbody>
            <tr>
              <td style="padding:2px;font-family:arial; font-size:11px;"><font color="#ffffff"><b><span id="caption"><span id="spanLeft" style="border-style:solid;border-width:1;border-color:#3366FF;cursor:pointer" onmouseover="swapImage('changeLeft','left2.gif');this.style.borderColor='#88AAFF';window.status='Pulsa aqu&iacute; para seleccionar el mes anterior.'" onclick="javascript:decMonth()" onmouseout="clearInterval(intervalID1);swapImage('changeLeft','left1.gif');this.style.borderColor='#3366FF';window.status=''" onmousedown="clearTimeout(timeoutID1);timeoutID1=setTimeout('StartDecMonth()',500)" onmouseup="clearTimeout(timeoutID1);clearInterval(intervalID1)"><img id="changeLeft" src="http://ar.ijeditores.com/inc/img/left1.gif" width="10" height="11" border="0"></span><span id="spanRight" style="border-style:solid;border-width:1;border-color:#3366FF;cursor:pointer" onmouseover="swapImage('changeRight','right2.gif');this.style.borderColor='#88AAFF';window.status='Pulsa aqu&iacute; para seleccionar el mes siguiente.'" onmouseout="clearInterval(intervalID1);swapImage('changeRight','right1.gif');this.style.borderColor='#3366FF';window.status=''" onclick="incMonth()" onmousedown="clearTimeout(timeoutID1);timeoutID1=setTimeout('StartIncMonth()',500)" onmouseup="clearTimeout(timeoutID1);clearInterval(intervalID1)"><img id="changeRight" src="http://ar.ijeditores.com/inc/img/right1.gif" width="10" height="11" border="0"></span><span id="spanMonth" style="border-style:solid;border-width:1;border-color:#3366FF;cursor:pointer" onmouseover="swapImage('changeMonth','drop2.gif');this.style.borderColor='#88AAFF';window.status='Pulsa aqu&iacute; para seleccionar el mes.'" onmouseout="swapImage('changeMonth','drop1.gif');this.style.borderColor='#3366FF';window.status=''" onclick="popUpMonth()"> </span><span id="spanYear" style="border-style:solid;border-width:1;border-color:#3366FF;cursor:pointer" onmouseover="swapImage('changeYear','drop2.gif');this.style.borderColor='#88AAFF';window.status='Pulsa aqu&iacute; para seleccionar el a&ntilde;o.'" onmouseout="swapImage('changeYear','drop1.gif');this.style.borderColor='#3366FF';window.status=''" onclick="popUpYear()"> </span></span></b></font></td>
              <td align="right"><a href="javascript:hideCalendar()"><img src="http://ar.ijeditores.com/inc/img/close.gif" alt="Close the Calendar" width="15" height="13" border="0"></a></td>
            </tr>
          </tbody>
        </table></td>
      </tr>
      <tr>
        <td style="padding:5px" bgcolor="#ffffff"><span id="content"> </span></td>
      </tr>
      <tr bgcolor="#f0f0f0">
        <td style="padding:5px" align="center"><span id="lblToday"></span></td>
      </tr>
    </tbody>
  </table>
</div>
<div id="selectMonth" style="z-index:+999;position:absolute;visibility:hidden;"></div>
<div id="selectYear" style="z-index:+999;position:absolute;visibility:hidden;"></div>
<div id="mask" onclick="javascript:CerrarMascara();"></div>
<div id="mask_secundaria" onclick="javascript:CerrarMascaraSecundaria();"></div>
<table id="principal" style="height: 735px;" width="100%" height="100%" cellspacing="0" cellpadding="0">
  <tbody>
    <tr>
      <td valign="top"><table width="100%" height="100%" cellspacing="0" cellpadding="0">
        <tbody>
          <tr>
            <td id="central" valign="top"><table width="100%" height="100%" cellspacing="0" cellpadding="0">
              <tbody>
                <tr>
                  <td id="barra_top" valign="top" height="70" align="center"><table style="background-position:center left; " width="780" height="100%" cellspacing="0" cellpadding="0" background="sites/ijeditores/fondo_top.jpg">
                    <tbody>
                      <tr>
                        <td><table width="100%">
                          <tbody>
                            <tr>
                              <td width="220" align="center"><a href="http://ar.ijeditores.com/index.php">
                                <table width2="100%">
                                  <tbody>
                                    <tr>
                                      <td align2="center"><table width="160" height="66" cellspacing="0" cellpadding="0" border="0" background="sites/ijeditores/ij_general.png">
                                        <tbody>
                                          <tr>
                                            <td height="34"></td>
                                          </tr>
                                          <tr>
                                            <td width="65"></td>
                                            <td style="font-size:10px; font-family:Especial3; color:white;" valign="top" align="right">ARGENTINA</td>
                                            <td width="28" valign="top" align="right"><img src="http://ar.ijeditores.com/img/flags2/flag_argentina.png" width="20"></td>
                                          </tr>
                                        </tbody>
                                      </table></td>
                                    </tr>
                                  </tbody>
                                </table>
                              </a></td>
                              <td align="center"><a href="http://www.ijeditores.com/"><img src="http://ar.ijeditores.com/files/banners/20170712-Placa newsletter_Jurisprudencia.jpg" border="0"></a></td>
                            </tr>
                          </tbody>
                        </table></td>
                      </tr>
                    </tbody>
                  </table></td>
                </tr>
                <tr>
                  <td height="30" align="center"><table width="780" height="100%" cellspacing="0" cellpadding="0">
                    <tbody>
                      <tr bgcolor="#B93020">
                        <td style="font-family:Especial; font-size:13px;  padding:0px 10px; color:#EEEEEE; background-color: rgba(0,0,0,0.3);" height="26">Jurisprudencia</td>
                      </tr>
                    </tbody>
                  </table></td>
                  <td width="6"></td>
                </tr>
                <tr>
                  <td height="100" align="center"><table width="780" height="100%" cellspacing="0" cellpadding="0" bgcolor="#B93020">
                    <tbody>
                      <tr>
                        <td width="10"></td>
                        <td align="left"><table cellspacing="0" border="0">
                          <tbody>
                            <tr>
                              <td height="5"></td>
                            </tr>
                            <tr>
                              <td style="color:#DDDDDD;" width="90" valign="top">Autos:</td>
                              <td style="color:white; font-size:15px; "><b>P., J. A. c/ART Interaccion SA s/Accidente</b></td>
                            </tr>
                            <tr>
                              <td style="color:#DDDDDD;">Pa&iacute;s:</td>
                              <td><table cellspacing="0" cellpadding="0">
                                <tbody>
                                  <tr>
                                    <td width="22"><img src="http://www.ijeditores.com/img/flags/flag_argentina.png" width="16"></td>
                                    <td style="color:white;">Argentina</td>
                                  </tr>
                                </tbody>
                              </table></td>
                            </tr>
                            <tr>
                              <td style="color:#DDDDDD;">Tribunal:</td>
                              <td style="color:white;">C&aacute;mara del Trabajo de Mendoza - C&aacute;m. 6&ordf; del Trabajo</td>
                            </tr>
                            <tr>
                              <td style="color:#DDDDDD;" width="50">Fecha:</td>
                              <td style="color:white">02-07-2018</td>
                            </tr>
                            <tr>
                              <td style="color:#DDDDDD;">Cita:</td>
                              <td style="color:white">IJ-DXXXVII-545</td>
                            </tr>
                            <tr>
                              <td height="5"></td>
                            </tr>
                          </tbody>
                        </table></td>
                        <td width="1" valign="bottom"></td>
                      </tr>
                    </tbody>
                  </table></td>
                </tr>
                <tr>
                  <td height="40" align="center"><table width="780" cellspacing="0" cellpadding="0">
                    <tbody>
                      <tr bgcolor="#B93020">
                        <td style="background-color: rgba(255,255,255,0.4);" height="40" align="center"><table class="square" width2="780" style="padding:0px" cellspacing="0">
                          <tbody>
                            <tr>
                              <td class="home_user_grupo1" onclick="javascript:$('#barra_voces').toggle();" style="border-left:1px solid silver; cursor:pointer">Voces</td>
                              <td class="home_user_grupo0" style="cursor:pointer; border-left:1px solid silver" onclick="javascript:$('#barra_citados1').toggle();$('#barra_citados2').toggle();">Citados</td>
                              <td class="home_user_grupo0" style="cursor:pointer; border-left:1px solid silver" onclick="javascript:$('#barra_relacionados1').toggle();$('#barra_relacionados2').toggle();">Relacionados</td>
                            </tr>
                          </tbody>
                        </table></td>
                      </tr>
                    </tbody>
                  </table></td>
                </tr>
                <tr>
                  <td colspan="2" valign="top" align="center"><div style="width:100%; height:100%; overflow:auto"><a name="indice_0"></a>
                              <table cellspacing="0" cellpadding="0">
                                <tbody>
                                  <tr>
                                    <td><div class="square3" style="background-color:white; width:780px">
                                        <table width="100%" cellspacing="0" cellpadding="0">
                                          <tbody>
                                            <tr>
                                              <td style="padding:0px 10px; font-family:Especial; font-size:14px; background-color:#E4E4E4" height="30" align="left">Sumario</td>
                                            </tr>
                                            <tr>
                                              <td style="padding:20px; font-size:14px; background-color:#F4F4F4" id="contenido1" align="left"><div>
                                                  <ol>
                                                    <li> Corresponde reconocer la incapacidad permanente, parcial y definitiva   del 21,35 % sufrida por el actor como consecuencia de un accidente in   itinere, y en consecuencia condenar a la ART a indemnizarlo en concepto   de prestaci&oacute;n dineraria (art. 14, ap. 2, inc. a, de la Ley N&ordm; 24.557),   en tanto el reclamo resarcitorio efectuado es procedente, toda vez que   ha quedado acreditada la existencia de un da&ntilde;o susceptible de ser   indemnizado.</li>
                                                    <li> Si nos valemos de la conceptualizaci&oacute;n legal el accidente <em>in-it&iacute;nere</em>&nbsp;es   el que sufre una persona en el trayecto que va desde su domicilio hasta   el lugar de trabajo y viceversa; el instituto fue enriquecido por la   Ley N&ordm; 24.557 que recept&oacute; de manera expresa que el itinerario pod&iacute;a ser   modificado por razones de estudio, concurrencia a otro empleo o atenci&oacute;n   de un familiar enfermo, debiendo el trabajador comunicar por escrito a   su empleador tales circunstancias, a fin de que &eacute;ste a su vez comunique a   la ART a los fines que la modificaci&oacute;n del itinerario obtenga la   cobertura legal.</li>
                                                    <li> En virtud de esta conceptualizaci&oacute;n para la configuraci&oacute;n del accidente <em>in-itinere</em> bastar&aacute; probar, la relaci&oacute;n laboral y la relaci&oacute;n entre &eacute;sta y el evento da&ntilde;oso.</li>
                                                    <li> Pero en raz&oacute;n de que el accidente <em>in-itinere</em>&nbsp;acontece fuera   de las posibilidades del control directo del empleador, la relaci&oacute;n de   causalidad entre el accidente y el trabajo, debe apreciarse con criterio   estricto y recae como peso probatorio sobre quien lo invoca como hecho   eficiente productor de consecuencias indemnizatorias a trav&eacute;s de pruebas   concretas y terminantes.</li>
                                                  </ol>
                                              </div></td>
                                            </tr>
                                            <tr>
                                              <td><table width="100%" cellspacing="0" cellpadding="0">
                                                <tbody>
                                                  <tr>
                                                      <td style="padding:20px; font-size:14px" id="contenido2" valign="top" align="left"><p align="center"><b><u>C&aacute;mara del Trabajo de Mendoza - C&aacute;m. 6&ordf; del Trabajo</u></b></p></td>
                                                  </tr>
                                                </tbody>
                                              </table></td>
                                            </tr>
                                            <tr>
                                              <td colspan="2" style="padding:20px; font-size:14px" id="contenido3" align="left"><p style="text-align:right;"> Mendoza, 2 de Julio de 2018.-</p>
                                                  <p> R E S U L T A:</p>
                                                <p> A fs. 16/22 se presenta J. A. P., por medio de representante legal e   interpone formal demanda ordinaria contra ART INTERACCI&Oacute;N S.A. por el   reclamo de $ 132.401,31, o lo que en m&aacute;s o menos resulte de la prueba a   rendirse, con m&aacute;s sus intereses y costas.</p>
                                                <p> Manifiesta que el actor se desempe&ntilde;a como chofer de colectivos,   prestando servicios en la empresa AUTOTRANSPORTES EL TRAPICHE SRL, desde   el 09/2010/2007. Que sus tareas consisten en transportar pasajeros en   las zonas designadas.</p>
                                                <p> Relata que el d&iacute;a 30/2010/2.011 y siendo aproximadamente las 06:00   horas, sufre un accidente mientras trasladaba con destino a su lugar de   trabajo. Que para aquella fecha su jornada era de 06.30 a 13.00 horas.   Cuenta que en esa oportunidad, encontr&aacute;ndose al mando de su autom&oacute;vil   Domino Jek 653, al ingresar a Avenida de Acceso Sur, fue embestido por   un autom&oacute;vil Domino JXB 443 el cual circulaba detr&aacute;s del actor. Que por   el impacto perdi&oacute; el dominio de su veh&iacute;culo, dando vuelcos que le   generaron numerosas lesiones. Que debi&oacute; trasladarse en forma particular a   la Guardia Externo de Cl&iacute;nica Pelegrina, donde recibi&oacute; atenci&oacute;n m&eacute;dica y   se prescribi&oacute; reposo y medicaci&oacute;n. Que continu&oacute; tratamiento en la   Sociedad Espa&ntilde;ola de Socorros Mutuos, hasta recibir el alta m&eacute;dica sin   incapacidad el d&iacute;a 15/2002/2012, por m&aacute;s que el actor manifest&oacute; su   disconformidad por seguir padeciendo intensos dolores. Que por ello   visit&oacute; a un m&eacute;dico particular quien diagnostic&oacute; que P. padece un 40% de   incapacidad.</p>
                                                <p> Plantea la inconstitucionalidad de los arts. 6, 8, 21, 22, 46, 49 Ley   N&ordm; 24.557, desarrollando argumentos en tal sentido, citando   jurisprudencia. Practica liquidaci&oacute;n. Ofrece prueba. Funda en derecho.</p>
                                                <p> A fs. 29 el Tribunal ordena el traslado de demanda.</p>
                                                <p> A fs. 53/1960 comparece la demandada INTERACCION A.R.T. S.A. Contesta   planteos de inconstitucionalidad. Efect&uacute;a una negativa general y   particular de los hechos relatados por el actor en su demanda. Refiere   que el actor recibi&oacute; la correspondiente atenci&oacute;n m&eacute;dica por parte de la   accionada, hasta su alta m&eacute;dica sin incapacidad por haberse recuperado.   Impugna documentaci&oacute;n y montos reclamados. Ofrece prueba. Funda en   derecho.</p>
                                                <p> A fs. 66 la parte actora contesta el traslado conferido en atenci&oacute;n al art. 47 CPL.</p>
                                                <p> A fs. 68 obra dictamen del Sr. Fiscal de C&aacute;mara.</p>
                                                <p> A fs. 69 el Tribunal resuelve respecto a su competencia.</p>
                                                <p> A fs. 72 se admiten las pruebas ofrecidas por las partes y se ordena la producci&oacute;n de las mismas.</p>
                                                <p> A fs 73/20104 cumple emplazamiento la accionada y acompa&ntilde;a copia del   contrato de afiliaci&oacute;n celebrado con la empleadora del actor, as&iacute; como   su legajo m&eacute;dico.</p>
                                                <p> A fs 113 el perito solicita realizaci&oacute;n de estudios al actor.</p>
                                                <p> A fs 126/20127 es incorporado informe de los estudios m&eacute;dicos realizados al actor.</p>
                                                <p> A fs. 138 es denunciada la revocaci&oacute;n de autorizaci&oacute;n para operar de   ART INTERACCION S.A. y solicita la citaci&oacute;n de PREVENCION ART SA la que   ha sido designada para atender las prestaciones dinerarias o en especie   en curso de la empresa en liquidaci&oacute;n con cargo al Fondo de Reserva.</p>
                                                <p> A fs 147/20148 es presentado informe pericial m&eacute;dico.</p>
                                                <p> A fs. 161/20162 comparece PREVENCION A.R.T. S.A. en virtud de la   delegaci&oacute;n de representaci&oacute;n y gesti&oacute;n efectuada a su favor por la   Superintendencia de Seguros de la Naci&oacute;n. Denuncia la liquidaci&oacute;n de   A.R.T. INTERACCION S.A..</p>
                                                <p> A fs. 169 se fija fecha para que tenga lugar la audiencia de Vista de   Causa, la que se lleva a cabo seg&uacute;n da cuenta el acta de fs. 171.</p>
                                                <p> A fs. 172/20175 obran agregados los alegatos presentados por las partes.</p>
                                                <p> A fs 177/20179 es incorporado informe de la SRT.A fs. 180 es practicado   sorteo de juez preopinante y son llamados los autos para sentencia a fs   181.</p>
                                                <p> CONSIDERANDO:</p>
                                                <p> Que, previo a realizar el an&aacute;lisis de las cuestiones sometidas a   juzgamiento y resolver sobre las mismas, debo referirme a planteos de   inconstitucionalidad realizados por las partes, as&iacute; como establecer&eacute; el   plexo probatorio con que cuento, y la validez de los mismos.</p>
                                                <p> Ello as&iacute;, y en atenci&oacute;n al esbozo realizado por la actora respecto a la   pretendida inconstitucionalidad del art. 46 de la L.R.T., que hacen a   la competencia de este Tribunal, previo a todo, y en virtud de compartir   plenamente los fundamentos consagrados por la Suprema Corte de Justicia   de Mendoza en &ldquo;Castillo &Aacute;ngel Santos c/Cer&aacute;mica Alberdi S.A.&rdquo; y por la   Corte Federal in re &ldquo;Castillo &Aacute;ngel Santos&rdquo; Fallos 327:3610, y en   &ldquo;Obreg&oacute;n Francisco V&iacute;ctor c/Liberty ART&rdquo;, DT 2012-7, 1865, a los que me   remito en honor a la brevedad, entiendo que corresponde hacer lugar a   dicho planteo y, en consecuencia, abocarme a la resoluci&oacute;n de la   presente causa; ello en consonancia por lo ya resuelto por el Tribunal a   fs. 69.</p>
                                                <p> Que, seg&uacute;n la teor&iacute;a cl&aacute;sica del &ldquo;onus probandi&rdquo; (art. 179 C.P.C. &ndash;   art. 108 C.P.L.) sobre la distribuci&oacute;n de las cargas probatorias, el   actor debe acreditar los hechos constitutivos en los que funda su   pretensi&oacute;n, as&iacute; como el demandado debe demostrar los hechos impeditivos o   extintivos en que argumenta su defensa o resistencia. Ello, sin   perjuicio de aplicar tambi&eacute;n la &ldquo;teor&iacute;a de las cargas din&aacute;micas de las   pruebas&rdquo; a la que adhiere quien suscribe en determinadas cuestiones   controvertidas del pleito judicial.</p>
                                                <p> Que, al momento de an&aacute;lisis sobre las cuestiones sometidas a   resoluci&oacute;n, me detendr&eacute; solo en aquella prueba que considere &uacute;til,   pertinente y relevante para dirimir las cuestiones contenciosas de este   juicio, siguiendo con ello la doctrina de la Suprema Corte de Justicia   de la Provincia (Expte. 58.693 &ldquo;Portillo H&eacute;ctor y otro en J. Lledo Raul   Vicente c. H&eacute;ctor Portillo y otro p/Ord. s/Inc.&rdquo;, 15.12.95, L.S. 262-158   y Expte. 53.573 &ldquo;Cerda H&eacute;ctor E en J. Cerda H.E. c. Jockey Club Mendoza   p/Ord s/Inc.&rdquo;, 26.05.94, L.S. 245-397).</p>
                                                <p> Que, dicho esto, paso a considerar la prueba rendida en autos, a saber:</p>
                                                <p> 1.- Prueba Instrumental: informe m&eacute;dico de parte (fs 5), copia de   recibos de sueldo (fs. 6/2015), constancia de alta m&eacute;dica (fs 52),   contrato de afiliaci&oacute;n (fs 73/1976), legajo personal y m&eacute;dico del actor   (fs 77/20103), informes de estudios m&eacute;dicos (fs 126/20127), informe de   la SRT (fs. 177/20179).</p>
                                                <p> 2.- Prueba Pericial M&eacute;dica: informe incorporado a fs. 147/20148.</p>
                                                <p> Conforme a ello, habiendo sido realizadas las aclaraciones previas, y   en los t&eacute;rminos en que ha quedado trabada la litis y de conformidad con   lo dispuesto por los arts. 160 de la Constituci&oacute;n Provincial y 69 del   C.P.L., este Tribunal se plantea las siguientes cuestiones objeto de   resoluci&oacute;n:</p>
                                                <p> PRIMERA CUESTION: Existencia de la relaci&oacute;n laboral. Relaci&oacute;n de Aseguramiento.</p>
                                                <p> SEGUNDA CUESTION: Procedencia de la indemnizaci&oacute;n reclamada.</p>
                                                <p> TERCERA CUESTION: Costas.</p>
                                                <p> A LA PRIMERA CUESTION:</p>
                                                <p> La relaci&oacute;n laboral invocada por el actor no ha sido objeto de un   expreso desconocimiento por parte de la demandada en su responde en los   t&eacute;rminos del art. 168, inc. 1) C.P.C. (art. 108 C.P.L.), esto es, dando   raz&oacute;n de sus dichos, raz&oacute;n por la cual, se torna operativa la presunci&oacute;n   adjetiva que emana de dicha norma de rito sobre su veracidad.</p>
                                                <p> M&aacute;s a&uacute;n, la relaci&oacute;n dependiente alegada por el contendiente, se   encuentra impl&iacute;citamente reconocida por la accionada de los t&eacute;rminos   vertidos en el cap&iacute;tulo III.- de su contestaci&oacute;n de demanda.</p>
                                                <p> En consecuencia, y no siendo este un hecho controvertido entre las   partes, tengo por acreditado en autos la existencia misma de la relaci&oacute;n   laboral esgrimida por el actor con su empleador AUTOTRANSPORTES EL   TRAPICHE S.R.L.. Adem&aacute;s, ello es lo que resulta de la prueba   instrumental agregada a fs. 6/2015 (recibos de sueldo) y del informe de   la SRT de fs 177.</p>
                                                <p> Del mismo modo, el contrato de afiliaci&oacute;n entre el principal del actor y   la demandada ha sido expresamente reconocido por esta en el cap&iacute;tulo ya   referido de la contestaci&oacute;n de la demanda, raz&oacute;n por la cual, no siendo   este tampoco un hecho controvertido entre los litigantes, tengo por   demostrado en la especie que entre el empleador del demandante y la   accionada, exist&iacute;a un contrato de afiliaci&oacute;n en los t&eacute;rminos de la Ley   N&ordm; 24.557 que las vinculaba jur&iacute;dicamente conforme dicho cuerpo   legislativo. Ello se ve reforzado a partir de la prueba instrumental que   luce a fs. 73/1977, 87, 177/20178.</p>
                                                <p> ASI VOTO.</p>
                                                <p> Los Dres. ELIANA LIS ESTEBAN y CESAR AUGUSTO RUMBO dijeron que por sus   fundamentos adhieren al voto que antecede del Dr. DIEGO F. CISILOTTO   BARNES.</p>
                                                <p> A LA SEGUNDA CUESTION:</p>
                                                <p> En su escrito inicial el Sr. J A P promueve demanda sist&eacute;mica contra   INTERACCION ART SA, en virtud de la existencia de incapacidad producto   de accidente de trabajo &ldquo;in itinere&rdquo; acaecido en momentos de dirigirse a   cumplir con sus tareas habituales en servicio de su empleador. As&iacute;   indica que el d&iacute;a 30/2010/2.011 y siendo aproximadamente las 06:00   horas, encontr&aacute;ndose al mando de su autom&oacute;vil Domino&hellip;, al ingresar a   Avenida de Acceso Sur, fue embestido por un autom&oacute;vil Domino &hellip; el cual   circulaba detr&aacute;s del actor, lo que provoc&oacute; que diera vuelcos que le   generaron numerosas lesiones, padeciendo actualmente y en su   consecuencia, una incapacidad del 40% de la total obrera.</p>
                                                <p> Por su parte, INTERACCION A.R.T. S.A. reconoce la ocurrencia del   accidente y procedi&oacute; a otorgar prestaciones m&eacute;dicas y tratamientos de   rehabilitaci&oacute;n. Sin embargo rechaza el reclamo afirmando que &ldquo;luego del   accidente relatado, el actor recibi&oacute; la correspondiente atenci&oacute;n m&eacute;dica   por parte de mi mandante, quien con posterioridad le otorg&oacute; el alta   m&eacute;dica sin incapacidad&rdquo;.</p>
                                                <p> Entonces y de lo antedicho surge que la discusi&oacute;n se encuentra centrada   en: a) la existencia del accidente denunciado; b) la existencia del   da&ntilde;o indemnizable: las patolog&iacute;as denunciadas por el actor, la etiolog&iacute;a   o el origen laboral o inculpable de las dolencias que lo afectan, y el   porcentaje de incapacidad correspondiente; c) la legislaci&oacute;n aplicable;   d) en el monto de la indemnizaci&oacute;n pertinente; e) intereses y f)   responsabilidad resarcitoria de las aseguradoras. Se tratar&aacute;n a   continuaci&oacute;n.</p>
                                                <p> a) La existencia del accidente denunciado por el actor: Las   pretensiones resarcitorias perseguidas en la acci&oacute;n, de naturaleza   tarifaria y apoyadas en la Ley N&ordm; 24.557, acusan como antecedente el   accidente de trabajo que P. dice haber protagonizado en fecha   30/2010/2011, a las 06:00 hs aproximadamente, en oportunidad que se   dirig&iacute;a hacia su trabajo, al mando de su autom&oacute;vil, cuando fue embestido   por otro veh&iacute;culo, perdiendo el dominio y dando vueltas, sufriendo   lesiones que lo incapacitan en un 40% de la t.o..</p>
                                                <p> Como se adelant&oacute;, la ART accionada al contestar demanda se opone a la   procedencia de la acci&oacute;n en atenci&oacute;n a que cumpli&oacute; acabadamente con las   obligaciones a su cargo hasta el alta m&eacute;dica sin incapacidad.</p>
                                                <p> Desde ya destaco que la existencia del accidente denunciado por la   parte actora, no ha sido desconocida por parte de la ART demandada al   momento de contestar demanda, as&iacute; como tampoco en forma previa y   extraprocesalmente, por lo que he de considerarlo una cuesti&oacute;n no   controvertida.</p>
                                                <p> Ahora, si nos valemos de la conceptualizaci&oacute;n legal el accidente   "in-it&iacute;nere" es el que sufre una persona en el trayecto que va desde su   domicilio hasta el lugar de trabajo y viceversa. El instituto fue   enriquecido por la Ley N&ordm; 24.557 que recept&oacute; de manera expresa que el   itinerario pod&iacute;a ser modificado por razones de estudio, concurrencia a   otro empleo o atenci&oacute;n de un familiar enfermo, debiendo el trabajador   comunicar por escrito a su empleador tales circunstancias, a fin de que   &eacute;ste a su vez comunique a la ART a los fines que la modificaci&oacute;n del   itinerario obtenga la cobertura legal.</p>
                                                <p> En virtud de esta conceptualizaci&oacute;n para la configuraci&oacute;n del accidente   "in-itinere" bastar&aacute; probar, al decir V&aacute;zquez Vialard (Derecho del   Trabajo, J.S.S. BS. AS., Astrea, T. II, p&aacute;g. 460) la relaci&oacute;n laboral y   la relaci&oacute;n entre &eacute;sta y el evento da&ntilde;oso.</p>
                                                <p> Pero en raz&oacute;n de que el accidente "in-itinere" acontece fuera de las   posibilidades del control directo del empleador, la relaci&oacute;n de   causalidad entre el accidente y el trabajo, debe apreciarse con criterio   estricto y recae como peso probatorio sobre quien lo invoca como hecho   eficiente productor de consecuencias indemnizatorias a trav&eacute;s de pruebas   concretas y terminantes.</p>
                                                <p> As&iacute; lo ha sostenido acertada y pac&iacute;ficamente la doctrina y la   jurisprudencia (C.N.A.T. Sala VIII, "D.T." 1.987-A-437; Sala II, "D.T."   1.986-A-425).- En virtud de ello, y como ya ha sido manifestado   anteriormente por este Tribunal (en autos N&ordm; 26.958, caratulados:   "VILLEGAS VERONICA c/LA SEGUNDA ART S.A. P/ ACCIDENTE" entre otros),   debe surgir de la interpretaci&oacute;n de los hechos la certeza que se cumplen   los siguientes requisitos: a)- concordancia cronol&oacute;gica: o sea que el   hecho se produce en el recorrido habitual realizado por el trabajador,   sin haberlo interrumpido, b)-concordancia topogr&aacute;fica: que el recorrido   habitual no sea alterado por motivos particulares, respetando el   trayecto "normal" y c) elemento etiol&oacute;gico: que la v&iacute;a elegida no haya   sido interrumpida por un inter&eacute;s particular (a excepci&oacute;n de los que   recepta la L.R.T. y que se hayan efectuado las comunicaciones exigidas   por la norma).- Estos extremos que lo tipifican no requirieron probanza   en el proceso en raz&oacute;n del reconocimiento expreso de la accionada   conforme a lo actuado a partir de la denuncia y que culminan con la   aceptaci&oacute;n del siniestro y el otorgamiento de prestaciones m&eacute;dicas y   dinerarias, seg&uacute;n dan cuenta las constancias de fs. 52, 87, 91 y el   informe de fs. 177, as&iacute; como del propio reconocimiento de la accionada.</p>
                                                <p> Por otro lado, la ocurrencia del accidente y de las lesiones sufridas   tambi&eacute;n resulta corroborada a partir del legajo m&eacute;dico del actor   aportado por la accionada a fs. 77/20103.</p>
                                                <p> En este sentido se puede citar un antiguo fallo de la C.F.S.S.   (30/2011/1998) extra&iacute;do del libro del Dr. Luis Enrique Ramirez &ldquo;Riesgos   del Trabajo- Manual Pr&aacute;ctico&rdquo; pag. 213. En este caso sometido a   juzgamiento est&aacute; acreditado que el accidente fue oportunamente   denunciado a la demandada y que la misma otorg&oacute; prestaciones m&eacute;dicas y   evalu&oacute; la incapacidad, como se puso de resalto ut-supra, no obra en este   proceso constancia del rechazo del siniestro conforme lo establece el   decreto reglamentario 491/1997, sino por el contrario su aceptaci&oacute;n.   Este criterio ha sido ratificado a trav&eacute;s del dictado del reciente Dec.   n&deg; 1475/2015 (art. 1 y 2) que modifica el tr&aacute;mite normado por el Dec. n&deg;   717/1996.</p>
                                                <p> Destaco que en el informe de SRT de fs 177 consta la denuncia del   siniestro, y que el mismo gener&oacute; en la actora una ILT de 108 d&iacute;as, hasta   su alta m&eacute;dica en fecha 15/2002/2012.</p>
                                                <p> De lo analizado y atento a las prescripciones legales citadas, debe   concluirse a favor de la existencia del hecho accidental calificable   como in-it&iacute;nere, cuyas consecuencias reparatorias s&oacute;lo pueden quedar   alcanzadas por el resarcimiento tarifado normado por la Ley N&ordm; 24.557   bajo la denominaci&oacute;n de prestaciones dinerarias, por tratarse de un   hecho que est&aacute; fuera de la esfera de control del empleador, quien est&aacute;   impedido de prevenir su acaecimiento (art. 39 inc. 3, 4 y 5 L.R.T.).</p>
                                                <p> En conclusi&oacute;n, de las probanzas valoradas, orientadas e iluminadas por   los principios de buena fe procesal, teor&iacute;a de los actos propios y la   interpretaci&oacute;n m&aacute;s favorable al trabajador, sumado al hecho de los   reconocimientos expresos realizados por la demandada, conducen a un   razonamiento adecuadamente l&oacute;gico que habilita al sentenciante a   confirmar los extremos denunciados por el actor en relaci&oacute;n a la   ocurrencia del accidente de trabajo &ldquo;in itinere&rdquo; sufrido el   30/2010/2011.</p>
                                                <p> Es decir, de las probanzas de autos, surge claramente que el actor ha   pretendido una reparaci&oacute;n fundada en un hecho s&uacute;bito y violento &ndash;art.   6.1 L.R.T.- que aconteci&oacute; en el mes de OCTUBRE de 2011. Dicho hecho, y   no otro, fue el disparador del funcionamiento de las prestaciones de la   Ley N&ordm; 24.557, en un claro supuesto donde la ART asumi&oacute; la cobertura y   las prestaciones correspondientes.</p>
                                                <p> Pretender ahora, luego de haber reconocido y aceptado el siniestro, y   haber otorgado las prestaciones hasta el alta m&eacute;dica, tal como la misma   accionada confiesa, eximirse de las consecuencias de aquel, violentar&iacute;a   un principio liminar del Derecho, que esta Judicatura no puede avalar:   &ldquo;venire contra factum proprium non valet&rdquo;. Este es el criterio ya   sentado por nuestra S.C.J. de Mendoza, en causa N&deg; 107.779, caratulada:   &ldquo;LUCERO, JUAN DOMINGO EN J&deg;: 17.832 &ldquo;LUCERO, JUAN DOMINGO c/PROVINCIA   ART P/ ACCIDENTE s/INC. &ndash;CAS.&rdquo;, con el voto preopinante del Dr. Adaro.</p>
                                                <p> Por lo expuesto considero que la existencia del accidente de fecha   30/2010/2011, con los alcances dispuestos por el trabajador en su   demanda, no es un hecho controvertido en autos por lo cual continuar&eacute;   con el an&aacute;lisis de la causa.</p>
                                                <p> b) Existencia del Da&ntilde;o Indemnizable: En esta causa corresponde   expedirse sobre la admisi&oacute;n del reclamo reparatorio tarifado perseguido   por el actor ante la incapacidad laborativa que denuncia padecer,   sirviendo de soporte f&aacute;ctico de sus pretensiones indemnizatorias el   accidente de trabajo sufrido el d&iacute;a 30/2010/2011.</p>
                                                <p> Sostiene el actor que, a consecuencia del accidente protagonizado,   posee un 40% de incapacidad permanente, por cuanto sufre de &ldquo;S&iacute;ndrome   latigazo cervical. Cervicalgia con irradiaci&oacute;n a zona interescapular,   movilidad pasiva disminuida la flexi&oacute;n (15), extensi&oacute;n (10),   lateralizaci&oacute;n (15). Movilidad activa disminuida por el dolor, fuerza   muscular 4/195&rdquo;, seg&uacute;n da cuenta el certificado m&eacute;dico que acompa&ntilde;a a   fs. 5.</p>
                                                <p> La ART accionada al contestar demanda se opone a la procedencia de la   acci&oacute;n en atenci&oacute;n a que su parte brind&oacute; prestaciones m&eacute;dicas hasta el   alta m&eacute;dica sin incapacidad del actor.</p>
                                                <p> Ahora, y a partir de las posiciones asumidas por las partes en el   proceso y las probanzas sustanciadas puedo afirmar lo siguiente:</p>
                                                <p> * Que P. cumpli&oacute; funciones como chofer para la empresa AUTOTRANSPORTES   EL TRAPICHE S.R.L. desde el 09/2010/2007. Ello es lo que surge de los   recibos de haberes acompa&ntilde;ados al proceso, los cuales no han sido   debidamente desconocidos por la demandada, as&iacute; como de lo resuelto al   tratar la Primera Cuesti&oacute;n.</p>
                                                <p> * Que el d&iacute;a 30/2010/2011, aproximadamente a las 06.00 horas, el Sr. P.   sufri&oacute; un accidente de trabajo &ldquo;in itinere&rdquo;, en oportunidad de   dirigirse a su lugar de trabajo, sufriendo serias lesiones &ndash;tal como se   resolvi&oacute; en el ac&aacute;pite precedente-.</p>
                                                <p> * Que de las constancias de demanda y su contestaci&oacute;n surge que existi&oacute;   denuncia de siniestro &ndash;copia agregada a fs. 87- y que la ART &ldquo;cumpli&oacute;   con las prestaciones m&eacute;dicas correspondientes, hasta la recuperaci&oacute;n   total del actor, d&aacute;ndole el alta sin incapacidad&rdquo; (ver fs. 52, 59 y 91).</p>
                                                <p> * El certificado m&eacute;dico de parte indica que el actor presenta, a   consecuencia del accidente referido, &ldquo;S&iacute;ndrome latigazo cervical.   Cervicalgia con irradiaci&oacute;n a zona interescapular, movilidad pasiva   disminuida la flexi&oacute;n (15), extensi&oacute;n (10), lateralizaci&oacute;n (15).   Movilidad activa disminuida por el dolor, fuerza muscular 4/195&rdquo;, (ver   fs. 5).</p>
                                                <p> Desde ya adelanto que considero que dicho certificado m&eacute;dico de parte   presenta un valor probatorio relativo, requiriendo otros medios para   poder generar convicci&oacute;n, ello en virtud de que, a mi entender, se trata   de un instrumento en que la contraria no ha tenido intervenci&oacute;n ni   participaci&oacute;n en su elaboraci&oacute;n ni en sus conclusiones y tampoco ha   podido ejercer acto alguno de contralor en su confecci&oacute;n, reduciendo su   valor probatorio en el proceso.</p>
                                                <p> * El informe pericial m&eacute;dico, elaborado por perito sorteado en autos y   presentado a fs. 147/20148 el d&iacute;a 07.02.2017, concluye en que el actor   presenta Cervico braquialgia, post micro traum&aacute;tica con alteraciones   cl&iacute;nicas, que le dificultan realizar sus tareas habituales, y que tales   padecimientos guardan causalidad con el accidente motivo de estos autos.</p>
                                                <p> Agrega que: &ldquo;El actor presenta una incapacidad parcial y permanente de   la total obrera del veintiuno con 35/20100 por ciento (21,35%). Se   obtiene este porcentaje de la siguiente forma: -Cervicalgia con   limitaci&oacute;n de los movimientos con manifestaciones cl&iacute;nicas &hellip; 08,50% -   EMG con lesi&oacute;n radicular C7-C8 &hellip; 10,00% - Total Parcial &hellip; 18,50%.   Factores de ponderaci&oacute;n: -Tipo de actividad 10% &hellip; 01,85% - Edad mayor de   35 a&ntilde;os 1% &hellip; 01,00% - Reubicaci&oacute;n laboral No amerita. &ndash;TOTAL &hellip; 21,35%&rdquo;   Destaco que el galeno hizo uso de la &ldquo;Tabla de Evaluaciones de las   Incapacidades Laborales&rdquo; anexo al Dec. 659/1996, habiendo considerado   estudios complementarios que fueron incorporados a fs 126/20127 y 78   -realizados en junio de 2016 y enero de 2012 respectivamente-, y que   refiere que se trata de incapacidades permanentes.</p>
                                                <p> Pongo en resalto que el peritaje no result&oacute; observado ni impugnado por   las partes en los t&eacute;rminos del art. 193 C.P.C. (art. 108 C.P.L.), motivo   por el cual, lo tengo por consentido, siguiendo con ello la postura   asumida por la Corte Provincial en los autos N&deg; 99.373, &ldquo;Bodegas y Cavas   de Weinert en J. 17.229 Socias Claudio A. c. Bodegas y Cavas de Weinert   p/ Despido s/inc.&rdquo; de fecha 25-4-12, seg&uacute;n la cual: &ldquo;Ahora bien tenemos   por un lado que&hellip; no impugn&oacute; debidamente la pericia, lo que en principio   har&iacute;a ineficaces sus posteriores objeciones a la misma, conforme la   teor&iacute;a de los actos propios y el principio de preclusi&oacute;n procesal&rdquo;.</p>
                                                <p> Adem&aacute;s, y seg&uacute;n lo dicho, corresponde descartar las apreciaciones   realizadas por la citada a integrar la litis al momento de alegar la   causa, en cuanto cuestiona el peritaje m&eacute;dico sosteniendo que el mismo   se basa exclusivamente en los dichos del actor sin respaldo en estudios   complementarios.</p>
                                                <p> Ello sumado a que valoro que dicho peritaje se funda en la anamnesis y   en el examen f&iacute;sico del actor, habiendo tenido en cuenta ex&aacute;menes   m&eacute;dicos adicionales referidos, incluso los antecedentes tra&iacute;dos al   proceso, diagnosticando de una manera clara y certera, y con apoyo   t&eacute;cnico cient&iacute;fico a partir de la medicina en el trabajo, las patolog&iacute;as   f&iacute;sicas, el origen de las mismas y el grado de incapacidad laboral que   le han provocado al actor, y sin que existan razones jur&iacute;dicas para   apartarme de los mismos, por lo que le otorgo valor de plena prueba en   cuanto a las patolog&iacute;as sufridas y tambi&eacute;n en cuanto al porcentaje   incapacitante establecido por encontrar respaldo en el baremo legal.</p>
                                                <p> Tal conclusi&oacute;n no se ve modificada por el resto de las pruebas rendidas en la causa.</p>
                                                <p> Conforme a lo expuesto, y en la certeza de que dicho accidente es   calificable como &ldquo;accidente de trabajo&rdquo; y que, por su composici&oacute;n   f&aacute;ctico-jur&iacute;dica se erige como contingencia cubierta por el r&eacute;gimen   legal especial, seg&uacute;n el art. 6 de la L.R.T., es mi convicci&oacute;n que el   actor padece Incapacidad Permanente, Parcial y Definitiva por   Cervicalgia con limitaci&oacute;n de los movimientos con manifestaciones   cl&iacute;nicas y lesi&oacute;n radicular C7-C8 &hellip; 21,35%.</p>
                                                <p> En virtud de lo expuesto precedentemente, es que opino que es   procedente el reclamo resarcitorio efectuado por el actor, toda vez que   ha quedado acreditado la existencia de un da&ntilde;o susceptible de ser   indemnizado, que tiene vinculaci&oacute;n causal con el accidente de trabajo   protagonizado el d&iacute;a 30/2010/2011.</p>
                                                <p> c) Legislaci&oacute;n aplicable: Sobre el particular, debemos tener en cuenta   que la fecha del accidente data del d&iacute;a 30/2010/2011, el informe m&eacute;dico   de parte es de fecha 14/2002/2012, la presentaci&oacute;n de demanda se   corresponde al d&iacute;a 02/2003/2012 y la fecha de presentaci&oacute;n del informe   pericial de autos es 07/2002/2017.</p>
                                                <p> Decreto N&ordm; 1694/2009: Entrando al an&aacute;lisis de dicha normativa, vemos   que el texto del art. 16 del Decreto N&ordm; 1694/2009 limita su &aacute;mbito   temporal de vigencia al establecer como fecha inicial desde su   publicaci&oacute;n en el Bolet&iacute;n Oficial, es decir desde el 06-11-09, y   concretamente en punto al incremento de los montos de las prestaciones   dinerarias se establece que ser&aacute; aplicado s&oacute;lo a las contingencias   contempladas en la ley (art. 6 de la LRT y Decreto N&ordm; 1278/2000) cuya   primera manifestaci&oacute;n invalidante se produzca con posterioridad a dicha   fecha.</p>
                                                <p> Conforme lo expuesto, y en atenci&oacute;n a las fechas antes referidas, es   esta la normativa que resulta aplicable al caso en estudio.</p>
                                                <p> d) Monto de la indemnizaci&oacute;n pertinente: Ahora bien, y en atenci&oacute;n al   estado actual del Sr. P., el mismo se hace acreedor de las prestaciones   previstas por los arts. 14 inc 2 a) de la Ley N&ordm; 24.557, con los   alcances reci&eacute;n referidos. Aclaro que he de considerar el IBM calculado   por el actor por no haber sido desvirtuado por la contraria con prueba   alguna y por cuanto resulta acorde a los recibos de sueldo acompa&ntilde;ados   al proceso.</p>
                                                <p> Entonces, y realizando la liquidaci&oacute;n conforme a la f&oacute;rmula legal   prevista en el art. 14 inc. 2 L.R.T., seg&uacute;n previsiones del Decreto N&ordm;   1694/2009 y teniendo en cuenta que el IBM asciende a $ 6.245,34, y que   el coeficiente de edad es de 2,40 (65/27 &ndash;edad a la fecha de la primera   manifestaci&oacute;n invalidante conf. constancias de fs. 177), obtenemos:   obtenemos: 53 x 6.245,34 x 2,40 x 21,35%: $ 169.605,94, el que traduce   una cuant&iacute;a superior al piso legal correspondiente por aplicaci&oacute;n del   Decreto N&ordm; 1694/2009 de $ 38.430 (180.000 x 21,35%), de lo cual se   deduce que la prestaci&oacute;n equivale a $ 169.605,94.</p>
                                                <p> e) Intereses: De conformidad a lo previsto en el art. 82 C.P.L. y 768 CCN, al monto arribado se le deben adicionar intereses.</p>
                                                <p> Respecto a la tasa de inter&eacute;s legal aplicable y a la fecha de inicio de   c&oacute;mputo de los mismos, y de conformidad a la doctrina de la S.C.J.M.   derivada de los fallos N&deg; 13-03690375-3/201, caratulados &ldquo;PROVINCIA   A.R.T. S.A. EN J: 153.077 &ldquo;CASANOVA OSCAR ROBERTO c/PROVINCIA A.R.T.   S.A. P/ ACCIDENTE&rdquo; P/ REC.EXT.DE INSCONSTIT-CASACI&Oacute;N.&rdquo; del 02/2002/2018 y   N&deg; 13-00844567-7/201 caratulados &ldquo;GALENO A.R.T. S.A. EN J&deg; N&deg; 26.349   &ldquo;CRUZ, PEDRO JUAN c/MAPFRE A.R.T. S.A. P/ ACCIDENTE&rdquo; s/RECURSO EXT. DE   CASACION.&rdquo;, del 15/2005/2017, corresponde aplicar la tasa nominal anual   para pr&eacute;stamos de libre destino a 36 meses fijada por el BNA   vigenteseg&uacute;n el per&iacute;odo de devengamiento de las utilidades que   corresponda, y hasta el pago &iacute;ntegro de la condena.</p>
                                                <p> Los intereses deber&aacute;n correr a partir del d&iacute;a 30/2010/2011 (fecha de   ocurrencia del accidente de trabajo y primera manifestaci&oacute;n   invalidante), en conformidad a lo dispuesto por el art. 2 Ley N&ordm; 26.773 y   la doctrina derivada de la causa N&deg; 13-01957286-7/201, caratulada:   &ldquo;ASOCIART A.R.T. S.A. EN J: 47.782 &ldquo;PEREZ, ESTEBAN OSIRIS Y OTS.   c/ASOCIART A.R.T S.A s/DIFERENCIA DE INDEMNIZACI&Oacute;N&rdquo; P/ REC.EXT.DE   INSCONSTIT-CASACI&Oacute;N&rdquo;, del 08/2008/2016.</p>
                                                <p> Ajustada a estas pautas deber&aacute; practicarse liquidaci&oacute;n por Secretar&iacute;a del Tribunal.</p>
                                                <p> f) RESPONSABILIDAD RESARCITORIA DE LAS ASEGURADORAS: El Tribunal Cimero   de la Provincia de Mendoza se ha pronunciado en forma reiterada sobre   el tema, seguir&eacute; en consecuencia la doctrina establecida por la Corte,   por coincidir plenamente con ella, por seguridad jur&iacute;dica y por   principio de celeridad:&hellip;"De toda la normativa puede extraerse las   siguientes conclusiones: A) Las ART son el sujeto central de la nueva   instituci&oacute;n legal, B) Son responsables directas del cumplimiento de las   prestaciones en especie y en dinero; C) Eximen de la responsabilidad   civil a la patronal, salvo los casos de dolo; D) Se hacen cargo de los   juicios con anterioridad a la sanci&oacute;n de la ley , siempre que se pague   la prima correspondiente&hellip;.</p>
                                                <p> Deviene entonces que la relaci&oacute;n entre la ART y el trabajador, en caso   de un infortunio laboral, es directa, hay sustituci&oacute;n sustancial del   sujeto obligado querido por la ley, reemplazando al empleador por la   ART. En igual sentido la doctrina autoral ha expresado que:&hellip; &ldquo;En suma,   la L.R.T. puede ser calificada como sistema que apunta a la traslaci&oacute;n   de los riesgos como modo de permitir un mayor fraccionamiento de los   costos de reparaci&oacute;n, con la particularidad que la responsabilidad ha   sido imputada al patrimonio de operadores sist&eacute;micos que asumen la forma   de entidades privadas con fines de lucro (las ART) quedando como   emplazado subsidiario otro fondo gerenciado por un organismo p&uacute;blico (la   SRT) y cuyos fondos provienen en &uacute;ltima instancia de contribuciones   patronales calculadas sobre el n&uacute;mero de trabajadores y la n&oacute;mina   salarial...&rdquo;, &ldquo;...Por regla, el cumplimiento por el empleador de su   obligaci&oacute;n legal de afiliarse a una ART lo libera de responsabilidad   &ldquo;intrasist&eacute;mica&rdquo; por las consecuencias econ&oacute;micas de las contingencias   previstas en la misma ley&rdquo; &hellip;</p>
                                                <p> De all&iacute; que la cuesti&oacute;n acerca de qui&eacute;n debe responder en este caso   concreto, no puede ser respondida al margen de una circunstancia de   relevancia manifiesta para dilucidar el punto, cual es el r&eacute;gimen   normativo en el que la accionante encuadra su pretensi&oacute;n, esto es, la   Ley de Riesgos de Trabajo.</p>
                                                <p> Considerando que las patolog&iacute;as que han generado la incapacidad del   actor son contingencias cubiertas por la Ley N&ordm; 24557, el Principio de   Congruencia y la Doctrina que emerge del M&aacute;ximo Tribunal Provincial (en   cuanto sostiene en principio la constitucionalidad del sistema de la Ley   de Riesgos de Trabajo, sin perjuicio de la impugnabilidad de ciertos   aspectos puntuales), constituyen circunstancias que en este caso imponen   atribuir directa y exclusivamente la responsabilidad resarcitoria a la   ART demandada INTERACCION ART S.A., por imperio de lo normado en el art.   26 inc. 1 L.R.T.Ahora bien, considerando que la ART demandada ha sido   liquidada, corresponde en estos casos la intervenci&oacute;n del Fondo de   Reserva (ello en conformidad a la legislaci&oacute;n vigente, art. 34 LRT) el   cual es administrado por la Superintendencia de Seguros de la Naci&oacute;n.   Por ello es que resulta ajustado a derecho la intervenci&oacute;n que se le dio   al proceso al mencionado Fondo y a quien resulta ser su administrador   (integraci&oacute;n de Litis ordenada a fs. 139), a los efectos de que asumiera   la representaci&oacute;n procesal en la causa y consecuentemente se haga cargo   de las obligaciones que se impongan en el marco del reclamo efectuado   contra la Aseguradora que ha sido liquidada.</p>
                                                <p> * CONCLUSION: Por lo expuesto, corresponde admitir la demanda   interpuesta por el Sr. J. A. P. contra INTERACCION A.R.T S.A. y contra   SUPERINTENDENCIA DE SEGUROS DE LA NACION (en su calidad del   administrador legal del Fondo de Reserva), por la suma hist&oacute;rica de   PESOS CIENTO SESENTA Y NUEVE MIL SEISCIENTOS CINCO CON NOVENTA Y CUATRO   CENTAVOS ($ 169.605,94) en concepto de prestaci&oacute;n dineraria art. 14 ap. 2   inc. a) de la Ley N&ordm; 24.557, con m&aacute;s los intereses legales, por   Incapacidad Permanente, Parcial y Definitiva del 21,35% de la t.o. por   Cervicalgia con limitaci&oacute;n de los movimientos con manifestaciones   cl&iacute;nicas y lesi&oacute;n radicular C7-C8, ya considerados los factores de   ponderaci&oacute;n.</p>
                                                <p> ASI VOTO.</p>
                                                <p> Los Dres. ELIANA LIS ESTEBAN y CESAR AUGUSTO RUMBO dijeron que por sus   fundamentos adhieren al voto que antecede del Dr. DIEGO F. CISILOTTO   BARNES.</p>
                                                <p> A LA TERCERA CUESTI&Oacute;N:</p>
                                                <p> Costas del proceso:&nbsp;</p>
                                                <p> Por lo que prospera la demanda y teniendo presente el principio   chiovendano de la derrota, y de conformidad a lo previsto en los arts.   31 del C.P.L. y arts. 35 y 36 del C.P.C. &ndash;de aplicaci&oacute;n supletoria en el   proceso laboral en virtud de lo dispuesto por el art. 108 del CPL- las   costas se imponen a la demandada INTERACCION A.R.T. S.A. vencida en   autos y a la Superintendencia de Seguros de la Naci&oacute;n (en su calidad del   administrador legal del Fondo de Reserva).</p>
                                                <p> Ajustado a estas pautas deber&aacute; practicarse liquidaci&oacute;n de honorarios y gastos caus&iacute;dicos por Secretar&iacute;a del Tribunal.</p>
                                                <p> ASI VOTO.</p>
                                                <p> Los Dres. ELIANA LIS ESTEBAN y CESAR AUGUSTO RUMBO dijeron que por sus   fundamentos adhieren al voto que antecede del Dr. DIEGO F. CISILOTTO   BARNES.</p>
                                                <p> Con lo que se dio por terminado el acto, pas&aacute;ndose a dictar la sentencia que a continuaci&oacute;n se inserta.</p>
                                                <p> MENDOZA, 2 de julio de 2018.</p>
                                                <p> Y VISTOS: El acuerdo arribado, el Tribunal R E S U E L V E:</p>
                                                <p> I.- HACER LUGAR a la demanda y reconocer que el Sr. J. A. P., como   consecuencia del accidente de trabajo &ldquo;in itinere&rdquo; protagonizado el d&iacute;a   30/2010/2011, adquiere una Incapacidad Permanente, Parcial y Definitiva   del 21,35 % por padecer Cervicalgia con limitaci&oacute;n de los movimientos   con manifestaciones cl&iacute;nicas y lesi&oacute;n radicular C7-C8.</p>
                                                <p> II.- En consecuencia se condena a INTERACCION A.R.T. S.A. y a la   SUPERINTENDENCIA DE SEGUROS DE LA NACION (en su calidad del   administrador legal del Fondo de Reserva), a pagar al actor J. A. P. la   suma hist&oacute;rica de PESOS CIENTO SESENTA Y NUEVE MIL SEISCIENTOS CINCO CON   NOVENTA Y CUATRO CENTAVOS ($ 169.605,94), en concepto de prestaci&oacute;n   dineraria art. 14 ap. 2 inc. a) de la Ley N&ordm; 24.557, con m&aacute;s los   intereses legales, en el plazo de CINCO d&iacute;as de quedar firme la   liquidaci&oacute;n a practicarse conforme lo resuelto en la Segunda Cuesti&oacute;n.</p>
                                                <p> III.- Costas, conforme a lo resuelto en la TERCERA CUESTION.</p>
                                                <p> IV.- Diferir la regulaci&oacute;n de honorarios y determinaci&oacute;n de los gastos   caus&iacute;dicos para la oportunidad de practicarse la liquidaci&oacute;n respectiva   por Secretar&iacute;a del Tribunal, conforme a las pautas establecidas en la   Segunda y Tercera Cuesti&oacute;n.</p>
                                                <p> V.- Notif&iacute;quese a la Delegaci&oacute;n de la SRT en Mendoza la presente   resoluci&oacute;n a los fines de su debido registro y dem&aacute;s competencias que   por ley le corresponde (art. 2.4 g) del Anexo I, del Decreto N&ordm;   1556/2009. CSJN &ldquo;Trejo&rdquo;), y a la empleadora del actor AUTOTRANSPORTES EL   TRAPICHE S.R.L. a los efectos de su toma de raz&oacute;n e incorporaci&oacute;n a su   legajo.</p>
                                                <p> VI.- En atenci&oacute;n a la existencia, en este mismo Tribunal, de los Autos   N&ordm; 156.162 &ldquo;P. J. A. C/PROVINCIA ART SA P/ENFERMEDAD ACCIDENTE&rdquo;, como   surge del informe de fs 179, incorp&oacute;rese en los mismos copia de la   presente sentencia.</p>
                                                <p> REGISTRESE, NOTIFIQUESE Y CUMPLASE.</p>
                                                <p> Eliana Lis Esteban Olivares - Cesar A. Rumbo Peregrina - Diego F. Cisilotto Barnes</p></td>
                                            </tr>
                                          </tbody>
                                        </table>
                                    </div></td>
                                  </tr>
                                  <tr>
                                    <td height="20"></td>
                                  </tr>
                                </tbody>
                              </table>
                  </div></td>
                </tr>
                <tr>
                  <td height="10"></td>
                </tr>
              </tbody>
            </table></td>
          </tr>
        </tbody>
      </table></td>
    </tr>
  </tbody>
</table>

</body>
</html>
