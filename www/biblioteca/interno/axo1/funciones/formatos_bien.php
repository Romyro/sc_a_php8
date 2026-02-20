<?php
function armar($db,$re,$ca,$accion,$campo,$dato){ //echo $campo; exit;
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
	
		
	//** $accion="editarR"  
		if($accion=="editarR"){
			$salida = $inventario."@@".$tipo."@@".$tomo."@@".$revista."@@".$titulo."@@".$tema."@@";
			$salida.= $autor."@@".$ubicaE."@@".$editorial."@@".$aaaa."@@".$paginas."@@".$isbn."@@";
			$salida.= $idR."@@".$mes."@@".$idE;
			return $salida; 
		}//($accion=="editar")
	
	
	//** $accion="doctrina"  
		if($accion=="doctrina" OR $accion=="alta"){	
			/// RESALTA BUSQUEDA	
			if($accion=="doctrina"){
				if($campo=="titulo" OR $campo=="todo"){
					if($titulo!=""){$titulo = resaltar($titulo,$dato); }
					if($in_titulo!=""){$in_titulo = resaltar($in_titulo,$dato); }
				}
				if($campo=="tema" OR $campo=="todo"){
					if($tema!=""){$tema = resaltar($tema,$dato); }
					if($in_tema!=""){$in_tema = resaltar($in_tema,$dato); }
				}
				///FIN RESALTA
			}
			
			if($idE!=$idE_antes){ $temario="";
				$ii++;
				if($campo!="inventario" AND $campo!="ubicacion"){
					if($idE_antes==""){$ejemplar = '<div id="T'.$ii.'" class="trabajo">Trabajo '.$ii.' de <span class="cantfinal"></span></div>'; 
					}else{$ejemplar = '</div><div id="T'.$ii.'" class="trabajo">Trabajo '.$ii.' de <span class="cantfinal"></span></div>'; }//($idE_antes=="")
				}//($campo!="inventario" AND $campo!="ubicacion")
				
				$ejemplar.= '<div class="ejemplar" id="E'.$idE.'"><div class="renglon"><label>'.strtoupper($tipo).'</label></div>';
				
				if($titulo!=""){$ejemplar.='<div class="titulo">'.strtoupper($titulo).'</div>';}
				if($tema!=""){$ejemplar.='<div class="renglon">'.strtoupper($tema).'</div>';}
				if($autor!=""){$a = "";
					$pos = strpos($autor, ";");
					if($pos !== false){
						$A = explode(";",$autor);					
						for($ia=0;$ia<count($A);$ia++){
							if($a==""){$a.= '<a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
							else{$a.= ' - <a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
						}//for
					}//if($pos....
					else{
						$a = '<a onclick="desdeLink(\'autor\',\''.$autor.'\')">'.trim($autor).'</a>'; 
					}
					$ejemplar.='<div class="renglon"><label>Autor: </label>'.$a.'</div>';			
					
				}
				if($ej_observaciones!=""){$ejemplar.='<div class="renglon"><label>Observaci&oacute;n: '.$ej_observaciones.'</label></div>'; }	
						
				if($unidades>1){
					if($editorial!=""){$ejemplar.='<div class="renglon"><label>Editorial: </label>'.$editorial.'</div>'; }	
					$ejemplar.= duplicados($db,$idE,$unidades);				
				}else{				
					$unidad = '<div class="unidad" id="U'.$inventario.'"><label>Inv.: </label>';
					if($accion=="doctrina" AND $campo!="inventario"){
						$unidad.= '<a onclick="desdeLink(\'inventario\',\''.$inventario.'\')">'.$inventario.'</a> | ';
					}else{$unidad.= $inventario.' | '; }
					
					if($editorial!=""){$unidad.='<label>Editorial: </label>'.$editorial.' | ';}
					if($paginas!=""){$unidad.='<label>P&aacute;gs. </label>'.$paginas.' | ';}
					if(strtoupper($tipo)=="REVISTA"){
						if($revista!=""){$unidad.= '<label>Revista N&ordm; </label>'.$revista.' | '; }
						else{if($tomo!=""){$unidad.= '<label>Tomo: </label>'.$tomo.' | '; }}
					}	
					if($aaaa!=""){$unidad.='<label>A&ntilde;o: </label>'.$aaaa.' | ';}
					if($edicion!=""){$unidad.='<label>Edici&oacute;n: </label>'.$edicion.' | ';}
					$unidad.='<label>Ubica.: </label>'.$ubicaE;
					$unidad.='</div>';	
					if($accion=="doctrina"){$unidad.= '<div class="renglon">&nbsp;</div>'; }
					
					if($accion=="alta"){
						$unidad.= '<div ><a onclick="agregarI(\''.$idE.'\',\'\',\''.$inventario.'\')">Agregar Temario</a></div>';
					}			
					$ejemplar.= $unidad;													
				}//($unidades>1)
				
			}//($idE!=$idE_antes)
			if($idE==$idE_antes){$ejemplar=""; }
					
			//echo "idE: ".$idE." idI: ".$idI." idI_antes: ".$idI_antes."<br>"; //exit;
			
			//if($idI_antes==="" AND $idI>1){$temario = '<div class="puntos">********</div>'; }
			//else{$temario="";}
			if(($idI!=$idI_antes) AND $idI>1){ 
				if($accion=="doctrina" AND $campo=="inventario"){
					//$temario = '<div class="puntos">********</div>';					
				}else{$temario=""; }
				$temario.= '<div class="indice" id="I'.$idI.'">';
				if($in_titulo!=""){$temario.= '<div class="renglon"><b>'.strtoupper($in_titulo).'</b></div>'; } 
				if($in_tema!=""){$temario.='<div class="renglon"><label>Tema: </label>'.strtoupper($in_tema).'</div>'; }
				
				if($in_autor!=""){$a = "";
					$pos = strpos($in_autor, ";");
					if($pos !== false){
						$A = explode(";",$in_autor);					
						for($ia=0;$ia<count($A);$ia++){
							if($a==""){$a.= '<a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
							else{$a.= ' - <a onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
						}//for
					}//if($pos....
					else{
						$a = '<a onclick="desdeLink(\'autor\',\''.$in_autor.'\')">'.trim($in_autor).'</a>'; 
					}
					$temario.='<div class="renglon"><label>Autor: </label>'.$a.'</div>';								
				}				
				$temario.= '<div class="renglon"><label>P&aacute;g.: </label>'.$pagina.'</div>';		
				$temario.='</div>';			
			}else{
				if(trim($idI)===""){$temario=""; }
			}//($idI!=$idI_antes)				
				
			$idE_antes = $idE;
			$inv_antes = $inventario;					
			$idI_antes = $idI; 
			$salida.= $ejemplar.$temario;		
					
		}//$accion=="doctrina" OR $accion=="alta"
		//** Fin $accion="doctrina" 
		
		$re->MoveNext();			
	}//while(!$re->EOF)	
	if($accion=="alta"){
		$salida.= '<div ><a onclick="agregarI(\''.$idE.'\',\'\',\''.$inventario.'\')">Agregar Temario</a></div>';
	}			
	
	$salida.='</div>';
	
//echo $ejemplar; //exit;
	return ($ii.'@@'.$salida); 	
}

function resaltar($cadena,$busca){
	$A = array('á','é','í','ó','ö','ú','ü','Á','É','Í','Ó','Ö','Ú','Ü');
	$S = array('a','e','i','o','o','u','u','A','E','I','O','O','U','U');
	$cadena = trim($cadena);
	$cadena = strtoupper($cadena);
	$cadena = str_replace(chr(ord('ñ')),'Ñ',$cadena);
	$cadena = str_replace($A,$S,$cadena);
	$V = explode(" ",$busca);
	$L = count($V); 
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = trim(strtoupper($V[$j]));
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';	//echo "Patron: ".$patron."<br>";
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
			//echo "<br>encontrado: ".$encontrado."<br>";
			if($encontrado){
				//print "Se han encontrado $encontrado coincidencias.<br>";
				foreach($coincidencias[0] as $coincide){
					//print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";										
					$v1 = "/".$coincide[0]."/";
					$v2 = ' <span style="background-color:#F0F3F7;font-size:inherit;">';
					$v2.= trim($coincide[0]).'</span>';
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				//print "<pre>"; print_r($coincidencias); print "</pre>\n";
			}//else{print "No se han encontrado coincidencias.<br>"; }						
		}//if(strlen($V[$j])>2)
	}//for
	return $cadena;
}





/*function armarEjemplar($db,$re,$ca,$accion,$inv,$campo){	
	$ej=""; $idEant=""; $un=""; 
	$idUant=""; $salida=""; $in="";
	$idIant=""; 
	$cantUni=0;
	$n = 0; $t=0; 
	
	if($accion=="Busmostrar"){$dato = strtoupper($inv); }//en este caso $inv corresponde al string de busqueda o sea el dato
	if($accion=="levantar"){$accion="mostrar"; }
	//echo $dato; exit;
	while(!$re->EOF){			
		$idE=""; $tipo=""; $tomo=""; $titulo=""; $tema=""; $autor=""; $editorial="";
		$unidades=""; $isbn=""; $invenMZ=""; $revista="";
		
		if(isset($re->fields['id_ejemplar'])){$idE = $re->fields['id_ejemplar']; }		
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['tomo'])){$tomo = $re->fields['tomo']; }
		if(isset($re->fields['titulo'])){$titulo = $re->fields['titulo']; }
		if(isset($re->fields['tema'])){$tema = $re->fields['tema']; }
		if(isset($re->fields['autor'])){$autor = $re->fields['autor']; }
		if(isset($re->fields['editorial'])){$editorial = $re->fields['editorial']; }
		if(isset($re->fields['unidades'])){$unidades = $re->fields['unidades']; }
		if(isset($re->fields['isbn'])){$isbn = $re->fields['isbn']; }		
		if(isset($re->fields['invenMZ'])){$invenMZ = $re->fields['invenMZ']; }
		if(isset($re->fields['revista'])){$revista = $re->fields['revista']; }
				
		$idU=""; $ubicacion=""; $estado=""; $observa=""; $aaaa=""; $paginas="";
		$invU = "";	$edicion="";
		
		if(isset($re->fields['id_unidad'])){$idU = $re->fields['id_unidad']; }
		if(isset($re->fields['ubicacion'])){$ubicacion = $re->fields['ubicacion']; }
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		if(isset($re->fields['observa'])){$observa = $re->fields['observa']; }
		if(isset($re->fields['aaaa'])){$aaaa = $re->fields['aaaa']; }
		if(isset($re->fields['paginas'])){$paginas = $re->fields['paginas']; }
		if(isset($re->fields['edicion'])){$edicion = $re->fields['edicion']; }		
		if(isset($re->fields['inventario'])){$invU = $re->fields['inventario']; }
		
		$idI=""; $a_autor=""; $in_titulo=""; $pagina=""; $temaI="";
		
		if(isset($re->fields['id_indice'])){$idI = $re->fields['id_indice']; }
		if(isset($re->fields['a_autor'])){$a_autor = $re->fields['a_autor']; }
		if(isset($re->fields['in_titulo'])){$in_titulo = $re->fields['in_titulo']; }		
		if(isset($re->fields['pagina'])){$pagina = $re->fields['pagina']; }
		if(isset($re->fields['temaI'])){$temaI = $re->fields['temaI']; }
	
		if($accion=="editar"){
			$ej = $idE."@@".$invU."@@".$tipo."@@".$titulo."@@".$tema."@@".$autor."@@".$editorial."@@";
			$ej.= $edicion."@@".$tomo."@@".$aaaa."@@".$paginas."@@".$ubicacion."@@".$isbn."@@";
			$ej.= $observa;
			$un = "";
		}//($accion=="editar")
	
		/// RESALTA BUSQUEDA
		if($accion=="Busmostrar"){
			if($campo=="autor" OR $campo=="todo"){
				if($autor!=""){$autor = resaltar($autor,$dato);}
				if($a_autor!=""){$a_autor = resaltar($a_autor,$dato); }
			}
			if($campo=="titulo" OR $campo=="todo"){
				if($titulo!=""){$titulo = resaltar($titulo,$dato); }
				if($in_titulo!=""){$in_titulo = resaltar($in_titulo,$dato); }
			}
			if($campo=="tema" OR $campo=="todo"){
				if($tema!=""){$tema = resaltar($tema,$dato); }
				if($temaI!=""){$temaI = resaltar($temaI,$dato); }
			}
		}//$accion=="Busmostrar")
		/// Fin Resalta
		
		if($accion=="mostrar" OR $accion=="Busmostrar"){		
			if($idE != $idEant){//echo "idE: $idE - idEant: $idEant -";
				if($accion=="Busmostrar"){
					$n++;			//echo $n; //exit;
					//$un="";		
					if($idEant==""){
						if($campo!="inventario" AND $campo !="ubicacion"){
							$ej = '<br><div class="navega">Resultado: '.$n.' de '.$ca.' | <a href="#arriba" title="Subir">Subir</a></div>';
						}
						$ej.= '<div class="cuadro">';	
					}else{
						$ej = '</div>';
						if($campo!="inventario" AND $campo !="ubicacion"){
							$ej.= '<br><div class="navega">Resultado: '.$n.' de '.$ca.' | <a href="#arriba" title="Subir">Subir</a></div>';
						}
						$ej.= '<div class="cuadro">';	
					}//($idEant=="")
				}//($accion=="Busmostrar")
				
				$ej.= '<div id="e_'.$idE.'" class="Ejemplar">';
				$ej.= '<div class="datos"><label>'.strtoupper($tipo).'</label></div>';
				if($titulo!=""){					
					$ej.= '<div class="datos"><span  class="titulo">'.$titulo.'</span></div>'; }				
				if($tema!=""){$ej.= '<div class="datos"><label>Tema:</label> <span  class="titulo">'.$tema.'</span></div>'; }
				if($autor!=""){$ej.= '<div class="datos"><label>Autor:</label>&nbsp;<span class="dato">'.$autor.'</span></div>'; }
				if($editorial!=""){$ej.= '<div class="datos"><label>Editorial:</label>&nbsp;<span class="dato">'.$editorial.'</span></div>'; }				
				
				if($accion=="mostrar"){
					$ejMas = '<div class="datos derecha">';
					$ejMas.= '<a onclick="agregaT(\'altaT\',\''.$idE.'\')">Agregar Tema</a>';
					$ejMas.= ' - ';
					$ejMas.= '<a onclick="agregaD(\''.$idE.'\',\''.$unidades.'\',\''.$ubicacion.'\',\''.$aaaa.'\',\''.$paginas.'\',\''.$edicion.'\')">Agregar Duplicado</a></div>';
					$ej = $ejMas.$ej;
				}//($accion=="mostrar")
										
				$idEant = $idE;				
				$in = "";				
				$salida.= $ej;
			}//if($idE != $idEant)			
			
			//Unidadb
			//echo "idU ".$idU." idUAnt ".$idUant."<br>"; 			
			if($idU != $idUant){
				$cantUni++; //echo "c: ". $cantUni; //exit;
				//echo $campo; exit;
				//if($accion=="Busmostrar" AND $campo=="inventario"){$un=""; }
				if($accion=="Busmostrar" AND $campo=="todo"){$un=""; }
				if($cantUni==2 AND $accion!="Busmostrar"){$un.='<div class="datos"><label>DUPLICADO/S</label></div>'; }
				$un.= '<div class="linea" id="u_'.$idU.'" class="Unidad">';
				$un.= '<label>Inv.: </label><span class="dato">'.$invU.'</span>';				
				
				if($tomo!="" AND $tomo!=0 AND strtoupper($tipo)!= "REVISTA"){
					$un.='&nbsp; | &nbsp;<label>Tomo: </label><span class="dato">'.$tomo.'</span>'; }
				if($edicion!=""){
					$un.= '&nbsp; | &nbsp;<label>Edici&oacute;n: </label><span class="dato">'.$edicion.'</span>'; }
				if($aaaa!="0000" AND $aaaa!=""){$un.= '&nbsp; | &nbsp;<label>A&ntilde;o: </label><span class="dato">'.$aaaa.'</span>'; }
				
				
				if($revista!=""){$un.= '&nbsp; | &nbsp;<label>Rev. N&deg;&nbsp;&nbsp;</label><span class="dato">'.$revista.'</span>'; }
				
				if($paginas>0){$un.= '&nbsp; | &nbsp;<label>P&aacute;gs.: </label><span class="dato">'.$paginas.'</span>'; }
				$un.= '&nbsp; | &nbsp;<label>Ubica.: </label><span class="dato">'.$ubicacion.'</span>';							
				$un.= '</div>';
				//$un.= '<div class="datos"></div>';
				
				if($accion=="mostrar"){//mb=modificacion baja
					$un.= '<div id="mb'.$idU.'" class="datos derecha"><a onclick="buscar(\'editar\',\'\','.$invU.','.$unidades.')">Modificar</a>';
					$un.= ' - <a onclick="actualizaD(\'borraD\','.$idE.','.$invU.','.$unidades.')">Eliminar</a>'; 
					$un.= '</div>';
				}
				$idUant = $idU;
				$salida.= $un; //echo "<br>SALIDA: ".$salida."<br>";
			}//($idU != $idUant)
			
			//Temario (índice)
			if(($pagina>0) AND ($idIant != $idI)){	//$t++;		
				$in ='<div id="i_'.$idI.'" class="indice">';
			    if(($accion=="mostrar") OR (isset($campo) AND $campo == "inventario")){
					$t++;
					$in.='<div class="canT">Tema  '.$t.' de '.($ca - 1).'</div>';  
				}
				
			    $in.='<div class="texto">';
				$in.='<div class="datos"></div>';
				$in.='<div class="datos"><label>P&aacute;gina: </label><span class="dato">'.$pagina.'</span></div>'; 		
				if($in_titulo!=""){$in.='<div class="datos"><label>T&iacute;tulo: </label><span class="dato">'.$in_titulo.'</span></div>'; }
				if($temaI!=""){$in.='<div class="datos"><label>Tema: </label><span class="dato">'.$temaI.'</span></div>'; }
				if($a_autor!=""){$in.='<div class="datos"><label>Autor: </label><span class="dato">'.$a_autor.'</span></div>'; }				
						
				$in.='</div></div>';		
				$salida.= $in;
				$idIant = $idI;
			}//($pagina>0)
		}//($accion=="mostrar")
		
		$re->MoveNext();			
	}//while(!$re->EOF)	
	//echo $n; exit;		
	if($accion=="Busmostrar"){return $salida; }
	if($accion=="mostrar"){
		$s = $ej.$un.$in;
		return $s; }
	if($accion=="editar"){return $ej.$un; }
	//else{return $ej.$un; }	
}


function armarUnidad($db,$re,$ca,$accion,$inv){
	$un="";
	while(!$re->EOF){		
		
		$idU=""; $ubicacion=""; $estado=""; $observa=""; $aaaa=""; $paginas="";
		$invU = "";
		if(isset($re->fields['id_unidad'])){$idU = $re->fields['id_unidad']; }
		if(isset($re->fields['ubicacion'])){$ubicacion = $re->fields['ubicacion']; }
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		if(isset($re->fields['observa'])){$observa = $re->fields['observa']; }
		if(isset($re->fields['aaaa'])){$tema = $re->fields['aaaa']; }
		if(isset($re->fields['paginas'])){$paginas = $re->fields['paginas']; }
		if(isset($re->fields['edicion'])){$isbn = $re->fields['edicion']; }		
		if(isset($re->fields['inventario'])){$invU = $re->fields['inventario']; }
		
		if($accion=="mostrar"){			
				
		}//($accion=="mostrar")
	
		$re->MoveNext();			
	}//while(!$re->EOF)			
	return $un;
}

function armarIndice($db,$res,$can,$accion){
	$in=''; 	$i = 0;
	while(!$res->EOF){
		$i++;
		$idE = $res->fields['id_ejemplar'];
		$idi = $res->fields['id_indice'];
		$aut= $res->fields['a_autor'];
		$tit = $res->fields['in_titulo'];
		$tem = $res->fields['tema'];
		$pag = $res->fields['pagina'];
		if($accion=="mostrar" OR $accion=="editar" OR $accion=="Busmostrar"){
			$in.='<div id="i_'.$idi.'" class="indice">';
			$in.='<div class="canT">Tema  '.$i.' de '.$can.'</div>'; 
			$in.='<div class="texto">';
			if($pag>0){$in.='<label>P&aacute;gina: </label><span class="dato">'.$pag.'</span><br>'; }
			if($tit!=""){$in.='<label>T&iacute;tulo: </label><span class="dato">'.strtoupper($tit).'</span><br>'; }
			if($tem!=""){$in.='<label>Tema: </label><span class="dato">'.strtoupper($tem).'</span><br>'; }
			if($aut!=""){$in.='<label>Autor: </label><span class="dato">'.strtoupper($aut).'</span><br>'; }
			//if($accion=="editar"){$in.="<b>Modificar</b>"; }
			
			if($accion=="mostrar"){
				$in.= '<div class="derecha"><a ';
				$in.= 'onclick="editaT(\''.$idE.'\',\''.$idi.'\',\''.$aut.'\',\''.$tit.'\',\''.$tem.'\',\''.$pag.'\')">Modificar</a> - ';
				$in.= '<a onclick="abmI(\'borraT\',\''.$idE.'\',\''.$idi.'\')">Eliminar</a>';
				$in.= '</div>';
			}//($accion=="mostrar")
			$in.='</div></div>';			
		}//($accion=="mostrar" OR $accion=="editar")
		
		$res->MoveNext();			
	}//while(!$res->EOF)
				
	return $in;	
}




//echo sinacentos("estó és uná pruébÁ");
function sinacentos($cadena){
	$A = array('á','é','í','ó','ö','ú','ü','Á','É','Í','Ó','Ö','Ú','Ü');
	$S = array('a','e','i','o','o','u','u','A','E','I','O','O','U','U');
	$cadena = str_replace($A,$S,$cadena);	
	return $cadena;
}

function armarAutor($db,$res,$can,$accion){//echo $accion; exit;
	$apenom=""; $autores="";
	$apenom="";
	while(!$res->EOF){//echo "ENTRO"; exit;
		$id_autor = $res->fields['id_autor']; 
		$apellido = $res->fields['apellido']; $apellido=trim($apellido); $apellido=strtoupper($apellido);
		$nombre = $res->fields['nombre']; $nombre = trim($nombre); $nombre = ucwords($nombre);
		$apenom = $apellido.", ".$nombre;
		$linkE = '<a onclick="edita(\''.$id_autor.'\',\''.$apenom.'\')">Modificar</a>';
		$linkB = '<a onclick="borra(\''.$id_autor.'\',\''.$apenom.'\')">Eliminar</a>';
		
		if($accion=="todos" OR $accion=="busca"){
			$autores.=  '<li id="a'.$id_autor.'">'.$apenom.'&nbsp;&nbsp; &nbsp;&nbsp;';
			$autores.=  $linkE.'&nbsp;&nbsp; - &nbsp;&nbsp;'.$linkB.'</li>';
		}
		
		if($accion=="listar"){
			//$autores.= '<li id="a'.$id_autor.'">'.$apenom.'&nbsp;&nbsp; &nbsp;&nbsp;';			
			//$autores.= '<a onclick="eligeA(\''.$id_autor.'\',\''.$apenom.'\')">Seleccionar</a></li>';
			$autores.= '<li id="a'.$id_autor.'">';
			$autores.= '<a onclick="eligeA(\''.$id_autor.'\',\''.$apenom.'\',\'\')">'.$apenom.'</a></li>';
		}
		
		if($accion=="modifica"){
			$autores.= '<li class="exitosa">MODIFICACIÓN EXITOSA</li>';
			$autores.= '<li>'.$apenom.'</li>';
		}
		$res->MoveNext();			
	}//while(!$res->EOF)			
	$autores = '<ul id="ulaut">'.$autores.'</ul>'; 
	return $autores;
}

//Directores o Coordinadores
function armarAutorDC($db,$res,$can,$accion){//echo $accion; exit;
	$apenom=""; $autores="";
	$apenom="";
	while(!$res->EOF){//echo "ENTRO"; exit;
		$id_autor = $res->fields['id_autor']; 
		$apellido = $res->fields['apellido']; $apellido=trim($apellido); $apellido=strtoupper($apellido);
		$nombre = $res->fields['nombre']; $nombre = trim($nombre); $nombre = ucwords($nombre);
		$apenom = $apellido.", ".$nombre;
				
				
		if($accion=="listarD"){
			$autores.= '<li id="a'.$id_autor.'">';
			$autores.= '<a onclick="eligeA(\''.$id_autor.'\',\''.$apenom.'\',\''.$accion.'\')">'.$apenom.' (Director)</a></li>';
		}
		
		if($accion=="listarC"){
			$autores.= '<li id="a'.$id_autor.'">';
			$autores.= '<a onclick="eligeA(\''.$id_autor.'\',\''.$apenom.'\',\''.$accion.'\')">'.$apenom.' (Coordinador)</a></li>';
		}
		
		if($accion=="listarI"){
			$autores.= '<li id="a'.$id_autor.'">';
			$autores.= '<a onclick="eligeA(\''.$id_autor.'\',\''.$apenom.'\',\''.$accion.'\')">'.$apenom.'</a></li>';
		}
		
		
		$res->MoveNext();			
	}//while(!$res->EOF)			
	$autores = '<ul id="ulaut">'.$autores.'</ul>'; 
	return $autores;
}

function armarEditorial($db,$res,$can,$accion){//echo $accion; exit;
	$editoriales="";
	while(!$res->EOF){//echo "ENTRO"; exit;
		$id_editorial = $res->fields['id_editorial']; 
		$editorial = $res->fields['editorial']; $editorial=trim($editorial); $editorial=strtoupper($editorial);
		$linkM = '<a onclick="edita(\''.$id_editorial.'\',\''.$editorial.'\')">Modificar</a>';
		$linkB = '<a onclick="borra(\''.$id_editorial.'\',\''.$editorial.'\')">Eliminar</a>';
		if($accion=="todos" OR $accion=="busca"){
			$editoriales.=  '<li id="e'.$id_editorial.'">'.$editorial.'&nbsp;&nbsp; &nbsp;&nbsp;';
			$editoriales.=  $linkM.'&nbsp;&nbsp; - &nbsp;&nbsp;'.$linkB.'</li>';
		}
		
		if($accion=="listar"){
			$editoriales.= '<li id="e'.$id_editorial.'">';
			$editoriales.= '<a onclick="eligeE(\''.$id_editorial.'\',\''.$editorial.'\')">'.$editorial.'</a></li>';
		
		}
		
		if($accion=="modifica"){
			$editoriales.= '<li class="exitosa">MODIFICACIÓN EXITOSA</li>';
			$editoriales.= '<li>'.$editorial.'</li>';
		}		
		$res->MoveNext();			
	}//while(!$res->EOF)			
	$editoriales = '<ul id="uleditoriales">'.$editoriales.'</ul>'; 	
	return $editoriales;
}

*/


?>


