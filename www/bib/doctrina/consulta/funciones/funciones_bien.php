<?php

function esUniOri($ubi,$tit,$tem,$aut,$obss,$obs,$inv,$idR,$web,$idO){
		
	$uniori = '<div class="dato"><span class="eti"><b>';
	
	if($ubi > 0){$uniori.= "LIBRO"; }			
	else{
		if(strtoupper($ubi) === "R"){$uniori.= "REVISTA"; }
		else{
			//$ubi_aux = stripos($ubi, 'T'); //echo $ubi_aux; exit;
			if(stripos($ubi, 'L')==0){$uniori.= "BIBLIOTECA LABORAL"; }
		}
	} 
	
	//if($idR > 0){$uniori.= " ".$idR." "; }
	$uniori.= '</b></span></div>';
	
	if($tit!=""){$uniori.='<div class="dato titulo">'.$tit.'</div>'; }	
	if($web!=""){$uniori.='<div class="dato"><span class="eti">Ver: </span><a href="unidades/'.$web.'" target="_blank"><i class="fas fa-globe"></i></a></div>'; }	
	if($tem!=""){$uniori.='<div class="dato"><span class="eti">Tema: </span>'.$tem.'</div>'; }
	if($aut!=""){
		$uniori.= '<div class="dato"><span class="eti">Autor: </span>'; 
		$uniori.= linkAutor($aut).'</div>';
	}
	if($obss!=""){$uniori.='<div class="dato"><span class="eti">Observaciones: '.$obss.'</span></div>'; }
	if($obs!=""){$uniori.='<div class="dato"><span class="eti">Observaciones: '.$obs.'</span></div>'; }	
	return $uniori;		
}


function buscarOriginal($db,$num){	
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
			$a = str_ireplace(chr(ord("'")),"\'",$a);
			//Sacar punto final de los autores
			$pos = strripos($a,'.');
			if($pos!==false){
				if($pos===(strlen($a)-1)){$a=substr($a, 0, -1);}
			}
			$ax = trim(str_ireplace($Sacar, "", $a)); //echo $ax."<br>";
			$au = '<a href="#" ';
			$au.= 'onclick="rebuscar(\'todo\',\'todo\',\'no\',\'\',\'\',\'\',\''.$ax.'\')">';			
			$au.= $a.'</a>';
			if($k==0){
				$link = $au; 
			}else{$link.= '&nbsp;|&nbsp;'.$au; }
		}	//echo $a; exit;
	} // for

	return $link;
}


function tipoFrase($str){
	
	$cadena = mb_strtolower($str);

	$smallwordsarray = array('i','ii','iii','iv','v','vi','vii','viii','ix','x','xi','xii','xiii','xiv','xv', 'xvi', 'xvii', 'xviii', 'xxi', 'xxii', 'xxiii', 'xxiv', 'xxv', 'xxvi', 'xxvii', 'xxxi', 'xxxii', 'xxxiii', 'xxxiv', 'xxxv', 'xxxvi', 'xxxvii', 'xli', 'xlii', 'xliii', 'xliv', 'xlv', 'xlvi', 'xlvii','cidh','ccyc','ccycn','gdpr','scj','csjn');
	
	
	
	//$RO = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV','XV', 'XVI', 'XVII', 'XVIII', 'XXI', 'XXII', 'XXIII', 'XXIV', 'XXV', 'XXVI', 'XXVII', 'XXXI', 'XXXII', 'XXXIII', 'XXXIV', 'XXXV', 'XXXVI', 'XXXVII', 'XLI', 'XLII', 'XLIII', 'XLIV', 'XLV', 'XLVI', 'XLVII');

	$c = $nuevo = "";
	
	$pos = strripos($cadena,'-');
	if($pos !== false){$cadena = str_replace('-', '.', $cadena); }
	
	
	$pos = strripos($cadena,' .');
	if($pos !== false){$cadena = str_replace(' .', '.', $cadena); }
	
	$pos = strripos($cadena,'..');
	if($pos !== false){$cadena = str_replace('..', '.', $cadena); }
	
	$pos = strripos($cadena,'.');
	if($pos !== false){$cadena = str_replace('.', '. ', $cadena); }
	
	$pos = strripos($cadena,'  ');
	if($pos !== false){$cadena = str_replace('  ', ' ', $cadena); }
	
	$pos = strripos($cadena,'.');	
	if($pos !== false){
		$C = explode(".", $cadena);			
		for($i=0; $i<count($C); $i++){
			 if(trim($C[$i]) != ""){
				
				$aux = ucfirst(trim($C[$i])); 
				
				$words = explode(' ', $aux); //print_r($words); echo "<br>";
				
				foreach ($words as $key => $word){					
					$word = strtolower($word); //echo $word."<br>";
				   	 if(in_array($word, $smallwordsarray)){$words[$key] = strtoupper($word); }
				} // foreach
				
				$nuevo = implode(' ', $words);
				$c.= $nuevo.". ";
			 } // trim($C[$i]) != ""		
		} // for
		
		
				
 	}else{
		//$c = ucfirst(trim($cadena));
		$aux = ucfirst(trim($cadena)); 
		$words = explode(' ', $aux);
		foreach ($words as $key => $word){
			$word = strtolower($word); //echo $word."<br>";
			if(in_array($word, $smallwordsarray)){$words[$key] = strtoupper($word); }	
		} // foreach
		
		$nuevo = implode(' ', $words);
		$c.= $nuevo.". ";
	}
		
	return $c;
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