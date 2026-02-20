<?php
function sonRegistros($db,$re,$ca,$acc){
	
	//return "<br>ca: ".$ca."<br>apellido: ".$apellido."<br>accion: ".$accion; exit;
	$sale = "";	
	
	
	
	while(!$re->EOF){	
		// uni_webU
		$id_online = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = ""; 
		$tem = $obs = $isb = $idR = $web = $altaU = $ipU = $tip = $inv = "";
		 
		if(isset($re->fields['id_online'])){$id_online = $re->fields['id_online']; } 
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; } 
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; } 
		if(isset($re->fields['editorial'])){$edi = $re->fields['editorial']; } 
		if(isset($re->fields['aaaa'])){$aaa = $re->fields['aaaa']; } 
		if(isset($re->fields['mm'])){$mmm = $re->fields['mm']; } 
		if(isset($re->fields['tomo'])){$tom = $re->fields['tomo']; } 
		if(isset($re->fields['revista'])){$rev = $re->fields['revista']; } 
		if(isset($re->fields['tema'])){$tem = $re->fields['tema']; } 
		if(isset($re->fields['observaciones'])){$obs = $re->fields['observaciones']; } 
		if(isset($re->fields['isbn'])){$isb = $re->fields['isbn']; } 
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; } 
		if(isset($re->fields['web'])){$web = $re->fields['web']; } 
		if(isset($re->fields['alta'])){$altaU = $re->fields['alta']; } 
		if(isset($re->fields['ip'])){$ipU = $re->fields['ip']; } 
		if(isset($re->fields['tipo'])){$tip = $re->fields['tipo']; } 
		if(isset($re->fields['inv_papel'])){$inv = $re->fields['inv_papel']; } 		
		
		// uni_webT
		$id_tema = $autT = $titT = $temT = $pagT = $obsT = $webT = $altaT = $ipT = "";
		
		if(isset($re->fields['id_tema'])){$id_tema = $re->fields['id_tema']; } 
		if(isset($re->fields['autor'])){$autT = $re->fields['autor']; } 
		if(isset($re->fields['titulo'])){$titT = $re->fields['titulo']; } 
		if(isset($re->fields['tema'])){$temT = $re->fields['tema']; } 
		if(isset($re->fields['pagina'])){$pagT = $re->fields['pagina']; } 
		if(isset($re->fields['observaciones'])){$obsT = $re->fields['observaciones']; } 
		if(isset($re->fields['web'])){$webT = $re->fields['web']; } 
		if(isset($re->fields['alta'])){$altaT = $re->fields['alta']; } 
		if(isset($re->fields['ip'])){$ipT = $re->fields['ip']; } 
		
				
		if($acc==="verU"){
			$sale = armarU($id_online,$aut,$tit,$edi,$aaa,$mm,$tom,$rev,$tem,$obs,$isb,$idR,$web,$altaU,$ipU,$tip,$inv,$acc);						
		} // $accion==="verU"
		
		if($acc==="verT"){
			$sale.= armarT($id_tema,$autT,$titT,$temT,$pagT,$obsT,$webT,$altaT,$ipT,$acc);
		} // $acc==="verT"
		
		
		
	

		$re->MoveNext();	
	} // while
	
	
	return $sale;
	
}

function armarT($id_tema,$autT,$titT,$temT,$pagT,$obsT,$webT,$altaT,$ipT,$acc){
	$temario = "";
	
	$temario = '<div id="T'.$id_tema.'" class="tema">';		
		$temario.= '<div class="row datot ti">';
			$temario.= '<div class="c02 izq"><i class="fas fa-atlas"></i></div>';
			$temario.= '<div class="c88 izq"><span class="indice">'.$titT.'</span></div>';
			$temario.= '<div class="c10 cen"><span class="eti">P.: '.$pagT.'</span></div>';
		$temario.= '</div>';
		
		if($autT!=""){$temario.= '<div class="linea"><span class="eti">Autor/s: </span>'.$autT.'</div>'; }
		$temario.= '<div class="linea"><span class="eti">&nbsp;</span></div>';	
	$temario.= '</div>';
	
	return $temario;
}

function armarU($id_online,$aut,$tit,$edi,$aaa,$mm,$tom,$rev,$tem,$obs,$isb,$idR,$web,$altaU,$ipU,$tip,$inv,$acc){
	$unidad = "";
	
	$unidad.= '<div id="i'.$id_online.'" class="unidad">';
		//$unidad.= '<div class="linea">&nbsp;</div>';
		$unidad.= '<div class="linea titulo">'.mb_strtoupper($tit).'</div>';	
		if($aut!=""){$unidad.= '<div class="linea"><span class="eti">Autor: </span>'.$aut.'</div>'; }	
		if($tem!=""){$unidad.= '<div class="linea"><span class="eti">Tema: </span>'.$tem.'</div>'; }	
		if($obs!=""){$unidad.= '<div class="linea"><span class="eti">Obs.: </span>'.$obs.'</div>'; }	
		
		$unidad.= '<div class="linea">';
			$unidad.= '<span class="eti">Id: </span>'.$id_online;
			if($edi!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Editorial: </span>'.$edi;}
			if($aaa!="" AND $aaa > 1900){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">A&ntilde;o: </span>'.$aaa;}
			if($tom!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Tomo: </span>'.$tom; }
			if($rev!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Revista: </span>'.$rev; }	
			if($web!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Url: </span>';
				$unidad.= '<a href=\''.$web.'\' target="_blank"><i class="fas fa-globe"></i></a>';
			}			
		$unidad.= '</div>';	
		$unidad.= '<div class="linea">&nbsp;</div>';
		
		if($acc == "verU"){
			$unidad.= '<div class="botonera"><button onClick="neoTema(\''.$id_online.'\')">NUEVO TEMA</button> </div>';
		}
	$unidad.= '</div>';
	
	return $unidad;
	
}


/*

function armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$idP,$fecp,$ra,$apec,$nomc,$ipp,$iO,$uO){
	
	
	
	$unidad = $d = $p = $iu = ""; 
	if(strtoupper($ubi)==="R"){$u = "Sala"; }
	else{$u = $ubi; }

	
	$unidad.= '<div id="i'.$inv.'" class="unidad">';
		$unidad.= '<div class="linea">&nbsp;</div>';	
		$unidad.= '<div class="linea titulo">'.mb_strtoupper($tit).'</div>';
		if($aut!=""){$unidad.= '<div class="linea"><span class="eti">Autor: </span>'.$aut.'</div>'; }	
		
		$unidad.= '<div class="linea">';
			$unidad.= '<span class="eti">Inv.: </span>'.$inv;
			if($edi!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Editorial: </span>'.$edi;}
			if($aaa!="" AND $aaa > 1900){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">A&ntilde;o: </span>'.$aaa;}
			if($tom!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Tomo: </span>'.$tom; }
			if($rev!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Revista: </span>'.$rev; }
			if(strtoupper($ubi)=="R"){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span> Sala de Lectrua';
			}else{
				if($ubi > 0){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>'.$ubi; }
			}
		$unidad.= '</div>';	
			
		if($iO!="" OR $uO!=""){
			$iu = "";
			if($iO != ""){$iu = '<span class="eti">Inv. '.$iO.'</span>'; }
			if($uO != ""){
				if($iu!=""){$iu.= ' - '; }
				$iu.= '<span class="eti">Ubi. '.$uO.'</span>';
			}
			$unidad.= '<div class="linea"><span class="eti">Duplicado de </span>'.$iu.'</div>';
		} // $iO!="" OR $uO!=""
			
			
		if($idP>0){
			$unidad.= '<div class="linea"><span class="rojo">Prestado: </span>'.$fecp;
			// PARCHE para sistema anterior
			if($ra=="" OR $ra < 5){$ra = 5; }
			// Fin parche 
			$unidad.= ' - <span class="eti">Vence: </span>'.AddWorkDays($fecp, $ra);
			$unidad.= '</div>';
			if($ipp!=""){$unidad.= '<div class="linea"><span class="eti">* Tramit&oacute; Ip: '.$ipp.'<span></div>'; }
		}
			
		
		//$unidad.= '<div class="linea">&nbsp;</div>';			
	$unidad.= '</div>';
	return $unidad;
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
	*/

?>