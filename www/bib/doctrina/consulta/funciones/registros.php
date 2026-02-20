<?php
function registros($db,$re,$ca,$acc){
	$salida = '';
	while(!$re->EOF){		

// unidades		
		$mfn = $inv = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = ""; 
		$ubi = $tem = $pag = $obss = $rep = $rel = $pags = $obs = $edic = $isb = $web = $idO = "";
		 
		if(isset($re->fields['mfn'])){$mfn = $re->fields['mfn']; } // return "mfn: " .$mfn; exit; 
		if(isset($re->fields['inventario'])){$inv = $re->fields['inventario']; } // return "inventario: " .$inv; exit; 
		if(isset($re->fields['autor'])){$aut = trim($re->fields['autor']); } // return "autor: " .$aut; exit; 
		if(isset($re->fields['titulo'])){$tit = trim($re->fields['titulo']); } // return "titulo: " .$tit; exit; 
		if(isset($re->fields['editorial'])){$edi = trim($re->fields['editorial']); } // return "editorial: " .$edi; exit; 
		if(isset($re->fields['aaaa'])){$aaa = trim($re->fields['aaaa']); } // return "aaaa: " .$aaa; exit; 
		if(isset($re->fields['mm'])){$mm = trim($re->fields['mm']); } // return "mm: " .$mm; exit; 
		if(isset($re->fields['tomo'])){$tom = trim($re->fields['tomo']); } // return "tomo: " .$tom; exit; 
		if(isset($re->fields['revista'])){$rev = trim($re->fields['revista']); } // return "revista: " .$rev; exit; 
		if(isset($re->fields['ubicacion'])){$ubi = trim($re->fields['ubicacion']); } // return "ubicacion: " .$ubi; exit; 
		if(isset($re->fields['tema'])){$tem = trim($re->fields['tema']); } // return "tema: " .$tem; exit; 
		if(isset($re->fields['pagina'])){$pag = trim($re->fields['pagina']); } // echo "<br>pagina: " .$pag."<br>"; //exit; 
		if(isset($re->fields['observaciones'])){$obss = trim($re->fields['observaciones']); } // return "observaciones: " .$obss; exit; 
		if(isset($re->fields['repetido'])){$rep = trim($re->fields['repetido']); } // return "repetido: " .$rep; exit; 
		if(isset($re->fields['relaciona'])){$rel = trim($re->fields['relaciona']); } // return "relacion: " .$rel; exit; 
		if(isset($re->fields['paginas'])){$pags = trim($re->fields['paginas']); } // return "paginas: " .$pags; exit; 
		if(isset($re->fields['observacion'])){$obs = trim($re->fields['observacion']); } // return "observacion: " .$obs; exit; 
		if(isset($re->fields['edicion'])){$edic = trim($re->fields['edicion']); } // return "edicion: " .$edic; exit; 
		if(isset($re->fields['isbn'])){$isb = $re->fields['isbn']; } // return "isbn: " .$isb; exit;
		if(isset($re->fields['web'])){$web = $re->fields['web']; } // return "web: " .$web; exit;
	  	if(isset($re->fields['idO'])){$idO = $re->fields['idO']; } // formato online tabla uni_webU, campo id_online

//
		
		if($pag==0){//echo "<br>".$pag."<br>"; //exit;
			
			if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)){ // HAY DUPLICADOS
				//echo "<br>Buscar original";
				$invO = buscarOriginal($db,$inv);
				if($inv == $invO){ 
					// ES ORIGINAL CON DUPLICADOS				
					$salida.= armarUnidad($inv,$tit,$tem,$aut,$obs,$obss,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$rel,$idO,'','',$acc);
					$salida.= sonDuplica($db,$invO,'','',$invO);
				}else{
					// NO ES ORIGINAL, ES DUPLICADO
					$sql2 = "SELECT u.autor, u.titulo, u.editorial, u.tomo, u.revista, u.mm, u.tema_referencia AS tema, 
							 u.observaciones, u.observacion, u.ubicacion, u.web 
							 FROM unidades AS u 
							 WHERE u.pagina LIKE '0' 
							 AND u.inventario LIKE '".$invO."' "; //echo $sql2; exit;
					$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
					$can2 = $res2->RecordCount();
						
					if($can2 == 1){
						  $tit2 = $tem2 = $aut2 = $obss2 = $obs2 = $edi2 = $aaa2 = "";
						  $rev2 = $tom2 = $mm2 = $edic2 = $pags2 = $ubiO = $rel2 = $idO2 = "";						
						  if(isset($res2->fields['titulo'])){$tit2 = $res2->fields['titulo']; }				
						  if(isset($res2->fields['tema'])){$tem2 = $res2->fields['tema']; } 
						  if(isset($res2->fields['autor'])){$aut2 = $res2->fields['autor']; }
						  if(isset($res2->fields['observaciones'])){$obss2 = $res2->fields['observaciones']; }						  
						  if(isset($res2->fields['observacion'])){$obs2 = $res2->fields['observacion']; }					
						  if(isset($res2->fields['editorial'])){$edi2 = $res2->fields['editorial']; } 						  	
						  if(isset($res2->fields['aaaa'])){$aaa2 = $res2->fields['aaaa']; }					
						  if(isset($res2->fields['revista'])){$rev2 = $res2->fields['revista']; } 					
						  if(isset($res2->fields['tomo'])){$tom2 = $res2->fields['tomo']; } 				
						  if(isset($res2->fields['mm'])){$mm2 = $res2->fields['mm']; } 						
						  if(isset($res2->fields['edicion'])){$edic2 = $res2->fields['edicion']; } 						
						  if(isset($res2->fields['paginas'])){$pags2 = $res2->fields['paginas']; } 						
						  if(isset($res2->fields['ubicacion'])){$ubiO = $res2->fields['ubicacion']; } 							
						  if(isset($res2->fields['relaciona'])){$rel2 = $res2->fields['relaciona']; } 
						  if(isset($res2->fields['idO'])){$idO2 = $res2->fields['idO']; } 	
						  
						  //if($aaa2 === "" AND $aaa > 0){$aaa2=$aaa;}
									  
						  $salida.= armarUnidad($inv,$tit2,$tem2,$aut2,$obs2,$obss2,$edi2,$aaa,$rev2,$tom2,$mm2,$edic2,$pags2,$ubi,'',$idO2,'','',$acc);
						  $salida.= sonDuplica($db,$invO,'','',$inv);
					} // $can2 == 1		
				} // $inv == $invO								
			}else{// strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)			
				
				// ES ORIGINAL NO HAY  DUPLICADOS
				$salida.= armarUnidad($inv,$tit,$tem,$aut,$obs,$obss,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$rel,$idO,'','',$acc);				
			} // // strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)
		} // $pag===0
		
		if($pag > 0){//echo $pag."<br>";			
			$salida.= armarTema($inv,$tit,$tem,$aut,$pag,$obss,$obs);		
		}
		//echo $salida; exit;
		
		$re->MoveNext();	
	} // while
	
	return $salida;
	
}

?>
