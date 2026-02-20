<?php
/*
	$datos = explode(" ",$dato);
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = trim($query);
	$lineas = "";
	$i=$desde;
	
	$trans = array("\\" => "");
	$query =  strtr($query, $trans); 
	//$query = preg_quote($query);
	//$query = quotemeta($query);
	//echo $mostrar; echo "desde: ".$desde."<br>".$query."<br>"; //exit;
	//$query = preg_replace ("\'", "\\\"", $query);
	//echo "($query, $mostrar, $desde)<br>"; // exit;
	//get $mostrar rows, starting from row $desde;
	//echo $desde; exit;
	echo "<br>Mostrar: ".$mostrar." Desde: ".$desde."<br>";
	$result = $db->SelectLimit($query, $mostrar, $desde) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	$c = $cant;	
	if($cant>0){
		while(!$result->EOF){		
		  $mfn = $result->fields['mfn']; 
		  $inventario = $result->fields['inventario']; 
		  $autor = $result->fields['autor'];  $autor = trim($autor); 
		  $titulo = $result->fields['titulo'];  $titulo = trim($titulo);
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
		  
// VARIABLES
		  $unidad=""; $fila = ""; $li = "";
		  $abajo = ""; $abajo1 = ''; $abajo2 = ''; 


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
			  
			$i++; 
			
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
					$est = $resU->fields['estado'];
					
				}//($canU==1)
			 }else{//((aaaa=="0" OR aaaa=="") AND ubicacion=="")
			 	$ti = ""; $au = ""; $tR = "";
				$ps = $paginas; $ed1 = $editorial; $ed2 = $edicion;
				$to = $tomo; $re = $revista; $aa = $aaaa;
				$ub = $ubicacion;  $est = $estado;
			 }//((aaaa=="0" OR aaaa=="") AND ubicacion=="")
			 
					  
//******************************************************************
// ESTADO
//******************************************************************
//echo "estado ".$estado; exit;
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
// FIN ESTADO
			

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
			 $linea.= $unidad.$fila.'<div class="dato">&nbsp;</div>';			
			 $lineas.= $linea;	
						 
			 $result->MoveNext(); 
		  		  
		}//while(!$result->EOF)
		  
	}else{//($cant>0)
		$lineas = "No existen coincidencias";
	}//($cant>0)
	$db->Close(); 
	$mostrados = $cant + $desde;
	echo utf8_encode($lineas."@@".$query."@@".$total."@@".$mostrados);
	*/
?>