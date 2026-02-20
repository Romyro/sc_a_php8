<?php

function armarFalloI($db,$res,$accion){//echo $accion; exit;
	$f=""; //fallo	
	while(!$res->EOF){	
		$id = $res->fields['id_fallo'];	
		$tr = $res->fields['tribunal'];	
		$fe = $res->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
		$nu = $res->fields['numero'];
		$ca = $res->fields['caratula']; 
		$ju = $res->fields['juez'];
		$ub = $res->fields['ubicacion'];
		$ww = $res->fields['www'];
		$al = $res->fields['alta'];
		$ip = $res->fields['ip'];		
		
		if($accion=="editar"){
			$f = $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;			
		}//($accion=="editar")
		
		$res->MoveNext();
	}//while(!$res->EOF)
	return $f;
}

function  armarI($db,$res,$accion){
	$ind=""; //indemnizaciones
	while(!$res->EOF){	
		$eda =  $res->fields['edad'];	
		$sex =  $res->fields['sexo'];			
		$cap = $res->fields['capacitacion'];	
		$ocu =  $res->fields['ocupacion'];
		$eci =  $res->fields['e_civil'];	
		$hij =  $res->fields['hijos'];
		$mon =  $res->fields['monto'];		
		$por =  $res->fields['porcentaje'];	
		$les =  $res->fields['lesion'];	
		$sec =  $res->fields['secuela'];	
		$lug =  $res->fields['lugar'];	
		$esp =  $res->fields['especifico'];	
		$obs =  $res->fields['observaciones'];	
		
		if($accion=="ver"){
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c25l"><div class="subcr"><label>Edad:</label><br>'.$eda.'</div></div>';
			$ind.= '<div class="c25l"><div class="subcr"><label>Sexo:</label><br>'.$sex.'</div></div>';
			$ind.= '<div class="c25l"><div class="subcr"><label>Capacitaci&oacute;n:</label><br>'.$cap.'</div></div>';
			$ind.= '<div class="c25r"><div class="subcr"><label>Ocupaci&oacute;n:</label><br>'.$ocu.'</div></div>';
			$ind.= '</div>';
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c25l"><div class="subcr"><label>Estado Civil:</label><br>'.$eci.'</div></div>';
			$ind.= '<div class="c25l"><div class="subcr"><label>Hijos:</label><br>'.$hij.'</div></div>';
			$ind.= '<div class="c25l"><div class="subcr"><label>Monto:</label><br>'.$mon.'</div></div>';
			$ind.= '<div class="c25r"><div class="subcr"><label>Porcentaje:</label><br>'.$por.'</div></div>';
			$ind.= '</div>';
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c50l"><div class="subcr"><label>Lugar del Cuerpo:</label><br>'.$lug.'</div></div>';
			$ind.= '<div class="c50r"><div class="subcr"><label>Espec&iacute;fico:</label><br>'.$esp.'</div></div>';
			$ind.= '</div>';
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c50l"><div class="subcr"><label>Tipo de Lesi&oacute;n:</label><br>'.$les.'</div></div>';
			$ind.= '<div class="c50r"><div class="subcr"><label>Secuelas:</label><br>'.$sec.'</div></div>';
			$ind.= '</div>';
			
		}
		/*if($accion=="editar"){
			$f = $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip."@@";
			$f.= $eda."@@".$sex."@@".$cap."@@".$ocu."@@".$eci."@@".$hij."@@".$mon."@@".$por."@@".$les."@@".$sec."@@".$lug."@@".$esp."@@".$obs;
		}//($accion=="editar")*/
		
		$res->MoveNext();
	}//while(!$res->EOF)
	return utf8_encode($ind);

}


/*
function esI($db,$res,$accion){//return "hola"; exit;	
	while(!$res->EOF){
		$id =  $res->fields['id_indemniza'];		
		$tri =  $res->fields['tribunal'];	
		$fec =  $res->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 	
		$num =  $res->fields['numero'];	
		$car =  $res->fields['caratula'];
		$www =  $res->fields['web'];	
		$eda =  $res->fields['edad'];	
		$sex =  $res->fields['sexo'];			
		$cap = $res->fields['capacitacion'];	
		$ocu =  $res->fields['ocupacion'];
		$eci =  $res->fields['e_civil'];	
		$hij =  $res->fields['hijos'];
		$mon =  $res->fields['monto'];		
		$pot =  $res->fields['porcentaje'];	
		$led =  $res->fields['lesion'];	
		$sec =  $res->fields['secuela'];	
		$lug =  $res->fields['lugar'];	
		$esp =  $res->fields['especifico'];	
		$obs =  $res->fields['observaciones'];	
		if($accion=="ver"){
		//numero y caratula
			$e = '<div class="expte">';
			if($nu!=""){$e.=$nu."&nbsp;&nbsp;&nbsp;"; }
			if($ca!=""){$e.=$ca; }
			$e.= '</div>';
			$f.=$e;
		//fecha
			if($fe!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
		//www
			if($ww!=""){
				$f.='<div class="lineaF">';
				$f.= '<a href="'.$ww.'" target="_blank">Fallo Completo</a></div>'; 
			}					
		}		
		$res->MoveNext();
	}//end while (!$res->EOF)	
	return $f;
}
*/


?>