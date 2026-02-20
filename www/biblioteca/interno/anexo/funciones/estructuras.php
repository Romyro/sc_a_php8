<?php
//echo $_SESSION["PERMISO"];
function armarHistoricos($db,$re,$accion){
	$m = ""; //movimiento
	if($accion=="hUsUn"){
		$m = '<div class="subcolumns lista">';
		$m.= '<div class="c50l"><div class="subc"><label>Prestado</label></div></div>';
		$m.= '<div class="c50r"><div class="subc"><label>Devuelto</label></div></div>';
		$m.= '</div>';
	}//($accion=="porUsUn")
		
	if($accion=="hUn"){
		$m = '<div class="subcolumns lista">';
		$m.= '<div class="c10l"><div class="subc"><label>Inv.</label></div></div>';
		$m.= '<div class="c60l"><div class="subcl"><label>Unidad</label></div></div>';
		$m.= '<div class="c15l"><div class="subc"><label>Prestado</label></div></div>';
		$m.= '<div class="c15r"><div class="subc"><label>Devuelto</label></div></div>';
		$m.= '</div>';
	}
	
	if($accion=="hUs"){
		$m = '<div class="subcolumns lista">';
		$m.= '<div class="c70l"><div class="subcl"><label>Usuario</label></div></div>';
		$m.= '<div class="c15l"><div class="subc"><label>Prestado</label></div></div>';
		$m.= '<div class="c15r"><div class="subc"><label>Devuelto</label></div></div>';
		$m.= '</div>';
	}

	while(!$re->EOF){	
		// Datos tabla uni_historicos
		if(isset($re->fields['id_historico'])){$id_historico = $re->fields['id_historico']; }	
		if(isset($re->fields['id_prestamo'])){$id_prestamo = $re->fields['id_prestamo']; }	
		if(isset($re->fields['id_usuario'])){$id_usuario = $re->fields['id_usuario']; }		
		if(isset($re->fields['inventario'])){$inventario = $re->fields['inventario']; }				
		if(isset($re->fields['fecha'])){
			$fecha = $re->fields['fecha']; 
			$fecha = date("d/m/Y",strtotime($fecha)); 
		}							
		if(isset($re->fields['alta'])){
			$alta = $re->fields['alta']; 
			$alta = date("d/m/Y",strtotime($alta)); 			
		}		
		$ip_prestamo=""; $ip_devolucion="";
		if(isset($re->fields['ip_prestamo'])){$ip_prestamo = $re->fields['ip_prestamo']; }	
		if(isset($re->fields['ip_devolucion'])){$ip_devolucion = $re->fields['ip_devolucion']; }				
		// Datos tabla uni_clientes
		$apellido=""; $nombre=""; 
		if(isset($re->fields['apellido'])){$apellido = $re->fields['apellido']; }
		if(isset($re->fields['nombre'])){$nombre = $re->fields['nombre']; }
		if(isset($re->fields['dom_lab'])){$dom_lab = $re->fields['dom_lab']; }
		if(isset($re->fields['tel_lab'])){$tel_lab = $re->fields['tel_lab']; }
		if(isset($re->fields['mail_lab'])){$mail_lab = $re->fields['mail_lab']; }
		
		
		// Datos vista v_unidades
		$duplicado=""; $titulo="";
		if(isset($re->fields['autor'])){$autor = $re->fields['autor']; }
		if(isset($re->fields['titulo'])){$titulo = $re->fields['titulo']; }
		if(isset($re->fields['repetido'])){$duplicado = $re->fields['repetido']; }
		if(isset($re->fields['relaciona_a'])){$relaciona_a = $re->fields['relaciona_a']; }		
		///////////////////////////////////////////////////
		//** BUSCAR DUPLICADOS			
		$copiaDe=""; $ti=""; $au=""; $ed=""; $ub="";	
				
		if($duplicado=="S" OR $duplicado=="s"){//echo "entro<br>";
			$origen = buscaO($inventario,$db); //echo "ORIGEN = ".$origen;
			//Buscar Datos del libro original
			$sql2 = "SELECT titulo, autor, editorial, ubicacion FROM v_unidades WHERE inventario LIKE '".$origen."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can2; return;
			if($can2>0){
				$ti = strtoupper($res2->fields['titulo']);
				$au = $res2->fields['autor'];
				$ed = $res2->fields['editorial'];
				$ub = $res2->fields['ubicacion'];
				if(isset($re->fields['titulo']) AND $titulo==""){$titulo = $ti; } //echo $titulo;
				if($titulo=="" AND $ti!=""){$titulo=$ti; }
				if(isset($re->fields['autor']) AND $autor==""){$autor = $au; }
				if(isset($re->fields['editorial']) AND $editorial==""){$editorial = $ed; }
				//if($editorial==""){$editorial = $ed; }
				$copiaDe = 'Duplicado de Inv.: '.$origen.' - Ubi.: '.$ub.'';	
			}//($can2>0)//Fin de Buscar Datos del libro original				
		}//** FIN BUSCAR DUPLICADOS
						
		if($accion=="aUsUn" OR $accion=="aUn" OR $accion=="aUs"){$alta="-"; }
		
		if($accion=="hUs" OR $accion=="aUs"){
			$m.= '<div class="subcolumns lista">';
			$m.= '<div class="c70l"><div class="subcl">';
			$m.= $apellido.', '.$nombre.' - '.$dom_lab.' - ';
			$m.= '<label>T&eacute;l. </label>'.$tel_lab.' - ';
			$m.= '<label>Email: </label>'.$mail_lab;
			$m.= '</div></div>';
			$m.= '<div class="c15l"><div class="subc">'.$fecha;
			if($ip_prestamo!=""){$m.='<br><label class="ip">Ip '.$ip_prestamo.'</label>';}
			$m.= '</div></div>';
			$m.= '<div class="c15r"><div class="subc">'.$alta;
			if($ip_devolucion!=""){$m.='<br><label class="ip">Ip '.$ip_devolucion.'</label>';}
			$m.= '</div></div>';
			$m.= '</div>';
		}
		
		if($accion=="hUn" OR $accion=="aUn"){
			$m.= '<div class="subcolumns lista">';
			$m.= '<div class="c10l"><div class="subc">'.$inventario.'</div></div>';
			$m.= '<div class="c60l"><div class="subcl">'.$titulo.'<br>'.$copiaDe.'</div></div>';
			$m.= '<div class="c15l"><div class="subc">'.$fecha;
			if($ip_prestamo!=""){$m.='<br><label class="ip">Ip '.$ip_prestamo.'</label>';}
			$m.= '</div></div>';
			$m.= '<div class="c15r"><div class="subc">'.$alta;
			if($ip_devolucion!=""){$m.='<br><label class="ip">Ip '.$ip_devolucion.'</label>';}
			$m.= '</div></div>';
			$m.= '</div>';		
		}
		
		
		if($accion=="hUsUn" OR $accion=="aUsUn"){
			$m.= '<div class="subcolumns lista">';
			$m.= '<div class="c50l"><div class="subc">'.$fecha;
			if($ip_prestamo!=""){$m.='<br><label class="ip">Ip '.$ip_prestamo.'</label>';}
			$m.= '</div></div>';
			$m.= '<div class="c50r"><div class="subc">'.$alta;
			if($ip_devolucion!=""){$m.='<br><label class="ip">Ip '.$ip_devolucion.'</label>';}
			$m.= '</div></div>';
			$m.= '</div>';
		}//($accion=="porUsUn")
		
		$re->MoveNext();			
	}//while(!$re->EOF)		
	return utf8_encode($m);
}

// Funcion que recorre solamente los campos de v_unidades
function armarUnidades($db,$re,$accion){//echo $accion; 
	$u=""; $titulo=""; $tema=""; $autor=""; $editorial=""; $aaaa=""; $duplicado="";
	while(!$re->EOF){		
		if(isset($re->fields['mfn'])){$mfn = $re->fields['mfn']; }	
		if(isset($re->fields['inventario'])){$inventario = $re->fields['inventario']; }		 
		if(isset($re->fields['autor'])){$autor = $re->fields['autor']; }
		if(isset($re->fields['titulo'])){$titulo = $re->fields['titulo']; } //echo $titulo; exit;
		if(isset($re->fields['repetido'])){$duplicado = $re->fields['repetido']; }
		if(isset($re->fields['relaciona_a'])){$relaciona_a = $re->fields['relaciona_a']; }	
		if(isset($re->fields['editorial'])){$editorial = $re->fields['editorial']; }
		if(isset($re->fields['aaaa'])){$aaaa = $re->fields['aaaa']; }
		if(isset($re->fields['tomo'])){$tomo = $re->fields['tomo']; }
		if(isset($re->fields['revista'])){$revista = $re->fields['revista']; }
		if(isset($re->fields['ubicacion'])){$ubicacion = $re->fields['ubicacion']; }
		if(isset($re->fields['tema_referencia'])){$tema = $re->fields['tema_referencia']; }
		if(isset($re->fields['pagina'])){$pagina = $re->fields['pagina']; }
		if(isset($re->fields['observaciones'])){$observaciones = $re->fields['observaciones']; }		
		if(isset($re->fields['paginas'])){$paginas = $re->fields['paginas']; }
		if(isset($re->fields['observacion'])){$observacion = $re->fields['observacion']; }
		//if(isset($re->fields['edicion'])){$edicion = $re->fields['edicion']; }		
		$edicion = $re->fields['edicion']; 		
		///////////////////////////////////////////////////
		//** BUSCAR DUPLICADOS			
		$copiaDe=""; $ti=""; $au=""; $ed=""; $ub="";					
		if($duplicado=="S" OR $duplicado=="s"){//echo "entro<br>";
			$origen = buscaO($inventario,$db); //echo "ORIGEN = ".$origen;
			//Buscar Datos del libro original
			$sql2 = "SELECT titulo, autor, editorial, ubicacion FROM v_unidades WHERE inventario LIKE '".$origen."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can2; return;
			if($can2>0){
				$ti = strtoupper($res2->fields['titulo']);
				$au = $res2->fields['autor'];
				$ed = $res2->fields['editorial'];
				$ub = $res2->fields['ubicacion'];
				$titulo = $ti; 
				$autor = $au; 
				$editorial = $ed; 				
				$copiaDe = 'Duplicado de Inv.: '.$origen.' - Ubi.: '.$ub.'';	
			}//($can2>0)//Fin de Buscar Datos del libro original				
		}//** FIN BUSCAR DUPLICADOS		
		
		if($accion=="boleta"){				
			$u.= '<div class="sublista">';
			$u.= '<div class="c10l">'.$inventario.'</div>';
			$u.= '<div class="c10l">'.$ubicacion.'</div>';
			$u.= '<div class="c80r">';
			$u.= '<span class="tit">'.$titulo.'</span>'; 
			if($autor==""){$autor="-"; }
			$u.= '<br><label>Autor: </label>'.$autor.'<label>&nbsp; | &nbsp;</label>'; 	
			if($tomo!=""){$u.='<label>Tomo: </label>'.$tomo.'&nbsp; | &nbsp;'; }
			$u.='<label>A&ntilde;o: </label>'.$aaaa.'&nbsp; | &nbsp;'; 
			if($edicion!=""){$u.='<label>Edic.: </label>'.$edicion.'&nbsp; | &nbsp;'; }
			if($editorial==""){$editorial="-"; }
			$u.='<label>Editorial: </label>'.$editorial; 
			
			if($copiaDe!=""){$u.= '<br>'.$copiaDe; }
			$u.= '</div>';
			$u.= '</div>';
		}else{	
			$u.= '<div class="linea">';
			$u.= '<span class="titulo">'.$titulo.'</span><br>';		 
			if($tema!=""){$u.= '<label>Tema: </label>'.$tema.'<br>'; }
			if($autor!=""){$u.= '<label>Autor: </label>'.$autor.'<br>'; }	
			$u.= '<label>Inv.: </label>'.$inventario.' ';
			if($editorial!=""){$u.='| <label>Editorial: </label>'.$editorial.' '; }
			if($edicion>0){$u.='| <label>Edi.: </label>'.$edicion.' '; }
			if($tomo!=""){$u.='| <label>Tomo: </label>'.$tomo.' '; }
			if($aaaa!="0000"){$u.='| <label>A&ntilde;o: </label>'.$aaaa.' '; }
			if($ubicacion!="" OR $ubicacion=="R" OR $ubicacion=="r"){$u.='| <label>Ubica: </label>'.$ubicacion.' '; }		
			if($copiaDe!=""){$u.= '<br>'.$copiaDe.''; }
			$u.= '</div>';		
		}		
		$re->MoveNext();					
	}//while(!$re->EOF)	
	
	if($accion=="boleta"){
		$u.= '<div class="subcolumns">';
		$u.= '<div class="c100l">';
		$u.= '<label><br>Total: '.$re->RecordCount().' Unidad/es.</label>';
		$u.= '</div>';
		$u.= '</div>';
	}
	return utf8_encode($u);
}


function armarUsuarios($db,$re,$accion){//echo $accion; exit;
	$usuarios = "";
	$cUs = $re->RecordCount(); 
	while(!$re->EOF){	
		$idUs = $re->fields['id_usuario']; //echo $idUs;
		$ape = $re->fields['apellido'];
		$nom = $re->fields['nombre'];
		$tip = $re->fields['tipodoc'];
		$dni = $re->fields['dni'];
		$cat = $re->fields['categoria'];
		$doL = $re->fields['dom_lab']; 
		$teL = $re->fields['tel_lab']; 
		$maL = $re->fields['mail_lab'];
		$doP = $re->fields['dom_part'];
		$tefP = $re->fields['telf_part']; //telefono fijo
		$temP = $re->fields['telm_part']; //telefono móvil
		$maP = $re->fields['mail_part'];
		$obs = $re->fields['observaciones'];
		
		if($cat=="R"){
			if($doL==""){$doL = $doP;}
			if($teL==""){
				if($tefP!=""){$teL = $tefP; }
				else{$teL = $temP; }
			}
			if($maL==""){$maL = $maP;}
		}//($cat=="R")
		/*
		if($accion=="deudores"){
			$usuarios.= '<div class="lista"><a href="#" onclick="buscarPr(\'\',\''.$idUs.'\',\'\',\'\',\'porUs\')">';
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }
			if($accion=="deudores"){
				$usuarios.= ' - Prestados: <span class="rojo">'.$re->fields['total'].'</span>';
			}
			$usuarios.= '</a></div>';
		}*/
		
		if($accion=="porUs"){
			/*$usuarios.='<div class="linea"><span class="apenom">'.$ape.', '.$nom.'</span> ';
			if($doL!=""){$usuarios.= ' - '.$doL; }
			if($teL!=""){$usuarios.= ' - <label>T&eacute;l. </label>'.$teL; }
			if($maL!=""){$usuarios.= ' - <label>Email: </label><a href="mailto:'.$maL.'" class="correo">'.$maL.'</a>'; }		
			$usuarios.='</div>';*/		
		}	
		
		if($accion=="historial"){
			/*$usuarios.= '<div class="lista"><a onclick="eligeUsH(\''.$idUs.'\',\''.$ape.'\',\''.$nom.'\')">';
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }			
			$usuarios.= '</a></div>';*/
		}
				
		if($accion=="paraPrestar"){
			$tieneficha=false;
			//$usuarios.= '<div class="panel">';
			
			if(strtoupper(trim($obs))!='FF' AND strtoupper(trim($obs))!='AF'){
				
				$usuarios.= '<a onclick="eligeUs(\''.$idUs.'\',\''.$ape.'\',\''.$nom.'\',\''.$doL.'\',\''.$teL.'\',\''.$maL.'\')">';
			}			
			if(strtoupper(trim($obs))=='FF' OR strtoupper(trim($obs))=='AF'){$usuarios.= '<a>'; }
			
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }					
			if(strtoupper(trim($obs))=='FF'){$usuarios.= ' | <label class="eti rojo">Cargar Ficha</label>'; }
			if(strtoupper(trim($obs))=='AF'){$usuarios.= ' | <label class="eti rojo">Actualizar Ficha</label>'; }			
			$usuarios.= '</a>';
			//$usuarios.= '</div>';	
		}
		
		if($accion=="neoA" OR $accion=="neoD"){			
			$usuarios.= '<div class="lista"><a onclick="eligeUs(\''.$idUs.'\',\''.$ape.'\',\''.$nom.'\',\''.$doL.'\',\''.$teL.'\',\''.$maL.'\')">';
			if($dni!="" AND $dni!=0){$usuarios.= $dni.' - '; }
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }			
			$usuarios.= '</a>';
			//$usuarios.= '</div>';	
		}
		
		if($accion=="listarDevolver"){			
			$usuarios.= '<div class="lista"><a ';
			$usuarios.= 'onclick="buscarPr(\'\',\''.$idUs.'\',\'\',\'\',\'paraDevolver\')">';
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }			
			$usuarios.= '</a></div>';	
		}
		
		if($accion=="paraDevolver"){			
			$usuarios.= '<div class="linea"><span class="apenom">';
			$usuarios.= $ape.', '.$nom.'</span>';
			$usuarios.= '<br>'.$doL;
			$usuarios.= '<br><label>Tel.: </label>'.$teL;
			$usuarios.= ' - <label>Email: </label><a href="mailto:'.$maL.'">'.$maL.'</a>';
			$usuarios.= '</div>';	
		}
		
		if($accion=="boleta"){		
			$usuarios.= '<div class="subcolumns">';
			$usuarios.= '<div class="c100l">';
			$usuarios.= $ape.', '.$nom;
			$usuarios.= '<br>'.$doL;
			$usuarios.= '<br><label>Tel.: </label>'.$teL;
			$usuarios.= ' - <label>Email: </label><a href="mailto:'.$maL.'">'.$maL.'</a>';
			$usuarios.= '</div></div>';					
		}//boleta
		
		
		$re->MoveNext();	
	}//while
	if($cUs>1){
		//$usuarios = '<button id="listaU" class="accordion">Usuarios: '.$cUs.'</button><div class="panel">'.$usuarios.'</div>';
	}	
	return utf8_encode($usuarios);
}

function armarUniPres($db,$re,$accion){//echo $accion.'<br>'; exit;
	$li = ""; //libro
	$fecha = ""; //fecha del prestamo
	$copiaDe = "";
	$c = 0;
	if($re->RecordCount()>0){
		$c = '<div class="total"><label>PRESTADOS: '.$re->RecordCount().'</label></div>';	
	}	
	while(!$re->EOF){	
		$inventario = $re->fields['inventario']; // echo "inventario".$inventario; //exit;
		$titulo = strtoupper($re->fields['titulo']);  //echo "titulo ". $titulo; //exit;
		$tema = $re->fields['tema_referencia']; //echo "tema: ".$tema; //exit;
		$autor = $re->fields['autor'];
		$editorial = $re->fields['editorial']; 
		$edicion = $re->fields['edicion']; 
		$aaaa = $re->fields['aaaa']; 
		$tomo = $re->fields['tomo']; 			
		$revista = $re->fields['revista'];		
		$ubicacion = $re->fields['ubicacion']; 			
		$duplicado = $re->fields['repetido'];
		//echo $duplicado.'<br>'; exit;
		///////////////////////////////////////////////////
		//** BUSCAR DUPLICADOS						
		if($duplicado=="S" OR $duplicado=="s"){//echo "entro<br>";
			$origen = buscaO($inventario,$db); //echo "ORIGEN = ".$origen;
			//Buscar Datos del libro original
			$sql2 = "SELECT * FROM v_unidades WHERE inventario LIKE '".$origen."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount();
			if($can2>0){
				$ti = strtoupper($res2->fields['titulo']);
				$au = $res2->fields['autor'];
				$ed = $res2->fields['editorial'];
				$ub = $res2->fields['ubicacion'];
				if($titulo==""){$titulo = $ti; }
				if($autor==""){$autor = $au; }
				if($editorial==""){$editorial = $ed; }
				$copiaDe = '<div>Duplicado de Inv.: '.$origen.' - Ubi.: '.$ub.'</div>';	
			}//($can2>0)//Fin de Buscar Datos del libro original				
		}//** FIN BUSCAR DUPLICADOS
		
				
		$fecha = $re->fields['fecha']; $fecha = date("d/m/Y",strtotime($fecha)); 				
		$li.= '<li><span class="titulo">'.$titulo.'</span><br>'; 
		if($fecha!=""){
			$li.='<label>Prestado el: </label>'.$fecha.' - ';
			$li.='<label>Vencimiento: </label><span class="rojo">'.AddWorkDays($fecha,"5").'</span><br>'; 		}
		if($tema!=""){$li.= '<label>Tema: </label>'.$tema.'<br>'; }	
		if($autor!=""){$li.= '<label>Autor: </label>'.$autor.' '; }				
		$li.= ' <label>Inv.: </label>'.$inventario.' '; 
		if($editorial!=""){$li.='| <label>Editorial: </label>'.$editorial.' '; }
		if($edicion>0){$li.='| <label>Edi.: </label>'.$edicion.' '; }
		if($tomo!=""){$li.='| <label>Tomo: </label>'.$tomo.' '; }
		if($aaaa!="0000"){$li.='| <label>A&ntilde;o: </label>'.$aaaa.' '; }
		if($ubicacion!="" OR $ubicacion=="R"){$li.='| <label>Ubica: </label>'.$ubicacion.' '; }		
		$li.= $copiaDe; 
		$ip = $re->fields['ip'];
		if($ip!=""){$li.= '<br><label class="ip">* Prest&oacute;: Ip '.$ip.'</label>'; }
		// FIN ARMAR LIBRO	
		$li.= '</li>'; //return $li;		
		$re->MoveNext();		
	}//while(!$re->EOF)
	if($li!=""){$li = '<ul>'.$li.'</ul>'; }
	
	return utf8_encode($c.$li);
}


function armarUnPrUs($db,$re,$accion){//echo $accion; exit;
	//echo $ip; exit; 
	$dato = "";	$encabezado="";	$i=0;
	//$tore='<input id="tore" type="text" placeholder="Tomo - Revista">'; // campo tomo revista cuando tomo y revista tienem mismo inventario
	$n = 5; // días hábiles para tener un libro
	
	
	
	while(!$re->EOF){	
		$idE=""; $inventario=""; $tipo=""; $tomo=""; $revista=""; $mes=""; $titulo=""; $tema=""; $autor=""; $ubica="";
		$editorial=""; $aaaa=""; $paginas=""; $unidades="";
		
		if(isset($re->fields['id_ejemplar'])){$idE = $re->fields['id_ejemplar']; }		
		if(isset($re->fields['inventario'])){$inventario = $re->fields['inventario']; }
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['tomo'])){$tomo = $re->fields['tomo']; }
		if(isset($re->fields['revista'])){$revista = $re->fields['revista']; }
		if(isset($re->fields['mes'])){$mes = $re->fields['mes']; }
		if(isset($re->fields['titulo'])){$titulo = $re->fields['titulo']; }
		if(isset($re->fields['tema'])){$tema = $re->fields['tema']; }
		if(isset($re->fields['autor'])){$autor = $re->fields['autor']; }
		if(isset($re->fields['ubica'])){$ubica = $re->fields['ubica']; }			
		if(isset($re->fields['editorial'])){$editorial = $re->fields['editorial']; }
		if(isset($re->fields['aaaa'])){$aaaa = $re->fields['aaaa']; }
		if(isset($re->fields['paginas'])){$paginas = $re->fields['paginas']; }
		if(isset($re->fields['unidades'])){$unidades = $re->fields['unidades']; }
		
		///////////////////////////////////////////////////
		// Datos de la tabla axo_prestamos
		$idP="";  $fecha = ""; $ip=""; $prevista="";  //revista prestada en caso de tomo igual inventario revista
		if(isset($re->fields['id_prestamo'])){$idP = $re->fields['id_prestamo']; }
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; }
		if($fecha!=""){$fecha = date("d/m/Y",strtotime($fecha)); }
		if(isset($re->fields['ip'])){$ip = $re->fields['ip']; }
		if(isset($re->fields['prevista'])){$prevista = $re->fields['prevista']; }
		
		///////////////////////////////////////////////////
		// Datos de la tabla uni_clientes
		$idU=""; $apellido=""; $nombre=""; 
		if(isset($re->fields['id_usuario'])){$idU = $re->fields['id_usuario']; }
		if(isset($re->fields['apellido'])){$apellido = $re->fields['apellido']; }
		if(isset($re->fields['nombre'])){$nombre = $re->fields['nombre']; }
		/*if(isset($re->fields['dni'])){$dni = $re->fields['dni']; }
		if(isset($re->fields['cargo'])){$cargo = $re->fields['cargo']; }
		if(isset($re->fields['categoria'])){$categoria = $re->fields['categoria']; }
		if(isset($re->fields['dom_lab'])){$dom_lab = $re->fields['dom_lab']; }
		if(isset($re->fields['tel_lab'])){$tel_lab = $re->fields['tel_lab']; }
		if(isset($re->fields['mail_lab'])){$mail_lab = $re->fields['mail_lab']; }
		if(isset($re->fields['dom_part'])){$dom_part = $re->fields['dom_part']; }
		if(isset($re->fields['telf_part'])){$telf_part = $re->fields['telf_part']; }
		if(isset($re->fields['telm_part'])){$telm_part = $re->fields['telm_part']; }
		if(isset($re->fields['mail_part'])){$mail_part = $re->fields['mail_part']; }*/
		
		
		if($accion=="verEstado"){
			
			//$dato = '<button class="accordion" id="listaUnidad>Unidad </button>';
		//	$dato.= '<div class="panel">';
			$dato.= '<div class="row">';
			$dato.= '<div class="c15 cen">'.$inventario.'</div>';
			$dato.= '<div class="c85">';
				$dato.= $titulo;
				if($tomo!=""){$dato.=' | <span class="eti">Tomo.: </span>'.$tomo; }
				if($autor!=""){$dato.= '<br><span class="eti">Autor: </span>'.$autor; }
				
				
				
			// Estado				
				$dato.= '<div class="estado">';
				if($idP!=""){// Unidad Prestada						
					$dato.='<span class="rojo">PRESTADO: </span> ';
					$dato.= $fecha. ' - <span class="rojo">Vencimiento: </span>'.AddWorkDays($fecha,"5");
					$dato.= '<br>'.$apellido.", ".$nombre;	
					$dato.= '<br>Ip: '.$ip;				
				}
				
				if($idP===""){//unidad disponible
					$dato.= '<a id="a'.$inventario.'" ' ;
					$dato.= 'onclick="eligeUn(\''.$inventario.'\',\''.$ubica.'\',\''.$autor.'\',\''.$titulo.'\',\''.$tomo.'\')">Seleccionar</a>';
					//inventario,ubicacion,autor,titulo
				}
			
				$dato.= '</div>'; 
			// Fin Estado
			
			$dato.= '</div>'; // cierra class="c85"
			$dato.= '</div>'; // cierra row
			
		}//verEstado
		

		
		$re->MoveNext();		
	}//while(!$re->EOF)
	
	
	if($accion=="verEstado"){
		
		/*$encabezado = '<span class="registros"><label>REGISTROS: '.$re->RecordCount().'</label></span>';
		$encabezado.= '<div class="subcolumns encabeza">';
		$encabezado.= '<div class="c15l centrado"><label>Inv.</label></div>'; 
		$encabezado.= '<div class="c15l centrado"><label>Ubi.</label></div>';
		$encabezado.= '<div class="c70r"><label>Unidad</label></div>';
		$encabezado.= '</div>';
		$dato = '<div id="sonEstados">'.$encabezado.$dato.'</div>';*/
	}//verEstado
	/*
	if($accion=="porFec"){
		$encabezado = '<div class="subcolumns"><div class="c100l"><div class="subcl"><h4>';
		$encabezado.= $fecha.'</h4><h6>Unidades Prestadas NO Devueltas: '.$re->RecordCount();
		$encabezado.= '</h6></div></div>';
		$encabezado.= '</div>';		
		$encabezado.= '<div class="subcolumns"><div class="c100l"><div class="subcl">';
		$encabezado.= '&nbsp; </div></div></div>';
		
		$encabezado.= '<div class="subcolumns menor" style="border-bottom:3px solid #F8F8F8; ">';
		$encabezado.= '<div class="c10l"><div class="subc"><label>Inv.</label></div></div>';
		$encabezado.= '<div class="c45l"><div class="subcl"><label>T&iacute;tulo</label></div></div>';
		$encabezado.= '<div class="c45r"><div class="subcl"><label>Usuario</label></div></div>'; 			
		$encabezado.= '</div>';		
		$dato = $encabezado.$dato;		
	}	
	
	if($accion=="todos"){
		$encabezado = '<div class="subcolumns lista"><div class="c100l"><div class="subcl">';
		$encabezado.= '<br>Unidades Prestadas NO Devueltas: '.$re->RecordCount();
		$encabezado.= '</div></div>';
		$encabezado.= '</div>';		
		$encabezado.= '<div class="subcolumns"><div class="c100l"><div class="subcl">';
		$encabezado.= '&nbsp; </div></div></div>';
		
		$encabezado.= '<div class="subcolumns menor" style="border-bottom:3px solid #F8F8F8; ">';
		$encabezado.= '<div class="c10l"><div class="subc"><label>Inv.</label></div></div>';
		$encabezado.= '<div class="c30l"><div class="subcl"><label>T&iacute;tulo</label></div></div>';
		$encabezado.= '<div class="c30l"><div class="subcl"><label>Usuario</label></div></div>'; 
		$encabezado.= '<div class="c15l"><div class="subc"><label>Prestado</label></div></div>';		
		$encabezado.= '<div class="c15r"><div class="subc"><label>Venci.</label></div></div>';				
		$encabezado.= '</div>';		
		$dato = $encabezado.$dato;
	}
	*/
	return utf8_encode($dato); 
}



?>
<?php
function escapaComillas($str){
	$str = str_replace("'", "\'", $str);  
	$str = str_replace('"', "\'", $str);  
	return($str);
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
		

function buscaO($inv,$db){
	$origen = 0;
	$sql = "SELECT inventario, repetido, relaciona_a FROM v_unidades WHERE relaciona_a LIKE '".$inv."' ";
	//echo "<br>".$sql."<br>"; 
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	//echo $can;
	if($can>0){
		$in = $res->fields['inventario']; 
		$du = strtoupper($res->fields['repetido']); //echo $du.'<br>';
		$re = $res->fields['relaciona_a']; 
		if($du=="S"){$origen = buscaorigen($in,$db); }
		else{$origen = $in; }		
	}  
	return $origen;
}

function buscaorigen($inv,$db){
	$origen = 0;
	$sql = "SELECT inventario, repetido, relaciona_a FROM v_unidades WHERE relaciona_a LIKE '".$inv."' ";
	//echo "<br>".$sql."<br>"; 
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	//echo $can;
	if($can>0){
		$in = $res->fields['inventario']; 
		$du = strtoupper($res->fields['repetido']); //echo $du.'<br>';
		$re = $res->fields['relaciona_a']; 
		if($du=="S"){$origen = buscaorigen($in,$db); }
		else{$origen = $in; }		
	}  
	return $origen;
}
?>