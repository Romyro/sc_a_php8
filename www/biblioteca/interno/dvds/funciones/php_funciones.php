<?php  session_start(); ?>
<?php

function SacarEspacios(&$cadena){
  //sacar los espacios blancos del inicio y del final
  $cadena = trim($cadena);
  do{
     $cadena = eregi_replace("  ", " ", $cadena); //saca espacios en blanco demás intermedios
  }while (eregi("  ", $cadena));
  return $cadena;
}//end function Procesar($cadena)

function ArmarSql($cadena, $campo){
   //Vectorizar
   $vector = split(" ", $cadena);
   $longitud = count($vector);
   if($longitud==1){
      $sql = $campo." LIKE '%".$vector[0]."%'";
   }
   if($longitud>1){
      $i=0;
	  while($i < $longitud -1 ){
	     $sql.= $campo." LIKE '%".$vector[$i]."%' AND ";
		 $i++;	  
	  }//end while($i < $longitud - 1)
	  $sql.= $campo." LIKE '%".$vector[$i]."%'";      
   }
   
   return($sql);
}//end function ArmarSql($cadena)


//Cadena Mayúsculas sin espacios intermedios ej: AMIRA ELUANI (no Amira  Eluani)
function MayuSinEspascios($cadena){
   SacarEspacios($cadena);
   $cad = strtoupper($cadena);
   return($cad);   
}

//Cadena Mayúsculas las primeras sin espacios intermedios ej: Amira Eluani (no amira  eluani)
function MayuPSinEspascios($cadena){
   SacarEspacios($cadena);
   $cad = ucwords($cadena);
   return($cad);   
}

function convertir_fecha(&$fe)//$fe=fecha
{
  $vector_fe = split("-", $fe);
  $aa = $vector_fe[0];
  $mm = $vector_fe[1];
  $dd = $vector_fe[2];
  $fe = $dd."-".$mm."-".$aa;
  return $fe;
}//end function

?>