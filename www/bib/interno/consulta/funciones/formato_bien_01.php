<?php
//($db,$res2,$can2,$b,"inventario",$duplicados,$p)

function registros($db,$re,$ca,$b,$busqueda,$duplicados,$estado,$liDa,$forma){
//echo "&#xC1;"; exit;
//	echo "<br>b: ".$b;
//	echo "<br>busqueda ".$busqueda;
//	echo "<br>duplicados ".$duplicados;
//	echo "<br>estado ".$estado;
//	echo "<br>liDa ".$liDa;
//	exit;
	$salida =  $lineaDa = $trabajo = ""; 
	$invAnt = 0;
	$ejemplares = 1;
	$A = array(); // Autores en caso de necesitar listarlos
	// trabajos
	if($busqueda == "inventario" OR $busqueda == "ubicacion" ){$tt=0; }
	else{$tt = ""; }
	
	// Campos de la consulta ve_ejemplares con unidades
	// mfn, inventario, autor, titulo, tema, editorial, aaaa, tomo, revista, ubicacion, paginas, repetido, relaciona, edicion, isbn,
	// upagina, uautor, utitulo, utema, uobservacion, uobservaciones
	
	while(!$re->EOF){
		$mfn = $inv = $aut = $tit = $tem = $edi = $aaa = $tom = $rev = "";
		$pag = $ubi = $pags = $rep = $rel = $edic = $isb = $obss = $obs = "";
		$upag = $uaut = $utit = $utem = $uobs = $uobss = $umfn = "";
		
		if(isset($re->fields['mfn'])){$mfn = $re->fields['mfn']; } //return "mfn ".$mfn; exit;
		if(isset($re->fields['inventario'])){$inv = $re->fields['inventario']; }	//echo $inv; exit;
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; }
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; } //echo $tit; exit; //return $tit; 
		if(isset($re->fields['tema'])){$tem = $re->fields['tema']; }	
		if(isset($re->fields['editorial'])){$edi = $re->fields['editorial']; }
		if(isset($re->fields['aaaa'])){$aaa = $re->fields['aaaa']; }
		if(isset($re->fields['tomo'])){$tom = $re->fields['tomo']; }
		if(isset($re->fields['revista'])){$rev = $re->fields['revista']; }
		if(isset($re->fields['pagina'])){$pag = $re->fields['pagina']; }
		if(isset($re->fields['ubicacion'])){$ubi = $re->fields['ubicacion']; }
		if(isset($re->fields['paginas'])){$pags = $re->fields['paginas']; }	
		if(isset($re->fields['repetido'])){$rep = $re->fields['repetido']; }  
		if(isset($re->fields['relaciona'])){$rel = $re->fields['relaciona']; }				
		if(isset($re->fields['edicion'])){$edic = $re->fields['edicion']; }
		if(isset($re->fields['isbn'])){$isb = $re->fields['isbn']; }
		if(isset($re->fields['observaciones'])){$obss = $re->fields['observaciones']; }
		if(isset($re->fields['observacion'])){$obs = $re->fields['observacion']; }
		// Préstamos
		$idP = $fep = $ipp = "";
		if(isset($re->fields['id_prestamo'])){$idP = $re->fields['id_prestamo']; }
		if(isset($re->fields['fep'])){$fep = date("d/m/Y",strtotime($re->fields['fep'])); }
		if(isset($re->fields['ipp'])){$ipp = $re->fields['ipp']; }
		// Clientes			
		$idC = $apec = $nomc = $tipodoc = $dnic = $cargoc = $catc = $dom_lab = "";
		$tel_lab = $mail_lab = $dom_part = $telf_part = $telm_part = $mail_part = "";
		$obsc = "";
		if(isset($re->fields['id_usuario'])){$idC = $re->fields['id_usuario']; }
		if(isset($re->fields['apellido'])){$apec = $re->fields['apellido']; }
		if(isset($re->fields['nombre'])){$nomc = $re->fields['nombre']; }
		if(isset($re->fields['tipodoc'])){$tipodoc = $re->fields['tipodoc']; }
		if(isset($re->fields['dni'])){$dnic = $re->fields['dni']; } 
		if(isset($re->fields['cargo'])){$cargoc = $re->fields['cargo']; }
		if(isset($re->fields['categoria'])){$catc = $re->fields['categoria']; }
		if(isset($re->fields['dom_lab'])){$dom_lab = $re->fields['dom_lab']; } 		
		if(isset($re->fields['tel_lab'])){$tel_lab = $re->fields['tel_lab']; } 
		if(isset($re->fields['mail_lab'])){$mail_lab = $re->fields['mail_lab']; } 
		if(isset($re->fields['dom_part'])){$dom_part = $re->fields['dom_part']; } 
		if(isset($re->fields['telf_part'])){$telf_part = $re->fields['telf_part']; } 
		if(isset($re->fields['telm_part'])){$telm_part = $re->fields['telm_part']; } 
		if(isset($re->fields['mail_part'])){$mail_part = $re->fields['mail_part']; } 
		if(isset($re->fields['observaciones'])){$obsc = $re->fields['observaciones']; } 
	
	
	//if($rep!=""){echo $rep; exit; }
	//if($rel!=""){echo $rel; exit; }
	
	
	// PARCHE la Vista ve_ejemplares tiene el campo tema_referencia
	
		if(isset($re->fields['tema_referencia'])){
			if($re->fields['tema_referencia']!=""){if($tem==""){$tem = $re->fields['tema_referencia']; }}						
		}	
		if($tem!=""){$tem = ucwords(strtolower($tem)); }
		$lotiene = "";
	
		if($busqueda==="inventario" OR $busqueda === "ubicacion"){
			if($pag=="0"){
				$salida.= armarUnidad($busqueda,$pag,$ubi,$estado,$idP,$idC,$fep,$apec,$nomc,$cargoc,$dom_lab,$inv,$tit,$aut,$tem,$obss,$aaa,$edi,$tom,$rev,$edic,$pags,$duplicados,$b,$liDa,'',$rel);			
			}else{ 
				$tt++; //echo $tt; exit;
				
				$salida.= '<div class="der"><span class="eti">';
				$salida.= 'Trabajo '.$tt." de ".($ca-1);
				$salida.= '</span></div>';	
				
				$salida.= armarTrabajo($busqueda,$tt,$ca,$inv,$pag,$tit,$tem,$obss,$obs,$aut,$pag,$b);	
				
			}				
		}//$busqueda=="inventario"
		
		
		if($busqueda==="todo" OR $busqueda==="sala" OR $busqueda==="bibli"){
			if($inv != $invAnt){ 
				$tt++;
				if($salida==''){$salida = '<div class="unte">'; }
				else{$salida.= '</div><div class="unte">'; }
				
				$salida.= '<div class="der"><span class="eti">';
				$salida.= 'Unidad '.$tt." de ".$ca;
				$salida.= '</span></div>';				
				$salida.= armarUnidad($busqueda,$pag,$ubi,'',$idP,$idC,$fep,$apec,$nomc,$cargoc,$dom_lab,$inv,$tit,$aut,$tem,$obss,$aaa,$edi,$tom,$rev,$edic,$pags,'',$b,$liDa,$forma,$rel);
			}else{
				$salida.= armarTrabajo($busqueda,$tt,$ca,$inv,$pag,$tit,$tem,$obss,$obs,$aut,$pag,$b);
			}
			//if($aut!=""){array_push($A,$aut);}
			 $invAnt = $inv;
			
		} //$busqueda==="todo"
		
		
		if($busqueda==="titulo" OR $busqueda==="autor"){//echo $inv." ".$invAnt; exit;
			if($inv != $invAnt){ 
				$tt++;
				if($salida==''){$salida = '<div class="unte">'; }
				else{$salida.= '</div><div class="unte">'; }
				
				$salida.= '<div class="der"><span class="eti">';
				$salida.= 'Unidad '.$tt." de ".$ca;
				$salida.= '</span></div>';				
				$salida.= armarUnidad($busqueda,$pag,$ubi,'',$idP,$idC,$fep,$apec,$nomc,$cargoc,$dom_lab,$inv,$tit,$aut,$tem,$obss,$aaa,$edi,$tom,$rev,$edic,$pags,'',$b,$liDa,$forma,$rel);
			}else{
				$salida.= armarTrabajo($busqueda,$tt,$ca,$inv,$pag,$tit,$tem,$obss,$obs,$aut,$pag,$b);
			}
			//if($aut!=""){array_push($A,$aut);}
			 $invAnt = $inv;
		}
		
		
		
		if($busqueda=="cliente"){
			$salida = armarCliente($idC,$apec,$nomc,$tipodoc,$dnic,$cargoc,$catc,$dom_lab,$tel_lab,$mail_lab,$dom_part,$telf_part,$telm_part,$mail_part,$obsc);
		}
		
		$re->MoveNext();	
	} // while
	
	if($busqueda!="inventario" AND $busqueda!="cliente"){
		$salida = '<div class="dato">Coincidencias: '.($ca).'</div>'.$salida;
	}
	
	//print_r($A);
	
	return $salida;
	
}



function armarCliente($idC,$apec,$nomc,$tipodoc,$dnic,$cargoc,$catc,$dom_lab,$tel_lab,$mail_lab,$dom_part,$telf_part,$telm_part,$mail_part,$obsc){
	
	$apenom = $datosL = $datosP = "";
	if($apec!=""){$apenom = $apec; }
	if($nomc!=""){
		if($apenom!=""){$apenom.= ", ".$nomc; }
		else{$apenom = $nomc; }
	}
	if($apenom!="" AND $dnic!=""){
		if($tipodoc!=""){$apenom.= "  ".$tipodoc." "; }
		$apenom.= $dnic." ";
	}		
	$salida = '<div class="apenom">'.$apenom.'</div>';
	if($cargoc!="" OR $catc!="" OR $dom_lab!="" OR $tel_lab!="" OR $mail_lab!="" OR $mail_lab!=""){
		$datosL = "<div>";
		if($cargoc!=""){$datosL.= '<span class="eti">Cargo: </span>'.ucwords(strtolower($cargoc)); }
		//if($catc!=""){$datosL.= " ".$catc; }		
		if($dom_lab!=""){$datosL.= '<br><span class="eti">Domicilio Laboral: </span>'.$dom_lab; }
		if($tel_lab!=""){$datosL.= '<br><span class="eti">Tel&eacute;fono Laboral: </span>'.$tel_lab; }
		if($mail_lab!=""){$datosL.= '<br><span class="eti">Email Laboral: </span>'.strtolower($mail_lab); }		
		$datosL.= "</div>";
	}
	
	if($dom_part!="" OR $telf_part!="" OR $telm_part!="" OR $mail_part!=""){
		$datosP = "<div>";
		if($dom_part!=""){$datosP.= '<br><span class="eti">Domicilio Particular: </span>'.$dom_part; }
		if($telf_part!=""){$datosP.= '<br><span class="eti">Tel&eacute;fono: </span>'.$telf_part; }
		if($telm_part!=""){$datosP.= '<br><span class="eti">Celular: </span>'.$telm_part; }
		if($mail_part!=""){$datosP.= '<br><span class="eti">Email Particular: </span>'.strtolower($mail_part); }
		$datosP.= "</div>";		
	}	
	$salida.= $datosL.$datosP;
	if($obsc!=""){$salida.= '<div><span class="eti">Obs.: '.$obsc.'</span></div>'; }
	//echo $salida; 
	return utf8_encode($salida);
}



function listarAutores($A,$inv,$aut,$pag){

}



function armarUnidad($busqueda,$pag,$ubi,$estado,$idP,$idC,$fep,$apec,$nomc,$cargoc,$dom_lab,$inv,$titu,$aut,$tema,$obss,$aaa,$edi,$tom,$rev,$edic,$pags,$duplicados,$b,$liDa,$forma,$rela){
	
	$usalida = $ulotiene =  $lineaDa = "";
	if($pag=="0"){
		$usalida = '<div class="dato tipo">';				
		if($ubi > 0){$usalida.= "LIBRO"; }
		else{$usalida.= "REVISTA"; }
		if($estado===""){
			if($idP>0){
				$ulotiene = '&nbsp;&nbsp;<span class="lotiene">PRESTADO: '; 
				if($fep!=""){$ulotiene.= ' '.$fep; } //echo $usuario." ".$fep; exit;
				if($apec!=""){$ulotiene.= ' a '.$apec.','; }
				if($nomc!=""){$ulotiene.= ' '.$nomc; }
				if($cargoc!=""){$ulotiene.= '. '.$cargoc; }
				if($dom_lab!=""){$ulotiene.= '. '.$dom_lab; }
				$ulotiene.= ' </span> <a class="masC" onclick="loTiene(\''.$idC.'\')"> + </a>';  				
			}
			$usalida.= $ulotiene;			
		}//$estado===""
		$usalida.= $estado; 
		$usalida.= '</div>'; 
		
		
		if($busqueda!="inventario"){
			$titu = resaltar($titu,$b); //echo $titu."<br>"; 
			if($tema!=""){$tema = resaltar($tema,$b);  } //echo $tema; exit;
		}
		
		if($titu!=""){$usalida.='<div class="dato titulo">'.$titu.'</div>'; }	
			
			
		
		if($aut!=""){
			$usalida.= '<a id="a'.$inv.'_'.$pag.'"></a>'; // a de autor
			$usalida.= '<div class="dato"><span class="eti">Autor: </span>'; 
			$usalida.= linkAutor($aut).'</div>'; 		
		}		
				
		if($tema!=""){$usalida.='<div class="dato"><span class="eti">Tema: </span>'.$tema.'</div>'; }						
		if($obss!=""){$usalida.='<div class="dato"><span class="eti">Observaciones: '.$obss.'</span></div>'; }		
		
		if($liDa==""){
			$lineaDa= '<div class="dato"><span class="eti">Inv.: </span>';//.$inv; 
			$lineaDa.= '<a href="#" onclick="';
			$lineaDa.= 'auxilia(\'inventario\',\'igual\',\''.$inv.'\',\'0\')';
			$lineaDa.= '">'.$inv.'</a>';
			
			if($aaa>"1936"){$lineaDa.= ' | <span class="eti">A&ntilde;o: </span>'.$aaa;  }
			if($edi!=""){$lineaDa.= ' | <span class="eti">Editorial: </span>'.$edi;  }							
			if($tom!=""){$lineaDa.= ' | <span class="eti">Tomo: </span>'.$tom;  }				
			if($rev!=""){$lineaDa.= ' | <span class="eti">Revista: </span>'.$rev;  }		
			if($edic!="" AND $edic!=0){$lineaDa.= ' | <span class="eti">Edici&oacute;n: </span>'.$edic;  }
			if($pags>0){$lineaDa.= ' | <span class="eti">P&aacute;ginas: </span>'.$pags;  }
	
	
			if($ubi > 0 AND $ubi!=""){
				$lineaDa.= ' | <span class="eti">Ubica.: </span>'; 
				$lineaDa.= '<a href="#" onclick="';
				$lineaDa.= 'auxilia(\'ubicacion\',\'igual\',\''.$ubi.'\',\'0\')';
				$lineaDa.= '">'.$ubi.'</a>';
			}else{
				if($ubi=="R"){$lineaDa.= ' | <span class="eti">Ubica.: </span>Sala de Lectura';  }	
				if($ubi=="F"){$lineaDa.= ' | <span class="eti">Ubica.: </span>Desconocida';  }						
			}
			
			if($rela!=""){
				$lineaDa.= ' | <span class="eti">Duplicado/s: </span>'.$rela; 
				$lineaDa.= ' <a onclick="verDuplicados(\''.$rela.'\')">Ver</a>';
			}
			
			$lineaDa.= "</div>";					
		}else{
			if($busqueda=="inventario"){$lineaDa=$liDa; }
		} // ($b=="")
		$usalida.= $lineaDa;
		$usalida.=$duplicados;//echo $salida;
	}//($upag=="0")
	return $usalida;
}


function armarTrabajo($busqueda,$tt,$ca,$inv,$pag,$titu,$tema,$obss,$obs,$aut,$pag,$b){
	if($busqueda=="titulo"){
		$titu = resaltar($titu,$b); 
		if($tema!=""){$tema = resaltar($tema,$b); }
	}
	
	
		
	$trabajo = '<div id="'.$inv.'_'.$pag.'" class="trabajo">';				
	if($titu!=""){$trabajo.='<div class="dato titulo">'.$titu.'</div>'; }				
	if($tema!=""){$trabajo.='<div class="dato"><span class="eti">Tema: </span>'.$tema.'</div>'; }							
	if($obss!=""){$trabajo.='<div class="dato"><span class="eti">Observaciones: '.$obss.'</span></div>'; }				
	if($obs!=""){$trabajo.='<div class="dato"><span class="eti">Observaciones: '.$obs.'</span></div>'; }				
	if($aut!=""){
		//$trabajo.= '<a id="a'.$inv.'_'.$pag.'"></a>'; // a de autor
		$trabajo.='<div class="dato"><span class="eti">Autor: </span>'.linkAutor($aut).'</div>'; 
	}	
	if($pag > 0){$trabajo.='<div class="dato"><span class="eti">P&aacute;gina: </span>'.$pag.'</div>'; }	
	$trabajo.= '</div>';		
	return $trabajo;
}


function resaltar($cadena,$V){ 
	//$cadena = sinacentos($cadena);&#xD3;
	$cadena = strtoupper($cadena);
	//$cadena = str_replace(chr(ord('ñ')),'Ñ',$cadena);
//	$cadena = str_replace('ó','Ó',$cadena);
//	echo $cadena."<br>"; //exit;
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	
	//$V = explode(" ",$V);
	$L = count($V); 
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
		//	$vj = strtoupper($V[$j]); //pasar a mayúsculas
			$vj = $V[$j];
			$vj = trim($vj);
		//	$vj = str_replace('´ó','Ó',$vj);
			//$vj = str_replace(chr(ord('ñ')),'Ñ',$vj);
		//	echo "<hr>vj:".$vj."<br>"; //exit;
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
	//	echo "Patron: ".$patron."<br>";
			//$patron = utf8_encode($patron);
		//	 echo $cadena."<br>"; //exit;
			
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
	//		echo "<br>encontrado: ".$encontrado."<br>";
			if($encontrado){
				//print "Se han encontrado $encontrado coincidencias.<br>";
				foreach($coincidencias[0] as $coincide){
				//	print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
				//	echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					$v1 = "/".$coincide[0]."/"; //echo "v1 ".$v1."<br>";
					$v2 = '<span class="resaltado">'.$coincide[0].'</span>';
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


function linkAutor($autT){
	$link = "";
	$A = array();	
	$pos = strripos($autT,';'); // separación de autores con punto y coma
	if($pos === false){
		$pos1 = strripos($autT,'-'); // separación de autores con guion
		if($pos1 !== false){$A = explode("-",$autT); }
	}else{$A = explode(";",$autT); } 
	
	if(count($A)==0){array_push($A,$autT); }
	$lA = count($A);
	// echo $lA."<br>".$autT."<br>"; print_r($A); //exit;					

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
			$au = '<a href="#" onclick="';
			$au.= 'auxilia(\'autor\',\'no\',\''.$ax.'\',\'0\')';
			$au.= '">'.$a.'</a>';
			if($k==0){
				$link = $au; 
			}else{$link.= '&nbsp;|&nbsp;'.$au; }
		}	//echo $a; exit;
	} // for

	return $link;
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
?>