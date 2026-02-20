<?php

function esUniOri($ubi,$tit,$tem,$aut,$obss,$obs,$inv,$idR){
		
	$uniori = '<div class="dato"><span class="eti"><b>';
	if($ubi > 0){$uniori.= "LIBRO"; }			
	else{
		if(strtoupper($ubi) === "R"){$uniori.= "REVISTA"; }
	} 
	
	if($idR > 0){$uniori.= " ".$idR." "; }
	$uniori.= '</b></span></div>';
	
	if($tit!=""){$uniori.='<div class="dato titulo">'.$tit.'</div>'; }	
	if($tem!=""){$uniori.='<div class="dato"><span class="eti">Tema: </span>'.$tem.'</div>'; }
	if($aut!=""){
		$uniori.= '<div class="dato"><span class="eti">Autor: </span>'; 
		$uniori.= linkAutor($aut).'</div>';
	}
	if($obss!=""){$uniori.='<div class="dato"><span class="eti">Observaciones: '.$obss.'</span></div>'; }
	if($obs!=""){$uniori.='<div class="dato"><span class="eti">Observaciones: '.$obs.'</span></div>'; }	
			
	return $uniori;		
}


		

function soloUnidad($db,$busqueda,$D,$invO,$inv,$edi,$aaa,$rev,$tom,$edic,$pags,$ubi,$idP,$fep,$idC,$apec,$nomc,$cargoc){  /*
	
	$origen = "";
	
	$sq2 = "SELECT ve.mfn, ve.inventario, ve.autor, 
			ve.titulo, ve.tema, ve.pagina, 
			ve.observacion, ve.editorial, ve.aaaa, ve.tomo, ve.revista, ve.ubicacion,
			ve.repetido, ve.relaciona, ve.paginas, ve.edicion, ve.isbn ";
	$sq2.= "FROM v_ejemplares AS ve "; 
	$sq2.= "WHERE ve.inventario LIKE '".$invO."' "; 
		
	//echo $sq2."<hr>";		
	$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
	$ca2 = $re2->RecordCount(); //echo $ca2."<br>"; exit;
	
	if($ca2==1){
		
		  $mfn2 = $inv2 = $aut2 = $tit2 = $tem2 = $edi2 = $aaa2 = $tom2 = $rev2 = "";
		  $pag2 = $ubi2 = $pags2 = $rep2 = $rel2 = $edic2 = $isb2 = $obss2 = $obs2 = "";
		 
		  if(isset($re2->fields['mfn'])){$mfn2 = $re2->fields['mfn']; } 
		  if(isset($re2->fields['inventario'])){$inv2 = $re2->fields['inventario']; }	//echo $inv; exit;
		  if(isset($re2->fields['autor'])){$aut2 = $re2->fields['autor']; }
		  if(isset($re2->fields['titulo'])){$tit2 = $re2->fields['titulo']; } //echo $tit; exit; //return $tit; 
		  if(isset($re2->fields['tema'])){$tem2 = $re2->fields['tema']; }	
		  if(isset($re2->fields['editorial'])){$edi2 = $re2->fields['editorial']; }
		  if(isset($re2->fields['aaaa'])){$aaa2 = $re2->fields['aaaa']; }
		  if(isset($re2->fields['tomo'])){$tom2 = $re2->fields['tomo']; }
		  if(isset($re2->fields['revista'])){$rev2 = $re2->fields['revista']; }
		  if(isset($re2->fields['pagina'])){$pag2 = $re2->fields['pagina']; }
		  if(isset($re2->fields['ubicacion'])){$ubi2 = $re2->fields['ubicacion']; }
		  if(isset($re2->fields['paginas'])){$pags2 = $re2->fields['paginas']; }	
		  if(isset($re2->fields['repetido'])){$rep2 = $re2->fields['repetido']; }  
		  if(isset($re2->fields['relaciona'])){$rel2 = $re2->fields['relaciona']; }				
		  if(isset($re2->fields['edicion'])){$edic2 = $re2->fields['edicion']; }
		  if(isset($re2->fields['isbn'])){$isb2 = $re2->fields['isbn']; }
		  if(isset($re2->fields['observaciones'])){$obss2 = $re2->fields['observaciones']; }
		  if(isset($re2->fields['observacion'])){$obs2 = $re2->fields['observacion']; }
		  
		  if(trim($tit2)!=""){$tit2 = trim(mb_strtoupper($tit2)); }
		  if(trim($tem2)!=""){$tem2 = tipoFrase($tem2); }
		  if(trim($obs2)!=""){$obs2 = tipoFrase($obs2); }
		  if(trim($obss2)!=""){$obss2 = tipoFrase($obss2); }
		  
		  $origen = esUnidad($busqueda,$D,$inv,$aut2,$tit2,$tem2,$edi2,$aaa2,$tom2,$rev2,$pags2,$ubi,$rep2="",$rel2="",$edic2,$isb2,$obs2,$obss2,$idP,$fep,$idC,$apec,$nomc,$cargoc);		
	}
	
	return $origen;
	*/
}


function esUnidad($busqueda,$D,$inv2,$aut2,$tit2,$tem2,$edi2,$aaa2,$tom2,$rev2,$pags2,$mm2,$ubi2,$rep2,$rel2,$edic2,$isb2,$obs2,$obss2,$idP,$fep2,$idC,$apec2,$nomc2,$cargoc2){

/*
	if(trim($tit2)!=""){$tit2 = trim(mb_strtoupper($tit2)); }
	if(trim($tem2)!=""){$tem2 = tipoFrase($tem2); }
  	if(trim($obs2)!=""){$obs = tipoFrase($obs2); }
	if(trim($obss2)!=""){$obss = tipoFrase($obss2); }	
	
	if($busqueda==="titulo" OR $busqueda==="todo"){
		// if(trim($tit2)!= ""){$tit2 = resaltar($tit2,$D); }
		// if(trim($tem2)!= ""){$tem2 = resaltar($tem2,$D); }
	}// echo $tit; echo $tem; exit;
				
	
	$sale = $identifi = "";
	
	$sale = '<div class="dato"><span class="eti"><b>';
	if($ubi2 > 0){$sale.= "LIBRO"; }			
	else{
		if(strtoupper($ubi2) == "R"){$sale.= "REVISTA"; }
	} 
	$sale.= '</b></span></div>';
	if($tit2!=""){$sale.='<div class="dato titulo">'.$tit2.'</div>'; }	
	if($tem2!=""){$sale.='<div class="dato"><span class="eti">Tema: </span>'.$tem2.'</div>'; }			
	  
	if($aut2!=""){
		  //$sale.= '<a id="a'.$inv2.'_'.$pag2.'"></a>'; // a de autor
		  $sale.= '<div class="dato"><span class="eti">Autor: </span>'; 
		  $sale.= linkAutor($aut2).'</div>'; 		
	}	
	
/*	if($edi2!="" OR $pags2!="" OR $rev2!="" OR $tom2!="" OR $mm2!=""){
		 $sale.= '<div class="dato">';
		 	if($edi2!=""){$sale.= '<span class="eti">Editorial: </span>'.$edi2.' '; }			
		 	if($pags2!=""){$sale.= ' - <span class="eti">P&aacute;gs.: </span>'.$pags2.' '; }
		 	if($rev2!=""){$sale.= ' - <span class="eti">Revista: </span>'.$rev2.' '; }	
		 	if($mm2!=""){$sale.= ' - <span class="eti">Mes: </span>'.$mm2.' '; }	
		 	//if($tom2!=""){$sale.= ' - <span class="eti">Tomo: </span>'.$tom2.' '; }	
			if($tom2!=""){$sale.= ' - <b>Tomo: '.$tom2.'</b> '; }	
		 $sale.= '</div>';
	}
*/	

/*
	if($obss2!=""){$sale.='<div class="dato"><span class="eti">Observaciones: '.$obss2.'</span></div>'; }
	if($obs2!=""){$sale.='<div class="dato"><span class="eti">Observaciones: '.$obs2.'</span></div>'; }
	if($inv2 > 0){
		$sale.= esIdentificador($inv2,$edi2,$aaa2,$rev2,$tom2,$mm2,$edic2,$pags2,$ubi2,$idP,$fep2,$idC,$apec2,$nomc2,$cargoc2);
		// $sale.= esIdentificador22($inv2,$aaa2,$edic2,$ubi2,$idP,$fep2,$idC,$apec2,$nomc2,$cargoc2);
	}	
	
	return $sale;
	//$inv2,$edi2,$aaa2,$rev2,$tom2,$edic2,$pags2,$ubi2,$idP,$fep2,$idC,$apec2,$nomc2,$cargoc2
	*/
}



function esIdentificador($inv2,$edi2,$aaa2,$rev2,$tom2,$mm2,$edic2,$pags2,$ubi2,$idP,$fep2,$idC,$apec2,$nomc2,$cargoc2){
/*
	$identifi = "";
	

	
	$identifi = '<div class="row dato">';
	//$identifi.= '<div class="c100">'; // rebuscar(busqueda,formato,forma,dato,aaaa,titulo,apellido)
	$identifi.= '<div class="c07">';
	   $identifi.= '<span class="eti">Inv.: </span>';
	   $identifi.= '<a onclick="rebuscar(\'inventario\',\'todo\',\'igual\',\''.$inv2.'\',\'0\',\'\',\'\')" href="#">'.$inv2.'</a>&nbsp;';
	$identifi.= '</div>';
		if(trim($edi2) != ""){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Editorial: </span>'.$edi2.'&nbsp;'; }
		if($aaa2 > 0){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">A&ntilde;o: </span>'.$aaa2.'&nbsp;'; }
		if(trim($rev2) != ""){			
			if(trim($rev2) == "SE"){$identifi.= '&nbsp;|&nbsp;&nbsp;Suplemento Especial'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Revista: </span>'.$rev2.'&nbsp;'; }
		}
		if(trim($tom2) != ""){
			if(trim($tom2) == "SE"){$identifi.= '&nbsp;|&nbsp;&nbsp;Suplemento Especial'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Tomo: </span>'.$tom2.'&nbsp;'; }
		}
		
		if(trim($edic2) > 0){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Edici&oacute;n: </span>'.$edic2.'&nbsp;'; }
		if(trim($pags2) > 0){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">P&aacute;gs: </span>'.$pags2.'&nbsp;'; }
		if($ubi2 > 0){
			$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>';
			$identifi.= '<a onclick="rebuscar(\'ubicacion\',\'todo\',\'igual\',\''.$ubi2.'\',\'0\',\'\',\'\')" href="#">'.$ubi2.'</a>&nbsp;';
		}
		else{
			if(strtoupper($ubi2) == "R" ){$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>Sala de Lectura&nbsp;'; }
			else{$identifi.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>Desconocida&nbsp;'; }
		}
	
	
		if($idP>0){
			$identifi.= '&nbsp;|&nbsp;&nbsp;';
//			$identifi.= '<button class="collapsible" onClick="elEstado(this)">Prestado</button>';
			$identifi.= '<button class="collapsible" onClick="elEstado(this)">';
			$identifi.= '<i class="fas fa-angle-double-right"></i>&nbsp;&nbsp;&nbsp;';
			$identifi.= 'Prestado el: '.$fep2.'&nbsp;';
			//if($apec2!=""){$identifi.= ' a: '.strtoupper(strtolower($apec2)); }
			//if($nomc2!=""){$identifi.= ', '.ucwords(strtolower($nomc2)); }
			$identifi.= '</button>';
			
			$identifi.= '<div class="estado">';
			$identifi.= $fep2.'&nbsp;';
			if(trim($apec2)!=""){$identifi.= ' a: '.strtoupper(strtolower($apec2)); }
			if(trim($nomc2)!=""){$identifi.= ', '.ucwords(strtolower($nomc2)); }
			
			$identifi.= '</div>';
//			$identifi.= '<i class="fas fa-angle-double-right"></i>&nbsp;&nbsp;&nbsp;';
//			$identifi.= 'Prestado el: '.$fep2.'&nbsp;';
//			if($apec2!=""){$identifi.= ' a: '.strtoupper(strtolower($apec2)); }
//			if($nomc2!=""){$identifi.= ', '.ucwords(strtolower($nomc2)); }
//			if($cargoc2!=""){$identifi.= '. '.ucwords(strtolower($cargoc2)); }
//			//$identifi.= '&nbsp;&nbsp;&nbsp;&nbsp;<a class="masC" onclick="loTiene(\''.$idC.'\')"><i class="fas fa-plus"></i></a>'; 
		}
		
	$identifi.= '</div>';
	//$identifi.= '<div class="c10 lotiene" onclick="loTiene(\''.$idC.'\')">';
	
	//$identifi.= '</div>';
	//$identifi.= '</div>';
	return $identifi;
	
*/
}


function consultarTemas($db,$busqueda,$D,$invO){
/*
	$sale = "";
	$sq2 = "SELECT vt.umfn AS mfn, vt.uinventario AS inventario, vt.uautor AS autor, 
		   vt.utitulo AS titulo, vt.utema AS tema, vt.upagina AS pagina, 
		   vt.uobservacion AS observacion, vt.uobservaciones AS observaciones 
		   FROM v_temas AS vt ";
	$sq2.= "WHERE vt.uinventario LIKE '".$invO."' ";
	$sq2.= "ORDER BY vt.upagina ASC ";
	$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
	$ca2 = $re2->RecordCount();
	
	$j=1;

	if($ca2 > 0){
		while(!$re2->EOF){
			$mfn2 = $inv2 = $aut2 = $tit2 = $tem2 = "";
			$pag2 = $obss2 = $obs2 = "";
		
			if(isset($re2->fields['mfn'])){$mfn2 = $re2->fields['mfn']; } //return "mfn ".$mfn; exit;
			if(isset($re2->fields['inventario'])){$inv2 = $re2->fields['inventario']; }	//echo $inv; exit;
			if(isset($re2->fields['autor'])){$aut2 = $re2->fields['autor']; }
			if(isset($re2->fields['titulo'])){$tit2 = $re2->fields['titulo']; } //echo $tit; exit; //return $tit; 
			if(isset($re2->fields['tema'])){$tem2 = $re2->fields['tema']; }	
			if(isset($re2->fields['pagina'])){$pag2 = $re2->fields['pagina']; }
			if(isset($re2->fields['observaciones'])){$obss2 = $re2->fields['observaciones']; }
			if(isset($re2->fields['observacion'])){$obs2 = $re2->fields['observacion']; }
			
			$sale.= '<div class="row nume"><div class="c90">&nbsp;</div>';
			$sale.= '<div class="c10 der">'.$j.' / '.$ca2.'</div></div>';
			
			$sale.= armarTema($busqueda,$D,$inv2,$aut2,$tit2,$tem2,$pag2,$obs2,$obss2);
			$j++;
			$re2->MoveNext();	
						
		} // while
		
	}
	return $sale;
	*/	
}


function armarTema($busqueda,$D,$in,$au,$ti,$te,$pa,$ob,$obs){
/*	
	if(trim($ti)!=""){$ti = trim(mb_strtoupper($ti)); }
	if(trim($te)!=""){$te = tipoFrase($te); }
  	if(trim($ob)!=""){$ob = tipoFrase($ob); }
	if(trim($obs)!=""){$obs = tipoFrase($obs); }	
	

	if($busqueda==="titulo" OR $busqueda==="todo"){
		if(trim($ti)!= ""){$ti = resaltar($ti,$D); }
		if(trim($te)!= ""){$te = resaltar($te,$D); }
	}// echo $tit; echo $tem; exit;
	
	
	
	$temario = '<div id="t'.$in.'_'.$pa.'" class="tema">';
		$temario.= '<div class="row datot ti"><div class="c90">';
			if(trim($ti) != ""){$temario.= '<span class="indice">'.$ti.'</span>'; }
			else{$temario.= '&nbsp;&nbsp;'; }
		$temario.= '</div><div class="c10 der">';
			if(trim($pa)!=""){$temario.= '<span class="eti">P&aacute;g: </span><b>'.$pa.'</b>'; }
			else{$temario.= '&nbsp;&nbsp;';}
		$temario.= '</div></div>';
		
		if(trim($te)!=""){
			$temario.= '<div class="row datot"><div class="c100">';
			$temario.= '<span class="eti">Tema: </span>'.$te.'</div>';
			$temario.= '</div>';
		}
		
		if(trim($au)!=""){
			$temario.= '<div class="row datot"><div class="c95">';
			$temario.= '<span class="eti">Autor/s: </span>'.linkAutor($au).'</div>';
			$temario.= '<div class="c05 cen">&nbsp;</div></div>';
		
		}		
		
		if(trim($ob)!=""){
			$temario.= '<div class="row datot"><div class="c95>';
			$temario.= '<span class="eti">Observa.: '.$ob.'</span></div>';
			$temario.= '<div class="c05 cen">&nbsp;</div></div>';
		}	
		
		if(trim($obs)!=""){
			$temario.= '<div class="row datot"><div class="c95">';
			$temario.= '<span class="eti">Observa.: '.$obs.'</span></div>';
			$temario.= '<div class="c05 cen">&nbsp;</div></div>';
		}
		
		$temario.= '<div class="row datot">&nbsp;</div>';
	$temario.= '</div>';
	
	return $temario;	
	*/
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


/*
function sonDuplicados($db,$invO,$invB,$Dup,$excluir){ //echo $invO." - ".$invB."<br>";  
	// $invO = inventario del "original" cargado en vista v_ejemplares
	// $invB = inventario  buscado por el usuario
	// $Dup = los duplicados
	//return;
	if($Dup === ""){$Dup = array(); }	
	
	
	$sq2 = "SELECT vu.inventario AS dinv, vu.aaaa AS daaa, vu.edicion AS dedic, vu.ubicacion AS dubi, 
			vu.repetido AS drep, vu.relaciona_a AS drel, 
			p.id_prestamo AS idP, p.fecha AS fep, 
			c.id_usuario AS idC, c.apellido AS apec, c.nombre AS nomc, c.cargo AS cargoc, c.dom_lab 
			FROM v_unidades AS vu
			LEFT JOIN uni_prestamos AS p ON vu.inventario = p.inventario 
			LEFT JOIN uni_clientes AS c ON p.id_usuario = c.id_usuario 
			WHERE ";
	$sq2.= "vu.inventario LIKE '".$invO."' "; 
	
	
	// echo "<br>".$sq2."<hr>";  // exit; //return $sq2;
	
	$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
	$ca2 = $re2->RecordCount(); //echo $ca2."<br>"; //exit; 
	
	if($ca2>0){
		$dinv = $daaa = $dedic = $dubi = $drep = $drel = "";
		$idP = 0; $fep = "";	   	// Préstamos
		$apec = $nomc = $idC = $cargoc = $dom_lab = ""; 	// Clientes		
		//$lotiene = "";
	
		if(isset($re2->fields['dinv'])){$dinv = trim($re2->fields['dinv']); }	
		if(isset($re2->fields['daaa'])){$daaa = trim($re2->fields['daaa']); }	
		if(isset($re2->fields['dedic'])){$dedic = trim($re2->fields['dedic']); }	
		if(isset($re2->fields['dubi'])){$dubi = trim($re2->fields['dubi']); }	
		if(isset($re2->fields['drep'])){$drep = trim($re2->fields['drep']); }	
		if(isset($re2->fields['drel'])){$drel = trim($re2->fields['drel']); }		
		
		if(isset($re2->fields['idP'])){$idP = $re2->fields['idP']; }	//echo "idP: ".$idP; exit;
		if(isset($re2->fields['fep'])){$fep = date("d/m/Y",strtotime($re2->fields['fep'])); }				 
		if(isset($re2->fields['apec'])){$apec = trim($re2->fields['apec']); }					 
		if(isset($re2->fields['nomc'])){$nomc = trim($re2->fields['nomc']); }	
		if(isset($re2->fields['cargoc'])){$cargoc = trim($re2->fields['cargoc']); }		
		if(isset($re2->fields['dom_lab'])){$dom_lab = trim($re2->fields['dom_lab']); }	// echo $dom_lab; exit;	 
		if(isset($re2->fields['idC'])){$idC = trim($re2->fields['idC']); }	


		$duplis = "";

		$s = $dinv.' # '.$daaa.' # '.$dedic.' # '.$dubi.' # ';
		$s.= $idP.' # '.$fep.' # '.$idC.' # '.$apec.' # '.$nomc.' # '.$cargoc;
		
		//echo $s."<hr>";
		//echo $excluir; exit;
		
		if($excluir != $dinv){
		  if($dinv == $invB){
			  $duplis = esIdentificador($dinv,'',$daaa,'','','',$dedic,'',$dubi,$idP,$fep,$idC,$apec,$nomc,$cargoc);
			 // $duplis = esIdentifica($dinv,'',$daaa,'','','',$dedic,'',$dubi,$idP,$fep,$idC);
			 
		  }else{array_push($Dup,$s); }
		} // $excluir != $dinv
		
		//echo $duplis; exit;
		
		if($drel>0){return sonDuplicados($db,$drel,$invB,$Dup,$excluir); }	
		else{					
			sort($Dup,SORT_NUMERIC); //print_r($Dup); //exit;
			if(count($Dup)>0){
				for($i=0; $i<count($Dup); $i++){
					$A = explode(" # ",$Dup[$i]); // A de Auxiliar
					//print_r($A);					
					$duplis.= esIdentificador($A[0],'',$A[1],'','','',$A[2],'',$A[3],$A[4],$A[5],$A[6],$A[7],$A[8],$A[9]);
				}
			
			}//exit;
		}
		
		$duplis.= '<div class="row">        	
            <div class="c10" style="background-color:#9F3">Inv.: 15270</div>
            <div class="c20" style="background-color:#FF9">15</div>
            <div class="c20" style="background-color:#66F">20</div>
            <div class="c50" style="background-color:#666">50</div>
        </div>';
		
		return $duplis;
	}else{return ""; } // $ca2>0 
}

*/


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

function armarPrestamo($fep,$apec,$nomc,$cargoc,$dom_lab,$idC){
	$pres = "";	
	$pres.= '&nbsp;&nbsp;&nbsp;&nbsp;<span class="lotiene">Prestado el '; 
	if($fep!=""){$pres.= ' '.$fep; } //echo $usuario." ".$fep; exit;
	if($apec!=""){$pres.= ' a: '.ucwords(strtolower($apec)); }
	if($nomc!=""){$pres.= ', '.ucwords(strtolower($nomc)); }
	if($cargoc!=""){$pres.= '. '.ucwords(strtolower($cargoc)); }
	//	if($dom_lab!=""){$usalida.= '. '.ucwords(strtolower($dom_lab)); }
	$pres.= '</span>&nbsp;&nbsp;&nbsp;&nbsp;<a class="masC" onclick="loTiene(\''.$idC.'\')">+</a>';  
	return $pres;				
		
}


//($busqueda,$pag,$ubi,$estado,$idP,$idC,$fep,$apec,$nomc,$cargoc,$dom_lab,$inv,$titu,$aut,$tema,$obss,$aaa,$edi,$tom,$rev,$edic,$pags,$duplicados,$b,$liDa,$forma,$rela,$db)

function armarUnidad($db,$busqueda,$pag,$ubi,$idP,$idC,$fep,$apec,$nomc,$cargoc,$dom_lab,$inv,$titu,$aut,$tema,$obss,$aaa,$edi,$tom,$rev,$edic,$pags,$rela,$forma,$D,$origen){ //echo "forma: ".$busqueda; exit;
	
	/*
	//echo $D[0]; exit;
	
	$usalida = $lineaDa = "";
	
	if($pag!=0){return "ERROR en pagina."; }
	
	$usalida = '<div class="dato tipo">';
	
		if($ubi > 0){$usalida.= "LIBRO"; }
		else{$usalida.= "REVISTA"; }
		if($inv == $D[0]){
			if($idP > 0){$usalida.= armarPrestamo($fep,$apec,$nomc,$cargoc,$dom_lab,$idC); }
		}
	$usalida.= '</div>';
	
	if($titu!=""){$usalida.='<div class="dato titulo">'.$titu.'</div>'; }
	
	if($aut!=""){
	 	$usalida.= '<a id="a'.$inv.'_'.$pag.'"></a>'; // a de autor
		$usalida.= '<div class="dato"><span class="eti">Autor: </span>'; 
		$usalida.= linkAutor($aut).'</div>'; 		
	}		
	//echo $usalida; exit;
	if($tema!=""){$usalida.='<div class="dato"><span class="eti">Tema: </span>'.$tema.'</div>'; }						
	if($obss!=""){$usalida.='<div class="dato"><span class="eti">Observaciones: '.$obss.'</span></div>'; }	
	//
	if($busqueda=="inventario" AND $origen!=""){$usalida.= buscarDu($db,$origen,$D[0],'',''); }
//	if($busqueda=="ubicacion" AND $origen!=""){$usalida.= buscarDu($db,$origen,$invBuscado,'','');  } //echo $usalida; exit;
	//if($busqueda=="inventario"){	
	//if($busqueda!="inventario"){
	else{
		  $usalida.= '<div class="dato"><span class="eti">Inv.: </span>';//.$inv; 
		  $usalida.= '<a href="#" onclick="';
		  $usalida.= 'auxilia(\'inventario\',\'igual\',\''.$inv.'\',\'0\')';
		  $usalida.= '">'.$inv.'</a>';
		  
		  if($aaa>"1936"){$usalida.= ' | <span class="eti">A&ntilde;o: </span>'.$aaa;  }
		  if($edi!=""){$usalida.= ' | <span class="eti">Editorial: </span>'.$edi;  }							
		  if($tom!=""){$usalida.= ' | <span class="eti">Tomo: </span>'.$tom;  }				
		  if($rev!=""){$usalida.= ' | <span class="eti">Revista: </span>'.$rev;  }		
		  if($edic!="" AND $edic!=0){$usalida.= ' | <span class="eti">Edici&oacute;n: </span>'.$edic;  }
		  if($pags>0){$usalida.= ' | <span class="eti">P&aacute;ginas: </span>'.$pags;  }
  
  
		  if($ubi > 0 AND $ubi!=""){
			  $usalida.= ' | <span class="eti">Ubica.: </span>'; 
			  $usalida.= '<a href="#" onclick="';
			  $usalida.= 'auxilia(\'ubicacion\',\'igual\',\''.$ubi.'\',\'0\')';
			  $usalida.= '">'.$ubi.'</a>';
		  }else{
			  if($ubi=="R"){$usalida.= ' | <span class="eti">Ubica.: </span>Sala de Lectura';  }	
			  if($ubi=="F"){$usalida.= ' | <span class="eti">Ubica.: </span>Desconocida';  }						
		  }			
		  
		  $usalida.= "</div>";	
	  }//else{ // $$busqueda!="inventario"
	  	 	
	return $usalida;
	*/
}


function verTemas($db,$r2,$c2){
	/*
	$te = "";
	$i = 0;
		
	while(!$r2->EOF){
		$i++;
		$mfn2 = $inv2 = $aut2 = $tit2 = $tem2 = "";
		$pag2 = $obss2 = $obs2 = "";
				
		if(isset($r2->fields['mfn'])){$mfn2 = $r2->fields['mfn']; } //return "mfn ".$mfn; exit;
		if(isset($r2->fields['inventario'])){$inv2 = $r2->fields['inventario']; }	//echo $inv; exit;
		if(isset($r2->fields['autor'])){$aut2 = $r2->fields['autor']; }
		if(isset($r2->fields['titulo'])){$tit2 = $r2->fields['titulo']; } //echo $tit; exit; //return $tit; 
		if(isset($r2->fields['tema'])){$tem2= $r2->fields['tema']; }
		if(isset($r2->fields['pagina'])){$pag2 = $r2->fields['pagina']; }
		if(isset($r2->fields['observaciones'])){$obss2 = $r2->fields['observaciones']; }
		if(isset($r2->fields['observacion'])){$obs2 = $r2->fields['observacion']; }
		// PARCHE la Vista ve_ejemplares tiene el campo tema_referencia	
		if(isset($r2->fields['tema_referencia'])){
			if($r2->fields['tema_referencia']!=""){if($tem2==""){$tem2 = $r2->fields['tema_referencia']; }}						
		}	
		if($tem2!=""){$tem2 = ucwords(strtolower($tem2)); }
		
		
		
		
		$te.= '<div id="'.$inv2.'_'.$pag2.'" class="trabajo">';	
		$te.= '<div class="der"><span class="eti">Trabajo: '.$i.' / '.$c2.'</span></div>';	
		if($tit2!=""){$te.= '<div class="dato titulo">'.$tit2.'</div>'; }				
		if($tem2!=""){$te.= '<div class="dato"><span class="eti">Tema: </span>'.$tem2.'</div>'; }							
		if($obss2!=""){$te.= '<div class="dato"><span class="eti">Observaciones: '.$obss2.'</span></div>'; }				
		if($obs2!=""){$te.= '<div class="dato"><span class="eti">Observaciones: '.$obs2.'</span></div>'; }				
		if($aut2!=""){
			//$trabajo.= '<a id="a'.$inv.'_'.$pag.'"></a>'; // a de autor
			$te.= '<div class="dato"><span class="eti">Autor: </span>'.linkAutor($aut2).'</div>'; 
		}	
		if($pag2 > 0){$te.= '<div class="dato"><span class="eti">P&aacute;gina: </span>'.$pag2.'</div>'; }	
		$te.= '</div>';	
		
		
		$r2->MoveNext();	
	} // while
	
		
	return $te;
	*/		
}



function armarTrabajo($busqueda,$tt,$ca,$inv,$pag,$titu,$tema,$obss,$obs,$aut,$pag,$b){
/*	if($busqueda=="titulo"){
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
	*/
}


function resaltar($cadena,$V){ 
//print_r($V); return;
	//$cadena = sinacentos($cadena);&#xD3;
//	$cadena = strtoupper($cadena);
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
	$L = count($V); // echo $L; return;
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
			//echo "<br>encontrado: ".$encontrado."<br>"; return;
			if($encontrado){
				//print "Se han encontrado $encontrado coincidencias.<br>";
				foreach($coincidencias[0] as $coincide){
				//	print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
				//	echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					$v1 = "/".trim($coincide[0])."/"; //echo "v1 ".$v1."<br>";
					$v2 = '<span class="resaltado">'.$coincide[0].'</span>'; //echo $v2; return;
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
/*

function meses($mes){
	$m = "";

	$mm = array('enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'setiembre', 'octubre', 'noviembre', 'diciembre');
	
	
}
*/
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