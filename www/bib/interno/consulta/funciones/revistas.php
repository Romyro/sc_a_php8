<?php error_reporting(E_ALL);
session_start();
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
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

//	   

if($funcion=="sonEditoriales"){		
	$sale = '<option value="0">Seleccionar</option>';
	
	if($accion == "listaRev"){ // Listar Editoriales de Revistas
		
		$sql = "SELECT DISTINCT(editorial) FROM uni_revistas ";
		$sql.= "WHERE uni_revistas.vigente NOT LIKE 'N' 
				ORDER BY editorial ASC "; //echo 'Function: sonEditoriales<br>'.$sql.'<hr>';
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
				ORDER BY uni_revistas.nombre ASC "; // echo 'Function: sonRevistas<br>'.$sql."<hr>"; //exit;				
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
	//echo '<br>'.$sql.' <br>&nbsp;&nbsp;<hr>'; exit;
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); 
	
	if($can == 1){
		$idR = $editorial = $nombre = "";
		$frev = $ftom = $orden = $colum = ""; // $frev = formato revista, $ftom = formato tomo
		$desde = $periodo = $foto = $mas = "";
		if(isset($res->fields['id_revista'])){$idR = $res->fields['id_revista']; } 
		if(isset($res->fields['editorial'])){$editorial = $res->fields['editorial']; } 
		if(isset($res->fields['nombre'])){$nombre = $res->fields['nombre']; } 
		if(isset($res->fields['frev'])){$frev = $res->fields['frev']; } 			
		if(isset($res->fields['ftom'])){$ftom = $res->fields['ftom']; }  
		if(isset($res->fields['colum'])){$colum = $res->fields['colum']; } 			
		if(isset($res->fields['orden'])){$orden = $res->fields['orden']; }		
		if(isset($res->fields['desde'])){$desde = $res->fields['desde']; }
		if(isset($res->fields['foto'])){$foto = trim($res->fields['foto']); }
		if(isset($res->fields['periodo'])){$periodo = trim($res->fields['periodo']); }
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
		
		$sale.= '<br><br>';
		
		$sale.= esSql($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$periodo,$desde,$mas,$metodo);
	}
	
	echo utf8_encode($sale); 	
}


function esSql($db,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$periodo,$desde,$mas,$metodo){
	
	echo '<br><b>Function: esCardex</b>';
	echo '<br>Parametros: db<br>idR: '.$idR.'<br>editorial: '.$editorial.'<br>nombre: '.$nombre.'<br>frev: '.$frev;
	echo '<br>ftom: '.$ftom.'<br>orden: '.$orden.'<br>colum: '.$colum.'<br>metodo: '.$metodo.'';
	echo '<br>desde: '.$desde.'<br>periodo: '.$periodo.'<br>mas: '.$mas.'<br> <br>';	
	$resulta = "";
	
	
	
	$sqlBase = "SELECT d.aaaa, 
			GROUP_CONCAT( 
				CONCAT_WS('_', d.inventario, d.mm, d.revista, d.tomo) 
				ORDER BY CAST(d.revista AS INTEGER) 
				ASC SEPARATOR '|'
			) AS inv_mm_rev_tom 
			FROM(
				SELECT e.inventario, e.aaaa, 
				e.mm, e.tomo, e.revista 
				FROM v_ejemplares AS e 
				WHERE e.idR LIKE '".$idR."'  
				UNION 
				SELECT uw.id_online AS inventario, 
				uw.aaaa, uw.mm, uw.tomo, uw.revista 
				FROM uni_webU AS uw 
				WHERE uw.idR LIKE '".$idR."'  
			) AS d 
			GROUP BY d.aaaa 
			ORDER BY d.aaaa ".$metodo." "; 
			
	
	
	$sql = "SELECT d.aaaa, 
			GROUP_CONCAT( 
				CONCAT_WS('_', d.inventario, d.mm, d.revista, d.tomo) 
				ORDER BY CAST(d.revista AS INTEGER) 
				ASC SEPARATOR '|'
			) AS inv_mm_rev_tom 
			FROM(
				SELECT e.inventario, e.aaaa, ";
		
				$pos = strpos($orden, "m"); // m de mes
				if($pos !== false){$sql.= "e.mm, "; }
				else{$sql.= "'' AS mm, "; }
				
				$pos = strpos($orden, "r"); // m de mes
				if($pos !== false){$sql.= "e.revista, "; }
				else{$sql.= "'' AS revista, "; }
				
				$pos = strpos($orden, "t"); // m de mes
				if($pos !== false){$sql.= "e.tomo "; }
				else{$sql.= "'' AS tomo "; }
	
	$sql.= "	FROM v_ejemplares AS e 
				WHERE e.idR LIKE '".$idR."'  
				UNION 
				SELECT uw.id_online AS inventario, uw.aaaa, ";				
				
				$pos = strpos($orden, "m"); // m de mes
				if($pos !== false){$sql.= "uw.mm, "; }
				else{$sql.= "'' AS mm, "; }
				
				$pos = strpos($orden, "r"); // m de mes
				if($pos !== false){$sql.= "uw.revista, "; }
				else{$sql.= "'' AS revista, "; }
				
				$pos = strpos($orden, "t"); // m de mes
				if($pos !== false){$sql.= "uw.tomo "; }
				else{$sql.= "'' AS tomo "; }
	
	$sql.= "	FROM uni_webU AS uw 
				WHERE uw.idR LIKE '".$idR."'  
			) AS d 
			GROUP BY d.aaaa 
			ORDER BY d.aaaa ".$metodo." "; 
			
			
// idR = 4			
	if($orden == "jat"){ // jurisprudencia argentina, repartida en tres editoriales por año tomo
		$sql = "SELECT e.inventario, e.editorial, e.aaaa, 
				GROUP_CONCAT(
				 	CONCAT_WS('_', e.inventario, e.tomo) ORDER BY e.tomo ASC SEPARATOR '|') AS inv_tom		
				FROM v_ejemplares AS e 
				WHERE e.idR IN(
					SELECT id_revista FROM uni_revistas WHERE orden LIKE 'jat' 
				)
				GROUP BY e.aaaa 
				ORDER BY e.aaaa ".$metodo." "; 		 
	} // $orden == "jat"
	
	
	if($orden == "lir" OR $orden == "lit"){ // li: listado lit: listado tomos, lir: listado de revistas		  
		  $sql = "SELECT * FROM(
		  			SELECT e.inventario, e.titulo, e.aaaa, ";
			if($orden == "lir"){$sql.= "e.revista "; }
			if($orden == "lit"){$sql.= "e.tomo "; }
			$sql.= "FROM v_ejemplares AS e 
					WHERE e.idR  LIKE '".$idR."'  
					UNION 
					SELECT wu.id_online AS inventario, wu.titulo, wu.aaaa, 
					wu.tomo 
					FROM uni_webU as wu 
					WHERE wu.idR LIKE '".$idR."'  
				  ) AS e 
				  ORDER BY e.aaaa ".$metodo.", ";
			if($orden == "lir"){$sql.= "e.revista ".$metodo." "; 	}
			if($orden == "lit"){$sql.= "e.tomo ".$metodo." "; 	}
	 
	}
	
		
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); 
	//echo $sqlBase."<br>&nbsp;<br>";
	//echo $sql.'<br>can.: '.$can."<br>";  //exit;
		
	
	if($can > 0){
		$resulta = esCardex($db,$res,$can,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$periodo,$desde,$mas,$metodo);
	} //echo utf8_encode($resulta); exit;
	
	return $resulta; 
}





function esCardex($db,$res,$can,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$periodo,$desde,$mas,$metodo){
	$sale = $cardex = "";
	$cardex.= '<table id="porAa">';
		$cardex.= encabezadoTabla($editorial,$idR,$orden,$colum,$periodo); 
		$cardex.= contenidoTabla($db,$res,$can,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$periodo,$desde,$mas,$metodo);
	$cardex.= '</table>';	
	return $cardex;		
}



function encabezadoTabla($editorial,$idR,$orden,$colum,$periodo){
	
	//$P = array(); // periodo
	$cr = 0; // columnas revistas
	$ct = 0; // columnas tomos
	//echo "<br>".$periodo."<br>"; 
	$pos = strpos($periodo,"_"); // m de mes
	if($pos !== false){
		$P = explode("_",$periodo);// print_r($P); 
		$cr = substr($P[0],1);  //echo "<br>cr: ".$cr."<br>"; 
		$ct = substr($P[1],1);  //echo "<br>ct: ".$ct."<br>"; 
	}
	else{ }
	
	
	
	
	$e = ""; // encabezado
	$e = '<tr class="encabezado">';
		$e.= '<th class="aaa">';
			$e.= '<i class="fas fa-caret-square-up" onclick="verTodo(\''.$editorial.'\',\''.$idR.'\',\'ASC\',\'\')"></i>';
			$e.= '&nbsp;Año&nbsp;';
			$e.= '<i class="fas fa-caret-square-down" onclick="verTodo(\''.$editorial.'\',\''.$idR.'\',\'DESC\',\'\')"></i>';
		$e.= '</th>';
				
		switch($periodo){
			case "quincenal":
				$e.= '<th colspan="2" class="cen">Ene</th><th colspan="2" class="cen">Feb</th><th colspan="2" class="cen">Mar</th><th colspan="2" class="cen">Abr</th><th colspan="2" class="cen">May</th><th colspan="2" class="cen">Jun</th>'; 
				$e.= '<th colspan="2" class="cen">Jul</th><th colspan="2" class="cen">Ago</th><th colspan="2" class="cen">Sep</th><th colspan="2" class="cen">Oct</th><th colspan="2" class="cen">Nov</th><th colspan="2" class="cen">Dic</th>'; 
			break;			
			case "mensual":
				$e.= '<th class="cen">Ene</th><th class="cen">Feb</th><th class="cen">Mar</th><th class="cen">Abr</th>';
				$e.= '<th class="cen">May</th><th class="cen">Jun</th><th class="cen">Jul</th><th class="cen">Ago</th>';
				$e.= '<th class="cen">Sep</th><th class="cen">Oct</th><th class="cen">Nov</th><th class="cen">Dic</th>'; 
			break;
			case "bimestral":
				$e.= '<th class="cen">Ene / Feb</th><th class="cen">Mar / Abr</th><th class="cen">May / Jun</th>';
				$e.= '<th class="cen">Jul / Ago</th><th class="cen">Sep / Oct</th><th class="cen">Nov / Dic</th>';
			break;
			case "trimestral":
				$e.= '<th class="cen">Ene / Feb / Mar</th><th class="cen">Abr / May / Jun</th>';
				$e.= '<th class="cen">Jul / Ago / Sep</th><th class="cen">Oct / Nov / Dic</th>';
			break;	
			
			case "cuatrimestral":
				//$e.= '<th class="cen">Ene / Feb / Mar</th><th class="cen">Abr / May / Jun</th>';
			break;
					
			case "jat": 
				$e.= '<th class="cen">Tomos</th>';
			break;	
			
			case "lir": $e.= '<th class="izq">Título</th><th class="cen">Rev.</th>';	break;
			
			case "lit": $e.= '<th class="izq">Título</th><th class="cen">Tomo</th>';	break;
			
			case "r5_t6":
				$e.= '<th colspan="5" class="cen">Revistas</th><th colspan="6" class="cen">Tomos</th>';				
			break;
			
			case "r6_t2":
				$e.= '<th colspan="6" class="cen">Revistas</th><th colspan="2" class="cen">Tomos</th>';				
			break;
			
			case "r12_t1":
				$e.= '<th class="cen">Ene</th><th class="cen">Feb</th><th class="cen">Mar</th><th class="cen">Abr</th>';
				$e.= '<th class="cen">May</th><th class="cen">Jun</th><th class="cen">Jul</th><th class="cen">Ago</th>';
				$e.= '<th class="cen">Sep</th><th class="cen">Oct</th><th class="cen">Nov</th><th class="cen">Dic</th>'; 			
				$e.= '<th colspan="2" class="cen">Tomos</th>';				
			break;
			
			case "erre_11":
				$e.= '<th class="cen">Ene / Feb</th><th class="cen">Mar</th><th class="cen">Abr</th>';
				$e.= '<th class="cen">May</th><th class="cen">Jun</th><th class="cen">Jul</th><th class="cen">Ago</th>';
				$e.= '<th class="cen">Sep</th><th class="cen">Oct</th><th class="cen">Nov</th><th class="cen">Dic</th>'; 		
			break;
			
			case "irregular":
				if($idR == 22){$e.= '<th class="izq">Revistas</th>';	}				
			break;
			
			default:
				$e.= '<th colspan="'.$colum.'">&nbsp;</th>'; 
			break;
			
		} // switch
		
	$e.= '</tr>';
	return $e;				
}


function contenidoTabla($db,$re,$ca,$idR,$editorial,$nombre,$frev,$ftom,$orden,$colum,$periodo,$desde,$mas,$metodo){
	$ta = ""; // tabla
	$edi_ant = "";
	
	//echo "orden: ". $orden; exit;
	while(!$re->EOF){
		
		//$D = array(); // dato revista
		$T = array(); // dato tomo
		//$L = array(); // línea
		$Lr = array(); // linea revista
		$Lt = array(); // linea tomo
		
		$enlaceR = $enlaceT = $enlace = "";	
		
		$aaa = $inv_mm_rev_tom = $inv_tom = "";
		// $crev = $inv_rev =  $inv_rev_mm = $inv_tom_mm = $inv_rev_tom = "";
		
		
		
		if(isset($re->fields['aaaa'])){$aaa = trim($re->fields['aaaa']); }  
		//if(isset($re->fields['crev'])){$crev = trim($re->fields['crev']); }  		
		//if(isset($re->fields['inv_rev'])){$inv_rev = trim($re->fields['inv_rev']); }  			
		if(isset($re->fields['inv_tom'])){$inv_tom = trim($re->fields['inv_tom']); } 	
		//if(isset($re->fields['inv_rev_mm'])){$inv_rev_mm = trim($re->fields['inv_rev_mm']); }  	
		//if(isset($re->fields['inv_tom_mm'])){$inv_tom_mm = trim($re->fields['inv_tom_mm']); } 
		//if(isset($re->fields['inv_rev_tom'])){$inv_rev_tom = trim($re->fields['inv_rev_tom']); } 
		if(isset($re->fields['inv_mm_rev_tom'])){$inv_mm_rev_tom = trim($re->fields['inv_mm_rev_tom']); } 
		
		// jat lit
		$inventario = $titulo = $editorial = $revista = $tomo = "";
		if(isset($re->fields['inventario'])){$inventario = trim($re->fields['inventario']); }  
		if(isset($re->fields['titulo'])){$titulo = trim($re->fields['titulo']); } 		
		if(isset($re->fields['editorial'])){$editorial = trim($re->fields['editorial']); }  
		if(isset($re->fields['revista'])){$revista = trim($re->fields['revista']); } 
		if(isset($re->fields['tomo'])){$tomo = trim($re->fields['tomo']); } 
		
			
		
		$ta.= '<tr';
			if($orden == "lir" OR $orden == "lit"){$ta.=' class="listado" onclick="verTema(\''.$inventario.'\')" '; }
			//if($orden == "lit"){$ta.=' onclick="verTema(\''.$inventario.'\')" '; }
		$ta.= '>';
		$ta.= '<td class="cen">'.$aaa.'</td>';
		
		
		
		if($orden == "jat"){			
			$jat = "";			
			if($edi_ant != $editorial){
				$ta.= '<td><b>Editorial: '.$editorial.'</b></td></tr>'; 
				$ta.= '<td class="cen">'.$aaa.'</td>';
			}			
			if($inv_tom != ""){
				$pos = strpos($inv_tom, "|"); 	//echo $pos; exit;	
				if($pos !== false){$T = explode("|", $inv_tom); }			
				else{$T = array($inv_tom); }				
			}				
			$edi_ant = $editorial;			
			for($i=0; $i < count($T); $i++){									
				$IT = explode("_",$T[$i]);
				$enlaceT = '<a class="seguidos" href="#" title="Inv. '.$IT[0].'" ';
				$enlaceT.= 'onclick="verTema(\''.$IT[0].'\')">'.$IT[1].'<br><span class="menor">Inv. '.$IT[0].'</span></a>';
				$jat.= $enlaceT;
			} // for
			$ta.= '<td class="izq">'.$jat.'</td>';
			
			
		} // $orden == "jat"
		
		
		if($orden == "lir"){ // Revistas
			if($titulo != ""){				
				$pos = strpos($titulo, ":"); 	//echo $pos; exit;	
				if($pos !== false){
					$T = explode(":", $titulo); 
					$t = trim($T[1]);
				}else{$t = $titulo; }				
				
				$ta.= '<td class="izq">'.$t.'</td>';
				if($revista == "NE"){$revista = "Núm. Extraordinario"; }
				$ta.= '<td class="cen">'.$revista.'</td>'; 
				
				
			} // $titulo != ""			
		} // $orden == "lir"

		
		if($orden == "lit"){ // Tomo
			if($titulo != ""){				
				$pos = strpos($titulo, ":"); 	//echo $pos; exit;	
				if($pos !== false){
					$T = explode(":", $titulo); 
					$t = trim(strtoupper($T[1]));
				}else{$t = strtoupper($titulo); }
				
				if($tomo > 0){$t.= " <span class='menor'> - Tomo: ".$tomo."</span>"; }
								
				
				$ta.= '<td class="izq">'.$t.'</td>';
								
			} // $titulo != ""			
		} // $orden == "lit"

		
		
		
		
		//echo "<br>orden: ".$orden; exit;
		if($orden=="r" OR $orden=="rm" OR $orden=="rt" OR $orden=="rtm" OR $orden=="t" OR $orden=="tm" ){	
			//echo "inv_mm_rev_tom: ".$inv_mm_rev_tom."<br>";
			
			if($inv_mm_rev_tom != ""){
				$ta.= inv_mm_rev_tom($inv_mm_rev_tom,$periodo,$colum,$idR);							
			}
		}
		
		
		
		$re->MoveNext();
		
	} // while
	
	return $ta; 
}





function inv_mm_rev_tom($imrt,$periodo,$colum,$idR){ // imrt = inventario, mes, revista, tomo
	
	
	$P = array(); // periodo
	$cr = 0; // columnas revistas
	$ct = 0; // columnas tomos
	
	$seguidos = ""; // recolecta enlaces que van seguidos y no en distintas celdas de tabla
	
	//echo "<br>".$periodo."<br>"; 
	$pos = strpos($periodo,"_"); // m de mes
	if($pos !== false){
		$P = explode("_",$periodo);// print_r($P); 
		$cr = substr($P[0],1);  //echo "<br>cr: ".$cr."<br>"; 
		$ct = substr($P[1],1);  //echo "<br>ct: ".$ct."<br>"; 
	}
	else{ }
	
	
	
	$t = ""; // linea de tabla
	$L = array();
	$D = array(); // datos
	
	
				
			
	
	if($colum > 0){
		for($i=0; $i < $colum; $i++){$L[$i] = ""; }				
	}
	
	
	if($imrt != ""){ //echo $imrt; exit;
		$pos = strpos($imrt, "|");
		if($pos !== false){$D = explode("|", $imrt); }
		else{$D = array($imrt); }	 
	} // $inv_rev_mm != "" 
	
			
	for($i=0; $i < count($D); $i++){ 
		// $U[0] = inventario; $U[1] = mm; $U[2] = revista ; $U[3] = tomo; 
		$U = explode("_", $D[$i]);  //print_r($U); //exit;  
		$enlace = '<a href="#" ';
		if(($idR == 19 OR $idR == 22 OR $idR == 23) AND $U[2] != ""){$enlace.= 'class="seguidos" ';}
		
		if($U[0] > 1000000){$enlace.= 'title="Online '; }
		else{$enlace.= 'title="Inv. '; } 
		$enlace.= $U[0].'" ';
		$enlace.= 'onclick="verTema(\''.$U[0].'\')">';
		
		
		if($U[2]!=""){
			if($idR == 12 OR $idR == 13 OR $idR == 14 OR $idR == 15 OR $idR == 16){$enlace.= ""; }
			else{$enlace.= $U[2]; }
		} // revista
		else if($U[3]!=""){$enlace.= $U[3];	} //tomo
		
	
		if($idR == 12 OR $idR == 13 OR $idR == 14 OR $idR == 15 OR $idR == 16){$enlace.= ""; }
		else{
			$enlace.= '<br><span class="menor">';
		}
		if($U[0] > 1000000){$enlace.= '<i class="fas fa-globe"></i> '; }
		else{$enlace.= '<i class="fas fa-book"></i> '; } 
		$enlace.= $U[0];
		if($idR == 12 OR $idR == 13 OR $idR == 14 OR $idR == 15 OR $idR == 16 OR $idR == 80){$enlace.= ''; }
		else{$enlace.= '</span>'; }
			
		//echo "<br>U: <br>";
		//print_r($U); exit;
		if($U[2]!=""){ // Revistas
					
			if($idR == 2 OR $idR == 6){
				$p = $U[2] - 1;
				$L[$p] = $enlace;
			} // $idR == 2
			
			if($idR == 3){
				$x=5;
				do{
					$p = $U[2] - $x; //echo " p: ".$p." - ";
					$x+= 5;
				}while($p>5);
				switch($p){
					case "1" :$L[3] = $enlace; break;
					case "2" :$L[4] = $enlace; break;
					case "3" :$L[0] = $enlace; break;
					case "4" :$L[1] = $enlace; break;
					case "5" :$L[2] = $enlace; break;
				} // switch
			} // $idR == 3
			
			if($idR == 5){ 
				if($U[1] < 3){$L[0] = $enlace; }
				if($U[1] > 2 AND $U[1] < 5){$L[1] = $enlace; }
				if($U[1] > 4 AND $U[1] < 7){$L[2] = $enlace; }
				if($U[1] > 6 AND $U[1] < 9){$L[3] = $enlace; }
				if($U[1] > 8 AND $U[1] < 11){$L[4] = $enlace; }
				if($U[1] > 10){$L[5] = $enlace; }				
			} // $idR == 5
			
			
			if($idR == 7 OR $idR == 79){ // Trimestral				
				if($U[1] > 0 AND $U[1] <= 3){$L[0]=$enlace; }
				if($U[1] > 3 AND $U[1] <= 6){$L[1]=$enlace; }
				if($U[1] > 6 AND $U[1] <= 9){$L[2]=$enlace; }
				if($U[1] > 10 AND $U[1] <= 12){$L[3]=$enlace; }
			} // $idR == 7
			
			if($idR == 80){ // Trimestral				
				$L[$U[2]-1] = $enlace;			
			} // $idR == 80
		
			if($idR == 8){ // Bimestral
				if($U[1]==1 OR $U[1]==2){$L[0]=$enlace; }
				if($U[1]==3 OR $U[1]==4){$L[1]=$enlace; }
				if($U[1]==5 OR $U[1]==6){$L[2]=$enlace; }
				if($U[1]==7 OR $U[1]==8){$L[3]=$enlace; }
				if($U[1]==9 OR $U[1]==10){$L[4]=$enlace; }
				if($U[1]==11 OR $U[1]==12){$L[5]=$enlace; }				
			} // $idR == 8
			
			if($idR == 10){
				$p = $i;
				$L[$p] = $enlace;
			}
			
			// Erreius - Colección Compendio Jurídico
			if($idR == 12 OR $idR == 13 OR $idR == 14 OR $idR == 15 OR $idR == 16 OR $idR == 81 OR $idR == 82){					
				$p = $U[1] - 2;
				if($L[$p] != ""){$L[$p].= $enlace; }
				else{$L[$p] = $enlace; }//echo $enlace; exit;
			} // $idR == 12
			
			
			if($idR == 19 OR $idR == 22 OR $idR == 23 ){$seguidos.= $enlace; } // $idR == 19
			
			
			if($idR == 20){
				if($U[2] > 1 AND $U[2] <= 7){
					$p = $U[2] - 2;
					$L[$p] = $enlace;
				}else if($U[2] > 7){
					$x = 6;
					do{
						$p = $U[2] - $x;
						$x+= 6;
					}while($p>7);
					$p = $p - 2;							
					$L[$p] = $enlace;
				}
			} // $idR == 20
			
			if($idR == 21){
				$p = $U[1] - 1;
				$L[$p] = $enlace; 
			} // $idR == 21
			
			
			if($idR == 32){				
				$p = $U[2]; 
				if($p > 4){
					$x = 4;					
					do{
						$p = $U[2] - $x;
						$x+= 4;
					}while($p > 3);					
					
				}else{$p = $U[2]; }
				
				switch($p){
						case "1": $L[3] = $enlace; break;
						case "2": $L[0] = $enlace; break;
						case "3": $L[1] = $enlace; break;
						case "4": $L[2] = $enlace; break;
						//case "5": $L[0] = $enlace; break;
				} // switch					
			} // $idR == 32
			
			
			if($idR == 33){			
				$p = $U[2]; 
				if($p > 13){
					$x = 12;					
					do{
						$p = $U[2] - $x;
						$x+= 12;
					}while($p > 12);					
					
				}else{$p = $U[2]; }
				
				switch($p){					
						case "1": $L[11] = $enlace; break;
						case "2": $L[0] = $enlace; break;
						default: 
							$k = $p - 2;
							$L[$k] = $enlace; 
						break;
				} // switch					
				
			} // $idR == 33
			
			
			
			if($idR == 34 OR $idR == 35){			
				$p = $U[2]; 
				if($p > 12){
					$x = 11;					
					do{
						$p = $U[2] - $x;
						$x+= 11;
					}while($p > 11);					
					
				}else{$p = $U[2]; }
				
				switch($p){
						case "0": $L[7] = $enlace; break;			
						case "1": $L[8] = $enlace; break;
						case "2": $L[9] = $enlace; break;
						case "3": $L[10] = $enlace; break;
						default: 
							$k = $p - 4;
							$L[$k] = $enlace; 
						break;
				} // switch					
				
			} // $idR == 34
			
			
			if( $idR == 37){		 // mensual	= 				
				$p = $U[1] - 1;
				$L[$p] = $enlace;
			} // $idR == 37
			
			
		} // $U[2]!=""
		
	
		//echo "<hr>enlace: ".$enlace; exit;
		
		
		if($U[3]!=""){ // Tomos
			
			if($idR == 3){
				switch($U[3]){
					case "I": $L[5] = $enlace; break;
					case "II": $L[6] = $enlace; break;
					case "III": $L[7] = $enlace; break;
					case "IV": $L[8] = $enlace; break;
					case "V": $L[9] = $enlace; break;
					case "VI": $L[10] = $enlace; break;							
				}
			} // $idR == 3
		
			if($idR == 5 OR $idR == 77){ // Semestral
			
				if($idR == 5){
					if($U[1] < 7){$L[6] = $enlace; }
					if($U[1] > 6){$L[7] = $enlace; }
				}
			
				if($idR == 77){
					if($U[1] < 7){$L[0] = $enlace; }
					if($U[1] > 6){$L[1] = $enlace; }
				}
				
			} // $idR == 5
		
			if($idR == 9){ // Trimestral
				if($U[1] > 0 AND $U[1] <= 3){$L[0]=$enlace; }
				if($U[1] > 3 AND $U[1] <= 6){$L[1]=$enlace; }
				if($U[1] > 6 AND $U[1] <= 9){$L[2]=$enlace; }
				if($U[1] > 10 AND $U[1] <= 12){$L[3]=$enlace; }
			
			} // $idR == 9
		
	
			if($idR == 19){
				if($U[3] == "10 - A"){$L[1] = $enlace; }
				if($U[3] == "10 - B"){$L[2] = $enlace; }
				if($U[3] == "10 - C"){$L[3] = $enlace; }
			} // $idR == 19
			
			
			if($idR == 33){
				$L[12] = $enlace;
			} // $idR == 33
			
			
		} // $U[3]!=""
		
		
	} // for i == 0

	if($idR == 19 OR $idR == 22 OR $idR == 23){$L[0] = $seguidos; }
	//print_r($L); exit;

	for($j=0; $j<$colum; $j++){
		if(($idR == 19 AND $j==0) OR $idR == 22 OR $idR == 23){$t.= '<td class="izq">'; }
		else{$t.= '<td class="cen">'; }
		$t.= $L[$j].'</td>'; //echo "t: ".$t;
	}
	//echo "<hr>t: ". $t; exit;
	return $t;

}





if($funcion=="verTema"){
	
	$sale = "";
	if($inventario > 1000000){
		$sql = 'SELECT wu.id_online AS inventario, wu.autor, wu.titulo, wu.tema,  
				0 AS pagina, wu.observaciones, wu.web, wu.editorial, wu.aaaa, 
				wu.mm, wu.tomo, wu.revista, wu.isbn, wu.idR, "W" AS ubicacion, wu.inv_papel AS papel 
				FROM uni_webU AS wu
				WHERE wu.id_online LIKE "'.$inventario.'" 
				UNION 
				SELECT wt.id_online AS inventario, wt.autor, wt.titulo, wt.tema, 
				wt.pagina, wt.observaciones, wt.web, "" AS editorial, "" AS aaaa, 
				"" AS mm, "" AS tomo, "" AS revista, "" AS isbn, "" AS idR, "" AS ubicacion, "" AS papel
				FROM uni_webT AS wt 
				WHERE wt.id_online LIKE "'.$inventario.'" ';
	
	
	}else{
		
		$sql = "SELECT u.inventario, u.autor, u.titulo, u.editorial, u.aaaa, u.mm, u.tomo, u.revista, 
				u.ubicacion, u.tema_referencia AS tema, u.pagina, u.observaciones, u.observacion 
				FROM unidades AS u 
				WHERE u.inventario LIKE '".$inventario."' 
				ORDER BY u.pagina ASC ";
				
	}

	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); 
	echo $sql."<br>";
	if($can > 0){
		
		while(!$res->EOF){
			
			$inv = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = $ubi = $tem = $pag = $obs = $obss = "";
			$www = $papel = "";
						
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
			if(isset($res->fields['web'])){$www = trim($res->fields['web']); } 
			if(isset($res->fields['papel'])){$papel = trim($res->fields['papel']); } 

//echo "<br>pag.: ".$pag."<br>";
			if($pag!="" AND $pag == 0){
				
				if($ubi=="R"){$ubi = "Sala de Lectura"; }
				if($ubi=="W"){$ubi = "Online"; }
				
				if($rev=="NE"){$rev = "Núm. Extraordinario"; }
				$sale.= '<div class="dato"><a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a></div>';
				$sale.= '<div class="encabeza">';
					$sale.= '<div class="dato titulo">'.mb_strtoupper($tit);
					if($tem != ""){$sale.= '<br>'.$tem; }
					$sale.= '</div>';
				
					if($obss != ""){$sale.= '<div class="dato"><span class="eti">Observa.: </span>'.$obss.'</div>'; }
				
					$sale.= '<div class="row dato identificador">';
						$sale.= '<span class="eti">';
						if($inv > 1000000){$sale.= "Id: "; }
						else{$sale.= "Inv.: "; }
				  		$sale.= '</span>'.$inv.'&nbsp;&nbsp;|&nbsp;&nbsp;';
						if($papel > 0){$sale.= '<span class="eti">Formato Papel Inv.: </span>'.$papel.'&nbsp;&nbsp;|&nbsp;&nbsp;'; }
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
						if($www != ""){$sale.= '<a href="'.$www.'" target="_blank">Ver</a>&nbsp;&nbsp;|&nbsp;&nbsp;'; }
				  		$sale.= '<span class="eti">Ubica: </span>'.$ubi;
					$sale.= '</div>';
				$sale.= '</div>';
			}else{
				$sale.= '<div class="temario">';				  
				  $sale.= '<div class="row">';
				    $sale.= '<div class="c90 izq">'.$tit.'</div>';
				    $sale.= '<div class="c10 der">';
					if($pag > 0){$sale.= '<b>'.$pag.'</b>'; }
					else{$sale.= "&nbsp;"; }
					$sale.= '</div>'; 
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


function inv_rev_tom($irt,$periodo,$colum,$idR){
	// $ium = inventario_unidad_mes
	$D = array(); // $D = vector datos
	$U = array(); // $U = unidad, puede ser revista o tomo
	$L = array(); // $L = linea
	$t = ""; // table;
	$enlace = "";
	
	
	if($colum > 0){
		for($i=0; $i < $colum; $i++){$L[$i]= ""; }				
	}
	
	
	if($irt != ""){
		$pos = strpos($irt, "|");
		if($pos !== false){$D = explode("|", $irt); }
		else{$D = array($irt); }	 
	} // $inv_rev_mm != ""
			
	for($i=0; $i < count($D); $i++){
		$U = explode("_", $D[$i]);  print_r($U); exit;
		$enlace = '<a href="#" ';
		if($U[0] > 1000000){$enlace.= 'title="Online '; }
		else{$enlace.= 'title="Inv. '; } 
		$enlace.= $U[0].'" ';
		$enlace.= 'onclick="verTema(\''.$U[0].'\')">';
		
		if($U[1]!="" AND $U[2]==""){$enlace.= $U[1]; }	
		if($U[1]=="" AND $U[2]!=""){$enlace.= $U[2]; }		
		
		$enlace.= '<br><span class="menor">';		
		if($U[0] > 1000000){$enlace.= 'Online'; }
		else{$enlace.= 'Inv. '.$U[0]; } 				
		$enlace.= '</span></a>';

											
		switch($periodo){
			
			case "mensual":
				$p = $U[1] - 1;
				$L[$p].= $enlace;
			break;
			
			case "r0t2":
				switch($U[2]){
					case "A": $L[0].= $enlace; break;
					case "B": $L[1].= $enlace; break;
				}
			break;			
			
			case "r0t4":
				if($idR==9){
					switch($U[2]){
						case "A": $L[0].= $enlace; break;
						case "B": $L[1].= $enlace; break;
						case "C": $L[2].= $enlace; break;
						case "D": $L[3].= $enlace; break;
					}			
				} //$idR==9
			break;
			
			
			case "r5t6":
				if($U[1] > 0){			
					
					if($idR == 3){
						$x=5;
						do{
							$p = $U[1] - $x; //echo " p: ".$p." - ";
							$x+= 5;
						}while($p>5);
						switch($p){
							case "1" :$L[3] = $enlace; break;
							case "2" :$L[4] = $enlace; break;
							case "3" :$L[0] = $enlace; break;
							case "4" :$L[1] = $enlace; break;
							case "5" :$L[2] = $enlace; break;
						}
						
					} // $idR == 3
				}else if($U[2]!=""){
					if($idR == 3){
						switch($U[2]){
							case "I": $L[5] = $enlace; break;
							case "II": $L[6] = $enlace; break;
							case "III": $L[7] = $enlace; break;
							case "IV": $L[8] = $enlace; break;
							case "V": $L[9] = $enlace; break;
							case "VI": $L[10] = $enlace; break;							
						}
					} // $idR == 3
				}
				
			break;	
		} // switch	
	
	} // for $i=0; 				
	
	//print_r($L);
	for($j=0; $j<$colum; $j++){
		$t.= '<td class="cen">'.$L[$j].'</td>'; //echo "t: ".$t;
	}
	//echo "t: ". $t; exit;
	return $t;
	
}



function inv_rt_mm($ium,$periodo,$colum){
	// $ium = inventario_unidad_mes
	$D = array(); // $D = vector datos
	$U = array(); // $U = unidad, puede ser revista o tomo
	$L = array(); // $L = linea
	$t = ""; // table;
	$enlace = "";
	
	
	if($colum > 0){
		for($i=0; $i < $colum; $i++){$L[$i]= ""; }				
	}
	
	
	if($ium != ""){
		$pos = strpos($ium, "|");
		if($pos !== false){$D = explode("|", $ium); }
		else{$D = array($ium); }	 
	} // $inv_rev_mm != ""
			
	for($i=0; $i < count($D); $i++){
		$U = explode("_", $D[$i]);  // $R: revista
				
		$enlace = '<a href="#" ';
		if($U[0] > 1000000){$enlace.= 'title="Online '; }
		else{$enlace.= 'title="Inv. '; } 
		$enlace.= $U[0].'" ';
		
		$enlace.= 'onclick="verTema(\''.$U[0].'\')">';
		$enlace.= $U[1].'<br><span class="menor">';					
		if($U[0] > 1000000){$enlace.= 'Online'; }
		else{$enlace.= 'Inv. '.$U[0]; } 				
		$enlace.= '</span></a>';
											
		switch($periodo){
			case "quincenal":					
				$p = $U[1] - 1;
				$L[$p] = $enlace;
			break;
			
			case "bimestral":
				if($U[2]==1 OR $U[2]==2){$L[0]=$enlace; }
				if($U[2]==3 OR $U[2]==4){$L[1]=$enlace; }
				if($U[2]==5 OR $U[2]==6){$L[2]=$enlace; }
				if($U[2]==7 OR $U[2]==8){$L[3]=$enlace; }
				if($U[2]==9 OR $U[2]==10){$L[4]=$enlace; }
				if($U[2]==11 OR $U[2]==12){$L[5]=$enlace; }
			break;
			case "trimestral":
				if($U[2] > 0 AND $U[2] <= 3){$L[0]=$enlace; }
				if($U[2] > 3 AND $U[2] <= 6){$L[1]=$enlace; }
				if($U[2] > 6 AND $U[2] <= 9){$L[2]=$enlace; }
				if($U[2] > 10 AND $U[2] <= 12){$L[3]=$enlace; }
			break;
			case "cuatrimestral":
				if($U[2] > 0 AND $U[2] <= 4){$L[0]=$enlace; }
				if($U[2] > 4 AND $U[2] <= 8){$L[1]=$enlace; }
				if($U[2] > 8 AND $U[2] <= 12){$L[2]=$enlace; }
			break;	
			
			case "r6t2":
				if($U[1] > 0){
					if($U[2]==1 OR $U[2]==2){$L[0]=$enlace; }
					if($U[2]==3 OR $U[2]==4){$L[1]=$enlace; }
					if($U[2]==5 OR $U[2]==6){$L[2]=$enlace; }
					if($U[2]==7 OR $U[2]==8){$L[3]=$enlace; }
					if($U[2]==9 OR $U[2]==10){$L[4]=$enlace; }
					if($U[2]==11 OR $U[2]==12){$L[5]=$enlace; }
				}
				
				if($U[1] == "A" OR $U[1]=="B"){				
					if($U[2] <= 6){$L[0]=$enlace; }
					if($U[2] > 6){$L[1]=$enlace; }
				}
			break;	
		} // switch	
	
	} // for $i=0; 				
	
	//print_r($L);
	for($j=0; $j<$colum; $j++){
		$t.= '<td class="cen">'.$L[$j].'</td>'; //echo "t: ".$t;
	}
	//echo "t: ". $t; exit;
	return $t;
	
}


/*****************************
*****************************/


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
