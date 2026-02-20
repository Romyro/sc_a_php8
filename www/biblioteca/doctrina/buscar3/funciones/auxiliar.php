<?php
/*
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('ip.php');
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//mysql_query("SET NAMES 'utf8'");
*/
?>
<?php
//conAcentos
$conA = array('á','é','í','ó','ö','ú','ü','Á','É','Í','Ó','Ö','Ú','Ü'); 
//sinAcentos 
$sinA = array('a','e','i','o','o','u','u','A','E','I','O','O','U','U');

//noNormal
$noN= array('á','é','í','ó','ö','ú','ü','ñ','Á','É','Í','Ó','Ö','Ú','Ü','Ñ','¿','º','°');
//siNormal
$siN= array('&aacute;','&eacute;','&iacute;','&oacute;','&ouml;','&uacute;','&uuml;','&ntilde;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Ouml;','&Uacute;','&Uml','&Ntilde;','&iquest;','&deg;','&deg;');

//.................................................................
//.................................................................	

function armarSql($tipoSql,$D,$campo,$ncampo){
	$sql=""; 
	$sqlg="";
	$l = count($D);
	//*** Búsqueda por Autor, o Título o Tema
	if($tipoSql==1){
		$sql = "SELECT v_unidades.*, ";		
		$sql.= "unidades.mfn as umfn, unidades.autor as uautor, unidades.titulo as utitulo, ";
		$sql.= "unidades.pagina as upagina, unidades.observaciones as uobservaciones, ";
		$sql.= "unidades.observacion as uobservacion, ";
		$sql.= "unidades.tema_referencia as utema, ";
		$sql.= "uni_prestamos.id_prestamo as id_prestamo, uni_prestamos.id_usuario as id_usuario, ";
		$sql.= "uni_prestamos.fecha as fechap, ";
		$sql.= "uni_clientes.apellido as apellido, ";
		$sql.= "uni_clientes.nombre as nombre, uni_clientes.dom_lab as dom_lab ";				
		$sql.= "FROM v_unidades v_unidades "; 	
		$sql.= "LEFT JOIN unidades unidades ON v_unidades.inventario = unidades.inventario ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON uni_prestamos.inventario=unidades.inventario ";
		$sql.= "LEFT JOIN uni_clientes uni_clientes ON uni_clientes.id_usuario=uni_prestamos.id_usuario ";
		$sql.= "WHERE ".$ncampo." LIKE '%".$D[0]."%' ";
		//Contar registros
		$sqlg = "SELECT COUNT(DISTINCT unidades.inventario) AS filas "; 
		$sqlg.= "FROM unidades ";
		$sqlg.= "WHERE ".$ncampo." LIKE '%".$D[0]."%' ";		
		for($i=1;$i<$l;$i++){
			$sql.= "AND ".$ncampo." LIKE '%".$D[$i]."%' ";
			$sqlg.= "AND ".$ncampo." LIKE '%".$D[$i]."%' "; //sql agrupado			
		}			
		$sql.= "ORDER BY v_unidades.inventario DESC, unidades.pagina ASC "; 			
	}//($tipoSql==1)
	
	//*** Búsqueda por Todo
	if($tipoSql==2){		
		$sql = "SELECT v_unidades.*, ";
		$sql.= "unidades.mfn as umfn, unidades.autor as uautor, unidades.titulo as utitulo, ";
		$sql.= "unidades.pagina as upagina, unidades.observaciones as uobservaciones, ";
		$sql.= "unidades.observacion as uobservacion, ";
		$sql.= "unidades.tema_referencia as utema, ";		
		$sql.= "uni_prestamos.id_prestamo as id_prestamo, ";
		$sql.= "uni_prestamos.id_usuario as id_usuario, ";
		$sql.= "uni_prestamos.fecha as fechap, ";
		$sql.= "uni_clientes.apellido as apellido, ";
		$sql.= "uni_clientes.nombre as nombre, uni_clientes.dom_lab as dom_lab ";		
		$sql.= "FROM v_unidades v_unidades ";
		$sql.= "LEFT JOIN unidades unidades ON (v_unidades.inventario = unidades.inventario) ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON (uni_prestamos.inventario=unidades.inventario) ";
		$sql.="LEFT JOIN uni_clientes uni_clientes ON (uni_clientes.id_usuario=uni_prestamos.id_usuario) ";
		$sql.= "WHERE (unidades.autor LIKE '%".$D[0]."%' ";
		$sql.= "OR unidades.titulo LIKE '%".$D[0]."%' OR unidades.tema_referencia LIKE '%".$D[0]."%') ";	
		
		///Cuenta unidades registros
		if($campo=="todo"){
			$sqlg.= "SELECT COUNT(DISTINCT(unidades.inventario)) AS filas FROM unidades AS unidades ";
			$sqlg.= "WHERE(unidades.autor LIKE '%".$D[0]."%' "; 
			$sqlg.= "OR unidades.titulo LIKE '%".$D[0]."%' ";
			$sqlg.= "OR unidades.tema_referencia LIKE '%".$D[0]."%') ";	
		}
		if(($campo=="sala") OR ($campo=="bibli")){		
			$sqlg = "SELECT COUNT(DISTINCT(unidades.inventario)) AS filas ";
			$sqlg.= "FROM unidades AS unidades, v_unidades AS v_unidades ";
			$sqlg.= "WHERE unidades.inventario = v_unidades.inventario ";
			$sqlg.= "AND (unidades.autor LIKE '%".$D[0]."%' OR unidades.titulo LIKE '%".$D[0]."%' OR ";
			$sqlg.= "unidades.tema_referencia LIKE '%".$D[0]."%') ";	
		}
		
		for($i=1;$i<$l;$i++){
			$sql.= "AND (unidades.autor LIKE '%".$D[$i]."%' "; 
			$sql.= "OR unidades.titulo LIKE '%".$D[$i]."%' ";
			$sql.= "OR unidades.tema_referencia LIKE '%".$D[$i]."%') ";	
			$sqlg.= "AND (unidades.autor LIKE '%".$D[$i]."%' "; 
			$sqlg.= "OR unidades.titulo LIKE '%".$D[$i]."%' ";
			$sqlg.= "OR unidades.tema_referencia LIKE '%".$D[$i]."%') ";			
		}	
		
		if($campo=="sala"){
			$sql.= "AND v_unidades.ubicacion LIKE 'R%' ";
			$sqlg.= "AND v_unidades.ubicacion LIKE 'R%' ";
		}
		
		if($campo=="bibli"){
			$sql.= "AND v_unidades.ubicacion > 0 ";
			$sqlg.= "AND v_unidades.ubicacion > 0 ";
		}	
		
		$sql.= "ORDER BY v_unidades.inventario DESC, unidades.pagina ASC "; 	
	}//($tipoSql==2)		
	
	//*** Búsqueda por inventario o por ubicación
	if($tipoSql==3){//echo $tipoSql; exit;
		$sql = "SELECT unidades.*, ";
		$sql.= "uni_prestamos.id_prestamo as id_prestamo, ";
		$sql.= "uni_prestamos.id_usuario as usuariop, ";
		$sql.= "uni_prestamos.fecha as fechap, ";
		$sql.= "uni_prestamos.inventario as invp, ";
		$sql.= "uni_clientes.id_usuario as id_usuario, ";
		$sql.= "uni_clientes.apellido as apellido, uni_clientes.nombre as nombre, ";
		$sql.= "uni_clientes.dom_lab as dom_lab ";
		$sql.= "FROM unidades ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ";
		$sql.= "ON (unidades.inventario = uni_prestamos.inventario) "; 
		$sql.= "LEFT JOIN uni_clientes uni_clientes ON ";
		$sql.= "(uni_prestamos.id_usuario=uni_clientes.id_usuario) ";				
		if($campo=="inventario"){			
			$sql.= "WHERE ".$ncampo." LIKE '".$dato."' ";
			$sql.= "ORDER BY pagina "; 
		}
		if($campo=="ubicacion"){
			if($dato=="R"){$sql.= "WHERE ubicacion LIKE 'R%' "; }
			else{$sql.= "WHERE ubicacion LIKE '".$dato."' "; }
			$sqlg = $sql. "GROUP BY inventario ";
			$sql.= "ORDER BY inventario "; 
		}//echo $tipoSql."<br>".$sql; exit;		
	}//($tipoSql==3)
	return array($sql,$sqlg);
}


function leerRs($db,$rs,$cant,$bus,$D,$invant){
	//print_r($D); exit;
	while(!$rs->EOF){
		$duH=""; //duplicados Hijos
		$duP=""; //duplicados Padres
		//v_unidades
		$mfn=""; $inventario=""; $autor=""; $titulo=""; $editorial=""; $aaaa=""; $tomo=""; $revista=""; 
		$ubicacion=""; $tema=""; $repetido=""; $relaciona=""; $paginas=""; $observacion=""; $edicion="";				
		//unidades
		$umfn=""; $uautor=""; $utitulo=""; $utema=""; $upagina=""; $uobservaciones=""; 
		$uobservacion="";		
		//prestamos
		$id_prestamo=""; $id_usuario=""; $fechap="";		
		//usuarios
		$apellido=""; $nombre=""; $dom_lab="";		
		//.................................................................
		if(isset($rs->fields['mfn'])){$mfn = $rs->fields['mfn']; } //return "mfn ".$mfn; exit;
		if(isset($rs->fields['inventario'])){$inventario = trim($rs->fields['inventario']); } 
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
		//
		if(isset($rs->fields['umfn'])){$umfn = $rs->fields['umfn']; } 
		if(isset($rs->fields['uautor'])){$uautor = trim($rs->fields['uautor']); } 
		if(isset($rs->fields['utitulo'])){$utitulo = trim($rs->fields['utitulo']); }
		if(isset($rs->fields['utema'])){$utema = trim($rs->fields['utema']); }
		if(isset($rs->fields['upagina'])){$upagina = trim($rs->fields['upagina']); }			
		if(isset($rs->fields['uobservaciones'])){$uobservaciones=trim($rs->fields['uobservaciones']); }		
		if(isset($rs->fields['uobservacion'])){$uobservacion=trim($rs->fields['uobservacion']); }				
		//
		if(isset($rs->fields['id_prestamo'])){$id_prestamo = $rs->fields['id_prestamo']; } 
		if(isset($rs->fields['id_usuario'])){$id_usuario = $rs->fields['id_usuario']; } 
		if(isset($rs->fields['fechap'])){$fechap = $rs->fields['fechap']; } 
		//
		if(isset($rs->fields['apellido'])){$apellido = $rs->fields['apellido']; } 
		if(isset($rs->fields['nombre'])){$nombre = $rs->fields['nombre']; }
		if(isset($rs->fields['dom_lab'])){$dom_lab = $rs->fields['dom_lab']; }		
		
		if($titulo!=""){$titulo = strtoupper(str_replace($conA,$sinA,$titulo)); }
		if($utitulo!=""){$utitulo = strtoupper(str_replace($conA,$sinA,$utitulo)); }
		if($autor!=""){$autor = strtoupper(str_replace($conA,$sinA,$autor)); }
		if($uautor!=""){$uautor = strtoupper(str_replace($conA,$sinA,$uautor)); }
		if($tema!=""){$tema = strtoupper(str_replace($conA,$sinA,$tema)); }
		if($utema!=""){$utema = strtoupper(str_replace($conA,$sinA,$utema)); }		
		if($uobservaciones!=""){$uobservaciones = strtoupper(str_replace($conA,$sinA,$uobservaciones)); }		
		if($uobservacion!=""){$uobservacion = strtoupper(str_replace($conA,$sinA,$uobservacion)); }		
		
		//.................................................................
		//... Resaltar
		//.................................................................
		if($bus=="porAut" OR $bus=="porTod"){	
			if($autor!=""){$autor = resaltar($autor,implode(" ",$D)); }
			if($uautor!=""){$uautor = resaltar($uautor,implode(" ",$D)); }			
		}
		if($bus=="porTit" OR $bus=="porTod"){	
			if($titulo!=""){$titulo = resaltar($titulo,implode(" ",$D)); }
			if($utitulo!=""){$utitulo = resaltar($utitulo,implode(" ",$D));	}
		}
		if($bus=="porTem" OR $bus=="porTod"){					
			if($tema!=""){$tema = resaltar($tema,implode(" ",$D)); }
			if($utema!=""){$utema = resaltar($utema,implode(" ",$D));	 }
		}		
		//...Fin Resaltar 
		//.................................................................	
		
		if($invant!=$inventario){//UNIDAD $invant: inventario anterior -> Nueva unidad
			$contador = $contador + 1;			
			$u.= '<div class="navega">Resultado: ';
			$u.= $contador;
			$u.= ' de '.$cant.'</div>'; 
			
			$u.= '<div class="dato tipo">';
			if($ubicacion>0){$u.= 'LIBRO'; }
			if($ubicacion=="R"){$u.= 'REVISTA'; }			
			if((!filter_var($ubicacion, FILTER_VALIDATE_INT)=== true) AND ($ubicacion!="R" )){
				$u.= "Ubicaci&oacute;n cargada en Base de datos: ".$ubicacion; 
			}
			$u.= '</div>';		
			
			//$u.= linkSeleccionar($inventario,$titulo,$ubicacion,$autor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
										
			$u.= '<div class="dato titppal">'.$titulo.'</div>';
			if($autor!=""){$u.= '<div class="dato"><label>Autor: </label>'.$autor.'</div>'; }			
			if($tema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$tema.'</div>'; }
			if($uobservacion!="" OR $uobservaciones!=""){				
				$u.= '<div class="dato"><label>Observaci&oacute;n: </label>';
				if($uobservacion!=""){$u.= '<br>'.$uobservacion; }
				if($uobservaciones!=""){$u.= '<br>'.$uobservaciones; }					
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
			
			if(!filter_var($ubicacion, FILTER_VALIDATE_INT)===false){
				$u.= '<a href="#" onclick="buscar(\'ubicacion\',\''.$ubicacion.'\',\'1936\',\'0\',\'0\')">'.$ubicacion.'</a>'; }
			if($ubicacion=="R"){$u.= '<span class="negrita">Sala de Lectura</span>'; }
			if($ubicacion!="R" AND (!filter_var($ubicacion, FILTER_VALIDATE_INT)===true) AND $ubicacion!=""){
			$u.= '<span class="negrita">'.$ubicacion.'</span>';	}
			$u.='</div>';
			
			//.................................................................
			//... DUPLICADOS 
			//.................................................................
			if(strtolower($repetido)=="s" OR ($relaciona>0)){				
				if($relaciona>0){// ** Buscar Hijos				
					$duH = buscaHijos2($db,$relaciona,$inventario,'');	
					$u.= $duH; //echo "DUH: ".$duH; // exit;										
				}					
			}					
			//... FIN DUPLICADOS ..............................................
			
			$u.= '<div class="dato">&nbsp;</div>';
			
			if($mfn!=$umfn){		
				//echo $umfn; exit;
				//$u.="<br><br>Inv.:".$inventario." - mfn: ".$mfn. " - umfn:".$umfn." - $ubicacion<br><br>";
				if($ubicacion=="R"){
					//$u.= linkSeleccionarR($inventario,$aaaa,strip_tags($titulo),strip_tags($autor),$revista,$tomo,$editorial,$umfn,strip_tags($utitulo),strip_tags($utema),strip_tags($uautor),$upagina,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);			
				}else{
					//$u.= linkSeleccionar($inventario,$utitulo,$ubicacion,$uautor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab); 
				}
				
				
				$u.= '<div class="dato negrita">* '.$utitulo.'</div>';
				if($uautor!=""){$u.= '<div class="dato"><label>Autor: </label>'.$uautor.'</div>'; }
				if($utema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$utema.'</div>'; }
				if($uobservaciones!=""){$u.= '<div class="dato"><label>Observ.: </label>'.$uobservaciones.'</div>'; }
				if($upagina!=""){$u.= '<div class="dato"><label>P&aacute;g.: </label>'.$upagina.'</div>'; }
				$u.= '<div class="dato">&nbsp;</div>';	
			}//($mfn!=$umfn)			
			
			//echo $u; exit;


//.................................................................	
//*** Mismo inventario -> tema de una misma unidad		
//.................................................................		
		}else{//($invant!=$inventario)	
			/*$inventario=$Revista[0]; $titulo=$Revista[1]; $ubicacion=$Revista[2];
			$autor=$Revista[3]; $tomo=$Revista[4]; $editorial=$Revista[5];
			$uobservacion=$Revista[6]; $uobservaciones=$Revista[7]; $id_prestamo=$Revista[8];
			$id_usuario=$Revista[9]; $fechap=$Revista[10]; $apellido=$Revista[11];
			$nombre=$Revista[12]; $dom_lab=$Revista[13];*/
		
			//$u.="<br><br>Inv.:".$inventario." - mfn: ".$mfn. " - umfn:".$umfn." - $ubicacion<br><br>";
			
			if($ubicacion=="R"){//$u.= linkSeleccionarR($inventario,$aaaa,strip_tags($titulo),strip_tags($autor),$revista,$tomo,$editorial,$umfn,strip_tags($utitulo),strip_tags($utema),strip_tags($uautor),$upagina,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
			}else{			
				//$u.= linkSeleccionar($inventario,$utitulo,$ubicacion,$uautor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab); 
			}			
			
			$u.= '<div class="dato negrita">* '.$utitulo.'</div>';
						
			if($uautor!=""){$u.= '<div class="dato"><label>Autor: </label>'.$uautor.'</div>'; }
			if($utema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$utema.'</div>'; }
			if($uobservaciones!=""){$u.= '<div class="dato"><label>Observ.: </label>'.$uobservaciones.'</div>'; }
			if($upagina!=""){$u.= '<div class="dato"><label>P&aacute;g.: </label>'.$upagina.'</div>'; }			
			$u.= '<div class="dato">&nbsp;</div>';			
		}//($invant!=$inventario)
		
		$invant = $inventario;
		
		$rs->MoveNext();					
	}//while(!$rs->EOF)	
	return array($u,$contador,$invant);
}

function resaltar($cadena,$V){
	$cadena = sinacentos($cadena);
	$cadena = strtoupper($cadena);
	$cadena = str_replace(chr(ord('ñ')),'Ñ',$cadena);
	$S = array(":",";",",",".","?","!"); //$S=signos de puntuacion
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],$S[$i].' ',$cadena); }
	$S = array("-","_"); //$S=signos separados por espacios antes y despues
	$L = count($S);
	for($i=0;$i<$L;$i++){$cadena = str_replace($S[$i],' '.$S[$i].' ',$cadena); }		
	$cadena = trim($cadena);
	//echo $cadena."<br>"; 
	$V = explode(" ",$V);
	$L = count($V); 
	for($j=0;$j<$L;$j++){
		if(strlen($V[$j])>2){
			$vj = strtoupper($V[$j]); //pasar a mayúsculas
			$vj = trim($vj);
			$vj = str_replace(chr(ord('ñ')),'Ñ',$vj);
			//echo "<hr>vj:".$vj."<br>"; //exit;
			$patron = '/';
			$patron.= '(^|:|;|,|\-|_|\.|\s)'.$vj.'([sS]*|:|;|,|\-_|\.|\s)';		
			$patron.= '|'.$vj.'[sS:;,\-_]*$';
			$patron.= '/i';
			//echo "Patron: ".$patron."<br>";
			$encontrado = preg_match_all($patron,$cadena,$coincidencias,PREG_OFFSET_CAPTURE);
			//echo "<br>encontrado: ".$encontrado."<br>";
			if($encontrado){
				//print "Se han encontrado $encontrado coincidencias.<br>";
				foreach($coincidencias[0] as $coincide){
					//print "Cadena: '$coincide[0]' - Posición: $coincide[1]<br>";					
					//echo 'Reemplazar '.$coincide[0].' con <span style="font-weight:bold;color:#FF6000;">'.$coincide[0].'</span><br>';
					$v1 = "/".$coincide[0]."/";
					$v2 = '<span class="resaltado">'.$coincide[0].'</span>';
					$cadena = preg_replace($v1,$v2,$cadena);
				}
				//print "<pre>"; print_r($coincidencias); print "</pre>\n";
			}//else{print "No se han encontrado coincidencias.<br>"; }						
		}//if(strlen($V[$j])>2)
	}//for
	//echo implode(" ",$V).'<br><br>';
	//echo $cadena; 
	return $cadena;
}


function buscaHijos2($db,$relaciona,$origen,$duu){
	//$duu = '<div class="dato">&nbsp;</div><div class="dato"><label class="negrita subraya">Duplicados</label></div>';
	$sq = "SELECT inventario, ubicacion, aaaa, relaciona_a ";
	$sq.= "FROM v_unidades WHERE inventario LIKE '".$relaciona."' ";
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
	$ca = $re->RecordCount(); //return $ca; // exit;	
	if($ca==1){ 		
			$invH = $re->fields['inventario'];	
			$ubiH = $re->fields['ubicacion'];
			$aaaH = $re->fields['aaaa']; 
			$relH=  $re->fields['relaciona_a'];
			if($aaaH=="" OR $aaaH=="0000"){$aaaH=" - "; }
			if($invH!=$origen){				
				$duu.= '<div class="dato"><label>Inv. </label><a href="#" onclick="limpiar(); ';
				$duu.= 'buscar(\'inventario\',\''.$invH.'\',\'1936\',\'0\',\'0\')">'.$invH.'</a> | '; 
				$duu.= '<label>A&ntilde;o: </label>'.$aaaH.' | '; 
				
				$duu.= '<label>Ubica. </label>';
				if(strtoupper($ubiH)=="R" OR strtoupper($ubiH)=="R."){
					$duu.= '<span class="negrita">Sala de Lectura </span>';
				}else{$duu.= '<a href="#" onclick="limpiar(); ';
					$duu.= 'buscar(\'ubicacion\',\''.$ubiH.'\',\'1936\',\'0\',\'0\')">';
					$duu.= $ubiH.'</a>'; 
				}
				$duu.= '</div>';
			}//($invH!=$origen)
			if($relH>0){return (buscaHijos2($db,$relH,$origen,$duu)); }
			else {return '<div class="dato">&nbsp;</div><div class="dato"><label class="negrita subraya">Duplicados</label></div>'.$duu; 
			}		
	}
	//return $duu;
}

?>
