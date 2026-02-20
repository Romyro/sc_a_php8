<?php
error_reporting(E_ALL);
//header('Content-Type: text/html; charset=UTF-8');


function sonRegistros($db,$re,$ca,$acc){
	
	//echo  "<br>ca: ".$ca."<br>accion: ".$acc; exit;
	$sale = "";
	
	$headerMail = "";
	
	$yavencidos = $vencenhoy = $porvencer = 0;
	$y = $v = 0;
	
	$hh = date("d/m/Y",time());
	$hh2 = implode('', array_reverse(explode('/', $hh)));
	
	
	$origen = "";	
	if($acc === "porVto"){
		$sale = '<div class="cantidad">UNIDADES PRESTADAS: '.$ca.'</div>';  
	}
	
	if($acc == "prestadosAll" OR $acc === "porVto" OR $acc === "porTodo" ){
		$sale.= '<table class="encabeza">';
        $sale.= '<tr>
            	<td width="18%">
					<a onclick="reordena(\'c.apellido\',\'ASC\',\''.$acc.'\')"><i class="fas fa-caret-square-up"></i></a>
					Usuario<a onclick="reordena(\'c.apellido\',\'DESC\',\''.$acc.'\')"><i class="fas fa-caret-square-down"></i></a>
                </td>
            	<td width="10%" class="cen">
                	<a onclick="reordena(\'p.inventario\',\'ASC\',\''.$acc.'\')"><i class="fas fa-caret-square-up"></i></a>
					Inv.<a onclick="reordena(\'p.inventario\',\'DESC\',\''.$acc.'\')"><i class="fas fa-caret-square-down"></i></a>
                </td>
                <td width="36%">Unidad</td>
                <td width="9%" class="cen">';
					
		if($acc == "prestadosAll" OR $acc == "porTodo"){
			$sale.= '<a onclick="reordena(\'p.fecha\',\'ASC\',\''.$acc.'\')"><i class="fas fa-caret-square-up"></i></a>'; 
		}
		$sale.= 'Pr&eacute;stamo';
		if($acc == "prestadosAll" OR $acc == "porTodo"){
			$sale.= '<a onclick="reordena(\'p.fecha\',\'DESC\',\''.$acc.'\')"><i class="fas fa-caret-square-down"></i></a>'; 
		}
        $sale.='</td>
                <td width="9%" class="cen">';
		if($acc == "prestadosAll" OR $acc == "porTodo"){$sale.= '<a onclick="reordena(\'p.vence\',\'ASC\',\''.$acc.'\')"><i class="fas fa-caret-square-up"></i></a>'; }
		$sale.= 'Vence';
        if($acc == "prestadosAll" OR $acc == "porTodo"){$sale.= '<a onclick="reordena(\'p.vence\',\'DESC\',\''.$acc.'\')"><i class="fas fa-caret-square-down"></i></a>'; }
        $sale.='</td>';
		$sale.= '<td width="9%">';
		if($acc == "prestadosAll" OR $acc == "porTodo"){
			$sale.= '<a onClick="ordena(\'recasc\')"><i class="fas fa-caret-square-up"></i></a>';	
		}
		$sale.= 'Reclamos';
		if($acc == "prestadosAll" OR $acc == "porTodo"){
			$sale.= '<a onClick="ordena(\'recdes\')"><i class="fas fa-caret-square-down"></a>';	
		}		
		$sale.= '</td>  
                <td width="9%">Reclamar</td>        
            </tr>';
        $sale.= '</table>';
		$sale.= '<table id="esTabla">'; //return $sale; exit;
	}	
	
	if($acc==="listaApeCan" OR $acc==="listaApellidosH"){
		$sale = '<div class="cantidad">Usuarios: '.$ca.'</div>';
		$sale.= '<div class="lista">'; 
	}	

	
			
	while(!$re->EOF){	
		$invO = $ubiO = $reclamos = "";
	// unidades
		$mfn = $inv = $aut = $tit = $edi = $aaa = $mm = $tom = $rev = ""; 
		$ubi = $tem = $pag = $obss = $rep = $rel = $pags = $obs = $edic = $isb = $web = "";
		 
		if(isset($re->fields['mfn'])){$mfn = $re->fields['mfn']; } // return "mfn: " .$mfn; exit; 
		if(isset($re->fields['inventario'])){$inv = $re->fields['inventario']; } // return "inventario: " .$inv; exit; 
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; } // return "autor: " .$aut; exit; 
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; } // return "titulo: " .$tit; exit; 
		if(isset($re->fields['editorial'])){$edi = $re->fields['editorial']; } // return "editorial: " .$edi; exit; 
		if(isset($re->fields['aaaa'])){$aaa = $re->fields['aaaa']; } // return "aaaa: " .$aaa; exit; 
		if(isset($re->fields['mm'])){$mm = $re->fields['mm']; } // return "mm: " .$mm; exit; 
		if(isset($re->fields['tomo'])){$tom = $re->fields['tomo']; } // return "tomo: " .$tom; exit; 
		if(isset($re->fields['revista'])){$rev = $re->fields['revista']; } // return "revista: " .$rev; exit; 
		if(isset($re->fields['ubicacion'])){$ubi = $re->fields['ubicacion']; } // return "ubicacion: " .$ubi; exit; 
		if(isset($re->fields['tema'])){$tem = $re->fields['tema']; } // return "tema: " .$tem; exit; 
		if(isset($re->fields['pagina'])){$pag = $re->fields['pagina']; } // return "pagina: " .$pag; exit; 
		if(isset($re->fields['observaciones'])){$obss = $re->fields['observaciones']; } // return "observaciones: " .$obss; exit; 
		if(isset($re->fields['repetido'])){$rep = $re->fields['repetido']; } // return "repetido: " .$rep; exit; 
		if(isset($re->fields['relaciona'])){$rel = $re->fields['relaciona']; } // return "relacion: " .$rel; exit; 
		if(isset($re->fields['paginas'])){$pags = $re->fields['paginas']; } // return "paginas: " .$pags; exit; 
		if(isset($re->fields['observacion'])){$obs = $re->fields['observacion']; } // return "observacion: " .$obs; exit; 
		if(isset($re->fields['edicion'])){$edic = $re->fields['edicion']; } // return "edicion: " .$edic; exit; 
		if(isset($re->fields['isbn'])){$isb = $re->fields['isbn']; } // return "isbn: " .$isb; exit;
		if(isset($re->fields['web'])){$web = $re->fields['web']; } // return "web: " .$web; exit;
		
		// uni_prestamos
		$id_prestamo = $id_usuario = $fecp = $revp = $ipp = $altap = $ra = $vence = ""; // ra: renovación automática
		$areclamar = date('1999/01/01');
		if(isset($re->fields['id_prestamo'])){$id_prestamo = $re->fields['id_prestamo']; } // return "idP: " .$idP; exit; 
		if(isset($re->fields['id_usuario'])){$id_usuario = $re->fields['id_usuario']; } // return "idP: " .$idP; exit; 
		if(isset($re->fields['fecp'])){$fecp = date("d/m/Y",strtotime($re->fields['fecp'])); } // return "fecp: " .$fecp; exit; 
		if(isset($re->fields['revp'])){$revp = $re->fields['revp']; } // return "revp: " .$revp; exit; 
		if(isset($re->fields['ipp'])){$ipp = $re->fields['ipp']; } // return "ipp: " .$pip; exit; 
		if(isset($re->fields['altap'])){$altap = $re->fields['altap']; } // return "altap: " .$altap; exit; 
		if(isset($re->fields['ra'])){$ra = $re->fields['ra']; } // return "ra: " .$ra; exit; 
		if(isset($re->fields['vence'])){$vence = date("d/m/Y",strtotime($re->fields['vence'])); } // return "ra: " .$ra; exit; 
		if(isset($re->fields['areclamar'])){$areclamar = date("d/m/Y",strtotime($re->fields['areclamar'])); } // return "areclamar: " .$areclamar; exit; 
				
		// uni_clientes
		$id_usuario = $apec = $nomc = $tip = $dni = $cargo = $cat = $dom = $tel = $mail_l = "";
		$domp = $tel_p = $celu = $mail_p = $obsc = $estc = "";
		
		if(isset($re->fields['id_usuario'])){$id_usuario = $re->fields['id_usuario']; } // return "idC: " .$idC; exit; 
		if(isset($re->fields['apellido'])){$apec = $re->fields['apellido']; } // return "apellido: " .$apec; exit; 
		if(isset($re->fields['nombre'])){$nomc = $re->fields['nombre']; } // return "nombre: " .$nomc; exit; 
		if(isset($re->fields['tipodoc'])){$tip = $re->fields['tipodoc']; } // return "tipodoc: " .$tip; exit; 
		if(isset($re->fields['dni'])){$dni = $re->fields['dni']; } // return "dni: " .$dni; exit; 
		if(isset($re->fields['cargo'])){$cargo = $re->fields['cargo']; } // return "cargo: " .$car; exit; 
		if(isset($re->fields['categoria'])){$cat = $re->fields['categoria']; } // return "categoria: " .$cat; exit; 
		if(isset($re->fields['dom_lab'])){$dom = $re->fields['dom_lab']; } // return "dom_lab: " .$dom; exit; 
		if(isset($re->fields['tel_lab'])){$tel = $re->fields['tel_lab']; } // return "tel_lab: " .$tel; exit; 
		if(isset($re->fields['mail_lab'])){$mail_l = mb_strtolower($re->fields['mail_lab']); } // return "mail_lab: " .$mail_l; exit; 
		if(isset($re->fields['dom_part'])){$domp = $re->fields['dom_part']; } // return "dom_part: " .$domp; exit; 
		if(isset($re->fields['telf_part'])){$tel_p = $re->fields['telf_part']; } // return "telf_part: " .$tel_p; exit; 
		if(isset($re->fields['telm_part'])){$celu = $re->fields['telm_part']; } // return "telm_part: " .$celu; exit; 
		if(isset($re->fields['mail_part'])){$mail_p = mb_strtolower($re->fields['mail_part']); } // return "mail_part: " .$mail_p; exit; 
		if(isset($re->fields['obsc'])){$obsc = $re->fields['obsc']; } // return "cobservaciones: " .$obsc; exit; 
		if(isset($re->fields['estadoc'])){$estc = $re->fields['estadoc']; } // return "estado: " .$estc; exit; 
		
		// uni_revistas
		$idR = $rno = "";		
		
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; } // return "idR: " .$idR; exit; 
		if(isset($re->fields['rnombre'])){$rno = $re->fields['rnombre']; } // return "rnombre: " .$rno; exit;
		
		
		// uni_reclamos
		$id_reclamo = $r_obs = $fmail = $ftele = $freclamo = "";
		
		if(isset($re->fields['id_reclamo'])){$id_reclamo = $re->fields['id_reclamo']; } // return "id_reclamo: " .$id_reclamo; exit; 
		if(isset($re->fields['r_obs'])){$r_obs = $re->fields['r_obs']; } // return "r_obs: " .$r_obs; exit; 
		if(isset($re->fields['fmail'])){$fmail = date("d/m/Y",strtotime($re->fields['fmail'])); } // return "fmail: " .$fmail; exit; 
		if(isset($re->fields['ftele'])){$ftele = date("d/m/Y",strtotime($re->fields['ftele'])); } // return "ftele: " .$ftele; exit; 
		if(isset($re->fields['freclamo'])){$freclamo = $re->fields['freclamo']; } // return "freclamo: " .$freclamo; exit; 
		
		// uni_historicos
		$id_historico = $fecd = "";
		if(isset($re->fields['id_historico'])){$id_historico = $re->fields['id_historico']; } // return "id_historico: " .$id_historico; exit; 		
		if(isset($re->fields['fecd'])){
			$fecd = $re->fields['fecd']; 
			if($fecd != ""){$fecd = date("d/m/Y", strtotime($fecd)); }
		} 
		//echo "id_historico: " .$id_historico; exit; 
		
						
		$canP = 0; // cantidad de prestamos en consulta compuesta
		if(isset($re->fields['canP'])){$canP = $re->fields['canP']; }
		
		$canR = 0; // cantidad de reclamoS en consulta compuesta
		if(isset($re->fields['canR'])){$canR = $re->fields['canR']; }
		
// RECLAMOS 

// porMail		
		if($acc === "porMail" AND $headerMail == ""){			
			if($mail_l == "" AND $mail_p == ""){
				$headerMail = armarCliente($id_usuario,$apec,$nomc,$cargo,$dom,$tel,$mail_l,$domp,$tel_p,$celu,$mail_p,$obsc,$acc); 
				$headerMail.= '<div class="linea"><b class="rojo">El Usuario no tiene direcci&oacute;n de correo registrada</b></div>'; 
			}else{
				$destino = '<select id="destinatario">';
				if($mail_l != "" AND $mail_p != ""){
					$destino.= '<option value="0">Seleccionar</option>'; 
					$destino.= '<option value="'.$mail_l.'">'.$mail_l.'</option>';
					$destino.= '<option value="'.$mail_p.'">'.$mail_p.'</option>';
				}
				if($mail_l != "" AND $mail_p == ""){$destino.= '<option value="'.$mail_l.'">'.$mail_l.'</option>'; }
				if($mail_l == "" AND $mail_p != ""){$destino.= '<option value="'.$mail_p.'">'.$mail_p.'</option>'; }
				$destino.= '</select>';				
				
            	$headerMail.= '<div class="arriba">
								   <div class="row">
									   <div class="c10 der"><span class="eti">De:</span></div>
									   <div class="c85"><span class="eti">Biblioteca Mart&iacute;n Zapata;</span><span class="eti" id="remitente">biblioteca@jus.mendoza.gov.ar</span></div>								   
									   <div class="c05"></div>
								  </div>
								  <div class="row">
										<div class="c10 der"><span class="eti">Para:</span></div>
										<div class="c85">'.$destino.'</div>
										<div class="c05"></div>
								  </div>
								  <div class="row">
										<div class="c10 der"><span class="eti">Asunto:</span></div>
										<div class="c85"><span class="eti">Vencimiento </span></div>
										<div class="c05"></div>
								  </div>';
								   //<div class="row"><div class="c100">&nbsp;</div></div>';
				$headerMail.= '</div>';  //  class="arriba"
				
				$headerMail.= '<div id="cuerpomsg" class="cuerpomsg">';
					$headerMail.= '<div class="linea">&nbsp;</div>';
					$headerMail.= '<p>Estimado/a: <b id="apenomC">'.mb_strtoupper($apec).', '.mb_strtoupper($nomc).'</b></p>';
					$headerMail.= '<p id="msgtxt">Tengo el agrado de dirigirme a Ud. a fin de solicitarle la devoluci&#243;n ';
					$headerMail.= 'de los ejemplares detallados a continuaci&#243;n.</p>'; 
					$headerMail.= '<p>Unidades <span id="cantRe">'.$ca.'</p>'; 
					$headerMail.= '<p>&nbsp;</p>'; 
				$headerMail.= '</div>';
											 			
			}
		} // $acc === "porMail"  AND $headerMail == ""

// Fin Reclamos //	

	
// listaApeCan	listaApellidosH	
		if($acc === "listaApeCan" OR $acc === "listaApellidosH"){
			$sale.= '<a href="#"';
			if($acc === "listaApeCan"){$sale.= 'onClick="eligeC(\''.$id_usuario.'\')"'; }
			if($acc === "listaApellidosH"){$sale.= 'onClick="eligeCH(\''.$id_usuario.'\')"'; }
			$sale.= '>';
			if($apec === ""){$sale.= 'NN'; }
			else{$sale.= $apec; }			
			if($nomc != ""){$sale.= ', '.$nomc; }
			if($dom != ""){$sale.= " - ".$dom; }
			else{
				if($domp != ""){$sale.= " - ".$domp; }
			}	
			if($acc === "listaApeCan"){
				$sale.= ' - Prestados: ';
				if($canP > 0){$sale.= '<span class="rojo">'; }
				$sale.= $canP;
				if($canP > 0){$sale.= '</span>'; }
			} // $acc === "listaApeCan"
			$sale.= '</a>';
		} //$acc === "listApeCan"
		
// eligeC		
		if($acc === "eligeC"){
			$sale = armarCliente($id_usuario,$apec,$nomc,$cargo,$dom,$tel,$mail_l,$domp,$tel_p,$celu,$mail_p,$obsc,$acc); 
		}
		
		if($acc === 'porUnHi'){
			$apno = "";
			if($apec != ""){$apno = mb_strtoupper($apec); }				
			if($nomc != ""){
				if($apno != ""){$apno.= ", ".mb_strtoupper($nomc); }
				else{$apno = mb_strtoupper($nomc); }
			}
			
			$sale.='<tr>';
				$sale.= '<td width="2%" class="cen">
							<a 
							onclick="busquedas(\''.$id_usuario.'\',\'\',\'\',\'\',\'\',\'fecp\',\'DESC\',\'clienteH\')">
							<i class="fas fa-search"></i>
							</a>
						 </td>
						 <td width="74%" class="izq">'.$apno.'</td>
						 <td width="12%" class="cen">'.$fecp.'</td>
						 <td width="12%" class="cen">'.$fecd.'</td>';
			$sale.='</tr>'; 			
		} // $acc === 'porUnHi'
		
// prestados veHoy prestadosAll, porMail	
		if($acc == "prestados" OR $acc == "clienteH"  OR $acc == "buscaInvH" OR $acc == "veHoy" OR $acc == "porVto" OR $acc == "prestadosAll" OR $acc == "porMail" OR $acc == "porTodo"){	
			
				
			if($hh2 == implode('', array_reverse(explode('/', $vence)))){$vencenhoy++; }
			if($hh2 > implode('', array_reverse(explode('/', $vence)))){$yavencidos++; }
			if($hh2 < implode('', array_reverse(explode('/', $vence)))){$porvencer++; }
			
			//echo "hh2: ".$hh2; exit;	
			if($canR >= 0 AND $acc !== "clienteH" AND $acc !== "buscaInvH"){
				$sql2 = "SELECT re.id_reclamo, re.r_obs, re.fmail, re.ftele, re.freclamo FROM uni_reclamos AS re
						 WHERE re.id_prestamo LIKE '".$id_prestamo."' 
						 ORDER BY re.id_reclamo ASC "; // echo $sql2; exit;
				$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
				$can2 = $res2->RecordCount();
				if($can2 > 0){
					$m2 = $t2 = $f2 = ""; 
					while(!$res2->EOF){
						$r_obs2 = $fmail2 = $ftele2 = $freclamo2 = "";
						if(isset($res2->fields['r_obs'])){$r_obs2 = $res2->fields['r_obs']; } 	
						if(isset($res2->fields['fmail'])){$fmail2 = date("d/m/Y",strtotime($res2->fields['fmail'])); } 		
						if(isset($res2->fields['ftele'])){$ftele2 = date("d/m/Y",strtotime($res2->fields['ftele'])); } 	
						if(isset($res2->fields['freclamo'])){$freclamo2 = $res2->fields['freclamo']; } 
						
						if($fmail2!=""){$m2.= $fmail2.' <i class="fal fa-envelope"></i><br>';}
						if($ftele2!=""){$t2.= $ftele2.' <i class="fas fa-phone"></i><br>'; }						
						$res2->MoveNext();	
					} // while					
					$reclamos.= $m2.$t2;
				}									 
			} // $canR > 0 AND $acc !== "clienteH"
	
			
			if(strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)){
				$invO = buscarOriginal($db,$inv); //echo $invO; exit; 
				//echo $acc; exit;
				if($inv == $invO){
					if($acc==="clienteH"){$sale.= armarHistoricoC($inv,$tit,$aut,$ubi,$fecp,$fecd,$canR,$invO,$ubiO,$acc); }
					else{
						if($acc === "buscaInvH"){$sale.= armarUnidadH($inv,$ubi,$tit,$tem,$aut,$edi,$tom,$rev,$aaa,$acc); 
						}else{
							$sale.= armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$id_usuario,$apec,$nomc,$ipp,$invO,$ubiO,$reclamos,$areclamar,$acc);
						}
					}
				}else{
					$sql2 = "SELECT u.autor, u.titulo, u.editorial, u.tomo, u.revista, u.mm, u.tema_referencia AS tema, 
							 u.observaciones, u.observacion, u.ubicacion, u.aaaa, u.web 
							 FROM unidades AS u 
							 WHERE u.pagina LIKE '0' 
							 AND u.inventario LIKE '".$invO."' "; //echo $sql2; exit;
					$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());
					$can2 = $res2->RecordCount();
					
					if($can2 == 1){
						$aut2 = $tit2 = $edi2 = $tom2 = $rev2 = $mm2 = $tem2 = $aaa2 = $ubiO = "";
						if(isset($res2->fields['autor'])){$aut2 = $res2->fields['autor']; } 						
						if(isset($res2->fields['titulo'])){$tit2 = $res2->fields['titulo']; } 						
						if(isset($res2->fields['editorial'])){$edi2 = $res2->fields['editorial']; } 					
						if(isset($res2->fields['tomo'])){$tom2 = $res2->fields['tomo']; } 					
						if(isset($res2->fields['revista'])){$rev2 = $res2->fields['revista']; } 					
						if(isset($res2->fields['mm'])){$mm2 = $res2->fields['mm']; } 					
						if(isset($res2->fields['tema'])){$tem2 = $res2->fields['tema']; } 					
						if(isset($res2->fields['aaaa'])){$aaa2 = $res2->fields['aaaa']; } 									
						if(isset($res2->fields['ubicacion'])){$ubiO = $res2->fields['ubicacion']; } 
						
						switch($acc){
							case "clienteH":
								$sale.= armarHistoricoC($inv,$tit2,$aut2,$ubi,$fecp,$fecd,$canR,$invO,$ubiO,$acc); 
							break;
							case "buscaInvH":
								$sale.= armarUnidadH($inv,$ubi,$tit2,$tem2,$aut2,$edi2,$tom2,$rev2,$aaa2,$acc); 
							break;
							default:
								$sale.= armarUnidad($inv,$tit2,$aut2,$edi2,$aaa,$tom2,$rev2,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$id_usuario,$apec,$nomc,$ipp,$invO,$ubiO,$reclamos,$areclamar,$acc);
							break;							
						} // switch						
					} // $can2 == 1		
				} // $inv == $invO
		
			}else{ // strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)
				switch($acc){
					case "clienteH":
						$sale.= armarHistoricoC($inv,$tit,$aut,$ubi,$fecp,$fecd,$canR,$invO,$ubiO,$acc);
					break;
					case "buscaInvH":
						$sale.= armarUnidadH($inv,$ubi,$tit,$tem,$aut,$edi,$tom,$rev,$aaa,$acc); 
					break;
					default:
						$sale.= armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$id_usuario,$apec,$nomc,$ipp,$invO,$ubiO,$reclamos,$areclamar,$acc);
					break;						
				} // switch
				
			} // strtoupper($rep) == "S" OR ($rep == "" AND $rel > 0)		
		} // $acc == "prestados" OR $acc == "veHoy"

		
		$re->MoveNext();	
	} // while
	if($acc == "prestadosAll"){$sale.= '</table>'; }
	if($acc==="listaApeCan" OR $acc==="listaApellidosH"){$sale.= '</div>'; }

	if($acc === "porMail"){
		$sale = $headerMail.$sale;		
		$sale.= '<div class="botonera">
				 	<button id="b_armaMail" onclick="armarMail(\''.$id_usuario.'\')">Enviar Mail</button>
				 	<button onclick="cancelaMail()">Cancelar</button>
				</div>'; 
	}
	
	if($acc == "prestados" OR $acc == "prestadosAll"){
		$sale = '<div class="cantidad">UNIDADES PRESTADAS: '.$ca.' - 
				<span class="rojo">Vencidas: '.$yavencidos.'</span> - <span class="naranja">Vencen Hoy: '.$vencenhoy.'</span> - 
				Por Vencer: '.$porvencer.'</div>'.$sale; 
	}
	
	return $sale;
	
}



function armarCliente($id_usuario,$apec,$nomc,$cargo,$dom,$tel,$mail_l,$domp,$tel_p,$celu,$mail_p,$obsc,$acc){
	$cli = ""; // cliente
	
	$cli = '<div id="c'.$id_usuario.'" class="usuario">';
		$cli.= '<h4>';
		$cli.= '<i class="fas fa-id-card"></i>&nbsp;<b>'.mb_strtoupper($apec).', '.mb_strtoupper($nomc).'</b>';
		if($cargo != ""){$cli.= ' - '.ucwords(mb_strtolower($cargo)); }					
		$cli.= '</h4>';
		
		if($dom != "" OR $tel != "" OR $mail_l != ""){
			$cli.= '<ul class="data">';
				$cli.= '<li><span class="eti"><i class="fas fa-university"></i>&nbsp;&nbsp;Datos Laborales</span></li>';
				$cli.= '<ul>';
					if($dom != ""){$cli.= '<li><span class="eti"><i class="fas fa-align-justify"></i>&nbsp;</span>'.ucwords(mb_strtolower($dom)).' </li>'; }
					if($tel != ""){$cli.= '<li><span class="eti"><i class="fas fa-phone-square-alt"></i>&nbsp;</span>'.$tel.' </li>'; }
					if($mail_l != ""){
						$mail_l = mb_strtolower($mail_l);
						$cli.= '<li><span class="eti"><i class="far fa-envelope"></i>&nbsp;</span><a href="mailto:'.$mail_l.'">'.$mail_l.'</a></li>'; 
					}
				$cli.= '</ul>';
			$cli.= '</ul>';
		} // $dom != "" OR $tel != "" OR $mail_l != ""
		
		
		if($domp != "" OR $tel_p != "" OR $celu != "" OR $mail_p != ""){
			$cli.= '<ul class="data">';				
				$cli.= '<li><span class="eti"><i class="fas fa-home"></i>&nbsp;&nbsp;Datos Particulares</span></li>';
				$cli.= '<ul>';
					if($domp != ""){$cli.= '<li><span class="eti"><i class="fas fa-align-justify"></i>&nbsp;</span>'.ucwords(mb_strtolower($domp)).'</li>'; }
					if($tel_p != ""){$cli.= '<li><span class="eti"><i class="fas fa-phone-square-alt"></i>&nbsp;</span>'.$tel_p.'</li>'; }
					if($celu != ""){$cli.= '<li><span class="eti"><i class="fas fa-mobile"></i>&nbsp;</span>'.$celu.' </li>'; }
					if($mail_p != ""){
						$mail_p = mb_strtolower($mail_p);
						$cli.= '<li><span class="eti"><i class="far fa-envelope"></i>&nbsp;</span><a href="mailto:'.$mail_p.'">'.$mail_p.'</a></li>'; 
					}
				$cli.= '</ul>';
			$cli.= '</ul>';
		} // $domp != "" OR $tel_p != "" OR $celu != "" OR $mail_p != ""
							
		if($obsc != ""){
			$cli.= '<ul class="data">';
			$cli.= '<li><span class="eti">Obs.:&nbsp;&nbsp;</span>';
			if($obsc == "FF"){$cli.= '<span class="rojo">Falta Ficha</span>'; }
			else{
				if($obsc == "AF"){$cli.= '<span class="rojo">Actualizar Ficha</span>'; }
				else{$cli.= $obsc; }
			}
			$cli.= '</li></ul>';			
		}	
	
	$cli.= '</div>'; // class="usuario"
	return $cli;
	
}


function armarHistoricoC($invH,$titH,$autH,$ubiH,$fecpH,$fecdH,$canR,$invO,$ubiO,$acc){
	$unidad = "";
	if($acc == "clienteH"){
		$unidad = '<tr>';
			$unidad.= '<td width="2%" class="cen">
						 <a onClick="busquedas(\'\',\'\',\''.$invH.'\',\'\',\'\',\'apellido\',\'ASC\',\'buscaInvH\')">
						 <i class="fas fa-search"></i></a>
					   </td>';
			$unidad.= '<td width="10%" class="cen">'.$invH.'</td>';
			$unidad.= '<td width="23%" class="izq">'.$autH.'</td>';
			$unidad.= '<td width="30%" class="izq">'.$titH;
				if($invO!=""){$unidad.= '&nbsp;&nbsp;<span class="eti">Duplicado de Inv.: '.$invO.' Ubi: '.$ubiO.'</span>'; }
			$unidad.= '</td>';
			$unidad.= '<td width="9%" class="cen">'.$ubiH.'</td>';
			$unidad.= '<td width="12%" class="cen">'.$fecpH.'</td>';
			$unidad.= '<td width="12%" class="cen">'.$fecdH.'</td>';
			$unidad.= '<td width="2%" class="cen">'.$canR.'</td>';
		$unidad.= '</tr>';
	
	} // $acc == "clienteH"
	return $unidad;
}


function armarUnidadH($inv,$ubi,$tit,$tem,$aut,$edi,$tom,$rev,$aaa,$acc){
	$unidad = "";
	$unidad = '<div class="ejemplar">';
		$unidad.= '<div class="linea"><span class="eti">';
		if($ubi == "R"){$unidad.= 'REVISTA'; }
		else{
			if($ubi > 0){$unidad.= 'LIBRO'; }
			else{
				if(stripos($ubi, 'L')==0){$unidad.= "BIBLIOTECA LABORAL"; }	
			} 	
		}
		$unidad.= '</span></div>';	
		$unidad.= '<div class="linea titulo">'.$tit.'</div>';
		if($tem != ""){$unidad.= '<div class="linea"><span class="eti">Tema: </span>'.$tem.'</div>'; }
		if($aut != ""){$unidad.= '<div class="linea"><span class="eti">Autor: </span>'.$aut.'</div>'; }
		$unidad.= '<div class="linea">';
			$unidad.= '<span class="eti">Inv.: </span>'.$inv;
				if($edi!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Editorial: </span>'.$edi;}
				if($aaa!="" AND $aaa > 1900){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">A&ntilde;o: </span>'.$aaa;}
				if($tom!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Tomo: </span>'.$tom; }
				if($rev!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Revista: </span>'.$rev; }
				if(strtoupper($ubi)=="R"){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span> Sala de Lectura';
				}else{
					$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span>'.$ubi; 
				}
			$unidad.= '</div>';	
		$unidad.= '</div>'; // class="ejemplar"
		
		return $unidad;
	
}


function armarUnidad($inv,$tit,$aut,$edi,$aaa,$tom,$rev,$ubi,$rel,$id_prestamo,$fecp,$vence,$ra,$id_usuario,$apec,$nomc,$ipp,$iO,$uO,$reclamos,$areclamar,$acc){
	//echo $acc; exit;
	$unidad = $d = $p = $iu = ""; 
	if(strtoupper($ubi)==="R"){$u = "Sala"; }
	else{$u = $ubi; }
	// PARCHE para sistema anterior
	if($ra=="" OR $ra < 5){$ra = 5; }
	// Fin parche 
	//echo "fecp: ".$fecp; exit; 
	if($vence == ""){$vence = AddWorkDays($fecp, $ra); }	
	$h = date("d/m/Y",time());
	$h2 = implode('', array_reverse(explode('/', $h)));
	$vence2 = "";
	if($vence != ""){$vence2 = implode('', array_reverse(explode('/', $vence))); }

	if($areclamar == "" OR $areclamar == "1999/01/01" OR $areclamar=="00/00/000"){$areclamar = "01/01/2000";}	//echo $areclamar; exit;

	$areclamar2 = implode('', array_reverse(explode('/', $areclamar)));
		//  $vence =  date("d/m/Y", strtotime($vence)); 
		//  if($h2 > $vence2){echo $h2." es mayor que ".$vence2."<br>"; }
		//	if($h2 == $vence2){echo $h2." es igual a ".$vence2."<br>"; }
		//	if($h2 < $vence2){echo $h2." es menor a ".$vence2."<br>"; }
	
	
	$botReclamar = "&nbsp;";
	
	if($h2 >= $vence2 AND $h2 >= $areclamar2){
		$pos = strpos($reclamos,$h); //echo $pos; exit;	
		if($pos === false){
			$botReclamar = '<button class="btn" ';
			$botReclamar.= 'onclick="reclamar(\''.$id_prestamo.'\',\''.$id_usuario.'\',\''.$h.'\',\''.$acc.'\',\'email\')">';
			$botReclamar.= '<i class="fal fa-envelope"></i></button>';
			
			$botReclamar.= '<button class="btn" ';
			//$botReclamar.= 'onclick="reclamar(\''.$id_prestamo.'\',\''.$id_usuario.'\',\''.$h.'\',\'llamada\')"';
			$botReclamar.= '>';
			$botReclamar.= '<i class="fas fa-phone"></i></button>';
		} // $pos === false	
	}
	
	
	
	
	if($acc == "veHoy" OR $acc == "prestadosAll" OR $acc === "porVto" OR $acc === "porTodo"){
		$unidad = '<tr>';
			$unidad.= '<td width="18%">';
				if($apec == ""){$unidad.= "N.N."; }
				else{
					//$unidad.= '<a href="#" onClick="eligeC(\''.$id_usuario.'\')">';
					$unidad.= mb_strtoupper($apec); 
					if($nomc != ""){$unidad.= ", ".$nomc; }
					//$unidad.= '</a>';
				}				
			$unidad.= '</td>';
			
			$unidad.= '<td class="cen" width="10%">'.$inv.'</td>';
			
			$unidad.= '<td width="36%">';
				$unidad.= mb_strtoupper($tit).'<br>';
				if($aut!=""){$unidad.= '<span class="eti">Autor: </span>'.$aut.'<br>'; }
				if($tom!=""){$unidad.= '<span class="eti">Tomo: </span>'.$tom.'&nbsp;&nbsp;-&nbsp;&nbsp;'; }
				if($rev!=""){$unidad.= '<span class="eti">Revista: </span>'.$rev.'&nbsp;&nbsp;-&nbsp;&nbsp;'; }
				if(strtoupper($ubi)=="R")
					{$unidad.= '<span class="eti">Ubi.: </span> Sala de Lectura<br>';
				}else{$unidad.= '<span class="eti">Ubi.: </span>'.$ubi.'<br>'; }				
				if($iO != "" OR $uO != ""){
					$unidad.= '<span class="eti">Duplicado de Inv.: '.$iO.'&nbsp;-&nbsp;Ubi.: '.$uO.'</span>';
				}
			$unidad.= '</td>';
			
			$unidad.= '<td width="9%" class="cen">'.$fecp.'</td>';
			$unidad.= '<td width="9%" class="cen">';
			if($h2 > $vence2){$unidad.= '<span class="rojo">'.$vence.'</span>'; }
			if($h2 == $vence2){$unidad.= '<span class="naranja">'.$vence.'</span>'; }			
			if($h2 < $vence2){$unidad.= ''.$vence.''; }
			$unidad.= '</td>';
			$unidad.= '<td class="freclamo" width="9%">'.$reclamos.'</td>';
			
			
			$unidad.= '<td width="9%">'.$botReclamar.'</td>';		
			
		$unidad.= '</tr>';
	}// $acc == "veHoy"

////
	
	if($acc == "porMail"){		
		$unidad.= '<div id="email'.$inv.'" class="unidad">';
			$unidad.= '<div id="'.$inv.'_'.$id_prestamo.'" class="inv_idP">';
				$unidad.= '<div class="der"><button onClick="noMail(\'email'.$inv.'\',\''.$id_prestamo.'\')">X</button></div>';	
			$unidad.= '</div>';
			$unidad.= '<p><b>'.mb_strtoupper($tit).'</b></p>';						
			if($aut!=""){$unidad.= '<p><i>Autor: </i>'.$aut.'</p>'; }	
			
			$unidad.= '<p>';
				$unidad.= '<i>Inv.: </i>'.$inv;
				if($edi!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<i>Editorial: </i>'.$edi;}
				if($aaa!="" AND $aaa > 1900){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<i>A&ntilde;o: </i>'.$aaa;}
				if($tom!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<i>Tomo: </i>'.$tom; }
				if($rev!=""){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<i>Revista: </i>'.$rev; }
				if(strtoupper($ubi)=="R"){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<i>Ubi.: </i> Sala de Lectura';
				}else{
					if($ubi > 0){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<i>Ubi.: </i>'.$ubi; }
				}
			$unidad.= '</p>';				
		
				
			if($id_prestamo >0){
				$unidad.= '<p><i>Prestado: </i>'.$fecp;					
					if($h2 > $vence2){$unidad.= ' - <i>Vencido: </i>'.$vence.''; }
					if($h2 == $vence2){$unidad.= ' - <i>Vence Hoy: </i>'.$vence.''; }
					if($h2 < $vence2){$unidad.= ' - <i>Vence: </i>'.$vence; }
				$unidad.= '</p>';
				
				if($reclamos!=""){	
					$pos2 = strpos($reclamos,"<br>");					
					if($pos2 !== false){
						$R = explode("<br>",$reclamos);
						$reclamos = implode(" ",$R);
					}
					$unidad.= '<p><i>Reclamos: '.$reclamos.'</i></p>'; 
				}
			} // $id_prestamo >0		
			
			$unidad.= '<p>&nbsp;</p>'; 
		$unidad.= '</div>';
	} // $acc == "porMail" 
//

	if($acc == "prestados"){
		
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
				if(strtoupper($ubi)=="R"){$unidad.= '&nbsp;&nbsp;|&nbsp;&nbsp;<span class="eti">Ubi.: </span> Sala de Lectura';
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
				
				
			if($id_prestamo >0){
				$unidad.= '<div class="linea"><span class="eti">Prestado: </span>'.$fecp;					
					if($h2 > $vence2){$unidad.= ' - <span class="eti">Vencido: </span><span class="rojo">'.$vence.'</span>'; }
					if($h2 == $vence2){$unidad.= ' - <span class="eti">Vence Hoy: </span><span class="naranja">'.$vence.'</span>'; }
					if($h2 < $vence2){$unidad.= ' - <span class="eti">Vence: </span>'.$vence; }
				$unidad.= '</div>';
				
				if($reclamos!=""){					
					$unidad.= '<div class="linea"><span class="eti">Reclamar el: '.$areclamar.'<span></div>'; 
					$pos2 = strpos($reclamos,"<br>");					
					if($pos2 !== false){
						$R = explode("<br>",$reclamos);
						$reclamos = implode(" ",$R);
					}
					$unidad.= '<div class="linea"><span class="eti naranja">Reclamos: '.$reclamos.'<span></div>'; 
				}				
				
				$unidad.= '<div class="linea">'.$botReclamar.'</div>';
				
						
			} // $id_prestamo >0
		
			
		
		$unidad.= '</div>';
	} // $acc == "prestados"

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

function RestaDays($fecha, $ndiasarestar){
    list($dia, $mes, $año) = explode("/", $fecha);
    $nueva = mktime(0, 0, 0, $mes, $dia, $año) - $ndiasarestar * 24 * 60 * 60;
    $nuevafecha = date("d/m/Y", $nueva); 
    return($nuevafecha);
}
	
function RestaWorkDays($fecha, $ndiashabilesarestar){
    $i=0;
    $inhabiles = array('24/12/'.date("Y").'','31/12/'.date("Y"), '09/07/'.date("Y"), '25/07/'.date("Y"), '16/11/'.date("Y"));
	
	while ($i < $ndiashabilesarestar){
		$fecha = RestaDays($fecha, 1); 
		list($dia, $mes, $año) = split("/", $fecha);
		if(date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 6 && date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 7){
            if(!in_array($fecha,$inhabiles)){$i += 1;}
        }
	} // while
	return $fecha;
}

?>