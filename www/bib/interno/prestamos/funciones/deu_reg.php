<?php
function sonRegistros($db,$re,$ca,$acc){
	
	//return "<br>ca: ".$ca."<br>acc: ".$acc; exit;
	$sale = "";
		
			
	while(!$re->EOF){	// unidades
		$mfn = $inv = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = ""; 
		$ubi = $tem = $pag = $obss = $rep = $rel = $pags = $obs = $edic = $isb = $web = "";
		 
		if(isset($re->fields['mfn'])){$mfn = $re->fields['mfn']; } // return "mfn: " .$mfn; exit; 
		if(isset($re->fields['inventario'])){$inv = $re->fields['inventario']; } // return "inventario: " .$inv; exit; 
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; } // return "autor: " .$aut; exit; 
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; } // return "titulo: " .$tit; exit; 
		if(isset($re->fields['editorial'])){$edi = $re->fields['editorial']; } // return "editorial: " .$edi; exit; 
		if(isset($re->fields['aaaa'])){$aaa = $re->fields['aaaa']; } // return "aaaa: " .$aaa; exit; 
		if(isset($re->fields['mm'])){$mm = $re->fields['mm']; } // return "mm: " .$mm; exit; 
		if(isset($re->fields['tomo'])){$tom = $re->fields['tomo']; } // return "tomo: " .$tom; exit; 
		if(isset($re->fields['revista'])){$rev = $re->fields['revista']; } // return "revista: " .$rev; exit; 
		if(isset($re->fields['ubicacion'])){$ubi = $re->fields['ubicacion']; } // return "ubicacion: " .$ubi; exit; 
		if(isset($re->fields['tema'])){$tem = $re->fields['tema']; } // return "tema: " .$tem; exit; 
		if(isset($re->fields['pagina'])){$pag = $re->fields['pagina']; } // return "pagina: " .$pag; exit; 
		if(isset($re->fields['observaciones'])){$obss = $re->fields['observaciones']; } // return "observaciones: " .$obss; exit; 
		if(isset($re->fields['repetido'])){$rep = $re->fields['repetido']; } // return "repetido: " .$rep; exit; 
		if(isset($re->fields['relaciona'])){$rel = $re->fields['relaciona']; } // return "relacion: " .$rel; exit; 
		if(isset($re->fields['paginas'])){$pags = $re->fields['paginas']; } // return "paginas: " .$pags; exit; 
		if(isset($re->fields['observacion'])){$obs = $re->fields['observacion']; } // return "observacion: " .$obs; exit; 
		if(isset($re->fields['edicion'])){$edic = $re->fields['edicion']; } // return "edicion: " .$edic; exit; 
		if(isset($re->fields['isbn'])){$isb = $re->fields['isbn']; } // return "isbn: " .$isb; exit;
		if(isset($re->fields['web'])){$web = $re->fields['web']; } // return "web: " .$web; exit;
		
		// uni_prestamos
		$id_prestamo = $id_usuario = $fecp = $revp = $ipp = $altap = $vence = $ra = ""; // ra: renovación automática
		
		if(isset($re->fields['id_prestamo'])){$id_prestamo = $re->fields['id_prestamo']; } // return "idP: " .$idP; exit; 
		if(isset($re->fields['id_usuario'])){$id_usuario = $re->fields['id_usuario']; } // return "idP: " .$idP; exit; 
		if(isset($re->fields['fecp'])){$fecp = date("d/m/Y",strtotime($re->fields['fecp'])); } // return "fecp: " .$fecp; exit; 
		if(isset($re->fields['revp'])){$revp = $re->fields['revp']; } // return "revp: " .$revp; exit; 
		if(isset($re->fields['ipp'])){$ipp = $re->fields['ipp']; } // return "ipp: " .$pip; exit; 
		if(isset($re->fields['altap'])){$altap = $re->fields['altap']; } // return "altap: " .$altap; exit; 
		if(isset($re->fields['vence'])){$vence = date("d/m/Y",strtotime($re->fields['vence'])); } // return "vence: " .$vence; exit; 
		if(isset($re->fields['ra'])){$ra = $re->fields['ra']; } // return "ra: " .$ra; exit; 
		
		// uni_reclamos
		$id_reclamo = $f_reclamo = $pormail = $portelefono = "";
		
		if(isset($re->fields['id_reclamo'])){$id_reclamo = $re->fields['id_reclamo']; } 
		if(isset($re->fields['f_reclamo'])){$f_reclamo = $re->fields['f_reclamo']; } 
		if(isset($re->fields['pormail'])){$pormail = $re->fields['pormail']; } 
		if(isset($re->fields['portelefono'])){$portelefono = $re->fields['portelefono']; } 
		
		
		// uni_clientes
		$id_usuario = $apec = $nomc = $tip = $dni = $cargo = $cat = $dom = $tel = $mail_l = "";
		$domp = $tel_p = $celu = $mail_p = $obsc = $estc = "";
		
		if(isset($re->fields['id_usuario'])){$id_usuario = $re->fields['id_usuario']; } // return "idC: " .$idC; exit; 
		if(isset($re->fields['apellido'])){$apec = $re->fields['apellido']; } // return "apellido: " .$apec; exit; 
		if(isset($re->fields['nombre'])){$nomc = $re->fields['nombre']; } // return "nombre: " .$nomc; exit; 
		if(isset($re->fields['tipodoc'])){$tip = $re->fields['tipodoc']; } // return "tipodoc: " .$tip; exit; 
		if(isset($re->fields['dni'])){$dni = $re->fields['dni']; } // return "dni: " .$dni; exit; 
		if(isset($re->fields['cargo'])){$cargo = $re->fields['cargo']; } // return "cargo: " .$car; exit; 
		if(isset($re->fields['categoria'])){$cat = $re->fields['categoria']; } // return "categoria: " .$cat; exit; 
		if(isset($re->fields['dom_lab'])){$dom = $re->fields['dom_lab']; } // return "dom_lab: " .$dom; exit; 
		if(isset($re->fields['tel_lab'])){$tel = $re->fields['tel_lab']; } // return "tel_lab: " .$tel; exit; 
		if(isset($re->fields['mail_lab'])){$mail_l = $re->fields['mail_lab']; } // return "mail_lab: " .$mail_l; exit; 
		if(isset($re->fields['dom_part'])){$domp = $re->fields['dom_part']; } // return "dom_part: " .$domp; exit; 
		if(isset($re->fields['telf_part'])){$tel_p = $re->fields['telf_part']; } // return "telf_part: " .$tel_p; exit; 
		if(isset($re->fields['telm_part'])){$celu = $re->fields['telm_part']; } // return "telm_part: " .$celu; exit; 
		if(isset($re->fields['mail_part'])){$mail_p = $re->fields['mail_part']; } // return "mail_part: " .$mail_p; exit; 
		if(isset($re->fields['obsc'])){$obsc = $re->fields['obsc']; } // return "cobservaciones: " .$obsc; exit; 
		if(isset($re->fields['estadoc'])){$estc = $re->fields['estadoc']; } // return "estado: " .$estc; exit; 
		
		// uni_revistas
		$idR = $rno = "";		
		
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; } // return "idR: " .$idR; exit; 
		if(isset($re->fields['rnombre'])){$rno = $re->fields['rnombre']; } // return "rnombre: " .$rno; exit;
			
		
		if($acc === "listado"){
			if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0) ){
				$invO = "";
				$invO = buscarOriginal($db,$inv); 
				
				if($inv == $invO){
					$sale.= armarLineaP($inv,$tit,$aut,$tom,$rev,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$apec,$nomc,$ipp,"","",$id_reclamo);
				}else{
					$sql2 = "SELECT u.autor, u.titulo, u.editorial, u.tomo, u.revista, u.mm,  
							u.tema_referencia AS tema, u.observaciones, u.observacion, u.ubicacion, 
							u.web 
							FROM unidades AS u 
							WHERE u.pagina LIKE '0' 
							AND u.inventario LIKE '".$invO."' "; //echo $sql2; exit;			
														
					$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
					$can2 = $res2->RecordCount();
					
					if($can2 == 1){
						$aut2 = $tit2 = $edi2 = $tom2 = $rev2 = $mm2 = $tem2 = $ubiO = "";
						if(isset($res2->fields['autor'])){$aut2 = $res2->fields['autor']; } 						
						if(isset($res2->fields['titulo'])){$tit2 = $res2->fields['titulo']; } 						
						if(isset($res2->fields['editorial'])){$edi2 = $res2->fields['editorial']; } 					
						if(isset($res2->fields['tomo'])){$tom2 = $res2->fields['tomo']; } 					
						if(isset($res2->fields['revista'])){$rev2 = $res2->fields['revista']; } 					
						if(isset($res2->fields['mm'])){$mm2 = $res2->fields['mm']; } 					
						if(isset($res2->fields['tema'])){$tem2 = $res2->fields['tema']; } 					
						if(isset($res2->fields['ubicacion'])){$ubiO = $res2->fields['ubicacion']; } 
						$sale.= armarLineaP($inv,$tit2,$aut2,$tom2,$rev2,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$apec,$nomc,$ipp,$invO,$ubiO,$id_reclamo);						
						
					} // $can2 == 1					
				}
			}else{$sale.= armarLineaP($inv,$tit,$aut,$tom,$rev,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$apec,$nomc,$ipp,"","",$id_reclamo); }
			
		} //$acc === "listado"

		$re->MoveNext();	
	} // while
	
	
	
	return $sale;
	
}


function armarLineaP($inv,$ti,$au,$to,$re,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$apec,$nomc,$ipp,$iO,$uO,$id_reclamo){
	
	$linea = '<tr>';
		$linea.= '<td width="7%" class="cen">'.$inv.'</td>';
		$linea.= '<td width="33%">';
			$linea.= mb_strtoupper($ti).'<br>';
			if($to != "" OR $re != "" OR $ubi != ""){
				if($to != "" ){$linea.= '<span class="eti">Tomo: </span>'.$to.'&nbsp; - &nbsp;'; }
				if($re != "" ){$linea.= '<span class="eti">Rev.: </span>'.$re.'&nbsp; - &nbsp;'; }
				if($ubi != "" ){$linea.= '<span class="eti">Ubi.: </span>'.$ubi; }
			}
			if($au!=""){$linea.= '<br><span class="eti">Autor: </span>'.$au; }
			if($iO > 0){
				$linea.= '<br><span class="eti">Duplicado de Inv. : '.$iO;
				if($uO != ""){$linea.= ' - Ubi.: '.$uO; }
				$linea.= '</span>'; }
		$linea.= '</td>';
		$linea.= '<td width="20%">'.strtoupper($apec);
		if($apec != ""){$linea.= ', '.$nomc; }
		$linea.= '</td>';		
		$linea.= '<td width="10%" class="cen">'.$fecp.'</td>';
		$linea.= '<td width="10%" class="cen">'.$vence.'</td>';
		$linea.= '<td width="10%">';
			if($id_reclamo > 0 ){$linea.= "reclamado"; }
		$linea.= '</td>';
		$linea.= '<td width="10%">reclamar</td>';
	$linea.= '</tr>';
	
	return $linea;
}



function armarUnidad22($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$idP,$fecp,$ra,$apec,$nomc,$ipp,$iO,$uO){
	$unidad = $d = $p = $iu = ""; 
	if(strtoupper($ubi)==="R"){$u = "Sala"; }
	else{$u = $ubi; }

	$unidad.= '<div class="row">
                	<div class="c15 cen">'.$inv.'</div>
                    <div class="c15 cen">'.$u.'</div>
                    <div class="c70">'.$tit;
	if($aut!=""){$unidad.= '<br><span class="eti">Autor: </span>'.$aut; }
	if($edi!=""){$d = '<br><span class="eti">Editorial: </span>'.$edi; }
	if($tom!=""){
		if($d!=""){$d.= ' | '; }
		else{$d.= '<br>'; }
		$d.= '<span class="eti">Tomo: </span>'.$tom; 
	}
	if($rev!=""){
		if($d!=""){$d.= ' | '; }
		else{$d.= '<br>'; }
		$d.= '<br><span class="eti">Rev.: </span>'.$rev; 
	}
	if($aaa>0){
		if($d!=""){$d.= ' | '; }
		else{$d.= '<br>'; }
		$d.= '<span class="eti">A&ntilde;o: </span>'.$aaa; 
	}
	$unidad.= $d;
	
	
	if($iO!="" OR $uO!=""){
		$iu = "";
		if($iO != ""){$iu = '<span class="eti">Inv. '.$iO.'</span>'; }
		if($uO != ""){
			if($iu!=""){$iu.= ' - '; }
			$iu.= '<span class="eti">Ubi. '.$uO.'</span>';
		}
		$unidad.= '<br><span class="eti">Duplicado de </span>'.$iu;
	}
	
	
	if($idP>0){
		$p = '<br><span class="rojo">Prestado: </span>'.$fecp;
		// PARCHE para sistema anterior
		if($ra=="" OR $ra < 5){$ra = 5; }
		// Fin parche 
		$p.= ' - <span class="eti">Vence: </span>'.AddWorkDays($fecp, $ra);
		if($ipp!=""){$p.= '<br><span class="eti">* Tramit&oacute; Ip: '.$ipp.'<span>'; }
	}else{
		$p = '<div class="der"><button id="s'.$inv.'" ';
		$p.= 'onclick="eligeUni(this,\''.$inv.'\',\''.$ubi.'\',\''.$tit.'\',\''.$aut.'\',\''.$tom.'\',\''.$rev.'\')">Seleccionar</button></div>';
	}
	
	$unidad.= $p;
	$unidad.= '</div></div>';
	return $unidad;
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


function AddDays($fecha, $ndiasasumar){
    list($dia, $mes, $año) = explode("/", $fecha);
    $nueva = mktime(0, 0, 0, $mes, $dia, $año) + $ndiasasumar * 24 * 60 * 60;
    $nuevafecha = date("d/m/Y", $nueva);
    return($nuevafecha);
}

function AddWorkDays($fecha, $ndiashabilesasumar){
    $i=0;
    $inhabiles = array('24/12/'.date("Y").'','31/12/'.date("Y"), '09/07/'.date("Y"), '25/07/'.date("Y"), '16/11/'.date("Y"));
    while ($i < $ndiashabilesasumar) {
        $fecha = AddDays($fecha, 1);
        list($dia, $mes, $año) = split("/", $fecha);
        if(date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 6 && date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 7){
            if(!in_array($fecha,$inhabiles)){$i += 1;}
        }
    }
    return $fecha;
}
	

?>