<?php session_start();?>
<?php


$libre = $_GET['libre'];
//echo "<br>libre: ".$libre."<br>";
$materia = $_GET['h_mat_elegida'];
// echo "<br>materia: ".$materia."<br>";
$thesauro = $_GET['tesauro'];
// echo "<br>thesauro: ".$thesauro."<br>";
$circ = $_GET['circ'];
// echo "<br>circ: ".$circ."<br>";
$tribunal = $_GET['tribunal'];
// echo "<br>tribunal: ".$tribunal."<br>";
$numero = $_GET['numero'];
// echo "<br>numero: ".$numero."<br>";
$caratula = $_GET['caratula'];
// echo "<br>caratula: ".$caratula."<br>";
$preopinante = $_GET['preopinante'];
// echo "<br>preopinante: ".$preopinante."<br>";
$select_fecha = $_GET['select_fecha'];
 //echo "<br>select_fecha: ".$select_fecha."<br>";
  
 
 $h_CotaTemporal = $_GET['select_fecha'];
 //echo "<br>h_CotaTemporal: ".$h_CotaTemporal."<br>";
 
$fecha01 = $_GET['fecha01'];
 //echo "<br>fecha01: ".$fecha01."<br>";
$fecha02 = $_GET['fecha02'];
 //echo "<br>fecha02: ".$fecha02."<br>";
 //exit;
$libro = $_GET['libro'];
// echo "<br>libro: ".$libro."<br>";
$libronumero = $_GET['libronumero'];
// echo "<br>libro_numero: ".$libro_numero."<br>";
// exit;
$fojas = $_GET['fojas'];
// echo "<br>fojas: ".$fojas."<br>";
$fuero = $_GET['h_materia'];
//echo "<br>fuero: ".$fuero."<br>";
//exit;
/*$h_normas = $_GET['h_nombrenorma'];
echo "<br>h_normas: ".$h_normas."<br>";*/
if($h_nombrenorma != ""){
   $_SESSION['h_nombrenorma'] = $h_nombrenorma;
   $h_normas = $h_nombrenorma;
}
else{
   $h_normas = $_GET['h_nombrenorma'];
   //echo "<br>h_normas: ".$h_normas."<br>";
}

/*$h_normas2 = $_GET['h_normas'];
echo "<br>h_normas2: ".$h_normas2."<br>";
$normas = $_GET['normas'];
echo "<br>normas: ".$normas."<br>";
*/
$ley_numero = $_GET['ley_numero'];
// echo "<br>ley_numero: ".$ley_numero."<br>";
$articulo = $_GET['articulo'];
// echo "<br>articulo: ".$articulo."<br>";
//exit;
?>

<?php
/*
$libre = $HTTP_POST_VARS['libre'];
//echo "<br>libre: ".$libre."<br>";
$materia = $HTTP_POST_VARS['h_mat_elegida'];
// echo "<br>materia: ".$materia."<br>";
$thesauro = $HTTP_POST_VARS['tesauro'];
// echo "<br>thesauro: ".$thesauro."<br>";
$circ = $HTTP_POST_VARS['circ'];
// echo "<br>circ: ".$circ."<br>";
$tribunal = $HTTP_POST_VARS['tribunal'];
// echo "<br>tribunal: ".$tribunal."<br>";
$numero = $HTTP_POST_VARS['numero'];
// echo "<br>numero: ".$numero."<br>";
$caratula = $HTTP_POST_VARS['caratula'];
// echo "<br>caratula: ".$caratula."<br>";
$preopinante = $HTTP_POST_VARS['preopinante'];
// echo "<br>preopinante: ".$preopinante."<br>";
$select_fecha = $HTTP_POST_VARS['select_fecha'];
// echo "<br>select_fecha: ".$select_fecha."<br>";
$fecha01 = $HTTP_POST_VARS['fecha01'];
// echo "<br>fecha01: ".$fecha01."<br>";
$fecha02 = $HTTP_POST_VARS['fecha02'];
// echo "<br>fecha02: ".$fecha02."<br>";
// exit;
$libro = $HTTP_POST_VARS['libro'];
// echo "<br>libro: ".$libro."<br>";
$libro_numero = $HTTP_POST_VARS['libronumero'];
// echo "<br>libro_numero: ".$libro_numero."<br>";
$fojas = $HTTP_POST_VARS['fojas'];
// echo "<br>fojas: ".$fojas."<br>";
$fuero = $HTTP_POST_VARS['h_materia'];
//echo "<br>fuero: ".$fuero."<br>";
//exit;
$h_normas = $HTTP_POST_VARS['h_nombrenorma'];
// echo "<br>h_normas: ".$h_normas."<br>";
$ley_numero = $HTTP_POST_VARS['ley_numero'];
// echo "<br>ley_numero: ".$ley_numero."<br>";
$articulo = $HTTP_POST_VARS['articulo'];
// echo "<br>articulo: ".$articulo."<br>";
//exit;
*/
$frase = $libre;
$base = $fuero."_";
sql_tesauro($tesauro, $base, $sql_tesauro);
sql_libre($frase, $base, $sql_libre);
sql_materia($materia, $base, $sql_materia);
sql_numero($numero, $base, $sql_numero);
sql_caratula($caratula, $base, $sql_caratula);
sql_preopinante($preopinante, $base, $sql_preopinante);
sql_fecha($fecha01, $fecha02, $base, $sql_fecha, $select_fecha);
sql_ubicacion($libro, $libronumero, $fojas, $base, $sql_ubicacion);
sql_normativa($h_normas, $ley_numero, $articulo, $base, $sql_normativa);
sql_final($base, $sql_tesauro, $sql_libre, $sql_materia, $sql_numero, $sql_caratula, $sql_preopinante, $sql_fecha, $sql_ubicacion, $sql_normativa, $sql_final);

//---------------------------------------------------------------------------------------------------
//Función: Crear sql_tesauro a partir de las palabras pasadas para búsqueda, haciendo primero un vector //---------------------------------------------------------------------------------------------------
function sql_tesauro($tesauro, $base, &$sql_tesauro)
{ $tesauro = trim($tesauro);
  eregi_replace("  ", " ", $tesauro); //saca los posibles espacios en blanco demás intermedios
  //echo "<br>".$cant_elem_tesauro."<br>";

  if($tesauro != ""){
  	$sql_tesauro = "(".$base."sumarios.thesauro LIKE '%".$tesauro."%' OR ".$base."sumarios.voces LIKE '%".$tesauro."%')";  	 
  }
  
  if($tesauro==""){$sql_tesauro = "";}
//  echo "<br>sql_tesauro: ".$sql_tesauro."<br>";
//  exit;
  return $sql_tesauro;
}

//---------------------------------------------------------------------------------------------------
//Función: Crear vector con las palabras ingresadas. Búsqueda libre //---------------------------------------------------------------------------------------------------
function sql_libre($frase, $base, &$sql_libre)
{ 
  $frase = trim($frase);
  do
  {
    $frase = eregi_replace("  ", " ", $frase); //saca los posibles espacios en blanco demás intermedios
  }while (eregi("  ", $frase));

  $espacio = " ";
  $vector = split($espacio, $frase);
  $cant_elem = count($vector);
  
  if($frase != "")
  {
    if($cant_elem > 1)
	{
	  $i=0;
	  while($i < $cant_elem -1)
	  {
	    $sql_libre.= "(sc_sumarios.texto LIKE '%".$vector[$i]."%' OR sc_sumarios.thesauro LIKE '%".$vector[$i]."%' OR sc_sumarios.voces LIKE '%".$vector[$i]."%') AND ";
		/*
    	$sql_libre_01.= $base."sumarios.texto LIKE '%".$vector[$i]."%' OR ";
		$sql_libre_02.= $base."sumarios.thesauro LIKE '%".$vector[$i]."%' OR ";
		$sql_libre_03.= $base."sumarios.voces LIKE '%".$vector[$i]."%' OR ";
		*/
		$i++;
	  }//end while($i < $cant_elem -1)
	  
	  $sql_libre.= "(sc_sumarios.texto LIKE '%".$vector[$i]."%' OR sc_sumarios.thesauro LIKE '%".$vector[$i]."%' OR sc_sumarios.voces LIKE '%".$vector[$i]."%')";
	  
	  /*
	  $sql_libre_01.= $base."sumarios.texto LIKE '%".$vector[$i]."%'";
	  $sql_libre_02.= $base."sumarios.thesauro LIKE '%".$vector[$i]."%'";
	  $sql_libre_03.= $base."sumarios.voces LIKE '%".$vector[$i]."%'";
	  */
	}//end if($cant_elem > 1)
	//$sql_libre = "((".$sql_libre_01.") OR ".$sql_libre_02." OR ".$sql_libre_03.")";
  }//end if($frase != "")
  
  if($cant_elem ==1)
  {
    $sql_libre.= "(sc_sumarios.texto LIKE '%".$vector[0]."%' OR sc_sumarios.thesauro LIKE '%".$vector[0]."%' OR sc_sumarios.voces LIKE '%".$vector[0]."%')";
	/*
     $sql_libre_01 = $base."sumarios.texto LIKE '%".$vector[0]."%'";
	 $sql_libre_02 = $base."sumarios.thesauro LIKE '%".$vector[0]."%'";
	 $sql_libre_03 = $base."sumarios.voces LIKE '%".$vector[0]."%'";
  	 $sql_libre = "(".$sql_libre_01." OR ".$sql_libre_02." OR ".$sql_libre_03.")"; 
	 */
  }//end if($cant_elem ==1)
  
  if($frase==""){$sql_libre = "";}
//echo "<br>sql_libre_01:".$sql_libre_01."<br>";  
//echo "<br>sql_libre_02:".$sql_libre_02."<br>";
//echo "<br>sql_libre: ".$sql_libre."<br>";

//  exit;
  return $sql_libre;
}// end function

//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por materia //--------------------------------------------------------------------------------------------------- 
function sql_materia($materia, $base, &$sql_materia)
{ //echo $materia."<br>";
  if ($materia != "Seleccionar")
  {
  	$sql_materia= "(".$base."sumarios.materia LIKE '".$materia."')";
	//echo $sql_materia."<br>";
  }//endif
  
  if ($materia == "Seleccionar"){$sql_materia= "";}//endif
  if ($materia == ""){$sql_materia= "";}//endif
  if ($materia == "0"){$sql_materia= "";}//endif
//echo "<br>sql_materia: ".$sql_materia."<br>";
//exit;
//echo $sql_materia."hola<br>";
  return $sql_materia;
}//end function

//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por número
//--------------------------------------------------------------------------------------------------- 
function sql_numero($numero, $base, &$sql_numero)
{
  if ($numero == ""){$sql_numero ="";}
  if ($numero != ""){$sql_numero = "(".$base."fallos.expediente LIKE '".$numero."')";}
  //echo "<br>sql_numero: ".$sql_numero."<br>";
  return $sql_numero;
}//end function


//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por Caratula
//---------------------------------------------------------------------------------------------------
function sql_caratula($caratula, $base, &$sql_caratula)
{
   if($caratula != "")
   {
      $caratula = trim($caratula);
      do
 	  {$caratula = eregi_replace("  ", " ", $caratula); //saca los espacios blancos intermedios
      }while (eregi("  ", $caratula));
	  $espacio = " ";
      $vector_caratula = split($espacio, $caratula);
      $cant_elem_caratula = count ($vector_caratula);
	  
	  if($cant_elem_caratula > 1)
	  $i =0;
      {//echo "<br>vector 1 ".$vector_caratula[1]."<br>";
	    while ($i< $cant_elem_caratula -1)
	    {
		  $sql_actor.= $base."fallos.actor LIKE '%".$vector_caratula[$i]."%' AND ";
		  $sql_demandado.= $base."fallos.demandado LIKE '%".$vector_caratula[$i]."%' AND ";
		  $sql_objeto.= $base."fallos.objeto LIKE '%".$vector_caratula[$i]."%' AND ";
          $i++;
        }//end while
	    $sql_actor.= $base."fallos.actor LIKE '%".$vector_caratula[$i]."%'";	  
	    $sql_demandado.= $base."fallos.demandado LIKE '%".$vector_caratula[$i]."%'";
        $sql_objeto.= $base."fallos.objeto LIKE '%".$vector_caratula[$i]."%'";
      }//end if($cant_elem_caratula > 1)
      
	  if($cant_elem_caratula ==1)
	  { 
	    $sql_actor = $base."fallos.actor LIKE '%".$vector_caratula[0]."%'";
		$sql_demandado = $base."fallos.demandado LIKE '%".$vector_caratula[0]."%'";
        $sql_objeto = $base."fallos.objeto LIKE '%".$vector_caratula[0]."%'";
      }//end if($cant_elem_caratula ==1)	
  //}//end if	  
     $sql_caratula = "((".$sql_actor.") OR (".$sql_demandado.") OR (".$sql_objeto."))";
   }//end if($caratula != "")
   if ($caratula == ""){$sql_caratula = "";}
   //echo"<br>sql_actor: ".$sql_actor."<br>";
//   echo"<br>sql_demandado: ".$sql_demandado."<br>";
//   echo"<br>sql_objeto: ".$sql_objeto."<br>";
   
   //echo "<br>sql_caratula: ".$sql_caratula."<br>";
   return $sql_caratula;
   exit;
}//end function


//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por preopinante
//---------------------------------------------------------------------------------------------------
function sql_preopinante($preopinante, $base, &$sql_preopinante)
{
  if ($preopinante == ""){$sql_preopinante = "";}
  if ($preopinante != "")
  {
    $sql_preopinante = "(".$base."fallos.magistrados LIKE '".$preopinante."%')";
  }//end if
  //echo"<br>preopinante: ".$sql_preopinante."<br>";
  return $sql_preopinante;
}//end function


//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por acotación temporal //--------------------------------------------------------------------------------------------------- 
function sql_fecha(&$fecha01, &$fecha02, $base, &$sql_fecha, $select_fecha)
{
  if($fecha01 != "")
  {
    $vector_fecha01 = split("/", $fecha01);
	$dia01 = $vector_fecha01[0];
	$mes01 = $vector_fecha01[1];
	$ano01 = $vector_fecha01[2];
	$fecha01 = $ano01.$mes01.$dia01;	
  }//end if($fecha01 != "")
  
  if($fecha02 != "")
  {
    $vector_fecha02 = split("/", $fecha02);
	$dia02 = $vector_fecha02[0];
	$mes02 = $vector_fecha02[1];
	$ano02 = $vector_fecha02[2];
	$fecha02 = $ano02.$mes02.$dia02; 
  }//end if($fecha02 != "")
  
  switch($select_fecha)
  {
    case "0"://seleccionar
      $sql_fecha = "";   	  
	break;
	case "1"://igual
      $sql_fecha = "(".$base."fallos.fecha = '".$fecha01."')";    
	break;
	case "2"://entre
	  $sql_fecha = "(".$base."fallos.fecha >= '".$fecha01."' AND ".$base."fallos.fecha <= '".$fecha02."')"; // ejemplo  ((fecha >= '20000204') and (fecha <= '20050825')) 
	 break;
	 case "3"://anterior a
	   $sql_fecha = "(".$base."fallos.fecha < '".$fecha01."')";//select * from sc_fallos WHERE fecha <= '19500825'     
	 break;
	 case "4"://posterior a
       $sql_fecha = "(".$base."fallos.fecha > '".$fecha01."')";//select * from sc_fallos WHERE fecha >= '20040101'	
     break;	
  }//end switch
  //echo "<br>sql_fecha: ".$sql_fecha."<br>";
//  exit;
  return $sql_fecha;     
}//end function

//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por ubicación //--------------------------------------------------------------------------------------------------- 
function sql_ubicacion($libro, $libronumero, $fojas, $base, &$sql_ubicacion)
{
/*
echo "libro:: ".$libro."<br>";
echo "libronumero:: ".$libronumero."<br>";
echo "fojas:: ".$fojas."<br>";
echo "base:: ".$base."<br>";
echo "sql_ubicacion:: ".$sql_ubicacion."<br>";
*/
if($libronumero == 0 OR $libronumero == ""){$libronumero = "%";}
if($libronumero != 0 OR $libronumero != ""){$libronumero.= "'";}
if($fojas == 0 OR $fojas == ""){$fojas = "";}
if($fojas != 0 AND $fojas !=""){$fojas = " AND ".$base."fallos.fojas LIKE '".$fojas."'";}

$libronumero.= $fojas;
//echo "<br>libronumero: ".$libronumero."<br>";
//exit;

switch($libro)
  {
    case "00":
	  $sql_ubicacion = "";
	break;
	
	case "LA":
	  $sql_ubicacion = "(".$base."fallos.libro LIKE 'A".$libronumero.")";
	break;
	
	case "LS":
	  $sql_ubicacion = "(".$base."fallos.libro LIKE 'S".$libronumero.")";
	break;
  }//end switch 
  
//  echo "<br>sql_ubicacion: ".$sql_ubicacion."<br>";
//  exit;
  return $sql_ubicacion;
}//end function

//---------------------------------------------------------------------------------------------------
//Función: Busqueda por Normativa
//--------------------------------------------------------------------------------------------------- 
function sql_normativa($h_normas, $ley_numero, $articulo, $base, &$sql_normativa)
{
  /*
  echo"<br>---------------------------------------------<br>";
  echo "<br>h_normas: ".$h_normas."<br>";
  echo "<br>h_nombrenorma: ".$h_nombrenorma."<br>";
  echo "<br>ley_numero: ".$ley_numero."<br>";
  echo "<br>articulo: ".$articulo."<br>";
  */
  
  if($h_normas!=""){
     $_SESSION['h_normas'] = $h_normas;
  }else{
     //$_SESSION['h_normas'] = $h_normas;
  }
  
 // echo "<br>h_normas: ".$h_normas."<br>";
  
  
  if($h_normas == "" OR $h_normas =="Seleccionar"){$sql_normativa = "";}//end if(h_normas == "" OR h_normas =="Seleccionar")
  if($h_normas !="" AND $h_normas !="Seleccionar")
  {  if($ley_numero=="" OR $ley_numero == 0){$ley_numero = "";}
	 if($ley_numero!="" AND $ley_numero != 0){$ley_numero = " AND ".$base."referencias.numero LIKE '".$ley_numero."'";}
	 //echo "<br>ley numero: ".$ley_numero."<br>";
	
	 if($articulo =="" OR $articulo == 0){$articulo = "";}	
     if($articulo !="" AND $articulo !=0){$articulo = " AND ".$base."referencias.articulo LIKE '".$articulo."'";}		
     $LeyYNumero = $ley_numero.$articulo;
	 //echo "<br>LeyYNumero: ".$LeyYNumero."<br>";
	 
     $sql_normativa = "(".$base."referencias.descripcion LIKE '".$h_normas."'".$LeyYNumero.")";
     //echo "<br>sql_normativa: ".$sql_normativa."<br>";
     //exit;
  }//end else

//  echo "<br>sql_normativa: ".$sql_normativa."<br>";
//exit;
 return $sql_normativa;
}//end function

//---------------------------------------------------------------------------------------------------
//Función: Forma el SQL final
//--------------------------------------------------------------------------------------------------- 
function sql_final($base, $sql_tesauro, $sql_libre, $sql_materia, $sql_numero, $sql_caratula, $sql_preopinante, $sql_fecha, $sql_ubicacion, $sql_normativa, &$sql_final)
{// echo "<br>sql_normativa: ".$sql_normativa."<br>";
//exit;
  $sql_final = "";
  if($sql_tesauro != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_tesauro;}
  if($sql_tesauro != "" AND $sql_final == ""){$sql_final.= $sql_tesauro;}
  
  if($sql_libre != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_libre;}
  if($sql_libre != "" AND $sql_final == ""){$sql_final.= $sql_libre;}
  
  if($sql_materia != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_materia;}
  if($sql_materia != "" AND $sql_final == ""){$sql_final.= $sql_materia;}
   
  if($sql_numero != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_numero;}
  if($sql_numero != "" AND $sql_final == ""){$sql_final.= $sql_numero;}
 
  if($sql_caratula != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_caratula;}
  if($sql_caratula != "" AND $sql_final == ""){$sql_final.= $sql_caratula;}
  
  if($sql_preopinante != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_preopinante;}
  if($sql_preopinante != "" AND $sql_final == ""){$sql_final.= $sql_preopinante;}
  
  if($sql_fecha != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_fecha;}
  if($sql_fecha != "" AND $sql_final == ""){$sql_final.= $sql_fecha;}
  
  if($sql_ubicacion != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_ubicacion;}
  if($sql_ubicacion != "" AND $sql_final == ""){$sql_final.= $sql_ubicacion;}
  
  if($sql_normativa != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_normativa;}
  if($sql_normativa != "" AND $sql_final == ""){$sql_final.= $sql_normativa;}
  
  if($sql_normativa==""){$sql_final = "(".$base."fallos.fallo = ".$base."sumarios.fallo AND ".$sql_final.") ORDER BY ".$base."fallos.fecha";}
  
  if($sql_normativa!=""){$sql_final = "(".$base."fallos.fallo = ".$base."sumarios.fallo AND ".$base."sumarios.sumario = ".$base."referencias.sumario AND ".$sql_final.") ORDER BY ".$base."fallos.fecha";}  
  //echo "<br>sql_final: ".$sql_final."<br><br><br>";
//exit;

  return $sql_final;
}//end function


?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<!--
<form name="form1" method="post" action="prueba05.php">
  <input type="text" name="h_sql_final" value="<? echo $sql_final;?>" onChange="submit">
</form>
-->
</body>
</html>
