<?php
function armarF($db,$re,$accion){ 	
	$f = ""; $menuF = "";
	while(!$re->EOF){	
		$id = $re->fields['id_fallo'];	
		$tr = $re->fields['tribunal'];	
		$fe = $re->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
		$nu = $re->fields['numero'];
		$ca = $re->fields['caratula']; 
		$ju = $re->fields['juez'];
		$ub = $re->fields['ubicacion'];
		$ww = $re->fields['www'];
		$al = $re->fields['alta'];
		$ip = $re->fields['ip'];
		
		if($accion=="editaF"){
			$f = $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww;
		}//($accion=="editaF")
		
		
		
		if($accion=="altaF"){
			$f.='<div id="elFallo">';			
			//numero y caratula
			$e = '<div class="expte">';
			if($nu!=""){$e.=$nu." "; }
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
				case "1CC1": $t.= "Primera C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC2": $t.= "Segunda C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC3": $t.= "Tercera C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC4": $t.= "Cuarta C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC5": $t.= "Quinta C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CF1": $t.= "C&aacute;mara de Apelaciones de Familia - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC6": $t.= "Sexta C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				default: $t.= " - "; break;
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
			$f.= '</div>';					
		}//($accion=="altaF" OR $accion=="asociado")
		
		if($accion=="editar"){
			$f = $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;
		}//($accion=="editar")
		$re->MoveNext();
	}//while(!$re->EOF)
	if($accion=="altaF"){
		$menuF = '<div id="menuF"><ul><li>';
		$menuF.= '<a id="lmod" href="#" onclick="editaF(\''.$id.'\')">Modificar Fallo</a></li>';
		$menuF.= '<li><a id="leli" href="#" onclick="eliminaF(\''.$id.'\')">Eliminar Fallo</a></li>';
		$menuF.= '<li><a href="#" onclick="menu()">Cancelar</a></li></ul></div>';
	}	
	return $menuF.utf8_encode($f);
}


function armarS($db,$re,$accion){	
	$s="";//sumario
	while(!$re->EOF){
		$id = $re->fields['id_sumario'];	
		$id_fallo = $re->fields['id_fallo'];	
		$voces = $re->fields['voces'];	
		$sumario = $re->fields['sumario'];	
		$mantiene = $re->fields['mantiene'];
		$modifica = $re->fields['modifica'];	
		
		/*if($accion=="editar"){
			//normalizar voces del tesauro
			$todas="";
			$V = explode('-', $voces);
			$longi = count($V); 
			for($i=0;$i<$longi;$i++){
				$voz = $V[$i];
				$todas.= '<div id="'.$voz.'">&nbsp;&nbsp;'.$voz.'&nbsp;&nbsp;';
				$todas.= '<a onclick="noeliT(\''.$voz.'\')" href="#">|X|</a></div>';
			}
			$s = $id."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$mantiene."@@".$modifica;		
		}//($accion=="editar")
		*/
		if($accion=="altaF" OR $accion=="asociado"){
	//voces
			$s.='<div class="lineaV">'.$voces.'</div>'; 
	//sumario
			if($sumario!=""){$s.= '<div class="linea">'.$sumario.'</div>'; }
	//mantiene
//		if($mantiene!=0){
//				$s.= '<div class="linea"><label>Mantiene Criterio: </label>';
//				$s.= '<a style="margin:2px 1px;" id="s'.$mantiene.'" href="#" onclick="buscaS(\''.$mantiene.'\')">Ver Sumario que Mantiene</a>'; 
//				$s.'</div>';
//			}
			
	//modifica
//			if($modifica!=0){
//				$s.= '<div class="linea"><label>Modifica Criterio: </label>';
//				$s.= '<a id="'.$modifica.'" href="#" onclick="buscaS(\''.$modifica.'\')" >Ver Sumario que Modifica</a>'; 
//				$s.'</div>';
//			}	   
		}//($accion=="alta" OR $accion=="asociado") 
			
		if($accion=="altaF"){
		//Botones de Edicion
			$s.= '<div class="datoSF">';
			$s.= '<label>Sumario: '.$id.'</label>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<label>Fallo: '.$id_fallo.'</label>';		
			$s.= '</div>';
			$s.= '<div class="lineaLinks">';
			$s.= '<a href="#" onclick="editarS(\''.$id.'\')">Modificar Sumario</a>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<a href="#" onclick="borrarS(\''.$id.'\')">Eliminar Sumario</a>';
			$s.= '</div>';		
			$s.= '</div>';
		}//($accion=="alta")
		
		$re->MoveNext();
	}//end while (!$res->EOF)
		
	return $s;
}

/*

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
				case "1CC1": $t.= "Primera C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC2": $t.= "Segunda C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC3": $t.= "Tercera C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC4": $t.= "Cuarta C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CC5": $t.= "Quinta C&aacute;mara en lo Civil - Primera Circunscripci&oacute;n Judicial"; break;
				case "1CF1": $t.= "C&aacute;mara de Apelaciones de Familia - Primera Circunscripci&oacute;n Judicial"; break;
				default: $t.= " - "; break;
			}
			$t.='</div>';
			$f.=$t;
		}//($accion=="alta" OR $accion=="asociado")	
		
		if($accion=="alta"){
			//id_fallo
			if($id!=""){$f.='<div class="linea"><label>Fallo: </label><span id="idF">'.$id.'</span></div>'; }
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
		
		$res->MoveNext();
	}//while(!$res->EOF)
	return $f;
}
*/
?>