<?php 

function armarFS($db,$re,$accion){	
	$fs = ""; $f=""; $s=""; $cs=0; //cantidad de sumarios del fallo
	$i=0; //cantidad de fallos cuando acción = listado
	
	if($accion=="listado"){
		$fs = '<table class="tablesorter">
			      <thead>
				  	 <tr>
					 	<th class="sorter-shortDate dateFormat-ddmmyyyy">Fecha</th>
      					<th>Causa</th>
						<th>Carátula</th>
						<th>Sumarios</th>
						<th>Subidos</th>
						
    				 </tr>
				 </thead>
				 <tbody>';
	
	} // $accion=="listado"
	
	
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
			$pos=22;
			if($pos!==false){$actor = substr(trim($caratula),0,$pos)."..."; }	
						
			$dif=0;
			if($fichados==0){
				$fichados = '<span class="rojo">'.$fichados.'</span>'; 
				$subidos = '<span class="rojo">'.$subidos.'</span>'; }
			if($fichados>0){
				$dif = $fichados - $subidos;
				if($dif==0){$subidos = '<span class="verde">'.$subidos.'</span>'; }				
				if($dif>0){$subidos = '<span class="naranja">'.$subidos.'</span>'; }
			}
						
			$fs.= '<tr onclick="editaF(\''.$idF.'\',\'elige\')">';
				$fs.= '<td>'.$fecha.'</td>';
				$fs.= '<td>'.$numero.'</td>';
				//$fs.= '<td  title="'.$caratula.'">'.$actor.'</td>';
				$fs.= '<td>'.$caratula.'</td>';
				$fs.= '<td>'.$fichados.'</td>';
				$fs.= '<td>'.$subidos.'</td>';
			$fs.= '</tr>';
		}//$accion=="listado"



//antes		
		if($accion=="antes"){
			$pos = stripos($caratula," ");
			if($pos!==false){$caratula = substr(trim($caratula),0,$pos)."..."; }			
			$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'elige\')">';
			$fs.= $fecha.' - '.$tribunal." - ".$numero.' - '.$caratula.'</a>';
			//$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'otraFecha\')"> + Misma Causa Distinta Fecha</a>';
		}//$accion=="antes"
	
//eligeF	
		if($accion=="eligeF"){ //echo $accion; exit;			
			$fs.= '<div id="f'.$idF.'" class="fallo">';
				$fs.= '<div class="row presubmenu">
							<div class="c100">
								 <div class="submenu">'; 								 
								 	$fs.= '<a href="#" onclick="salirF()">Cancelar</a>';
								 if($falloencc > 0){
									 $fs.= '<a class="nada">FALLO SUBIDO A BASE EXTERNA</a>';
								 }else{
									 $fs.= '<a href="#" onclick="eliminaF(\''.$idF.'\')">Eliminar Fallo</a>
									 		<a id="lmod" href="#" onclick="editaF(\''.$idF.'\',\'editaF\')">Modificar Fallo</a>';
								 }
								 $fs.= '</div>
							</div>
					  </div>';
			   $fs.= '<div class="row"><div class="c100 linea"><b>'.$numero.' - '.$caratula.'</b></div></div>';	
			   $fs.= '<div class="row"><div class="c100 linea"><span class="eti">Fecha:</span>'.$fecha.'</div></div>';
			   $fs.= '<div class="row"><div class="c100 linea"><span class="eti">Jueces:</span>'.$juez.'</div></div>';
			   $fs.= '<div class="row"><div class="c100 linea"><span class="eti">Ubicacion:</span>'.$ubicacion.'</div></div>';	
			   $fs.= '<div class="row"><div class="c100 linea"><span class="eti">Fallo:'.$idF.'</span></div></div>';	
			$fs.= '</div>';
		}//$accion=="eligeF"

// eligeS		
		if($accion == "eligeS"){
			$fs.= '<div id="s'.$idS.'" class="sumario">';
				$fs.= '<div class="row"><div class="c100 der linea"><span class="eti">Materia</span> '.$materia.'</div></div>';
				$fs.= '<div class="row"><div class="c100 izq linea">'.$voces.'</div></div>';
				$fs.= '<div class="row"><div class="c100 izq linea">'.$sumario.'</div></div>';
				$fs.= '<div class="row"><div class="c100 izq linea"><span class="eti">Sumario: '.$idS.'</span></div></div>';
				$fs.= '<div class="row"><div class="c100">';
					$fs.= '<div class="submenu">';
							if($estado == "S"){
								$fs.= '<a class="nada" >SUMARIO SUBIDO A BASE EXTERNA</a>';
							}else{
								
								$fs.= '<a href="#" 
										  onclick="buscaFS(\''.$idF.'\',\'\',\'\',\'\',\''.$idS.'\',\'\',\'\',\'\',\''.$tribunal.'\',\'editaS\')">';
								$fs.= 'Modificar</a> ';
								$fs.= '<a href="#" 
										  onclick="eliminaS(\''.$idF.'\',\''.$idS.'\')" >Eliminar</a> ';
								
							}// $estado == "S"
					$fs.= '</div>';
				$fs.= '</div></div>';
			$fs.= '</div>';
			
			
		}//$accion=="eligeS"
		
		
		$re->MoveNext();					
	}//while(!$re->EOF)	
	
//elige
	if($accion=="elige"){	
		//
//		$f.= '<div id="menuF"><ul>';
//		$f.= '<li><a href="#" onclick="salirF()">Cancelar</a></li>';
//		if($estado=="S"){
//			$f.= '<li><a class="naranja">Fallo Subido a Base de Datos Externa.</a></li>';
//		}else{
//			$f.= '<li><a href="#" onclick="eliminaF(\''.$idF.'\')">Eliminar Fallo</a></li>';
//			
//		}
//		$f.= '</ul><div style="clear:right; "></div>';
//		$f.= '</div><!--menuF-->';		
//		
//		$f.= '<div id="elFallo">';
//		$f.= '<div class="renglon2 negrita">'.$numero.' - '.$caratula.'</div>';
//		$f.= '<div class="renglon"><label>Fecha: </label>'.$fecha;
//		$f.= '<div class="renglon"><label>Jueces: </label>'.$juez.'</div>';		
//		$f.= '<div class="renglon"><label>Ubicaci&oacute;n: </label>'.$ubicacion.'</div>';		
//		$f.= '<div class="renglon"><label>Fallo: '.$idF.'</label></div>';
//		$f.= '</div><!--elFallo-->';
//		$fs = $f."@@";
//		$fs.= '<div id="menuS"><ul><li>';
//		$fs.= '<a onclick="lneoS(\''.$idF.'\')" href="#">Cargar Nuevo Sumario</a></li></ul>';
//		$fs.= '<div style="clear:right; "></div></div><!--menuS-->';
//		$fs.= '<div id="losSumarios"><div class="ficha"><label>Sumarios: '.$cs.'</label></div>';
//		$fs.= $s.'</div><!--losSumarios-->';
//				
	}//$accion=="elige"
	
	
	
	
	if($accion=="antes"){
		$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'otraFecha\')"> + Misma Causa Distinta Fecha</a>';
	}//$accion=="antes"
	
	if($accion=="listado"){
		
		$fs.= '</tbody></table>';
		
		$fs = $i."@@".$fs;
	}//$accion=="listado"
	//return utf8_encode($fs);	
	return $fs;	
}

?>