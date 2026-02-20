<?php
include("../../adodb/adodb.inc.php"); 
include("../../adodb/adodb-pager.inc.php");
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php

if($funcion=="nada"){echo ""; }

// *************************************************************
// SIGUIENTES
// *************************************************************
if($funcion=="siguientes"){
	$datos = explode(" ",$dato);
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = trim($query); //echo $query."<br>"; exit;
	$trans = array("\\" => "");
	$query =  strtr($query, $trans); 
			
	$lineas=""; $i=$desde; $cant="";
	
	//echo "mostrar: ".$mostrar." desde: ".$desde; //exit;
	
	$result = $db->SelectLimit($query, $mostrar, $desde) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); 
	if($cant>0){
		while(!$result->EOF){	
			$mfn = $result->fields['mfn']; 
			$inventario = $result->fields['inventario']; 
			$autor = $result->fields['autor'];  $autor = trim($autor); 
			$titulo = $result->fields['titulo'];  $titulo = trim($titulo); //echo "titulo: ".$titulo;
			$editorial = $result->fields['editorial'];
			$aaaa = $result->fields['aaaa'];
			$observaciones = $result->fields['observaciones'];
			$tomo = $result->fields['tomo'];
			$revista = $result->fields['revista']; 		
			$ubicacion = $result->fields['ubicacion']; 
			$tema_referencia = $result->fields['tema_referencia']; 
			$tema_referencia = trim($tema_referencia);
			$pagina = $result->fields['pagina']; 
			$paginas = $result->fields['paginas']; 
			$observacion = $result->fields['observacion'];
			$edicion = $result->fields['edicion'];
			$isbn = $result->fields['isbn'];
			// $origen = $result->fields['origen'];
			// $valor = $result-> fields['valor'];		
			$estado = $result-> fields['estado'];	
			$repetido = $result->fields['repetido']; $repetido = strtolower($repetido); 	
			$relaciona_a = $result->fields['relaciona_a']; 
			
// Según Campo de Búsqueda Resaltar y Mostrar campo arriba					
			//echo "campo: ".$campo;
			$abajo="";
			
		  	switch($campo){
				case "autor": $A = strtoupper($autor); //$A = autor resaltado					
					foreach($datos as $d){
						$d = preg_quote($d); 						
						$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A);
					}					
					$li = '<div class="dato"><label class="arriba">'.$A.'</label></div>';
					if($titulo!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($titulo).'</div>'; } 
					if($tema_referencia!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($tema_referencia).'</div>'; }
				break;
				
				case "tema": $Te = strtoupper($tema_referencia); //$Te = tema_referencia resaltado
					foreach($datos as $d){
						$d = preg_quote($d); 						
						$Te = preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te);
					}												
					$li = '<div class="dato"><label class="arriba">'.$Te.'</label></div>';
					if($titulo!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($titulo).'</div>'; }
					if($autor!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$autor.'</div>'; }
				break;
				
				case "titulo": $Ti = strtoupper($titulo); //$Ti = titulo resaltado
					foreach($datos as $d){
						$d = preg_quote($d); 						
						$Ti= preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti);
					}																
					$li = '<div class="dato"><label class="arriba">'.$Ti.'</label></div>';
					if($tema_referencia!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($tema_referencia).'</div>'; }
					if($autor!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$autor.'</div>'; }
				break;
				
				case "todo": $li = "";					
					if($titulo!=""){
						$Ti = strtoupper($titulo); //$Ti = titulo resaltado
						foreach($datos as $d){
							$d = preg_quote($d); 						
							$Ti = preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti);
						}																				
						$abajo.= '<div class="dato"><b>'.$Ti.'</b></div>'; 
					}
					if($autor!=""){ $A = strtoupper($autor); //$A = autor resaltado
						foreach($datos as $d){
							$d = preg_quote($d); 						
							$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A);
						}												
						$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$A.'</div>'; 
					}			
					if($tema_referencia!=""){
						$Te = ucwords($tema_referencia); //$Te = tema_referencia resaltado
						foreach($datos as $d){
							$d = preg_quote($d); 						
							$Te = preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te);
						}												
						$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.$Te.'</div>'; 
					}
				break;				
				
			}//switch($campo)			
// FIN Según Campo de Búsqueda Resaltar y Mostrar campo arriba				

// Datos restantes			
			$arriba = $li;
			$arriba.= $abajo;
			
			if($pagina!=""){$arriba.= '<div class="dato"><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pagina.'</label></div>';}		
	  
			$fila = '<label class="eti">Inv.:</label>&nbsp;<a href="error.php" onclick="buscar(\'inventario\',\''.$inventario.'\',\'1936\'); return false; ">'.$inventario.'</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
			
			$i++; //echo " ".$i." ";
			
			if(($aaaa=="0" OR $aaaa=="") AND $ubicacion==""){//Es temario. Solo la unidad lleva ano 
			   //Consultar datos de la unidad 
			    $linea=""; 				
				$unidad="";
				$queryU = "SELECT titulo, autor, tema_referencia, paginas, editorial, tomo, revista, edicion, aaaa, ubicacion FROM unidades ";
				$queryU.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			 	$queryU.= "WHERE inventario LIKE '".$inventario."') "; //echo $queryU.'<br>'; //exit;
			  	$resU = $db->_Execute($queryU) or die("Error: $queryU. " . $db->ErrorMsg());
			  	$canU= $resU->RecordCount();  //echo $canU; exit;			
			  	if($canU==1){					
					$ti = $resU->fields['titulo'];
					$au = $resU->fields['autor'];
					$tR = $resU->fields['tema_referencia'];
					$ps = $resU->fields['paginas'];					
					$ed1 = $resU->fields['editorial'];
					$ed2 = $resU->fields['edicion'];
					$to = $resU->fields['tomo'];
					$re = $resU->fields['revista'];
					$aa = $resU->fields['aaaa'];
					$ub = $resU->fields['ubicacion']; 
					$est = $resU->fields['estado'];					
				}//($canU==1)
			 }else{//((aaaa=="0" OR aaaa=="") AND ubicacion=="")
			 	$ti = ""; $au = ""; $tR = "";
				$ps = $paginas; $ed1 = $editorial; $ed2 = $edicion;
				$to = $tomo; $re = $revista; $aa = $aaaa;
				$ub = $ubicacion;  $est = $estado;
			 }//((aaaa=="0" OR aaaa=="") AND ubicacion=="")
			 // FIN  datos de la unidad
//******************************************************************
// Estado
//******************************************************************
			if($est==""){$est=$estado; }
			
			switch($est){
			  case "d": 
			  		$estad = "";
					$estad.= '<label class="eti"><span class="verde">Disponible:</span></label>';
					$estad.= '&nbsp;&nbsp;-&nbsp;&nbsp;';
					$estad.= '<a href="error.php" ';
					$estad.= 'onclick="agregaPres(\''.$mfn.'\',\''.$inventario.'\'); return false; ">';
					$estad.= 'Prestar</a>';  
			  break;
			  
			  case "p": $estad = '<label class="eti"><span class="naranja">Prestado</span></label>'; 
				  $queE = "SELECT * FROM uni_prestamos WHERE inventario LIKE '".$inventario."' ";
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_prestamo = $resE->fields['id_prestamo'];									
					  $fechaP = $resE->fields['fecha']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaP));
					  $estad.= '<span class="naranja">&nbsp;'.$fechaB.'</span>';
					  $apenom = $resE->fields['apenom'];
					  $estad.= '<span class="naranja">&nbsp;a:&nbsp;'.strtoupper($apenom).'</span>';
					  $domicilio = $resE->fields['domicilio'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$domicilio.'</span>';
					  $telefono = $resE->fields['telefono'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$telefono.'</span>';
				  }				
			  break;			  
			  
			  case "b": $estad = '<label class="eti"><span class="rojo">Dado de Baja:</span></label>'; 
				  $queE = "SELECT * FROM uni_bajas WHERE inventario LIKE '".$inventario."' "; 
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_baja = $resE->fields['id_baja'];				
					  $fechaB = $resE->fields['baja']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaB));
					  $estad.= '<span class="rojo">&nbsp;'.$fechaB.'</span>';
					  $motivo = $resE->fields['motivo'];
					  $estad.= '<label class="eti">&nbsp;-&nbsp;<span class="rojo">Motivo: </span></label><span class="rojo">'.$motivo."</span>";
				  }			
			  break;
			}
// FIN Estado	

// ******************************************************************
// Buscar Duplicados		
// ******************************************************************
			$vmfs=$mfn; $continua = "no"; $invs = "";	$duplicados = ""; $dupli = "";
					
			if($repetido=="s" OR $relaciona_a > 0){
			  $continua = "si"; $inv = $inventario;				
			  $rel_a = $relaciona_a; $rep = $repetido;			
			  do{//Recorrer hacia abajo
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE inventario LIKE '".$rel_a."' ";		 //echo $que; exit;
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf; }
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			
			}//($repetido=="s" OR $relaciona_a > 0)
			
			if($repetido=="s" OR $relaciona_a > 0){
			  $continua = "si"; $inv = $inventario;
			  $rel_a = $relaciona_a; $rep = $repetido;			
			  do{	//Recorrer hacia arriba					  
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE relaciona_a LIKE '".$inv."' ";				
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $mf==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf;}
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			
			}//($repetido=="s" OR $relaciona_a > 0)
			
			if($repetido=="s" OR $relaciona_a > 0){
			  $vmfs = trim($vmfs);
			  $v_mf = explode(" ",$vmfs);
			  $count = count($v_mf);
			  //foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } echo $mfn; exit;
			  for($k=0;$k<$count;$k++){
				$mf = $v_mf[$k];
				if($mf!=$mfn){
					$que = "SELECT inventario, estado FROM unidades ";
					$que.= "WHERE mfn LIKE '".$mf."' ";
					//$que.= "AND mfn NOT LIKE '".$mfn."' ";
					$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
					$in = $res->fields['inventario'];
					$est = $res->fields['estado'];
					$duplicado = linkDuplicado($in,$mf,$est);
					$duplicados.= $duplicado;
				}
			  }
			  $dupli = '<div class="dato">';
			  $dupli.= '<label class="eti">Duplicados</label><br>'.$duplicados.'</div>';						
			}//($repetido=="s" OR $relaciona_a > 0)
// FIN Buscar Duplicados		
			
			if($ti!=""){$unidad.= '<div class="dato"><b>'.strtoupper($ti).'</b></div>'; }
			if($au!=""){$unidad.= '<div class="dato">'.$au.'</div>'; }
			if($tR!=""){$tR = strtoupper($tR);
			$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$tR.'</label></div>'; }
			

			if($ps!=""){$fila.= '<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$ps.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($ed1!=""){$fila.= '<label>'.$ed1.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($ed2!=""){$fila.= '<label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$ed2.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($to!=""){$fila.= '<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$to.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($re!=""){$fila.= '<label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<label>'.$re.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($aa!=""){$fila.= '<label>'.$aa.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			$ub = trim($ub);
			if($ub!=""){
				if($ub=="R." OR $ub=="R"){
					$ub = "Sala de Lectura"; 
					$tipo = '<span class="verde">REVISTA:</span>';
				}else{$tipo = '<span class="verde">LIBRO:</span>'; }				
				$fila.= '<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label><span class="verde"><b>'.$ub.'</b></span>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';
			}
			 
			 
			 $fila = '<div class="dato">'.$fila.'</div>'; 
			 $navega = '<div class="navega">Resultado: '.$i.' de '.$total.'&nbsp;&nbsp;|&nbsp;&nbsp;';
			 $navega.= '<a href="#navigation" title="Subir">Subir</a></div>';	
			 $navega.= '<div class="dato">&nbsp;</div>';
			 $linea = $navega.$arriba;
			 $linea.= '<div class="dato">&nbsp;</div>';
			 $linea.= '<div class="dato" style="font-size:75%; font-weight:bold; ">'.$tipo.'</div>';
			 $linea.= $dupli;		
			 $linea.= '<div class="dato">'.$estad.'</div>';
			 $linea.= $unidad.$fila;
			 $linea.= '<div class="dato">&nbsp;</div>';			
			 $lineas.= $linea;
			
// FIN Datos restantes					
			
			$result->MoveNext();				  		  
		}//while(!$result->EOF)
	
	}else{//($cant>0)
		$lineas = "No existen coincidencias";
	}//($cant>0)
	$db->Close(); 
	$mostrados = $cant + $desde;
	echo utf8_encode($lineas."@@".$query."@@".$total."@@".$mostrados);
	
}



// *************************************************************
// BUSCAR
// *************************************************************
if($funcion=="buscar"){
	$i=0; $tema=""; $estad=""; $lineas = ""; $contador = 0; $tipo="";
	$query = ""; $cant = 0; $mostrados = 0;	
	
	$query = "SELECT * FROM unidades "; //echo $query; exit;
		
	if($campo!="inventario" AND $campo!="ubicacion"){
		$q = separar($dato,$campo);
	}	
	if($desde!="1936"){
		$queryA = " AND inventario IN (SELECT inventario ";
		$queryA.= "FROM unidades WHERE aaaa >= '".$desde."') ";	
	}else{$queryA = ""; }
//Armar query
	switch($campo){
		case "inventario": //buscar los datos de la unidad
			$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			$query.= "WHERE inventario LIKE '".$dato."') "; break;		
		case "ubicacion":
			$query.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			$query.= "WHERE (ubicacion LIKE '".$dato.".') "; 
			$query.= "OR (ubicacion LIKE '".$dato."')) "; break;		
		case "autor":	
			$query.= $q;
			$query.= $queryA;
			$query.= " ORDER BY inventario DESC "; 			
			break;		
		case "titulo":	
			$query.= $q; 
			$query.= $queryA;  
			$query.= " ORDER BY inventario DESC "; break;					
		case "tema":	
			$query.= $q; 
			$query.= $queryA;  
			$query.= " ORDER BY inventario DESC "; break;			
		case "todo": //autor, titulo, tema		
			$query.= $q; 
			$query.= $queryA;  
			$query.= " ORDER BY inventario DESC "; break;			
	} //echo $query; exit;		
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$r = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$total = $r->RecordCount(); 
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, 0) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); //echo $mostrar; exit;
	$c = $cant;	
	if($cant>0){
		while(!$result->EOF){		
		  $mfn = $result->fields['mfn']; //echo $mfn.'<br>'; 
		  $inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
		  $autor = $result->fields['autor']; 
		  $titulo = $result->fields['titulo']; 
		  $editorial = $result->fields['editorial'];
		  $aaaa = $result->fields['aaaa'];
		  $observaciones = $result->fields['observaciones'];
		  $tomo = $result->fields['tomo'];
		  $revista = $result->fields['revista']; 		
		  $ubicacion = $result->fields['ubicacion']; //echo $ubicacion; exit;
		  $tema_referencia = $result->fields['tema_referencia']; 
		  $pagina = $result->fields['pagina']; // echo $pagina; exit;
		  $paginas = $result->fields['paginas']; //echo $paginas; exit;
		  $observacion = $result->fields['observacion'];
		  $edicion = $result->fields['edicion'];
		  $isbn = $result->fields['isbn'];
		 // $origen = $result->fields['origen'];
		 // $valor = $result-> fields['valor'];		
		  $estado = $result-> fields['estado'];	
		  $repetido = $result->fields['repetido']; $repetido = strtolower($repetido); 	
		  $relaciona_a = $result->fields['relaciona_a'];


// ******************************************************************
// Buscar Duplicados		
// ******************************************************************
			$vmfs=$mfn; $continua = "no"; $invs = "";	$duplicados = ""; $dupli = "";
					
			if($repetido=="s" OR $relaciona_a > 0){
			  $continua = "si"; $inv = $inventario;				
			  $rel_a = $relaciona_a; $rep = $repetido;			
			  do{//Recorrer hacia abajo
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE inventario LIKE '".$rel_a."' ";		 //echo $que; exit;
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf; }
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			
			}//($repetido=="s" OR $relaciona_a > 0)
			
			if($repetido=="s" OR $relaciona_a > 0){
			  $continua = "si"; $inv = $inventario;
			  $rel_a = $relaciona_a; $rep = $repetido;			
			  do{	//Recorrer hacia arriba					  
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE relaciona_a LIKE '".$inv."' ";				
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $mf==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf;}
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			
			}//($repetido=="s" OR $relaciona_a > 0)
			
			if($repetido=="s" OR $relaciona_a > 0){
			  $vmfs = trim($vmfs);
			  $v_mf = explode(" ",$vmfs);
			  $count = count($v_mf);
			  //foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } echo $mfn; exit;
			  for($j=0;$j<$count;$j++){
				$mf = $v_mf[$j];
				if($mf!=$mfn){
					$que = "SELECT inventario, estado FROM unidades ";
					$que.= "WHERE mfn LIKE '".$mf."' ";
					//$que.= "AND mfn NOT LIKE '".$mfn."' ";
					$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
					$in = $res->fields['inventario'];
					$est = $res->fields['estado'];
					$duplicado = linkDuplicado($in,$mf,$est);
					$duplicados.= $duplicado;
				}
			  }
			  $dupli = '<div class="dato">';
			  $dupli.= '<label class="eti">Duplicados</label><br>'.$duplicados.'</div>';						
			}//($repetido=="s" OR $relaciona_a > 0)
// Fin Duplicados

// ******************************************************************		  
// BUSCAR POR AUTOR, TEMA, TITULO, TODO
// ******************************************************************
		  if($campo=="todo" OR $campo=="autor" OR $campo=="tema" OR $campo=="titulo"){
		  	  $datos = explode(" ",$dato);
			  $unidad=""; $fila = ""; $li = "";
			  $autor = trim($autor);
			  $titulo = trim($titulo);
			  $tema_referencia = trim($tema_referencia);
			  $abajo = ""; $abajo1 = ''; $abajo2 = ''; 
			  switch($campo){
				case "autor": 
					$A = strtoupper($autor); //$A = autor resaltado					
					foreach($datos as $d){
						$d = preg_quote($d); 						
						$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A);
					}					
					$li = '<div class="dato"><label class="arriba">'.$A.'</label></div>';
					if($titulo!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($titulo).'</div>'; }
					if($tema_referencia!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($tema_referencia).'</div>'; }
				break;
				
				case "tema":
					$Te = strtoupper($tema_referencia); //$Te = tema_referencia resaltado
					foreach($datos as $d){
						$d = preg_quote($d); 						
						$Te = preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te);
					}												
					$li = '<div class="dato"><label class="arriba">'.$Te.'</label></div>';
					if($titulo!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($titulo).'</div>'; }
					if($autor!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$autor.'</div>'; }
				break;
				
				case "titulo": 
					$Ti = strtoupper($titulo); //$Ti = titulo resaltado
					foreach($datos as $d){
						$d = preg_quote($d); 						
						$Ti= preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti);
					}																
					$li = '<div class="dato"><label class="arriba">'.$Ti.'</label></div>';
					if($tema_referencia!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($tema_referencia).'</div>'; }
					if($autor!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$autor.'</div>'; }
				break;
				
				case "todo": 
					$li = "";					
					if($titulo!=""){
						$Ti = strtoupper($titulo); //$Ti = titulo resaltado
						foreach($datos as $d){
							$d = preg_quote($d); 						
							$Ti = preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti);
						}																				
						$abajo.= '<div class="dato"><b>'.$Ti.'</b></div>'; 
					}
					if($autor!=""){
						$A = strtoupper($autor); //$A = autor resaltado
						foreach($datos as $d){
							$d = preg_quote($d); 						
							$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A);
						}												
						$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$A.'</div>'; 
					}			
					if($tema_referencia!=""){
						$Te = ucwords($tema_referencia); //$Te = tema_referencia resaltado
						foreach($datos as $d){
							$d = preg_quote($d); 						
							$Te = preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te);
						}												
						$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.$Te.'</div>'; 
					}
				break;
			}//switch($campo)
			
			$arriba = $li;
			$arriba.= $abajo;
			
			if($pagina!=""){$arriba.= '<div class="dato"><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pagina.'</label></div>';}			
			  
			$fila = '<label class="eti">Inv.:</label>&nbsp;<a href="error.php" onclick="buscar(\'inventario\',\''.$inventario.'\',\'1936\'); return false; ">'.$inventario.'</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
			  
			$i++; //echo $i;
			if(($aaaa=="0" OR $aaaa=="") AND $ubicacion==""){//Es temario. Solo la unidad lleva ano 

//Consultar datos de la unidad 
			    $linea=""; 				
				$queryU = "SELECT titulo, autor, tema_referencia, paginas, editorial, tomo, revista, edicion, aaaa, ubicacion FROM unidades ";
				$queryU.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
			 	$queryU.= "WHERE inventario LIKE '".$inventario."') "; //echo $queryU.'<br>'; //exit;
			  	$resU = $db->_Execute($queryU) or die("Error: $queryU. " . $db->ErrorMsg());
			  	$canU= $resU->RecordCount();  //echo $canU; exit;			
			  	if($canU==1){					
					$ti = $resU->fields['titulo'];
					$au = $resU->fields['autor'];
					$tR = $resU->fields['tema_referencia'];
					$ps = $resU->fields['paginas'];					
					$ed1 = $resU->fields['editorial'];
					$ed2 = $resU->fields['edicion'];
					$to = $resU->fields['tomo'];
					$re = $resU->fields['revista'];
					$aa = $resU->fields['aaaa'];
					$ub = $resU->fields['ubicacion']; 			
					$es = $result-> fields['estado'];			
				}//($canU==1)
			 }else{//((aaaa=="0" OR aaaa=="") AND ubicacion=="")
			 	$ti = ""; $au = ""; $tR = "";
				$ps = $paginas; $ed1 = $editorial; $ed2 = $edicion;
				$to = $tomo; $re = $revista; $aa = $aaaa;
				$ub = $ubicacion; $es = $estado;
			 }//((aaaa=="0" OR aaaa=="") AND ubicacion=="")			 
			 
			if($ti!=""){$unidad.= '<div class="dato"><b>'.strtoupper($ti).'</b></div>'; }
			if($au!=""){$unidad.= '<div class="dato">'.$au.'</div>'; }
			if($tR!=""){$tR = strtoupper($tR);
			$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$tR.'</label></div>'; }		
			
			 if($dupli!=""){$unidad.= $dupli; }
		  
//******************************************************************
// ESTADO
//******************************************************************
			switch($estado){
			  case "d": 
			  		$estad = "";
					$estad.= '<label class="eti"><span class="verde">Disponible:</span></label>';
					$estad.= '&nbsp;&nbsp;-&nbsp;&nbsp;';
					$estad.= '<a href="error.php" ';
					$estad.= 'onclick="agregaPres(\''.$mfn.'\',\''.$inventario.'\'); return false; ">';
					$estad.= 'Prestar</a>';  
			  break;
			  
			  case "p": $estad = '<label class="eti"><span class="naranja">Prestado</span></label>'; 
				  $queE = "SELECT * FROM uni_prestamos WHERE inventario LIKE '".$inventario."' ";
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_prestamo = $resE->fields['id_prestamo'];									
					  $fechaP = $resE->fields['fecha']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaP));
					  $estad.= '<span class="naranja">&nbsp;'.$fechaB.'</span>';
					  $apenom = $resE->fields['apenom'];
					  $estad.= '<span class="naranja">&nbsp;a:&nbsp;'.strtoupper($apenom).'</span>';
					  $domicilio = $resE->fields['domicilio'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$domicilio.'</span>';
					  $telefono = $resE->fields['telefono'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$telefono.'</span>';
				  }				
			  break;			  
			  
			  case "b": $estad = '<label class="eti"><span class="rojo">Dado de Baja:</span></label>'; 
				  $queE = "SELECT * FROM uni_bajas WHERE inventario LIKE '".$inventario."' "; 
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_baja = $resE->fields['id_baja'];				
					  $fechaB = $resE->fields['baja']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaB));
					  $estad.= '<span class="rojo">&nbsp;'.$fechaB.'</span>';
					  $motivo = $resE->fields['motivo'];
					  $estad.= '<label class="eti">&nbsp;-&nbsp;<span class="rojo">Motivo: </span></label><span class="rojo">'.$motivo."</span>";
				  }			
			  break;
			}
// FIN ESTADO
			
			 if($estad!=""){$unidad.= '<div class="dato">'.$estad.'</div>'; }
			
				
			if($ps!=""){$fila.= '<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$ps.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($ed1!=""){$fila.= '<label>'.$ed1.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($ed2!=""){$fila.= '<label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$ed2.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($to!=""){$fila.= '<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$to.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($re!=""){$fila.= '<label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<label>'.$re.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			if($aa!=""){$fila.= '<label>'.$aa.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';}
			$ub = trim($ub);
			if($ub!=""){
				if($ub=="R." OR $ub=="R"){
					$ub = "Sala de Lectura"; 
					$tipo = '<span class="verde">REVISTA:</span>';
				}else{$tipo = '<span class="verde">LIBRO:</span>'; }
				$fila.= '<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label><span class="verde"><b>'.$ub.'</b></span>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;</label>';
			}
			 			 
			$fila = '<div class="dato">'.$fila.'</div>'; 
			$navega = '<div class="navega">Resultado: '.$i.' de '.$total.'&nbsp;&nbsp;|&nbsp;&nbsp;';
			$navega.= '<a href="#navigation" title="Subir">Subir</a></div>';	
			$navega.= '<div class="dato">&nbsp;</div>';
			$linea = $navega.$arriba;
			$linea.= '<div class="dato">&nbsp;</div>';
			$linea.= '<div class="dato" style="font-size:75%; font-weight:bold; ">'.$tipo.'</div>';
			$linea.= $unidad.$fila.'<div class="dato">&nbsp;</div>';	
			$lineas.= $linea;					
		  }//($campo=="todo" OR $campo=="autor" OR $campo=="tema" OR $campo=="titulo")
// Fin

// ******************************************************************		  
// BUSCAR POR INVENTARIO O UBICACION  
// ******************************************************************
		  if($campo=="inventario" OR $campo=="ubicacion"){
			  $unidad = ""; $fila="";

// ******************************************************************
// Buscar Duplicados		
// ******************************************************************
/*			$vmfs=$mfn; $continua = "no"; $invs = "";	$duplicados = ""; $dupli = "";
					
			if($repetido=="s" OR $relaciona_a > 0){
			  $continua = "si"; $inv = $inventario;				
			  $rel_a = $relaciona_a; $rep = $repetido;			
			  do{//Recorrer hacia abajo
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE inventario LIKE '".$rel_a."' ";		 //echo $que; exit;
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $inv==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf; }
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			
			}//($repetido=="s" OR $relaciona_a > 0)
			
			if($repetido=="s" OR $relaciona_a > 0){
			  $continua = "si"; $inv = $inventario;
			  $rel_a = $relaciona_a; $rep = $repetido;			
			  do{	//Recorrer hacia arriba					  
				$que = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
				$que.= "WHERE relaciona_a LIKE '".$inv."' ";				
				$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());				
				$inv = $res->fields['inventario'];
				$mf = $res->fields['mfn'];
				if($inv=="0" OR $mf==""){$inv=""; $mf="";}
				else{
					if($vmfs==""){$vmfs = $mf; }
					else{$vmfs.= " ".$mf;}
				}
				$rep = $res->fields['repetido']; $repetido = strtolower($repetido);
				$rel_a = $res->fields['relaciona_a'];
				if($rep=="s" OR $rel_a > 0){$continua = "si";}
				else{$continua = "no"; } 									
			  }while($continua=="si");			
			}//($repetido=="s" OR $relaciona_a > 0)
			
			if($repetido=="s" OR $relaciona_a > 0){
			  $vmfs = trim($vmfs);
			  $v_mf = explode(" ",$vmfs);
			  $count = count($v_mf);
			  //foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } echo $mfn; exit;
			  for($i=0;$i<$count;$i++){
				$mf = $v_mf[$i];
				if($mf!=$mfn){
					$que = "SELECT inventario, estado FROM unidades ";
					$que.= "WHERE mfn LIKE '".$mf."' ";
					//$que.= "AND mfn NOT LIKE '".$mfn."' ";
					$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
					$in = $res->fields['inventario'];
					$est = $res->fields['estado'];
					$duplicado = linkDuplicado($in,$mf,$est);
					$duplicados.= $duplicado;
				}
			  }
			  $dupli = '<div class="dato">';
			  $dupli.= '<label class="eti">Duplicados</label><br>'.$duplicados.'</div>';						
			}//($repetido=="s" OR $relaciona_a > 0)
// Fin Duplicados
*/

			  if($titulo!=""){$unidad.= '<div class="titulo">'.strtoupper($titulo).'</div>'; }
			  if($autor!=""){
				$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$autor.'</label></div>'; }
			  if($tema_referencia=""){$tema_referencia = strtoupper($tema_referencia);
				$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$tema_referencia.'</label></div>'; }
			  
			  if($editorial!=""){
				  $unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$editorial.'</label></div>';}	
			  if($revista!=""){
				  $unidad.= '<div class="dato"><label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<label>'.$revista.'</label></div>';}
			  if($edicion!="" AND $edicion!="0"){
				  $unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';}
			  if($isbn!=""){
				  $unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isbn.'</label></div>';}
			  if($observacion!=""){
				  $unidad.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$observacion.'</label></div>';}			
				  
			  if($dupli!=""){$unidad.= $dupli; }
			  
//******************************************************************
// ESTADO
//******************************************************************
			switch($estado){
			  case "d": 
			  		$estad = "";
					$estad.= '<label class="eti"><span class="verde">Disponible:</span></label>';
					$estad.= '&nbsp;&nbsp;-&nbsp;&nbsp;';
					$estad.= '<a href="error.php" ';
					$estad.= 'onclick="agregaPres(\''.$mfn.'\',\''.$inventario.'\'); return false; ">';
					$estad.= 'Prestar</a>';  
			  break;
			  
			  case "p": $estad = '<label class="eti"><span class="naranja">Prestado</span></label>'; 
				  $queE = "SELECT * FROM uni_prestamos WHERE inventario LIKE '".$inventario."' ";
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_prestamo = $resE->fields['id_prestamo'];									
					  $fechaP = $resE->fields['fecha']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaP));
					  $estad.= '<span class="naranja">&nbsp;'.$fechaB.'</span>';
					  $apenom = $resE->fields['apenom'];
					  $estad.= '<span class="naranja">&nbsp;a:&nbsp;'.strtoupper($apenom).'</span>';
					  $domicilio = $resE->fields['domicilio'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$domicilio.'</span>';
					  $telefono = $resE->fields['telefono'];
					  $estad.= '<span class="naranja">&nbsp;-&nbsp;'.$telefono.'</span>';
				  }				
			  break;			  
			  
			  case "b": $estad = '<label class="eti"><span class="rojo">Dado de Baja:</span></label>'; 
				  $queE = "SELECT * FROM uni_bajas WHERE inventario LIKE '".$inventario."' "; 
				  $resE = $db->Execute($queE) or die("Error: $queE. " . $db->ErrorMsg());
				  $canE= $resE->RecordCount(); // echo $can; exit;
				  if($canE>0){
					  $id_baja = $resE->fields['id_baja'];				
					  $fechaB = $resE->fields['baja']; $fechaB = date("d/m/Y H:i:s", strtotime($fechaB));
					  $estad.= '<span class="rojo">&nbsp;'.$fechaB.'</span>';
					  $motivo = $resE->fields['motivo'];
					  $estad.= '<label class="eti">&nbsp;-&nbsp;<span class="rojo">Motivo: </span></label><span class="rojo">'.$motivo."</span>";
				  }			
			  break;
			}
// FIN ESTADO

			$unidad.= '<div id="estado_'.$mfn.'_'.$inventario.'" class="dato">'.$estad.'</div>';		
			  					  
			  $fila.='<label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$inventario.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';	  
			  if($aaaa!=""){
				  $fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaaa.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>'; }			  
			  if($tomo!=""){
				  $fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tomo.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';	}
			  $paginas = trim($paginas);
			  if($paginas!="0" AND $paginas!=""){//$pags="-";}
				  $fila.='<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$paginas.'&nbsp;&nbsp;|&nbsp;&nbsp;</label>';
			  }
				  
			  
			  $ubicacion=trim($ubicacion); //echo $ubi; exit;	
			  if($ubicacion!=""){
				  $ini = '<div class="tipo">';
				  $fin = '</div>';
				  if($ubicacion=="R." OR $ubicacion=="R"){
					  $unidad=$ini."REVISTA".$fin.$unidad;
					  $ubicacion = "Sala de Lectura";
				  }else{$unidad=$ini."LIBRO".$fin.$unidad; }
			  }
			  
			  $fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label class="verde"><b>'.$ubicacion.'</b></label>';
			 // $unidad.= $fila;
			  $unidad.= '<div class="dato">'.$fila.'</div>';	

// ******************************************************************
// BUSCAR TEMARIO
// ******************************************************************			  			  
			  $temas="";
			  $que = "SELECT mfn, autor, titulo, observaciones, tema_referencia, pagina FROM unidades ";
			  $que.= "WHERE inventario LIKE '".$inventario."' ";
			  $que.= "AND mfn>(SELECT MIN(mfn) FROM unidades WHERE inventario LIKE '".$inventario."') ";
			  $que.= "ORDER BY pagina ASC "; //echo $query; //exit;			  
			  $res = $db->Execute($que) or die("Error: $que. " . $db->ErrorMsg());
			  $can= $res->RecordCount(); // echo $can; exit;
			
			  if($can > 0){
				while(!$res->EOF){	
				  $mf = $res->fields['mfn']; 
				  $aut = $res->fields['autor'];
				  $tit = $res->fields['titulo'];
				  $obs = $res->fields['observaciones'];
				  $temR = $res->fields['tema_referencia'];
				  $pag = $res->fields['pagina']; 				  
				   
				  $fila=''; $n++;
				  
				  $tema = '<div class="navega2">'.$n.' de 10&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;<a href="#navigation" title="Subir"><u>Subir</u></a></div>';				  
				  $tema.='<div class="dato">&nbsp;</div>';
				  
				  if($tit!=""){
					  $tema.= '<div class="dato"><label class="mayor">'.strtoupper($tit).'</label></div>';}
					  
				  if($temR!=""){$temR=strtolower($temR);
					  $tema.= '<div class="dato"><label class="eti">Tema:</label>&nbsp;&nbsp;<label class="tRef">'.ucwords($temR).'</label></div>';}
					  
				  if($obs!=""){
					  $tema.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obs.'</label></div>'; }
					  
				  if($aut!=""){$link="";
					  //separar autores;
					  $aut = trim($aut);
					  $vAu = explode(";",$aut);
					  $lon = count($vAu); 
					  for($j=0;$j<$lon;$j++){
						  $au = $vAu[$j]; 
						  $au = trim($au); 
						  $link.= '<a href="error.php" onclick="buscar(\'autor\',\'';
						  $link.= $au; 
						  $link.= '\',\'1936\'); return false; ">';
						  $link.= $au; 
						  $link.= '</a><b>&nbsp;&nbsp;|&nbsp;&nbsp;</b>'; //echo $link; exit;
					  } //echo $link; exit;
					  $fila.= '<label class="eti">Autor:</label>&nbsp;&nbsp;<label>';
					  $fila.= $link;
					  $fila.= '</label>'; //echo $fila; exit;
				  }
				  if($pag!=""){
					  $fila.= '<label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pag.'</label>'; }
				  $tema.= '<div class="dato">'.$fila.'</div>';
				  $tema.= '<div class="dato">&nbsp;</div>';
				  $temas.= $tema;
				  
				  $res->MoveNext();
				}//while
				$temas = '<div class="dato">&nbsp;</div><div class="tiTem">Temario/s: '.$can.' Encontrados</div>' . $temas;
			  }//($can > 0)		  
	//Fin Temario
			  
			  	$lineas = $unidad.$temas;
		  }//($campo=="inventario" OR $campo=="ubicacion")
// Fin Buscar por Inventario
		  		  
		  $result->MoveNext();
		}//while(!$result->EOF){
			
	}else{//($cant>0)
		$lineas = "No existen coincidencias";
	}//($cant>0)
	$db->Close(); 
	echo utf8_encode($lineas)."@@".$query."@@".$total."@@".$cant;
}


function separar($s,$c){//$s= string, cadena; $c=campo para armar sql	
	$s = trim($s);
	$que = '  ';
	$por = ' ';
	while(strpos($s,"  ")){$s= str_replace($que,$por,$s); }
	$v = explode(" ",$s);
	$ln = count($v);
	$sql = "";	
	switch($c){
		case "autor":
		  $sql.= "WHERE (autor LIKE '".$v[0]."%' OR autor LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= "AND ";
			$sql.= "(autor LIKE '".$v[$i]."%' OR autor LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "titulo": 
		  $sql.= "WHERE (titulo LIKE '".$v[0]."%' OR titulo LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= " AND ";
			$sql.= "(titulo LIKE '".$v[$i]."%' OR titulo LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "tema": 
          $sql.= "WHERE (tema_referencia LIKE '".$v[0]."%' OR tema_referencia LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= " AND ";
			$sql.= "(tema_referencia LIKE '".$v[$i]."%' OR tema_referencia LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "todo":
		  $sql.= "WHERE (CONCAT";
		  $sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
			$sql.= "AND (CONCAT";
			$sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[$i]."%') ";			
		  }//for		
		break;
	} //echo $sql; exit;		
	return $sql;
}


function armaUnidad($mfn,$inv,$aut,$tit,$editorial,$aaa,$obss,$tom,$rev,$ubi,$temR,$pag,$dup,$pags,$obs,$edicion,$isb,$estado){
	//echo $rel_a; exit; 
	//echo $estado; exit;
	
	
	$unidad = ""; $fila="";
	
	if($tit!=""){$unidad.= '<div class="titulo">'.strtoupper($tit).'</div>'; }
	if($aut!=""){
		$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>'; }
	if($temR!=""){$temR = strtoupper($temR);
		$unidad.= '<div class="dato"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temR.'</label></div>'; }
	if($editorial!=""){
		$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$editorial.'</label></div>';}	
	if($rev!=""){
		$unidad.= '<div class="dato"><label class="eti">N&deg; Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label></div>';}
	if($edicion!="" AND $edicion!="0"){
		$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';}
	if($isb!=""){
		$unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isb.'</label></div>';}
	if($obss!=""){
		$unidad.= '<div class="dato"><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obss.'</label></div>';}
	
	
	if($dup!="" AND $dup!="0"){$unidad.= $dup; }
	
	if($estado!=""){
		$estad = linkEstado($inv, $mfn);
		$unidad.='<div id="estado_'.$mfn.'_'.$inv.'" class="dato">'.$estad.'</div>';
	} 
	
	$fila.='<label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$inv.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	
	if($aaa!=""){
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	}
	
	if($tom!=""){
		$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	}
	
	$pags = trim($pags);
	if($pags!="0" AND $pags!=""){//$pags="-";}
		$fila.='<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$pags.'&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';
	}
	
	$ubi=trim($ubi); //echo $ubi; exit;	
	if($ubi!=""){
		$ini = '<div class="tipo">';
		$fin = '</div>';
		if($ubi=="R." OR $ubi=="R"){
			$unidad=$ini."REVISTA".$fin.$unidad;
			$ubi = "Sala de Lectura";
		}else{$unidad=$ini."LIBRO".$fin.$unidad; }
	}
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label><span class="verde"><b>'.$ubi.'</b></span>&nbsp;&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;&nbsp;</label>';	
		
	
	$unidad.= '<div class="dato">'.$fila.'</div>';
	
	

	return $unidad.'<div class="dato" ><label class="eti">&nbsp;</label>&nbsp;</div>';
	
}


function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs,$canT,$t){
	$tema='';
	$navega = '<div class="navega">Tema: '.$t.' de '.$canT.'&nbsp;&nbsp;|&nbsp;&nbsp;';
	$navega.= '<a href="#navigation" title="Subir">Subir</a></div>';
	$tema.=$navega;
	$tema.= '<br>';
	$fila=''; $fi='<div class="tema">';
	
	if($tit!=""){
		$tema.= '<div class="temas">';
		$tema.= '<div class="tema"><label class="mayor">'.strtoupper($tit).'</label></div>';
	}
	if($temRef!=""){$temRef=strtolower($temRef);
		$fila.= '<div class="tema"><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label class="tRef">'.ucwords($temRef).'</label></div>';
	}
	if($aut!=""){$link='';
		//separar autores;
		//Sacar los punto del string aut
		while(strpos($aut, '.') !== false)
		$aut = str_replace('.', '', $aut); 
		//Sacar las comas del string aut
		while(strpos($aut, ',') !== false)
    	$aut = str_replace(',', '', $aut); 
		
		$aut = trim($aut);
		$vAu = explode(";",$aut);
		$lon = count($vAu); //echo $lon; exit;
		for($j=0;$j<$lon;$j++){
			$au = $vAu[$j]; 
			$au = trim($au); 
			$link.= '<a href="error.php" onclick="buscar(\'autor\',\'';
			$link.= $au; //echo $link; exit;
			$link.= '\',\'1936\'); return false; ">';
			$link.= $au; 
			$link.= '</a><b>&nbsp;&nbsp;|&nbsp;&nbsp;</b>'; //echo $link; exit;
		} //echo $link; exit;
		$fi.= '<label class="eti">Autor:</label>&nbsp;&nbsp;<label>';
		$fi.= $link;
		$fi.= '</label>'; //echo $fila; exit;
	}
	if($pag!=""){
		$fi.= '<label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pag.'</label><b>&nbsp;&nbsp;|&nbsp;&nbsp;</b>';
	}
	
	$fila.= $fi.'</div>';
	
	if($obs!=""){
		$fila.= '<label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obs.'</label><b>&nbsp;&nbsp;|&nbsp;&nbsp;</b>';
	}
		
	if($fila!=""){
		$fila.= '<div class="tema">&nbsp;</div>';
		$fila.= '</div>';
	}
	
	$tema.= $fila;	
	
	
	
	//$tema.='<div class="dato"><hr></div>';
	
	return $tema;
	
}

function linkDuplicado($in,$mf,$est){	
	switch($est){
		case "d": $estado = "Disponible"; break;
		case "p": $estado = "Prestado"; break;
		case "b": $estado = "Baja"; break;
		default: $estado=""; break;
	}
	$link = '&nbsp;&nbsp;&nbsp;<a href="error.php" onclick="buscar(\'inventario\',\''.$in.'\',\'1936\'); return false; ">Invent.: '.$in;
	$link.= ' estado: '.$estado.'</a><br> ';
	return $link;	
}

function armaLinea($campo,$mfn,$inv,$aut,$tit,$temR,$i,$cant,$estado,$pag,$ubi,$aaa){		
	$li = "";
	$aut = trim($aut);
	$tit = trim($tit);
	$temR = trim($temR);
	$abajo = "";
	$abajo1 = ''; //$abajo1 = '<span class="arriba">';
	$abajo2 = ''; //'</span>';
	switch($campo){
		case "autor": 
			$li.= trim($aut);	
			if($tit!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($tit).'</div>'; }
			if($temR!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($temR).'</div>'; }
		break;
		
		case "tema": $li.= strtoupper($temR);	
			if($tit!=""){$abajo.= '<div class="dato"><label class="eti">T&iacute;tulo:&nbsp;&nbsp;</label>'.strtoupper($tit).'</div>'; }
			if($aut!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$aut.'</div>'; }
		break;
		
		case "titulo": $li.= strtoupper($tit);							
			if($temR!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($temR).'</div>'; }
			if($aut!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$aut.'</div>'; }
		break;
		
		case "todo": 
			if($tit!=""){$abajo.= '<div class="dato"><label class="eti">'.strtoupper($tit).'</label></div>'; }
			if($aut!=""){$abajo.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$aut.'</div>'; }			
			if($temR!=""){$abajo.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.ucwords($temR).'</div>'; }
		break;
	}	
	
	$navega = '<div class="navega">Resultado: '.$i.' de '.$cant.'&nbsp;&nbsp;|&nbsp;&nbsp;';
	$navega.= '<a href="#navigation" title="Subir">Subir</a></div>';	 
	
	//$link1 = '<a id="li'.$i.'" href="#" >';
	//$link2 = '</a>';
	$arriba = '<div class="dato"><label class="arriba">'.$li.'</label></div>';	
	
	if($estado!=""){
		if($estado=="d"){
			$estado=linkEstado($inv, $mfn);
			$abajo.= '<div id="estado_'.$mfn.'_'.$inv.'" class="dato"><label class="eti"><span class="rojo">'.$estado.'</span></label></div>';
		}
	}
	
	$fila = "";
	if($inv!=""){
		$fila.= '<label class="eti">Inv. n&deg;:</label>&nbsp;<a href="error.php" onclick="buscar(\'inventario\',\''.$inv.'\',\'1936\'); return false; ">'.$inv.'</a>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
	}
	if($aaa!=""){
		$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;'.$aaa.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
	}
	if($pag!="" AND $pag!="0"){
		$fila.= '<label class="eti">P&aacute;g.:</label>&nbsp;'.$pag.'&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
	}
	if($ubi!=""){
		if($ubi=="R" OR $ubi=="R."){$ubi="Sala de Lectura"; $tipo="Revista"; }
		else{$tipo="Libro"; }
		//$fila.= '<label class="eti">'.$tipo.'</label>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';
		$fila.= '<label class="eti">Ubicaci&oacute;n:</label>&nbsp;<span class="verde"><b>'.$ubi.'</b></span>&nbsp;&nbsp;<b>|</b>&nbsp;&nbsp;';		
	}
	
	
	if($fila!=""){$fila='<div class="dato">'.$fila.'</div>'; }
	
	$abajo.= $fila;	
	$linkVer="";
	//$linkVer = '<div class="ver"><a id="liV'.$i.'" href="#" onclick="buscarUT(\''.$mfn.'\',\''.$inv.'\',\''.$i.'\');  ">M&aacute;s</a></div>';
	
	$vacio = '<div class="dato">&nbsp;</div>';
	$linea = $arriba.$abajo;
	$linea = '<div id="d'.$i.'" class="registro">'.$linea.$vacio.'</div>';	
	$linea = $navega.$linea.$linkVer;
	return $linea;	
}

function linkEstado($inv, $mfn){
	$linea = "";
	$linea.= '<label class="eti"><span class="verde">Disponible:</span></label>';
	$linea.= '&nbsp;&nbsp;-&nbsp;&nbsp;';
	$linea.= '<a href="error.php" ';
	$linea.= 'onclick="agregaPres(\''.$mfn.'\',\''.$inv.'\'); return false; ">';
	$linea.= 'Prestar</a>';
	return $linea;
	
}
function highlightWords($text, $datos, $colors=null)
{
	    $words = explode(" ",$datos);
        if(is_null($colors) || !is_array($colors)){
        	$colors = array('yellow', 'pink', 'green');
        }

        $i = 0;
        /*** the maximum key number ***/
        $num_colors = max(array_keys($colors));

        /*** loop of the array of words ***/
        foreach ($words as $word)
        {
                /*** quote the text for regex ***/
                $word = preg_quote($word); //echo "word: ".$word."<br>"; exit;
                /*** highlight the words ***/
                //$text = preg_replace("/\b($word)\b/i", '<span class="highlight_'.$colors[$i].'">\1</span>', $text);
				$text = preg_replace("/($word)/i", '<span class="highlight_'.$colors[$i].'">\1</span>', $text);
				//echo "text: ".$text."<br>"; exit;
                if($i==$num_colors){ $i = 0; } else { $i++; }
        }
        /*** return the text ***/
        return $text;
}

?>
