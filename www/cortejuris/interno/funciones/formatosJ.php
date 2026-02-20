<?php
function armarF($db,$res,$accion){
	$f="";//fallo 	
	$tip="";
	while(!$res->EOF){	
		$id = $res->fields['id_fallo'];	
		$tr = $res->fields['tribunal'];	
		$fe = $res->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
		$nu = $res->fields['numero'];
		$ca = $res->fields['caratula']; 
		$ju = $res->fields['juez'];
		$ub = $res->fields['ubicacion'];
		$ti = $res->fields['tipo'];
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
			//tipo
			switch($ti){
				case "S": $tip = " - SENTENCIA"; break; 
				case "A": $tip = " - AUTO"; break;
				case "P": $tip = " - PLENARIO"; break;
				case "CP": $tip = " - CORTE EN PLENO"; break;
				default: $tip = ""; break;
			}			
			//fecha
			if($fe!=""){$f.='<div class="linea"><label>Resoluci&oacute;n del: </label>'.$fe.$ti.'</div>'; }
			//ubicacion
			if($ub!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
			//juez
			if($ju!=""){$f.='<div class="linea"><label>Jueces: </label>'.$ju.'</div>'; }		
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
				$f.= '<a href="'.$ww.'" target="_blank">Ver Fallo Completo</a></div>'; 
			}					
		}//($accion=="ver")
		
		if($accion=="editar"){
			$f = $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;
		}//($accion=="editar")
		
		$res->MoveNext();
	}//while(!$res->EOF)
	return $f;
}


function armarS($db,$res,$accion){	
	$s="";//sumario 
	$c = 0;
	while(!$res->EOF){	
		$id = $res->fields['id_sumario'];	
		$id_fallo = $res->fields['id_fallo'];	
		$voces = $res->fields['voces'];	
		$sumario = $res->fields['sumario'];	
		$mantiene = $res->fields['mantiene'];
		$modifica = $res->fields['modifica'];			
		
		if($accion=="ver"){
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
		}
				
		if($accion=="ver"){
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
		}//($accion=="ver")
		$res->MoveNext();
	}//end while (!$res->EOF)*/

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
			$s = $id."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$mantiene."@@".$modifica;		
	}//($accion=="editar")
	
	return $s;
}

function armarH($db,$res,$accion){
	$h=""; //hecho 
	$agregar="";	
	while(!$res->EOF){	
		$idi = $res->fields['id_indemniza'];	
		$idf = $res->fields['id_fallo'];	
		$hec = $res->fields['hechos'];	
		$fec = $res->fields['fecha']; $fec = date("d/m/Y",strtotime($fec)); 
		if($accion=="ver"){
			$h.= '<label>Hechos:</label><br>'.$hec;
			$h.= '<br><br><label>FECHA DEL HECHO: </label>'.$fec.'.-';
			$h.= '<div class="alineaD">';
			$h.= '<a onclick="editarHechos(\''.$idi.'\')" >Modificar Hechos</a>';
			$h.= '&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
			$h.= '<a onclick="eliminarHechos(\''.$idi.'\')" >Eliminar Hechos</a>';
			$h.= '</div>';		
		}//($accion=="ver")		
		$res->MoveNext();
	}//end while (!$res->EOF)
	return $h;
}


function armaR($db,$res,$accion){
	$r="";//reclamante 	
	while(!$res->EOF){	
		$idr = $res->fields['id_reclamante'];	
		$idf = $res->fields['id_fallo'];	
		$idi = $res->fields['id_indemniza'];	
		$rec = $res->fields['reclamante'];	$rec = trim($rec);
		$car = $res->fields['caracter'];	$car = trim($car);
		$eda = $res->fields['edad'];	
		$sex = $res->fields['sexo'];	
		$cap = $res->fields['capacitacion'];
		$ocu = $res->fields['ocupacion'];
		$eci = $res->fields['e_civil'];
		$les = $res->fields['lesion'];
		$sec = $res->fields['secuela'];
		$lug = $res->fields['lugar'];
		$rub = $res->fields['rubroL'];
		$obs = $res->fields['observaciones'];		
		if($accion=="ver"){
			$r.= '<div id="re_'.$idr.'" class="rptaR">';
			//Reclamante y Carácter
			$r.= '<div class="subcolumns norepite"><div class="c50l"><div class="subcl"><label>Reclamante: </label>&nbsp;<label class="resp">'.strtoupper($rec).'</label></div></div><div class="c50r"><div class="subcl bi"><label>Car&aacute;cter: </label>&nbsp;<label class="resp">'.$car.'</label></div></div></div>';
			//Edad, Sexo, Estado Civil, Capacitación
			$r.= '<div class="subcolumns norepite"><div class="c10l"><div class="subcl"><label>Edad: </label>&nbsp;<label class="resp">'.$eda.'</label></div></div><div class="c10l"><div class="subcl bi"><label>Sexo: </label>&nbsp;<label class="resp">'.$sex.'</label></div></div><div class="c30l"><div class="subcl bi"><label>Estado Civil: </label>&nbsp;<label class="resp">'.$eci.'</label></div></div><div class="c50r"><div class="subcl bi"><label>Capacitaci&oacute;n: </label>&nbsp;<label class="resp">'.$cap.'</label></div></div></div>';
			//Ocupación
			if($ocu!=""){
				$r.= '<div class="subcolumns norepite"><div class="c100l"><div class="subcl"><label>Ocupaci&oacute;n: </label>&nbsp;<label class="resp">'.$ocu.'</label></div></div></div>';
			}
			
			//Tipo de lesión en general
		    if($car!="VALOR VIDA"){			
				$r.= '<div class="subcolumns"><div class="c100l"><div class="subcl"><label class="resp">'.$les.'</label></div></div></div>';
				//Lugar y Secuela Repetitivos
				$r.= '<div class="subcolumns repiteti"><div class="c50l"><div class="subcl"><label>Lugar: </label></div></div><div class="c50r"><div class="subcl bi"><label>Secuelas: </label></div></div></div>';			
				$Lug = explode("|",$lug);
				foreach($Lug as $k => $v){
					$ele = $v; //echo $ele; exit;
					$Ele = explode("&&",$ele);
					if(isset($Ele[0])){$l=$Ele[0];}
					if(isset($Ele[1])){
						$e=$Ele[1];
						if($e!=""){$l.=": ".$e; } 
					}
					if(isset($Ele[2])){$s=trim($Ele[2]); }
					if(!isset($Ele[2]) OR $s==""){$s="Sin Datos"; }
					//else{$s=$Ele[2]; } //echo $s; exit;
					
					$r.= '<div class="subcolumns repite"><div class="c50l"><div class="subcl"><label class="resp">'.$l.'</label></div></div><div class="c50r"><div class="subcl bi"><label class="resp">'.$s.'</label></div></div></div>';
				}//foreach($Lug as $k => $v)
			}//($car!="VALOR VIDA")
			
			//Rubro indemnizado, monto, porcentaje son repetitivos.			
			$r.= '<div class="subcolumns repiteti"><div class="c35l"><div class="subcl"><label>Rubro Indemnizado</label></div></div><div class="c15l"><div class="subcl bi"><label>Monto</label></div></div><div class="c50r"><div class="subcl bi"><label>Porcentaje</label></div></div></div>';
			$Rub = explode("|",$rub);
			foreach($Rub as $k => $v){
				$ele = $v; //echo $ele; exit;
				$Ele = explode("&&",$ele);
				$ru = trim($Ele[0]); //rubro
				if(isset($Ele[1])){$mo = trim($Ele[1]); }//monto
				if(!isset($Ele[1]) OR $mo==""){$mo="Sin Datos"; } 
				if(isset($Ele[2])){
					$po = trim($Ele[2]);
					if($po!=""){$po.="%"; }
				}//porcentaje
				if(!isset($Ele[2]) OR $po==""){$po=" - "; } 
							
				$r.= '<div class="subcolumns repite"><div class="c35l"><div class="subcl"><label class="resp">'.$ru.'</label></div></div><div class="c15l"><div class="subcr bi"><label class="resp">'.$mo.'</label></div></div><div class="c50r"><div class="subcl bi"><label>'.$po.'</label></div></div></div>';
			}//foreach($Rub as $k => $v)

			//Observaciones;
			if($obs!=""){
				$r.= '<div class="subcolumns norepite"><div class="c100l"><div class="subcl"><label><br>'.$obs.'</label></div></div></div>';
			}
			$r.= '<div class="subcolumns norepite"><div class="c50l"><div class="subcr">&nbsp;</div></div><div class="c50r"><div class="subcr"><a onclick="editaRe(\''.$idr.'\')">Modificar Reclamante</a> &nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp; <a onclick="eliminaRe(\''.$idr.'\')">Eliminar Reclamante</a>&nbsp;&nbsp;</div></div></div></div>';
		}		
		$res->MoveNext();
	}//end while (!$res->EOF)*/
	return $r;
}

?>