<?php


function registros($db,$re,$ca,$busqueda,$forma,$D){
//	echo $ca." - ".$busqueda." - ".$forma."<br>";
//	print_r($D);
	//exit;	
//echo "&#xC1;"; exit;
//	echo "<br>ca: ".$ca;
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
		if(isset($re->fields['paginas'])){$pags = $re->fields['paginas']; }	//echo $pags; exit;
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
	
	// PARCHE la Vista ve_ejemplares tiene el campo tema_referencia
		if(isset($re->fields['tema_referencia'])){
			if($re->fields['tema_referencia']!=""){if($tem==""){$tem = $re->fields['tema_referencia']; }}						
		}	
		
		
		
// INVENTARIO	
		if($busqueda==="inventario"){
			
			if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0) ){
				
				$invO = buscarOriginal($db,$inv); //echo "invO: ".$invO."<br>"; 
				
				if($inv == $invO){
					$salida.= esUnidad($busqueda,$D,$inv,$aut,$tit,$tem,$edi,$aaa,$tom,$rev,$pags,$ubi,$rep,$rel,$edic,$isb,$obs,$obss,$idP,$fep,$idC,$apec,$nomc,$cargoc);
					$salida.= sonDuplicados($db,$invO,$inv,'',$inv);					
				}else{					
					$salida.= soloUnidad($db,$busqueda,$D,$invO,$inv,$edi,$aaa,$rev,$tom,$edic,$pags,$ubi,$idP,$fep,$idC,$apec,$nomc,$cargoc); 
					$salida.= sonDuplicados($db,$invO,$inv,'',$inv);
				}
				
				$salida.= '<div class="row dato">&nbsp;</div>';
				$salida.= consultarTemas($db,$busqueda,$D,$invO);
			}
			
			if($rep=="" AND ($rel=="0" OR $rel == "")){			
				$salida.= esUnidad($busqueda,$D,$inv,$aut,$tit,$tem,$edi,$aaa,$tom,$rev,$pags,$ubi,$rep,$rel,$edic,$isb,$obs,$obss,$idP,$fep,$idC,$apec,$nomc,$cargoc);	
				$salida.= '<div class="row dato">&nbsp;</div>';
				$salida.= consultarTemas($db,$busqueda,$D,$inv);												
			}
		} // $busqueda=="inventario"
		
		
// UBICACION	
		if($busqueda==="ubicacion"){
			$tt++;
			$salida.= '<div class="row nume"><div class="c90">&nbsp;</div><div class="c10 der">'.$tt.' / '.$ca.'</div></div>';
						
			if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0) ){
				
				$invO = buscarOriginal($db,$inv); //echo "invO: ".$invO."<br>"; 
				
				if($inv == $invO){
					$salida.= esUnidad($busqueda,$D,$inv,$aut,$tit,$tem,$edi,$aaa,$tom,$rev,$pags,$ubi,$rep,$rel,$edic,$isb,$obs,$obss,$idP,$fep,$idC,$apec,$nomc,$cargoc);
					$salida.= sonDuplicados($db,$invO,$inv,'',$inv);
					$salida.= '<div class="row dato">&nbsp;</div>';				
				}else{					
					$salida.= soloUnidad($db,$busqueda,$D,$invO,$inv,$edi,$aaa,$rev,$tom,$edic,$pags,$ubi,$idP,$fep,$idC,$apec,$nomc,$cargoc,''); 
					$salida.= sonDuplicados($db,$invO,$inv,'',$inv);
					$salida.= '<div class="row dato">&nbsp;</div>';
				}
			}
			
			if($rep=="" AND ($rel=="0" OR $rel == "")){			
				$salida.= esUnidad($busqueda,$D,$inv,$aut,$tit,$tem,$edi,$aaa,$tom,$rev,$pags,$ubi,$rep,$rel,$edic,$isb,$obs,$obss,$idP,$fep,$idC,$apec,$nomc,$cargoc);				
			}

		} // $busqueda==="ubicacion"
		
		
// TODO // AUTOR // TITULO

	if($busqueda==="todo" OR $busqueda==="autor" OR $busqueda=="titulo"){
		
		if($inv != $invAnt){ $tt++;
			
			if($pag == 0){
				
				if($salida==""){$salida.= '<div class="row nume der">'.$tt.' / '.$ca.'</div><div class="todo">'; }
				else{$salida.= '</div><div class="row nume der">'.$tt.' / '.$ca.'</div><div class="todo">';}
				//if($inv=="20911"){echo "fep: ".$fep; exit;}
				if($idC > 0){
					$sqlC = "SELECT c.apellido, c.nombre, c.cargo FROM uni_clientes AS c 
							WHERE c.id_usuario LIKE '".$idC."' ";
					$resC = $db->Execute($sqlC) or die("Error: $sqlC. " . $db->ErrorMsg());
					$canC = $resC->RecordCount(); 
					if($canC == 1){
						$apec = $resC->fields['apellido'];
						$nomc = $resC->fields['nombre'];
						$cargoc = $resC->fields['cargo'];
					}
					
				} // $idC > 0

				$salida.= esUnidad($busqueda,$D,$inv,$aut,$tit,$tem,$edi,$aaa,$tom,$rev,$pags,$ubi,$rep,$rel,$edic,$isb,$obs,$obss,$idP,$fep,$idC,$apec,$nomc,$cargoc);	
				if($rel > 0){$salida.= sonDuplicados($db,$inv,$inv,'',$inv); }	
				
				$salida.= '<div  class="dato">&nbsp; </div>';		
			} // $pag == 0
			
		} // $inv != $invAnt
		
		if($inv == $invAnt){
			if($pag > 0){$salida.= armarTema($busqueda,$D,$inv,$aut,$tit,$tem,$pag,$obs,$obss); }			
		}
		
		$invAnt = $inv;	
		
	} // $busqueda==="todo"

	if($busqueda=="usuario"){
		$salida = armarCliente($idC,$apec,$nomc,$tipodoc,$dnic,$cargoc,$catc,$dom_lab,$tel_lab,$mail_lab,$dom_part,$telf_part,$telm_part,$mail_part,$obsc);
	}


		$re->MoveNext();	
	} // while
	
	if($busqueda!="inventario" AND $busqueda!="usuario"){
		$salida = '<div class="dato">Coincidencias: '.($ca).'</div>'.$salida;
	}
	
	
	if($busqueda == "todo" AND $salida!=""){$salida.= '</div>'; }
	//print_r($A);
	
	return $salida;
	
}


?>