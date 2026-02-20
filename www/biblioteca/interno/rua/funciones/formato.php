<?php error_reporting(E_ALL);

function muestraE($db,$re,$ca,$acc){ //return $acc;
	$sale=""; $enlace=""; 
	
	if($acc=="paraPrestar"){
		$sale = "<div class='row'><div class='c100l'><span class='etiqueta'>Coincidencias: ".$ca."</span></div></div>";	
		$sale.= "<div class='row encabeza'>";
		$sale.= "<div class='c20l'><div class='cen'>Inventario</div></div>";
		$sale.= "<div class='c80l'><div class='izq'>Ejemplar</div></div>";
		$sale.= "</div>";
	}//($acc=="paraPrestar")
	
	
	
	while(!$re->EOF){
		$id = $re->fields['id_ejemplar']; //echo $id; exit;
		$in = $re->fields['inventario'];
		$ti = $re->fields['titulo'];
		$au = $re->fields['autor']; //echo $au; exit;
		$ed = $re->fields['editorial'];
		$ob = $re->fields['ej_observaciones'];
		$aa = $re->fields['aaaa'];
		$pa = $re->fields['paginas'];
		$is = $re->fields['isbn'];
		$to = $re->fields['tomo'];
		
		$idP = 0; $idU = 0; $fe = ""; $prestado="";
		if(isset($re->fields['id_prestamo'])){$idP = $re->fields['id_prestamo']; }
		if(isset($re->fields['id_usuario'])){$idU = $re->fields['id_usuario']; }
		if(isset($re->fields['fecha'])){$fe = date("d/m/Y",strtotime($re->fields['fecha'])); }
		
		
		$idC = 0; $ap = ""; $no = ""; $tip = ""; $dn = "";
		if(isset($re->fields['id_cliente'])){$idC = $re->fields['id_cliente'];}		
		if(isset($re->fields['apellido'])){$ap = $re->fields['apellido']; }		
		if(isset($re->fields['nombre'])){$no = $re->fields['nombre']; }
		if(isset($re->fields['tipo'])){$tip = $re->fields['tipo']; }
		if(isset($re->fields['dni'])){$dn = $re->fields['dni']; }

//BAJA EJEMPLAR
		if($acc=="bajaE"){
			$enlace = "<a onclick='confirmaBorra(\"".$id."\")'>Eliminar</a>";		
		}//if($acc=="bajaE")

//EDITA EJEMPLAR
		if($acc=="editaE"){
			$au = trim($au);
			if($au!=""){
				$a_aux = "";
				$pos = strpos($au, ";");
				if($pos === false){
					$a_aux = "<li id='a_".trim($au)."'>";
					$a_aux.= trim($au);
					$a_aux.= "<a class='cerrar' onclick='";
					$a_aux.= "noEligeA(\"".trim($au)."\",\"".trim($au)."\",\"autor\")";					
					$a_aux.= "'>X</a>";
					$a_aux.= "</li>";
				}else{
					$A = array();
					$A = explode(";", $au);
					$i=0;
					for($i=0;$i<count($A);$i++){
						if(trim($A[$i])!=""){
							$a_aux.= "<li id='a_".trim($A[$i])."'>".trim($A[$i])."<a class='cerrar' onclick='";
							$a_aux.= "noEligeA(\"".trim($A[$i])."\",\"".trim($A[$i])."\",\"autor\")";		
							$a_aux.= "'>X</a></li>";
						}
					}						
				}//($pos === false)
				$au = $a_aux;
			}//($au!="")		
			$sale.= $id."##".$in."##".$ti."##".$au."##".$ed."##".$ob."##".$aa."##".$pa."##".$is."##".$to;	
			return $sale;		
		}//($acc=="editaE")
		
//VER, BAJA, ALTA EJEMPLAR		
		if($acc=="verE" OR $acc=="bajaE" OR $acc=="altaE"){
			$sale.= "<div class='ejemplar'>";
			$sale.= "<div class='renglon titulo'>".$ti.'</div>'; 
			$sale.= "<div class='renglon'><span class='etiqueta'>Autor: </span>".$au."</div>";
			$sale.= "<div class='renglon'><span class='etiqueta'>Inv.: </span>".$in;
			$sale.= " | <span class='etiqueta'>Editorial.: </span>".$ed;
			$sale.= " | <span class='etiqueta'>A&ntilde;o </span>".$aa;
			if($is!=""){$sale.= " | <span class='etiqueta'>Isbn </span>".$is; }
			$sale.= " | <span class='etiqueta'>P&aacute;ginas </span>".$pa."</div>";					
			if($ob!=""){$sale.= "<div class='renglon'><span class='etiqueta'>Observaciones: </span><br>".$ob."</div>"; }		
		}//($acc=="verE"....)
		
//VER EJEMPLAR		
		if($acc=="verE"){
			if(isset($re->fields['id_prestamo']) AND $re->fields['id_prestamo'] > 0 ){$sale.= "<div class='renglon'><span class='etiqueta'>PRESTADO: </span></div>"; }
			else{$sale.= "<div class='renglon'><span class='etiqueta'>Disponible: </span></div>";  }
		}
		
//PARA PRESTAR EJEMPLAR
		if($acc=="paraPrestar"){
			
			$aux = ""; $auxp="";
			$sale.= "<div class='row' id='".$in."'>";
			
			$sale.= "<div class='c10l'><div class='cen'>";
			$sale.= $in."</div></div>";
			
			$sale.= "<div class='c80l'><div class='izq'>";
			$sale.= $ti;
			if($au!=""){$aux = "<br><span class='etiqueta'>Autor: </span>".$au; }
			if($ed!=""){
				if($aux!=""){$aux.= " | "; }
				else{$aux="<br>"; }
				$aux.= "<span class='etiqueta'>Editorial: </span>".$ed;
			}
			if($to!=""){
				if($aux!=""){$aux.= " | "; }
				else{$aux="<br>"; }
				$aux.= "<span class='etiqueta'>Tomo: </span>".$to;
			}			
			if($aa!=""){
				if($aux!=""){$aux.= " | "; }
				else{$aux="<br>"; }
				$aux.= "<span class='etiqueta'>A&ntilde;o: </span>".$aa;
			}
			
			$sale.= $aux;
			
			if($idP>0){
				$prestado = "<br>Prestado  el: ".$fe;
				$prestado.= " a: $ap, $no ";
				$prestado.= "<br>Vence: ". AddWorkDays($fe, "5");			
			}else{$prestado=""; }//if($idP>0)
			$sale.= $prestado. "</div></div>"; 
			
			$sale.= '<div class="c10l"><div class="cen" id="enlace'.$in.'">';
			if($prestado==""){
			//	$sale.= "link prestar".$p; 
			//	$sale.= "<br>";
				$sale.= '<a onClick="eligeE(\''.$in.'\')">Elige</a>';
			}	//($prestado=="")
			
			$sale.= '</div></div>';
			$sale.= "</div>";
		}//($acc=="paraPrestar")
		
		
		if($acc=="bajaE"){$sale.= "<div class='renglon'>".$enlace."</div>"; }
		if($acc=="altaE"){$sale.= "<div class='renglon'><span class='etiqueta'>ALTA EXITOSA</span></div>"; }
		$sale.= "</div><hr>";
		$re->MoveNext();
	}//while
	
	
	return $sale;
	
}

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