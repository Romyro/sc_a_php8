<?php
function registros($db,$re,$ca,$forma,$dato,$acc){

//	echo $ca."<br>".$acc."<br>"; //exit;
	$salida = '';
	
	if($acc === "todo"){		
		$inv_antes = "";
		$t = 0;		
	}
	
	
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
// uni_prestamos
		$idP = "";
		if(isset($re->fields['id_prestamo'])){$idP = $re->fields['id_prestamo']; } // return "id_prestamo: " .$id_prestamo; exit;
		
// INVENTARIO OR UBICACION		
		if($acc == "inventario" || $acc == "ubicacion"){
			if($pag == 0){
				$salida.= armarUnidad($inv,$tit,$tem,$aut,$obs,$obss,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$idO,$idP,$acc);
				if($rel > 0){$salida.= sonDuplica($db,$inv,$rel,$A=array(),$inv); } 
				$salida.= '<div class="row datot"><div class="c100">&nbsp;</div></div>';				
			} // $pag == 0			
			if($pag > 0){$salida.= armarTema($inv,$tit,$tem,$aut,$pag,$obss,$obs); }			
		} // $acc == "inventario" || $acc == "ubicacion"
		
// TODO		
		if($acc === "todo"){
			/*
			if(count($dato) > 0){
				if($tit != ""){$tit = resaltar($tit,$dato); }
				if($tem != ""){$tem = resaltar($tem,$dato); }
			}
			*/
			if($inv_antes != $inv){
				$t++;
				$salida.= '<div class="row datot contador">
							<div class="c100 der"><span class="eti">Papel: '.$t.' / '.$ca.'</span></div>
						</div>';	
				
				if($pag == 0){
					if($inv_antes==""){$salida.= '<div id="u'.$inv.'">'; }
					else{$salida.= '</div><div id="u'.$inv.'">';	}
					$salida.= armarUnidad($inv,$tit,$tem,$aut,$obs,$obss,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$idO,$idP,$acc);
					if($rel > 0){$salida.= sonDuplica($db,$inv,$rel,$A=array(),$inv); } 
					$salida.= '<div class="row datot"><div class="c100">&nbsp;</div></div>'; 	//echo $salida; exit;			
				} // $pag == 0	
									
			}else{
				if($pag > 0){$salida.= armarTema($inv,$tit,$tem,$aut,$pag,$obss,$obs); }				
				//$salida.= '<div class="row datot"><div class="c100">&nbsp;</div></div>';
			}
			$inv_antes = $inv;	
		} // $acc === "todo"
		
	

		$re->MoveNext();	
	} // while
	
	if($acc === "todo"){$salida.= '</div>'; }
	if($acc == "inventario" || $acc == "ubicacion"){$salida = '<div id="u'.$inv.'">'.$salida.'</div>'; }
	return $salida;
	
}

?>
