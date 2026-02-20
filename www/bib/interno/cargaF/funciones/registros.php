<?php

function sonRegistros($db,$re,$ca,$accion){
	
	$sale = "";
	
	if($accion == "busca" OR $accion=="libre"){$sale = '<div class="cantidad">Coincidencias: '.$ca.'</div>'; }
	
	while(!$re->EOF){ // jc2_fallos
		// fecha,numero,caratula,juez,instancia,circunscripcion,tipo,materia,voces,texto,web,alta,ip
		
		$idF = $subido = 0;
		$fecha = $numero = $caratula = $juez = $instancia = $cir = $tipo = $materia = $voces = $texto = $web = $alta = $ip = "";
		$usuario = "";
		
		
		if(isset($re->fields['id_fallo'])){$idF = $re->fields['id_fallo']; } 
		if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields['numero'])){$numero = $re->fields['numero']; }
		if(isset($re->fields['caratula'])){$caratula = $re->fields['caratula']; }
		if(isset($re->fields['juez'])){$juez = $re->fields['juez']; }
		if(isset($re->fields['instancia'])){$instancia = $re->fields['instancia']; }
		if(isset($re->fields['circunscripcion'])){$cir = $re->fields['circunscripcion']; }
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['materia'])){$materia = $re->fields['materia']; }
		if(isset($re->fields['voces'])){$voces = $re->fields['voces']; }
		if(isset($re->fields['texto'])){$texto = $re->fields['texto']; }
		if(isset($re->fields['web'])){$web = $re->fields['web']; }
		if(isset($re->fields['alta'])){$alta = $re->fields['alta']; }
		if(isset($re->fields['ip'])){$ip = $re->fields['ip']; }
		if(isset($re->fields['subido'])){$subido = $re->fields['subido']; }
		if(isset($re->fields['usuario'])){$usuario = $re->fields['usuario']; }
		
		
		if($accion == "antes"){
			$sale = trim($caratula);
		}
		
		if($accion == "subir"){ 
			$sale = subirFallo($db,$idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$subido,$usuario,$accion);
		}
		
		if($accion == "alta" OR $accion == "modifica"){
			$sale = verFallo($idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$subido,$usuario,$accion);
		} // $accion == "alta"
		
		if($accion == "busca"){
			$sale.= verFallo($idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$subido,$usuario,$accion);
		} // $accion == "alta"
		
		if($accion == "libre"){
			$sale.= verFallo($idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$subido,$usuario,$accion);
		}
				
		if($accion == "listAll" OR $accion == "subidos"){
			$sale.= verFallo($idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$subido,$usuario,$accion);
		}
		
		if($accion == "edita" AND $ca == 1){
			$V = array();
			$todas = ""; 
			
			if($voces!=""){
				$pos = strpos($voces, "-");
				if($pos !== false){$V = explode("-", $voces); }
				else{array_push($V,trim($voces)); }	
				
				for ($i=0; $i<count($V); $i++){
					$v = trim($V[$i]);
					$todas.= '<div id="'.$v.'">'.$v.'&nbsp;&nbsp;&nbsp;';
					$todas.= '<a onclick="subeT(\''.$v.'\')" class="sube" title="Subir"><i class="far fa-caret-square-up"></i> Subir</a>';
					$todas.= '&nbsp;&nbsp;';	
					$todas.= '<a onclick="sacaT(\''.$v.'\')" class="saca" title="Eliminar"><i class="far fa-minus-square"></i> Borrar</a>';
					$todas.= '</div>';  
				}
			
			} // $voces!=""
			
			
			$sale = $idF."@@".$materia."@@".$todas."@@".$texto."@@".$numero."@@".$caratula."@@".$fecha."@@";
			$sale.= $tipo."@@".$instancia."@@".$cir."@@".$juez."@@".$web;
		}
		$re->MoveNext();	
	} // while
	
	return $sale;

}
?>