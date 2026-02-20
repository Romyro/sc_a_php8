<?php

function verificaOrigen($db,$re,$ca,$forma,$dato,$ac){
	$x = ""; 
	$inv = $rep = $rel = $ubi = $aaa = $obss = $obs = $edic = $idP = ""; 
	
	while(!$re->EOF){
	  if(isset($re->fields['inventario'])){$inv = trim($re->fields['inventario']); } // return "inventario: " .$inventario; exit; 
	  if(isset($re->fields['repetido'])){$rep = trim($re->fields['repetido']); } // return "repetido: " .$repetido; exit; 
	  if(isset($re->fields['relaciona'])){$rel = trim($re->fields['relaciona']); } // return "relaciona: " .$relaciona; exit; 
	  if(isset($re->fields['ubicacion'])){$ubi = trim($re->fields['ubicacion']); }
	  if(isset($re->fields['aaaa'])){$aaa = trim($re->fields['aaaa']); }
	  if(isset($re->fields['observaciones'])){$obss = trim($re->fields['observaciones']); }
	  if(isset($re->fields['observacion'])){$obs = trim($re->fields['observacion']); }
	  if(isset($re->fields['edicion'])){$edic = trim($re->fields['edicion']); }
	  if(isset($re->fields['id_prestamo'])){$idP = trim($re->fields['id_prestamo']); }
		  
		if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)){
			// HAY DUPLICADOS
			$invO = buscarOriginal($db,$inv); 		
			if($invO != $inv){				
				// NO ES ORIGINAL, ES DUPLICADO
				$sql2 = "SELECT u.mfn, '".$inv."' AS inventario, u.autor, u.titulo, u.editorial, 
						 '".$aaa."' AS aaaa, u.mm, u.tomo, u.revista, '".$ubi."' AS ubicacion, 
						 'S' AS repetido, '".$invO."' AS relaciona, 
						 u.tema_referencia AS tema, u.pagina, '".$obss."' AS observaciones, 
						 u.paginas, '".$obs."' AS observacion, '".$edic."' AS edicion, 
						 u.isbn, u.idR, u.web, u.idO, '".$idP."' AS id_prestamo 
						 FROM unidades AS u 
						 LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
						 WHERE u.pagina LIKE '0' 
						 AND u.inventario LIKE '".$invO."' "; 					 
						//echo $sql2; exit; 					
				$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
				$can2 = $res2->RecordCount();
				$x.= registros($db,$res2,$can2,'','',$ac);	
				
				if($ac === "inventario"){
					$sql3 = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.pagina, u.observaciones, u.observacion 
							 FROM unidades AS u 
							 WHERE u.inventario LIKE '".$invO."' 
							 AND u.pagina NOT LIKE '0' 
							 ORDER BY u.pagina ASC ";	//echo "<br>".$sql3; exit;				
					$res3 = $db->Execute($sql3) or die("Error: $sql3. " . $db->ErrorMsg());
					$can3 = $res3->RecordCount();
					if($can3 > 0){$x.= registros($db,$res3,$can3,'','',$ac); }
				} // $ac === "inventario"
				
			}else{$x.= registros($db,$re,$ca,'','',$ac); } // ES EL ORIGINAL
								
		}else{// ES ORIGINAL NO HAY  DUPLICADOS
			$x.= registros($db,$re,$ca,'','',$ac);		
		} // strtoupper($repetido) == "S" OR ($repetido == "" AND $relaciona > 0)				
				
		$re->MoveNext();	
	} // while
	
	return $x;
}

function armarTema($invT,$titT,$temT,$autT,$pagT,$obssT,$obsT){
	
	$smallwordsarray = array('i','ii','iii','iv','v','vi','vii','viii','ix','x','xi','xii','xiii','xiv','xv', 'xvi', 'xvii', 'xviii', 'xxi', 'xxii', 'xxiii', 'xxiv', 'xxv', 'xxvi', 'xxvii', 'xxxi', 'xxxii', 'xxxiii', 'xxxiv', 'xxxv', 'xxxvi', 'xxxvii', 'xli', 'xlii', 'xliii', 'xliv', 'xlv', 'xlvi', 'xlvii','cidh','ccyc','ccycn','gdpr','scj','csjn');
	
	
	$t = '';
	
	$t.= '<div id="'.$invT.'_'.$pagT.'" class="tema">';		
		
		$t.= '<div class="row datot ti">';
			$t.= '<div class="c80 izq">';
				// if($invT < 1000000){$t.= '<i class="fas fa-book-open"></i>'; }
				// if($invT > 1000000){$t.= '<i class="fas fa-atlas"></i>'; }
			//$t.= '</div>';
			$t.= '<span id="tt'.$invT.'_'.$pagT.'" class="indice">'.mb_strtoupper($titT).'</span></div>';
			$t.= '<div class="c10 der"><span class="eti">'.utf8_decode("Pág: ").'</span><b>'.$pagT.'</b></div>';	
			$t.= '<div class="c10 cen"><input type="checkbox" id="c'.$invT.'_'.$pagT.'" onclick="eligeTema(this)" class="chkT '.$invT.'"></div>';  
		$t.= '</div>';
		
		if($temT != ""){
			$largo = strlen($temT);
			$returnValue = preg_match_all('/[[:upper:]]/', $temT, $matches);			
			$porcentaje = $returnValue * 100 / $largo;	
			//if($porcentaje > 50){$temT = tipoFrase($temT); }
			
			$aux = $temT; 
			$words = explode(' ', $aux);
			foreach ($words as $key => $word){ 
				$word = mb_strtolower($word); //echo $word."<br>";  
				if(in_array($word,$smallwordsarray)){$words[$key] = strtoupper($word);}	
				
			} // foreach
//		
			$temT = implode(' ', $words);
//			$c = $nuevo.". ";
			
					
			$t.= '<div class="row datot"><div class="c100"><span class="eti">Tema: </span>'.$temT.'</div></div>';	
		}
		if($autT != ""){$t.= '<div class="row datot"><div class="c100"><span class="eti">Autor: </span><span id="autT'.$invT.'">'.linkAutor($autT).'</span></div></div>';	}
		if($obssT!=="" OR $obsT!==""){$t.= '<div class="row datot"><div class="c100"><span class="eti">Obser.: '.ucfirst(mb_strtolower($obssT.$obsT)).'</span></div></div>'; }
		$t.= '<div class="row datot"><div class="c100">&nbsp;</div></div>';	
	
	$t.= '</div>';
	//echo $t; exit;
	return $t;
}


function armarUnidad($invU,$titU,$temU,$autU,$obsU,$obssU,$ediU,$aaaU,$revU,$tomU,$mmU,$edicU,$pagsU,$ubiU,$idOU,$idPU,$acc){
	$u = $tipoU = "";
	
	$u.= '<div class="unidad" id="'.$invU.'">';
		if($ubiU != ""){
			if($ubiU > 0){$tipoU = "LIBRO";}
			else{
				if($ubiU == "R"){$tipoU = "REVISTA";}
				if(stripos($ubiU, 'L') === 0){$tipoU.= "BIBLIOTECA LABORAL"; }
			}			
		}
		$u.= '<div class="row dato">';
			$u.= '<div class="c80"><span class="tipo">'.$tipoU.'</span></div>';
			$u.= '<div class="c20 der"><span class="eti">Seleccionar </span><input class="chkU" type="checkbox" id="c'.$invU.'" onchange="eligeUnidad(this)"></div>';
		$u.= '</div>';
		
		
		//<span class="eti"><b>'.$tipoU.'</b></span></div>';
		$u.= '<div id="t'.$invU.'" class="dato titulo">'.mb_strtoupper($titU).'</div>';
		if($temU!=""){$u.= '<div class="dato"><span class="eti">Tema: </span>'.$temU.'</div>'; }
		if($autU!=""){$u.= '<div class="dato"><span class="eti">Autor: </span><span id="au'.$invU.'">'.linkAutor($autU).'</span></div>'; }
		if($obssU!=="" OR $obsU!==""){
			$u.= '<div class="dato"><span class="eti">Obser.: </span>';
			$u.= $obssU.$obsU.'</div>'; 
		}
		
		$u.= esIdentifica($invU,$ediU,$aaaU,$revU,$tomU,$mmU,$edicU,$pagsU,$ubiU,$idOU);
		
	$u.= '</div>';
	return $u;
}


function esIdentifica($invI,$ediI,$aaaI,$revI,$tomI,$mmI,$edicI,$pagsI,$ubiI,$idOI){
	$identifi = "";
	$identifi = '<div class="row dato identifica">';
		$identifi.= '<div class="c100 izq">';
		$identifi.= '<span class="eti">Inv.: </span>';
		$identifi.= '<a onclick="rebuscar(\'inventario\',\'todo\',\'igual\',\''.$invI.'\',\'0\',\'\',\'\')" href="#">'.$invI.'</a>&nbsp;';
	   if($idOI > 0){
		   $identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Formato Online - Id.: </span>';
		   $identifi.= '<a onclick="rebuscar(\'inventario\',\'todo\',\'igual\',\''.$idOI.'\',\'0\',\'\',\'\')" href="#">'.$idOI.'</a>';
		   $identifi.= '&nbsp;'; 
		  
	   }
		if(trim($ediI) != ""){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Editorial: </span>'.$ediI.'&nbsp;'; }
		if($aaaI > 0){
			$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">A&ntilde;o: </span><span id="aa'.$invI.'">'.$aaaI.'</span>&nbsp;'; 
			if($mmI> 0){
				switch($mmI){
					case 1: $identifi.= '- Ene.&nbsp;'; break;
					case 2: $identifi.= '- Feb.&nbsp;'; break;
					case 3: $identifi.= '- Mar.&nbsp;'; break;
					case 4: $identifi.= '- Abr.&nbsp;'; break;					
					case 5: $identifi.= '- Mayo &nbsp;'; break;
					case 6: $identifi.= '- Jun.&nbsp;'; break;
					case 7: $identifi.= '- Jul.&nbsp;'; break;
					case 8: $identifi.= '- Ago.&nbsp;'; break;
					case 9: $identifi.= '- Sep.&nbsp;'; break;
					case 10: $identifi.= '- Oct.&nbsp;'; break;
					case 11: $identifi.= '- Nov.&nbsp;'; break;
					case 12: $identifi.= '- Dic.&nbsp;'; break;					
				} // switch;      
			} // $mm > 0
		}		
		if(trim($revI) != ""){			
			if(trim($revI) == "SE"){$identifi.= '&nbsp;|&nbsp;&nbsp;<span id="rev'.$invI.'">Suplemento Especial</span>'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Revista: </span><span id="rev'.$invI.'">'.$revI.'</span>&nbsp;'; }
		}		
		if(trim($tomI) != ""){
			if(trim($tomI) == "SE"){$identifi.= '&nbsp;|&nbsp;&nbsp;<span id="to'.$invI.'">Suplemento Especial</span>&nbsp;'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Tomo: </span><span id="to'.$invI.'">'.$tomI.'</span>&nbsp;'; }
		}		
		if(trim($edicI) > 0){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Edici&oacute;n: </span>'.$edicI.'&nbsp;'; }
		if(trim($pagsI) > 0){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">P&aacute;gs: </span>'.$pagsI.'&nbsp;'; }			
		
		if($ubiI!=""){
			$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>';
			if(strtoupper($ubiI) == "R" ){$identifi.= '<span id="ubi'.$invI.'">Sala de Lectura</span>&nbsp;'; }
			else{
				$identifi.= '<a onclick="rebuscar(\'ubicacion\',\'todo\',\'igual\',\''.$ubiI.'\',\'0\',\'\',\'\')" href="#"><span id="ubi'.$invI.'">'.$ubiI.'</span></a>&nbsp;';
			}	
		}
		
	  $identifi.= '</div>';  // class="c100 izq"
	
	$identifi.= '</div>'; // class="row dato"
	
	return $identifi;
		
}


function buscarOriginal($db,$num){	// DEVUELVE número de inventario
	$sq = "SELECT u.inventario AS dinv ";  
	$sq.= "FROM unidades AS u WHERE u.relaciona_a LIKE '".$num."' "; //echo $sq."<br>";		
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
	$ca = $re->RecordCount(); //echo $ca."<br>"; //exit;		
	$dinv = "";	
	if($ca > 0){
		if(isset($re->fields['dinv'])){$dinv = trim($re->fields['dinv']); }		
		return buscarOriginal($db,$dinv);				
	}
	if($ca==0){return $num; }	
}


function sonDuplica($db,$invO,$invB,$Dup,$excluir){
	
	if($invB == ""){ $invB = $invO; }
	//echo "<br>invO: ".$invO.' - invB '.$invB.' - excluir: '.$excluir."<br>";
	
	$duplis = '<div class="dato dupli"><span class="eti">Duplicados</span></div>'; 
	
	$duplis.= '<div class="row dato dupli">';
		$duplis.= '<div class="c10 cen"><span class="eti">Inv.</span></div>';
		$duplis.= '<div class="c07 cen"><span class="eti">A&ntilde;o</span></div>';
		$duplis.= '<div class="c07 cen"><span class="eti">Edici&oacute;n</span></div>';		
		$duplis.= '<div class="c16 cen"><span class="eti">Ubicaci&oacute;n</span></div>';
		$duplis.= '<div class="c50 izq"><span class="eti">&nbsp;</span></div>';		
	$duplis.= '</div>';
		
	if($Dup === ""){$Dup = array(); }	
		
	$sq2 = "SELECT u.inventario AS dinv, u.aaaa AS daaa, u.edicion AS dedic, u.ubicacion AS dubi, 
			u.repetido AS drep, u.relaciona_a AS drel 
			FROM unidades AS u 
			WHERE u.inventario LIKE '".$invB."' 
			AND u.pagina LIKE '0' "; // echo $sq2."<hr>"; //exit;
	
	$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
	$ca2 = $re2->RecordCount(); //echo $ca2."<br>"; exit; 
	
	if($ca2>0){		
		$dinv = $daaa = $dedic = $dubi = $drep = $drel = "";
		$didP = $dfep = $didC = "";	   	// Préstamos
		
		if(isset($re2->fields['dinv'])){$dinv = trim($re2->fields['dinv']); }	
		if(isset($re2->fields['daaa'])){$daaa = trim($re2->fields['daaa']); }	
		if(isset($re2->fields['dedic'])){$dedic = trim($re2->fields['dedic']); }	
		if(isset($re2->fields['dubi'])){$dubi = trim($re2->fields['dubi']); }	
		if(isset($re2->fields['drep'])){$drep = trim($re2->fields['drep']); }	
		if(isset($re2->fields['drel'])){$drel = trim($re2->fields['drel']); }	
		
		if($excluir != $dinv){
			$s = $dinv.' # '.$daaa.' # '.$dedic.' # '.$dubi.' # ';
			//$s.= $didP.' # '.$dfep.' # '.$didC; // echo "<br>s: ".$s; //exit;
			array_push($Dup,$s);
		}
		
		if($drel>0){return sonDuplica($db,$dinv,$drel,$Dup,$excluir); }	
		else{ // print_r($Dup); //return;			
			sort($Dup,SORT_NUMERIC); //print_r($Dup); //exit;
			if(count($Dup)>0){
				for($i=0; $i<count($Dup); $i++){
					$A = explode(" # ", $Dup[$i]);  //print_r($A);	//return;// A de Auxiliar					
					
					$duplis.= '<div class="row dato dupli">';
					
						$duplis.= '<div class="c10 cen"><a onclick="rebuscar(\'inventario\',\'todo\',\'igual\',\''.$A[0].'\',\'0\',\'\',\'\')" href="#">'.$A[0].'</a></div>';
						
						$duplis.= '<div class="c07 cen">';
						$duplis.= $A[1];
						//if($A[1] > 1900 AND $A[1]!==""){$duplis.= $A[1]; }
						//else{$duplis.= ' - '; }
						$duplis.= '</div>';						
						
						$duplis.= '<div class="c07 cen">';
						if($A[2] > 0){$duplis.= $A[2]; }
						else{$duplis.= ' - '; }
						$duplis.= '</div>';
						
						$duplis.= '<div class="c16 cen">';
						
						if($A[3] != ""){
							if($A[3] == "R"){$duplis.= 'Sala de Lectura'; }
							else{
								$duplis.= '<a onclick="rebuscar(\'ubicacion\',\'todo\',\'igual\',\''.$A[3].'\',\'0\',\'\',\'\')" href="#">'.$A[3].'</a>'; 
							}
						} // $A[3] != ""
						
						$duplis.= '</div>';
						
						$duplis.= '<div class="c60">&nbsp;</div>';	
					
					$duplis.= '</div>';	
				} // for			
			} // count($Dup)>0
		} // $drel>0
	} // $ca2>0
	return $duplis.'<div class="dato">&nbsp;</div>';
}
		


function resaltar($cadena,$V){ 
//print_r($V); echo $cadena."<br>"; //exit;
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	
	//$V = explode(" ",$V);
	$L = count($V); // echo $L; return;
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = $V[$j];
			$vj = trim($vj);
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
			
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
			if($encontrado){
				foreach($coincidencias[0] as $coincide){
					$v1 = "/".trim($coincide[0])."/"; //echo "v1 ".$v1."<br>";
					$v2 = '<span class="resaltado">'.$coincide[0].'</span>'; //echo $v2; return;
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				
			}//else{print "No se han encontrado coincidencias.<br>"; }						
		}//if(strlen($V[$j])>2)
	}//for
	return $cadena;
}


function linkAutor($autT){ // busqueda,formato,forma,dato,aaaa,titulo,apellido
	$link = "";
	$A = array();	
	$pos = strripos($autT,';'); // separación de autores con punto y coma
	if($pos === false){
		$pos1 = strripos($autT,'-'); // separación de autores con guion
		if($pos1 !== false){$A = explode("-",$autT); }
	}else{$A = explode(";",$autT); } 
	
	if(count($A)==0){array_push($A,$autT); }
	$lA = count($A);					

	$Sacar = array("(Director)","(Coordinador)");
	
	for($k=0; $k<$lA; $k++){
		$a = trim($A[$k]); 
		//quitar posibles comas dentro de autor ej. Eluani Comelli, Amira quedaría Eluani Comelli Amira
		if($a!=""){
			$a = str_ireplace(chr(ord(",")),"",$a);
			//$a = str_ireplace(chr(ord("'")),"\'",$a);
			//Sacar punto final de los autores
			$pos = strripos($a,'.');
			if($pos!==false){
				if($pos===(strlen($a)-1)){$a=substr($a, 0, -1);}
			}
			$ax = trim(str_ireplace($Sacar, "", $a)); //echo $ax."<br>";
			$au = '<a href="#" class="autT" ';
			$au.= 'onclick="rebuscar(\'todo\',\'todo\',\'no\',\'\',\'\',\'\',\''.addslashes($ax).'\',\'\')">';			
			$au.= stripslashes($a).'</a>';
			if($k==0){
				$link = $au; 
			}else{$link.= '&nbsp;|&nbsp;'.$au; }
		}	//echo $a; exit;
	} // for

	return $link;
}



function tipoFrase($texto){
	//echo "<br>Texto<br>".$texto."<br>";
	$texto = mb_strtolower($texto);
	//echo "<br>Texto<br>".$texto."<br>"; //exit;
	
	$pos = strripos($texto,'-');
	if($pos !== false){$texto = str_replace('-', '.', $texto); }
		
	$pos = strripos($texto,' .');
	if($pos !== false){$texto = str_replace(' .', '.', $texto); }
	
	$pos = strripos($texto,'..');
	if($pos !== false){$texto = str_replace('..', '.', $texto); }
	
	$pos = strripos($texto,'.');
	if($pos !== false){$texto = str_replace('.', '. ', $texto); }
	
	$pos = strripos($texto,'  ');
	if($pos !== false){$texto = str_replace('  ', ' ', $texto); }
	
	$pos = strripos($texto,'.');
	
	$Frases = array();
	$Terminos = array();
	if($pos !== false){//Separar $texto y convertir a $Frases		
		$Frases = explode(".", $texto);			
	}else{$Frases[] = trim($texto); }
	
	for($i=0; $i < count($Frases); $i++){
		// Separar en $terminos
		//$Terminos = array();
		$pos = strripos($Frases[$i],' '); 
		if($pos !== false){$Terminos = explode(' ',trim($Frases[$i])); }
		else{$Terminos[] = trim($Frases[$i]); }
		$Terminos = procesarTerminos($Terminos);
		$Frases[$i] = ucfirst(implode(" ",$Terminos));			
	} // for i
	$texto = implode(". ",$Frases);
	return $texto;
}

function procesarTerminos($T){
	$O = array("argentina",
		"ccyco","código procesal penal federal","codigo",
		"cordoba", "corte idh","corte suprema de justicia",
		"ddhh","derecho comparado","derecho de familia","derecho del trabajo","derechos humanos","derecho notarial","derechos reales",
		"derecho registral",
		"general san martin",
		"guayaquil",
		"jose",
		"mendoza",
		"ministerio de justicia","ministerio público",
		"nacion","nna",
		"peru",
		"república", "rosario",
		"san martin",
		"seguridad social");
		
	$R = array("Argentina",
		"CCyCO","Código Procesal Penal Federal","Código",
		"Córdoba","Corte IDH","Corte Suprema de Justicia",
		"DDHH","Derecho Comparado",	"Derecho de Familia","Derecho del Trabajo","Derechos Humanos","Derecho Notarial","Derechos Reales",
		"Derecho Registral",
		"General San Martín",
		"Guayaquil",
		"José",
		"Mendoza",
		"Ministerio de Justicia","Ministerio Público",
		"Nación","NNA",
		"Perú",
		"República", "Rosario",
		"San Martín", 
		"Seguridad Social");
	
	$signos = '/[¿!¡;,:\?#@()"]/'; //no incluye punto
	
	$romanos_mi = array('i','ii','iii','iv','v','vi','vii','viii','ix','x','xi','xii','xiii','xiv','xv', 'xvi', 'xvii', 'xviii', 'xxi', 'xxii', 'xxiii', 'xxiv', 'xxv', 'xxvi', 'xxvii', 'xxxi', 'xxxii', 'xxxiii', 'xxxiv', 'xxxv', 'xxxvi', 'xxxvii', 'xli', 'xlii', 'xliii', 'xliv', 'xlv', 'xlvi', 'xlvii');
	$romanos_ma = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV','XV', 'XVI', 'XVII', 'XVIII', 'XXI', 'XXII', 'XXIII', 'XXIV', 'XXV', 'XXVI', 'XXVII', 'XXXI', 'XXXII', 'XXXIII', 'XXXIV', 'XXXV', 'XXXVI', 'XXXVII', 'XLI', 'XLII', 'XLIII', 'XLIV', 'XLV', 'XLVI', 'XLVII');


	for($j = 0; $j < count($T); $j++){	//echo $T[$j]; exit;	
		$T[$j] = str_ireplace($O,$R,trim($T[$j]));	
		if(in_array($T[$j],$romanos_mi)){
			$T[$j] = str_ireplace($romanos_mi,$romanos_ma,$T[$j]);
		}
	} // for $j
	
	return $T;
}


function strtotitle($title){
	// Converts $title to Title Case, and returns the result.
	// Our array of 'small words' which shouldn't be capitalised if
	// they aren't the first word. Add your own words to taste.
	$smallwordsarray = array('de','a','the','and','an','or','nor','but','is','if','then','else','when',
						'at','from','by','on','off','for','in','out','over','to','into','with');

// Split the string into separate words
	$words = explode(' ', $title);

	foreach ($words as $key => $word){

	  // If this word is the first, or it's not one of our small words, capitalise it
	  // with ucwords().
	  if ($key == 0 or !in_array($word, $smallwordsarray))
		$words[$key] = ucwords($word);
	}

// Join the words back into a string
	$newtitle = implode(' ', $words);
	
	return $newtitle;
}

function normalHtml($cadena){
	$cadena = str_replace('á', '&aacute;', $cadena); 
	$cadena = str_replace('é', '&eacute;', $cadena);
	$cadena = str_replace('í', '&iacute;', $cadena);
	$cadena = str_replace('ó', '&oacute;', $cadena);
	$cadena = str_replace('ö', '&ouml;', $cadena);
	$cadena = str_replace('ú', '&uacute;', $cadena);
	$cadena = str_replace('ü', '&uuml;', $cadena);
	$cadena = str_replace('Á', '&Aacute;', $cadena);	
	$cadena = str_replace('É', '&Eacute;', $cadena);
	$cadena = str_replace('Í', '&Iacute;', $cadena);
	$cadena = str_replace('Ó', '&Oacute;', $cadena);
	$cadena = str_replace('Ö', '&Ouml;', $cadena);
	$cadena = str_replace('Ú', '&Uacute;', $cadena);
	$cadena = str_replace('Ü', '&Uuml;', $cadena);
	$cadena = str_replace('ñ','&ntilde;',$cadena);	
	$cadena = str_replace('Ñ','&Ntilde;',$cadena);	
	$cadena = str_replace('¿', '&iquest;', $cadena);
	$cadena = str_replace('º', '&deg;', $cadena);
	$cadena = str_replace('°', '&deg;', $cadena);
	return $cadena;
}


// function armarCliente($idC,$apec,$nomc,$tipodoc,$dnic,$cargoc,$catc,$dom_lab,$tel_lab,$mail_lab,$dom_part,$telf_part,$telm_part,$mail_part,$obsc){}
// function armarPrestamo($fep,$apec,$nomc,$cargoc,$dom_lab,$idC){}
// function soloUnidad($db,$busqueda,$D,$invO,$inv,$edi,$aaa,$rev,$tom,$edic,$pags,$ubi,$idP,$fep,$idC,$apec,$nomc,$cargoc){}
// function esUnidad($busqueda,$D,$inv2,$aut2,$tit2,$tem2,$edi2,$aaa2,$tom2,$rev2,$pags2,$mm2,$ubi2,$rep2,$rel2,$edic2,$isb2,$obs2,$obss2,$idP,$fep2,$idC,$apec2,$nomc2,$cargoc2){}
// function esIdentificador($inv2,$edi2,$aaa2,$rev2,$tom2,$mm2,$edic2,$pags2,$ubi2,$idP,$fep2,$idC,$apec2,$nomc2,$cargoc2){}
// function consultarTemas($db,$busqueda,$D,$invO){}
// function armarTema($busqueda,$D,$in,$au,$ti,$te,$pa,$ob,$obs){}
// function sonDuplicados($db,$invO,$invB,$Dup,$excluir){}
// function listarAutores($A,$inv,$aut,$pag){}
// function armarUnidad($db,$busqueda,$pag,$ubi,$idP,$idC,$fep,$apec,$nomc,$cargoc,$dom_lab,$inv,$titu,$aut,$tema,$obss,$aaa,$edi,$tom,$rev,$edic,$pags,$rela,$forma,$D,$origen){}
// function verTemas($db,$r2,$c2){}
// function armarTrabajo($busqueda,$tt,$ca,$inv,$pag,$titu,$tema,$obss,$obs,$aut,$pag,$b){}
?>