<?php
function armarSumarios($db,$result,$accion){	
	$s="";//sumario
	while(!$result->EOF){
		$id_sumario = $result->fields['sumario'];	
		$id_fallo = $result->fields['fallo'];	
		$voces = $result->fields['voces'];	
		$sumario = $result->fields['texto']; $sumario = trim($sumario);	
		$materia = $result->fields['materia'];	
		$sumensc = "";
		
		if($accion=="editar"){
			//normalizar voces del tesauro
			$todas="";
			$V = explode('-', $voces);
			$longi = count($V); 
			for($i=0;$i<$longi;$i++){
				$voz = trim($V[$i]);
				$todas.= '<div id="'.$voz.'">'.$voz.'&nbsp;&nbsp;&nbsp;';
				$todas.= '<a onclick="subeT(\''.$voz.'\')" class="sube" title="Subir">|Subir|</a>';	
				$todas.= '&nbsp;&nbsp;';
				$todas.= '<a onclick="sacaT(\''.$voz.'\')" class="saca" title="Eliminar">|Borrar|</a></div>';
			}
			$s = $id_sumario."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$materia."@@".$sumensc;		
		}//($accion=="editar")
		
		if($accion=="alta" OR $accion=="asociado"){
	//materia
			$s.='<div class="tipo">'.$materia.'</div>';	
	//voces
			$s.='<div class="expte">'.$voces.'</div>'; 
	//sumario
			if($sumario!=""){$s.= '<div class="linea">'.$sumario.'</div>'; }
		}//($accion=="alta" OR $accion=="asociado") 
			
		if($accion=="alta"){
		//Botones de Edicion
			$s.= '<div class="datoSF">';
			$s.= '<label>Sumario: '.$id_sumario.'</label>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<label>Fallo: '.$id_fallo.'</label>';		
			$s.= '</div>';
			$s.= '<div class="lineaS">';
			$s.= '<a href="#" title="Modificar" onclick="editarS(\''.$id_sumario.'\')">Modificar Sumario</a>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#" title="Borrar" onclick="borrarS(\''.$id_sumario.'\')">Eliminar Sumario</a>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#top" title="Subir">Subir</a>';
			$s.= '</div>';		
			$s.= '</div>';
		}//($accion=="alta")
		
		$result->MoveNext();
	}//end while (!$result->EOF)
		
	return $s;
}


function armarFallo($db,$result,$accion){
	$f="";//fallo 	
	$ub = ""; $tip="";
	//echo $result; exit;
	while(!$result->EOF){	
		$id = $result->fields['id'];	//if($accion=="alta2"){echo "entro. id: ".$id; exit; }
		$fe = $result->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
		$nu = $result->fields['expediente']; //echo $nu; return;
		$ca = $result->fields['actor']; 	
		$ju = $result->fields['magistrados'];
		$sa = $result->fields['sala'];
		$ti = $result->fields['tipo'];
		$li = $result->fields['libro'];
		$fo = $result->fields['fojas'];
		//$tr = $result->fields['tribunal'];
		$tr = "";
		//$ub = $result->fields['ubicacion'];
		$ub = "";
		//$ww = $result->fields['www'];
		$ww ="";
		$al = $result->fields['alta'];
		//$ip = $result->fields['ip'];		
		$falloensc = "";
		//$falloensc = $result->fields['falloensc'];	 //nos indica el campo fallo de la tabla cc_fallos
				
		if($accion=="alta" OR $accion=="asociado"){			
			//tipo
			switch($ti){
				case "S": $tip="SENTENCIA"; break; 
				case "P": $tip="PLENARIO"; break;
				case "CP": $tip="CORTE EN PLENO"; break;
				case "A": $tip="AUTO"; break;
				default: $tip=""; break;
			}
			$f.='<div class="tipo">'.$tip.'</div>';
			
			//numero y caratula
			$e = '<div class="expte">';
			if($nu!=""){$e.=$nu."&nbsp;-&nbsp;"; }
			if($ca!=""){$e.=$ca; }
			$e.= '</div>';
			$f.=$e;
			//fecha
			if($fe!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
		}//$accion=="alta" OR $accion=="asociado")
		
		if($accion=="alta"){
			//ubicacion			
			if($li!=""){$ub = "L".$li; } 
			if($fo!=""){$ub.= "-".$fo; } 
			if($ub!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
			//juez
			if($ju!=""){$f.='<div class="linea"><label>Magistrados: </label>'.$ju.'</div>'; }		
		}//($accion=="alta")
		
		if($accion=="alta" OR $accion=="asociado"){		
			//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($sa){
				case "1": $t.= "Suprema Corte de Justicia - Sala Uno"; break;
				case "2": $t.= "Suprema Corte de Justicia - Sala Dos"; break;
				default: $t.= "Suprema Corte de Justicia"; break;
			}
			$t.='</div>';
			$f.=$t;
		}//($accion=="alta" OR $accion=="asociado")	
		
		if($accion=="alta"){
			//id_fallo
			if($id!=""){$f.='<div class="linea"><label>Fallo </label><label id="idF">'.$id.'</label><label>:</label><label id="falloensc">'.$falloensc.'</label></div>'; }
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
			$f = $id."@@".$ti."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$li."@@".$fo."@@".$ww."@@".$sa."@@".$ip."@@".$falloensc;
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
		
		$result->MoveNext();
	}//while(!$result->EOF)
	return $f;
}
?>