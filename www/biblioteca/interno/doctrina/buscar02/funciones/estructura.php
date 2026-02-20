<?php
//$tipoSql=1 por: autor o titulo o tema_referencia
//$tipoSql=2 por todo: autor y titulo y tema_referencia. En biblioteca o Sala mismos campos
//$tipoSql=3 por: inventario o ubicación
//$sonDuplicados = "";

function ver($db,$rs,$cant,$bus,$D,$contador,$mostrar,$invant){
	//echo "<br>cant: ".$cant;
	//echo "<br>bus: ".$bus; exit;
	//echo "<br>D: ". $D[0];
	//echo "<br>contador: ".$contador;
	//echo "<br>mostrar: ".$mostrar;
	//echo "<br>invant: ".$invant; //exit;
	
	$ip = getRealIpAddr();
	$u=""; //unidad
	$familia=""; $primeros=""; $ultimos=""; //variables que contendrá los duplicados
	while(!$rs->EOF){
	//v_unidades
		$mfn=""; $inventario=""; $autor=""; $titulo=""; $editorial=""; $aaaa=""; $tomo=""; $revista=""; 
		$ubicacion=""; $tema=""; $repetido=""; $relaciona=""; $paginas=""; $observacion=""; $edicion="";				
	////
		if(isset($rs->fields['mfn'])){$mfn = $rs->fields['mfn']; } //return "mfn ".$mfn; exit;
		if(isset($rs->fields['inventario'])){$inventario = trim($rs->fields['inventario']); } //echo $inventario; exit;
		if(isset($rs->fields['autor'])){$autor = trim($rs->fields['autor']);  }
		if(isset($rs->fields['titulo'])){$titulo = trim($rs->fields['titulo']); }
		if(isset($rs->fields['editorial'])){$editorial = trim($rs->fields['editorial']); }				
		if(isset($rs->fields['aaaa'])){$aaaa = trim($rs->fields['aaaa']); }
		if(isset($rs->fields['tomo'])){$tomo = trim($rs->fields['tomo']); }
		if(isset($rs->fields['revista'])){$revista = trim($rs->fields['revista']); }
		if(isset($rs->fields['ubicacion'])){$ubicacion = trim($rs->fields['ubicacion']); }
		if(isset($rs->fields['tema_referencia'])){$tema = trim($rs->fields['tema_referencia']); }
		if(isset($rs->fields['repetido'])){$repetido = trim($rs->fields['repetido']); }	
		if(isset($rs->fields['relaciona_a'])){$relaciona = trim($rs->fields['relaciona_a']); }
		if(isset($rs->fields['paginas'])){$paginas = trim($rs->fields['paginas']); }
		if(isset($rs->fields['observacion'])){$observacion = trim($rs->fields['observacion']); }
		if(isset($rs->fields['edicion'])){$edicion = trim($rs->fields['edicion']); }				
	//unidades		
		$umfn=""; $uinventario=""; $uautor=""; $utitulo=""; $utema=""; $upagina=""; $urevista=""; 
		$utomo=""; $uobservacion=""; $uobservaciones="";
	////	
		if(isset($rs->fields['umfn'])){$umfn = $rs->fields['umfn']; } 
		if(isset($rs->fields['uinventario'])){$uinventario = $rs->fields['uinventario']; } 
		if(isset($rs->fields['uautor'])){$uautor = trim($rs->fields['uautor']); } 
		if(isset($rs->fields['utitulo'])){$utitulo = trim($rs->fields['utitulo']); }
		if(isset($rs->fields['utema'])){$utema = trim($rs->fields['utema']); }
		if(isset($rs->fields['upagina'])){$upagina = trim($rs->fields['upagina']); }			
		if(isset($rs->fields['urevista'])){$urevista = trim($rs->fields['urevista']); }			
		if(isset($rs->fields['utomo'])){$utomo = trim($rs->fields['utomo']); }			
		if(isset($rs->fields['observaciones'])){$uobservaciones=trim($rs->fields['observaciones']); }	
		if(isset($rs->fields['uobservaciones'])){$uobservaciones=trim($rs->fields['uobservaciones']); }	
		//echo "<hr>".$observaciones; exit;
		if(isset($rs->fields['uobservacion'])){$uobservacion=trim($rs->fields['uobservacion']); }	
	//prestamos
		$id_prestamo=""; $id_usuario=""; $fechap="";	
	////
		if(isset($rs->fields['id_prestamo'])){$id_prestamo = $rs->fields['id_prestamo']; } 
		if(isset($rs->fields['id_usuario'])){$id_usuario = $rs->fields['id_usuario']; } 
		if(isset($rs->fields['fechap'])){
			$fechap = $rs->fields['fechap']; 
			$fechap = date("d-m-Y",strtotime($fechap));
		} 	
	//usuarios
		$apellido=""; $nombre=""; $dom_lab="";		
	////
		if(isset($rs->fields['apellido'])){$apellido = $rs->fields['apellido']; } 
		if(isset($rs->fields['nombre'])){$nombre = $rs->fields['nombre']; }
		if(isset($rs->fields['dom_lab'])){$dom_lab = $rs->fields['dom_lab']; }		
				
		///////////////////////////////////////////////////
		//** BUSCAR DUPLICADOS					
		if($repetido == "" AND $relaciona >0){$familia = Hijos($db,$inventario,$relaciona,""); }		
		if(strtoupper($repetido)=="S" AND $relaciona>0){
			$primeros = Padres($db,$inv,$relaciona,"");	
			$ultimos  = Hijos($db,$inv,$relaciona,"");
			$familia.= $primeros.$ultimos;
		}	
		if(strtoupper($repetido)=="S" AND ($relaciona=="0" OR $relaciona=="")){
			$familia = Padres($db,$inv,$relaciona,"");			
		}	
		if($familia!=""){
			$familia = '<div class="dato"><label class="negrita subraya">Duplicados</label></div>'.$familia.'<div class="dato">&nbsp;</div>';
		}//echo $familia; exit;			  
	    //** FIN BUSCAR DUPLICADOS
		
		if($invant!=$inventario){//UNIDAD $invant: inventario anterior -> Nueva unidad
			if($bus!="porUbi" AND $bus!="porInv"){
				$contador = $contador + 1;
				$u.= '<div class="navega">Resultado: ';
				$u.= $contador;
				$u.= ' de '.$cant.'</div>'; 
			}//($bus!="porUbi" AND $bus!="porInv")
			$u.= '<div class="dato tipo">';
			if(intval($ubicacion)>0){
				$u.= 'LIBRO'; 
				$u.= linkSeleccionar($inventario,$titulo,$ubicacion,$autor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
				
			}else{
				$u.= 'REVISTA'; 
				$Revista = array();
				$Revista = array($inventario,$titulo,$ubicacion,$autor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
				//var_dump($Revista); exit;
			}//	(intval($ubicacion)>0)			
			$u.= '</div>';									
			$u.= '<div class="dato titppal">'.$titulo.'</div>';
			if($autor!=""){$u.= '<div class="dato"><label>Autor: </label>'.$autor.'</div>'; }			
			if($tema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$tema.'</div>'; }			
			if($uobservacion!="" OR $uobservaciones!=""){				
				$u.= '<div class="dato"><label>Observaci&oacute;n: </label>';
				if($uobservacion!=""){$u.= ''.$uobservacion; }
				if($uobservaciones!=""){$u.= ''.$uobservaciones; }					
				$u.='</div>';	
			}
			$u.= '<div class="dato renglon"><label>Inv.: </label><a href="#" onclick="';
			$u.= 'buscar(\'inventario\',\''.$inventario.'\',\'1936\',\'0\',\'0\')">'.$inventario.'</a>';
			if($aaaa=="" OR $aaaa=="0000"){$aaaa="-"; }
			$u.= ' | <label>A&ntilde;o: </label>'.$aaaa;
			$u.= ' | <label>Editorial: </label>'.$editorial;
			if($revista!=""){$u.= ' | <label>Revista: </label>'.$revista; }
			if($tomo!="" AND $tomo!="0"){$u.= ' | <label>Tomo : </label>'.$tomo; }
			if($edicion!="" AND $edicion!="0"){$u.= ' | <label>Edici&oacute;n: </label>'.$edicion; }
			if($paginas>0){$u.= ' | <label>P&aacute;gs.: </label>'.$paginas; }
			$u.= ' | <label>Ubica.: </label>';
			if($ubicacion>0){
				$u.= '<a href="#" onclick="buscar(\'ubicacion\',\''.$ubicacion.'\',\'1936\',\'0\',\'0\')">'.$ubicacion.'</a>'; 
			}else{$u.= '<span class="negrita">Sala de Lectura</span>'; }
			$u.='</div>';
			$u.= '<div class="dato">&nbsp;</div>';
			if($familia!=""){$u.= $familia; } //Duplicados			
		}//($invant!=$inventario)
		$u.= "<br>invant: ".$invant." - inventario: ".$inventario;
		if($invant==$inventario){
			if($bus=="porUbi" AND $bus=="porInv"){
				$u.= '<div class="dato negrita">* '.$titulo.'</div>';
				if($uautor!=""){$u.= '<div class="dato"><label>Autor: </label>'.$uautor.'</div>'; }
				if($utema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$utema.'</div>'; }
				if($uobservaciones!=""){$u.= '<div class="dato"><label>Observ.: </label>'.$uobservaciones.'</div>'; }
				if($upagina!=""){$u.='<div class="dato"><label>P&aacute;g.: </label>'.$upagina.'</div>';		}
			}//($bus=="porUbi" AND $bus=="porInv")
		}//($invant==$inventario)
		
		
		$invant = $inventario;
		$rs->MoveNext();	

	}//while
echo $u; exit;
}


function Padres($db,$inv,$rela,$padres){
	$sq = "SELECT inventario, repetido, relaciona_a, aaaa, ubicacion ";
	$sq.= "FROM v_unidades WHERE relaciona_a LIKE '".$inv."' "; //echo $sq."<br>"; //exit;
	$re = $db->Execute($sq) or die("Error in query: $sq " . $db->ErrorMsg());
	$ca = $re->RecordCount(); //echo $ca; exit;
	if($ca>0){
		$invp = $re->fields['inventario'];
		$relp = $re->fields['relaciona_a'];
		$repp = strtoupper($re->fields['repetido']);
		$aaap = $re->fields['aaaa'];
		$ubip = $re->fields['ubicacion'];
		$padres.= '<div class="dato"><label>Inv. </label>';
		//$padres.= '<a onclick="limpiar(); buscar('$invp','18535','1936','0','0')" href="#">18535</a> | <label>Año: </label>2012 | <label>Ubica. </label><a onclick="limpiar(); buscar('ubicacion','8889','1936','0','0')" href="#">8889</a></div>
		$padres.= $invp." | <label>A&ntilde;o. </label>".$aaap." | <label>Ubica. </label>".$ubip."</div>";		
		if(strtoupper($repp)=="S"){$padres = Padres($db,$invp,$relp,$padres); }	
	}
	return $padres;	
}

function Hijos($db,$inv,$rela,$hijos){
	$sq = "SELECT inventario, repetido, relaciona_a, aaaa, ubicacion ";
	$sq.= "FROM v_unidades WHERE inventario LIKE '".$rela."' "; //echo $sq; exit;
	$re = $db->Execute($sq) or die("Error in query: $sq " . $db->ErrorMsg());
	$ca = $re->RecordCount(); //echo $ca; exit;
	if($ca>0){
		$invh = $re->fields['inventario'];
		$relh = $re->fields['relaciona_a'];
		$reph = strtoupper($re->fields['repetido']);
		$aaah = $re->fields['aaaa'];
		$ubih = $re->fields['ubicacion'];
		$hijos.= '<div class="dato"><label>Inv. </label>';
		$hijos.= $invh." | <label>A&ntilde;o. </label>".$aaah." | <label>Ubica. </label>".$ubih."</div>";		
		if(strtoupper($reph)=="S"){$hijos = Hijos($db,$invh,$relh,$hijos); }	
	}
	return $hijos;
}




?>