<?php 

function armarFS($db,$re,$accion){	
	$fs = ""; $f=""; $s=""; $cs=0; //cantidad de sumarios del fallo
	$i=0; //cantidad de fallos cuando acción = listado
	while(!$re->EOF){
		//cor_fallos
		$idF=""; $falloensc=""; $relacionados=""; $fecha=""; $expediente=""; $actor="";
		$magistrados=""; $sala=""; $competencia=""; $tipo=""; $libro=""; $fojas=""; $f_completo="";
		//cor_sumarios
		$idS=""; $materia=""; $voces=""; $texto=""; $fallo=""; $estado="";
		//		
		if(isset($re->fields['id'])){$idF = $re->fields['id']; }
		if(isset($re->fields['falloensc'])){$falloensc = $re->fields['falloensc']; }
		if(isset($re->fields['relacionados'])){$relacionados = $re->fields['relacionados']; }
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; $fecha = date("d/m/Y",strtotime($fecha)); }
		if(isset($re->fields['expediente'])){$expediente = $re->fields['expediente']; }		
		if(isset($re->fields['actor'])){$actor = $re->fields['actor']; }
		if(isset($re->fields['magistrados'])){$magistrados = $re->fields['magistrados']; }
		if(isset($re->fields['sala'])){$sala = $re->fields['sala']; }
		if(isset($re->fields['competencia'])){$competencia = $re->fields['competencia']; }
		
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['libro'])){$libro = $re->fields['libro']; }
		if(isset($re->fields['fojas'])){$fojas = $re->fields['fojas']; }		
		if(isset($re->fields['f_completo'])){$f_completo = $re->fields['f_completo']; }		
		//
		if(isset($re->fields['sumario'])){$idS = $re->fields['sumario']; } 
		if(isset($re->fields['materia'])){$materia = $re->fields['materia']; }
		if(isset($re->fields['voces'])){$voces = $re->fields['voces']; }
		if(isset($re->fields['texto'])){$texto = $re->fields['texto']; }			
		if(isset($re->fields['fallo'])){$fallo = $re->fields['fallo']; }		
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		
		
		$comp = ""; //echo $competencia;// exit;
		switch($competencia){
			//case "SC": $comp = "Suprema Corte"; break;
			case "S1": $comp = "Sala Primera"; break;
			case "S2": $comp = "Sala Segunda"; break;
			case "ORI": $comp = "Competencia Originaria"; break;
			case "REC": $comp = "Competencia Regursiva"; break;
		}
		$comp.= " - Suprema Corte de Justicia";
		
		//COUNT(sumensc)
		if(isset($re->fields['subidos'])){$subidos = $re->fields['subidos']; }
		
				
		if($accion=="editaS"){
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
			$fs = $idS."@@".$materia."@@".$todas."@@".$texto."@@".$fallo;
		}		
				
		if($accion=="editaF"){
			$fs = $idF."@@".$expediente."@@".$fecha."@@".$actor."@@".$magistrados."@@".$tipo."@@";
			$fs.= $libro."@@".$fojas."@@".$f_completo."@@".$competencia;		
		}//$accion=="editaF"
		
		if($accion=="listado"){
			$i++;
			//$pos = stripos($actor," ");
			$pos=24;
			if($pos!==false){
				$actor = substr(trim($actor),0,$pos)."..."; 
				//$act = '<a title="'.$actor'.">'.substr(trim($actor),0,$pos).'...</a>';
			
			}	
			if(trim($relacionados)==""){$long = 0; }
			else{
				$R = explode('-', $relacionados); 
				$long = count($R); 
			}
			$dif=0;
			if($long==0){
				$long = '<span class="rojo">'.$long.'</span>'; 
				$subidos = '<span class="rojo">'.$subidos.'</span>'; }
			if($long>0){
				$dif = $long - $subidos;
				if($dif==0){$subidos = '<span class="verde">'.$subidos.'</span>'; }
				
				if($dif>0){$subidos = '<span class="naranja">'.$subidos.'</span>'; }
			}
			
			$enlace = '<a href="#" onclick="editaF(\''.$idF.'\',\'elige\')">Ver</a>';
			$fs.= '<div class="subcolumns">';
			$fs.= '<div class="c15l"><div class="subc">'.$fecha.'</div></div>
			<div class="c15l"><div class="subc">'.$expediente.'</div></div>
			<div class="c30l"><div class="subcl">'.$actor.'</div></div>
			<div class="c15l"><div class="subc">'.$long.'</div></div>
			<div class="c15l"><div class="subc">'.$subidos.'</div></div>
			<div class="c10r"><div class="subcl">'.$enlace.'</div></div>';
			$fs.= '</div>';			
		}//$accion=="listado"
		
		if($accion=="antes"){
			$pos = stripos($actor," ");
			if($pos!==false){$actor = substr(trim($actor),0,$pos)."..."; }			
			$fs.= '<a href="#" onclick="editaF(\''.$idF.'\',\'elige\')">';
			$fs.= $fecha.' - '.$tipo.' - '.$expediente.' - '.$actor.'</a>';
		}//$accion=="antes"
		
		if($accion=="elige"){ //echo $accion; exit;
			if($idS>0){
				$cs++; //$cs=cantidad de sumrios del fallo
				$s.= '<div class="ficha">';
				$s.= '<div class="renglon derecha"><label>Materia: </label><span class="negrita">'.$materia.'</span></div>';
				$s.= '<div class="renglon negrita">'.$voces.'</div>'; 
				$s.= '<div class="renglon"><label>Texto: </label><br>'.$texto.'</div>'; //echo $s; exit;
				$s.= '<div class="renglon"><label>Sumario: '.$idS.'</label></div>';
				if($estado=="" OR $estado=="N"){
					$s.= '<div class="renglon derecha"><a href="#" ';
					$s.= 'onclick="buscaFS(\''.$fallo.'\',\'\',\'\',\'\',\'\',\''.$idS.'\',\'\',\'\',\'\',\'editaS\')" ';
					$s.= '>Modificar</a> ';
					$s.= '<a href="#" ';
					$s.= 'onclick="eliminaS(\''.$fallo.'\',\''.$idS.'\')" >Eliminar</a> ';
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
		$f.= '<div class="renglon2 negrita">'.$expediente.' - '.$actor.'</div>';
		$f.= '<div class="renglon"><label>Fecha: </label>'.$fecha;
		if(strtoupper($tipo)=="S"){$f.= ' - SENTENCIA'; }
		if(strtoupper($tipo)=="A"){$f.= ' - AUTO'; }
		if(strtoupper($tipo)=="CP"){$f.= ' - CORTE EN PLENO'; }
		if(strtoupper($tipo)=="P"){$f.= ' - PLENARIO'; }
		//$f.= ' - Sala: '.$sala.'</div>';
		$f.= " - ".$comp;
		$f.= '<div class="renglon"><label>Magistrados: </label>'.$magistrados.'</div>';		
		$f.= '<div class="renglon"><label>Ubicaci&oacute;n: </label>';
		$f.= 'L'.$libro.'-'.$fojas.'</div>';		
		$f.= '<div class="renglon"><label>Fallo: '.$idF.'</label></div>';
		$f.= '</div><!--elFallo-->';
		$fs = $f."@@";
		$fs.= '<div id="menuS"><ul><li>';
		$fs.= '<a onclick="lneoS(\''.$idF.'\')" href="#">Cargar Nuevo Sumario</a></li></ul>';
		$fs.= '<div style="clear:right; "></div></div><!--menuS-->';
		$fs.= '<div id="losSumarios"><div class="ficha"><label>Sumarios: '.$cs.'</label></div>';
		$fs.= $s.'</div><!--losSumarios-->';
				
	}//$accion=="elige"
	
if($accion=="listado"){
		$fs = $i."@@".$fs;
	}//$accion=="listado"
	
	return utf8_encode($fs);	
}
/*cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ";
		$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, "; 
		$sql.= "cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ";
		$sql.= "cor_fallos.existefallo, ";
		$sql.= "cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
		$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado
*/
		
?>