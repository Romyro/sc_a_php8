<?php session_start(); ?>
<?php

$libre = $GLOBALS['libre'];
//exit;
$select_fecha = $GLOBALS['select_fecha'];
$fecha01 = $GLOBALS['fecha01'];
$h_CotaTemporal = $GLOBALS['h_CotaTemporal']; 
$h_fecha01 = $GLOBALS['h_fecha01'];
$h_normas = $GLOBALS['h_nombrenorma'];
$ley_numero = $GLOBALS['ley_numero'];
$articulo = $GLOBALS['articulo'];

//echo "<br>libre: ".$libre."<br>";
//echo "<br>select_fecha: ".$select_fecha."<br>";
//echo "<br>fecha01: ".$fecha01."<br>";
//echo "<br>h_CotaTemporal: ".$h_CotaTemporal."<br>";
//echo "<br>h_fecha01: ".$h_fecha01."<br>";
//echo "<br>h_normas: ".$h_normas."<br>";
//echo "<br>ley_numero: ".$ley_numero."<br>";
//echo "<br>articulo: ".$articulo."<br>";

//exit;

//$libre = $HTTP_POST_VARS['libre'];
//SacarEspaciosBlancos($libre);

//exit;

if($libre!=""){
    SacarEspaciosBlancos($libre);
	Sql_Libre($libre, &$sc_sql_libre, &$cc_sql_libre);
}//if($libre!="")

if($fecha01!=""){
    Sql_Fecha($fecha01, $select_fecha, &$sc_sql_fecha, &$cc_sql_fecha);
}

Sql_Normativa($h_normas, $ley_numero, $articulo, &$sc_sql_normativa, &$cc_sql_normativa);

Sql_Final($sc_sql_libre, $sc_sql_fecha, $sc_sql_normativa, &$sc_sql_final, $cc_sql_libre, $cc_sql_fecha, $cc_sql_normativa, &$cc_sql_final);

//-------------------------------------
function SacarEspaciosBlancos(&$libre)
{ 
  $libre = trim($libre); //saca los espacios en blanco del inicio y del final de la palabra o frase
  
  while(eregi("  ", $libre))
  {  
    //echo"<br>libre: ".$libre."<br>";
    $libre = eregi_replace("  ", " ", $libre); //saca los posibles espacios en blanco demás intermedios
  }//end while(eregi($busqueda, $libre))
  //exit;
    
  //echo"<br>libre: ".$libre."<br>";
  return $libre;
}//end function SacarEspaciosBlancos(&$libre)



function Sql_Libre($libre, &$sc_sql_libre, &$cc_sql_libre)
{
  $vector_libre = split(" ", $libre);
  $cant_elem_libre = count($vector_libre);
  //echo "<br>cant_elem_libre: ".$cant_elem_libre."<br>";
  
  if($cant_elem_libre == 1)
  {
    $sc_sql_libre.= "(sc_sumarios.texto LIKE '%".$vector_libre[0]."%' OR sc_sumarios.thesauro LIKE '%".$vector_libre[0]."%' OR sc_sumarios.voces LIKE '%".$vector_libre[0]."%')";

	$cc_sql_libre.= "(cc_sumarios.texto LIKE '%".$vector_libre[0]."%' OR cc_sumarios.thesauro LIKE '%".$vector_libre[0]."%' OR cc_sumarios.voces LIKE '%".$vector_libre[0]."%')";

  }//end if($cant_elem_libre == 1)
 
  if($cant_elem_libre > 1)
  {
	  $i=0;
	  while($i < $cant_elem_libre -1)
	  {
	    $sc_sql_libre.= "(sc_sumarios.texto LIKE '%".$vector_libre[$i]."%' OR sc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR sc_sumarios.voces LIKE '%".$vector_libre[$i]."%') AND ";
		
		$cc_sql_libre.= "(cc_sumarios.texto LIKE '%".$vector_libre[$i]."%' OR cc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR cc_sumarios.voces LIKE '%".$vector_libre[$i]."%') AND ";
		
		$i++;
	  }//end while($i < $cant_elem -1)
	  
	  $sc_sql_libre.= "(sc_sumarios.texto LIKE '%".$vector_libre[$i]."%' OR sc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR sc_sumarios.voces LIKE '%".$vector_libre[$i]."%')";
	  
 	  $cc_sql_libre.= "(cc_sumarios.texto LIKE '%".$vector_libre[$i]."%' OR cc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR cc_sumarios.voces LIKE '%".$vector_libre[$i]."%')";
	  
	}//end if($cant_elem > 1)

  //echo"<br>sql_sc_libre:".$sc_sql_libre."<br>";
  //echo"<br>sql_cc_libre:".$cc_sql_libre."<br>";
 // exit;
  return; 
}//end function Sql_Libre

function Sql_Fecha($fecha01, $select_fecha, &$sc_sql_fecha, &$cc_sql_fecha)
{
  if($fecha01 != "")
  {
    $vector_fecha01 = split("/", $fecha01);
	$dia01 = $vector_fecha01[0];
	$mes01 = $vector_fecha01[1];
	$ano01 = $vector_fecha01[2];
	$fecha01 = $ano01.$mes01.$dia01;	
  }//end if($fecha01 != "")
  
  switch($select_fecha)
  {
    case "0"://seleccionar
      $sc_sql_fecha = "";   	  
	  $cc_sql_fecha = "";
	break;	
    case "1"://anterior a
	  $sc_sql_fecha = "(sc_fallos.fecha < '".$fecha01."')";
	  $cc_sql_fecha = "(cc_fallos.fecha < '".$fecha01."')";	       
	break;
	case "2"://posterior a
	  $sc_sql_fecha = "(sc_fallos.fecha > '".$fecha01."')";
	  $cc_sql_fecha = "(cc_fallos.fecha > '".$fecha01."')";      
    break;	
  }//end switch
  //echo "<br>sc_sql_fecha: ".$sc_sql_fecha."<br>";
  //echo "<br>cc_sql_fecha: ".$cc_sql_fecha."<br>";
//  exit;
  return;     
}//end Sql_Fecha


function Sql_Normativa($h_normas, $ley_numero, $articulo, &$sc_sql_normativa, &$cc_sql_normativa)
{
  //echo "<br>h_normas: ".$h_normas."<br>";
  //echo "<br>ley_numero: ".$ley_numero."<br>";
  //echo "<br>articulo: ".$articulo."<br>";
  
  if($h_normas == "" OR $h_normas =="Seleccionar"){$sql_normativa = "";}//end if(h_normas == "" OR h_normas =="Seleccionar")
  if($h_normas !="" AND $h_normas !="Seleccionar")
  {  if($ley_numero=="" OR $ley_numero == 0){$ley_numero = "";}
	 if($ley_numero!="" AND $ley_numero != 0){
	    $sc_ley_numero = " AND sc_referencias.numero LIKE '".$ley_numero."'";
		$cc_ley_numero = " AND cc_referencias.numero LIKE '".$ley_numero."'";		
	  }
	  
	 //echo "<br>sc_ley numero: ".$sc_ley_numero."<br>";
	 //echo "<br>cc_ley numero: ".$cc_ley_numero."<br>";
	
	 if($articulo =="" OR $articulo == 0){$articulo = "";}	
     if($articulo !="" AND $articulo !=0){
	    $sc_articulo = " AND sc_referencias.articulo LIKE '".$articulo."'";
		$cc_articulo = " AND cc_referencias.articulo LIKE '".$articulo."'";
	  }		
     $sc_LeyYNumero = $sc_ley_numero.$sc_articulo;
	 $cc_LeyYNumero = $cc_ley_numero.$cc_articulo;
	 //echo "<br>sc_LeyYNumero: ".$sc_LeyYNumero."<br>";
	 //echo "<br>cc_LeyYNumero: ".$cc_LeyYNumero."<br>";
	 
     $sc_sql_normativa = "(sc_referencias.descripcion LIKE '".$h_normas."'".$sc_LeyYNumero.")";
	 $cc_sql_normativa = "(cc_referencias.descripcion LIKE '".$h_normas."'".$cc_LeyYNumero.")";
     //echo "<br>sc_sql_normativa: ".$sc_sql_normativa."<br>";
	 //echo "<br>cc_sql_normativa: ".$cc_sql_normativa."<br>";
     //exit;
  }//end else
  
  //echo "<br>sc_sql_normativa: ".$sc_sql_normativa."<br>";
  //echo "<br>cc_sql_normativa: ".$cc_sql_normativa."<br>";
//  exit;
  return;
}//end function


//---------------------------------------------------------------------------------------------------
//Función: Forma el SQL final
//--------------------------------------------------------------------------------------------------- 
function Sql_Final($sc_sql_libre, $sc_sql_fecha, $sc_sql_normativa, &$sc_sql_final, $cc_sql_libre, $cc_sql_fecha, $cc_sql_normativa, &$cc_sql_final)
{// echo "<br>sql_normativa: ".$sql_normativa."<br>";
//exit;
  $sc_sql_final = "";
    
  if($sc_sql_libre != "" AND $sc_sql_final != ""){$sc_sql_final.= " AND ".$sc_sql_libre;}
  if($sc_sql_libre != "" AND $sc_sql_final == ""){$sc_sql_final.= $sc_sql_libre;}
  
  if($sc_sql_fecha != "" AND $sc_sql_final != ""){$sc_sql_final.= " AND ".$sc_sql_fecha;}
  if($sc_sql_fecha != "" AND $sc_sql_final == ""){$sc_sql_final.= $sc_sql_fecha;}
  
  if($sc_sql_normativa != "" AND $sc_sql_final != ""){$sc_sql_final.= " AND ".$sc_sql_normativa;}
  if($sc_sql_normativa != "" AND $sc_sql_final == ""){$sc_sql_final.= $sc_sql_normativa;}
      
  if($cc_sql_libre != "" AND $cc_sql_final != ""){$cc_sql_final.= " AND ".$cc_sql_libre;}
  if($cc_sql_libre != "" AND $cc_sql_final == ""){$cc_sql_final.= $cc_sql_libre;}
  
  if($cc_sql_fecha != "" AND $cc_sql_final != ""){$cc_sql_final.= " AND ".$cc_sql_fecha;}
  if($cc_sql_fecha != "" AND $cc_sql_final == ""){$cc_sql_final.= $cc_sql_fecha;}
  
  if($cc_sql_normativa != "" AND $cc_sql_final != ""){$cc_sql_final.= " AND ".$cc_sql_normativa;}
  if($cc_sql_normativa != "" AND $cc_sql_final == ""){$cc_sql_final.= $cc_sql_normativa;}
  
//  if($sc_sql_normativa==""){$sc_sql_final = "sc_fallos.fallo = sc_sumarios.fallo AND ".$sc_sql_final.") ORDER BY ".$base."fallos.fecha";}
  
//  if($sql_normativa!=""){$sql_final = "(".$base."fallos.fallo = ".$base."sumarios.fallo AND ".$base."sumarios.sumario = ".$base."referencias.sumario AND ".$sql_final.") ORDER BY ".$base."fallos.fecha";}  
  
  $_SESSION['sc_sql_final'] = $sc_sql_final;
  $_SESSION['cc_sql_final'] = $cc_sql_final;
  //echo "<br>sc_sql_final: ".$sc_sql_final."<br>";
  //echo "<br>cc_sql_final: ".$cc_sql_final."<br>";
//  exit;

  return;
}//end function
/*
Sql_Final($libre, &$sql_corte, &$sql_camaras);

?>


<?php
function SacarEspaciosBlancos(&$libre)
{ 
  $libre = trim($libre); //saca los espacios en blanco del inicio y del final de la palabra o frase
  
  while(eregi("  ", $libre))
  {  
    //echo"<br>libre: ".$libre."<br>";
    $libre = eregi_replace("  ", " ", $libre); //saca los posibles espacios en blanco demás intermedios
  }//end while(eregi($busqueda, $libre))
  //exit;
    
  echo"<br>libre: ".$libre."<br>";
  return $libre;
}//end function SacarEspaciosBlancos(&$libre)


function Sql_Final($libre, &$sql_corte, &$sql_camaras)
{
  $vector_libre = split(" ", $libre);
  $cant_elem_libre = count($vector_libre);
  echo "<br>cant_elem_libre: ".$cant_elem_libre."<br>";
  
  if($cant_elem_libre == 1)
  {
    $sql_corte = "(sc_sumarios.thesauro LIKE '%".$vector_libre[0]."%' OR sc_sumarios.voces LIKE '%".$vector_libre[0]."%')";

	$sql_camaras = "(cc_sumarios.thesauro LIKE '%".$vector_libre[0]."%' OR cc_sumarios.voces LIKE '%".$vector_libre[0]."%')";
	
  }//end if($cant_elem_libre == 1)
 
  if($cant_elem_libre > 1)
  {  
     $i=0;
     while($i < $cant_elem_libre -1)
	 {
	   $sql_corte.= "(sc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR sc_sumarios.voces LIKE '%".$vector_libre[$i]."%') AND ";
	   
	   $sql_camaras.= "(cc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR cc_sumarios.voces LIKE '%".$vector_libre[$i]."%') AND ";
	   $i++;
	 }//end while($i < $cant_elem_libre -1)
	 
	 $sql_corte.="(sc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR sc_sumarios.voces LIKE '%".$vector_libre[$i]."%')";
	 
	 $sql_camaras.= "(cc_sumarios.thesauro LIKE '%".$vector_libre[$i]."%' OR cc_sumarios.voces LIKE '%".$vector_libre[$i]."%')";
  }
 
  echo"<br>sql_corte:".$sql_corte."<br>";
  echo"<br>sql_camaras:".$sql_camaras."<br>";
//  exit;
  return; 
}//end function Sql_Final($libre, &$sql_final)
*/
?>

