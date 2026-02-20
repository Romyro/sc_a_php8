<?php // error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
//header('Content-Type: text/html; charset=ISO-8859-1'); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar al Sevidor MySQL!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
$A = array('á','é','í','ó','ö','ú','ü','Á','É','Í','Ó','Ö','Ú','Ü');
$S = array('a','e','i','o','o','u','u','A','E','I','O','O','U','U');
//$cadena = str_replace($A,$S,$cadena);	
$B = array('(Director)', '(Coordinador)');
$C = array('','');
//$cadena = str_replace($B,$C,$cadena);	

//*****************************************************************************************
//** FUNCION FILTROS
//*****************************************************************************************

if($funcion=="filtros"){
// *** Filtro "tipo" ***
	$opT = '<label>Tipo</label><br>';
	$opT.= '<select id="tipo" onChange="listar()"><option value="T">Todos</option>';
	$opT.= '<option value="L">Libro</option><option value="R">Revista</option><option value="C">Ley</option></select>'; //C=códigos y todas las leyes

//*** Filtro "editorial" ***
	$opE = '<label>Editorial</label><br>';
	$opE.= '<select id="editorial" onChange="listar()"><option value="T">Todas</option>';
	$opE.= '</select>'; //echo $opE; exit;

//*** Filtro "Año" ***
	$opA = '<label>A&ntilde;o</label><br><select id="aaaa" onChange="listar()">';
	$opA.= '<option value="T">Todos</option></select>'; 

//*** Filtro "Mes" ***
	$opM = '<label>Mes</label><br><select id="mes" onChange="listar()"><option value="T">Todos</option>';
	$opM.= '</select>'; //echo $opM; exit;

//*** Filtro "Inventario" ***
	$opI = '<label>Inv</label><br><select id="inventario" onChange="listar()">';
	$opI.= '<option value="T">Todos</option></select>'; 
	
//*** Filtro "Titulo" ***
	$opTi = '<label>T&iacute;tulo</label><br>';
	$opTi.= '<select id="titulo" onChange="listar()"><option value="T">Todos</option>';
	$opTi.= '</select>'; 
	
//*** Filtro "Autor" ***
	$opAu = '<label>Autor/s</label><br>';
	$opTi.= '<select id="autor" onChange="listar()"><option value="T">Todos</option>';
	$opTi.= '</select>'; 
	
//*** Salida ***
	$f = '<div class="subcolumns">';
	$f.= '<div class="c10l"><div class="hi">'.$opT.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opA.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opM.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opE.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opI.'</div></div>';
	$f.= '<div class="c25l"><div class="hi">'.$opTi.'</div></div>';
	$f.= '<div class="c25r"><div class="hi">'.$opAu.'</div></div></div>';
	$f.= '<!--subcolumns-->';
	echo $f; exit;
}

//*****************************************************************************************
//** FUNCION LISTAR
//*****************************************************************************************

if($funcion=="listar"){	
	$datos = ""; $li = ""; $duplicado=false;
	$Tipo = array(); $Editorial = array(); $Aaaa = array(); $Mes = array(); 
	$Titulo = array(); $Autor = array();
	
	$sql = "SELECT axo_ejemplares.*, axo_unidades.id_unidad, axo_unidades.uni_inventario AS invD, axo_unidades.uni_ubicacion FROM axo_ejemplares ";
	$sql.= "LEFT Join axo_unidades ON axo_ejemplares.id_ejemplar = axo_unidades.id_ejemplar "; 

	if(trim(strtoupper($tipo))=="T"){$sql.= "WHERE tipo NOT LIKE '' "; }
	if(trim(strtoupper($tipo))=="L"){$sql.= "WHERE tipo LIKE 'Lib%' "; }
	if(trim(strtoupper($tipo))=="R"){$sql.= "WHERE tipo LIKE 'Rev%' "; }
	if(trim(strtoupper($tipo))=="C"){$sql.= "WHERE tipo LIKE 'Ley%' "; } //C=Códigos y leyes
	if(trim(strtoupper($editorial))!="T"){$sql.= "AND editorial LIKE '".$editorial."' "; }
	if(trim(strtoupper($aaaa))!="T"){$sql.= "AND aaaa LIKE '".$aaaa."' "; }	
	if(trim(strtoupper($inventario))!="T"){
		$sql.= "AND (axo_ejemplares.inventario LIKE '".$inventario."' OR axo_unidades.uni_inventario LIKE '".$inventario." ') "; 
	}	
	if(trim(strtoupper($titulo))!="T"){$sql.= "AND titulo LIKE '".$titulo."' "; }		
	
	if($autor==""){$sql.= "AND (autor LIKE '' OR autor IS NULL) "; }
	else{if(trim(strtoupper($autor))!="T"){$sql.= "AND autor LIKE '%".$autor."%' "; }}
	
	if($mes==""){$sql.= "AND (mes LIKE '' OR mes IS NULL) "; }
	else{if(trim(strtoupper($mes))!="T"){$sql.= "AND mes LIKE '".$mes."' "; } }
	
	$sql.= "ORDER BY axo_ejemplares.inventario DESC "; //echo $sql; exit;
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can==0){exit; }
		
	$li = '<div class="subcolumns encabezado">';
	$li.= '<div class="c10l"><div class="hi">Tipo</div></div>';
	$li.= '<div class="c05l"><div class="hc">A&ntilde;o</div></div>';
	$li.= '<div class="c05l"><div class="hc">Mes</div></div>';
	$li.= '<div class="c20l"><div class="hi">Editorial</div></div>';
	$li.= '<div class="c10l"><div class="hi">Inv.</div></div>';
	$li.= '<div class="c50r"><div class="hd">Coincidencias: '.$can.'&nbsp;&nbsp;&nbsp;</div></div>';
	$li.= '</div>'; //echo $li; exit;		
	
	$opI = '<select id="inventario" onChange="listar()"><option value="T">Todos</option>';
	
	while(!$res->EOF){			
		// axo_ejemplares: id_ejemplar, inventario, tipo, tomo, revista, titulo, tema, autor, 
		// editorial, aaaa, paginas, unidades, isbn, invenMZ, ej_observaciones, ej_fealta, $invD, id_unidad
		$idE=""; $tipo=""; $tomo=""; $revista=""; $titulo=""; $tema=""; $autor=""; $ubicaE=""; 
		$editorial=""; $aaaa=""; $paginas=" "; $unidades=""; $isbn=" "; $invenMz=" ";
		$obs=""; $idR=" "; $mes=""; $inventario=""; $invD=""; $idU="";
		$idE = $res->fields['id_ejemplar'];
		if(isset($res->fields['inventario'])){$inventario = $res->fields['inventario']; } 
		if(isset($res->fields['invD'])){$invD = $res->fields['invD']; } //duplicado
		if(isset($res->fields['id_unidad'])){$idU = $res->fields['id_unidad']; } //duplicado
		if(isset($res->fields['id_ejemplar'])){$idE = $res->fields['id_ejemplar']; }		
		if(isset($res->fields['tipo'])){$tipo = $res->fields['tipo']; }
		if(isset($res->fields['tomo'])){$tomo = trim($res->fields['tomo']); }
		if(isset($res->fields['revista'])){$revista = trim($res->fields['revista']); }
		if(isset($res->fields['titulo'])){$titulo = trim($res->fields['titulo']); }
		if(isset($res->fields['tema'])){$tema = trim($res->fields['tema']); }
		$autor = $res->fields['autor']; 
		if(isset($res->fields['ubica'])){$ubicaE = trim($res->fields['ubica']); }
		if(isset($res->fields['editorial'])){$editorial = trim($res->fields['editorial']); }
		if(isset($res->fields['aaaa'])){$aaaa = trim($res->fields['aaaa']); } //echo $aaaa; exit;
		if(isset($res->fields['paginas'])){$paginas = trim($res->fields['paginas']); }
		if(isset($res->fields['unidades'])){$unidades = trim($res->fields['unidades']); }
		if(isset($res->fields['isbn'])){$isbn = trim($res->fields['isbn']); }		
		if(isset($res->fields['invenMZ'])){$invenMZ = trim($res->fields['invenMZ']); }
		if(isset($res->fields['ej_observaciones'])){$obs = trim($res->fields['ej_observaciones']); }
		if(isset($res->fields['idR'])){$idR = $res->fields['idR']; }		
		$mes = $res->fields['mes'];
		
//*** Tipo
		$li.= '<div class="subcolumns">';
		$li.= '<div class="c10l"><div class="hc">'.$tipo;
		if($tomo!="" AND $tipo=="Revista"){$li.='<br>'.$tomo; }
		if($tomo!="" AND $tipo=="Libro"){$li.='<br>Tomo: '.$tomo; }		
		$li.= '</div></div>';
		
		if($tipo=="Ley"){$tipo="Codigo"; }
		if(in_array(substr($tipo,0,1),$Tipo,true)) {}
		else{array_push($Tipo,substr($tipo,0,1));}
//*** Año		
		if(in_array($aaaa,$Aaaa,true)){/*echo "si esta"; */}
		else{array_push($Aaaa,$aaaa); }
		$li.= '<div class="c05l"><div class="hc">'.$aaaa.'</div></div>';
//*** Mes
		if(is_null($mes) == true){$mes="";}
		if($mes!="13"){
			if(in_array($mes,$Mes,true)){/*echo "si esta"; */}
			else{array_push($Mes, $mes);}
		}else{$mes=" "; }
		$li.= '<div class="c05l"><div class="hc">'.$mes.'</div></div>';
//*** Editorial		
		if(trim($editorial)!=""){
			if(in_array($editorial,$Editorial,true)){/*echo "si esta"; */}
			else{array_push($Editorial, $editorial);}
		}else{$editorial=" "; }
		$li.= '<div class="c20l"><div class="hi">'.$editorial.'</div></div>';
//*** Inventario
		$li.= '<div class="c10l"><div class="hi">';
		if($invD!=""){
			if($invD!=$inventario){
				$li.= '<a href="#" onclick="abreModal(\''.$idE.'\')">'.$invD.'</a>'; 
				$duplicado = true; 
				$opI.='<option value="'.$invD.'">'.$invD.'</option>';
			}
			if($invD==$inventario){
				$li.= '<a href="#" onclick="abreModal(\''.$idE.'\')">'.$inventario.'</a>'; 
				$duplicado=false; 				
				$opI.='<option value="'.$inventario.'">'.$inventario.'</option>';
				
			}
		}else{
			//$li.= $inventario;
			$li.= '<a href="#" onclick="abreModal(\''.$idE.'\')">'.$inventario.'</a>';
			$duplicado=false;		
			$opI.='<option value="'.$inventario.'">'.$inventario.'</option>';
		}
		$li.= '</div></div>';
		
		$li.= '<div class="c50r"><div class="hi">';
//*** Duplicado		
		if($duplicado==true){$datos = '<label>Duplicado de Inv. '.$inventario.'</label><br>'; }
		else{$datos = ""; }
//*** Titulo
		if(trim($titulo)!=""){
			$datos.= strtoupper(str_replace($A,$S,trim($titulo))); 
			if(in_array($titulo,$Titulo,true)){/*echo "si esta"; */}
			else{array_push($Titulo,$titulo); }
		}else{$datos.= ""; }
//*** Tema		
		if(trim($tema)!=""){
			if($datos==""){$datos = strtoupper(str_replace($A,$S,trim($tema)));}
			else{$datos.= '<br><label>Tema: </label>'.$tema; }
		}
//*** Autor		
		if(is_null($autor) == true){$autor=""; }
		if(trim($autor)!=""){
			if(stristr($autor,'(') !== false ){$autor = str_replace($B,$C,$autor); }
			//$prueba = stristr($autor,'romy'); echo "vdr: ".$prueba; exit;
			$datos.= '<br><label>Autor/s: </label>'.$autor; 
			$autor = strtoupper(str_replace($A,$S,trim($autor))); //Acentos
			$pos = strpos($autor,";");
			if($pos !== false){
				$A = array();
				$A = explode(";",$autor);	
				for($ia=0;$ia<count($A);$ia++){
					$a = trim($A[$ia]);
					if(in_array($a,$Autor,true)){/*echo "si esta"; */}
					else{array_push($Autor,$a); }					
				}//for
			}else{//($pos !== false)
				if(in_array($autor,$Autor,true)){/*echo "si esta"; */}
				else{array_push($Autor,$autor); }					
			}//($pos !== false)			
		}//(trim($autor)!="")		
		if($autor==""){
			if(in_array($autor,$Autor,true)){/*echo "si esta"; */}
			else{array_push($Autor,$autor); }					
		}//($autor=="")		
//*** Observaciones			
		if(trim($obs)!=""){$datos.= '<br><label>Observaciones: </label>'.$obs;}
//**		
		$li.= $datos;
		$li.= '</div></div>';		
		$li.= '</div><!--sucolumns-->';
			
		$res->MoveNext();			
	}//while(!$res->EOF)	
	$opI.='</select>';
	
// ** FILTROS **/
	sort($Tipo,SORT_STRING);
	sort($Editorial,SORT_STRING);
	sort($Aaaa,SORT_NUMERIC);	
	$Aaaa = array_reverse($Aaaa); //print_r($Aaaa); exit;
	sort($Mes,SORT_STRING);	
	sort($Titulo,SORT_STRING);
	sort($Autor,SORT_STRING);
	
	$opT = '<select id="tipo" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Tipo);$i++){
		$opT.='<option value="'.$Tipo[$i].'">';
		if($Tipo[$i]=="L"){$opT.='Libro</option>'; }
		if($Tipo[$i]=="R"){$opT.='Revista</option>'; }
		if($Tipo[$i]=="C"){$opT.='Ley</option>'; }
	}
	$opT.= '</select>';
		
	$opE = '<select id="editorial" onChange="listar()"><option value="T">Todas</option>';
	for($i=0;$i<count($Editorial);$i++){
		$opE.='<option value="'.$Editorial[$i].'">'.$Editorial[$i].'</option>'; 
	}
	$opE.= '</select>';
		
	$opA = '<select id="aaaa" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Aaaa);$i++){
		$opA.='<option value="'.$Aaaa[$i].'">'.$Aaaa[$i].'</option>'; 
	}
	$opA.= '</select>';
		
	$opM = '<select id="mes" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Mes);$i++){$opM.='<option value="'.$Mes[$i].'">'.$Mes[$i].'</option>'; }
	$opM.= '</select>';
	
	$opTi = '<select id="titulo" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Titulo);$i++){
		$opTi.='<option value="'.$Titulo[$i].'">'.$Titulo[$i].'</option>';
	}
	$opTi.= '</select>';
	
	$opAu = '<select id="autor" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Autor);$i++){
		$opAu.='<option value="'.$Autor[$i].'">'.$Autor[$i].'</option>';
	}
	$opAu.= '</select>'; //echo $opAu;  exit;

		
//*** Salida ***
	$f = '<div id="sonFiltros" class="subcolumns">';
	$f.= '<div class="c10l"><div class="hi"><label>Tipo</label><br>'.$opT.'</div></div>';
	$f.= '<div class="c05l"><div class="hi"><label>A&ntilde;o</label><br>'.$opA.'</div></div>';
	$f.= '<div class="c05l"><div class="hi"><label>Mes</label></label><br>'.$opM.'</div></div>';
	$f.= '<div class="c20l"><div class="hi"><label>Editorial</label><br>'.$opE.'</div></div>';
	$f.= '<div class="c10l"><div class="hi"><label>Inventario</label><br>'.$opI.'</div></div>';
	$f.= '<div class="c25l"><div class="hi"><label>Titulo</label><br>'.$opTi.'</div></div>';
	$f.= '<div class="c25r"><div class="hi"><label>Autor/s</label><br>'.$opAu.'</div></div>';
	//$f.= '<div class="c50r"><div class="hd"><br>Coincidencias: '.$can.'</div></div>';
	$f.= '</div><!--subcolumns-->';
	//echo $f; exit;
	echo $f.$li;
}

//*****************************************************************************************
//** FUNCION FALTANTES: usar solamente para saber qué números de inventarios faltan. 
//** Declarar $funcion = faltantes
//*****************************************************************************************
//$funcion = faltantes
if($funcion=="faltantes"){
	$idEa=0; 
	$inva=0;
	$sql = "(SELECT id_ejemplar, inventario, titulo FROM axo_ejemplares) ";
	$sql.= "UNION ";
	$sql.= "(SELECT id_ejemplar, uni_inventario, '' AS titulo FROM axo_unidades) ";
	$sql.= "ORDER BY 2 ";	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();
		while(!$res->EOF){		
			$idE = $res->fields['id_ejemplar']; 
			$inv = $res->fields['inventario']; //echo "inva: ".$inva." inv: ".$inv."<br>";
			$tit = $res->fields['titulo'];
			$resta = $inv - $inva;
			if($resta!=1){//$f = "inva: ".$inva." inv: ".$inv."<br>";
				$f = 'id_ejemplar: '.$idE.' inventario: '.$inv.' titulo: '.$tit.'<hr>'; 
				echo $f; //exit;
			}
			$inva = $inv;
		$res->MoveNext();			
	}//while
	exit;
}

//*****************************************************************************************
//** FUNCION BUSCAR
//*****************************************************************************************

if($funcion=="buscar"){
	$modal="";
	$ejemplar = "";
	$uni = "";
	$sql = "SELECT * FROM axo_ejemplares WHERE axo_ejemplares.id_ejemplar LIKE '".$idE."' "; 
	
	/*
	$sql = "SELECT axo_ejemplares.id_ejemplar, axo_ejemplares.inventario, axo_ejemplares.tipo, ";
	$sql.= "axo_ejemplares.tomo, axo_ejemplares.revista, axo_ejemplares.mes, ";
	$sql.= "axo_ejemplares.titulo, axo_ejemplares.tema, axo_ejemplares.autor, ";
	$sql.= "axo_ejemplares.ubica, axo_ejemplares.editorial, axo_ejemplares.aaaa, ";
	$sql.= "axo_ejemplares.paginas, axo_ejemplares.unidades, axo_ejemplares.isbn, ";
	$sql.= "axo_ejemplares.idR, ";
	$sql.= "axo_indices.id_indice, axo_indices.in_autor, axo_indices.in_titulo, ";
	$sql.= "axo_indices.in_tema, axo_indices.pagina, axo_indices.otro, axo_indices.mas ";		
	$sql.= "FROM axo_ejemplares AS axo_ejemplares ";
	$sql.= "LEFT JOIN axo_indices AS axo_indices ";
	$sql.= "ON axo_ejemplares.id_ejemplar = axo_indices.id_ejemplar ";
	$sql.= "WHERE axo_ejemplares.id_ejemplar LIKE '".$idE."' "; 
	*/
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo $can; exit;
	
	if($can=="1"){	
		$ejemplar = '<div class="linea"><span class="eti">Tipo: </span>'.$res->fields['tipo'].'<br>'; 
		$ejemplar.= $res->fields['titulo'];
		if($res->fields['tema']!=""){$ejemplar.= '<br><span class="eti">Tema: </span>'.$res->fields['tema']; }
		if($res->fields['autor']!=""){$ejemplar.= '<br><span class="eti">Autor: </span>'.$res->fields['autor']; }			
	
		if($res->fields['inventario']!=""){$uni = '<span class="eti">Inv.</span> '.$res->fields['inventario']; }
			
		if($res->fields['editorial']!=""){
			if($uni!=""){$uni.= ' | '; }
			$uni.= '<span class="eti">Editorial</span> '.$res->fields['editorial']; 
		}
			
		if($res->fields['paginas']!=""){
			if($uni!=""){$uni.= ' | '; }
			$uni.= '<span class="eti">P&aacute;gs.</span> '.$res->fields['paginas']; 
		}
				
		if($res->fields['aaaa']!=""){
			if($uni!=""){$uni.= ' | '; }
			$uni.= '<span class="eti">A&ntilde;o</span> '.$res->fields['aaaa']; 
		}
				
		if($res->fields['revista']!=""){
			if($uni!=""){$uni.= ' | '; }
			$uni.= '<span class="eti">Revista</span> '.$res->fields['revista']; 
		}
		
						
		if($res->fields['tipo']=="Libro" AND $res->fields['tomo']!="" ){
			if($uni!=""){$uni.= ' | '; }
			$uni.= '<span class="eti">Tomo</span> '.$res->fields['tomo']; 
		}
			
		if($res->fields['mes']!=""){
			if($uni!=""){$uni.= ' | '; }
			$uni.= '<span class="eti">Mes</span> '.$res->fields['mes']; 
		}
			
		if($uni!=""){$ejemplar.= '<div class="unidad">'.$uni.'</div>'; }
		
		$ejemplar.= "</div>";
		//esModal($db,$res,$can); 
		$sql2 = "SELECT * FROM axo_indices WHERE id_ejemplar LIKE '".$idE."' ORDER BY pagina ";
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$can2 = $res2->RecordCount(); echo $can2; exit;
	
	}
	
	
	$modal = $ejemplar;
	echo utf8_encode($modal);

}	


function esModal($db,$re,$ca){
	//$mo  = "hola";
/*	while(!$re->EOF){			
		// axo_ejemplares: id_ejemplar, inventario, tipo, tomo, revista, titulo, tema, autor, 
		// editorial, aaaa, paginas, unidades, isbn, invenMZ, ej_observaciones, ej_fealta
		$idE=""; $tipo=""; $tomo=""; $revista=""; $titulo=""; $tema=""; $autor=""; $ubicaE="";
		$editorial=""; $aaaa=""; $paginas=""; $unidades=""; $isbn=""; $invenMz="";
		$ej_observaciones=""; $idR=""; $mes="";
		//if(isset($re->fields['id_ejemplar'])){$idE = $re->fields['id_ejemplar']; }		
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['tomo'])){$tomo = $re->fields['tomo']; }
		if(isset($re->fields['revista'])){$revista = $re->fields['revista']; }
		if(isset($re->fields['titulo'])){$titulo = $re->fields['titulo']; }
		if(isset($re->fields['tema'])){$tema = $re->fields['tema']; }
		if(isset($re->fields['autor'])){$autor = $re->fields['autor']; }		
		if(isset($re->fields['ubica'])){$ubicaE = $re->fields['ubica']; }
		if(isset($re->fields['editorial'])){$editorial = $re->fields['editorial']; }
		if(isset($re->fields['aaaa'])){$aaaa = $re->fields['aaaa']; } //echo $aaaa; exit;
		if(isset($re->fields['paginas'])){$paginas = $re->fields['paginas']; }
		if(isset($re->fields['unidades'])){$unidades = $re->fields['unidades']; }
		if(isset($re->fields['isbn'])){$isbn = $re->fields['isbn']; }		
		if(isset($re->fields['invenMZ'])){$invenMZ = $re->fields['invenMZ']; }
		if(isset($re->fields['ej_observaciones'])){$ej_observaciones = $re->fields['ej_observaciones']; }
		if(isset($re->fields['idR'])){$idR = $re->fields['idR']; }
		if(isset($re->fields['mes'])){$mes = $re->fields['mes']; }
		
		
		$mo.= '<div class="1"><span class="eti">'.$tipo.'</span>'.$titulo.'</div>';
		$mo.= 
		
		
		$re->MoveNext();			
	}//while(!$re->EOF)		

	return $mo;	*/
}
?>
