<?php
function armarIndemniza($db,$res,$accion){//return "hola"; exit;
	$ind = ""; $f="";
	while(!$res->EOF){
		$id =  $res->fields['id_lesiones'];	
		$fe =  $res->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 		
		$tr =  $res->fields['tribunal'];	
		$nu =  $res->fields['numero'];	
		$ca =  $res->fields['expediente'];	
		$ti =  $res->fields['tipo'];	
		$si =  $res->fields['situacion'];	
		$ed =  $res->fields['edad'];	
		$se =  $res->fields['sexo'];	
		$po =  $res->fields['porcentaje'];	
		$mo =  $res->fields['monto'];	
		$ww =  $res->fields['web'];	
		$res->MoveNext();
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
		//situacion
		if($si!=""){$f.='<div class="lineaT">'.strtoupper($si).'</div>';}
		//edad
		$f.= '<div class="subcolumns"><div class="c15l"><div class="subcr"><label>&nbsp;</label></div></div><div class="c19l"><div class="subc"><label>Edad</label><br>&nbsp;'.$ed.'</div></div>';
		//sexo
		$f.= '<div class="c19l"><div class="subc"><label>Sexo</label><br>'.$se.'</div></div>';
		//porcentaje
		$f.= '<div class="c19l"><div class="subc"><label>Porcentaje</label><br>'.$po.'%</div></div>';
		//monto
		$f.= '<div class="c19l"><div class="subc"><label>Monto</label><br>$'.$mo.'</div></div></div>';
	}//end while (!$res->EOF)	
	return $f;
}




function armarSumarios($db,$res,$accion){	
	$s="";//sumario
	while(!$res->EOF){
		$id = $res->fields['id_sumario'];	
		$id_fallo = $res->fields['id_fallo'];	
		$voces = $res->fields['voces'];	
		$sumario = $res->fields['sumario'];	
		$mantiene = $res->fields['mantiene'];
		$modifica = $res->fields['modifica'];	
		$materia = $res->fields['materia'];	
		$sumencc = $res->fields['sumencc'];	
		$estado = $res->fields['estado'];
		
		if($accion=="editar"){
			//normalizar voces del tesauro
			$todas="";
			$V = explode('-', $voces);
			$longi = count($V); 
			for($i=0;$i<$longi;$i++){
				$voz = $V[$i];
				$todas.= '<div id="'.$voz.'">&nbsp;&nbsp;'.$voz.'&nbsp;&nbsp;';
				$todas.= '<a onclick="noeliT(\''.$voz.'\')" href="#">|X|</a></div>';
			}
			$s = $id."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$mantiene."@@".$modifica."@@".$materia;		
		}//($accion=="editar")
		
		if($accion=="alta" OR $accion=="asociado"){
	//materia
			$s.='<div class="lineaV" style="text-align:right; ">'.$materia.'</div>';	
	//voces
			$s.='<div class="lineaV">'.$voces.'</div>'; 
	//sumario
			if($sumario!=""){$s.= '<div class="linea">'.$sumario.'</div>'; }
	//mantiene
			if($mantiene!=0){
				$s.= '<div class="linea"><label>Mantiene Criterio: </label>';
				$s.= '<a style="margin:2px 1px;" id="s'.$mantiene.'" href="#" onclick="buscaS(\''.$mantiene.'\')">Ver Sumario que Mantiene</a>'; 
				$s.'</div>';
			}
	//modifica
			if($modifica!=0){
				$s.= '<div class="linea"><label>Modifica Criterio: </label>';
				$s.= '<a id="'.$modifica.'" href="#" onclick="buscaS(\''.$modifica.'\')" >Ver Sumario que Modifica</a>'; 
				$s.'</div>';
			}	   
		}//($accion=="alta" OR $accion=="asociado") 
			
		if($accion=="alta"){
		//Botones de Edicion
			$s.= '<div class="datoSF">';
			$s.= '<label>Sumario: '.$id.'</label>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<label>Fallo: '.$id_fallo.'</label>';		
			$s.= '</div>';
			$s.= '<div class="lineaLinks">';
			
			if($estado=="S"){$s.= '<span style="color:#33CC00; font-weight:bold; ">Sumario Subido a Base de Datos Externa</span>'; }
			else{			
				$s.= '<a href="#" onclick="editarS(\''.$id.'\')">Modificar Sumario</a>';
				$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
				$s.= '<a href="#" onclick="borrarS(\''.$id.'\')">Eliminar Sumario</a>';
			}
			$s.= '</div>';		
			$s.= '</div>';
		}//($accion=="alta")
		
		$res->MoveNext();
	}//end while (!$res->EOF)
		
	return $s;
}


function armarFallo($db,$res,$accion){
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
		$falloencc = $res->fields['falloencc'];	 //nos indica el campo fallo de la tabla cc_fallos
		
		if($accion=="alta" OR $accion=="asociado"){			
			//numero y caratula
			$e = '<div class="expte">';
			if($nu!=""){$e.=$nu."&nbsp;&nbsp;&nbsp;"; }
			if($ca!=""){$e.=$ca; }
			$e.= '</div>';
			$f.=$e;
			//fecha
			if($fe!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
		}//$accion=="alta" OR $accion=="asociado")
		
		if($accion=="alta"){
			//ubicacion
			if($ub!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
			//juez
			if($ju!=""){$f.='<div class="linea"><label>Juez: </label>'.$ju.'</div>'; }		
		}//($accion=="alta")
		
		if($accion=="alta" OR $accion=="asociado"){		
			//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($tr){
				case "1CC1": $t.= "Primera Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC2": $t.= "Segunda Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC3": $t.= "Tercera Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC4": $t.= "Cuarta Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC5": $t.= "Quinta Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CF1": $t.= "Cámara de Apelaciones de Familia - Primera Circunscripción Judicial"; break;
				case "2CC1": $t.= "Primera Cámara en lo Civil - Segunda Circunscripción Judicial"; break;
				case "2CC2": $t.= "Segunda Cámara en lo Civil - Segunda Circunscripción Judicial"; break;
				
				default: $t.= " - "; break;
			}
			$t.='</div>';
			$f.=$t;
		}//($accion=="alta" OR $accion=="asociado")	
		
		if($accion=="alta"){
			//id_fallo
			if($id!=""){$f.='<div class="linea"><label>Fallo </label><label id="idF">'.$id.'</label><label>:</label><label id="falloencc">'.$falloencc.'</label></div>'; }
		}//($accion=="alta"
		
		if($accion=="alta" OR $accion=="asociado"){		
			//www
			if($ww!=""){
				$f.='<div class="lineaF">';
				$f.= '<a href="'.$ww.'" target="_blank">Fallo Completo</a></div>'; 
			}					
			//$f.= "@@".$id;
		}//($accion=="alta" OR $accion=="asociado")
		
		if($accion=="editar"){
			$f = $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;
		}//($accion=="editar")
		
		/*
		if($accion=="listar"){
			//Botones de Edicion
			$f.= '<div class="lineaTop">';
			$f.= '<div class="subcolumns"><div class="c30l">';
			$f.= '<label>Fallo: </label><span id="id_fallo">'.$id.'</span>';
			$f.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$f.= '<label>Ip: </label>'.$ip;		
			$f.= '</div>';
			$f.= '<div class="c70r">';
			$f.= '<a href="#" onclick="verF(\''.$id.'\')">Seleccionar</a>';
			$f.= '</div>';		
			$f.= '</div>';		
		//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($tr){
				case "1CC1": $t.= "Primera Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC2": $t.= "Segunda Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC3": $t.= "Tercera Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC4": $t.= "Cuarta Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				case "1CC5": $t.= "Quinta Cámara en lo Civil - Primera Circunscripción Judicial"; break;
				default: $t.= " - "; break;
			}
			$t.='</div>';
			$f.=$t;
		//fecha
			if($fe!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
		//numero y caratula
			$e = '<div class="linea"><label>Expte.: </label>';
			if($nu!=""){$e.=$nu."&nbsp;&nbsp;&nbsp;"; }
			if($ca!=""){$e.=$ca; }
			$e.= '</div>';
			$f.=$e;
		//juez
			if($ju!=""){$f.='<div class="linea"><label>Juez: </label>'.$ju.'</div>'; }
		//www
			if($ww!=""){
				$f.='<div class="linea"><label>Fallo Completo: </label>';
				$f.= '<a href="'.$ww.'" target="_blank">Ver</a></div>'; 
			}
		}//($accion=="listar")
		*/
		
		$res->MoveNext();
	}//while(!$res->EOF)
	return $f;
}
?>