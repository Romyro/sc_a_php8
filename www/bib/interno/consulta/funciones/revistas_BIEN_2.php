<?php error_reporting(E_ALL);
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
// include('ip.php');
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
//
// r: revistas
// rt: revistas y tomos
// m: mensual
// li: listado, generalmente Rubinzal
// te: tema_referencia
// mr: mensual - revistas
// ai: año - inventario
// jat: Jurisprudencia Argentina tomos
// rmq: revista quincenal, dos por mes
//	   

if($funcion=="sonEditoriales"){	
	
	$sale = '<option value="0">Seleccionar</option>';
	
	if($accion == "listaRev"){ // Listar Editoriales de Revistas
		
		$sql = "SELECT DISTINCT(editorial) FROM uni_revistas ";
		$sql.= "WHERE uni_revistas.vigente NOT LIKE 'N' 
				ORDER BY editorial ASC ";
		
		//echo 'Function: sonEditoriales<br>'.$sql.'<hr>';
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
		$can = $res->RecordCount(); 
		
		if($can > 0){
			
			while(!$res->EOF){
				$e = "";
				if(isset($res->fields['editorial'])){$e = trim($res->fields['editorial']); } 
				$e2 = sinAcentos($e);
				$sale.= '<option value="'.$e2.'">'.$e.'</option>';
				$res->MoveNext();				
			} // while			
			
		}// $can > 0
		
	} // $accion == "listaRev"
	
	echo utf8_encode($sale);

}


if($funcion=="sonRevistas"){
	// $editorial, $idr, $accion
	
	$sale = "";
			
	if($accion=="listar"){
				
		$sql = "SELECT uni_revistas.id_revista, uni_revistas.nombre FROM uni_revistas 
				WHERE uni_revistas.vigente NOT LIKE 'N' 
				AND uni_revistas.editorial LIKE '".$editorial."' 
				ORDER BY uni_revistas.nombre ASC ";
		
		//echo 'Function: sonRevistas<br>'.$sql."<hr>"; //exit;
				
				
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
		$can = $res->RecordCount(); 
		
		if($can > 0){
			$sale.= '<select name="sRevista" id="sRevista" onchange="esEleccion()">';
			if($can > 1){$sale.= '<option value="0">Revistas</option>'; }
			
			while(!$res->EOF){
				$idR = $nombre = $foto = $mas = "";
				if(isset($res->fields['id_revista'])){$idR = trim($res->fields['id_revista']); } 
				if(isset($res->fields['nombre'])){$nombre = trim($res->fields['nombre']); }
				
				$sale.= '<option value="'.$idR.'">'.$nombre.'</option>';
				
				$res->MoveNext();				
			} // while	
			//if($can > 1){$sale.= '<option value="all">Todas</option>'; }
			
			$sale.= '</select>';
		}// $can > 0				
		
	} // $accion=="listar"
	echo utf8_encode($sale);
	
}
         
    
if($funcion=="verTodo"){
	// $editorial, $idR, $metodo, $accion
	// echo '<br><b>Function: verTodo</b><br>';
	// echo 'Parametros<br>editorial: '.$editorial.'<br>idR: '.$idR.'<br>metodo: '.$metodo.'<br>accion: '.$accion.'<br>';
	$sale = "";
	$derecha = $izquierda = "";
	
	if($metodo == ""){$metodo = "ASC"; }
	
	
	$sql = "SELECT * FROM uni_revistas ";
	$sql.= "WHERE uni_revistas.vigente NOT LIKE 'N' ";

	if($editorial != ""){
		$sql.= "AND uni_revistas.editorial LIKE '".$editorial."' ";
		if($idR != "" AND $idR > 0 ){$sql.= "AND uni_revistas.id_revista LIKE '".$idR."' "; }
	}
	
	//echo '<br>'.$sql.' <br>&nbsp;&nbsp;<hr>'; //exit;
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); 
	
	if($can == 1){
		$idR = $editorial = $nombre = "";
		$frev = $ftom = $orden = $colum = ""; // $frev = formato revista, $ftom = formato tomo
		$foto = $mas = "";
		if(isset($res->fields['id_revista'])){$idR = $res->fields['id_revista']; } 
		if(isset($res->fields['editorial'])){$editorial = $res->fields['editorial']; } 
		if(isset($res->fields['nombre'])){$nombre = $res->fields['nombre']; } 
		if(isset($res->fields['frev'])){$frev = $res->fields['frev']; } 			
		if(isset($res->fields['ftom'])){$ftom = $res->fields['ftom']; } 			
		if(isset($res->fields['orden'])){$orden = $res->fields['orden']; } 
		if(isset($res->fields['colum'])){$colum = $res->fields['colum']; } 
		if(isset($res->fields['foto'])){$foto = trim($res->fields['foto']); }
		if(isset($res->fields['mas'])){$mas = trim($res->fields['mas']); }
		//if(isset($res->fields['coleccion'])){$coleccion = $res->fields['coleccion']; } 
		
		
		
		
		switch($orden){
		case "jat":
				$derecha = '<div class="editorial">Colección editada por las editoriales:<br>';
				$derecha.= '<b>Jurisprudencia Argentina, Lexis Nexis y Abeledo Perrot</b></div>'; 
			break;
			case "aai":
				$derecha = '<div class="editorial">Colección editada por las editoriales:<br>';
				$derecha.= '<b>Universitas y El Derecho</b></div>'; 
			break;
			case "cai":
				$derecha = '<div class="editorial">Colección editada por las editoriales:<br>';
				$derecha.= '<b>Universitas y El Derecho</b></div>'; 
			break;
			default: $derecha = '<div class="editorial">'.$editorial.'</div>'; break;		
		} // switch
	
		
		$sale = '<div class="row">';
		
		$sale.= '<div class="c20 cen">';
		$sale.= '<div class="coleccion">'.$derecha.'</div>';
		$sale.= '</div>';
		$sale.= '<div class="c80 izq">';
		$sale.= '<div class="editorial">'.$nombre.'</div>';
		$sale.= '</div>';
		
		$sale.= '</div>';
		$sale.= '<div class="row">';
		
		$sale.= '<div class="c20 cen">';
		if($foto!=""){$sale.= '<img src="images/'.$foto.'" width="80%" />'; }
		$sale.= '</div>';
		$sale.= '<div class="c80 izq">';
		if($mas!=""){$sale.= ''.$mas.''; }
		$sale.= '</div>';
		
		$sale.= '</div>';
		
		$sale.= esCardex($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$metodo);
	}
	
	echo utf8_encode($sale); 
	
}





function esCardex($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$metodo){
	
	echo '<br><b>Function: esCardex</b>';
	echo '<br>Parametros: db<br>idR: '.$idR.'<br>editorial: '.$editorial.'<br>nombre: '.$nombre.'<br>frev: '.$frev;
	echo '<br>ftom: '.$ftom.'<br>orden: '.$orden.'<br>colum: '.$colum.'<br>metodo: '.$metodo.'<br>';
	
	$resulta = "";
	
	if($orden=="rt"){ // revistas y tomos
		$sql2 = "SELECT * FROM (
						  SELECT ve.aaaa, COUNT(ve.revista) AS c_rev, 
						  GROUP_CONCAT( 
							  CONCAT_WS('_', ve.inventario, ve.revista) 
							  ORDER BY CAST(ve.revista AS INTEGER) ASC
							  SEPARATOR '|' ) AS inv_rev,
						  '' AS c_tom,'' AS inv_tom						  					  
						  FROM v_ejemplares AS ve 
						  WHERE ve.idR LIKE '".$idR."' ";
				 $sql2.= "AND ve.revista NOT LIKE ''
						  GROUP BY(ve.aaaa) 
					  
						  UNION
					  
						  SELECT ver.aaaa, '','', COUNT(ver.tomo) AS c_tom, 
						  GROUP_CONCAT( 
							  CONCAT_WS('_', ver.inventario, ver.tomo) 
							  ORDER BY ver.tomo ASC
							  SEPARATOR '|' ) AS inv_tom					  
						  FROM v_ejemplares AS ver 
						  WHERE ver.idR LIKE '".$idR."' ";
				 $sql2.= "AND ver.tomo NOT LIKE ''
						  GROUP BY(ver.aaaa) ";
		 $sql2.= ") AS consulta 				
			      ORDER BY aaaa ".$metodo." ";
	
	} // $orden=="rt" revistas y tomos
	
	
	if($orden == "rmq"){	
		$sql2 = "SELECT u.aaaa, 
				 GROUP_CONCAT( 
				    CONCAT_WS('_',inventario, revista, mm) ORDER BY CAST(revista AS INTEGER) ASC SEPARATOR '|' 
				 ) AS inv_rev_mm
				 FROM unidades AS u 
				 WHERE u.idR LIKE '".$idR."' 
				 GROUP BY u.aaaa
				 ORDER BY aaaa ".$metodo." ";				
	} // $orden == "rmq"
	
	
	
	
	if($orden == "r" OR $orden == "m" OR $orden == "mr"){		
		  $sql2 = "SELECT ve.aaaa, 
		  		   COUNT(ve.revista) AS c_rev, 
				   GROUP_CONCAT( 
		  				CONCAT_WS('_', ve.inventario, ve.revista) 
		  				ORDER BY CAST(ve.revista AS INTEGER) ASC  
		  				SEPARATOR '|' ) AS inv_rev,
		  		   '' AS c_tom,'' AS inv_tom 
				   FROM v_ejemplares AS ve 
				   WHERE ve.idR LIKE '".$idR."' ";
				   $sql2.= "AND ve.revista NOT LIKE '' 
				   GROUP BY(ve.aaaa) 
				   ORDER BY aaaa ".$metodo." ";				
	} // $orden=="r" solo revistas
	
	
	if($orden == "mmr"){
		$sql2 = "SELECT u.aaaa, u.idR, COUNT(u.inventario) AS c, 
				 GROUP_CONCAT( 
				    CONCAT_WS('_',inventario, revista, mm) ORDER BY CAST(revista AS INTEGER) ASC SEPARATOR '|' 
				 ) AS inv_rev_mm
				 FROM unidades AS u 
				 WHERE u.idR LIKE '".$idR."' 
				 GROUP BY u.aaaa
				 ORDER BY aaaa ".$metodo." ";	
	}
	
	
	
	
	if($orden=="t"){				
		  $sql2 = "SELECT ver.aaaa, '','', 
		 		   COUNT(ver.tomo) AS c_tom, 
		  		   GROUP_CONCAT( 
		  				CONCAT_WS('_', ver.inventario, ver.tomo) 
		  				ORDER BY ver.tomo ASC
		  				SEPARATOR '|' ) AS inv_tom		  
		 		   FROM v_ejemplares AS ver 
		  		   WHERE ver.idR LIKE '".$idR."' ";				
		  $sql2.= "AND ver.tomo NOT LIKE ''
		  		   GROUP BY(ver.aaaa) 
				   ORDER BY aaaa ".$metodo." ";					   		
	} // $orden=="t" solo tomos
	
	
	if($orden == "lir" OR $orden == "lit"){ // listado BIEN
		  $sql2 = "SELECT ve.inventario, ve.titulo, ve.aaaa, ve.idR, ";
		  if($orden == "lir"){$sql2.= "ve.revista "; }
		  else{
			  if($orden == "lit"){$sql2.= "ve.tomo "; }
		  }
		  $sql2.= "FROM v_ejemplares AS ve WHERE idR LIKE '".$idR."' ";
		  //$sql2.= "ORDER BY ve.aaaa ".$metodo." ";
		  if($orden == "lir"){$sql2.= "ORDER BY ve.aaaa ".$metodo.", ve.revista ASC "; }
		  else{
			  if($orden == "lit"){$sql2.= "ORDER BY CAST(ve.tomo AS INT) ASC "; }
		  }
	}
	
	
	if($orden == "te"){
		$sql2 = "SELECT ve.inventario, ve.titulo, ve.aaaa, ve.revista, ve.idR, ve.tema_referencia AS tema
			     FROM v_ejemplares AS ve WHERE idR LIKE '".$idR."' ";
		$sql2.= "ORDER BY ve.aaaa ".$metodo." "; 
	}
		
	
	if($orden == "ai"){ // año, inventario
		$sql2 = "SELECT ve.inventario, ve.aaaa, ve.titulo
			     FROM v_ejemplares AS ve WHERE idR LIKE '".$idR."' ";
		$sql2.= "ORDER BY ve.aaaa ".$metodo." "; 
	}	
	
	
	if($orden == "jat"){ // jurisprudencia argentina, repartida en tres editoriales por año tomo
		$sql2 = "SELECT ve.inventario, ve.editorial, ve.aaaa, 
				 GROUP_CONCAT(
				 	CONCAT_WS('_', ve.inventario, ve.tomo) ORDER BY ve.tomo ASC SEPARATOR '|' 
				 ) AS inv_tom		
				 FROM v_ejemplares AS ve 
				 WHERE ve.idR IN (
				 	SELECT id_revista FROM uni_revistas WHERE orden LIKE 'jat' 
				)
				GROUP BY ve.aaaa
				ORDER BY ve.aaaa ".$metodo." "; 
		 
	} // $orden == "jat"
	
	
	if($orden == "aai"){ // El Derecho Administrativo, repartido entre las editoriales "Universitas" y "El Derecho"
		$sql2 = "SELECT ve.inventario, ve.editorial, ve.aaaa
				 FROM v_ejemplares AS ve
				 WHERE ve.idR IN(
				 	SELECT id_revista FROM uni_revistas WHERE orden LIKE 'aai' 
				 )				
				ORDER BY ve.aaaa ".$metodo." "; 
	
	} // $orden == "aai"
	
	
	if($orden == "cai"){ // El Derecho Constitucional, repartido entre las editoriales "Universitas" y "El Derecho"
		$sql2 = "SELECT ve.inventario, ve.editorial, ve.aaaa
				 FROM v_ejemplares AS ve
				 WHERE ve.idR IN(
				 	SELECT id_revista FROM uni_revistas WHERE orden LIKE 'cai' 
				 )				
				ORDER BY ve.aaaa ".$metodo." "; 
	
	} // $orden == "cai"

// ***************************************************************************
	if($orden == "r" AND $idR == 10){
		$orden = "especial"; 
		$colum = 11;
	}
// ***************************************************************************
		
	echo '<br>'.$sql2.'  <br>&nbsp;&nbsp;<hr>'; //exit;
	
	$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg()); 
	$can2 = $res2->RecordCount(); 
	if($can2 > 0 ){
		$resulta = armarCardex($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$res2,$metodo);
	}
	return $resulta;

}

function armarCardex_01($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$re,$metodo){

	$cardex.= '<table id="porAa">';
		$cardex.= encabezadoTabla($editorial,$idR,$orden,$colum);
		$cardex.= contenidoTabla($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$re,$metodo);
	$cardex.= '</table>';
	
	echo $cardex; exit;
}



function encabezadoTabla($editorial,$idR,$orden,$colum){
	$E = array();
	
	switch($orden){
		case "r": array_push($E,"Revista"); break;
		case "t": array_push($E,"Tomo"); break;
		case "rt": array_push($E,"Revista","Tomo"); break;
		case "especial": array_push($E,"Revista"); break;
		//case "mc": mensual correlativo de numero 1 a 12
	}
	
	$e = ""; // encabezado
	$e = '<tr>';
		$e.= '<th class="aaa">';
			$e.= '<i class="fas fa-caret-square-up" onclick="verTodo(\''.$editorial.'\',\''.$idR.'\',\'ASC\',\'\')"></i>';
			$e.= '&nbsp;Año&nbsp;';
			$e.= '<i class="fas fa-caret-square-down" onclick="verTodo(\''.$editorial.'\',\''.$idR.'\',\'DESC\',\'\')"></i>';
		$e.= '</th>';
	
	
	for($i=0; $i<$colum; $i++){$e.= '<th>&nbsp;</th>'; } // for
	$e.= '</tr>';
	return $e;	
			
}


function contenidoTabla($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$re,$metodo){
	
	
	
	
	
	$ta = ""; 	
	$k = 0; //cantidad de filas 
	while(!$re->EOF){
		
		$k++;
			
		$inv = $tit = $aaa = $tom = $rev = $tem = $editorial = "";
			
		if(isset($re->fields['inventario'])){$inv = trim($re->fields['inventario']); } 
		if(isset($re->fields['titulo'])){$tit = trim($re->fields['titulo']); }  
		if(isset($re->fields['aaaa'])){$aaa = trim($re->fields['aaaa']); }  
		if(isset($re->fields['tomo'])){$tom = trim($re->fields['tomo']); }  
		if(isset($re->fields['revista'])){$rev = trim($re->fields['revista']); }  
		if(isset($re->fields['tema'])){$tem = trim($re->fields['tema']); } 
		if(isset($re->fields['editorial'])){$edi = trim($re->fields['editorial']); }  
			
		$c_rev = $c_tom = "";
		$inv_rev = $inv_tom = "";	
		/*$inv_rev_mm = "";
		*/	
		
		if(isset($re->fields['c_rev'])){$c_rev = trim($re->fields['c_rev']); } 
		if(isset($re->fields['c_tom'])){$c_tom = trim($re->fields['c_tom']); }
		if(isset($re->fields['inv_rev'])){$inv_rev = trim($re->fields['inv_rev']); }
		if(isset($re->fields['inv_tom'])){$inv_tom = trim($re->fields['inv_tom']); }
		/*if(isset($re->fields['inv_rev_mm'])){$inv_rev_mm = trim($re->fields['inv_rev_mm']); }
		*/
		
		$D = array(); // dato
		$T = array();
		
		$ta.= '<tr>';
		$ta.= '<td class="cen">'.$aaa.'</td>';
		
		if($orden=="r"){		
			if($inv_rev != ""){
				$pos = strpos($inv_rev, "|"); 		
				if($pos !== false){$D = explode("|", $inv_rev); }			
				else{$D = array($inv_rev); }	
				
				
				if(count($D) < $colum){
					$diferencia = $colum - count($D);
					
					for($i=0; $i < $diferencia; $i++){
						if($metodo == "ASC"){
							if($k==1){array_unshift($D, ""); }
							else{array_push($D, ""); }
						}else{
							if($k==1){array_push($D, ""); }
							else{array_unshift($D, "");}
						}
					} // for
					
					
						
				} // count($D) < $colum
			
				for($i=0; $i < $colum; $i++){
					if($D[$i] == ""){$ta.= '<td>&nbsp;</td>'; }
					else{
						$pos = strpos($D[$i], "_"); 
						if($pos !== false){
							$IR = explode("_", $D[$i]); 
							$enlaceR = '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> ';
							$ta.=  '<td>'.$enlaceR.'</td>';
						}else{$ta.= '<td>&nbsp;</td>'; }				
					} // $D[$i] == ""
				} // for
				
			} // $inv_rev != ""
		} // $orden=="r"
		
		
		
		if($orden=="especial"){		
			if($inv_rev != ""){
				$pos = strpos($inv_rev, "|"); 		
				if($pos !== false){$D = explode("|", $inv_rev); }			
				else{$D = array($inv_rev); }	
				
				
				if(count($D) < $colum){
					$diferencia = $colum - count($D);
					
					for($i=0; $i < $diferencia; $i++){
						if($metodo == "ASC"){
							if($k==1){array_unshift($D, ""); }
							else{array_push($D, ""); }
						}else{
							if($k==1){array_push($D, ""); }
							else{array_unshift($D, "");}
						}
					} // for						
				} // count($D) < $colum
			
				for($i=0; $i < $colum; $i++){
					if($D[$i] == ""){$ta.= '<td>&nbsp;</td>'; }
					else{
						$pos = strpos($D[$i], "_"); 
						if($pos !== false){
							$IR = explode("_", $D[$i]); 
							
							
							
							$enlaceR = '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> ';
							$ta.=  '<td>'.$enlaceR.'</td>';
						}else{$ta.= '<td>&nbsp;</td>'; }				
					} // $D[$i] == ""
				} // for
				
			} // $inv_rev != ""			
		} // $orden=="especial"
		
		
		
		
		$ta.= '</tr>';
		
		
		$re->MoveNext();
		
	} // while
	
	return $ta;	

}


function armarCardex($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$re,$metodo){
	
	$Me = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
	$cardex = "";
	/*
	switch($orden){
		case "jat":
			$cardex = '<div class="editorial">Colección editada por las editoriales:<br>';
			$cardex.= '<b>Jurisprudencia Argentina, Lexis Nexis y Abeledo Perrot</b></div>'; 
		break;
		case "aai":
			$cardex = '<div class="editorial">Colección editada por las editoriales:<br>';
			$cardex.= '<b>Universitas y El Derecho</b></div>'; 
		break;
		case "cai":
			$cardex = '<div class="editorial">Colección editada por las editoriales:<br>';
			$cardex.= '<b>Universitas y El Derecho</b></div>'; 
		break;
		default: $cardex = '<div class="editorial">Editorial: '.$editorial.'</div>'; break;
		
	} // switch
			*/
			
			
	$D = array(); // dato	
	$IR = array(); // inventario_revista
	
//	$cardex.= '<div class="coleccion">'.$nombre.'</div>';
	
	$cardex.= '<table id="porAa">';
		$cardex.= '<tr>';
			$cardex.= '<th class="aaa">';
				$cardex.= '<i class="fas fa-caret-square-up" onclick="verTodo(\''.$editorial.'\',\''.$idR.'\',\'ASC\',\'\')"></i>';
				$cardex.= '&nbsp;Año&nbsp;';
				$cardex.= '<i class="fas fa-caret-square-down" onclick="verTodo(\''.$editorial.'\',\''.$idR.'\',\'DESC\',\'\')"></i>';
			$cardex.= '</th>';
		
		if($orden=="rt"){
			$cardex.= '<th>Revista</th>';
			$cardex.= '<th>Tomo</th>';	
		}
				
		if($orden=="r"){$cardex.= '<th>Revista</th>'; }
		
		if($orden=="t"){$cardex.= '<th>Tomo</th>'; }
		
		if($orden=="rmq"){
			$cardex.= '<th colspan="2" class="cen">Ene</th><th colspan="2" class="cen">Feb</th><th colspan="2" class="cen">Mar</th><th colspan="2" class="cen">Abr</th><th colspan="2" class="cen">May</th><th colspan="2" class="cen">Jun</th>'; 
			$cardex.= '<th colspan="2" class="cen">Jul</th><th colspan="2" class="cen">Ago</th><th colspan="2" class="cen">Sep</th><th colspan="2" class="cen">Oct</th><th colspan="2" class="cen">Nov</th><th colspan="2" class="cen">Dic</th>'; 
		}
		
		
		if($orden=="m"){
			$cardex.= '<th class="cen">Feb</th><th class="cen">Mar</th><th class="cen">Abr</th><th class="cen">May</th><th class="cen">Jun</th>'; 
			$cardex.= '<th class="cen">Jul</th><th class="cen">Ago</th><th class="cen">Sep</th><th class="cen">Oct</th><th class="cen">Nov</th><th class="cen">Dic</th>'; 
		}
		
		if($orden=="mmr"){
			$cardex.= '<th class="cen">Ene</th><th class="cen">Feb</th><th class="cen">Mar</th><th class="cen">Abr</th><th class="cen">May</th><th class="cen">Jun</th>'; 
			$cardex.= '<th class="cen">Jul</th><th class="cen">Ago</th><th class="cen">Sep</th><th class="cen">Oct</th><th class="cen">Nov</th><th class="cen">Dic</th>'; 
		}
		
		
		
		
		
		if($orden=="mr"){			
			for($i=0; $i<$colum; $i++){$cardex.= '<th class="cen">'.($i + 1).'</th>'; }			
		}
		
		
		if($orden=="especial"){
			for($i=0; $i<$colum; $i++){$cardex.= '<th class="cen">'.($i + 1).'</th>'; }
		}
		
		
		if($orden == "lir"){
			$cardex.= '<th class="cen">Rev.</th>';
			$cardex.= '<th>&nbsp;</th>';
		}
		
		
		if($orden == "lit"){
			$cardex.= '<th class="cen">Tomo</th>';
			$cardex.= '<th>&nbsp;</th>';
		}
		
		if($orden == "te"){$cardex.= '<th>&nbsp;</th>'; }
		
		if($orden == "ai"){$cardex.= '<th>&nbsp;</th>'; }
		
		if($orden=="jat"){
			$edi_antes = "";
			$cardex.= '<th>Tomo</th>'; 
		}
		
		if($orden == "cai"){
			for($i=0; $i<$colum; $i++){$cardex.= '<th class="cen">'.($i + 1).'</th>'; }
		}
		
		$cardex.= '</tr>';
		
		
		//echo $cardex; exit;
	
	
		while(!$re->EOF){
			
			$inv = $tit = $aaa = $tom = $rev = $tem = $editorial = "";
			
			if(isset($re->fields['inventario'])){$inv = trim($re->fields['inventario']); } 
			if(isset($re->fields['titulo'])){$tit = trim($re->fields['titulo']); }  
			if(isset($re->fields['aaaa'])){$aaa = trim($re->fields['aaaa']); }  
			if(isset($re->fields['tomo'])){$tom = trim($re->fields['tomo']); }  
			if(isset($re->fields['revista'])){$rev = trim($re->fields['revista']); }  
			if(isset($re->fields['tema'])){$tem = trim($re->fields['tema']); } 
			if(isset($re->fields['editorial'])){$edi = trim($re->fields['editorial']); }  
			
			$c_rev = $c_tom = "";
			$inv_rev = $inv_tom = "";	
			$inv_rev_mm = "";
			
			if(isset($re->fields['c_rev'])){$c_rev = trim($re->fields['c_rev']); } 
			if(isset($re->fields['c_tom'])){$c_tom = trim($re->fields['c_tom']); }
			if(isset($re->fields['inv_rev'])){$inv_rev = trim($re->fields['inv_rev']); }
			if(isset($re->fields['inv_tom'])){$inv_tom = trim($re->fields['inv_tom']); }
			if(isset($re->fields['inv_rev_mm'])){$inv_rev_mm = trim($re->fields['inv_rev_mm']); }
			
			
			if($orden=='jat'){
				if($edi_antes != $edi){
					$cardex.= '<tr><td class="cen">'.$aaa.'</td><td> <b>Editorial: '.$edi.'</b></td></tr>';
				}
				$edi_antes = $edi;
			}
			
			$cardex.= '<tr>';
			    $cardex.= '<td class="cen">'.$aaa.'</td>';

			
			// $orden=="rmq"			
				
			if($orden=="rmq"){
					
				$Aux = array();
				for($i=0;$i<$colum;$i++){array_push($Aux,"<td>&nbsp;</td>"); } // print_r($Aux);
				
				$D = array(); // dato	
				
				$pos = strpos($inv_rev_mm, "|"); 	//echo $pos; exit;	
				if($pos !== false){$D = explode("|", $inv_rev_mm); }												
				else{$D = array($inv_rev_mm); }		//print_r($D);						
				
				for($i=0; $i< count($D); $i++){
					$Irm = explode("_",$D[$i]);
						
					$enlace = '<td class="cen"><a href="#" title="Inv. '.$Irm[0].'" onclick="verTema(\''.$Irm[0].'\')">'.$Irm[1].'</a></td>';
					
					$par = "";
					if ($Irm[1]%2==0){$par="si"; }
					else{$par="no"; }
					
											
					switch($Irm[2]){
							case "1": 
								if($par=="no"){$Aux[0] = $enlace; }
								else{$Aux[1] = $enlace; }
							break;
							case "2":  
								if($par=="no"){$Aux[2] = $enlace; }
								else{$Aux[3] = $enlace; }							
							break;
							case "3": 
								if($par=="no"){$Aux[4] = $enlace; }
								else{$Aux[5] = $enlace; }
							break;
							case "4": 							
								if($par=="no"){$Aux[6] = $enlace; }
								else{$Aux[7] = $enlace; }
							break;
							case "5": 							
								if($par=="no"){$Aux[8] = $enlace; }
								else{$Aux[9] = $enlace; }
							break;
							case "6": 							
								if($par=="no"){$Aux[10] = $enlace; }
								else{$Aux[11] = $enlace; }
							break;
							case "7": 							
								if($par=="no"){$Aux[12] = $enlace; }
								else{$Aux[13] = $enlace; }
							break;
							case "8": 							
								if($par=="no"){$Aux[14] = $enlace; }
								else{$Aux[15] = $enlace; }
							break;
							case "9": 							
								if($par=="no"){$Aux[16] = $enlace; }
								else{$Aux[17] = $enlace; }
							break;
							case "10":  							
								if($par=="no"){$Aux[18] = $enlace; }
								else{$Aux[19] = $enlace; }
							break;
							case "11":  							
								if($par=="no"){$Aux[20] = $enlace; }
								else{$Aux[21] = $enlace; }
							break;
						    case "12":  							
								if($par=="no"){$Aux[22] = $enlace; }
								else{$Aux[23] = $enlace; }
							break;
					} // switch;
						
				} // for	
						
				for($i=0; $i<$colum; $i++){$cardex.= $Aux[$i]; }
			} // $orden=="rmq"
				
			
			
			
			
			
				if($orden=="rt" OR $orden=="r" OR $orden=="t"){					
					
					if($c_rev != ""){
						$pos = strpos($inv_rev, "|"); 		
						if($pos !== false){$D = explode("|", $inv_rev); }			
						else{$D = array($inv_rev); }	
					} // $c_rev != ""
					
					if($c_tom != ""){
						$pos = strpos($inv_tom, "|"); 		
						if($pos !== false){$D = explode("|", $inv_tom); }			
						else{$D = array($inv_tom); }	
					} // $c_tom != ""					
					
					$enlaceR = $enlaceT = ""; // enlace Revista, enlace Tomos
					
					for($i=0; $i < count($D); $i++){									
						$IR = explode("_",$D[$i]);
						if($IR[1]=="NE"){$IR[1]= "Núm. Extraordinario"; }
						if($c_rev != ""){
							$enlaceR.= '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> '; 
						}
						if($c_tom != ""){
							$enlaceT.= '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> '; 
						}
					} // for
					
					if($orden=="rt"){$cardex.= '<td>'.$enlaceR.'</td><td>'.$enlaceT.'</td>'; }
					if($orden=="r"){$cardex.= '<td>'.$enlaceR.'</td>'; }
					if($orden=="t"){$cardex.= '<td>'.$enlaceT.'</td>'; }
					
				} // $orden=="rt" OR $orden=="r" OR $orden=="t"
							
///			
				if($orden=="m"){ // mensual
					
					$febr = $marz = $abri = $mayo = $juni = $juli = $agos = $sept = $octu = $novi = $dici = '<td class="cen">&nbsp;</td>';
					
					$D = array(); // dato
					
					if($c_rev > 0){
						$pos = strpos($inv_rev, "|"); 	//echo $pos; exit;	
						if($pos !== false){$D = explode("|", $inv_rev); }												
					    else{$D = array($inv_rev); }					
					}else{					
						if($c_tom > 0){
							$pos = strpos($inv_tom, "|"); 	//echo $pos; exit;	
							if($pos !== false){$D = explode("|", $inv_tom); }					
							else{$D = array($inv_tom); }					
						  }
					}	
					
					for($i=0; $i< count($D); $i++){
						
						$IM = explode("_",$D[$i]);
						$iv = $IM[0]; // inventario
						$mes = strtolower($IM[1]);
						$mm = substr($mes, 0, 3);
						
						switch($mm){
							case "feb": 
						   		$febr = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "mar": 
						   		$marz = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "abr": 
						   		$abri = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "may": 
						   		$mayo = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "jun": 
						   		$juni = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "jul": 
						   		$juli = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "ago": 
						   		$agos = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "sep": 
						   		$sept = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>';break;
							case "set": 
						   		$sept = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "oct": 
						   		$octu = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
							case "nov": 
						   		$novi = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break; 
							case "dic": 
						   		$dici = '<td class="cen"><a href="#" title="Inv. '.$IM[0].'" onclick="verTema(\''.$IM[0].'\')">'.$IM[0].'</a></td>'; break;
						} // switch;
												
					} // for
					
					$cardex.= $febr.$marz.$abri.$mayo.$juni.$juli.$agos.$sept.$octu.$novi.$dici;
					
				} // $orden=="m"
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////				

// $orden=="mmr"			
				
				if($orden=="mmr"){
					
					$Aux = array();
					for($i=0;$i<$colum;$i++){
						array_push($Aux,"<td>&nbsp;</td>");
					} // for
					
					$D = array(); // dato					
					
					$pos = strpos($inv_rev_mm, "|"); 	//echo $pos; exit;	
					if($pos !== false){$D = explode("|", $inv_rev_mm); }												
					else{$D = array($inv_rev_mm); }					
					//print_r($D);	//exit;	
										
					for($i=0; $i< count($D); $i++){
						$Irm = explode("_",$D[$i]);
						//$iv = $Irm[0]; // inventario
						//$re = $Irm[1]; // revista
						//$mm = $Irm[2];
						
						$enlace = '<td class="cen"><a href="#" title="Inv. '.$Irm[0].'" onclick="verTema(\''.$Irm[0].'\')">'.$Irm[1].'</a></td>';
											
						switch($Irm[2]){
							case "1": $Aux[0] = $enlace; break;
							case "2": $Aux[1] = $enlace; break;
							case "3": $Aux[2] = $enlace; break;
							case "4": $Aux[3] = $enlace; break;
							case "5": $Aux[4] = $enlace; break;
							case "6": $Aux[5] = $enlace; break;
							case "7": $Aux[6] = $enlace; break;
							case "8": $Aux[7] = $enlace; break;
							case "9": $Aux[8] = $enlace; break;	
							case "10": $Aux[9] = $enlace; break;
							case "11": $Aux[10] = $enlace; break;
						    case "12": $Aux[11] = $enlace; break;
						} // switch;
						
					} // for	
						
					for($i=0; $i<$colum; $i++){$cardex.= $Aux[$i]; }
				} // $orden=="mmr"
//////////////////////////////////////////////////////////////////////////////////////////////////////////////			
				
				if($orden=="especial"){
					$fila = "";
					if($c_rev > 0){
						$pos = strpos($inv_rev, "|");
						if($pos !== false){$D = explode("|", $inv_rev); }
						else{$D = array($inv_rev); }
					} // $c_rev > 0
					
					for($i=0; $i< count($D); $i++){
						$IR = explode("_",$D[$i]);
						$iv = $IR[0]; // inventario
						$nu = $IR[1]; // número de revista	
						$fila.= '<td class="cen"><b>'.$nu.'</b><br><span class="eti">Inv: '.$iv.'</span></td>';
					} // for $i
					//echo $i; exit;
					for($j=$i; $j < $colum; $j++){
						$fila.= '<td> <br> </td>';
					} // for $j
					$cardex.= ''.$fila.'</tr>';
				} // $orden=="especial"
				
				
//////////////////////////////////////////////////////////////////////////////////////////////////////////////				
				if($orden=="mr"){
					$MR = array();
					for($i=0; $i<$colum; $i++){
						array_push($MR,"<td>&nbsp;</td>");
						//$MR[$i] = ; 
					}//for;
					
					$Aux = array();
					for($i=0;$i<$colum;$i++){
						array_push($Aux,"<td>&nbsp;</td>");
					} // for
					
					$D = array(); // dato					
					
					if($c_rev > 0){
						$pos = strpos($inv_rev, "|"); 	//echo $pos; exit;	
						if($pos !== false){$D = explode("|", $inv_rev); }												
					    else{$D = array($inv_rev); }					
					}else{					
						if($c_tom > 0){
							$pos = strpos($inv_tom, "|"); 	//echo $pos; exit;	
							if($pos !== false){$D = explode("|", $inv_tom); }					
							else{$D = array($inv_tom); }					
						  }
					}
					
					
					
					for($i=0; $i< count($D); $i++){
						
						$IR = explode("_",$D[$i]);
						$iv = $IR[0]; // inventario
						$num = strtolower($IR[1]);	
						
						$enlace = '<td class="cen"><a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[0].'</a></td>';
						
						switch($num){
							case "1": 
						   	 	$Aux[0] = $mr1 = $enlace; break;
							case "2": 
						   		$Aux[1] = $mr2 = $enlace; break;
							case "3": 
						   		$Aux[2] = $mr3 = $enlace; break;
							case "4": 
						   		$Aux[3] = $mr4 = $enlace; break;
							case "5": 
						   		$Aux[4] = $mr5 = $enlace; break;
							case "6": 
						   		$Aux[5] = $mr6 = $enlace; break;
							case "7": 
						   		$Aux[6] = $mr7 = $enlace; break;
							case "8": 
						   		$Aux[7] = $mr8 = $enlace; break;
							case "9": 
						   		$Aux[8] = $mr9 = $enlace; break;	
							case "10": 
						   		$Aux[9] = $mr10 = $enlace; break;
							case "11": 
						   		$Aux[10] = $mr11 = $enlace; break;
						    case "12":
								$Aux[11] = $mr12 = $enlace; break;
						} // switch;
												
					} // for
					
					for($i=0; $i<$colum; $i++){
					
						$cardex.= $Aux[$i];
					}
					
				
				} // $orden=="mr"
///			
			
			    if($orden == "lir"  OR $orden == "lit"){ // BIEN
					$T = array();	
					if($rev == "NE"){$rev = '<span class="eti" title="Número Extraordinario">NE</span>'; }	
									
					if($orden == "lir"){$cardex.= '<td class="cen">'.$rev.'</td>'; }
					else{
						if($orden == "lit"){$cardex.= '<td class="cen">'.$tom.'</td>'; }
					}
					$pos = strpos($tit, ":"); 	//echo $pos; exit;	
					if($pos !== false){
						$T = explode(":", $tit); 
						$t = trim($T[1]);
					}else{$t = $tit; }					
					$cardex.= '<td><a href="#" title="Inv. '.$inv.'" onclick="verTema(\''.$inv.'\')">'.$t.'</a></td>';
				} // $orden == "li"
			
			
				if($orden == "te"){$cardex.= '<td><a href="#" class="te" title="Inv. '.$inv.'" onclick="verTema(\''.$inv.'\')">'.$tem.'</a></td>'; }
				
				
				if($orden == "ai"){
					$cardex.= '<td><a href="#" class="te" title="Inv.: '.$inv.'" onclick="verTema(\''.$inv.'\')">';
					$cardex.= $inv; 
					if($idR=="50"){$cardex.= '&nbsp;<i class="fas fa-arrow-right"></i>&nbsp;'.$tit; }
					$cardex.= '</a></td>'; 
				}
				
///			
				
				
				if($orden == 'jat'){
					
					$pos = strpos($inv_tom, "|"); 		
					if($pos !== false){$D = explode("|", $inv_tom); }			
					else{$D = array($inv_tom); }	
					$enlaceT = "";
					for($i=0; $i < count($D); $i++){									
						$IT = explode("_",$D[$i]);
						$enlaceT.= '<a href="#" title="Inv. '.$IT[0].'" onclick="verTema(\''.$IT[0].'\')">'.$IT[1].'</a>';
						
					} // for
					
					
					
					$cardex.= '<td>'.$enlaceT.'</td>';
				}
				
				if($orden == "cai"){
					
						
					$Aux = array();
					for($i=0;$i<$colum;$i++){array_push($Aux,"<td>&nbsp;</td>"); }  print_r($Aux);
				
					$D = array(); // dato	
				} // "cai"
				
				
				
				
				$cardex.= '</tr>';
			
			
			
			
			$re->MoveNext();
		
		} // while


	$cardex.= '</table>';
	return $cardex;
}









if($funcion=="ordenarAa"){
	// editorial, nombre,idR,frev,ftom,metodo,accion
	
	$sale = "";
	
	if($accion=="ordenar"){
		
		if($frev == 1 AND $ftom == 1){	
						  
			  $sql2 = "SELECT * FROM (
						  SELECT ve.aaaa, COUNT(ve.revista) AS c_rev, 
						  GROUP_CONCAT( 
							  CONCAT_WS('_', ve.inventario, ve.revista) 
							  ORDER BY CAST(ve.revista AS INTEGER) ASC
							  SEPARATOR '|' ) AS inv_rev,
						  '' AS c_tom,'' AS inv_tom						  					  
						  FROM v_ejemplares AS ve 
						  WHERE ve.ubicacion LIKE 'R' AND ve.idR LIKE '".$idR."' ";
				 $sql2.= "AND ve.revista NOT LIKE ''
						  GROUP BY(ve.aaaa) 
					  
						  UNION
					  
						  SELECT ver.aaaa, '','', COUNT(ver.tomo) AS c_tom, 
						  GROUP_CONCAT( 
							  CONCAT_WS('_', ver.inventario, ver.tomo) 
							  ORDER BY ver.tomo ASC
							  SEPARATOR '|' ) AS inv_tom					  
						  FROM v_ejemplares AS ver 
						  WHERE ver.ubicacion LIKE 'R' AND  ver.idR LIKE '".$idR."' ";
				 $sql2.= "AND ver.tomo NOT LIKE ''
						  GROUP BY(ver.aaaa) ";
			  $sql2.= ") AS consulta 
					  GROUP BY(aaaa) 				
					  ORDER BY aaaa ".$metodo." ";
			}else{
				
				if($frev == 1 AND $ftom == 0){
					$sql2 = "SELECT ve.aaaa, 
						    COUNT(ve.revista) AS c_rev, 
							GROUP_CONCAT( 
							  CONCAT_WS('_', ve.inventario, ve.revista) 
							  ORDER BY CAST(ve.revista AS INTEGER) ASC  
							  SEPARATOR '|' ) AS inv_rev,
						    '' AS c_tom,'' AS inv_tom 
							
							FROM v_ejemplares AS ve 
							WHERE ve.ubicacion LIKE 'R' AND ve.idR LIKE '".$idR."' ";
				   $sql2.= "AND ve.revista NOT LIKE '' 
							GROUP BY(ve.aaaa) 
							ORDER BY aaaa ".$metodo." ";					
				} // $frev == 1 AND $ftom == 0
				
				if($frev == 0 AND $ftom == 1){
					$sql2 = "SELECT ver.aaaa, '','', 
						    COUNT(ver.tomo) AS c_tom, 
						    GROUP_CONCAT( 
							  CONCAT_WS('_', ver.inventario, ver.tomo) 
							  ORDER BY ver.tomo ASC
							  SEPARATOR '|' ) AS inv_tom 
					  
						    FROM v_ejemplares AS ver 
						    WHERE ver.ubicacion LIKE 'R' AND ver.idR LIKE '".$idR."' ";
				   $sql2.= "AND ver.tomo NOT LIKE ''
						    GROUP BY(ver.aaaa)
							ORDER BY aaaa ".$metodo." ";					
				} // $frev == 0 AND $ftom == 1
				
			} // $frev == 1 AND $ftom == 1
			

			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg()); 
			$can2 = $res2->RecordCount(); 
			
			if($can2 > 0){
				$sale.= porRevista($db,$res2,$can2,$editorial,$nombre,$frev,$ftom,$idR);
			} // $can2
	}
	
	echo utf8_encode($sale);
}		
		
		
		

	   
	

if($funcion=="verTema"){
	
	$sale = "";
	
	$sql = "SELECT u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.mm, u.tomo, u.revista, 
			u.ubicacion, u.tema_referencia AS tema, u.pagina, u.observaciones, u.observacion 
			FROM unidades AS u 
			WHERE u.inventario LIKE '".$inventario."' 
		 	ORDER BY u.pagina ASC ";

	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); 
	
	if($can > 0){
		
		while(!$res->EOF){
			
			$inv = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = $ubi = $tem = $pag = $obs = $obss = "";
						
			if(isset($res->fields['inventario'])){$inv = trim($res->fields['inventario']); } 
			if(isset($res->fields['autor'])){$aut = trim($res->fields['autor']); } 
			if(isset($res->fields['titulo'])){$tit = trim($res->fields['titulo']); }  
			if(isset($res->fields['editorial'])){$edi = trim($res->fields['editorial']); }  
			if(isset($res->fields['aaaa'])){$aaa = trim($res->fields['aaaa']); }  
			if(isset($res->fields['tomo'])){$tom = trim($res->fields['tomo']); }
			if(isset($res->fields['mm'])){$mm = trim($res->fields['mm']); }    
			if(isset($res->fields['revista'])){$rev = trim($res->fields['revista']); }  
			if(isset($res->fields['ubicacion'])){$ubi = trim($res->fields['ubicacion']); }  
			if(isset($res->fields['tema'])){$tem = trim($res->fields['tema']); }  
			if(isset($res->fields['pagina'])){$pag = trim($res->fields['pagina']); }  
			if(isset($res->fields['observaciones'])){$obss = trim($res->fields['observaciones']); }  
			if(isset($res->fields['observacion'])){$obs = trim($res->fields['observacion']); } 



			if($pag == 0){
				
				if($ubi=="R"){$ubi = "Sala de Lectura"; }
				if($rev=="NE"){$rev = "Núm. Extraordinario"; }
				$sale.= '<div class="dato"><a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a></div>';
				$sale.= '<div class="encabeza">';
					$sale.= '<div class="dato titulo">'.mb_strtoupper($tit);
					if($tem != ""){$sale.= '<br>'.$tem; }
					$sale.= '</div>';
				
					if($obss != ""){$sale.= '<div class="dato"><span class="eti">Observa.: </span>'.$obss.'</div>'; }
				
					$sale.= '<div class="row dato identificador">';
				  		$sale.= '<span class="eti">Inv.: </span>'.$inv.'&nbsp;&nbsp;|&nbsp;&nbsp;';
						$sale.= '<span class="eti">Editorial: </span>'.$edi.'&nbsp;&nbsp;|&nbsp;&nbsp;';
				 		
						$sale.= '<span class="eti">Año: </span>'.$aaa.'&nbsp;';
				  		if($mm > 0){
							switch($mm){
								case 1: $sale.= '- Ene.&nbsp;'; break;
								case 2: $sale.= '- Feb.&nbsp;'; break;
								case 3: $sale.= '- Mar.&nbsp;'; break;
								case 4: $sale.= '- Abr.&nbsp;'; break;					
								case 5: $sale.= '- Mayo &nbsp;'; break;
								case 6: $sale.= '- Jun.&nbsp;'; break;
								case 7: $sale.= '- Jul.&nbsp;'; break;
								case 8: $sale.= '- Ago.&nbsp;'; break;
								case 9: $sale.= '- Sep.&nbsp;'; break;
								case 10: $sale.= '- Oct.&nbsp;'; break;
								case 11: $sale.= '- Nov.&nbsp;'; break;
								case 12: $sale.= '- Dic.&nbsp;'; break;					
							} // switch;      
						} // $mm > 0
						$sale.= '&nbsp;|&nbsp;&nbsp;';
						
						if($tom != ""){$sale.= '<span class="eti">Tomo: </span>'.$tom.'&nbsp;&nbsp;|&nbsp;&nbsp;'; }
				  		if($rev != ""){$sale.= '<span class="eti">Revista: </span>'.$rev.'&nbsp;&nbsp;|&nbsp;&nbsp;'; }
				  		$sale.= '<span class="eti">Ubica: </span>'.$ubi;
					$sale.= '</div>';
				$sale.= '</div>';
			}else{
				$sale.= '<div class="temario">';				  
				  $sale.= '<div class="row">';
				    $sale.= '<div class="c90 izq">'.$tit.'</div>';
				    $sale.= '<div class="c10 der"><b>'.$pag.'</b></div>';
				  $sale.= '</div>';
				  if($tem!=""){$sale.= '<div class="dato"><span class="eti">Tema: </span>'.$tem.'</div>'; }
				  if($aut!=""){$sale.= '<div class="dato"><span class="eti">Autor/s: </span>'.$aut.'</div>'; }
				  if($obs!=""){$sale.= '<div class="dato"><span class="eti">Observa.: </span>'.$obs.'</div>'; }
				$sale.= '</div>';
				
				
				
			} // $pag == 0





			
			
			
			$res->MoveNext();				
		} // while			
		
	}// $can > 0
	echo utf8_encode($sale);
			 
}

        
function porRevista($db,$re,$ca,$editorial,$nombre,$frev,$ftom,$idR){
	//echo $ca; exit;
	
	$resulta = '<div class="editorial">Editorial: '.$editorial.'</div>'; 
	$D = array(); // dato	
	$IR = array(); // inventario_revista
	
	$resulta = '<div class="coleccion">'.$nombre.'</div>';
	
	$resulta.= '<table id="porAa">';
		$resulta.= '<tr><th class="aaa"><i class="fas fa-caret-square-up" onclick="ordenarAa(\''.$editorial.'\',\''.$nombre.'\',\''.$idR.'\',\''.$frev.'\',\''.$ftom.'\',\'ASC\',\'ordenar\')"></i>';
		$resulta.= '&nbsp;';
		$resulta.= 'Año';
		$resulta.= '&nbsp;';
		$resulta.= '<i class="fas fa-caret-square-down" onclick="ordenarAa(\''.$editorial.'\',\''.$nombre.'\',\''.$idR.'\',\''.$frev.'\',\''.$ftom.'\',\'DESC\',\'ordenar\')"></i></th>';
		     if($frev==1 AND $ftom == 1){$resulta.= '<th>Revistas</th><th>Tomos</th>'; }
		     else{
			     if($frev==1){$resulta.= '<th>Revistas</th>'; }
			     else{$resulta.= '<th>Tomos</th>'; }
		     }
		$resulta.= '</tr>';
							
		while(!$re->EOF){
			
			$aa = $c_rev = $inv_rev = $c_tom = $inv_tom = "";
					
			if(isset($re->fields['aaaa'])){$aa = $re->fields['aaaa']; } 
			if(isset($re->fields['c_rev'])){$c_rev = $re->fields['c_rev']; } 
			if(isset($re->fields['inv_rev'])){$inv_rev = $re->fields['inv_rev']; } 
			if(isset($re->fields['c_tom'])){$c_tom = $re->fields['c_tom']; } 
			if(isset($re->fields['inv_tom'])){$inv_tom = $re->fields['inv_tom']; }
					
			if($c_rev != ""){
				$pos = strpos($inv_rev, "|"); 		
				if($pos !== false){$D = explode("|", $inv_rev); }			
				else{$D = array($inv_rev); }	
			}
					
			if($c_tom != ""){
				$pos = strpos($inv_tom, "|"); 		
				if($pos !== false){$D = explode("|", $inv_tom); }			
				else{$D = array($inv_tom); }	
			}
			
				
			$enlaceR = $enlaceT = ""; // enlace Revista, enlace Tomos
			
			for($i=0; $i < count($D); $i++){			
				$IR = explode("_",$D[$i]);
				if($IR[1]=="NE"){$IR[1]= "Núm. Extraordinario"; }
				//if($enlaceR != ""){$enlaceR.= " - "; }
				if($c_rev != ""){$enlaceR.= '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> '; }
				
				if($c_tom != ""){$enlaceT.= '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> '; }
				//echo $enlace; exit;
			} // for
			
			
			$resulta.= '<tr><td class="cen">'.$aa.'</td>';
				 if($frev==1 AND $ftom == 1){$resulta.= '<td>'.$enlaceR.'</td><td>'.$enlaceT.'</td>'; }
				 else{
					 if($frev==1){$resulta.= '<td>'.$enlaceR.'</td>'; }
					 else{$resulta.= '<td>'.$enlaceT.'</td>'; }
				 }
			$resulta.= '</tr>';
			
			$re->MoveNext();			
		} // while
		
	$resulta.= '</table>';
	
	return $resulta;
}



        
function porRevista_bien($db,$re,$ca,$editorial,$nombre,$frev,$ftom){
	//echo $ca; exit;
	//$resulta = "Editorial: ".$editorial."<br>";
	$resulta = '<div class="coleccion">'.$nombre.'</div>';
	
	$resulta.= '<div class="row cuadro">';
	  $resulta.= '<div class="c01"></div>';
	  $resulta.= '<div class="c98">';
	  
		 $resulta.=	'<div class="row linea encabeza">';
		   $resulta.= '<div class="c10 cen">Año</div>';
		   if($frev==1 AND $ftom == 1){
		      $resulta.= '<div class="c45 left">Revistas</div>';
		   	  $resulta.= '<div class="c45 left">Tomos</div>';
		   }else{
			   if($frev==1){$resulta.= '<div class="c90 left">Revistas</div>'; }
			   else{$resulta.= '<div class="c90 left">Tomos</div>'; }
		   } //$frev==1 AND $ftom == 1
		 $resulta.= '</div>';
			 
		 
		 
	
	$D = array(); // dato
	
	$IR = array(); // inventario_revista
	
	//echo $resulta."<br>";
	
	while(!$re->EOF){
		
		$aa = $c_rev = $inv_rev = $c_tom = $inv_tom = "";
				
		if(isset($re->fields['aaaa'])){$aa = $re->fields['aaaa']; } 
		if(isset($re->fields['c_rev'])){$c_rev = $re->fields['c_rev']; } 
		if(isset($re->fields['inv_rev'])){$inv_rev = $re->fields['inv_rev']; } 
		if(isset($re->fields['c_tom'])){$c_tom = $re->fields['c_tom']; } 
		if(isset($re->fields['inv_tom'])){$inv_tom = $re->fields['inv_tom']; }
				
		if($c_rev != ""){
			$pos = strpos($inv_rev, "|"); 		
			if($pos !== false){$D = explode("|", $inv_rev); }			
			else{$D = array($inv_rev); }	
		}
				
		if($c_tom != ""){
			$pos = strpos($inv_tom, "|"); 		
			if($pos !== false){$D = explode("|", $inv_tom); }			
			else{$D = array($inv_tom); }	
		}
		
			
		$enlaceR = $enlaceT = ""; // enlace Revista, enlace Tomos
		
		for($i=0; $i < count($D); $i++){			
			$IR = explode("_",$D[$i]);
			
			//if($enlaceR != ""){$enlaceR.= " - "; }
			if($c_rev != ""){$enlaceR.= '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> '; }
			
			if($c_tom != ""){$enlaceT.= '<a href="#" title="Inv. '.$IR[0].'" onclick="verTema(\''.$IR[0].'\')">'.$IR[1].'</a> '; }
			//echo $enlace; exit;
		} // for
		
		
		 $resulta.=	'<div class="row linea">';
			$resulta.= '<div class="c10 cen">'.$aa.'</div>';
			
		 	if($frev==1 AND $ftom == 1){
		   		$resulta.= '<div class="c45 left">'.$enlaceR.'</div>';
		  		$resulta.= '<div class="c45 left">'.$enlaceT.'</div>';
			}else{
				if($frev==1){$resulta.= '<div class="c90 left">'.$enlaceR.'</div>'; }
				else{$resulta.= '<div class="c90 left">'.$enlaceT.'</div>';}
			} // $frev==1 AND $ftom == 1
		 
		 $resulta.= '</div>';
		//$resulta.= $aa."  -  ".$enlace;
		
		
		$re->MoveNext();	
	} // while
			 
		 
	  $resulta.= '</div>';
	  $resulta.= '</div>';
    $resulta.= '</div>';
	
	return $resulta;
}




////// 

function sinAcentos($s){//http://avanzaweb.net/2006/10/eliminar-tildes-con-php.html
	//$s = utf8_decode($s);
	
	$s = str_replace(array('á','à','â','ã','ª'),"a",$s);
	$s = str_replace(array('Á','À','Â','Ã'),"A",$s);
	$s = str_replace(array('Í','Ì','Î'),"I",$s);
	$s = str_replace(array('í','ì','î'),"i",$s);
	$s = str_replace(array('é','è','ê'),"e",$s);
	$s = str_replace(array('É','È','Ê'),"E",$s);
	$s = str_replace(array('ó','ò','ô','õ','º'),"o",$s);
	$s = str_replace(array('Ó','Ò','Ô','Õ'),"O",$s);
	$s = str_replace(array('ú','ù','û'),"u",$s);
	$s = str_replace(array('Ú','Ù','Û'),"U",$s);
	$s = str_replace("ç","c",$s);
	$s = str_replace("Ç","C",$s);
	$s = str_replace("[ñ]","n",$s);
	$s = str_replace("[Ñ]","N",$s);
	
	return $s;
} 

    
?>
