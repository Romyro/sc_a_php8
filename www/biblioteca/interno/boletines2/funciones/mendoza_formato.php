<?php error_reporting(E_ALL);


function registros($db,$re,$accion,$ca){

	$b = $bF = $bD = $b_aux = "";
	$cb = $cF = $cD = $cL = 0;

	$SedeF = array("1|Primera","2|Segunda","3|Tercera","4|Cuarta","5|Quinta","6|Sexta","7|Séptima","8|Octava","9|Novena","10|Décima");
	$SedeM = array("1|Primero","2|Segundo","3|Tercero","4|Cuarto","5|Quinto","6|Sexto","7|Séptimo","8|Octavo","9|Noveno","10|Décimo");
	
	$filtroF = "";

	if($accion=="listarF"){
		$cL = 0;
		$listadoF = '<div>Publicaciones: '.$ca.'</div>';
		$listadoF.= '<table id="esListado">';
		$listadoF.= '<tr>';
		$listadoF.= '<th></th>';
		$listadoF.= '<th class="cen"><a href="#" onclick="ordenAsc(\'fecha\')"><i class="fas fa-caret-square-up" id="ifa"></i></a> Bolet&iacute;n 
						 <a href="#" onclick="ordenDesc(\'fecha\')"><i class="fas fa-caret-square-down" id="ifd"></i></a>
				    </th>';
		$listadoF.= '<th class="cen"><a href="#" onclick="ordenAsc(\'numero\')"><i class="fas fa-caret-square-up" id="ina"></i></a> Resolu. 
						 <a href="#" onclick="ordenDesc(\'numero\')"><i class="fas fa-caret-square-down" id="ind"></i></a>
					</th>';
		$listadoF.= '<th class="izq">&nbsp;&nbsp;&nbsp;<a href="#" onclick="ordenAsc(\'caratula\')"><i class="fas fa-caret-square-up" id="ica"></i></a> Caratula
						 <a href="#" onclick="ordenDesc(\'caratula\')"><i class="fas fa-caret-square-down" id="icd"></i></a>
					</th>';
		$listadoF.= '<th colspan="2" class="cen"><a href="#" onclick="ordenAsc(\'trib\')"><i class="fas fa-caret-square-up" id="ita"></i></a> Trib. 
						 <a href="#" onclick="ordenDesc(\'trib\')"><i class="fas fa-caret-square-down" id="itd"></i></a>
					</th>';
	//	$listadoF.= '<th>Sede</th>';
		$listadoF.= '<th title="Circunscripci&oacute;n">Cir.</th>';
		//$listadoF.= '<th>Enlace</th>';
		$listadoF.= '</tr>';
		//$listadoF.= '<table>';
		//return $listadoF;
	}
	
	
	
	
	
//exit;
	if($accion=="a" OR $accion=="m"){
		$b = '<div class="msg">';
		if($accion=="a"){$b.= 'Grabaci&oacute;n Exitosa'; }
		if($accion=="m"){$b.= 'Modificaci&oacute;n Exitosa'; }
		if($accion=="b"){$b.= 'Error al Elimnar'; }
		$b.= '</div>';
	}else{$b = ""; }
	
	
	while(!$re->EOF){
	
		$idM = $fec = $tip = $num = $car = $voc = $enl = $tor = $cir = $tri = $sed = "";
		$tit = $aut = $tex = $leg = $obs = $edi = $cit = $efe = "";
			
		if(isset($re->fields['id_mza'])){$idM = $re->fields['id_mza']; }	
		if(isset($re->fields['fecha'])){
			$fecha = $re->fields['fecha']; 
			$fec = date("d/m/Y",strtotime($fecha)); 
		}
		if(isset($re->fields['tipo'])){$tip = $re->fields['tipo']; }	
		if(isset($re->fields['numero'])){$num = $re->fields['numero']; }	
		if(isset($re->fields['caratula'])){$car = $re->fields['caratula']; }	
		if(isset($re->fields['voces'])){$voc = $re->fields['voces']; }	
		if(isset($re->fields['enlace'])){$enl = $re->fields['enlace']; }	
		if(isset($re->fields['torigen'])){$tor = $re->fields['torigen']; }	
		if(isset($re->fields['circ'])){$cir = $re->fields['circ']; }
		if(isset($re->fields['trib'])){$tri = $re->fields['trib']; }		
		if(isset($re->fields['sede'])){$sed = $re->fields['sede']; }		
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; }					
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; }			
		if(isset($re->fields['texto'])){$tex = $re->fields['texto']; }	
		if(isset($re->fields['legajo'])){$leg = $re->fields['legajo']; }	
		if(isset($re->fields['observa'])){$obs = $re->fields['observa']; }		
		if(isset($re->fields['editorial'])){$edi = $re->fields['editorial']; }		
		if(isset($re->fields['edi_cita'])){$cit = $re->fields['edi_cita']; }	
		if(isset($re->fields['edi_fe'])){
			if($re->fields['edi_fe']!='0000-00-00'){
				$efe = date("d/m/Y",strtotime($re->fields['edi_fe'])); //echo $efe;
			}
		}		

// listar Fallos



		
		if($accion=="listarF" OR $accion=="filtrarF"){
			$cL++;
			if($accion=="filtrarF"){
				$filtroF.= '<tr onClick="window.open(\''.$enl.'\')">';
				
					$filtroF.= '<td >'.$cL.'</td>';
					$filtroF.= '<td colspan="3">'.$fec.'</td>';
					$filtroF.= '<td colspan="3">'.$num.'</td>';
					$filtroF.= '<td>'.$cir.'</td>';
					$filtroF.= '<td>'.$tri.'</td>';
					$filtroF.= '<td>';
					if($sed!="FE" AND $sed!="FJ"){$filtroF.= $sed; }
					else{	
						if($sed=="FE"){$filtroF.= "Feria Ene."; }
						if($sed=="FJ"){$filtroF.= "Feria Jul."; }
					}
					$filtroF.= '</td>';					
					$filtroF.= '<td class="just">';
					if($leg!=""){$filtroF.= '<b>'.$leg.'</b><br>'; }
					$filtroF.= strtoupper($car).'</td>';
				$filtroF.= '</tr>';
				
			} // $accion=="filtrarF"
			
			if($accion=="listarF"){
				$listadoF.= '<tr onClick="window.open(\''.$enl.'\')">';
				$listadoF.= '<td class="cen">'.$cL.'</td>';
				$listadoF.= '<td>'.$fec.'</td>';
				$listadoF.= '<td>'.$num.'</td>';
				$listadoF.= '<td>';
				if($leg!=""){$listadoF.= '<b>'.$leg.'</b><br>'; }
				$listadoF.= strtoupper($car).'</td>';
				$listadoF.= '<td>'.$tri.'</td>';
				$listadoF.= '<td>';
				if($sed!="FE" AND $sed!="FJ" AND $sed!=""){$listadoF.= $sed; }
				else{	
					if($sed=="FE"){$listadoF.= "Feria Ene."; }
					if($sed=="FJ"){$listadoF.= "Feria Jul."; }
					if($sed=="" AND $tor!=""){$listadoF.= $tor; }
				}
				$listadoF.= '</td>';
				$listadoF.= '<td>'.$cir.'</td>';
				//$listadoF.= '<td>'.$enl.'</td>';
				$listadoF.= '</tr>';			
			//	$listadoF.= '</a>';
			} //$accion=="listarF"
			
		}else{ // listarF			
			
			//abre item
			$b_aux = '<div id="'.$idM.'" class="item">'; // item
	
			if($car!=""){$b_aux.= '<div class="caratula" >'.$car.'</div>'; }
			if($num!="" OR $leg!=""){
				$b_aux.= '<div class="linea" >';
				if($num!=""){
					$b_aux.= $num;
					if($leg!=""){$b_aux.= " - ".$leg; }
				}else{
					$b_aux.= $leg; 
				}
				$b_aux.= '</div>';
			}


			$b_aux.= '<div class="linea">'.nombreT($cir,$tri,$sed).'</div>';
			if($edi!=""){
				$b_aux.= '<div class="linea">Publicado por '.$edi.' ';
				$b_aux.= '- Cita: '.$cit;
				if($efe!=""){$b_aux.= ' - el '.$efe; }
				$b_aux.= '</div>';
			}else{$b_aux.= '<div class="linea">Informaci&oacute;n proporcionada por el Tribunal de Origen</div>'; }
			$b_aux.= '<div class="linea" >';
			
			if($voc!=""){$b_aux.= '<div class="voces" >'.$voc.'</div>'; }
			
			if($tit!=""){$b_aux.= '<div class="caratula" >'.$tit.'</div>'; }
			if($aut!=""){$b_aux.= '<div class="linea"><span class="eti">Autor: </span>'.$aut.'</div>'; }
			if($tex!=""){
				if($accion!="texto"){$b_aux.= '<div class="enlace"><a href="#" onclick="vertxt(\''.$idM.'\')">Texto</a></div> '; }
				else{$b_aux.= '<div class="linea">'.$tex.'</div>';}				
				
			}			
				
			if($enl!=""){
				$b_aux.= '<div class="linea enlace" >';
				$b_aux.= '<a href="'.$enl.'" target="_blank" title="Texto">Texto</a>';
				$b_aux.= '</div>'; 
			}//$enl!=""				
						
			
			if($accion=="paraEditar"){
				$b_aux.= '<div class="linea" >';
				$b_aux.= '<a href="#" title="Modificar" ';
				$b_aux.= 'onclick="editar(\''.$idM.'\',\'editar\')" ';
				$b_aux.= '>MODIFICAR</a>';
				$b_aux.= '</div>'; 	
			} // $accion=="paraeditar"		
						
			
			if($accion=="paraBorrar"){
				$b_aux.= '<div class="linea" >';
				$b_aux.= '<a href="#" title="Eliminar" ';
				$b_aux.= 'onclick="eliminar(\''.$idM.'\',\'b\')" ';
				$b_aux.= '>ELIMINAR</a>';
				$b_aux.= '</div>'; 	
			} // $accion=="paraeditar"
				
				
			if($accion=="paraEditar" OR $accion=="paraVer" OR $accion=="email" OR $accion=="paraBorrar"){$b_aux.= '</div>';	 }
	
			$b_aux.= '</div>';	// cierra item
	
			if($tip=="F" OR $tip=="FE"){
				$cF++;
				$bF.= $b_aux;
			}
			if($tip=="D" OR $tip=="DE"){
				$cD++;
				$bD.= $b_aux;
			}				
			
			
			if($accion=="editar"){
				if($edi==""){$edi="0"; }
				if($tip=="FE"){$tip="F"; }
				if($tip=="DE"){$tip="E"; }
				$b = $idM."@@".$fec."@@".$tip."@@".$num."@@".$car."@@".$voc."@@".$tex."@@".$enl."@@".$tor."@@".$cir."@@".$tri."@@".$sed."@@".$tit."@@".$aut."@@".$leg."@@".$obs."@@";
				$b.= $edi."@@".$cit."@@".$efe;
			}
		
		
		} // listarF
		
		$re->MoveNext();
	} // while

	if($accion=="listarF"){
		$listadoF.= '</table>';
		$b = $listadoF;
	}
	
	if($accion=="filtrarF"){
		$filtroF.= '</table>';
		$b = $filtroF;
	}
	
	if($accion=="paraEditar" OR $accion=="paraVer" OR $accion=="email" OR $accion=="paraBorrar"){
		if($cD>0){
			$b.= '<div class="encabeza">Doctrina - Registros: '.$cD.' </div>'; 
			$b.= $bD;
		}
		if($cF>0){
			$b.= '<div class="encabeza">Fallos - Registros: '.$cF.' </div>'; 
			$b.= $bF;
		} 	
	}
	
	if($accion=="a" OR $accion=="m" OR $accion=="b"){
		$b.= $bD.$bF;
	}
	
	if($accion=="texto"){$b = $bD.$bF; 	}
	return $b;
	
	//if($accion=="esBol" OR $accion=="a" OR  $accion=="editar" OR $accion=="m" OR){return $b; }
	
/**/
}



function armarJ($db,$re,$ac){
	$sale = $saleF = $saleS = "";
	$fal_ant = 0; 
	
	while(!$re->EOF){
		
		$idF = $fal = $fech = $fec = $exp = $car = $cir = $ins = $www = $sal = "";
		$idS = $mat = $voz = $tex = "";
		
		if(isset($re->fields['id'])){$idF = $re->fields['id']; }
		if(isset($re->fields['fallo'])){$fal = $re->fields['fallo']; }
		if(isset($re->fields['fecha'])){$fech = $re->fields['fecha']; 
			$fec = date("d/m/Y",strtotime($fech)); 
		}
		if(isset($re->fields['expediente'])){$exp = $re->fields['expediente']; }
		if(isset($re->fields['actor'])){$car = $re->fields['actor']; } 
		if(isset($re->fields['circunscripcion'])){$cir = $re->fields['circunscripcion']; }
		if(isset($re->fields['instancia'])){$ins = $re->fields['instancia']; } //echo $ins;
		if(isset($re->fields['web'])){$www = $re->fields['web']; }
		if(isset($re->fields['sala'])){$sal = $re->fields['sala']; }
		if(isset($re->fields['sumario'])){$idS = $re->fields['sumario']; }
		if(isset($re->fields['materia'])){$mat = $re->fields['materia']; }
		if(isset($re->fields['voces'])){$voz = $re->fields['voces']; }
		if(isset($re->fields['texto'])){$tex = strip_tags($re->fields['texto']); }

		if($ac=="buscarJ"){
		
			if($fal != $fal_ant){			
				$sale.= '<div class="caratula">'.$car.'</div>'; 
				$sale.= '<div class="linea">'.$fec;
				if($exp!=""){$sale.= " - ".$exp; }
				$sale.= '</div>';
				if($sal!=""){$sed=$sal; }
				else{$sed = substr($ins, 2, 2);  }			//echo $ins."<br>".$sed; exit;
				$fuero = substr($ins, 0, 2);
				
				$nameTrib = nombreT($cir,substr($ins, 0, 2),$sed); //echo "<br>nameTrib: ".$nameTrib;
					
				$sale.= '<div class="linea">'.$nameTrib.'</div>';
				$sale.= '<div class="linea">'.$www.'</div>';
				$sale.= '<a href="#" onClick="elegirJur(';
				$sale.= '\''.$fal.'\',\''.$sed.'\',\''.$car.'\',\''.$fec.'\',\''.$www.'\',\''.$fuero.'\'';;
				$sale.= ')">SELECCIONAR</a>';	
				
			} // $fal != $fal_ant
						
			$sale.= '<div class="voces">'.$voz.'</div>';
			$sale.= '<div class="linea">'.$tex.'</div>';
			$sale.= "<hr>";	
					
			$fal_ant = $fal;
		} // ($ac=="buscarJ")
		
		if($ac=="sumariosJ"){
			$sale.= '<div class="sum">'.$voz."<br>".$tex.'</div>';
		} // $ac == sumariosJ
		
			
		
		
		//$sale.= $saleF."<br>><br>".$saleS ;
		
		$re->MoveNext();
	} // while

	return $sale; 
}



function nombreT($ci,$tr,$se){//$ci: circunscripcion, $tr: nombre del Tribunal ej: Suprema Corte, $se: sede o sala ej: "Primera"
	//echo $tr." ".$se; exit; return;
	$t_aux = $s_aux = $t = "";	$se_a = "";
	
	if($tr!="SC"){
		if($se!="FE" AND $se!="FJ"){$se_a = $se."&deg "; }
		else{
			if($se=="FE"){$se_a = "Feria Enero: "; }
			if($se=="FJ"){$se_a = "Feria Julio: "; }
		}
	}
	
	if($ci!="" OR $tr!="" OR $se!=""){
		switch ($tr) {
			case "SC": $t_aux = "Suprema Corte"; 							
				$t = $t_aux;
				if($se=="1"){$t.= ", Sala Primera"; }
				if($se=="2"){$t.= ", Sala Segunda"; }
				break;
			case "CC": $t_aux = "C&aacute;mara en lo Civil";							
				//$t = $se."&deg ". $t_aux;						
				$t = $se_a." ". $t_aux;
				break;
			case "CT": $t_aux = "C&aacute;mara del Trabajo";
				$t = $se_a." ". $t_aux;
				break;						
			case "CF": $t_aux = "C&aacute;mara de Apelaciones de Familia";
				$t = $t_aux;
				break;					
			case "GC": $t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Civil";
				$t = $se_a." ". $t_aux;
				break;						
			case "TR": $t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Tributario";
				$t = $se_a." ". $t_aux;
				break;						
			case "JT": $t_aux = "Juzgado Tributario";
				$t = $se_a . " " . $t_aux;
				break;	
			case "JF": $t_aux = "Juzgado de Familia";	
				$t = $se_a." ".$t_aux;		
				break;	 
		} // switch
	} // $ci!="" OR $tr!="" OR $se!=""		
	
		$salida= ''.$t;					
		if($ci!="1"){$t.= 'Circ :'.$ci; }					
		$salida.= ', Mendoza'; 				
	
			
	return $salida;


}

?>