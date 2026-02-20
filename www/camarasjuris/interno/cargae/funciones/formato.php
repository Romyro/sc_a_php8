<?php 

function armarFS($db,$re,$accion){	
	$fs = ""; $f=""; $s=""; $cs=0; //cantidad de sumarios del fallo
	$i=0; //cantidad de fallos cuando acción = listado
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
		if(isset($re->fields['falloencc'])){$falloensc = $re->fields['falloencc']; }	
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
//editaS			
		if($accion=="editaS"){
			//echo "<br>idS: ".$idS;
			//echo "<br>materia: ".$materia;
			//echo "<br>voces: ".$voces;
			//echo "<br>sumario: ".$sumario;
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
			$fs = $idS."@@".$materia."@@".$todas."@@".$sumario."@@".$idF;
		}		//($accion=="editaS")
		
//editaF			
		if($accion=="editaF" OR $accion=="otraFecha"){
			$fs = $idF."@@".$tribunal."@@".$fecha."@@".$numero."@@".$caratula."@@".$juez."@@".$www."@@";
			$fs.= $ubicacion."@@".$falloencc;		
		}//$accion=="editaF"
		
//listado
	
		if($accion=="listado"){
			$i++;
			//$pos = stripos($actor," ");
			$pos=22;
			if($pos!==false){
				$actor = substr(trim($caratula),0,$pos)."...";  
				//$act = '<a title="'.$actor'.">'.substr(trim($actor),0,$pos).'...</a>';			
			}	
			
			//if($fichados==0){$long = 0; }
			//else{$long = $fichados;	}
			
			$dif=0;
			if($fichados==0){
				$fichados = '<span class="rojo">'.$fichados.'</span>'; 
				$subidos = '<span class="rojo">'.$subidos.'</span>'; }
			if($fichados>0){
				$dif = $fichados - $subidos;
				if($dif==0){$subidos = '<span class="verde">'.$subidos.'</span>'; }
				
				if($dif>0){$subidos = '<span class="naranja">'.$subidos.'</span>'; }
			}
			
			//$enlace = '<a href="#" onclick="editaF(\''.$idF.'\',\'elige\')">Ver</a>';
			$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'elige\')">';
			$fs.= '<div class="subcolumns">';
			$fs.= '<div class="c15l"><div class="subc">'.$fecha.'</div></div>
			<div class="c15l"><div class="subc">'.$numero.'</div></div>
			<div class="c30l"><div class="subcl" title="'.$caratula.'">'.$actor.'</div></div>
			<div class="c15l"><div class="subc">'.$fichados.'</div></div>
			<div class="c15l"><div class="subc">'.$subidos.'</div></div>
			<div class="c10r"><div class="subcl">Ver</div></div>';
			$fs.= '</div></a>';			
		}//$accion=="listado"



//antes		
		if($accion=="antes"){
			$pos = stripos($caratula," ");
			if($pos!==false){$caratula = substr(trim($caratula),0,$pos)."..."; }			
			$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'elige\')">';
			$fs.= $fecha.' - '.$tribunal." - ".$numero.' - '.$caratula.'</a>';
			//$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'otraFecha\')"> + Misma Causa Distinta Fecha</a>';
		}//$accion=="antes"
	
//elige	
		if($accion=="elige"){ //echo $accion; exit;
			if($idS>0){
				$cs++; //$cs=cantidad de sumarios del fallo
				$s.= '<div class="ficha">';
				$s.= '<div class="renglon derecha"><label>Materia: </label><span class="negrita">'.$materia.'</span></div>';
				$s.= '<div class="renglon negrita">'.$voces.'</div>'; 
				$s.= '<div class="renglon"><label>Texto: </label><br>'.$sumario.'</div>'; //echo $s; exit;
				$s.= '<div class="renglon"><label>Sumario: '.$idS.'</label></div>';
				if($estado=="" OR $estado=="N"){
					$s.= '<div class="renglon derecha"><a href="#" ';
					$s.= 'onclick="buscaFS(\''.$idF.'\',\'\',\'\',\'\',\''.$idS.'\',\'\',\'\',\'\',\''.$tribunal.'\',\'editaS\')" ';
					//buscaFS(idF,fecha,numero,caratula,idS,materia,voces,sumario,tribunal,accion)
					$s.= '>Modificar</a> ';
					$s.= '<a href="#" ';
					$s.= 'onclick="eliminaS(\''.$idF.'\',\''.$idS.'\')" >Eliminar</a> ';
					$s.= '<a href="#ancla">Arriba</a></div>';
				}
				if($estado=="S"){
					$s.= '<div class="renglon derecha"><span class="naranja negrita">Sumario Subido a Base de Datos Externa.</span></div>';
				}
				$s.='</div><!--class="ficha"-->';
			}//($idS>0)
		}//$accion=="elige"
		
								
		$re->MoveNext();					
	}//while(!$re->EOF)	
	
//elige
	if($accion=="elige"){		
		$f.= '<div id="menuF"><ul>';
		$f.= '<li><a href="#" onclick="salirF()">Cancelar</a></li>';
		if($estado=="S"){
			$f.= '<li><a class="naranja">Fallo Subido a Base de Datos Externa.</a></li>';
		}else{
			$f.= '<li><a href="#" onclick="eliminaF(\''.$idF.'\')">Eliminar Fallo</a></li>';
			$f.= '<li><a id="lmod" href="#" onclick="editaF(\''.$idF.'\',\'editaF\')">Modificar Fallo</a></li>';
		}
		$f.= '</ul><div style="clear:right; "></div>';
		$f.= '</div><!--menuF-->';		
		
		$f.= '<div id="elFallo">';
		$f.= '<div class="renglon2 negrita">'.$numero.' - '.$caratula.'</div>';
		$f.= '<div class="renglon"><label>Fecha: </label>'.$fecha;
		$f.= '<div class="renglon"><label>Jueces: </label>'.$juez.'</div>';		
		$f.= '<div class="renglon"><label>Ubicaci&oacute;n: </label>'.$ubicacion.'</div>';		
		$f.= '<div class="renglon"><label>Fallo: '.$idF.'</label></div>';
		$f.= '</div><!--elFallo-->';
		$fs = $f."@@";
		$fs.= '<div id="menuS"><ul><li>';
		$fs.= '<a onclick="lneoS(\''.$idF.'\')" href="#">Cargar Nuevo Sumario</a></li></ul>';
		$fs.= '<div style="clear:right; "></div></div><!--menuS-->';
		$fs.= '<div id="losSumarios"><div class="ficha"><label>Sumarios: '.$cs.'</label></div>';
		$fs.= $s.'</div><!--losSumarios-->';
				
	}//$accion=="elige"
	if($accion=="antes"){
		$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'otraFecha\')"> + Misma Causa Distinta Fecha</a>';
	}//$accion=="antes"
	
	if($accion=="listado"){
		$fs = $i."@@".$fs;
	}//$accion=="listado"
	//return utf8_encode($fs);	
	return $fs;	
}

?>