<?php

/*function calcular_edad($fecha){
    $dias = explode("-", $fecha, 3);
    $dias = mktime(0,0,0,$dias[1],$dias[0],$dias[2]);
    $edad = (int)((time()-$dias)/31556926 );
    return $edad;
}
// Formato: dd-mm-yy
//echo calcular_edad("09-05-2013"); 
*/
?>


<?php

//Codigo ofrecido por Tutores.org
/*
$fecha_nac ="1972/03/17";
function edad($fecha_nac){
$dia=date("j");
$mes=date("n");
$anno=date("Y");
$dia_nac=substr($fecha_nac, 8, 2);
$mes_nac=substr($fecha_nac, 5, 2);
$anno_nac=substr($fecha_nac, 0, 4);
if($mes_nac>$mes){
$calc_edad= $anno-$anno_nac-1;
}else{
if($mes==$mes_nac AND $dia_nac>$dia){
$calc_edad= $anno-$anno_nac-1;
}else{
$calc_edad= $anno-$anno_nac;
}
}
return $calc_edad;
}
//echo $calc_edad;
//echo edad($fecha_nac);
*/
?>

<?php
/*
$fecha_de_nacimiento = "2013-04-8";
$fecha_actual = date ("Y-m-d");

// separamos en partes las fechas
/*
$form1 = explode ( "-", $fecha_de_nacimiento );
$form2 = explode ( "-", $fecha_actual );

$anos = $form2[0] - $form1[0]; // calculamos años
$meses = $form2[1] - $form1[1]; // calculamos meses
// calculamos los dias
$dias1 = mktime ( 0, 0, 0, date ("$form1[1]"), date ("$form1[2]"), date ("$form1[0]") ); 
$dias2 = mktime ( 0, 0, 0, date ("$form2[1]"), date ("$form2[2]"), date ("$form2[0]") ); 
$cuenta_dias = ( $dias2 - $dias1 ) / 86400;
//$cuenta_dias = "";
echo "Tu edad es: ".$anos." años con ".$meses." meses y ".(int)$cuenta_dias." días";
*/
?> 
<?php
/*
function CalculaEdad($fecha) {
    list($Y,$m,$d) = explode("-",$fecha);
    return( date("md") < $m.$d ? date("Y")-$Y-1 : date("Y")-$Y );
}
echo "<br>".CalculaEdad("1972-03-17");
*/
?>
<?php

$fecha_0 = "2013-01-1"; //fecha menor //fecha secundaria
$fecha_1 = "2013-05-9"; //fecha mayor //fecha principal

function diferenciaEntreFechas($fecha_principal, $fecha_secundaria, $obtener = 'SEGUNDOS', $redondear = false){

   $f0 = strtotime($fecha_principal);
   $f1 = strtotime($fecha_secundaria);
   $aa = "";
   $mm = "";
   $dd = "";
 //  echo $f0."<br>".$f1;
  if ($f0 < $f1) { $tmp = $f1; $f1 = $f0; $f0 = $tmp; }
   $resultado = ($f0 - $f1);
   switch ($obtener) {
       default: break;
       case "MINUTOS"   : 	$resultado = $resultado / 60;					break;
       case "HORAS"     :   $resultado = $resultado / 60 / 60;				break; 
       case "DIAS"      :   $resultado = $resultado / 60 / 60 / 24; 		break;
       case "SEMANAS"   :   $resultado = $resultado / 60 / 60 / 24 / 7;		break;
	   case "MESES"		:	$resultado = $resultado / 60 / 60 / 24 / 30;	break;
	   case "ANOS"		: 	$resultado = $resultado / 60 / 60 / 24 / 365;	break;
	   case "TOTAL"		:
	    	$aa = $resultado / 60 / 60 / 24 / 365; 
			if(round($aa) >0){$aa = round($aa)." a&ntilde;os, "; }
			else{$aa="";}
			
  			$mm = $resultado / 60 / 60 / 24 / 30;		
			if(round($mm) >0){$mm = round($mm)." meses, "; }
			else{$mm="";}
				
			$dd = $resultado / 60 / 60 / 24; 		
			if(round($dd)>0){
				$dd = round($dd);
				if($dd>30){$dd=$dd/15; }
				$dd = round($dd)." d&iacute;as ";
			}
			else{$dd="";}
			
			//if($dd>30){$dd=$dd/15; }
			$resultado = $aa.$mm.$dd;
			break;
   }
   
  
   
   
   
  // if($redondear) $resultado = round($resultado);
   //$total = 
   return $resultado;
}
echo diferenciaEntreFechas($fecha_1, $fecha_0, "TOTAL", TRUE);
//diferenciaEntreFechas($fecha_1, $fecha_0, "SEMANAS", FALSE);
/*
//echo strtotime("now");
//echo '<br>'.strtotime("2013-05-08 11:31:00");
?>