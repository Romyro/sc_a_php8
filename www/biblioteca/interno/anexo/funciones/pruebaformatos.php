<?php
function armarEditorial($db,$re,$ca,$accion){
	$salida = '<select id="sEditorial">';
	$salida.= '<option value ="0">Seleccionar...</option>';
	
	while(!$re->EOF){	
		$salida.= '<option value="'.trim($re->fields['editorial']).'">';
		$salida.= trim($re->fields['editorial']).'</option>';
		$re->MoveNext();			
	}//while
	$salida.= '</select>';
	return $salida;
}


function armar($db,$re,$ca,$accion,$campo,$dato){ //echo $campo; exit;
	//en el caso $accion="doctrina" $ca = $can_aux
	//echo $ca; exit;
	//echo $accion; exit;
    //	echo "ca: ".$ca."<br>accion: ".$accion."<br> campo: ".$campo."<br>dato: ".$dato."<br>"; exit;
	$idE_antes=""; $inv_antes=""; $idI_antes=""; $salida=""; $resultado=""; 
	$ejemplar="";
	$unidad=""; $unidadD="";
	$temario="";
	$ii=0; $jj=0;

	$cantE = 0;
	$cantI = 0;
	$E = ""; // Ejemplar/es
	$I = ""; // Indice/s
	$auxilio = 0;
	while(!$re->EOF){		$auxilio++;	
		// axo_ejemplares: id_ejemplar, inventario, tipo, tomo, revista, titulo, tema, autor, 
		// editorial, aaaa, paginas, unidades, isbn, invenMZ, ej_observaciones, ej_fealta
		$idE=""; $inventario=""; $tipo=""; $tomo=""; $revista=""; $titulo=""; $tema=""; $autor=""; $ubicaE="";
		$editorial=""; $aaaa=""; $paginas=""; $unidades=""; $isbn=""; $invenMz="";
		$ej_observaciones=""; $idR=""; $mes=""; $edicion="";
		if(isset($re->fields['id_ejemplar'])){$idE = $re->fields['id_ejemplar']; }		
		if(isset($re->fields['inventario'])){$inventario = $re->fields['inventario']; }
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
		if(isset($re->fields['edicion'])){$edicion = $re->fields['edicion']; }	
		// axo_unidades: id_unidad, inventario, id_ejemplar, ubicacion, estado, un_fealta, un_febaja,
		// motivo, observa, edicion	
		/*$idU=""; $inventario=""; $ubicacion=""; $estado=""; $observa=""; $edicion="";
		if(isset($re->fields['id_unidad'])){$idU = $re->fields['id_unidad']; }	
		if(isset($re->fields['inventario'])){$inventario = $re->fields['inventario']; }
		if(isset($re->fields['ubicacion'])){$ubicacion = $re->fields['ubicacion']; }
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		if(isset($re->fields['observa'])){$observa = $re->fields['observa']; }
		if(isset($re->fields['edicion'])){$edicion = $re->fields['edicion']; }	*/
		// axo_indices: id_indice, id_ejemplar, inventario, in_autor, in_titulo, in_tema, pagina, tema
		// in_fealta, mfnMZ
		$idI=""; $in_autor=""; $in_titulo=""; $in_tema=""; $pagina=""; $in_mas="";
		if(isset($re->fields['id_indice'])){$idI = $re->fields['id_indice']; }
		if(isset($re->fields['in_autor'])){$in_autor = $re->fields['in_autor']; }
		if(isset($re->fields['in_titulo'])){$in_titulo = $re->fields['in_titulo']; }	
		if(isset($re->fields['in_tema'])){$in_tema = $re->fields['in_tema']; }	
		if(isset($re->fields['pagina'])){$pagina = $re->fields['pagina']; }
		if(isset($re->fields['mas'])){$in_mas = $re->fields['mas']; }
		//v_axo
		$idEI=""; $idEU="";
		if(isset($re->fields['idEI'])){$idEI = $re->fields['idEI']; }
		if(isset($re->fields['idEU'])){$idEI = $re->fields['idEU']; }
		
	
// ******************************************************************************	
//** $accion = "doctrina"
// ******************************************************************************	
		if($accion=="doctrina"){
			
			if($idE_antes != $idE){
				if($idE_antes != ""){$E.= '</div>'; }
				
				$cantE++;
				
				$E.= '<div id="E'.$idE.'" class="ejemplar">';
				$E.= '<div class="eti">'.$auxilio.' / '.$ca.'</div>';
				//$E.= '<div>'.$cantE.'</div>';
				$E.= '<div class="renglon"><span class="eti">'.$tipo.'</span></div>';
				$E.= '<div class="titulo">'.$titulo.'</div>';
					
				if($autor!=""){
					$a = ""; 
					$pos = strpos($autor, ";");
					if($pos !== false){
						$A = explode(";",$autor);					
						for($ia=0;$ia<count($A);$ia++){
							$pos1 = strpos(trim($A[$ia]), "(");						
							if($pos1 !== false){$autor2 = substr(trim($A[$ia]), 0, $pos1-1); }
							else{$autor2 = trim($A[$ia]); }								
							if($a==""){$a.= '<a href="#" onclick="desdeLink(\'autor\',\''.$autor2.'\')">'.trim($A[$ia]).'</a>'; }
							else{$a.= ' - <a href="#" onclick="desdeLink(\'autor\',\''.$autor2.'\')">'.trim($A[$ia]).'</a>'; }
						}//for
					}else{
						$a = '<a href="#" onclick="desdeLink(\'autor\',\''.$autor.'\')">'; 
						$a.= trim($autor).'</a>'; 			
					}//($pos !== false)		
				
					$E.='<div class="renglon"><span class="eti">Autor: </span>'.$a.'</div>';								
				}//if($autor!="")
				
				//if($unidades > 1){$E.= '<div class="renglon"><span class="eti">Existen '.$unidades.' ejemplares </span></div>'; }	
				$E.= '<div class="renglon unidad" id="U'.$inventario.'">';
				$E.= '<span class="eti">Inv.: </span>';
				//if($campo!="inventario"){
				$E.= '<a href="#" onclick="desdeLink(\'inventario\',\''.$inventario.'\')">'.$inventario.'</a>'; 
				//}
				//else{$E.= $inventario; }							
				if($editorial!=""){$E.=' | <span class="eti">Editorial: </span>'.$editorial; }				
				if(strtoupper($tipo)=="LIBRO"){
					if($tomo!=""){$E.= ' | <span class="eti">Tomo: </span><b>'.$tomo.'</b>'; }
				}
								
				if(strtoupper($tipo)=="REVISTA"){
					if($revista!=""){$E.= ' | <span class="eti">Revista N&ordm; </span>'.$revista; }
					else{if($tomo!=""){$E.= ' | <span class="eti">Tomo: </span>'.$tomo; }}					
				}
				if($aaaa!=""){$E.=' | <span class="eti">A&ntilde;o: </span>'.$aaaa;}
				if($edicion!=""){$E.=' | <span class="eti">Edici&oacute;n: </span>'.$edicion;}
				if($paginas!=""){$E.=' | <span class="eti">P&aacute;gs. </span>'.$paginas;}
				$E.= '</div>';
				
				if($unidades>1){
					$E.= '<div class="renglon"><span class="eti">';
					if($unidades == 2){$E.= "Existe Otro Ejemplar"; }
					if($unidades > 2){$E.= 'Existen '.($unidades - 1).' ejemplares más'; }
					$E.='</span></div>';	
					//if($campo==="inventario"){
						$sq01 = "SELECT * FROM axo_unidades WHERE id_ejemplar = $idE ";
						$sq01.= "AND uni_inventario NOT LIKE '".$inventario."' ";
						$sq01.= "ORDER BY uni_inventario ASC ";
						$re01 = $db->Execute($sq01) or die("ERROR en: $sq01." . $db->ErrorMsg());
						$ca01 = $re01->RecordCount(); //echo $ca01; //exit;	
						if($ca01>0){
							while(!$re01->EOF){	
								$idU=""; $uni_inventario=""; $uni_ubicacion=""; $estado=""; $observa=""; $uni_edicion=""; $uni_aaaa="";
								if(isset($re01->fields['id_unidad'])){$idU = $re01->fields['id_unidad']; }	
								if(isset($re01->fields['uni_inventario'])){$uni_inventario = $re01->fields['uni_inventario']; }
								if(isset($re01->fields['uni_ubicacion'])){$uni_ubicacion = $re01->fields['uni_ubicacion']; }
								if(isset($re01->fields['estado'])){$estado = $re01->fields['estado']; }
								if(isset($re01->fields['observa'])){$observa = $re01->fields['observa']; }
								if(isset($re01->fields['uni_edicion'])){$uni_edicion = $re01->fields['uni_edicion']; }	
								if(isset($re01->fields['uni_aaaa'])){$uni_aaaa = $re01->fields['uni_aaaa']; }	
								if($uni_aaaa === "" AND $aaaa != ""){$uni_aaaa = $aaaa; }
								$E.= '<div class="renglon" id="U'.$uni_inventario.'">';
								$E.= '<span class="eti">Inv.: </span>';
								//if($campo!="inventario"){//
								$E.= '<a href="#" onclick="desdeLink(\'inventario\',\''.$uni_inventario.'\')">'.$uni_inventario.'</a>'; //}
								//else{$E.= $uni_inventario; }
								if($uni_aaaa!=""){$E.=' | <span class="eti">A&ntilde;o: </span>'.$uni_aaaa;}
								if($uni_edicion!=""){$E.=' | <span class="eti">Edici&oacute;n: </span>'.$uni_edicion;}	
								
								$E.= '</div>';
								$re01->MoveNext();
							}//while
						}//($ca01>0)				
				}//$unidades>1
				
				if($ej_observaciones!=""){$E.='<div class="renglon observa"><span class="eti">Observaci&oacute;n:</span>'.$ej_observaciones.'</div>'; }			
				
			}//($idE!=$idE_antes)		
			//$E.= '<div class="eti">'.$auxilio.'</div>';
			if($idI>0){
				
				$cantI++;
				$E.= '<div id="I'.$idI.'" class="indice">';
				if($idE==$idE_antes){$E.= '<div class="eti">'.$auxilio.' / '.$ca.'</div>';}
				$E.= '<div class="row"><div class="c90">';	
				if($in_mas!=""){$E.= '<span class="eti">'.strtoupper($in_mas).'</span><br>'; }
				$E.= $in_titulo.'</div><div class="c10 pag">pág. '.trim($pagina).'</div></div>';	
				if(trim($in_tema)!=""){$E.= '<div class="row"><div class="c90"><span class="eti">Tema: </span>'.$in_tema.'</div><div class="c10"></div></div>'; }
				if(trim($in_autor)!=""){
					$a = "";
					$pos = strpos($in_autor, ";");
					if($pos !== false){
						$A = explode(";",$in_autor);					
						for($ia=0;$ia<count($A);$ia++){
							if($a==""){$a.= '<a href="#" onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
							else{$a.= '; <a href="#" onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
						}//for
					}else{
						$a = '<a href="#" onclick="desdeLink(\'autor\',\''.$in_autor.'\')">';
						$a.= trim($in_autor).'</a>'; 
					}//($pos !== false)								
					$E.='<div class="row"><div class="c90"><span class="eti">Autor: </span>'.$a.'</div><div class="c10"></div></div>';							
				}//if($autor!="")							
				$E.= "</div>";
			}//($idI>0)
							
			//$E.= '</div>';
			$idE_antes = $idE;	
		}//($accion=="doctrina")			
		
			
		$re->MoveNext();			
	}//while(!$re->EOF)		
	
	$E.= '</div>';
	return ($E); 			
}


function armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE,$dato,$accion){
	if($accion=="doctrina"){
		$caaux=0; 
		$Au = array();
		$sqaux = "SELECT * FROM axo_indices WHERE id_ejemplar LIKE '".$idE."' ";
		$sqaux.= "AND inventario LIKE '".$inventario."' ";
		$reaux = $db->Execute($sqaux) or die("ERROR en sqaux: $sqaux." . $db->ErrorMsg());
		$caaux = $reaux->RecordCount(); 
		if($caaux>0){
			while(!$reaux->EOF){	
				if(isset($reaux->fields['in_autor']) AND $reaux->fields['in_autor']!=''){					
					$pos = strpos($reaux->fields['in_autor'], ";");
					if($pos !== false){
						$Aut = explode(";",$reaux->fields['in_autor']);									
						for($ia=0;$ia<count($Aut);$ia++){
							array_push($Au, trim($Aut[$ia]).'##'.$reaux->fields['pagina']);
						}//for
					}else{
						array_push($Au, $reaux->fields['in_autor'].'##'.$reaux->fields['pagina']);						
					}				
				}//(isset($reaux->fields['in_autor']) AND $reaux->fields['in_autor']!='')
				
				$reaux->MoveNext();	
			
			}//while(!$reaux->EOF
		
		}//($caaux>0)
		sort($Au);//print_r($Au); exit;
	}//($accion=="doctrina")
	
	$ej=""; $unidad="";
	
	if($campo!="inventario"){
		if(($campo=="titulo" OR $campo=="todo") AND $titulo!="" ){$titulo = resaltar($titulo,$dato); }
		if(($campo=="tema" OR $campo=="todo") AND $tema!="" ){$tema = resaltar($tema,$dato); }	
	}//($campo!="inventario")

	
	$ej.= '<div class="renglon"><span class="eti">'.strtoupper($tipo).'</span></div>'; //$ej.= 'ver<br>';
	if($titulo!=""){$ej.='<div class="titulo">'.strtoupper($titulo).'</div>'; }
	if($tema!=""){$ej.='<div class="renglon">'.$tema.'</div>'; }
	
	if($autor!=""){
		$a = ""; 
		if($accion!="gestion"){
			$pos = strpos($autor, ";");
			if($pos !== false){
				$A = explode(";",$autor);					
				for($ia=0;$ia<count($A);$ia++){
					$pos1 = strpos(trim($A[$ia]), "(");						
					if($pos1 !== false){
						$autor2 = substr(trim($A[$ia]), 0, $pos1-1);
					}else{$autor2 = trim($A[$ia]); }
					
					if($a==""){$a.= '<a href="#" onclick="desdeLink(\'autor\',\''.$autor2.'\')">'.trim($A[$ia]).'</a>'; }
					else{$a.= ' - <a href="#" onclick="desdeLink(\'autor\',\''.$autor2.'\')">'.trim($A[$ia]).'</a>'; }
				}//for
			}else{
				$a = '<a href="#" onclick="desdeLink(\'autor\',\''.$autor.'\')">'; 
				$a.= trim($autor).'</a>'; 			
			}//($pos !== false)		
		}else{$a = trim($autor); }
		$ej.='<div class="renglon"><label>Autor: </label>'.$a.'</div>';								
	}//if($autor!="")
	if($ej_observaciones!=""){$ej.='<div class="renglon observa"><span class="eti">Observaci&oacute;n:</span>'.$ej_observaciones.'</div>'; }			
	if($unidades>1){
		if($editorial!=""){$ej.='<div class="renglon"><label>Editorial: </label>'.$editorial.'</div>'; }	
		$ej.= duplicados($db,$idE,$unidades,$accion);
	}else{//($unidades>1)
		$unidad ='<div class="renglon unidad" id="U'.$inventario.'"><span class="eti">Inv.: </span>';
		if($campo!="inventario"){
			$unidad.= '<a href="#" onclick="desdeLink(\'inventario\',\''.$inventario.'\')">'.$inventario.'</a> | ';
		}else{$unidad.= $inventario.' | ';	}//($campo!="inventario")
		
		if($aaaa!=""){$unidad.='<span class="eti">A&ntilde;o: </span>'.$aaaa.' | ';}
		if($editorial!=""){$unidad.='<span class="eti">Editorial: </span>'.$editorial.' | '; }
		if(strtoupper($tipo)=="LIBRO"){
			if($tomo!=""){$unidad.= '<span class="eti">Tomo: </span><b>'.$tomo.'</b> | '; }
		}
		
		if($paginas!=""){$unidad.='<span class="eti">P&aacute;gs. </span>'.$paginas.' | ';}
		if(strtoupper($tipo)=="REVISTA"){
			if($revista!=""){$unidad.= '<span class="eti">Revista N&ordm; </span>'.$revista.' | '; }
			else{if($tomo!=""){$unidad.= '<span class="eti">Tomo: </span>'.$tomo.' | '; }}					
		}
		
		if($edicion!=""){$unidad.='<span class="eti">Edici&oacute;n: </span>'.$edicion.' | ';}
		$unidad.='<span class="eti">Ubica.: </span>';
			if($ubicaE!=""){$unidad.=$ubicaE; }
		$unidad.='</div>';	//cierra <div class="unidad" id="U'.$inventario>	
	}//($unidades>1)
		
	$ej.= $unidad;
	return $ej;			
}

// Funcion armaIndice funciona cuando la búsqueda se hace por inventario solamente

function armaIndice($db,$r,$c,$accion,$campo,$dato){
	$tema="";
	$i=0;
	$conteo = "";	
	while(!$r->EOF){
		$i++;
		$idI=""; $in_autor=""; $in_titulo=""; $in_tema=""; $pagina=""; $in_mas="";		
		if(isset($r->fields['id_indice'])){$idI = $r->fields['id_indice']; } 
		//echo 'id_indice '.$idI.'<br>';
		if(isset($r->fields['in_autor'])){$in_autor = $r->fields['in_autor']; }
		if(isset($r->fields['in_titulo'])){$in_titulo = $r->fields['in_titulo']; }	
		if(isset($r->fields['in_tema'])){$in_tema = $r->fields['in_tema']; }	
		if(isset($r->fields['pagina'])){$pagina = $r->fields['pagina']; }	
		if(isset($r->fields['mas'])){$in_mas = $r->fields['mas']; }	//echo $in_mas; exit;
		$conteo = $i.' / '.$c;
		$tema.= armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$in_mas,$campo,$dato,$accion,$conteo);
		
		$r->MoveNext();			
	}//while(!$r->EOF)	
		//return $i; exit;
	return $tema;
}

function armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$in_mas,$campo,$dato,$accion,$conteo){

	if($campo!="inventario"){		
		if(($campo=="titulo" OR $campo=="todo") AND $in_titulo!="" ){$in_titulo = resaltar($in_titulo,$dato); }
		if(($campo=="tema" OR $campo=="todo") AND $in_tema!="" ){$in_tema = resaltar($in_tema,$dato); }	
	}//($campo!="inventario")

	$te="";
	$i=1;	
	$te.= '<div class="indice" id="I'.$idI.'">';
	$te.= '<div class="conteo">'.$conteo.'</div>';
	//if($in_mas!=""){$te.= '<div class="row"><div class="c90"><span class="eti">'.strtoupper($in_mas).'</span></div><div class="c10"></div></div>';}
	
	$te.= '<div class="row"><div class="c90 tit">';
	if($in_mas!=""){$te.= '<span class="eti">'.strtoupper($in_mas).'</span><br>'; }
	$te.= $in_titulo.'</div><div class="c10 pag">pág. '.trim($pagina).'</div></div>';
	
	if(trim($in_tema)!=""){$te.= '<div class="row"><div class="c90"><span class="eti">Tema: </span>'.$in_tema.'</div><div class="c10"></div></div>'; }
			
	if(trim($in_autor)!=""){
		$a = "";
		$pos = strpos($in_autor, ";");
		if($pos !== false){
			$A = explode(";",$in_autor);					
			for($ia=0;$ia<count($A);$ia++){
				if($a==""){$a.= '<a href="#" onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
				else{$a.= '; <a href="#" onclick="desdeLink(\'autor\',\''.trim($A[$ia]).'\')">'.trim($A[$ia]).'</a>'; }
			}//for
		}else{
			$a = '<a href="#" onclick="desdeLink(\'autor\',\''.$in_autor.'\')">';
			$a.= trim($in_autor).'</a>'; 
		}//($pos !== false)		
//		$te.='<div class="renglon"><span class="eti">Autor: </span>'.$a.'</div>';	
		$te.='<div class="row"><div class="c90"><span class="eti">Autor: </span>'.$a.'</div><div class="c10"></div></div>';							
	}//if($autor!="")		
	
	
	$te.='</div>';	//cierra <div class="indice" id="I'.$idI.'">			
	return $te;
}

function sinAcentos($cadena){
	$A = array('á','é','í','ó','ö','ú','ü','Á','É','Í','Ó','Ö','Ú','Ü');
	$S = array('a','e','i','o','o','u','u','A','E','I','O','O','U','U');
	$cadena = str_replace($A,$S,$cadena);	
	return $cadena;
}


function resaltar($cadena,$V){
	$cadena = sinacentos($cadena);
	$cadena = strtoupper($cadena);
	$cadena = str_replace(chr(ord('ñ')),'Ñ',$cadena);
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion seguidos de espacio
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	//echo $cadena."<br>"; 
	$V = explode(" ",$V);
	$L = count($V); 
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = strtoupper($V[$j]); //pasar a mayúsculas
			$vj = trim($vj);
			$vj = str_replace(chr(ord('ñ')),'Ñ',$vj);
			//echo "<hr>vj:".$vj."<br>"; //exit;
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
			//echo "Patron: ".$patron."<br>";
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
			//echo "<br>encontrado: ".$encontrado."<br>";
			if($encontrado){
				//print "Se han encontrado $encontrado coincidencias.<br>";
				foreach($coincidencias[0] as $coincide){
					//print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
					//echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					$v1 = "/".$coincide[0]."/";
					$v2 = '<span style="font-weight:inherit;color:#712515;">'.$coincide[0].'</span>';
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				//print "<pre>"; print_r($coincidencias); print "</pre>\n";
			}//else{print "No se han encontrado coincidencias.<br>"; }						
		}//if(strlen($V[$j])>2)
	}//for
	//echo implode(" ",$V).'<br><br>';
	//echo $cadena; 
	return $cadena;
}



?>


