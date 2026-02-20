<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('ip.php');
//include('auxiliar.php');
header("Content-Type: text/html;charset=utf-8"); //PARA BUENA VISUALIZACIÓN
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//mysql_query("SET NAMES 'utf8'");
?>
<?php
foreach($_POST AS $clave => $valor) {//${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
if($funcion=="buscar"){	
	$doc=""; $msg='B&uacute;squeda <span class="rojo">NEGATIVA</span> por ';
	$bus=""; $ncampo=""; //nombre del campo en la tabla
	$tipoSql=0; 	
	if(!isset($fila)){$fila=0;}	
	if(!isset($contador)){$contador=0; }	
	if(!isset($invant)){$invant=0; }	
	$dato = sinacentos($dato);
	//sin puntuacion
	$S = array(":",";",",",".","-","_"); //$S=signos de puntuacion 
	$L = count($S);
	for($i=0;$i<$L;$i++){$dato = str_replace($S[$i],"",$dato); }
	$dato = trim($dato);	
	$D = explode(" ",$dato);
	$l = count($D);
	//Decidir tipo de consulta
	
	switch($campo){
		case "autor": $bus="porAut"; $ncampo="unidades.autor"; $tipoSql=1; 
			$msg.='<span class="verde">AUTOR</span> - Voces: '; break;
		case "titulo": $bus="porTit"; $ncampo = "unidades.titulo"; $tipoSql=1; 
			$msg.='<span class="verde">T&Iacute;TULO</span> con las voces: '; break;
		case "tema": $bus="porTem"; $ncampo = "unidades.tema_referencia"; $tipoSql=1;  
			$msg.='<span class="verde">TEMA</span> - Voces: '; break;	
		case "todo": $bus="porTod"; $tipoSql=2; 
			$msg.='<span class="verde">AUTOR, T&Iacute;TULO y TEMA</span> - Voces: '; break;	
		case "sala": $bus="porTod"; $tipoSql=2; 
			$msg.='<span class="verde">AUTOR, T&Iacute;TULO, TEMA ubicaci&oacute;n SALA</span> con las voces: '; break;	
		case "bibli": $bus="porTod"; $tipoSql=2;
			$msg.='<span class="verde">AUTOR, T&Iacute;TULO, TEMA ubicaci&oacute;n BIBLIOTECA</span> - Voces: '; break;			
		case "inventario": $bus="porInv"; $ncampo="unidades.inventario"; 
			$tipoSql=3; $msg.='<span class="verde">INVENTARIO: </span>'; break;	
		case "ubicacion": $bus="porUbi"; $ncampo="unidades.ubicacion"; 
			$tipoSql=3; $msg.='<span class="verde">UBICACI&Oacute;N: </span> '; break;	
	}//switch($campo)
		
	//*** Búsqueda por Autor, Título o Tema
	if($tipoSql==1){
		$sql = "SELECT v_unidades.*, ";
		$sqlg = "SELECT v_unidades.inventario "; //sql agrupado
		$sql.= "unidades.mfn as umfn, unidades.autor as uautor, unidades.titulo as utitulo, ";
		$sql.= "unidades.pagina as upagina, unidades.observaciones as uobservaciones, ";
		$sql.= "unidades.observacion as uobservacion, ";
		$sql.= "unidades.tema_referencia as utema, ";
		$sql.= "uni_prestamos.id_prestamo as id_prestamo, uni_prestamos.id_usuario as id_usuario, ";
		$sql.= "uni_prestamos.fecha as fechap, ";
		$sql.= "uni_clientes.apellido as apellido, ";
		$sql.= "uni_clientes.nombre as nombre, uni_clientes.dom_lab as dom_lab ";				
		$sql.= "FROM v_unidades v_unidades "; //sql agrupado
		$sqlg.= "FROM v_unidades v_unidades "; 	
		$sql.= "LEFT JOIN unidades unidades ON v_unidades.inventario = unidades.inventario ";
		$sqlg.= "LEFT JOIN unidades unidades ON v_unidades.inventario = unidades.inventario ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON uni_prestamos.inventario=unidades.inventario ";
		$sqlg.= "LEFT JOIN uni_prestamos uni_prestamos ON uni_prestamos.inventario=unidades.inventario ";
		$sql.= "LEFT JOIN uni_clientes uni_clientes ON uni_clientes.id_usuario=uni_prestamos.id_usuario ";
		$sqlg.= "LEFT JOIN uni_clientes uni_clientes ON uni_clientes.id_usuario=uni_prestamos.id_usuario ";
		$sql.= "WHERE ".$ncampo." LIKE '%".$D[0]."%' ";
		$sqlg.= "WHERE ".$ncampo." LIKE '%".$D[0]."%' "; //sql agrupado		
		for($i=1;$i<$l;$i++){
			$sql.= "AND ".$ncampo." LIKE '%".$D[$i]."%' ";
			$sqlg.= "AND ".$ncampo." LIKE '%".$D[$i]."%' "; //sql agrupado
		}	
		//echo $tipoSql."<br>".$sql; //exit;
	}//($tipoSql==1)
	
	//*** Búsqueda por Todo
	if($tipoSql==2){		
		$sql = "SELECT v_unidades.*, ";
		$sqlg = "SELECT v_unidades.inventario "; //sql agrupado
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
		$sqlg.= "FROM v_unidades v_unidades ";//sql agrupado
		$sql.= "LEFT JOIN unidades unidades ON (v_unidades.inventario = unidades.inventario) ";
		$sqlg.= "LEFT JOIN unidades unidades ON (v_unidades.inventario = unidades.inventario) ";
		$sql.= "LEFT JOIN uni_prestamos uni_prestamos ON (uni_prestamos.inventario=unidades.inventario) ";
		$sqlg.= "LEFT JOIN uni_prestamos uni_prestamos ON (uni_prestamos.inventario=unidades.inventario) ";
		$sql.="LEFT JOIN uni_clientes uni_clientes ON (uni_clientes.id_usuario=uni_prestamos.id_usuario) ";
		$sql.= "WHERE v_unidades.inventario > 0 "; //unidades.inventario ";
		$sqlg.= "WHERE v_unidades.inventario > 0 "; //unidades.inventario ";//sql agrupado		
		if($campo=="sala"){
			$sql.= "AND v_unidades.ubicacion LIKE 'R%' ";
			$sqlg.= "AND v_unidades.ubicacion LIKE 'R%' ";
		}
		if($campo=="bibli"){
			$sql.= "AND v_unidades.ubicacion > 0 ";
			$sqlg.= "AND v_unidades.ubicacion > 0 ";
		}
		$sql.= "AND ((unidades.autor LIKE '%".$D[0]."%' OR unidades.titulo LIKE '%".$D[0]."%' ";	
		$sqlg.= "AND ((unidades.autor LIKE '%".$D[0]."%' OR unidades.titulo LIKE '%".$D[0]."%' ";
		$sql.= "OR unidades.tema_referencia LIKE '%".$D[0]."%') ";	
		$sqlg.= "OR unidades.tema_referencia LIKE '%".$D[0]."%') ";	
		for($i=1;$i<$l;$i++){
			$sql.= "AND (unidades.autor LIKE '%".$D[$i]."%' "; 
			$sql.= "OR unidades.titulo LIKE '%".$D[$i]."%' ";
			$sql.= "OR unidades.tema_referencia LIKE '%".$D[$i]."%') ";	
			$sqlg.= "AND (unidades.autor LIKE '%".$D[$i]."%' "; 
			$sqlg.= "OR unidades.titulo LIKE '%".$D[$i]."%' ";
			$sqlg.= "OR unidades.tema_referencia LIKE '%".$D[$i]."%') ";			
		}	
		$sql.= ") ";
		$sqlg.= ") ";	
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
		}
		//echo $tipoSql."<br>".$sql; exit;
	}//($tipoSql==3)	
	
	if($tipoSql!=3){//Búsqueda por autor, titulo, tema o los tres juntos
		if($cota!="1936"){
			//$sql.= "AND v_unidades.aaaa >= '".$cota."' " ; 
			//$sqlg.= "AND v_unidades.aaaa >= '".$cota."' " ;
			//echo $sql."<br>";  
		}	
		$sql.= "ORDER BY v_unidades.inventario DESC, unidades.pagina ASC"; //echo "<br>".$sql; //exit;
		$res = $db->SelectLimit($sql, $mostrar, $fila) or die("Error: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount(); //echo $can; exit;
		
		if($can>0){//Algún resultado
			$sqlg.= "GROUP BY v_unidades.inventario ";
			$resg = $db->Execute($sqlg) or die("Error: $sqlg. " . $db->ErrorMsg());
			$cang = $resg->RecordCount(); //echo $cang; exit;		
			$doc = armarD($db,$res,$cang,$bus,$D,$contador,$mostrar,$invant);
			$Doc = explode("@@",$doc);
			$doc = $Doc[0]; 
			$contador = $Doc[1];
			$invant = $Doc[2];
		}else{//Ningún resultado		
			$doc = '<div class="dato">&nbsp;</div><div class="dato negrita">'.utf8_encode($msg).'<span class="rojo">'.utf8_encode(strtoupper(implode(" ",$D))).' </span></div>'; 
		}				
		echo $doc."@@".$contador."@@".$cang."@@".utf8_encode($sql)."@@".$bus."@@".utf8_encode($dato)."@@".$invant."@@".$fila;
	}//($tipoSql!=3)
	
	if($tipoSql==3){//Búsqueda por Ubicación o Inventario
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){
			if($bus=="porUbi"){//echo $sqlg.'<br>'; //exit;
				$resg = $db->Execute($sqlg) or die("Error: $sqlg. " . $db->ErrorMsg());
				$can = $resg->RecordCount(); 	
			}
			//echo $can; exit;	
			$doc = esResultado($db,$res,$can,$bus);
		}else{$doc = '<div class="dato">&nbsp;</div><div class="dato negrita">'.$msg.'<span class="rojo">'.$dato.'</span></div>'; }	
		//echo $sql; exit;
		echo $doc;			
	}//($tipoSql==3)
}

if($funcion=="buscarSgte"){
	//(contador,cang,sql,bus,D,invant,fila)
	$sql = stripslashes($sql); //sacar slashes	
	$res = $db->SelectLimit($sql, $mostrar, $fila) or die("Error: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	$D = explode(" ",$D);	
	if($can>0){		
		$doc = armarD($db,$res,$cang,$bus,$D,$contador,$mostrar,$invant);
		$Doc = explode("@@",$doc);
		$doc = $Doc[0];
		$contador = $Doc[1];
		$invant = $Doc[2];
	}else{$doc = '<div class="dato">'.$msg.'</div>'; }	
	$dato = implode(" ",$D);
	echo $doc."@@".$contador."@@".$cang."@@".utf8_encode($sql)."@@".$bus."@@".utf8_encode($dato)."@@".$invant."@@".$fila;
}

//*** Busqueda por Inventario o Ubicación
function esResultado($db,$rs,$cant,$bus){//echo $bus; exit;
	$ip = getRealIpAddr();
	$u=""; //unidad
	if($bus=="porInv"){$cant = $cant-1;}
	$contador = 0;
	$i = 0;
	//$Revista = array();
	while(!$rs->EOF){		
		$duH=""; //duplicados Hijos
		$duO=""; //duplicado Origen	
		$padre = "false";
		$mfn=""; $inventario=""; $autor=""; $titulo=""; $editorial=""; $aaaa=""; $tomo=""; $revista=""; 
		$ubicacion=""; $tema=""; $repetido=""; $relaciona=""; $paginas=""; $observacion=""; $edicion="";
		$observaciones="";
		//prestamos
		$id_prestamo=""; $id_usuario=""; $fechap="";
		//usuarios
		$apellido=""; $nombre=""; $dom_lab="";				
		///////////////////////
		
		
		if(isset($rs->fields['mfn'])){$mfn = $rs->fields['mfn']; }
		if(isset($rs->fields['inventario'])){$inventario = trim($rs->fields['inventario']); }
		if(isset($rs->fields['autor'])){$autor = trim($rs->fields['autor']); }		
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
		if(isset($rs->fields['pagina'])){$pagina = trim($rs->fields['pagina']); }			
		if(isset($rs->fields['observaciones'])){$observaciones = trim($rs->fields['observaciones']); }		
		//////////
		if(isset($rs->fields['id_prestamo'])){$id_prestamo = $rs->fields['id_prestamo']; } 
		if(isset($rs->fields['id_usuario'])){$id_usuario = $rs->fields['id_usuario']; } 
		if(isset($rs->fields['fechap'])){
			$fechap = $rs->fields['fechap']; 
			$fechap = date("d-m-Y",strtotime($fechap)); 
		} 
		///////////
		if(isset($rs->fields['apellido'])){$apellido = $rs->fields['apellido']; } 
		if(isset($rs->fields['nombre'])){$nombre = $rs->fields['nombre']; }
		if(isset($rs->fields['dom_lab'])){$dom_lab = $rs->fields['dom_lab']; }
		
		/////////////////////////////////////////////////////////
		// Transformación de dato para correcta visualización
		/////////////////////////////////////////////////////////
		if($titulo!=""){$titulo = normalHtml(strtoupper(sinacentos($titulo))); }		
		if($autor!=""){$autor = sinacentos($autor); }
		if($observacion!=""){$observacion = normalHtml($observacion); }
		if($observaciones!=""){$observaciones = normalHtml($observaciones); }
		if($editorial!=""){$editorial = normalHtml($editorial); }
		if($tema!=""){$tema = normalHtml($tema); }
		if($edicion!=""){$edicion = normalHtml($edicion); }
		if($tomo!=""){$tomo = normalHtml($tomo); }			

		if($ubicacion!=""){
			if($bus=="porUbi"){
				$contador = $contador + 1;
				$u.= '<div class="navega">Resultado: ';
				$u.= $contador;
				$u.= ' de '.$cant.' </div>'; 
				//$u.= ' de '.$cant.' | <a title="Subir" href="#sonDatos">Subir</a></div>'; 
			}			
			$u.= '<div class="dato tipo">';
			if($ubicacion>0){$u.= 'LIBRO'; }
			else{$u.= 'REVISTA'; 
				$Revista = array();
				$Revista = array($inventario,$aaaa,$titulo,$ubicacion,$autor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
			}
		////////////////////////////////////////////	
		//DUPLICADOS ORIGEN
		////////////////////////////////////////////
			if($autor=="" AND $titulo==""){//Sería un duplicado
				if($repetido=="S" OR $repetido=="s" OR $relaciona>0){	
					$duO = buscaOrigen($db,$inventario,$inventario);//echo $duO.'<br>'; exit;							$Du = explode("@@",$duO);					
					$autor = $Du[0];
					$titulo = $Du[1];
					$editorial = $Du[2];
					$tema = $Du[3];
					$repetido = $Du[4];
					$relaciona = $Du[5];
					$paginas = $Du[6];
					$observacion = $Du[7];				
					$duH = $Du[8];
					$padre = "true";							
				}
			}// *** FIN DUPLICADOS ORIGEN			
			if($ubicacion>0){
				//$u.= linkSeleccionar($inventario,$titulo,$ubicacion,$autor,$tomo,$editorial,$observacion,$observaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);			
			}
			
			$u.= '</div>';							
			$u.= '<div class="dato titppal">'.$titulo.'</div>';
			if($ubicacion>0){//$u.= " romy ";
				//$u.= linkSeleccionar($inventario,$titulo,$ubicacion,$autor,$tomo,$editorial,$observacion,$observaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);			
			}
			
			if($autor!=""){$u.= '<div class="dato"><label>Autor: </label>'.bienAutor($autor).'</div>'; }			
			if($tema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$tema.'</div>'; }
			if($observaciones!=""){$u.= '<div class="dato"><label>Observaci&oacute;n: </label>'.$observaciones.'</div>'; }			
			if($observacion!=""){$u.= '<div class="dato"><label>Observaci&oacute;n: </label>'.$observacion.'</div>'; }	
			$u.= '<div class="dato renglon"><label>Inv.: </label><a href="#" onclick="';
			$u.= 'buscar(\'inventario\',\''.$inventario.'\',\'1936\',\'0\',\'0\')">'.$inventario.'</a>';			
			if($aaaa=="" OR $aaaa=="0000"){$aaaa = "-"; }
			$u.= ' | <label>A&ntilde;o: </label>'.$aaaa;
			if($editorial!=""){$u.= ' | <label>Editorial: </label>'.$editorial; }
			if($revista!=""){$u.= ' | <label>Revista: </label>'.$revista; }
			if($tomo!="" AND $tomo!="0"){$u.= ' | <label>Tomo : </label>'.$tomo; }
			if($edicion!="" AND $edicion!="0"){$u.= ' | <label>Edici&oacute;n: </label>'.$edicion; }
			if($paginas>0){$u.= ' | <label>P&aacute;gs.: </label>'.$paginas; }
			$u.= ' | <label>Ubica.: </label>';
			if($ubicacion>0){
				$u.= '<a href="#" onclick="buscar(\'ubicacion\',\''.$ubicacion.'\',\'1936\',\'0\',\'0\')">'.$ubicacion.'</a>'; 
			}else{$u.= '<span class="negrita">Sala de Lectura</span>'; }
			$u.='</div>';
			
			if($padre=="false"){// *** DUPLICADOS
				if($repetido=="S" OR $repetido=="s" OR $relaciona>0){				
					if($relaciona>0){// ** Buscar Hijos						
						$duH = buscaHijos2($db,$relaciona,$inventario,'<div class="dato">&nbsp;</div><div class="dato"><label class="negrita subraya">Duplicados</label></div>');	}					
				}// *** FIN DUPLICADOS
			}//($padre=="false")			
			$u.= $duH;
			$u.= '<div class="dato">&nbsp;</div>';		
			
		}else{//($ubicacion!="")
			$i = $i+1;		
			$u.= '<div class="navega">Tema: '.$i.' de '.$cant.'</div>';
			if($ubicacion>0){$u.= '<div class="dato">&nbsp;</div>';	}
			else{
				$u.= linkSeleccionarR($Revista[0],$Revista[1],$Revista[3],$revista,$Revista[4],$Revista[5],$Revista[6],$mfn,$titulo,$tema,$autor,$pagina,$observacion,$observaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);	
			}
			$u.= '<div class="dato negrita">'.$titulo.'</div>';
			if($tema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$tema.'</div>'; }
			if($observaciones!=""){$u.= '<div class="dato"><label>Observ.: </label>'.$observaciones.'</div>'; }			
			$u.= '<div class="dato"><label>Autor: </label>'; 
			$u.= bienAutor($autor);			
			$u.= '<label>P&aacute;gina: </label>'.$pagina.'</div>'; 
			$u.= '<div class="dato">&nbsp;</div>';		
		}//($ubicacion!="")		
		$rs->MoveNext();					
	}//while(!$rs->EOF)	
	return $u;		
}

function bienAutor($autT){
	$link = "";						
	//Separar Autores
	$vAu = explode(";",$autT);
	$lon = count($vAu); 
	if($lon==1){$vAu = explode("-",$autT); $lon = count($vAu); } // caso de separación de autor con guión y  no con punto y coma
	for($k=0;$k<$lon;$k++){
		$au = $vAu[$k]; 
		$au = trim($au); 
		//Sacar punto final de los autores
		$pos = strripos($au,'.');
		if ($pos === false) {} 
		else{
			$pos2 = strlen($au);
			if($pos==($pos2-1)){$au=substr($au, 0, -1);}
		}
		//quitar posibles comas dentro de autor ej. Eluani Comelli, Amira quedaría Eluani Comelli Amira
		$au = str_ireplace(chr(ord(",")),"",$au);
		$au2 = str_ireplace(chr(ord("'")),"\'",$au);		
		
		$link.= '<a style="font-size:12px; " href="#" onclick="buscar(\'autor\',\''.$au2.'\',\'1936\',\'0\',\'0\')">'.normalHtml($au).'</a>';
		$link.= '&nbsp;|&nbsp;';
	}//for	
	return $link;
}

//*** Búsqueda por Tema o Autor o Título o por Todo
function armarD($db,$rs,$cant,$bus,$D,$contador,$mostrar,$invant){//echo $D; exit;
	$u=""; //unidad	
	$ip = getRealIpAddr();
	$Revista = array();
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
		//////////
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
		if($titulo!=""){$titulo = strtoupper(sinacentos($titulo)); }
		if($utitulo!=""){$utitulo = strtoupper(sinacentos($utitulo)); }
		if($autor!=""){$autor = strtoupper(sinacentos($autor)); }
		if($uautor!=""){$uautor = strtoupper(sinacentos($uautor)); }
		if($tema!=""){$tema = strtoupper(sinacentos($tema)); }
		if($utema!=""){$utema = strtoupper(sinacentos($utema)); }		
		if($uobservaciones!=""){$uobservaciones = strtoupper(sinacentos($uobservaciones)); }		
		if($uobservacion!=""){$uobservacion = strtoupper(sinacentos($uobservacion)); }		
		///////////////
		// Resaltar
		///////////////
		if($bus=="porAut" OR $bus=="porTod"){
			$autor = resaltar($autor,implode(" ",$D));
			$uautor = resaltar($uautor,implode(" ",$D));
		}
		if($bus=="porTit" OR $bus=="porTod"){			
			$titulo = resaltar($titulo,implode(" ",$D));
			$utitulo = resaltar($utitulo,implode(" ",$D));	
		}
		if($bus=="porTem" OR $bus=="porTod"){					
			$tema = resaltar($tema,implode(" ",$D));
			$utema = resaltar($utema,implode(" ",$D));	
		}
		// Fin Resaltar			
		//////////////////////////////////////////////////////////
		// Transformación de dato para correcta visualización
		//////////////////////////////////////////////////////////
		if($titulo!=""){$titulo = normalHtml($titulo); }
		if($autor!=""){$autor = normalHtml($autor); }
		if($observacion!=""){$observacion = normalHtml($observacion); }
		if($editorial!=""){$editorial = normalHtml($editorial); }
		if($tema!=""){$tema = normalHtml($tema); }
		if($edicion!=""){$edicion = normalHtml($edicion); }
		if($tomo!=""){$tomo = normalHtml($tomo); }
		if($uautor!=""){$uautor = normalHtml($uautor); } 
		if($utitulo!=""){$utitulo = normalHtml($utitulo); } 
		if($utema!=""){$utema = normalHtml($utema); } 			
		if($uobservaciones!=""){$uobservaciones = normalHtml($uobservaciones); }
		if($uobservacion!=""){$uobservacion = normalHtml($uobservacion); }
		
		
		if($invant!=$inventario){//UNIDAD $invant: inventario anterior -> Nueva unidad
			$contador = $contador + 1;
			$u.= '<div class="navega">Resultado: ';
			$u.= $contador;
			$u.= ' de '.$cant.'</div>'; 
			$u.= '<div class="dato tipo">';
			if($ubicacion>0){
				$u.= 'LIBRO'; 
				$u.= linkSeleccionar($inventario,$titulo,$ubicacion,$autor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
			}else{
				$u.= 'REVISTA'; 
				$Revista = array();
				$Revista = array($inventario,$aaaa,$titulo,$ubicacion,$autor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
			}						
			$u.= '</div>';									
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
			if($ubicacion>0){
				$u.= '<a href="#" onclick="buscar(\'ubicacion\',\''.$ubicacion.'\',\'1936\',\'0\',\'0\')">'.$ubicacion.'</a>'; 
			}else{$u.= '<span class="negrita">Sala de Lectura</span>'; }
			$u.='</div>';
			// *** DUPLICADOS						
			if($repetido=="S" OR $repetido=="s" OR $relaciona>0){				
				if($relaciona>0){// ** Buscar Hijos
					$duH = buscaHijos2($db,$relaciona,$inventario,'<div class="dato">&nbsp;</div><div class="dato"><label class="negrita subraya">Duplicados</label></div>');	
					$u.= $duH;// echo "DUH: ".$duH; exit;
				}					
			}		
			// *** FIN DUPLICADOS
			$u.= '<div class="dato">&nbsp;</div>';
			
			if($mfn!=$umfn){		
				//echo $umfn; exit;
				//$u.="<br><br>Inv.:".$inventario." - mfn: ".$mfn. " - umfn:".$umfn." - $ubicacion<br><br>";
				if($ubicacion=="R"){
					$u.= linkSeleccionarR($inventario,$aaaa,strip_tags($titulo),strip_tags($autor),$revista,$tomo,$editorial,$umfn,strip_tags($utitulo),strip_tags($utema),strip_tags($uautor),$upagina,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);			
				}else{
					$u.= linkSeleccionar($inventario,$utitulo,$ubicacion,$uautor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab); 
				}
				
				
				$u.= '<div class="dato negrita">* '.$utitulo.'</div>';
				if($uautor!=""){$u.= '<div class="dato"><label>Autor: </label>'.$uautor.'</div>'; }
				if($utema!=""){$u.= '<div class="dato"><label>Tema: </label>'.$utema.'</div>'; }
				if($uobservaciones!=""){$u.= '<div class="dato"><label>Observ.: </label>'.$uobservaciones.'</div>'; }
				if($upagina!=""){$u.= '<div class="dato"><label>P&aacute;g.: </label>'.$upagina.'</div>'; }
			}//($mfn!=$umfn)			
			$u.= '<div class="dato">&nbsp;</div>';			
//****************************************************			
//*** Mismo inventario -> tema de una misma unidad			
		
		}else{//($invant!=$inventario)	
			/*$inventario=$Revista[0]; $titulo=$Revista[1]; $ubicacion=$Revista[2];
			$autor=$Revista[3]; $tomo=$Revista[4]; $editorial=$Revista[5];
			$uobservacion=$Revista[6]; $uobservaciones=$Revista[7]; $id_prestamo=$Revista[8];
			$id_usuario=$Revista[9]; $fechap=$Revista[10]; $apellido=$Revista[11];
			$nombre=$Revista[12]; $dom_lab=$Revista[13];*/
			
			//$u.="<br><br>Inv.:".$inventario." - mfn: ".$mfn. " - umfn:".$umfn." - $ubicacion<br><br>";
			
			if($ubicacion=="R"){$u.= linkSeleccionarR($inventario,$aaaa,strip_tags($titulo),strip_tags($autor),$revista,$tomo,$editorial,$umfn,strip_tags($utitulo),strip_tags($utema),strip_tags($uautor),$upagina,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab);
			}else{			
				$u.= linkSeleccionar($inventario,$utitulo,$ubicacion,$uautor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab); 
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
	
	return $u."@@".$contador."@@".$invant;	
}

function buscaOrigen($db,$invent,$origen){
	$hi=""; $ca=0; $h=""; //hijos
	$sq = "SELECT inventario FROM unidades WHERE relaciona_a LIKE '".$invent."' ";	//echo $sq;
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
	$ca = $re->RecordCount(); //return $ca; // exit;		
	if($ca==1){
		$invent= $re->fields['inventario'];	//echo $invent;	
		return (buscaOrigen($db,$invent,$origen)); 		
	}	
	if($ca==0){//return $invent;
		$sq = "SELECT inventario, autor, titulo, editorial, ubicacion, aaaa, ";
		$sq.= "tema_referencia, paginas, observacion, relaciona_a, repetido ";
		$sq.= "FROM v_unidades WHERE inventario LIKE '".$invent."' ";	//return $sq;
		$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
		$ca = $re->RecordCount(); //return "ca: ".$ca;
		$invP = $re->fields['inventario']; //return $invP;
		$autP = $re->fields['autor'];
		$autP = trim($autP); //echo $autP; exit;
		if($autP!=""){$autP = normalHtml($autP); }
		$titP = $re->fields['titulo']; 
		$titP = trim($titP); //echo $titulo; exit;
		if($titP!=""){$titP = normalHtml(strtoupper(sinacentos($titP))); }
		$editP = $re->fields['editorial']; 
		$editP = trim($editP); //echo $editP; exit;
		if($editP!=""){$editP = normalHtml($editP); }
		$temaP = $re->fields['tema_referencia'];
		$temaP = trim($temaP); //echo $temaP; exit;
		if($temaP!=""){$temaP = normalHtml($temaP); }
		$repetidoP = $re->fields['repetido']; 
		$relacionaP = $re->fields['relaciona_a']; //return $relacionaP;
		$paginasP = $re->fields['paginas']; 
		$ubicaP = $re->fields['ubicacion']; 
		$aaaaP = $re->fields['aaaa']; 
		$observacionP = $re->fields['observacion']; 
		$observacionP = trim($observacionP); //echo $observacionP; exit;
		if($observacionP!=""){$observacionP = normalHtml($observacionP); }		
		$observacionesP = $re->fields['observaciones']; 
		$observacionesP = trim($observacionesP); //echo $observacionP; exit;		
		//if($observacionesP!=""){$observacionesP = normalHtml($observacionesP); }
		$h.= '<div class="dato">&nbsp;</div><div class="dato"><label class="negrita subraya">Duplicados</label></div>';
		$h.= '<div class="dato"><label>Inv. </label><a href="#" onclick="';
		$h.= 'buscar(\'inventario\',\''.$invP.'\',\'1936\',\'0\',\'0\')">'.$invP.'</a> | '; 
		if($aaaaP=="0000" OR $aaaaP==""){$aaaaP = "-"; }
		$h.= '<label>A&ntilde;o: </label>'.$aaaaP.' | ';	
		$h.= '<label>Ubica. </label>';
		if(strtoupper($ubicaP)=="R" OR strtoupper($ubicaP)=="R."){
			$h.= '<span class="negrita">Sala de Lectura </span>';
		}else{
			$h.= '<a href="#" onclick="';
			$h.= 'buscar(\'ubicacion\',\''.$ubicaP.'\',\'1936\',\'0\',\'0\')">'.$ubicaP.'</a>'; 
		}
		$h.='</div>'; 
		if($relacionaP==$origen){
			$sq2 = "SELECT relaciona_a FROM v_unidades WHERE inventario LIKE '".$relacionaP."' ";
			$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
			$ca2 = $re2->RecordCount(); 
			$relacionaP = $re2->fields['relaciona_a'];
		}				
		$hi = buscaHijos2($db,$relacionaP,$origen,""); //return $h; exit;		
		$h.= $hi; //return $h;
		return($autP."@@".$titP."@@".$editP."@@".$temaP."@@".$repetidoP."@@".$relacionaP."@@".$paginasP."@@".$observacionP."@@".$h);		
	}
}

function buscaHijos2($db,$relaciona,$origen,$duu){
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
			else {return $duu; }		
	}
	return $duu;
}

function factorial($number) {  
    if ($number < 2) { return 1; } 
	else { return ($number * factorial($number-1)); } 
}


//*** Funcion para seleccionar Revistas
function linkSeleccionarR($inventario,$aaaa,$titulo,$autor,$revista,$tomo,$editorial,$umfn,$utitulo,$utema,$uautor,$upagina,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab){

	$salida = "";
	$pattern = array('\'','´','`','´','“','”','\'\'','"');
	$replace = array('','','','','','','','');
	if($id_prestamo>0){		
		$apellido = str_replace($pattern, $replace, $apellido);	
		$nombre = str_replace($pattern, $replace, $nombre);	
		$dom_lab = str_replace($pattern, $replace, $dom_lab);			
		$p = ' - <span class="rojo">PRESTADO</span>';
		$salida = $p;
	}else{//($id_prestamo>0)		
		$titulo = str_replace($pattern,$replace,$titulo); //echo $titulo; exit;
		$ubicacion = str_replace($pattern, $replace, $ubicacion);
		$autor = str_replace($pattern, $replace, $autor);
		$editorial = str_replace($pattern, $replace, $editorial);
		if($uobservacion!=""){$uobservacion = str_replace($pattern, $replace, $uobservacion); }
		
		$lSel = '<span id="e'.$inventario.'">';
		$lSel.= '<a id="a'.$umfn.'_'.normalHtml($revista).'_'.normalHtml($tomo).'" onclick="';			
		
		if($utitulo!=""){$utitulo = str_replace($pattern, $replace, $utitulo); }
		if($utema!=""){$utema = str_replace($pattern, $replace, $utema); }
		if($uautor!=""){$uautor = str_replace($pattern, $replace, $uautor); }
		if($uobservaciones!=""){$uobservaciones = str_replace($pattern, $replace, $uobservaciones); }
		
$lSel.= 'elegirR(\''.$inventario.'\',\''.normalHtml($titulo).'\',\''.normalHtml($autor).'\',\''.normalHtml($revista).'\',\''.$tomo.'\',\''.normalHtml($editorial).'\',\''.normalHtml($uobservacion).'\',\''.$umfn.'\',\''.normalHtml($utitulo).'\',\''.normalHtml($utema).'\',\''.normalHtml($uautor).'\',\''.$upagina.'\',\''.normalHtml($uobservaciones).'\',\''.$aaaa.'\')">';

		$lSel.= 'Seleccionar</a></span>';								
		$salida = $lSel;
/*echo "inventario: ".$inventario."<br> titulo: ".$titulo."<br>"; echo "autor: ".$autor."<br>";
echo "revista: ".$revista."<br>"; echo "tomo: ".$tomo."<br>"; echo "editorial: ".$editorial."<br>"; echo "umfn: ".$umfn."<br>"; echo "utitulo: ".$utitulo."<br>"; echo "utema: ".$utema."<br>"; echo "uautor: ".$autor."<br>"; echo "upagina: ".$upagina."<br>"; echo "uobservacion: ".$uobservacion."<br>"; echo "uobservaciones: ".$uobservaciones."<br>"; echo "id_prestamo: ".$id_prestamo."<br>"; echo "id_usuario: ".$id_usuario."<br>"; echo "fechap: ".$fechap."<br>"; echo "apellido: ".$apellido."<br>"; echo "mombre: ".$nombre."<br>"; echo "dom_lab: ".$dom_lab."<br>"; //exit;*/
	}//($id_prestamo>0)
	return $salida;	

}

//*** Funcion para seleccionar Libros
function linkSeleccionar($inventario,$titulo,$ubicacion,$autor,$tomo,$editorial,$uobservacion,$uobservaciones,$id_prestamo,$id_usuario,$fechap,$apellido,$nombre,$dom_lab){//echo $uobservaciones; exit;
	$salida = "";
	$pattern = array('\'','´','`','´','“','”','\'\'','"');
	$replace = array('','','','','','','','');
	if($id_prestamo>0){	
		$apellido = str_replace($pattern, $replace, $apellido);	
		$nombre = str_replace($pattern, $replace, $nombre);	
		$dom_lab = str_replace($pattern, $replace, $dom_lab);	
		$p = ' - <span class="rojo">PRESTADO</span>';
		$salida = $p;
	}else{//($id_prestamo>0)		
		$titulo = str_replace($pattern,$replace,$titulo); //echo $titulo; exit;
		$ubicacion = str_replace($pattern, $replace, $ubicacion);
		$autor = str_replace($pattern, $replace, $autor);
		$editorial = str_replace($pattern, $replace, $editorial);
		if($uobservacion!=""){$uobservacion = str_replace($pattern, $replace, $uobservacion); }
		if($uobservaciones!=""){$uobservaciones = str_replace($pattern, $replace, $uobservaciones); }
		$obs="";
		if($uobservacion!=""){$obs = $uobservacion; }
		if($uobservaciones!=""){
			if($obs==""){$obs = $uobservaciones; }
			else{$obs.= " ".$uobservaciones; }			
		}
		if($obs!=""){normalHtml($obs); }
		
		$lSel = ' - <span class="e'.$inventario.'">';
		$lSel.= '<a class="a'.$inventario.'" onclick="';			
		$lSel.= 'elegir(\''.$inventario.'\',\''.normalHtml($titulo).'\',\''.$ubicacion.'\',\''.normalHtml($autor).'\',\''.normalHtml($tomo).'\',\''.normalHtml($editorial).'\',\''.$obs.'\')">';
		$lSel.= 'Seleccionar</a></span>';								
		$salida = $lSel;
	}//($id_prestamo>0)
	return $salida;	
}



function sinComillas($cadena){
    # Quotes cleanup
	$cadena = str_replace('\'', '', $cadena); 
  	$cadena = str_replace('`', '', $cadena);
	$cadena = str_replace('´', '', $cadena);
	$cadena = str_replace('“', '', $cadena);
	$cadena = str_replace('”', '', $cadena);
	$cadena = str_replace('"', '', $cadena);
/*  
	$str = ereg_replace( chr(ord("`")), "'", $str );        # `
    $str = ereg_replace( chr(ord("´")), "'", $str );        # ´
    $str = ereg_replace( chr(ord("“")), "\"", $str );        # “
    $str = ereg_replace( chr(ord("”")), "\"", $str );        # ”
*/

    # Bullets, dashes, and trademarks
   /*
    $str = ereg_replace( chr(149), "&#8226;", $str );    # bullet •
    $str = ereg_replace( chr(150), "&ndash;", $str );    # en dash
    $str = ereg_replace( chr(151), "&mdash;", $str );    # em dash
    $str = ereg_replace( chr(153), "&#8482;", $str );    # trademark
    $str = ereg_replace( chr(169), "&copy;", $str );    # copyright mark
    $str = ereg_replace( chr(174), "&reg;", $str );        # registration mark
	
	$ent = array(
    'á' => '&aacute;',
    'Á' => '&Aacute;',
    'é' => '&eacute;',
    'É' => '&Eacute;',
    'í' => '&iacute;',
    'Í' => '&Iacute;',
    'ó' => '&oacute;',
    'Ó' => '&Oacute;',
	'ö' => '&ouml;',
	'Ö' => '&Ouml;',
    'ú' => '&uacute;',
    'Ú' => '&Uacute;',
	'ü' => '&uuml;',
	'Ü' => '&Uuml;',
    'ñ' => '&ntilde;',
    'Ñ' => '&Ntilde;',
    '°' => '&deg;',
	'¿' => '&iquest;',	
	'-' => '&ndash;',
	'-' => '&mdash;',
	'-' => '&minus;',    
);
	$str = strtr($str, $ent);		
	*/
    return $cadena;
}

function guiones($s){
	$s = str_replace("^-+|-+$","", $s);
	$s = str_replace("-{1,}"," - ",$s);	
	$s = str_replace("  ", " ", $s);
	return $s;
}

function sinBlancos(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = str_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)


function sinacentos($cadena){
	$cadena = str_replace('á', 'a', $cadena); 
	$cadena = str_replace('é', 'e', $cadena);
	$cadena = str_replace('í', 'i', $cadena);
	$cadena = str_replace('ó', 'o', $cadena);
	$cadena = str_replace('ö', 'o', $cadena);
	$cadena = str_replace('ú', 'u', $cadena);
	$cadena = str_replace('ü', 'u', $cadena);
	$cadena = str_replace('Á', 'A', $cadena);	
	$cadena = str_replace('É', 'E', $cadena);
	$cadena = str_replace('Í', 'I', $cadena);
	$cadena = str_replace('Ó', 'O', $cadena);
	$cadena = str_replace('Ö', 'O', $cadena);
	$cadena = str_replace('Ú', 'U', $cadena);
	$cadena = str_replace('Ü', 'U', $cadena);
	return $cadena;
}

function normalHtml($cadena){
	$cadena = str_replace('á', '&aacute;', $cadena); 
	$cadena = str_replace('é', '&eacute;', $cadena);
	$cadena = str_replace('í', '&iacute;', $cadena);
	$cadena = str_replace('ó', '&oacute;', $cadena);
	$cadena = str_replace('ö', '&ouml;', $cadena);
	$cadena = str_replace('ú', '&uacute;', $cadena);
	$cadena = str_replace('ü', '&uuml;', $cadena);
	$cadena = str_replace('Á', '&Aacute;', $cadena);	
	$cadena = str_replace('É', '&Eacute;', $cadena);
	$cadena = str_replace('Í', '&Iacute;', $cadena);
	$cadena = str_replace('Ó', '&Oacute;', $cadena);
	$cadena = str_replace('Ö', '&Ouml;', $cadena);
	$cadena = str_replace('Ú', '&Uacute;', $cadena);
	$cadena = str_replace('Ü', '&Uuml;', $cadena);
	$cadena = str_replace('ñ','&ntilde;',$cadena);	
	$cadena = str_replace('Ñ','&Ntilde;',$cadena);	
	$cadena = str_replace('¿', '&iquest;', $cadena);
	$cadena = str_replace('º', '&deg;', $cadena);
	$cadena = str_replace('°', '&deg;', $cadena);
	return $cadena;
}


function noNormalHtml($cadena){
	$cadena = str_replace('&aacute;','á' , $cadena); 
	$cadena = str_replace('&eacute;','é' , $cadena);
	$cadena = str_replace('&iacute;','í', $cadena);
	$cadena = str_replace('&oacute;', 'ó', $cadena);
	$cadena = str_replace('&ouml;', 'ö', $cadena);
	$cadena = str_replace('&uacute;', 'ú', $cadena);
	$cadena = str_replace('&uuml;', 'ü', $cadena);
	$cadena = str_replace('&Aacute;', 'Á', $cadena);	
	$cadena = str_replace('&Eacute;', 'É', $cadena);
	$cadena = str_replace('&Iacute;', 'Í', $cadena);
	$cadena = str_replace('&Oacute;', 'Ó', $cadena);
	$cadena = str_replace('&Ouml;', 'Ö', $cadena);
	$cadena = str_replace('&Uacute;', 'Ú', $cadena);
	$cadena = str_replace('&Uuml;', 'Ü', $cadena);
	$cadena = str_replace('&ntilde;','ñ',$cadena);	
	$cadena = str_replace('&Ntilde;','Ñ',$cadena);	
	$cadena = str_replace('&iquest;', '¿', $cadena);
	$cadena = str_replace('&deg;', 'º', $cadena);
	$cadena = str_replace('&deg;', '°', $cadena);
	return $cadena;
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


function buscarPor($campo){
	$tipoSql="";
	switch($campo){
		case "autor": $bus="porAut"; $ncampo="unidades.autor"; $tipoSql=1; 
			$msg.='<span class="verde">AUTOR</span> - Voces: '; break;
		case "titulo": $bus="porTit"; $ncampo = "unidades.titulo"; $tipoSql=1; 
			$msg.='<span class="verde">T&Iacute;TULO</span> con las voces: '; break;
		case "tema": $bus="porTem"; $ncampo = "unidades.tema_referencia"; $tipoSql=1;  
			$msg.='<span class="verde">TEMA</span> - Voces: '; break;	
		case "todo": $bus="porTod"; $tipoSql=2; 
			$msg.='<span class="verde">AUTOR, T&Iacute;TULO y TEMA</span> - Voces: '; break;	
		case "sala": $bus="porTod"; $tipoSql=2; 
			$msg.='<span class="verde">AUTOR, T&Iacute;TULO, TEMA ubicaci&oacute;n SALA</span> con las voces: '; break;	
		case "bibli": $bus="porTod"; $tipoSql=2;
			$msg.='<span class="verde">AUTOR, T&Iacute;TULO, TEMA ubicaci&oacute;n BIBLIOTECA</span> - Voces: '; break;			
		case "inventario": $bus="porInv"; $ncampo="unidades.inventario"; 
			$tipoSql=3; $msg.='<span class="verde">INVENTARIO: </span>'; break;	
		case "ubicacion": $bus="porUbi"; $ncampo="unidades.ubicacion"; 
			$tipoSql=3; $msg.='<span class="verde">UBICACI&Oacute;N: </span> '; break;	
	}//switch($campo)
}


?>
<?php
/**
 * Copyright (c) 2008, David R. Nadeau, NadeauSoftware.com.
 * All rights reserved.
 *
 * Redistribution and use in source and binary forms, with or without
 * modification, are permitted provided that the following conditions
 * are met:
 *
 *	* Redistributions of source code must retain the above copyright
 *	  notice, this list of conditions and the following disclaimer.
 *
 *	* Redistributions in binary form must reproduce the above
 *	  copyright notice, this list of conditions and the following
 *	  disclaimer in the documentation and/or other materials provided
 *	  with the distribution.
 *
 *	* Neither the names of David R. Nadeau or NadeauSoftware.com, nor
 *	  the names of its contributors may be used to endorse or promote
 *	  products derived from this software without specific prior
 *	  written permission.
 *
 * THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS
 * "AS IS" AND ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT
 * LIMITED TO, THE IMPLIED WARRANTIES OF MERCHANTABILITY AND FITNESS
 * FOR A PARTICULAR PURPOSE ARE DISCLAIMED. IN NO EVENT SHALL THE
 * COPYRIGHT OWNER OR CONTRIBUTORS BE LIABLE FOR ANY DIRECT, INDIRECT,
 * INCIDENTAL, SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES (INCLUDING,
 * BUT NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES;
 * LOSS OF USE, DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER
 * CAUSED AND ON ANY THEORY OF LIABILITY, WHETHER IN CONTRACT, STRICT
 * LIABILITY, OR TORT (INCLUDING NEGLIGENCE OR OTHERWISE) ARISING IN ANY
 * WAY OUT OF THE USE OF THIS SOFTWARE, EVEN IF ADVISED OF THE POSSIBILITY
 * OF SUCH DAMAGE.
 */

/*
 * This is a BSD License approved by the Open Source Initiative (OSI).
 * See:  http://www.opensource.org/licenses/bsd-license.php
 */


/**
 * Strip punctuation characters from UTF-8 text.
 *
 * Characters stripped from the text include characters in the following
 * Unicode categories:
 *
 * 	Separators
 * 	Control characters
 *	Formatting characters
 *	Surrogates
 *	Open and close quotes
 *	Open and close brackets
 *	Dashes
 *	Connectors
 *	Numer separators
 *	Spaces
 *	Other punctuation
 *
 * Exceptions are made for punctuation characters that occur withn URLs
 * (such as [ ] : ; @ & ? and others), within numbers (such as . , % # '),
 * and within words (such as - and ').
 *
 * Parameters:
 * 	text		the UTF-8 text to strip
 *
 * Return values:
 * 	the stripped UTF-8 text.
 *
 * See also:
 * 	http://nadeausoftware.com/articles/2007/9/php_tip_how_strip_punctuation_characters_web_page
 */

 
function strip_punctuation($text)
{
	$urlbrackets    = '\[\]\(\)';
	$urlspacebefore = ':;\'_\*%@&?!' . $urlbrackets;
	$urlspaceafter  = '\.,:;\'\-_\*@&\/\\\\\?!#' . $urlbrackets;
	$urlall         = '\.,:;\'\-_\*%@&\/\\\\\?!#' . $urlbrackets;

	$specialquotes = '\'"\*<>';

	$fullstop      = '\x{002E}\x{FE52}\x{FF0E}';
	$comma         = '\x{002C}\x{FE50}\x{FF0C}';
	$arabsep       = '\x{066B}\x{066C}';
	$numseparators = $fullstop . $comma . $arabsep;

	$numbersign    = '\x{0023}\x{FE5F}\x{FF03}';
	$percent       = '\x{066A}\x{0025}\x{066A}\x{FE6A}\x{FF05}\x{2030}\x{2031}';
	$prime         = '\x{2032}\x{2033}\x{2034}\x{2057}';
	$nummodifiers  = $numbersign . $percent . $prime;

	return preg_replace(
		array(
		// Remove separator, control, formatting, surrogate,
		// open/close quotes.
			'/[\p{Z}\p{Cc}\p{Cf}\p{Cs}\p{Pi}\p{Pf}]/u',
		// Remove other punctuation except special cases
			'/\p{Po}(?<![' . $specialquotes .
				$numseparators . $urlall . $nummodifiers . '])/u',
		// Remove non-URL open/close brackets, except URL brackets.
			'/[\p{Ps}\p{Pe}](?<![' . $urlbrackets . '])/u',
		// Remove special quotes, dashes, connectors, number
		// separators, and URL characters followed by a space
			'/[' . $specialquotes . $numseparators . $urlspaceafter .
				'\p{Pd}\p{Pc}]+((?= )|$)/u',
		// Remove special quotes, connectors, and URL characters
		// preceded by a space
			'/((?<= )|^)[' . $specialquotes . $urlspacebefore . '\p{Pc}]+/u',
		// Remove dashes preceded by a space, but not followed by a number
			'/((?<= )|^)\p{Pd}+(?![\p{N}\p{Sc}])/u',
		// Remove consecutive spaces
			'/ +/',
		),
		' ',
		$text );
}
?>
