<?php
function armarEditorial($db,$re,$ca,$accion){
	$salida = '<select onchange="cbiaEditorial()" id="sEditorial" name="sEditorial">';
	$salida.= '<option value ="0">Seleccionar...</option>';
	
	while(!$re->EOF){	
	
		$salida.= '<option value="'.trim($re->fields['editorial']).'">';
		$salida.= trim($re->fields['editorial']).'</option>';
		$re->MoveNext();			
	}//while(!$re->EOF)		
	$salida.= '</select>';
	return $salida;
}


function armar($db,$re,$ca,$accion,$campo,$dato){ //echo $campo; exit;
	//en el caso $accion="doctrina" $ca = $can_aux
	//echo $ca; exit;
	//echo $accion; exit;
	//echo "ca: ".$ca."<br>accion: ".$accion."<br> campo: ".$campo."<br>dato: ".$dato."<br>"; //exit;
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
		$editorial=""; $aaaa=""; $paginas=""; $unidades=""; $isbn=""; $invenMZ="";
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
//** $accion = "editaE" 
// ******************************************************************************	

		if($accion=="editaE"){
			//Procesar autor
			if($autor!=""){						
				$a = "";  $d="";//autor y director obviamos coordinador
				$A = explode("-",$autor);		
				$di = ""; 						
				for($ia=0;$ia<count($A);$ia++){
					$esdirector = 0;
					$posD = strpos($A[$ia], "(Director)");						
					if($posD !== false){
						$esdirector = 1;
						$di = substr($A[$ia],0,$posD); //echo "di: ". $di; exit;							
					}else{$esdirector = false; }
						
					$sq = "SELECT id_autor FROM axo_autores WHERE CONCAT(apellido,', ',nombre) ";
					if($di!=""){$sq.= "LIKE '".trim($di)."' "; }
					else{$sq.= "LIKE '".trim($A[$ia])."' "; }						
					//echo "sq: ". $sq."<br>"; //exit;
					$re = $db->Execute($sq) or die("ERROR en sq: $sq." . $db->ErrorMsg());
					$ca = $re->RecordCount(); //echo $ca; exit;					
					if($ca==1){
						$idA = $re->fields['id_autor']; 
						if($esdirector===1){
							$d.='<li id="d_'.$idA.'">'.trim($di).' (Director) ';//echo "d: ". $d; exit;
							$d.= '<a class="cerrar" ';
							$d.= 'onclick="noEligeA(\''.$idA.'\',\''.trim($di).'\',\'director\')">';
							$d.= 'X</a></li>';						
						}else{
							$a.= '<li id="a_'.$idA.'">'.trim($A[$ia]).' ';
							$a.= '<a class="cerrar" ';
							$a.= 'onclick="noEligeA(\''.$idA.'\',\''.trim($A[$ia]).'\',\'autor\')">';
							$a.= 'X</a></li>';					
						}	
					}//($ca>0)
						
				}////for					
				$autor = $d."##".$a;									
			}//($autor!=="")		
			$salida = $inventario."@@".$tipo."@@".$tomo."@@".$revista."@@".$titulo."@@".$tema."@@";
			$salida.= $autor."@@".$ubicaE."@@".$editorial."@@".$aaaa."@@".$paginas."@@".$isbn."@@";
			$salida.= $idR."@@".$mes."@@".$idE;
			return $salida; 
			
		}//($accion=="editaE")

// ******************************************************************************	
//** $accion = "altaE" 
// ******************************************************************************	
	
		if($accion=="altaE"){//armar($db,$re,$ca,"altaE","",""); 
			$ejemplar = '<div class="container2" id="E'.$idE.'"><p>&nbsp;</p>';
			$ejemplar.= armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE,"",$invenMZ,$accion);
			$ejemplar.= '<div class="botoneraI">';
			$ejemplar.= '<a onclick="agregarI(\''.$idE.'\',\'\',\''.$inventario.'\',\''.$tipo.'\')">Agregar Tema</a>';
			$ejemplar.= '</div>';
			$ejemplar.= '</div>'; //cierra id="E'.$idE		
			//echo $ejemplar; exit;
			return $ejemplar;		
		}//($accion=="altaE")



		
// ******************************************************************************	
//** $accion = "doctrina" OR 
//** $accion = "gestion"
// ******************************************************************************	
		if($accion=="doctrina" OR $accion=="gestion"){

	// **************************************************************************
	// ** $campo = "inventario"
			if($campo=="inventario"){				
				if($accion!="gestion"){$ejemplar = '<div class="trabajo">Trabajos: '.$ca.'</div>'; }
				$ejemplar.= '<div class="container2" id="E'.$idE.'">';
				if($accion=="gestion" AND ($unidades=="" OR $unidades==0)){
					$ejemplar.= '<div class="botoneraE">';
					$ejemplar.= '<a onclick="editaE(\''.$idE.'\')">Modificar Ejemplar</a>';
					$ejemplar.= '<a onclick="eliminaE(\''.$idE.'\')">Eliminar Ejemplar</a>';
					$ejemplar.= '</div>';
				}
				
				
				$ejemplar.= armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE,"",$invenMZ,$accion);
				
				if($accion=="gestion"){$ejemplar.= '<div class="botoneraI"><a onclick="agregarI(\''.$idE.'\',\'\',\''.$inventario.'\',\''.$tipo.'\')">Agregar Tema</a></div>'; }
				
				if($idI!=""){
					$ejemplar.= armaIndice($db,$re,$ca,$accion,$campo,""); 
					if($accion=="gestion"){$ejemplar.= '<div class="botoneraI"><a onclick="agregarI(\''.$idE.'\',\'\',\''.$inventario.'\',\''.$tipo.'\')">Agregar Tema</a></div>'; }
				}			
				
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
					$ej.= armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE,$dato,$invenMZ,$accion);											
				}//($idE!=$idE_antes)				
								
				$temario="";
				$temario.= armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$in_mas,$campo,$dato,$accion);					
								
				$idE_antes = $idE;
				if($idE!=$idE_antes){$ej.= '</div>'; }
				$idI_antes = $idI;				
				$ejemplar.= $ej.$temario;				
			}//$campo!="inventario"			
			
		}//($accion=="doctrina")			
		
// ******************************************************************************	
//** $accion = "enCardex" 
// ******************************************************************************	
		if($accion=="enCardex"){
			if($ii==0){
				$ejemplar = $tipo.' '.$titulo;
				if($tema!=""){$ejemplar.= '<br>'.$tema; }
				$ejemplar.= '<br>';
				$ejemplar.= '<label>Inv.:</label> '.$inventario; 
				if($autor!=""){$ejemplar.= ' | <label>Autor:</label> '.$autor; }
				if($paginas>0){$ejemplar.= ' | <label>Págs:</label> '.$paginas; }
				if($editorial!=""){$ejemplar.= ' | <label>Editorial:</label> '.$editorial; }
				if($aaaa!=""){$ejemplar.= ' | <label>Año:</label> '.$aaaa; }
				
				if(strtoupper($tipo)=="REVISTA"){
					if($revista!=""){$ejemplar.= ' | <label>Revista</label> '.$revista; }
					else{if($tomo!=""){$ejemplar.= ' | <label>Tomo:</label> '.$tomo; }}					
				}
				if($ej_observaciones!=""){$ejemplar.= '<br><label>Obs:</label> '.$ej_observaciones; }
				
			}//($ii=0)
			//($idI,$in_titulo,$in_tema,$in_autor,$pagina,$in_mas,$campo,$dato,$accion)
			//if($in_mas!=""){$ejemplar.= '<br>'.$in_mas;}
			if($in_titulo!=""){$ejemplar.= '<br>'.$in_titulo; }
			if($in_tema!=""){$ejemplar.= ' # '.$in_tema; }
			$ejemplar.="<br>";
			if($in_autor!=""){$ejemplar.= ' - '.$in_autor; }
			if($pagina!=""){$ejemplar.= ' - '.$pagina; }
			$ii++;
		}//($accion=="enCardex")
		
			
		$re->MoveNext();			
	}//while(!$re->EOF)		
	return ($ii.'@@'.$ejemplar); 			
}


function armaEjemplar($db,$campo,$idE,$tipo,$titulo,$tema,$autor,$ej_observaciones,$unidades,$editorial,$inventario,$paginas,$revista,$tomo,$aaaa,$edicion,$ubicaE,$dato,$invenMZ,$accion){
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

	if($invenMZ > 0){$ej.= '<div class="renglon mzapata">En Biblioteca Martín Zapata con Inv. '.$invenMZ.'</div>';}	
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
	if($ej_observaciones!=""){$ej.='<div class="renglon"><label>Observaci&oacute;n: '.$ej_observaciones.'</label></div>'; }			
	if($unidades>1){
		if($editorial!=""){$ej.='<div class="renglon"><label>Editorial: </label>'.$editorial.'</div>'; }	
		$ej.= duplicados($db,$idE,$unidades,$accion);
	}else{//($unidades>1)
		$unidad ='<div class="renglon" id="U'.$inventario.'"><span class="eti">Inv.: </span>';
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

function armaIndice($db,$r,$c,$accion,$campo,$dato){
	$tema="";
	$i=1;	
	while(!$r->EOF){ 
		$idI=""; $in_autor=""; $in_titulo=""; $in_tema=""; $pagina=""; $in_mas="";		
		if(isset($r->fields['id_indice'])){$idI = $r->fields['id_indice']; } 
		//echo 'id_indice '.$idI.'<br>';
		if(isset($r->fields['in_autor'])){$in_autor = $r->fields['in_autor']; }
		if(isset($r->fields['in_titulo'])){$in_titulo = $r->fields['in_titulo']; }	
		if(isset($r->fields['in_tema'])){$in_tema = $r->fields['in_tema']; }	
		if(isset($r->fields['pagina'])){$pagina = $r->fields['pagina']; }	
		if(isset($r->fields['mas'])){$in_mas = $r->fields['mas']; }	//echo $in_mas; exit;
		$tema.= armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$in_mas,$campo,$dato,$accion);
		
		$r->MoveNext();			
	}//while(!$r->EOF)	
		
	return $tema;
}

function armaTemario($idI,$in_titulo,$in_tema,$in_autor,$pagina,$in_mas,$campo,$dato,$accion){

	if($campo!="inventario"){		
		if(($campo=="titulo" OR $campo=="todo") AND $in_titulo!="" ){$in_titulo = resaltar($in_titulo,$dato); }
		if(($campo=="tema" OR $campo=="todo") AND $in_tema!="" ){$in_tema = resaltar($in_tema,$dato); }	
	}//($campo!="inventario")

	$te="";
	$i=1;	
	$te.= '<div class="indice" id="I'.$idI.'">';
	
	if($accion=="gestion"){
		$te.= '<div class="botoneraT">';
		$te.= '<a onclick="editarI(\''.$idI.'\')" >Modificar Tema</a>';
		$te.= '<a onclick="eliminarI(\''.$idI.'\')" >Eliminar Tema</a>';
		$te.= '</div>';
	}

	if($in_mas!=""){$te.= '<div class="renglon"><span class="eti">'.strtoupper($in_mas).'</span></div>';}
	
	if($in_titulo!=""){$te.= '<div class="renglon">'.$in_titulo.'</div>'; } 
		
	if(trim($in_tema)!=""){$te.= '<div class="renglon"><span class="eti">Tema: </span>'.$in_tema.'</div>'; }
			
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
		$te.='<div class="renglon"><span class="eti">Autor: </span>'.$a.'</div>';								
	}//if($autor!="")		
	
	
	if(trim($pagina)!=""){$te.= '<div class="renglon der"><span class="eti">P&aacute;g. </span>'.$pagina.'</div>'; }			
	
	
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


