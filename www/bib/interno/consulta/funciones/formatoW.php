<?php

function porTodoW($db,$rew,$caw,$busqueda,$forma,$dT){
	$salida = "";
	$id_online_ant = 0 ;
	$t = 0;
	
	while(!$rew->EOF){
		// uni_webU - unidades
		$id_online = $autor = $titulo = $editorial = $aaaa = $mm = $tomo = $revista = $tema = "";
		$observaciones = $isbn = $idR = $web = $tipo = $papel = "";
		
		if(isset($rew->fields['id_online'])){$id_online = $rew->fields['id_online']; } // echo "id_online: " .$id_online; exit; 	 	
		if(isset($rew->fields['autor'])){$autor = $rew->fields['autor']; } // echo "autor: " .$autor; exit; 	 	
		if(isset($rew->fields['titulo'])){$titulo = $rew->fields['titulo']; } // echo "titulo: " .$titulo; exit; 	 	
		if(isset($rew->fields['editorial'])){$editorial = $rew->fields['editorial']; } // echo "editorial: " .$editorial; exit; 
		if(isset($rew->fields['aaaa'])){$aaaa = $rew->fields['aaaa']; } // echo "aaaa: " .$aaaa; exit; 
		if(isset($rew->fields['mm'])){$mm = $rew->fields['mm']; } // echo "mm: " .$mm; exit; 
		if(isset($rew->fields['tomo'])){$tomo = $rew->fields['tomo']; } // echo "tomo: " .$tomo; exit; 
		if(isset($rew->fields['revista'])){$revista = $rew->fields['revista']; } // echo "revista: " .$revista; exit; 
		if(isset($rew->fields['tema'])){$tema = $rew->fields['tema']; } // echo "tema: " .$tema; exit; 
		if(isset($rew->fields['observaciones'])){$observaciones = $rew->fields['observaciones']; } // echo "observaciones: " .$observaciones; exit;  
		if(isset($rew->fields['isbn'])){$isbn = $rew->fields['isbn']; } // echo "isbn: " .$isbn; exit; 
		if(isset($rew->fields['idR'])){$idR = $rew->fields['idR']; } // echo "idR: " .$idR; exit; 
		if(isset($rew->fields['web'])){$web = $rew->fields['web']; } // echo "web: " .$web; exit; 
		if(isset($rew->fields['tipo'])){$tipo = $rew->fields['tipo']; } // echo "tipo: " .$tipo; exit; 
		if(isset($rew->fields['papel'])){$papel = $rew->fields['papel']; } // echo "tipo: " .$tipo; exit; 
		
		// uni_webT - temas
		$id_tema = $autorT = $tituloT = $temaT = $paginaT = $observacionesT = $webT = "";					
		
		if(isset($rew->fields['id_tema'])){$id_tema = $rew->fields['id_tema']; } // echo "id_tema: " .$id_tema; exit; 
		if(isset($rew->fields['autorT'])){$autorT = $rew->fields['autorT']; } // echo "autorT: " .$autorT; exit; 	 
		if(isset($rew->fields['tituloT'])){$tituloT = $rew->fields['tituloT']; } // echo "tituloT: " .$tituloT; exit;  
		if(isset($rew->fields['temaT'])){$temaT = $rew->fields['temaT']; } // echo "temaT: " .$temaT; exit; 
		if(isset($rew->fields['paginaT'])){$paginaT = $rew->fields['paginaT']; } // echo "paginaT: " .$paginaT; exit; 
		if(isset($rew->fields['observacionesT'])){$observacionesT = $rew->fields['observacionesT']; } // echo "observacionesT: " .$observacionesT; exit; 
		if(isset($rew->fields['webT'])){$webT = $rew->fields['webT']; } // echo "webT: " .$webT; exit; 
		
			
		
		if(trim($titulo)!=""){$titulo = trim(mb_strtoupper($titulo)); }
		if(trim($tituloT)!=""){$tituloT = trim(mb_strtoupper($tituloT)); }
		
		if($busqueda=="todo" OR $busqueda=="inventario"){
			
			
			
			if($busqueda != "inventario"){
				if(count($dT) > 0){
					if($titulo != ""){$titulo = resaltar($titulo,$dT); }
					if($tema != ""){$tema = resaltar($tema,$dT); }
					if($tituloT != ""){$tituloT = resaltar($tituloT,$dT); }
					if($temaT != ""){$temaT = resaltar($temaT,$dT); }
				}
			}//$busqueda != "inventario"
			//print_r($dT); exit;
			
			
		
			if($id_online_ant != $id_online){
				$t++;
				$salida.= '<div class="row datot contador"><div class="c100 der"><span class="eti">Online: '.$t.' / '.$caw.'</span></div></div>';								
				$salida.= armarUW($id_online,$autor,$titulo,$editorial,$aaaa,$mm,$tomo,$revista,$tema,$observaciones,$isbn,$idR,$web,$tipo,$papel);							
				$salida.= '<div class="row datot"><div class="c100">&nbsp;</div></div>';
			} // $id_online_ant != $id_online
			
			if($id_tema > 0){$salida.= armarTW($id_online,$id_tema,$autorT,$tituloT,$temaT,$paginaT,$observacionesT,$webT); }
		
		} // $busqueda=="todo"
		
		
		$id_online_ant = $id_online;
		
		$rew->MoveNext();
	} // while


	return $salida;
}



function armarUW($id_online,$autor,$titulo,$editorial,$aaaa,$mm,$tomo,$revista,$tema,$observaciones,$isbn,$idR,$web,$tipo,$papel){

	$uw = '<div class="uw">';
		
		$uw.= '<div class="dato"><span class="eti"><b>';
		switch($tipo){
			case "WR":  $uw.= 'REVISTA';
				if($idR > 0){$uw.= ' '.$idR; }
			break;			
			case "WL": $uw.= 'LIBRO'; break;				
		}
		$uw.= '</b></span></div>';
		$uw.= '<div class="dato titulo">'.$titulo.'</div>';
		if($autor!=""){
			$uw.= '<div class="dato"><span class="eti">Autor: </span>';
			$uw.= linkAutor($autor); // funciones.php
			$uw.= '</div>';
		}		
		if($tema!=""){$uw.= '<div class="dato"><span class="eti">Tema: </span>'.$tema.'</div>'; }
		if($observaciones!=""){$uw.= '<div class="dato"><span class="eti">Obs.: </span>'.$observaciones.'</div>'; }
		
		$uw.= '<div class="row dato identifica">';
			$uw.= '<div class="c100 izq">';
				$uw.= '<span class="eti">Id.: </span>';
				$uw.= '<a onclick="rebuscar(\'inventario\',\'todo\',\'igual\','.$id_online.',\'0\',\'\',\'\')" href="#">'.$id_online.'</a>';
				
				if($papel > 0 ){
					$uw.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Formato Papel Inv.: </span>';
					$uw.= '<a onclick="rebuscar(\'inventario\',\'todo\',\'igual\','.$papel.',\'0\',\'\',\'\')" href="#">'.$papel.'</a>';
					$uw.= '&nbsp;'; 
				}
				if(trim($editorial) != ""){$uw.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Editorial: </span>'.$editorial.'&nbsp;'; }				
				
				if($aaaa > 0){
					$uw.= '&nbsp;|&nbsp;&nbsp;<span class="eti">A&ntilde;o: </span>'.$aaaa.'&nbsp;'; 					 
					if($mm > 0){
						switch($mm){
							case 1: $uw.= '- Ene.&nbsp;'; break;
							case 2: $uw.= '- Feb.&nbsp;'; break;
							case 3: $uw.= '- Mar.&nbsp;'; break;
							case 4: $uw.= '- Abr.&nbsp;'; break;					
							case 5: $uw.= '- Mayo &nbsp;'; break;
							case 6: $uw.= '- Jun.&nbsp;'; break;
							case 7: $uw.= '- Jul.&nbsp;'; break;
							case 8: $uw.= '- Ago.&nbsp;'; break;
							case 9: $uw.= '- Sep.&nbsp;'; break;
							case 10: $uw.= '- Oct.&nbsp;'; break;
							case 11: $uw.= '- Nov.&nbsp;'; break;
							case 12: $uw.= '- Dic.&nbsp;'; break;					
						} // switch;      
					} // $mm > 0					
				} // $aaaa > 0				
				
				if(trim($revista) != ""){$uw.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Revista: </span>'.$revista.'&nbsp;'; }
				
				if(trim($tomo) != ""){$uw.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Tomo: </span>'.$tomo.'&nbsp;'; }
						
				if($web!=""){
					$uw.= '&nbsp;|&nbsp;&nbsp;<span class="eti">Web: </span>';
					$uw.= '<a href="'.$web.'" target="_blank" title="Web"><i class="fas fa-globe"></i></a>'; 
				}				
				
			$uw.= '</div>'; // class="c100 izq"
		$uw.= '</div>'; // class="row dato identifica"
	
	$uw.= '</div>'; // class="uw"	
	
	return $uw;	 
}



function armarTW($id_online,$id_tema,$autorT,$tituloT,$temaT,$paginaT,$observacionesT,$webT){
//$sale.= '<div id="t'.$inv.'_'.$pag.'" class="tema">';
	$tw = '<div id="t'.$id_online.'_'.$id_tema.' class="tema">';
		$tw.= '<div class="row datot ti">';
			$tw.= '<div class="c02 izq"><i class="fas fa-atlas"></i></div>';
			$tw.= '<div class="c88 izq"><span class="indice">'.$tituloT.'</span></div>';
			$tw.= '<div class="c05 izq">';
				if($paginaT > 0){$tw.= '<span class="eti">P.: '.$paginaT.'</span>'; }
			$tw.= '</div>';
			$tw.= '<div class="c05 der">';
			if($webT != ""){$tw.= '<a href="'.$webT.'" target="_blank" title="Web"><i class="fas fa-globe"></i></a>'; }
			//else{$tw.= '<i class="fas fa-times gris"></i>'; }	
			
			$tw.= '</div>';
		$tw.= '</div>'; //class="row datot ti"
		
		
		if($temaT != ""){
			$tw.= '<div class="row datot"><div class="c100"><span class="eti">Tema: </span>'.$temaT.'</div></div>';
		}
		
		if($autorT != ""){
			$tw.= '<div class="row datot"><div class="c100"><span class="eti">Autor: </span>';
			$tw.= linkAutor($autorT); // funciones.php
			$tw.= '</div></div>';		
		}		
		
		if($observacionesT != ""){
			$tw.= '<div class="row datot"><div class="c100"><span class="eti">Obs: '.$observacionesT.'</span></div></div>';		
		}		
	$tw.= '</div>'; //class="tema" 

	$tw.= '<div class="row datot"><div class="c100">&nbsp;</div></div>'; 
	return $tw;
}

?>