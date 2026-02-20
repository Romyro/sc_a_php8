<?php
function armar($db,$re,$ca,$accion,$campo){ //echo $campo; exit;
	//en el caso $accion="doctrina" $ca = $can_aux
	//echo $ca; exit;
	$idE_antes=""; $inv_antes=""; $idI_antes=""; $salida=""; $resultado=""; 
	$ejemplar="";
	$unidad=""; $unidadD="";
	$temario="";
	$ii=0;
	$prueba="";
	while(!$re->EOF){			
		// axo_ejemplares: id_ejemplar, inventario, tipo, tomo, revista, titulo, tema, autor, 
		// editorial, aaaa, paginas, unidades, isbn, invenMZ, ej_observaciones, ej_fealta
		$idE=""; $tipo=""; $tomo=""; $revista=""; $titulo=""; $tema=""; $autor=""; $ubicaE="";
		$editorial=""; $aaaa=""; $paginas=""; $unidades=""; $isbn=""; $invenMz="";
		$ej_observaciones=""; $idR=""; $mes="";
		if(isset($re->fields['id_ejemplar'])){$idE = $re->fields['id_ejemplar']; }		
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['tomo'])){$tomo = $re->fields['tomo']; }
		if(isset($re->fields['revista'])){$revista = $re->fields['revista']; }
		if(isset($re->fields['titulo'])){$titulo = $re->fields['titulo']; }
		if(isset($re->fields['tema'])){$tema = $re->fields['tema']; }
		if(isset($re->fields['autor'])){$autor = $re->fields['autor']; }		
		if(isset($re->fields['ubica'])){$ubicaE = $re->fields['ubica']; }
		if(isset($re->fields['editorial'])){$editorial = $re->fields['editorial']; }
		if(isset($re->fields['aaaa'])){$aaaa = $re->fields['aaaa']; } //echo $aaaa; exit;
		if(isset($re->fields['paginas'])){$paginas = $re->fields['paginas']; }
		if(isset($re->fields['unidades'])){$unidades = $re->fields['unidades']; }
		if(isset($re->fields['isbn'])){$isbn = $re->fields['isbn']; }		
		if(isset($re->fields['invenMZ'])){$invenMZ = $re->fields['invenMZ']; }
		if(isset($re->fields['ej_observaciones'])){$ej_observaciones = $re->fields['ej_observaciones']; }
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; }
		if(isset($re->fields['mes'])){$mes = $re->fields['mes']; }
		// axo_unidades: id_unidad, inventario, id_ejemplar, ubicacion, estado, un_fealta, un_febaja,
		// motivo, observa, edicion	
		$idU=""; $inventario=""; $ubicacion=""; $estado=""; $observa=""; $edicion="";
		if(isset($re->fields['id_unidad'])){$idU = $re->fields['id_unidad']; }	
		if(isset($re->fields['inventario'])){$inventario = $re->fields['inventario']; }
		if(isset($re->fields['ubicacion'])){$ubicacion = $re->fields['ubicacion']; }
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		if(isset($re->fields['observa'])){$observa = $re->fields['observa']; }
		if(isset($re->fields['edicion'])){$edicion = $re->fields['edicion']; }	
	
		// axo_indices: id_indice, id_ejemplar, inventario, in_autor, in_titulo, in_tema, pagina,
		// in_fealta, mfnMZ
		$idI=""; $in_autor=""; $in_titulo=""; $in_tema=""; $pagina="";
		if(isset($re->fields['id_indice'])){$idI = $re->fields['id_indice']; }
		if(isset($re->fields['in_autor'])){$in_autor = $re->fields['in_autor']; }
		if(isset($re->fields['in_titulo'])){$in_titulo = $re->fields['in_titulo']; }	
		if(isset($re->fields['in_tema'])){$in_tema = $re->fields['in_tema']; }	
		if(isset($re->fields['pagina'])){$pagina = $re->fields['pagina']; }
		//v_axo
		$idEI=""; $idEU="";
		if(isset($re->fields['idEI'])){$idEI = $re->fields['idEI']; }
		if(isset($re->fields['idEU'])){$idEI = $re->fields['idEU']; }
		
// ******************************************************************************	
//** $accion = "editarR" 
// ******************************************************************************	

		if($accion=="editarR"){
			$salida = $inventario."@@".$tipo."@@".$tomo."@@".$revista."@@".$titulo."@@".$tema."@@";
			$salida.= $autor."@@".$ubicaE."@@".$editorial."@@".$aaaa."@@".$paginas."@@".$isbn."@@";
			$salida.= $idR."@@".$mes."@@".$idE;
			return $salida; 
		}//($accion=="editar")
		
// ******************************************************************************	
//** $accion = "doctrina" 
// ******************************************************************************	
		if($accion=="doctrina"){

	// **************************************************************************
	// ** $campo = "inventario"
			if($campo=="inventario"){				
				$ejemplar = '<div class="trabajo">Trabajos: '.$ca.'</div>'; 
				$ejemplar.= '<div class="ejemplar" id="E'.$idE.'">';
				$ejemplar.= armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE);
				if($ca>1){$ejemplar.= armaIndice($db,$re,$ca,$accion,$campo); }			
				$ejemplar.= '</div>'; //cierra id="E'.$idE			
			}//($campo=="inventario")
			
	// **************************************************************************
	// ** $campo != "inventario"			
			if($campo != "inventario"){				
				if($idE==$idE_antes){$ej=""; }
				if($idE!=$idE_antes){ 
					$ii++;
					if($ii==1){$ej = ""; }
					if($ii>1){$ej = '</div>'; }
					$ej.= '<div id="T'.$ii.'" class="trabajo">Trabajo '.$ii.' de <span class="cantfinal">'.$ca.'</span></div>';
					$ej.= '<div class="ejemplar" id="E'.$idE.'">';
					$ej.= armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE);													
				}//($idE!=$idE_antes)				
								
				$temario="";
				if(($idI!=$idI_antes) AND $idI>1){ 
					$temario.= armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$campo);					
				}
				
				$idE_antes = $idE;
				if($idE!=$idE_antes){$ej.= '</div>'; }
				$idI_antes = $idI;				
				$ejemplar.= $ej.$temario;
				
			}//$campo!="inventario"			
		}//($accion=="doctrina")				
		$re->MoveNext();			
	}//while(!$re->EOF)		
	return ($ii.'@@'.$ejemplar); 			
}


function armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE){

	$ej=""; $unidad="";
	$ej.= '<div class="renglon"><label>'.strtoupper($tipo).'</label></div>';
	if($titulo!=""){$ej.='<div class="titulo">'.strtoupper($titulo).'</div>'; }
	if($tema!=""){$ej.='<div class="renglon">'.strtoupper($tema).'</div>'; }
	if($autor!=""){
		$a = "";
		$pos = strpos($autor, ";");
		if($pos !== false){
			$A = explode(";",$autor);					
			for($ia=0;$ia<count($A);$ia++){
				if($a==""){$a.= '<a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
				else{$a.= ' - <a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
			}//for
		}else{
			$a = '<a onclick="desdeLink(\'autor\',\''.$autor.'\')">'.trim($autor).'</a>'; 
		}//($pos !== false)		
		$ej.='<div class="renglon"><label>Autor: </label>'.$a.'</div>';								
	}//if($autor!="")
	if($ej_observaciones!=""){$ej.='<div class="renglon"><label>Observaci&oacute;n: '.$ej_observaciones.'</label></div>'; }			
	if($unidades>1){
		if($editorial!=""){$ej.='<div class="renglon"><label>Editorial: </label>'.$editorial.'</div>'; }	
		$ej.= duplicados($db,$idE,$unidades);
	}else{//($unidades>1)
		$unidad ='<div class="unidad" id="U'.$inventario.'"><label>Inv.: </label>';
		if($campo!="inventario"){
			$unidad.= '<a href="#" onclick="desdeLink(\'inventario\',\''.$inventario.'\')">'.$inventario.'</a> | ';
		}else{$unidad.= $inventario.' | ';	}//($campo!="inventario")
		
		if($editorial!=""){$unidad.='<label>Editorial: </label>'.$editorial.' | '; }
		if($paginas!=""){$unidad.='<label>P&aacute;gs. </label>'.$paginas.' | ';}
		if(strtoupper($tipo)=="REVISTA"){
			if($revista!=""){$unidad.= '<label>Revista N&ordm; </label>'.$revista.' | '; }
			else{if($tomo!=""){$unidad.= '<label>Tomo: </label>'.$tomo.' | '; }}					
		}
		if($aaaa!=""){$unidad.='<label>A&ntilde;o: </label>'.$aaaa.' | ';}
		if($edicion!=""){$unidad.='<label>Edici&oacute;n: </label>'.$edicion.' | ';}
		$unidad.='<label>Ubica.: </label>'.$ubicaE;
		$unidad.='</div>';	//cierra <div class="unidad" id="U'.$inventario>	
	}//($unidades>1)
		
	$ej.= $unidad.'<div class="renglon">&nbsp;</div>';
	return $ej;			
}

function armaIndice($db,$r,$c,$accion,$campo){
	$tema="";
	$i=1;	
	while(!$r->EOF){
		$idI=""; $in_autor=""; $in_titulo=""; $in_tema=""; $pagina="";
		if(isset($r->fields['id_indice'])){$idI = $r->fields['id_indice']; }
		if(isset($r->fields['in_autor'])){$in_autor = $r->fields['in_autor']; }
		if(isset($r->fields['in_titulo'])){$in_titulo = $r->fields['in_titulo']; }	
		if(isset($r->fields['in_tema'])){$in_tema = $r->fields['in_tema']; }	
		if(isset($r->fields['pagina'])){$pagina = $r->fields['pagina']; }	
		
		$tema.= armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$campo);
		
		$r->MoveNext();			
	}//while(!$r->EOF)	
	//$tema.= '<div class="renglon">&nbsp;</div>';
	return $tema;
}

function armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$campo){
	$te="";
	$i=1;	
	$te.= '<div class="indice" id="I'.$idI.'">';
	
	if($campo=="inventario"){
		//$te.= '<div class="renglon">&nbsp;</div>'; $i++;			
	}
		
	if($in_titulo!=""){		
		$te.= '<div class="renglon">';
		$te.= '<div class="subcolumns">';
		$te.= '<div class="c89l">';
		$te.= '<div class="intitulo">';
		$te.= $in_titulo;			
		$te.= '</div>'; // Cierra class="intitulo"		
		$te.= '</div>'; // Cierra class="c90l"			
		$te.= '<div class="c11r">';	
		$te.= '<div class="der"><label>P&aacute;g. </label>'.$pagina.'</div>';		
		$te.= '</div>'; // Cierra class="c10r"			
		$te.= '</div>'; // Cierra class="subcolumns"			
		$te.= '</div>'; // Cierra class="renglon"
	} //($in_titulo!="")
		
	if($in_tema!=""){				
		$te.= '<div class="renglon">';
		$te.= '<div class="subcolumns">';
		$te.= '<div class="c89l">';
		$te.= '<div class="normal"><label>Tema: </label>';
		$te.= $in_tema;		
		$te.= '</div>'; // Cierra class="normal"				
		$te.= '</div>'; // Cierra class="c90l"			
		$te.= '<div class="c11r">&nbsp;</div>'; 
		$te.= '</div>'; // Cierra class="subcolumns"			
		$te.= '</div>'; // Cierra class="renglon"
	}
			
	if($in_autor!=""){
		$a = "";
		$pos = strpos($in_autor, ";");
		if($pos !== false){
			$A = explode(";",$in_autor);					
			for($ia=0;$ia<count($A);$ia++){
				if($a==""){$a.= '<a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
				else{$a.= ' - <a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
			}//for
		}else{
			$a = '<a onclick="desdeLink(\'autor\',\''.$in_autor.'\')">'.trim($in_autor).'</a>'; 
		}//($pos !== false)		
		$te.='<div class="renglon"><label>Autor: </label>'.$a.'</div>';								
	}//if($autor!="")		
	
	$te.='</div>';	//cierra <div class="indice" id="I'.$idI.'">		
	$te.= '<div class="renglon">&nbsp;</div>';
	return $te;
}



/*
function armaIndiceBIEN($db,$r,$c,$accion,$campo){	$temario=""; 
	$i=1;	
	while(!$r->EOF){
		$idI=""; $in_autor=""; $in_titulo=""; $in_tema=""; $pagina="";
		if(isset($r->fields['id_indice'])){$idI = $r->fields['id_indice']; }
		if(isset($r->fields['in_autor'])){$in_autor = $r->fields['in_autor']; }
		if(isset($r->fields['in_titulo'])){$in_titulo = $r->fields['in_titulo']; }	
		if(isset($r->fields['in_tema'])){$in_tema = $r->fields['in_tema']; }	
		if(isset($r->fields['pagina'])){$pagina = $r->fields['pagina']; }	
		$temario.= '<div class="indice" id="I'.$idI.'">';
		
		if($campo=="inventario"){
			$temario.= '<div class="trabajo">Trabajo:&nbsp; '.$i.' / '.$c.'</div>'; 
			$i++;
		}
		
		if($in_titulo!=""){$temario.= '<div class="renglon">'.$in_titulo.'</div>'; } 
		if($in_tema!=""){$temario.='<div class="renglon"><label>Tema: </label>'.$in_tema.'</div>'; }
		if($in_autor!=""){
			$a = "";
			$pos = strpos($in_autor, ";");
			if($pos !== false){
				$A = explode(";",$in_autor);					
				for($ia=0;$ia<count($A);$ia++){
					if($a==""){$a.= '<a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
					else{$a.= ' - <a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
				}//for
			}else{
				$a = '<a onclick="desdeLink(\'autor\',\''.$in_autor.'\')">'.trim($in_autor).'</a>'; 
			}//($pos !== false)		
			$temario.='<div class="renglon"><label>Autor: </label>'.$a.'</div>';								
		}//if($autor!="")
		$temario.= '<div class="renglon"><label>P&aacute;g.: </label>'.$pagina.'</div>';				
		$temario.='</div>';	//cierra <div class="indice" id="I'.$idI.'">		
		$r->MoveNext();			
	}//while(!$r->EOF)	
	return $temario;
}
*/
function sinAcentos($cadena){
	$A = array('á','é','í','ó','ö','ú','ü','Á','É','Í','Ó','Ö','Ú','Ü');
	$S = array('a','e','i','o','o','u','u','A','E','I','O','O','U','U');
	$cadena = str_replace($A,$S,$cadena);	
	return $cadena;
}




?>


