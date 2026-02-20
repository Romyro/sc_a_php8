<?php

function registros($db,$re,$accion,$origen){
	//echo $accion." ".$origen; exit;
	$E = $I = $P = $H = $U = ""; //ejemplar, indice, prestamos, historico, usuarios;
	$salida = "";
	$usuarios = "";
	$idU_antes = "";
	while(!$re->EOF){	
	
	// axo_ejemplares
		$idE =  $inventario =  $tipo = $tomo = $revista = $mes = $titulo = $tema = $autor = "";
		$ubica = $editorial = $aaaa = $paginas = $unidades = $edicion = $isbn = "";
		$ej_observaciones = $ej_fealta = $idR = ""; //$invenMZ = "";	
		
		if(isset($re->fields['id_ejemplar'])){$idE = $re->fields['id_ejemplar']; }		
		if(isset($re->fields['inventario'])){$inventario = $re->fields['inventario']; }
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['tomo'])){$tomo = $re->fields['tomo']; }
		if(isset($re->fields['revista'])){$revista = $re->fields['revista']; }
		if(isset($re->fields['mes'])){$mes = $re->fields['mes']; }
		if(isset($re->fields['titulo'])){$titulo = $re->fields['titulo']; }
		if(isset($re->fields['tema'])){$tema = $re->fields['tema']; }
		if(isset($re->fields['autor'])){$autor = $re->fields['autor']; }		
		if(isset($re->fields['ubica'])){$ubicaE = $re->fields['ubica']; }
		if(isset($re->fields['editorial'])){$editorial = $re->fields['editorial']; }
		if(isset($re->fields['aaaa'])){$aaaa = $re->fields['aaaa']; } //echo $aaaa; exit;
		if(isset($re->fields['paginas'])){$paginas = $re->fields['paginas']; }
		if(isset($re->fields['unidades'])){$unidades = $re->fields['unidades']; }
		if(isset($re->fields['edicion'])){$edicion = $re->fields['edicion']; }
		if(isset($re->fields['isbn'])){$isbn = $re->fields['isbn']; }		
		if(isset($re->fields['invenMZ'])){$invenMZ = $re->fields['invenMZ']; }
		if(isset($re->fields['ej_observaciones'])){$ej_observaciones = $re->fields['ej_observaciones']; }
		if(isset($re->fields['ej_fealta'])){$ej_fealta = $re->fields['ej_fealta']; }
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; }
		
	// axo_indices
		$idI = $in_autor = $in_titulo = $in_tema = $pagina = $in_fealta = $in_mas = ""; //$id_ejemplar=$inventario="";
		
		if(isset($re->fields['id_indice'])){$idI = $re->fields['id_indice']; }
		if(isset($re->fields['in_autor'])){$in_autor = $re->fields['in_autor']; }
		if(isset($re->fields['in_titulo'])){$in_titulo = $re->fields['in_titulo']; }	
		if(isset($re->fields['in_tema'])){$in_tema = $re->fields['in_tema']; }	
		if(isset($re->fields['pagina'])){$pagina = $re->fields['pagina']; }	
		if(isset($re->fields['in_fealta'])){$in_fealta = $re->fields['in_fealta']; }	
		if(isset($re->fields['mas'])){$in_mas = $re->fields['mas']; }
	
	// axo_prestamos
		$idP = $p_fecha = $p_revista = $p_ip = ""; //  $id_usuario = $inventario = $p_alta= "";
		
		if(isset($re->fields['id_prestamo'])){$idP = $re->fields['id_prestamo']; }	
		if(isset($re->fields['p_fecha'])){$p_fecha = date("d/m/Y",strtotime($re->fields['p_fecha'])); }	
		if(isset($re->fields['prevista'])){$p_revista = $re->fields['prevista']; }	
		if(isset($re->fields['p_ip'])){$p_ip = $re->fields['p_ip']; }
		//if(isset($re->fields['alta'])){$p_alta = $re->fields['alta']; }

// axo_historico
		$idH = $h_fecha = $h_alta = ""; //$id_prestamo = $id_usuario =$inventario = "";
		
		if(isset($re->fields['id_historico'])){$idH = $re->fields['id_historico']; }		
		if(isset($re->fields['fecha'])){$h_fecha = $re->fields['fecha']; }		
		if(isset($re->fields['alta'])){$h_alta = $re->fields['alta']; }

//	uni_clientes
		$idU = $ape = $nom = $tip = $dni = $cat = $doL = $teL = $maL = "";
		$doP = $tefP = $temP = $maP = $u_obs= ""; 
		if(isset($re->fields['id_usuario'])){$idU = $re->fields['id_usuario']; }
		if(isset($re->fields['apellido'])){$ape = $re->fields['apellido']; }
		if(isset($re->fields['nombre'])){$nom = $re->fields['nombre']; }
		if(isset($re->fields['tipodoc'])){$tip = $re->fields['tipodoc']; }	
		if(isset($re->fields['dni'])){$dni = $re->fields['dni']; }
		if(isset($re->fields['categoria'])){$cat = $re->fields['categoria']; }	
		if(isset($re->fields['dom_lab'])){$doL = $re->fields['dom_lab']; }	
		if(isset($re->fields['tel_lab'])){$teL = $re->fields['tel_lab']; }			
		if(isset($re->fields['mail_lab'])){$maL = $re->fields['mail_lab']; }	
		if(isset($re->fields['dom_part'])){$doP = $re->fields['dom_part']; }	
		if(isset($re->fields['telf_part'])){$tefP = $re->fields['telf_part']; }	//telefono fijo	
		if(isset($re->fields['telm_part'])){$temP = $re->fields['telm_part']; }	//telefono móvil
		if(isset($re->fields['mail_part'])){$maP = $re->fields['mail_part']; }			
		if(isset($re->fields['u_obs'])){$u_obs = $re->fields['u_obs']; }	
	
		
		
		
		
		if($idU!=""){
			if($cat=="R"){
				if($doL==""){$doL = $doP;}
				if($teL==""){
					if($tefP!=""){$teL = $tefP; }
					else{$teL = $temP; }
				}
				if($maL==""){$maL = $maP;}
			}//($cat=="R")		
	
		
			if($accion=="paraPrestar" OR $accion=="listarDevolverU" ){
				$tieneficha=false;			
				if(strtoupper(trim($u_obs))!='FF' AND strtoupper(trim($u_obs))!='AF'){				
					$usuarios.= '<a id="u'.$idU.'" '; 
					if($accion=="paraPrestar"){$usuarios.= 'onclick="eligeUs(\''.$idU.'\',\''.$ape.'\',\''.$nom.'\',\''.$doL.'\',\''.$teL.'\',\''.$maL.'\')">'; }
					if($accion=="listarDevolverU"){$usuarios.= 'onclick="buscarPU(\'\',\''.$idU.'\',\'\',\'\',\'listarDevolverPU\')">';  }
					
					
				}					
				if(strtoupper(trim($u_obs))=='FF' OR strtoupper(trim($u_obs))=='AF'){$usuarios.= '<a>'; }			
				$usuarios.= $ape.', '.$nom;
				if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }					
				if(strtoupper(trim($u_obs))=='FF'){$usuarios.= ' | <label class="eti rojo">Cargar Ficha</label>'; }
				if(strtoupper(trim($u_obs))=='AF'){$usuarios.= ' | <label class="eti rojo">Actualizar Ficha</label>'; }			
				$usuarios.= '</a>'; 
					
			}//$accion=="paraPrestar" OR $accion=="listarDevolverU"
			
			if($accion=="listarDevolverPU" OR $accion=="listarDevolverV"){
				if($idU!=$idU_antes){
					if($ape!=""){
						$usuarios.= "<div id='u".$idU."' class='user'>";
						$usuarios.= "<span>".$ape.", ".$nom."</span>";
						$usuarios.= '<br>'.$doL;
						$usuarios.= '<br><span class="eti">Tel.: </span>'.$teL.' - <span class="eti">Email: </span><a href="mailto:'.$maL.'">'.$maL.'</a>';
										
						if(strtoupper(trim($u_obs))=='FF'){$usuarios.= ' <br><span class="eti rojo">Cargar Ficha</span>'; }
						if(strtoupper(trim($u_obs))=='AF'){$usuarios.= ' <br><span class="eti rojo">Actualizar Ficha</span>'; }							
						$usuarios.= "</div>";
					}//($ape!="")
					
					$idU_antes = $idU;
					
				}//($idU!=$idU_antes)			
				
			}//($accion=="listarDevolverPU")
			
			
			
		}//($idU!="")	
		
// *************************************************		
		if($accion=="listarDevolverPU" OR $accion=="listarDevolverV"){
				$E.= '<div id="E'.$idE.'" class="user">';
				$E.= '<div class="renglon"><span class="eti">'.$tipo.'</span></div>';
				$E.= '<div class="titulo">'.$titulo.'</div>';
					
				if($autor!=""){
					$a = ""; 
					$pos = strpos($autor, ";");
					if($pos !== false){
						$A = explode(";",$autor);					
						for($ia=0;$ia<count($A);$ia++){
							$pos1 = strpos(trim($A[$ia]), "(");						
							if($pos1 !== false){$autor2 = substr(trim($A[$ia]), 0, $pos1-1); }
							else{$autor2 = trim($A[$ia]); }								
							if($a==""){
								//$a.= '<a href="#" onclick="desdeLink(\'autor\',\''.$autor2.'\')">';
								$a.= trim($A[$ia]);
								//$a.= '</a>';
							}else{
								//$a.= ' - <a href="#" onclick="desdeLink(\'autor\',\''.$autor2.'\')">';
								$a.= ' - '.trim($A[$ia]);
								//$a.= '</a>'; 
							}
						}//for
					}else{
						//$a = '<a href="#" onclick="desdeLink(\'autor\',\''.$autor.'\')">'; 
						$a.= trim($autor);
						//$a.='</a>'; 			
					}//($pos !== false)		
				
					$E.='<div class="renglon"><span class="eti">Autor: </span>'.$a.'</div>';								
				}//if($autor!="")
				
				
				$E.= '<div class="renglon unidad" id="i'.$inventario.'">';
				  $E.= '<span class="eti">Inv.: </span>';
				  //$E.= '<a href="#" onclick="desdeLink(\'inventario\',\''.$inventario.'\')">';
			  	  $E.= $inventario;
				  //$E.= '</a>'; 
								
				  if($editorial!=""){$E.=' | <span class="eti">Editorial: </span>'.$editorial; }				
			  	  if(strtoupper($tipo)=="LIBRO"){
					  if($tomo!=""){$E.= ' | <span class="eti">Tomo: </span><b>'.$tomo.'</b>'; }
				  }
								
				  if(strtoupper($tipo)=="REVISTA"){
					if($revista!=""){$E.= ' | <span class="eti">Revista N&ordm; </span>'.$revista; }
					else{if($tomo!=""){$E.= ' | <span class="eti">Tomo: </span>'.$tomo; }}					
				  }
				  if($aaaa!=""){$E.=' | <span class="eti">A&ntilde;o: </span>'.$aaaa;}
				  if($edicion!=""){$E.=' | <span class="eti">Edici&oacute;n: </span>'.$edicion;}
				  if($paginas!=""){$E.=' | <span class="eti">P&aacute;gs. </span>'.$paginas;}
				$E.= '</div>';
				$E.= '<div class="linea">';
				  $E.= '<span class="rojo">Prestado: </span>'.$p_fecha;
				  $E.= ' - <span class="rojo">Vence: </span>';
				  $E.= AddWorkDays($p_fecha, "5");
				  if($p_ip!=""){$E.= "<br><span class='eti2'>* Tramitó: Ip ".$p_ip."</span>"; }		
				$E.= '</div>';
				$E.= '<div class="der linea">';
				  $E.= '<a id="linkDev" href="#" ';
				  $E.= 'onclick="abmPr(\''.$idP.'\',\''.$p_fecha.'\',\'devolver\')"><i class="fas fa-caret-square-left"></i> Devolver</a>';
				  $E.= ' - <a id="linkRen" href="#" ';
				  $E.= 'onclick="abmPr(\''.$idP.'\',\''.$p_fecha.'\',\'renovar\')">Renovar <i class="fas fa-caret-square-right"></i></a></div>';				
				$E.= '</div>';
				$E.= '</div>';
				
		}//listarDevolverPU
		

////////////////////////////////////////////////////////////////////////////////////
// MOVIMIENTOS
////////////////////////////////////////////////////////////////////////////////////

		$m = ""; //movimientos 
		
		if($accion=="porTodos"){
			//$m = 
		} //$accion=="porTodos"

		
		$re->MoveNext();	
	}//while
	//echo $usuarios; exit;
	if($accion=="listarDevolverPU" OR $accion=="listarDevolverV"){
	
		
	
		$salida = $usuarios.$E; 
		return utf8_encode($salida);
	}
	return utf8_encode($usuarios);

}




//****************
function AddDays($fecha, $ndiasasumar){
    list($dia, $mes, $año) = explode("/", $fecha);
    $nueva = mktime(0, 0, 0, $mes, $dia, $año) + $ndiasasumar * 24 * 60 * 60;
    $nuevafecha = date("d/m/Y", $nueva);
    return($nuevafecha);
}

function AddWorkDays($fecha, $ndiashabilesasumar){
    $i=0;
    $inhabiles = array('24/12/'.date("Y").'','31/12/'.date("Y"), '09/07/'.date("Y"), '25/07/'.date("Y"));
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


