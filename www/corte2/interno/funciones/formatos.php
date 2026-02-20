<?php
function armarSumarios($db,$result,$accion){	
	$s="";//sumario
	while(!$result->EOF){
		$sumario = $result->fields['sumario'];	
		$fallo = $result->fields['fallo'];	
		$voces = $result->fields['voces'];	
		$texto = $result->fields['texto']; $texto = trim($texto);	
		$materia = $result->fields['materia'];	
		$sumensc = $result->fields['sumensc'];	
		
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
			$s = $sumario."@@".$fallo."@@".$todas."@@".$texto."@@".$materia."@@".$sumensc;		
		}//($accion=="editar")
		
		if($accion=="alta" OR $accion=="asociado"){
	//materia
			$s.='<div class="tipo">'.$materia.'</div>';	
	//voces
			$s.='<div class="expte">'.$voces.'</div>'; 
	//sumario
			if($texto!=""){$s.= '<div class="linea">'.$texto.'</div>'; }
		}//($accion=="alta" OR $accion=="asociado") 
			
		if($accion=="alta"){
		//Botones de Edicion
			$s.= '<div class="datoSF">';
			$s.= '<label>Sumario: '.$sumario.'</label>';
			$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$s.= '<label>Fallo: '.$fallo.'</label>';		
			$s.= '</div>';
			$s.= '<div class="lineaS">';
			if($sumensc>0){
				$s.= '<span class="subido">Sumario No Modificable. Subido a Base de Datos Externa.</span>';
			}else{
				$s.= '<a href="#" title="Modificar" onclick="editarS(\''.$sumario.'\')">Modificar Sumario</a>';
				$s.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
				$s.= '<a href="#" title="Borrar" onclick="borrarS(\''.$sumario.'\')">Eliminar Sumario</a>';	
			}
				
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
		$fa = $result->fields['id'];	//if($accion=="alta2"){echo "entro. id: ".$id; exit; }
		$fe = $result->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
		$nu = $result->fields['expediente']; //echo $nu; return;
		$ca = $result->fields['actor']; 	
		$ju = $result->fields['magistrados'];
		$sa = $result->fields['sala'];
		$ti = $result->fields['tipo'];
		$li = $result->fields['libro'];
		$fo = $result->fields['fojas'];
		//$tr = $result->fields['tribunal'];
		//$ub = $result->fields['ubicacion'];
		$ww = $result->fields['f_completo'];
		$al = $result->fields['alta'];
		$ip = $result->fields['ip'];		
		//$falloensc = "";
		$falloensc = $result->fields['falloensc'];	 //nos indica el campo fallo de la tabla sc_fallos
				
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
			//id
			if($fa!=""){$f.='<div class="linea"><label>Fallo </label><label id="idF">'.$fa.'</label><label>:</label><label id="falloensc">'.$falloensc.'</label></div>'; }
		}//($accion=="alta"
		
		if($accion=="alta" OR $accion=="asociado"){		
			//f_completo
			if($ww!=""){
				$f.='<div class="lineaF">';
				$f.= '<a href="'.$ww.'" target="_blank">Fallo Completo</a></div>'; 
			}					
			//$f.= "@@".$id;
		}//($accion=="alta" OR $accion=="asociado")
		
		if($accion=="editar"){
			$f = $fa."@@".$ti."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$li."@@".$fo."@@".$ww."@@".$sa."@@".$ip."@@".$falloensc;
		}//($accion=="editar")
		
		
		
		
		
		/*
		if($accion=="listar"){
			//Botones de Edicion
			$f.= '<div class="lineaTop">';
			$f.= '<div class="subcolumns"><div class="c30l">';
			$f.= '<label>Fallo: </label><span id="id">'.$id.'</span>';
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
		//f_completo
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
<?php
// Comprobar existencia del fallo en sc_fallos
function existeFallo($db,$numero,$fecha){
	$c=0; $f=0;
	$s = "SELECT * FROM sc_fallos WHERE fecha = '".$fecha."' ";
	$s.= "AND expediente LIKE '".$numero."' "; //echo $sql; exit;		
	$r = $db->Execute($s) or die("Error in: $s. " . $db->ErrorMsg());
	$c = $r->RecordCount(); //echo $can; exit;
	if($c>0){$f=$r->fields['fallo']; }
	return $f;	
}

function modiFensc($db,$caratula,$juez,$tipo,$libro,$fojas,$f_completo,$ip,$sala,$alta,$falloensc){	
	$c=0; $sala=""; $afecta=0; $ef="";
	if($f_completo!=""){$ef="w"; }
	$s = "UPDATE sc_fallos SET actor = '$caratula', magistrados = '$juez', ";
	$s.= "tipo = '$tipo', libro = '$libro', fojas = '$fojas', web = '$f_completo', ";
	$s.= "alta = '$alta', ip = '$ip', existefallo = '$ef', sala = '$sala' "; 
	$s.= "WHERE fallo = '$falloensc'"; //echo $sql4; exit;
	$r = $db->Execute($s) or die("Error en consulta: $s. " . $db->ErrorMsg());	
	$afecta = $db->Affected_Rows();			
	return $afecta;
}

//Si no existe el fallo lo grabamos en sc_fallos
function altaFensc($db,$tribunal,$fecha,$numero,$caratula,$juez,$tipo,$libro,$fojas,$f_completo,$ip,$sala,$alta){
	$f=0; $c=0; $sala=""; $afecta=0; $ef="";
	if($f_completo!=""){$ef="w"; }
	//Buscar fallo mayor
	$s = "SELECT * FROM sc_fallos WHERE id = (SELECT MAX(id) FROM sc_fallos)";
	$r = $db->Execute($s) or die("Error in: $s. " . $db->ErrorMsg());
	$c = $r->RecordCount();
	$f = $r->fields['fallo'];	
	$f++;	//echo $f; exit;	
	$s2 = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, web, alta, ip, existefallo) ";
	$s2.= "VALUES('$f', '$fecha', '$numero', '$caratula', '$juez', '$tribunal', '$sala', '1', '$tipo', '$libro', '$fojas', '$f_completo', '$alta', '$ip', '$ef')";	//echo $s2; exit;
	$r2 = $db->Execute($s2) or die("ERROR en: $s2." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows(); //echo $afecta; exit;	
	if($afecta==1){return $f; }
	else{return $afecta; }
}




?>