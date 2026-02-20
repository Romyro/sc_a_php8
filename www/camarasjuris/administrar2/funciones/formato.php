<?php 

function armarFS($db,$re,$accion){	
	$fs = ""; $f=""; $s=""; $cs=0; //cantidad de sumarios del fallo
	$i=0; //cantidad de fallos cuando acción = listado
	$F=""; $S=""; $FS=""; //$cants=0;
	while(!$re->EOF){
		//cam_fallos
		$idF=""; $tribunal=""; $fecha=""; $numero=""; $caratula="";
		$juez=""; $www=""; $ubicacion=""; $falloencc=""; 		
		//cam_sumarios
		$idS=""; $materia=""; $voces=""; $sumario=""; $sumencc=""; $estado="";
		//		
		if(isset($re->fields['id_fallo'])){$idF = $re->fields['id_fallo']; }
		if(isset($re->fields['tribunal'])){$tribunal = $re->fields['tribunal']; }
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; $fecha = date("d/m/Y",strtotime($fecha)); }
		if(isset($re->fields['numero'])){$numero = $re->fields['numero']; }		
		if(isset($re->fields['caratula'])){$caratula = $re->fields['caratula']; }
		if(isset($re->fields['juez'])){$juez = $re->fields['juez']; }
		if(isset($re->fields['www'])){$www = $re->fields['www']; }
		if(isset($re->fields['ubicacion'])){$ubicacion = $re->fields['ubicacion']; }
		if(isset($re->fields['falloencc'])){$falloencc = $re->fields['falloencc']; }	
		//
		if(isset($re->fields['id_sumario'])){$idS = $re->fields['id_sumario']; } 
		if(isset($re->fields['materia'])){$materia = $re->fields['materia']; }
		if(isset($re->fields['voces'])){$voces = $re->fields['voces']; }
		if(isset($re->fields['sumario'])){$sumario = $re->fields['sumario']; }			
		if(isset($re->fields['sumencc'])){$sumencc = $re->fields['sumencc']; }		
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		//
		//COUNT(cam_sumarios.id_sumario) AS fichados
		//COUNT(cam_sumarios.sumencc)  AS subidos
		$fichados=0; $subidos=0;
		if(isset($re->fields['fichados'])){$fichados = $re->fields['fichados']; }
		if(isset($re->fields['subidos'])){$subidos = $re->fields['subidos']; }

///mostrarFS
		if($accion=="mostrarFS"){
			
			$F = '<div class="menuF">';
				$F.= '<a onClick="salirF()">Cancelar</a>';
				if($falloencc!=""){$F.= '<a class="naranja">Fallo Subido a Base Externa</a>'; }
				else{
					$F.= '<a onClick="eliminarF(\''.$idF.'\')">Eliminar Fallo</a>';
					$F.= '<a onClick="editarF(\''.$idF.'\',\'editarF\')">Modificar Fallo</a>';
				}				
			$F.= '</div>';	
			$F.= '<div class="fallo">';		
			$F.= '<div class="renglon1">'.$numero.' - '.$caratula.'</div>';
			$F.= '<div class="renglon"><span class="eti">Fecha: </span>'.$fecha.'</div>';
			$F.= '<div class="renglon"><span class="eti">Jueces: </span>'.$juez.'</div>';		
			$F.= '<div class="renglon"><span class="eti">Ubicaci&oacute;n: </span>'.$ubicacion.'</div>';		
			$F.= '<div class="renglon"><span class="eti">Fallo: '.$idF.'</span></div>';	
			$F.= '</div>';		
			$F.= '<a class="neoS" onclick="lneoS(\''.$idF.'\')">Cargar Nuevo Sumario</a>';
			
			$i++;
			$S.= '<div class="sumario">';
			$S.= '<div class="renglon">'.$materia.'</div>';
			$S.= '<div class="renglon">'.$voces.'</div>';
			$S.= '<div class="renglon"><span class="eti">Texto</span></div>';
			$S.= '<div class="renglon">'.$sumario.'</div>';					
			$S.= '</div>';		
		}//$accion=="mostrarFS"			
					
//////////////////////////////////////////////////////////////////////////////////////////////////////
		
		
		$re->MoveNext();					
	}//while(!$re->EOF)	




	
		



	if($accion=="mostrarFS"){$FS = $F.'<div >Sumarios: '.$i.'</div>'.$S; }
	return utf8_encode($FS);

}

?>