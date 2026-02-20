<?php
function sonCampos($db,$re,$ca,$busqueda,$forma,$dato,$accion){
	
	$sale = "";
	
	$invO = $ubiO = ""; // inventario original, ubicación original
	
		
	if($accion === "sonTemas"){
		$t = 1;
		//$sale.= '<div class="dato">&nbsp; </div>';		
	}
	
	if($accion === "porTodo"){
		$inv_antes = "";
		$t = 0;
		//$sale.= '<div class="dato">Coincidencias: '.$ca.'</div>';	
		//print_r($dato);
	}
		
	
	while(!$re->EOF){	// unidades
		$mfn = $inv = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = ""; 
		$ubi = $tem = $pag = $obss = $rep = $rel = $pags = $obs = $edic = $isb = $web = $idO = "";
		 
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
	  	if(isset($re->fields['idO'])){$idO = $re->fields['idO']; } // formato online tabla uni_webU, campo id_online
		
		// uni_prestamos
		$idP = $fecp = $revp = $ipp = $altap = "";		
		
		if(isset($re->fields['idP'])){$idP = $re->fields['idP']; } // return "idP: " .$idP; exit; 
		if(isset($re->fields['fecp'])){$fecp = date("d/m/Y",strtotime($re->fields['fecp'])); } // return "fecp: " .$fecp; exit; 
		if(isset($re->fields['revp'])){$revp = $re->fields['revp']; } // return "revp: " .$revp; exit; 
		if(isset($re->fields['ipp'])){$ipp = $re->fields['ipp']; } // return "ipp: " .$pip; exit; 
		if(isset($re->fields['altap'])){$altap = $re->fields['altap']; } // return "altap: " .$altap; exit; 	
		
		// uni_clientes
		$idC = $apec = $nomc = $tip = $dni = $cargo = $cat = $dom = $tel = $mail_l = "";
		$domp = $tel_p = $celu = $mail_p = $obsc = "";
		
		if(isset($re->fields['idC'])){$idC = $re->fields['idC']; } // return "idC: " .$idC; exit; 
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
		if(isset($re->fields['observaciones'])){$obsc = $re->fields['observaciones']; } // return "cobservaciones: " .$obsc; exit; 
		
		
		// uni_revistas
		$idR = $rno = "";
		
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; } // return "idR: " .$idR; exit; 
		if(isset($re->fields['rnombre'])){$rno = $re->fields['rnombre']; } // return "rnombre: " .$rno; exit;
		
		
		if(trim($tit)!=""){$tit = trim(mb_strtoupper($tit)); }
		if(trim($tem)!=""){$tem = tipoFrase($tem); }
  		if(trim($obs)!=""){$obs = tipoFrase($obs); }

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////		
				

		if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)){
			$invO = buscarOriginal($db,$inv);
			if($inv == $invO){
				$sale.= armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$id_usuario,$apec,$nomc,$ipp,$invO,$ubiO,$reclamos,$areclamar,$acc);
			}else{
				$sql2 = "SELECT u.autor, u.titulo, u.editorial, u.tomo, u.revista, u.mm, u.tema_referencia AS tema, 
						 u.observaciones, u.observacion, u.ubicacion, u.web 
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
					
					$sale.= armarUnidad($inv,$tit2,$aut2,$edi2,$aaa,$tom2,$rev2,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$id_usuario,$apec,$nomc,$ipp,$invO,$ubiO,$accion);
				} // $can2 == 1		
			} // $inv == $invO
	
		}else{ 
			$sale.= armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$id_usuario,$apec,$nomc,$ipp,$invO,$ubiO,$reclamos,$areclamar,$acc);				
		}	

////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////	




/*
		if($accion === "esUniOri"){
			$sale.= esUniOri($ubi,$tit,$tem,$aut,$obss,$obs,$inv,$idR,$web,$idO); //echo $sale; exit;
			if($inv > 0 AND $accion === "esUniOri"){
				$sale.= esIdentifica($inv,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$idP,$fecp,$idC,"",$idO);		
			}			
		} // $accion === "esUniOri"
		
		
		if($accion === "sonTemas"){
			$sale.= '<div class="row dato"><div class="c90 izq"><span class="eti">Tema '.$t.' de '.$ca.'</span></div><div class="c10 der"> </div></div>';
			$sale.= '<div class="row dato tema"><div class="c90">';
				if($tit!=""){$sale.= '<span class="indice">'.$tit.'</span>'; }
			$sale.= '</div><div class="c10 der"><span class="eti">P&aacute;g. </span>'.$pag.'</div></div>'; 
			
				
			if($tem!=""){$sale.='<div class="dato"><span class="eti">Tema: </span>'.$tem.'</div>'; }
			if($aut!=""){
		  		$sale.= '<div class="dato"><span class="eti">Autor: </span>'; 
		  		$sale.= linkAutor($aut).'</div>';
			}
			if($obss!=""){$sale.='<div class="dato"><span class="eti">Observaciones: '.$obss.'</span></div>'; }
			if($obs!=""){$sale.='<div class="dato"><span class="eti">Observaciones: '.$obs.'</span></div>'; }
			
			$sale.= '<div class="dato">&nbsp;</div>';
			$t++;
				
		} // $accion === "sonTemas"
		
		
		if($accion === "verC"){
			$sale = '<div class="card">';
			
			$sale.= '';
			
			$sale.= '<h4><i class="fas fa-id-card"></i>&nbsp;<b>'.strtoupper($apec).', '.strtoupper($nomc).'</b>';
			if($cargo != ""){$sale.= ' - '.ucwords(mb_strtolower($cargo)); }
			$sale.= '</h4>';
  												
			if($dom != "" OR $tel != "" OR $mail_l != ""){
				$sale.= '<ul class="data">';
				$sale.= '<li><span class="eti"><i class="fas fa-university"></i>&nbsp;&nbsp;Datos Laborales</span></li>';
				$sale.= '<ul>';
				if($dom != ""){$sale.= '<li><span class="eti"><i class="fas fa-align-justify"></i>&nbsp;</span>'.ucwords(mb_strtolower($dom)).' </li>'; }
				if($tel != ""){$sale.= '<li><span class="eti"><i class="fas fa-phone-square-alt"></i>&nbsp;</span>'.$tel.' </li>'; }
				if($mail_l != ""){
					$mail_l = mb_strtolower($mail_l);
					$sale.= '<li><span class="eti"><i class="far fa-envelope"></i>&nbsp;</span><a href="mailto:'.$mail_l.'">'.$mail_l.'</a></li>'; }
				$sale.= '</ul>';
				$sale.= '</ul>';
			}
			
			if($domp != "" OR $tel_p != "" OR $celu != "" OR $mail_p != ""){
				$sale.= '<ul class="data">';				
				$sale.= '<li><span class="eti"><i class="fas fa-home"></i>&nbsp;&nbsp;Datos Particulares</span></li>';
				$sale.= '<ul>';
				if($domp != ""){$sale.= '<li><span class="eti"><i class="fas fa-align-justify"></i>&nbsp;</span>'.ucwords(mb_strtolower($domp)).'</li>'; }
				if($tel_p != ""){$sale.= '<li><span class="eti"><i class="fas fa-phone-square-alt"></i>&nbsp;</span>'.$tel_p.'</li>'; }
				if($celu != ""){$sale.= '<li><span class="eti"><i class="fas fa-mobile"></i>&nbsp;</span>'.$celu.' </li>'; }
				if($mail_p != ""){
					$mail_p = mb_strtolower($mail_p);
					$sale.= '<li><span class="eti"><i class="far fa-envelope"></i>&nbsp;</span><a href="mailto:'.$mail_p.'">'.$mail_p.'</a></li>'; }
				$sale.= '</ul>';
				$sale.= '</ul>';
			}
						
			if($obsc != ""){
				$sale.= '<br><span class="eti">Obs.: </span>';
				if($obsc == "FF"){$sale.= 'Falta Ficha'; }
				else{$sale.= $obsc; }
			}
			
			
			
			$sale.= '</div>'; // card
			
		} // $accion === "verC"
		
		
		if($accion === "porTodo"){
			
			if(count($dato) > 0){
				if($tit != ""){$tit = resaltar($tit,$dato); }
				if($tem != ""){$tem = resaltar($tem,$dato); }
			}
			
			
			if($inv_antes != $inv){//return $ubi; exit;
				$t++;
				$sale.= '<div class="row datot contador"><div class="c100 der"><span class="eti">Papel: '.$t.' / '.$ca.'</span></div></div>';				
				$sale.= esUniOri($ubi,$tit,$tem,$aut,$obss,$obs,$inv,$idR,$web,$idO);
				$sale.= esIdentifica($inv,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$idP,$fecp,$idC,$rel,$idO);	
				$sale.= '<div class="row datot"><div class="c100">&nbsp;</div></div>';
						
			}else{
				
				$sale.= '<div id="t'.$inv.'_'.$pag.'" class="tema">';
					
					$sale.= '<div class="row datot ti">';
					$sale.= '<div class="c02 izq"><i class="fas fa-book-open"></i></div>';
					$sale.= '<div class="c88 izq">';
					if(trim($tit) != ""){$sale.= '<span class="indice">'.$tit.'</span>'; }
					else{$sale.= '&nbsp;&nbsp;'; }
					$sale.= '</div><div class="c10 der">';
					if(trim($pag)> 0){$sale.= '<span class="eti">P&aacute;g: </span><b>'.$pag.'</b>'; }
					else{$sale.= '&nbsp;&nbsp;';}
					$sale.= '</div></div>';
			
					if(trim($tem)!=""){
						$sale.= '<div class="row datot"><div class="c100">';
						$sale.= '<span class="eti">Tema: </span>'.$tem.'</div>';
						$sale.= '</div>';
					}
			
					if(trim($aut)!=""){
						$sale.= '<div class="row datot"><div class="c100">';
						$sale.= '<span class="eti">Autor/s: </span>'.linkAutor($aut).'</div>';
						$sale.= '</div>';
					
					}		
			
				  if(trim($obs)!=""){
					  $sale.= '<div class="row datot"><div class="c100>';
					  $sale.= '<span class="eti">Observa.: '.$obs.'</span></div>';
					  $sale.= '</div>';
				  }	
			
				  if(trim($obss)!=""){
					  $sale.= '<div class="row datot"><div class="c100">';
					  $sale.= '<span class="eti">Observa.: '.$obss.'</span></div>';
					  $sale.= '</div>';
				  }	
					
				$sale.= '</div>';
				$sale.= '<div class="row datot"><div class="c100">&nbsp;</div></div>'; 
			}// $inv_antes != $inv
			
			$inv_antes = $inv;
			//return $sale; exit;
		} // $accion === "porTodo"
		
*/		
		$re->MoveNext();	
	} // while
	
	return $sale;
}






function esIdentifica($inv,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$idP,$fecp,$idC,$rel,$idO){
	$identifi = "";
	$identifi = '<div class="row dato identifica">';
	
	  $identifi.= '<div class="c100 izq">';
		$identifi.= '<span class="eti">Inv.: </span>';
		$identifi.= '<a onclick="rebuscar(\'inventario\',\'todo\',\'igual\',\''.$inv.'\',\'0\',\'\',\'\')" href="#">'.$inv.'</a>&nbsp;';
	   if($idO > 0){
		   $identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Formato Online - Id.: </span>';
		   $identifi.= '<a onclick="rebuscar(\'inventario\',\'todo\',\'igual\',\''.$idO.'\',\'0\',\'\',\'\')" href="#">'.$idO.'</a>';
		   $identifi.= '&nbsp;'; 
		  
	   }
		if(trim($edi) != ""){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Editorial: </span>'.$edi.'&nbsp;'; }
		if($aaa > 0){
			$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">A&ntilde;o: </span>'.$aaa.'&nbsp;'; 
			if($mm > 0){
				switch($mm){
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
		if(trim($rev) != ""){			
			if(trim($rev) == "SE"){$identifi.= '&nbsp;|&nbsp;&nbsp;Suplemento Especial'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Revista: </span>'.$rev.'&nbsp;'; }
		}		
		if(trim($tom) != ""){
			if(trim($tom) == "SE"){$identifi.= '&nbsp;|&nbsp;&nbsp;Suplemento Especial'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Tomo: </span>'.$tom.'&nbsp;'; }
		}		
		if(trim($edic) > 0){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Edici&oacute;n: </span>'.$edic.'&nbsp;'; }
		if(trim($pags) > 0){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">P&aacute;gs: </span>'.$pags.'&nbsp;'; }			
		if($ubi > 0){
			$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>';
			$identifi.= '<a onclick="rebuscar(\'ubicacion\',\'todo\',\'igual\',\''.$ubi.'\',\'0\',\'\',\'\')" href="#">'.$ubi.'</a>&nbsp;';
		}else{
			if(strtoupper($ubi) == "R" ){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>Sala de Lectura&nbsp;'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>Desconocida&nbsp;'; }
		} // $ubi > 0
		
		
		if($rel > 0){
			$identifi.= '&nbsp;|&nbsp;&nbsp;';
			$identifi.= '<button class="collapsible" onClick="verDupli(this,\''.$inv.'\',\''.$rel.'\')">';
			$identifi.= '<i class="fas fa-window-restore"></i>&nbsp;&nbsp;&nbsp;Duplicados';
			$identifi.= '</button>';			
		} // $rel > 0
		
		
		if($idP > 0 AND $_COOKIE['Bib']['nivel'] >= "20"){
			$identifi.= '&nbsp;|&nbsp;&nbsp;';		
			$identifi.= '<button class="collapsible" onClick="elEstado(this,\''.$idC.'\',\''.$idP.'\')">';
			$identifi.= '<i class="fas fa-user"></i>&nbsp;&nbsp;&nbsp;';
			$identifi.= 'Prestado el: '.$fecp.'&nbsp;';
			$identifi.= '</button>';
		}// $idP > 0
		
		
		
	  $identifi.= '</div>';  // class="c100 izq"
	
	$identifi.= '</div>'; // class="row dato"
	
	if($idP > 0 OR $rel > 0){
		$identifi.= '<div class="row">';
		
		if($rel > 0 ){
			if($idP > 0 ){$identifi.= '<div class="c50">'; 
			}else{$identifi.= '<div class="c100">'; }
			$identifi.= '<div id="du_'.$inv.'"class="estado"></div>';
			$identifi.= '</div>';
		}
		if($idP > 0){
			if($rel > 0){$identifi.= '<div class="c50">'; 
			}else{$identifi.= '<div class="c100">'; }
			$identifi.= '<div id="'.$idP.'"class="estado"></div>'; 
			$identifi.= '</div>';
		}
			
		/*
		$identifi.= '<div class="c50">';
		if($rel > 0){$identifi.= '<div id="du_'.$inv.'"class="estado"></div>'; }
		else{$identifi.= " "; }
		$identifi.= '</div>';
		
		
		$identifi.= '<div class="c50">';
		if($idP > 0){$identifi.= '<div id="'.$idP.'"class="estado"></div>'; }
		else{$identifi.= " ";}
		$identifi.= '</div>';
		*/
		$identifi.= '</div>';

	}
	/*
	if($rel > 0){
		$identifi.= '<div id="du_'.$inv.'"class="estado">';
		$identifi.= '</div>';
	}*/
	
	return $identifi;
		
}




function sonDuplica($db,$invO,$invB,$Dup,$excluir){
	
	if($invB == ""){ $invB = $invO; }
	//echo "<br>invO: ".$invO.' - invB '.$invB.' - excluir: '.$excluir."<br>";
	
	$duplis = '<div class="dato"><span class="eti">Duplicados</span></div>'; 
	
	$duplis.= '<div class="row dato">';
		$duplis.= '<div class="c10 cen"><span class="eti">Inv.</span></div>';
		$duplis.= '<div class="c07 cen"><span class="eti">A&ntilde;o</span></div>';
		$duplis.= '<div class="c07 cen"><span class="eti">Edici&oacute;n</span></div>';		
		$duplis.= '<div class="c26 cen"><span class="eti">Ubicaci&oacute;n</span></div>';
		$duplis.= '<div class="c50 izq"><span class="eti">&nbsp;</span></div>';		
	$duplis.= '</div>';
		
	if($Dup === ""){$Dup = array(); }	
		
	$sq2 = "SELECT u.inventario AS dinv, u.aaaa AS daaa, u.edicion AS dedic, u.ubicacion AS dubi, 
			u.repetido AS drep, u.relaciona_a AS drel, 
			p.id_prestamo AS didP, p.fecha AS dfep, 
			p.id_usuario AS didC  
			FROM unidades AS u 
			LEFT JOIN uni_prestamos AS p ON u.inventario = p.inventario 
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
		
		if(isset($re2->fields['didP'])){$didP = $re2->fields['didP']; }	//echo "idP: ".$idP; exit;
		if(isset($re2->fields['dfep'])){$dfep = date("d/m/Y",strtotime($re2->fields['dfep'])); }				 
		if(isset($re2->fields['didC'])){$didC = trim($re2->fields['didC']); }	
		
		if($excluir != $dinv){
			$s = $dinv.' # '.$daaa.' # '.$dedic.' # '.$dubi.' # ';
			$s.= $didP.' # '.$dfep.' # '.$didC; // echo "<br>s: ".$s; //exit;
			array_push($Dup,$s);
		}
		
		if($drel>0){return sonDuplica($db,$dinv,$drel,$Dup,$excluir); }	
		else{ // print_r($Dup); //return;			
			sort($Dup,SORT_NUMERIC); //print_r($Dup); //exit;
			if(count($Dup)>0){
				for($i=0; $i<count($Dup); $i++){
					$A = explode(" # ", $Dup[$i]);  //print_r($A);	//return;// A de Auxiliar					
					
					$duplis.= '<div class="row dato">';
					
						$duplis.= '<div class="c10 cen"><a onclick="rebuscar(\'inventario\',\'todo\',\'igual\',\''.$A[0].'\',\'0\',\'\',\'\')" href="#">'.$A[0].'</a></div>';
						
						$duplis.= '<div class="c07 cen">';
						if($A[1] > 1900){$duplis.= $A[1]; }
						else{$duplis.= ' - '; }
						$duplis.= '</div>';						
						
						$duplis.= '<div class="c07 cen">';
						if($A[2] > 0){$duplis.= $A[2]; }
						else{$duplis.= ' - '; }
						$duplis.= '</div>';
						
						$duplis.= '<div class="c16 cen">';
						
						if($A[3] > 0){$duplis.= '<a onclick="rebuscar(\'ubicacion\',\'todo\',\'igual\',\''.$A[3].'\',\'0\',\'\',\'\')" href="#">'.$A[3].'</a>'; }
						if($A[3] == "R"){$duplis.= 'Sala de Lectura'; }
						$duplis.= '</div>';
											
						$duplis.= '<div class="c60">';
							if($A[4] > 0  AND $_COOKIE['Bib']['nivel'] >= "20"){
							  $duplis.= '<button class="collapsible" onClick="elEstado(this,\''.$A[6].'\',\''.$A[4].'\')">';
							  $duplis.= '<i class="fas fa-angle-double-right"></i>&nbsp;&nbsp;&nbsp;';
							  $duplis.= 'Prestado el: '.$A[5].'&nbsp;';
							  $duplis.= '</button>';
							  
							  $duplis.= '<div id="'.$A[4].'"class="estado">';
							  $duplis.= '</div>';
							} // $idP > 0						
						$duplis.= '</div>';
					
					$duplis.= '</div>';	
				} // for			
			} // count($Dup)>0
		} // $drel>0
	} // $ca2>0
	return $duplis.'<div class="dato">&nbsp;</div>';
}

?>