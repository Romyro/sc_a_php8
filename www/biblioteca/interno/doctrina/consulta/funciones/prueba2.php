<?php

function registros($db,$re,$ca,$D,$busqueda,$duplicados,$estado){

	/*echo "ca: ".$ca." busqueda: ".$pp." duplicados: ".$duplicados."<br>";
	echo gettype($D)."<br>"; 
	if(gettype($D)=="array"){print_r($D); }
	else{echo $D; }*/
	//exit;
	
	//$mostrar = 100;
//	$micontador2 = 0;
//	echo "D: ".$D;
//	echo "<br>busqueda ".$busqueda;
//	echo "<br>duplicados ".$duplicados;
//	echo "<hr>";
					
					
					
	$salida =  $lineaDa = $trabajo = ""; 
	$invAnt = 0;
	$ejemplares = 1;
	// trabajos
	if($busqueda == "inventario" OR $busqueda == "ubicacion" ){$tt = 1; }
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
		$idC = $apec = $nomc = $cargoc = $dom_lab = "";
		if(isset($re->fields['id_usuario'])){$idC = $re->fields['id_usuario']; }
		if(isset($re->fields['apellido'])){$apec = $re->fields['apellido']; }
		if(isset($re->fields['nombre'])){$nomc = $re->fields['nombre']; }		
		if(isset($re->fields['cargo'])){$cargoc = $re->fields['cargo']; }
		if(isset($re->fields['dom_lab'])){$dom_lab = $re->fields['dom_lab']; } 
	
	// PARCHE la Vista ve_ejemplares tiene el campo tema_referencia
	
		if(isset($re->fields['tema_referencia'])){
			if($re->fields['tema_referencia']!=""){
				if($tem==""){$tem = $re->fields['tema_referencia']; }
			}			
		}	
	
		$lotiene = "";
	
		if($busqueda==="inventario"){
			if($pag=="0"){
				$salida.= '<div class="tipo">';				
				if($ubi > 0){$salida.= "LIBRO"; }
				else{$salida.= "REVISTA"; }
				if($estado===""){
					if($idP>0){
						$lotiene = '&nbsp;&nbsp;<span class="lotiene">PRESTADO: '; 
						if($fep!=""){$lotiene.= ' '.$fep; } //echo $usuario." ".$fep; exit;
						if($apec!=""){$lotiene.= ' a '.$apec.','; }
						if($nomc!=""){$lotiene.= ' '.$nomc; }
						if($cargoc!=""){$lotiene.= '. '.$cargoc; }
						if($dom_lab!=""){$lotiene.= '. '.$dom_lab; }
						$lotiene.= ' </span> |+| '; 				
				}
				$salida.= $lotiene;
				
				
				
				
				}
				$salida.= $estado; 
				$salida.= '</div>'; 
				if($tit!=""){$salida.='<div class="titulo">'.$tit.'</div>'; }		
				if($aut!=""){$salida.='<div ><span class="eti">Autor: </span>'.$aut.'</div>'; }				
				if($tem!=""){$salida.='<div ><span class="eti">Tema: </span>'.$tem.'</div>'; }						
				if($obss!=""){$salida.='<div ><span class="eti">Observaciones: '.$obss.'</span></div>'; }		
				if($D==""){
					$D = '<span class="eti">Inv.: </span>';//.$inv; 
					$D.= '<a href="#" onclick="';
					$D.= 'auxilia(\'inventario\',\'igual\',\''.$inv.'\',\'0\')';
					$D.= '">'.$inv.'</a>';
					
					if($aaa>"1936"){$D.= ' | <span class="eti">A&ntilde;o: </span>'.$aaa;  }
					if($edi!=""){$D.= ' | <span class="eti">Editorial: </span>'.$edi;  }							
					if($tom!=""){$D.= ' | <span class="eti">Tomo: </span>'.$tom;  }				
					if($rev!=""){$D.= ' | <span class="eti">Revista: </span>'.$rev;  }		
					if($edic!=""){$D.= ' | <span class="eti">Edici&oacute;n: </span>'.$edic;  }
					if($pags>0){$D.= ' | <span class="eti">P&aacute;ginas: </span>'.$pags;  }
					
							
					if($ubi > 0 AND $ubi!=""){
						$D.= ' | <span class="eti">Ubica.: </span>'; 
						$D.= '<a href="#" onclick="';
						$D.= 'auxilia(\'ubicacion\',\'igual\',\''.$ubi.'\',\'0\')';
						$D.= '">'.$ubi.'</a>';
					}else{
						if($ubi!=""){$D.= ' | <span class="eti">Ubica.: </span>Sala de Lectura';  }						
					}					
				} // ($D=="")
				$salida.= $D;
				$salida.=$duplicados;
			}else{ // if($pag=="0"){
				$trabajo = '<div class="der"><span class="eti">';
				$trabajo.= 'Trabajo '.$tt." de ".($ca - 1); $tt++;
				$trabajo.= '</span></div>';					
				
				$trabajo.= '<div id="'.$inv.'_'.$pag.'">';				
				if($tit!=""){$trabajo.='<div class="titulo">'.$tit.'</div>'; }				
				if($tem!=""){$trabajo.='<div ><span class="eti">Tema: </span>'.$tem.'</div>'; }							
				if($obss!=""){$trabajo.='<div ><span class="eti">Observaciones: '.$obss.'</span></div>'; }				
				if($obs!=""){$trabajo.='<div ><span class="eti">Observaciones: '.$obs.'</span></div>'; }				
				if($aut!=""){$trabajo.='<div ><span class="eti">Autor: </span>'.$aut.'</div>'; }	
				if($pag > 0){$trabajo.='<div ><span class="eti">P&aacute;gina: </span>'.$pag.'</div>'; }	
				$trabajo.= '</div>';			
				$salida.= $trabajo;
			
			}
			
			
			//echo $salida; exit;
						
		}//$busqueda=="inventario"
	
		
/*	
		if($inv != $invAnt){
			
			if($pag=="0"){
				$salida.= "<hr>".$ejemplares."<br>";
				$ejemplares++;
				$salida.= '<div class="tipo">';				
				if($ubi > 0){$salida.= "LIBRO"; }
				else{$salida.= "REVISTA"; }
				if($estado!=""){$salida.= $estado; }
				$salida.= '</div>';
				
				if($tit!=""){$salida.='<div class="titulo">'.$tit.'</div>'; }		
				if($aut!=""){$salida.='<div ><span class="eti">Autor: </span>'.$aut.'</div>'; }				
				if($tem!=""){$salida.='<div ><span class="eti">Tema: </span>'.$tem.'</div>'; }						
				if($obss!=""){$salida.='<div ><span class="eti">Observaciones: '.$obss.'</span></div>'; }				
				
				if($inv!=""){
					$lineaDa = '<span class="eti">Inv.: </span>';//.$inv; 
					$lineaDa.= '<a href="#" onclick="';
					$lineaDa.= 'auxilia(\'inventario\',\'igual\',\''.$inv.'\',\'0\')';
					$lineaDa.= '">'.$inv.'</a>';
				
				}
											
				if($aaa>"1936"){
					if($lineaDa==""){$lineaDa = '<span class="eti">A&ntilde;o: </span>'.$aaa;  }
					else{$lineaDa.= ' | <span class="eti">A&ntilde;o: </span>'.$aaa;  }
				}				
				if($edi!=""){
					if($lineaDa==""){$lineaDa = '<span class="eti">Editorial: </span>'.$edi;  }
					else{$lineaDa.= ' | <span class="eti">Editorial: </span>'.$edi;  }
				}				
				if($tom!=""){
					if($lineaDa==""){$lineaDa = '<span class="eti">Tomo: </span>'.$tom;  }
					else{$lineaDa.= ' | <span class="eti">Tomo: </span>'.$tom;  }				
				}				
				if($rev!=""){
					if($lineaDa==""){$lineaDa = '<span class="eti">Revista: </span>'.$rev;  }
					else{$lineaDa.= ' | <span class="eti">Revista: </span>'.$rev;  }				
				}				
				if($edic>0){
					if($lineaDa==""){$lineaDa = '<span class="eti">Edici&oacute;n: </span>'.$edic;  }
					else{$lineaDa.= ' | <span class="eti">Edici&oacute;n: </span>'.$edic;  }
				}				
				if($pags>0){
					if($lineaDa==""){$lineaDa = '<span class="eti">P&aacute;ginas: </span>'.$pags;  }
					else{$lineaDa.= ' | <span class="eti">P&aacute;ginas: </span>'.$pags;  }
				}				
				if($ubi > 0 AND $ubi!=""){
					if($lineaDa==""){$lineaDa = '<span class="eti">Ubica.: </span>'; }
					else{$lineaDa.= ' | <span class="eti">Ubica.: </span>'; }
					$lineaDa.= '<a href="#" onclick="';
					$lineaDa.= 'auxilia(\'ubicacion\',\'igual\',\''.$ubi.'\',\'0\')';
					$lineaDa.= '">'.$ubi.'</a>';
				}else{
					if($ubi!=""){
						if($lineaDa==""){$lineaDa = '<span class="eti">Ubica.: </span>Sala de Lectura';  }
						else{$lineaDa.= ' | <span class="eti">Ubica.: </span>Sala de Lectura';  }
					}
				}				
				$salida.= '<div class="lineaDa">'.$lineaDa;
				
				// Si está prestado
				if($idP>0){
					$lotiene = '&nbsp;&nbsp;<span class="lotiene">PRESTADO: '; 
					if($fep!=""){$lotiene.= ' '.$fep; } //echo $usuario." ".$fep; exit;
					if($apec!=""){$lotiene.= ' a '.$apec.','; }
					if($nomc!=""){$lotiene.= ' '.$nomc; }
					if($cargoc!=""){$lotiene.= '. '.$cargoc; }
					if($dom_lab!=""){$lotiene.= '. '.$dom_lab; }
					$lotiene.= ' </span> |+| '; 				
				}
				$salida.= $lotiene;
				//
				
				$salida.='</div>';
					
				
				if($duplicados == "" AND $rel > 0){//echo "inv / rel: ".$inv." / ".$rel."<BR>"; //exit;
					$duplicados = buscaDuplicado($db,$inv,$rel,'','','si'); //echo $duplicados; 
				//	exit;
				}
					
				
				$salida.= $duplicados;	
				$duplicados = "";	
				$invAnt = $inv;				
			} // $pag=="0"
		} // $inv != $invAnt 
		
		
		if($inv == $invAnt){
			if($pag > 0){			
				
				$trabajo = '<div class="der"><span class="eti">';
				if($busqueda == "inventario" OR $busqueda == "ubicacion"){$trabajo.= 'Trabajo '.$tt." de ".($ca - 1); $tt++;}
				else{ }
				$trabajo.= '</span></div>';
					
				
				$trabajo.= '<div id="'.$inv.'_'.$pag.'">';				
				if($tit!=""){$trabajo.='<div class="titulo">'.$tit.'</div>'; }				
				if($tem!=""){$trabajo.='<div ><span class="eti">Tema: </span>'.$tem.'</div>'; }							
				if($obss!=""){$trabajo.='<div ><span class="eti">Observaciones: '.$obss.'</span></div>'; }				
				if($obs!=""){$trabajo.='<div ><span class="eti">Observaciones: '.$obs.'</span></div>'; }				
				if($aut!=""){$trabajo.='<div ><span class="eti">Autor: </span>'.$aut.'</div>'; }	
				if($pag > 0){$trabajo.='<div ><span class="eti">P&aacute;gina: </span>'.$pag.'</div>'; }	
				$trabajo.= '</div>';			
				$salida.= $trabajo;
			} // ($pag > 0)
		
		
		
		
		} // $inv == $invAnt
		
		
	*/
		

	
	
	
		$re->MoveNext();	
	} // while
	
	if($busqueda!="inventario"){
		$salida = "Coincidencias: ".($ejemplares - 1)."<br>".$salida;
	}
	return $salida;
	
}
	
	
?>