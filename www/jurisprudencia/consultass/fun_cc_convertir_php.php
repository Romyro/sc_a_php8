<?php

function convertir_instancia(&$juzgado)
{
  switch($juzgado)
  {
   case "CC1": $juzgado = "Primera Cámara en lo Civil";
   break;
   case "CC2": $juzgado = "Segunda Cámara en lo Civil";
   break;
   case "CC3": $juzgado = "Tercera Cámara en lo Civil";
   break;
   case "CC4": $juzgado = "Cuarta Cámara en lo Civil";
   break;
   case "CC5": $juzgado = "Quinta Cámara en lo Civil";
   break;
   case "CR1": $juzgado = "Primera Cámara del Crimen";
   break;
   case "CR2": $juzgado = "Segunda Cámara del Crimen";
   break;
   case "CR3": $juzgado = "Tercera Cámara del Crimen";
   break;
   case "CR4": $juzgado = "Cuarta Cámara del Crimen";
   break;
   case "CR5": $juzgado = "Quinta Cámara del Crimen";
   break;
   case "CR6": $juzgado = "Sexta Cámara del Crimen";
   break;
   case "CR7": $juzgado = "Séptima Cámara del Crimen";
   break;
   case "CT1": $juzgado = "Primera Cámara del Trabajo";
   break;
   case "CT2": $juzgado = "Segunda Cámara del Trabajo";
   break;
   case "CT3": $juzgado = "Tercera Cámara del Trabajo";
   break;
   case "CT4": $juzgado = "Cuarta Cámara del Trabajo";
   break;
   case "CT5": $juzgado = "Quinta Cámara del Trabajo";
   break;
   case "CT6": $juzgado = "Sexta Cámara del Trabajo";
   break;
   case "CO1": $juzgado = "Primer Juzgado Correccional";
   break;
   case "CO2": $juzgado = "Segundo Juzgado Correccional";
   break;
   case "CO3": $juzgado = "Tercer Juzgado Correccional";
   break;
   case "CO4": $juzgado = "Cuarto Juzgdo Correccional";
   break;
   case "CO5": $juzgado = "Quinto Juzgado Correccional";
   break;
   case "CO6": $juzgado = "Sexto Juzgado Correccional";
   break;
   case "SC": $juzgado = "Suprema Corte de Justicia";
   break;
   case "CM1": $juzgado = "Tribunal Penal de Menores";
  }  
  echo strtoupper($juzgado);
  return $juzgado;
}//end function

function convertir_circ(&$circunsc)
{
  switch($circunsc)
  {
   case "1":
    $circunsc = "Primera Circunscripción Judicial";
   break;
   case "2":
    $circunsc = "Segunda Circunscripción Judicial";
   break;
   case "3":
    $circunsc = "Tercera Circunscripción Judicial";
   break;
   case "4";
    $circunsc = "Cuarta Circunscripción Judicial";
   break;
  }
  echo strtoupper($circunsc);
  return $circunsc;
}//end function

function convertir_fecha(&$fe)//$fe=fecha
{
  $vector_fe = split("-", $fe);
  $aa = $vector_fe[0];
  $mm = $vector_fe[1];
  $dd = $vector_fe[2];
  $fe = $dd."-".$mm."-".$aa;
  echo $fe;
  return $fe;
}//end function

function convertir_tipo(&$tipo_fallo)
{
  switch($tipo_fallo)
  {
    case "CP": $tipo_fallo = "Corte en Pleno";
	break;
	case "A": $tipo_fallo = "Auto";
	break;
	case "S": $tipo_fallo = "Sentencia";
	break;
	case "P": $tipo_fallo = "Plenario";
	break;	
  }//end switch
  $tipo_fallo = strtoupper($tipo_fallo);
  echo $tipo_fallo;
  return $tipo_fallo;
}//end function

?>




<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

</body>
</html>
