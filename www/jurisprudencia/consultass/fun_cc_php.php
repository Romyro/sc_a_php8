<?php session_start();?>
<?php
//echo"Funciones";
$libre = $_GET['libre'];
$materia = $_GET['materia'];
$thesauro = $_GET['tesauro'];
$circ = $_GET['circ'];
//echo "<br>circ: ".$circ."<br>";
//exit;
$tribunal = $_GET['tribunal'];
//echo "<br>tribunal: ".$tribunal."<br>";
//exit;
$h_circunscripcion= $_GET['h_circunscripcion'];
//echo "<br>h_circunscripcion: ".$h_circunscripcion."<br>";
$h_tribunal= $_GET['h_tribunal'];
//echo "<br>h_tribunal: ".$h_tribunal."<br>";
//exit;

$numero = $_GET['numero'];
$caratula = $_GET['caratula'];
$preopinante = $_GET['preopinante'];
$select_fecha = $_GET['select_fecha'];
$fecha01 = $_GET['fecha01'];
$fecha02 = $_GET['fecha02'];
$libronumero = $_GET['libronumero'];
// echo "<br>libro_numero: ".$libro_numero."<br>";
// exit;
$fojas = $_GET['fojas'];
// echo "<br>fojas: ".$fojas."<br>";
$fuero = $_GET['h_materia'];
$h_normas = $_GET['h_nombrenorma'];
$h_nombrenorma = $_GET['h_nombrenorma'];
$ley_numero = $_GET['ley_numero'];
$articulo = $_GET['articulo'];

$frase = $libre;
$base = "cc_";
//echo "<br>base: ".$base."<br>";
/*
echo "thesauro: ".$thesauro."<br>";
echo "libre: ".$libre."<br>";
echo "fuero: ".$fuero."<br>";
echo "circ.: ".$circ."<br>";
echo "tribunal: ".$tribunal."<br>";
echo "numero: ".$numero."<br>";
echo "caratula: ".$caratula."<br>";
echo "preopinante: ".$preopinante."<br>";
echo "select_fecha: ".$select_fecha."<br>";
echo "fecha01: ".$fecha01."<br>";
echo "fecha02: ".$fecha02."<br>";
echo "h_normas: ".$h_normas."<br>";
echo "ley_numero: ".$ley_numero."<br>";
echo "articulo: ".$articulo."<br>";
echo "base: ".$base."<br>";
*/
//exit;


sql_tesauro($tesauro, $base, $sql_tesauro);
sql_libre($frase, $base, $sql_libre);
sql_tribunal($circ, $tribunal, $fuero, $sql_tribunal);
sql_numero($numero, $base, $sql_numero);
sql_caratula($caratula, $base, $sql_caratula);
sql_preopinante($preopinante, $base, $sql_preopinante);
sql_fecha($fecha01, $fecha02, $base, $sql_fecha, $select_fecha);
sql_ubicacion($libro, $libronumero, $fojas, $base, $sql_ubicacion);
sql_normativa($h_normas, $ley_numero, $articulo, $base, $sql_normativa);
sql_final($base, $sql_tesauro, $sql_libre, $sql_tribunal, $sql_numero, $sql_caratula, $sql_preopinante, $sql_fecha, $sql_ubicacion, $sql_normativa, $sql_final);

//---------------------------------------------------------------------------------------------------
//Función: Crear sql_tesauro a partir de las palabras pasadas para búsqueda, haciendo primero un vector //---------------------------------------------------------------------------------------------------
function sql_tesauro($tesauro, $base, &$sql_tesauro)
{ $tesauro = trim($tesauro);
  eregi_replace("  ", " ", $tesauro); //saca los posibles espacios en blanco demás intermedios
  $espacio = " ";
//  $vector_tesauro = split($espacio, $tesauro);
//  $cant_elem_tesauro = count($vector_tesauro);
//echo "<br>".$cant_elem_tesauro."<br>";

  if ($tesauro != ""){
  		$sql_tesauro = "(cc_sumarios.thesauro LIKE '%".$tesauro."%' OR cc_sumarios.voces LIKE '%".$tesauro."%')";
  }
  
  if($tesauro==""){$sql_tesauro = "";}
  //echo "<br>sql_tesauro: ".$sql_tesauro."<br>";
//  exit;
  return $sql_tesauro;
}//end function sql_tesauro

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
	    $sql_libre.= "(cc_sumarios.texto LIKE '%".$vector[$i]."%' OR cc_sumarios.thesauro LIKE '%".$vector[$i]."%' OR cc_sumarios.voces LIKE '%".$vector[$i]."%') AND ";
		/*
    	$sql_libre_01.= $base."sumarios.texto LIKE '%".$vector[$i]."%' OR ";
		$sql_libre_02.= $base."sumarios.thesauro LIKE '%".$vector[$i]."%' OR ";	
		$sql_libre_03.= $base."sumarios.voces LIKE '%".$vector[$i]."%' OR ";	
		*/
		$i++;
	  }//end while($i < $cant_elem -1)
	  
	  $sql_libre.= "(cc_sumarios.texto LIKE '%".$vector[$i]."%' OR cc_sumarios.thesauro LIKE '%".$vector[$i]."%' OR cc_sumarios.voces LIKE '%".$vector[$i]."%')";
	  /*
	  $sql_libre_01.= $base."sumarios.texto LIKE '%".$vector[$i]."%'";
	  $sql_libre_02.= $base."sumarios.thesauro LIKE '%".$vector[$i]."%'";
	  $sql_libre_03.= $base."sumarios.voces LIKE '%".$vector[$i]."%'";
	  */
	}//end if($cant_elem > 1)
	//$sql_libre = "(".$sql_libre_01." OR ".$sql_libre_02." OR ".$sql_libre_03.")";
  }//end if($frase != "")
  
  if($cant_elem ==1)
  {
    $sql_libre.= "(cc_sumarios.texto LIKE '%".$vector[0]."%' OR cc_sumarios.thesauro LIKE '%".$vector[0]."%' OR cc_sumarios.voces LIKE '%".$vector[0]."%')";
	/*
    $sql_libre_01 = $base."sumarios.texto LIKE '%".$vector[0]."%'";
	$sql_libre_02 = $base."sumarios.thesauro LIKE '%".$vector[0]."%'";
	$sql_libre_03 = $base."sumarios.voces LIKE '%".$vector[0]."%'";
	$sql_libre = "(".$sql_libre_01." OR ".$sql_libre_02." OR ".$sql_libre_03.")";	
	*/
  }//end if($cant_elem ==1)
  if($frase==""){$sql_libre = "";}
  //echo "<br>sql_libre: ".$sql_libre."<br>";
//  exit;
  return $sql_libre;
}// end function

//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por Circunscripción y Tribunal //---------------------------------------------------------------------------------------------------

function sql_tribunal($circ, $tribunal, $fuero, &$sql_tribunal)
{
//echo "<br>fuero: ".$fuero."<br>";
  switch ($fuero)
  {
    case "cc": $f="CC"; // Cámaras Civiles
    break;
    case "cp": $f="CR"; // Cámaras Penales
    break;
    case "cl": $f="CT"; // Cámaras Laborales
    break;  
    case "jco": $f="CO"; // Jdos. Correccionales
    break;
    case "cm": $f="CM"; // Cámara Penal de Menores
  }//end switch  

if($circ == "" OR $circ =="0" OR $circ == 0)
{//$sql_tribunal = "";
   $sql_tribunal = "cc_fallos.instancia LIKE '".$f."%'";

}
else {  
  switch ($fuero)
  {
    case "cc": $f="CC"; // Cámaras Civiles
    break;
    case "cp": $f="CR"; // Cámaras Penales
    break;
    case "cl": $f="CT"; // Cámaras Laborales
    break;  
    case "jco": $f="CO"; // Jdos. Correccionales
    break;
    case "cm": $f="CM"; // Cámara Penal de Menores
  }//end switch
  
  switch($tribunal)
  { 
    case "00": $tribunal = $f."%";
	break;
    case "Seleccionar": $tribunal = $f."%";
	break;
	case "Primera Cámara en lo Civil": $tribunal = $f."1";
	break;
	case "Segunda Cámara en lo Civil": $tribunal = $f."2";
	break;
	case "Tercera Cámara en lo Civil": $tribunal = $f."3";
	break;
	case "Cuarta Cámara en lo Civil": $tribunal = $f."4";
	break;
	case "Quinta Cámara en lo Civil": $tribunal = $f."5";
	break;
	case "Primera Cámara del Crimen": $tribunal = $f."1";
	break;
	case "Segunda Cámara del Crimen": $tribunal = $f."2";
	break;
	case "Tercera Cámara del Crimen": $tribunal = $f."3";
	break;
	case "Cuarta Cámara del Crimen": $tribunal = $f."4";
	break;
	case "Quinta Cámara del Crimen": $tribunal = $f."5";
	break;
	case "Sexta Cámara del Crimen": $tribunal = $f."6";
	break;
	case "Séptima Cámara del Crimen": $tribunal = $f."7";
	break;
	case "Primera Cámara del Trabajo": $tribunal = $f."1";
	break;
	case "Segunda Cámara del Trabajo": $tribunal = $f."2";
	break;
	case "Tercera Cámara del Trabajo": $tribunal = $f."3";
	break;
	case "Cuarta Cámara del Trabajo": $tribunal = $f."4";
	break;
	case "Quinta Cámara del Trabajo": $tribunal = $f."5";
	break;
	case "Sexta Cámara del Trabajo": $tribunal = $f."6";
	break;
	case "Primer Juzgado Correccional": $tribunal =$f."1";
	break;
	case "Segundo Juzgado Correccional": $tribunal = $f."2";
	break;
	case "Tercer Juzgado Correccional": $tribunal =$f."3";
	break;
	case "Cuarto Juzgado Correccional": $tribunal =$f."4";
	break;
	case "Quinto Juzgado Correccional": $tribunal = $f."5";
	break;
	case "Sexto Juzgado Correccional": $tribunal = $f."6";
	break;
  }//end switch
  $sql_tribunal = "cc_fallos.instancia LIKE '".$tribunal."' AND cc_fallos.circunscripcion LIKE '".$circ."'";
}//end else
  //echo "tribunal: ".$sql_tribunal."<br>";
//  exit;
  return $sql_tribunal;
  
}//end function

//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por número
//--------------------------------------------------------------------------------------------------- 
function sql_numero($numero, $base, &$sql_numero)
{
  if ($numero == ""){$sql_numero ="";}
  if ($numero != ""){$sql_numero = "(cc_fallos.expediente LIKE '".$numero."')";}
  //echo "<br>sql_numero: ".$sql_numero."<br>";
//  exit;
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
   //exit;
   return $sql_caratula;
   
}//end function


//---------------------------------------------------------------------------------------------------
//Función: Búsqueda por preopinante
//---------------------------------------------------------------------------------------------------
function sql_preopinante($preopinante, $base, &$sql_preopinante)
{
  if ($preopinante == ""){$sql_preopinante = "";}
  if ($preopinante != "")
  {
    $sql_preopinante = "(cc_fallos.magistrados LIKE '".$preopinante."%')";
  }//end if
  //echo"<br>preopinante: ".$sql_preopinante."<br>";
//  exit;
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
      $sql_fecha = "(cc_fallos.fecha = '".$fecha01."')";    
	break;
	case "2"://entre
	  $sql_fecha = "(cc_fallos.fecha >= '".$fecha01."' AND cc_fallos.fecha <= '".$fecha02."')"; // ejemplo  ((fecha >= '20000204') and (fecha <= '20050825')) 
	 break;
	 case "3"://anterior a
	   $sql_fecha = "(cc_fallos.fecha < '".$fecha01."')";//select * from sc_fallos WHERE fecha <= '19500825'     
	 break;
	 case "4"://posterior a
       $sql_fecha = "(cc_fallos.fecha > '".$fecha01."')";//select * from sc_fallos WHERE fecha >= '20040101'	
     break;	
  }//end switch
  //echo "<br>sql_fecha: ".$sql_fecha."<br>";
//exit;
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
  //echo "<br>h_normas: ".$h_normas."<br>";
  //echo "<br>ley_numero: ".$ley_numero."<br>";
  //echo "<br>articulo: ".$articulo."<br>";
  
  if($h_normas == "" OR $h_normas =="Seleccionar"){$sql_normativa = "";}//end if(h_normas == "" OR h_normas =="Seleccionar")
  if($h_normas !="" AND $h_normas !="Seleccionar")
  {  if($ley_numero=="" OR $ley_numero == 0){$ley_numero = "";}
	 if($ley_numero!="" AND $ley_numero != 0){$ley_numero = " AND cc_referencias.numero LIKE '".$ley_numero."'";}
	 //echo "<br>ley numero: ".$ley_numero."<br>";
	
	 if($articulo =="" OR $articulo == 0){$articulo = "";}	
     if($articulo !="" AND $articulo !=0){$articulo = " AND cc_referencias.articulo LIKE '".$articulo."'";}		
     $LeyYNumero = $ley_numero.$articulo;
	 //echo "<br>LeyYNumero: ".$LeyYNumero."<br>";
	 
     $sql_normativa = "(cc_referencias.descripcion LIKE '".$h_normas."'".$LeyYNumero.")";
     //echo "<br>sql_normativa: ".$sql_normativa."<br>";
     //exit;
  }//end else

  //echo "<br>sql_normativa: ".$sql_normativa."<br>";
  //exit;
 return $sql_normativa;
}//end function

//---------------------------------------------------------------------------------------------------
//Función: Forma el SQL final
//--------------------------------------------------------------------------------------------------- 
function sql_final($base, $sql_tesauro, $sql_libre, $sql_tribunal, $sql_numero, $sql_caratula, $sql_preopinante, $sql_fecha, $sql_ubicacion, $sql_normativa, &$sql_final)
{// echo "<br>sql_normativa: ".$sql_normativa."<br>";
//exit;
  $sql_final = "";
  if($sql_tesauro != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_tesauro;}
  if($sql_tesauro != "" AND $sql_final == ""){$sql_final.= $sql_tesauro;}
  
  if($sql_libre != "" AND $sql_final != ""){$sql_final.= " AND ".$sql_libre;}
  if($sql_libre != "" AND $sql_final == ""){$sql_final.= $sql_libre;}
  
  if($sql_tribunal!= "" AND $sql_final != ""){$sql_final.= " AND ".$sql_tribunal;}
  if($sql_tribunal!= "" AND $sql_final == ""){$sql_final.= $sql_tribunal;}
   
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
  
  if($sql_normativa==""){$sql_final = $base."fallos.fallo = cc_sumarios.fallo AND ".$sql_final." ORDER BY cc_fallos.fecha";}
  
//  if($sql_normativa!=""){$sql_final = "((cc_fallos.fallo = cc_sumarios.fallo) AND (cc_sumarios.sumario = cc_referencias.sumario) AND ".$sql_final.") ORDER BY cc_fallos.fecha";}  
  if($sql_normativa!=""){$sql_final = "(cc_fallos.fallo = cc_sumarios.fallo AND cc_sumarios.sumario = cc_referencias.sumario AND ".$sql_final.") ORDER BY cc_fallos.fecha";}
  
  //echo "<br>sql_final: ".$sql_final."<br><br><br>";
  //echo "<br>base: ".$base."<br>";
//  exit;
  

  return $sql_final;
}//end function

?>