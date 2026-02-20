<?php

function porInventario($db,$re,$ca,$busqueda,$forma,$D){	
	
	$salida = ""; 	
	
	while(!$re->EOF){ 
	  
	  $inv = $rep = $rel = $ubi = $edic = $aaa = $idR = $idP = $idC = $fecp = $web = $idO = "";
	  
	  if(isset($re->fields['inventario'])){$inv = $re->fields['inventario']; } //echo "inv: ".$inv."<br>";
	  if(isset($re->fields['repetido'])){$rep = $re->fields['repetido']; } // return "repetido: " .$rep; exit; 
	  if(isset($re->fields['relaciona'])){$rel = $re->fields['relaciona']; } // return "relaciona: " .$rel; exit;
	  
	  if(isset($re->fields['ubicacion'])){$ubi = $re->fields['ubicacion']; }
	  if(isset($re->fields['edicion'])){$edic = $re->fields['edicion']; }
	  if(isset($re->fields['aaaa'])){$aaa = $re->fields['aaaa']; }
	  if(isset($re->fields['web'])){$web = $re->fields['web']; }
	  if(isset($re->fields['idO'])){$idO = $re->fields['idO']; } // formato online tabla uni_webU, campo id_online
	  if(isset($re->fields['idR'])){$idR = $re->fields['idR']; }
	  if(isset($re->fields['idP'])){$idP = $re->fields['idP']; }
	  if(isset($re->fields['idC'])){$idC = $re->fields['idC']; }
	  if(isset($re->fields['fecp'])){$fecp = $re->fields['fecp']; }
	  
	  if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0) ){
				  
		  $invO = buscarOriginal($db,$inv); //echo "invO: ".$invO."<br>";  //exit;
				  
		  if($inv == $invO){
			  $salida.= sonCampos($db,$re,$ca,$busqueda,$forma,$inv,"esUniOri");	//echo $salida; exit;
			  $salida.= sonDuplica($db,$invO,$rel,'',$invO ); // campos.php			
		  }else{
			  $sql2 = "SELECT '".$inv."' AS inventario, 
					  u.autor, u.titulo, u.editorial, u.tomo, u.revista, u.mm, '".$ubi."' AS ubicacion, 
					  u.tema_referencia AS tema, u.observaciones, u.observacion, 
					  '".$edic."' AS edicion, u.paginas, '".$aaa."' AS aaaa, u.web,  
					  '".$idP."' AS idP, '".$idC."' AS idC, '".$fecp."' AS fecp  
					  FROM unidades AS u 
					  WHERE u.pagina LIKE '0' 
					  AND u.inventario LIKE '".$invO."' "; //echo $sql2; exit;
			  $res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
			  $can2 = $res2->RecordCount();		
			  if($can2 > 0){
				  $salida.= sonCampos($db,$res2,$can2,$busqueda,$forma,$inv,"esUniOri"); //echo $salida; exit;
				  $salida.= sonDuplica($db,$invO,'','',$inv);
			  }
		  } // $inventario == $invO		
	  
	  }else{
		  $salida.= sonCampos($db,$re,$ca,$busqueda,$forma,$inv,"esUniOri");
		  $invO = $inv;
	  } // strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)
	
	  
	  	
		  
	  $sql2 = "SELECT u.autor, u.titulo, u.tema_referencia AS tema, u.pagina, 
			   u.observacion, u.observaciones 
			   FROM unidades AS u 
			   WHERE u.pagina > 0 
			   AND u.inventario LIKE '".$invO."' 
			   ORDER BY u.pagina ASC ";
	  $res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
	  $can2 = $res2->RecordCount(); // echo $can2."<br>";//  //exit;//
	  
	  if($can2 > 0){
		  $salida.= sonCampos($db,$res2,$can2,"","","","sonTemas");
	  }else{
	  		if($idO > 0){
				$sql2 = "SELECT wt.id_tema, wt.autor AS autorT, wt.titulo AS tituloT,
						wt.tema AS temaT, wt.pagina AS paginaT, wt.observaciones AS observacionesT, 
						wt.web AS webT 
						FROM uni_webT AS wt
						WHERE wt.id_online LIKE '".$idO."'  
						ORDER BY wt.pagina ASC ";
				$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
	  			$can2 = $res2->RecordCount(); // echo $can2."<br>";//  //exit;//		
				if($can2 > 0){
					$salida.=  porTodoW($db,$res2,$can2,$busqueda,$forma,'');
				}		
			}
	  
	  }
	  
	  
	 
	  $re->MoveNext();	
	  
	} // while
		
	echo utf8_encode($salida);
	
}


function porUbica($db,$re,$ca,$busqueda,$forma,$D){	//echo "Si"; exit;
	$reU = $re;
	$caU = $ca;
	
	$salida = ""; 
	
	while(!$re->EOF){ 	  
		   
		$invO = "";
		$inv = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = ""; 
		$ubi = $tem = $pag = $obss = $rep = $rel = $pags = $obs = $edic = $isb = $idR = $web = $idO = "";
	  	  	  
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
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; } // return "idR: " .$idR; exit;
		if(isset($re->fields['web'])){$web = $re->fields['web']; } // return "web: " .$web; exit;
	    if(isset($re->fields['idO'])){$idO = $re->fields['idO']; } // formato online tabla uni_webU, campo id_online
		// uni_prestamos
		$idP = $fecp = $revp = $ipp = $altap = $idC = "";
				
		if(isset($re->fields['idP'])){$idP = $re->fields['idP']; } // return "idP: " .$idP; exit; 
		if(isset($re->fields['idC'])){$idC = $re->fields['idC']; } // return "idC: " .$idC; exit; 
		if(isset($re->fields['fecp'])){$fecp = date("d/m/Y",strtotime($re->fields['fecp'])); } // return "fecp: " .$fecp; exit; 
		if(isset($re->fields['revp'])){$revp = $re->fields['revp']; } // return "revp: " .$revp; exit; 
		if(isset($re->fields['ipp'])){$ipp = $re->fields['ipp']; } // return "ipp: " .$pip; exit; 
		if(isset($re->fields['altap'])){$altap = $re->fields['altap']; } // return "altap: " .$altap; exit; 
	  
	  	
		if(trim($tit)!=""){$tit = trim(mb_strtoupper($tit)); }
		if(trim($tem)!=""){$tem = tipoFrase($tem); }
  		if(trim($obs)!=""){$obs = tipoFrase($obs); }
		//if(trim($obss)!=""){$obss = tipoFrase($obss); }
				
	  	if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0) ){
			  
		  	$invO = buscarOriginal($db,$inv); //echo "invO: ".$invO."<br>";  //exit;
				  
		  	if($inv == $invO){
				$salida.= esUniOri($ubi,$tit,$tem,$aut,$obss,$obs,$inv,$idR,$web,$idO); // funciones.php 
				$salida.= esIdentifica($inv,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$idP,$fecp,$idC,'',$idO); // campos.php
				$salida.= sonDuplica($db,$invO,$rel,'',$invO ); // campos.php												 
			  			  
		  	}else{
				$sql2 = "SELECT '".$inv."' AS inventario, 
						u.autor, u.titulo, u.editorial, u.tomo, u.revista, u.mm, '".$ubi."' AS ubicacion, 
						u.tema_referencia AS tema, u.observaciones, u.observacion, 
						'".$edic."' AS edicion, u.paginas, '".$aaa."' AS aaaa, u.web, 
						'".$idP."' AS idP, '".$idC."' AS idC, '".$fecp."' AS fecp  
						FROM unidades AS u 
						WHERE u.pagina LIKE '0' 
						AND u.inventario LIKE '".$invO."' "; //echo $sql2; exit;
				$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
				$can2 = $res2->RecordCount();		
				if($can2 > 0){
					
					$aut2 = $tit2 = $edi2 = $tom2 = $rev2 = $mm2 = $tem2 = $obss2 = $obs2 = $pags2 = $idR2 = $web2 = $idO2 = "";
					
					if(isset($res2->fields['autor'])){$aut2 = $res2->fields['autor']; }
					if(isset($res2->fields['titulo'])){$tit2 = $res2->fields['titulo']; }
					if(isset($res2->fields['editorial'])){$edi2 = $res2->fields['editorial']; }				  
					if(isset($res2->fields['tomo'])){$tom2 = $res2->fields['tomo']; }	  
					if(isset($res2->fields['revista'])){$rev2 = $res2->fields['revista']; }	
					if(isset($res2->fields['mm'])){$mm2 = $res2->fields['mm']; }					  
					if(isset($res2->fields['tema'])){$tem2 = $res2->fields['tema']; }				  	
					if(isset($res2->fields['observaciones'])){$obss2 = $res2->fields['observaciones']; }
					if(isset($res2->fields['observacion'])){$obs2 = $res2->fields['observacion']; }
					if(isset($res2->fields['paginas'])){$pags2 = $res2->fields['paginas']; }
					if(isset($res2->fields['web'])){$web2 = $res2->fields['web']; }
					if(isset($res2->fields['idO'])){$idO2 = $res2->fields['idO']; }
										
					if(trim($tit2)!=""){$tit2 = trim(mb_strtoupper($tit2)); }
					if(trim($tem2)!=""){$tem2 = tipoFrase($tem2); }
					if(trim($obs2)!=""){$obs2 = tipoFrase($obs2); }
					//if(trim($obss2)!=""){$obss2 = tipoFrase($obss2); }
										
					
					$salida.= esUniOri($ubi,$tit2,$tem2,$aut2,$obss2,$obs2,$inv,'',$web2,$idO2);
					$salida.= esIdentifica($inv,$edi2,$aaa,$rev2,$tom2,$mm2,$edic,$pags2,$ubi,$idP,$fecp,$idC,'',$idO);
					$salida.= sonDuplica($db,$invO,'','',$inv);
				} // $can2 > 0
		  } // $inventario == $invO		
	  
	  }else{
		  $salida.= '<div class="dato">&nbsp;</div>';
		  $salida.= esUniOri($ubi,$tit,$tem,$aut,$obss,$obs,$inv,$idR,$web,$idO); // funciones.php
		  $salida.= esIdentifica($inv,$edi,$aaa,$rev,$tom,$mm,$edic,$pags,$ubi,$idP,$fecp,$idC,$rel,$idO); // campos.php
		  $invO = $inv;
	  } // strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)
		  
	 
/*	  $sql2 = "SELECT u.autor, u.titulo, u.tema_referencia AS tema, u.pagina, 
			   u.observacion, u.observaciones 
			   FROM unidades AS u 
			   WHERE u.pagina > 0 
			   AND u.inventario LIKE '".$invO."' 
			   ORDER BY u.pagina ASC ";
	  $res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
	  $can2 = $res2->RecordCount(); // echo $can2."<br>";//  //exit;//
	  
	  if($can2 > 0){
		  //$salida.= sonCampos($db,$res2,$can2,"","","","sonTemas");
		  $salida.= '<div class="dato"><button class="collapsible ancho" onClick="esTemario(this,\''.$invO.'\')">Ver Tema/s ... </button></div>';
		  $salida.= '<div id="t_'.$invO.'" class="estado"></div>';
		  $salida.= '<div class="dato">&nbsp;</div>';
	  }
	 */
	  $re->MoveNext();	
	  
	} // while
	//echo $salida; //exit;	
	//echo utf8_encode($salida);
	return $salida;
	
}


function porTodo($db,$re,$ca,$busqueda,$forma,$dT){
	
	$salida	= sonCampos($db,$re,$ca,$busqueda,$forma,$dT,"porTodo");
	//echo utf8_encode($salida);
	return $salida;
}



?>