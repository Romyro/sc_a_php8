<?php

function armarF($db,$res,$hechos,$accion){
	$f="";//fallo 	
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
		
		if($accion=="ver"){			
			//numero y caratula
			$e = '<div class="expte">';
			if($nu!=""){$e.=$nu."&nbsp;&nbsp;&nbsp;"; }
			if($ca!=""){$e.=$ca; }
			$e.= '</div>';
			$f.=$e;
			//fecha
			if($fe!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
					//ubicacion
			if($ub!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
			//juez
			if($ju!=""){$f.='<div class="linea"><label>Juez: </label>'.$ju.'</div>'; }		
			//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($tr){
				case "1SC1": $t.= "SUPREMA CORTE DE JUSTICIA - SALA UNO"; break;
				case "1SC2": $t.= "SUPREMA CORTE DE JUSTICIA - SALA DOS"; break;
				default: $t.= "SUPREMA CORTE DE JUSTICIA"; break;
			}
			$t.='</div>';
			$f.=$t;
			//id_fallo
			if($id!=""){$f.='<div class="linea"><label>Fallo: </label><span id="idF">'.$id.'</span></div>'; }
			//www
			if($ww!=""){
				$f.='<div class="lineaF">';
				$f.= '<a href="'.$ww.'" target="_blank">Fallo Completo</a></div>'; 
			}	
			//hechos
			if($hechos==""){$hechos="-"; }
			else{$hechos="<br>".$hechos; }
			$f.= '<div class="linea"><label>Hechos: </label>'.$hechos.'</div>'; 
		}//($accion=="ver")
		
		
		
		$res->MoveNext();
	}//while(!$res->EOF)
	return $f;
}

function  armarI($db,$res,$accion){ //echo $accion; //exit;
	$ind=""; //indemnizaciones
	while(!$res->EOF){	//echo "entro"; exit;
		$idI =  $res->fields['id_indemniza'];
		$hec =  $res->fields['hechos'];
		$eda =  $res->fields['edad']; if($eda==0 OR $eda==""){$eda="-"; }
		$sex =  $res->fields['sexo'];			
		if($sex=="F"){$sex="Femenino"; }
		if($sex=="M"){$sex="Masculino"; }
		if($sex==""){$sex="-"; }
		$cap =  $res->fields['capacitacion']; if($cap==""){$cap="-"; }
		$ocu =  $res->fields['ocupacion']; if($ocu==""){$ocu="-"; }
		$eci =  $res->fields['e_civil']; if($eci==""){$eci="-"; }	
		$hij =  $res->fields['hijos']; if($hij==0 OR $hij==""){$hij="-"; }
		$mon =  $res->fields['monto']; if($mon==0 OR $mon==""){$mon="-"; }	
		$por =  $res->fields['porcentaje'];	if($por==0 OR $por==""){$por="-"; }
		$les =  $res->fields['lesion']; if($les==""){$les="-"; }		
		$sec =  $res->fields['secuela']; if($sec==""){$sec="-"; }		
		$lug =  $res->fields['lugar']; if($lug==""){$lug="-"; }	
		$esp =  $res->fields['especifico'];	if($esp==""){$esp="-"; }	
		$obs =  $res->fields['observaciones'];	if($obs==""){$obs="-"; }		
				
		if($accion=="ver"){
			//$ind.= '<div class="box1"><div class="box2"><div class="box3"><div class="box4"><div class="lineaTop">';
			$ind.= '<div class="box4"><div class="lineaTop">';
			$ind.= '<ul><li><a onclick="editaI(\''.$idI.'\')" href="#" class="linki">Modificar</a></li><li><a onclick="eliminaI(\''.$idI.'\')" href="#" class="linki">Eliminar</a></li></ul></div>';					
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c100l"><div class="subcl"><label>Hechos:</label><br>'.$hec.'</div></div>';
			$ind.= '</div>';				
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c20l"><div class="subcl"><label>Edad:</label><br>'.$eda.'</div></div>';
			$ind.= '<div class="c20l"><div class="subcl"><label>Sexo:</label><br>'.$sex.'</div></div>';
			$ind.= '<div class="c30l"><div class="subcl"><label>Capacitaci&oacute;n:</label><br>'.$cap.'</div></div>';
			$ind.= '<div class="c30r"><div class="subcl"><label>Ocupaci&oacute;n:</label><br>'.$ocu.'</div></div>';
			$ind.= '</div>';
			
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c20l"><div class="subcl"><label>Estado Civil:</label><br>'.$eci.'</div></div>';
			$ind.= '<div class="c20l"><div class="subcl"><label>Hijos:</label><br>'.$hij.'</div></div>';
			$ind.= '<div class="c30l"><div class="subcl"><label>Monto:</label><br>'.$mon.'</div></div>';
			$ind.= '<div class="c30r"><div class="subcl"><label>Porcentaje:</label><br>'.$por.'</div></div>';
			$ind.= '</div>';
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c50l"><div class="subcl"><label>Lugar del Cuerpo:</label><br>'.$lug.'</div></div>';
			$ind.= '<div class="c50r"><div class="subcl"><label>Espec&iacute;fico:</label><br>'.$esp.'</div></div>';
			$ind.= '</div>';
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c50l"><div class="subcl"><label>Tipo de Lesi&oacute;n:</label><br>'.$les.'</div></div>';
			$ind.= '<div class="c50r"><div class="subcl"><label>Secuelas:</label><br>'.$sec.'</div></div>';
			$ind.= '</div>';			
			
			$ind.= '<div class="subcolumns">';
			$ind.= '<div class="c100l"><div class="subcl"><label>Observaciones:</label><br>'.$obs.'</div></div>';
			$ind.= '</div>';			
			//$ind.= '</div></div></div></div><br><br>';							
			$ind.= '</div><br><br>';				
		}//($accion=="ver")
		
		if($accion=="editar"){			
			$ind = $idI."@@".$res->fields['edad']."@@".$res->fields['sexo']."@@".$res->fields['capacitacion']."@@".$res->fields['ocupacion']."@@".$res->fields['e_civil']."@@".$res->fields['hijos']."@@".$res->fields['monto']."@@".$res->fields['porcentaje']."@@".$res->fields['lesion']."@@".$res->fields['secuela']."@@". $res->fields['lugar']."@@".$res->fields['especifico']."@@".$res->fields['observaciones']."@@".$res->fields['hechos'];		
		}//($accion=="editar")
		
		$res->MoveNext();
	}//while(!$res->EOF)
	return $ind;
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