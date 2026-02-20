<?php 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('tribunales.php');
include('basicas.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php 
if($funcion=="buscaF"){
	$query = "";
	$cant = "";
	$error = "";
	$listado = "";
	$fallo = "";
	$advertencia = "";
	$botFInferior = "";
	$sums = "";
	
	if(isset($fecha)){
		$f = explode("/",$fecha);
		$fecha=$f[2].$f[1].$f[0]; //echo $fecha; exit;
	}else{$error.= "Variable fecha: desconocida.<br>"; }
	
	if(isset($instancia)){
		if($instancia=="SC1"){$sala=1; $instancia="SC"; }
		if($instancia=="SC2"){$sala=2; $instancia="SC"; }
	}else{$error.= "Variable instancia: desconocida.<br>"; }
	
	if(!isset($circunscripcion)){$error = "Variable circunscripcion: desconocida.<br>"; }
	
	if(!isset($tipo)){$error.= "Variable tipo: desconocida.<br>"; }
	
	if(isset($bd)){
		$fallos = $bd."_fallos";
		$sumarios = $bd."_sumarios";
		$referencias = $bd."_referencias";
	}else{$error = "Variable bd: desconocida.<br>";  }
	
	if(isset($expediente) AND isset($instancia) AND isset($circunscripcion) AND isset($tipo) AND isset($bd)){
		$query = "SELECT * FROM ".$fallos." ";
		$query.= "WHERE expediente LIKE '".$expediente."' ";
		
		if($instancia!="SC"){
			$query.= "AND instancia LIKE '".$instancia."' ";
			$query.= "AND circunscripcion LIKE '".$circunscripcion."' "; 
		}
		
		$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
		
		$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$cant = $result->RecordCount(); //echo $cant;
		
		if($cant>0){$fallo = armaFallo($result,$cant,$fecha,$bd); }
		
		if($cant==1){ 						
		/*
			if($fecha==$fec){
				$fec = $result->fields['fecha']; $fe = explode("-",$fec); $fec = $fe[0].$fe[1].$fe[2];
				$advertencia='<span class="rojobold" id="falloexistente">FALLO EXISTENTE<br></span>';								
 			}else{
				$advertencia=""; 
				$act = $result->fields['actor'];
				$dem = $result->fields['demandado'];
				$obj = $result->fields['objeto'];
				$botFSup = botoneraF_sup($act,$dem,$obj,$expediente);
			}	
			$fal = $result->fields['fallo'];
			$sums = buscarS($fal,$db,$sumarios,$referencias);
		*/
		}//($cant==1)
		//$fallo.= $advertencia;
		//$fallo.= $botFSup."<br>";
		
		//$fallo.= armaFallo($result,$cant);
		//$fallo.= $sums;		
	}/*else{exit; }*/
	echo $cant."@@".utf8_encode($fallo)."@@".utf8_encode($error);	
}	

function buscarS($fal,$db,$sumarios,$referencias){
	$s = "";
	$ref = "";
	$botS = "";
	$query = "SELECT * FROM ".$sumarios." ";
	$query.= "WHERE fallo LIKE '".$fal."' "; //echo $query; //exit;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$rst = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$can = $rst->RecordCount(); //echo $cant;
	$botS = armaBotoneraS($fal,$can);
	if($can>0){
		
		while(!$rst->EOF){
			$s.= '<div class="esSumario">';
			$mat = $rst->fields['materia'];
			$s.= '<div class="materiaS">'.$mat.'</div>';
			$tes = $rst->fields['thesauro']; $tes = trim($tes);
			$voc = $rst->fields['voces']; $voc = trim($voc); 
			$tes.= " - ".$voc;
			$s.= '<div class="vocesS">'.$tes.'</div>';
			$tex = $rst->fields['texto']; $tex = trim($tex);
			$s.= '<div class="textoS">'.$tex.'</div>';
			$sum = $rst->fields['sumario'];
			$s.= '<div class="sumarioS">Sumario: '.$sum.'</div>';
						
			$q = "SELECT * FROM ".$referencias." ";
			$q.= "WHERE sumario LIKE '".$sum."' "; //echo $query; //exit;			
			$rstR = $db->Execute($q) or die("Error:  $query. " . $db->ErrorMsg());
			$canR = $rstR->RecordCount(); //echo $cant;
			if($canR>0){
				$ref = '<div class="normas"><b>Referencias Normativas:</b><br>';
				while(!$rstR->EOF){
					$id = $rstR->fields['id'];
					$r = '<div id="r'.$id.'">';
					$nor = $rstR->fields['norma'];
					$des = $rstR->fields['descripcion'];
					$num = $rstR->fields['numero'];
					$art = $rstR->fields['articulo'];
					$inc = $rstR->fields['inciso'];					
					if($des!=""){$r.= $des; }
					if($num!=""){$r.= "&nbsp;".$num; }
					if($art!=""){$r.= "&nbsp;art.:&nbsp;".$art; }
					if($inc!=""){$r.= "&nbsp;inc.:&nbsp;".$inc; }
					$r.='</div>';
					$rstR->MoveNext();	
				}//(!$rstR->EOF)
				$ref.= '</div>';
			}
			$s.= $ref;
			$s.= armaLinkS($sum,$mat,$tes,$tex);
			$s.= '</div>';		
			$rst->MoveNext();	
		}//(!$rst->EOF)
	}//($can>0)
	return $botS.$s;
}


/*
function armaListado($rst,$fecha,$cant){
	$fallo = ""; 
	$anterior = 0;
	$advertencia = "";
	$botS = "";
	while (!$rst->EOF){
		$id = $rst->fields['id'];
		$fal = $rst->fields['fallo'];
		$rel = $rst->fields['relacionados'];
		$fec = $rst->fields['fecha']; $fe = explode("-",$fec); $fec = $fe[0].$fe[1].$fe[2];
		if($fecha==$fec){
			$advertencia='<span class="rojobold" id="falloexistente">FALLO EXISTENTE<br><br></span>'; 
			$anterior++; 
			$fallo.= $advertencia; 
		}
		else{$advertencia = ""; }		
		$exp = $rst->fields['expediente'];
		$fallo.= '<b>'.$exp.'&nbsp;&nbsp;-&nbsp;&nbsp;';
		$act = $rst->fields['actor']; $act = trim($act);
		$fallo.= $act.'&nbsp;';		
		$dem = $rst->fields['demandado']; $dem = trim($dem);
		$fallo.= $dem.'&nbsp;';
		$obj = $rst->fields['objeto']; $obj = trim($obj);
		$fallo.= $obj.'</b><br>';
		$fallo.= '<span class="eti">Fecha: </span>'.$fe[2].'/'.$fe[1].'/'.$fe[0].'&nbsp;&nbsp;-&nbsp;&nbsp;';
		$tip = $rst->fields['tipo'];
		if($tip=="A"){$tipo='AUTO'; }
		else{$tipo='SENTENCIA'; }
		$fallo.= $tipo.'<br>';
		$lib = $rst->fields['libro']; $libro = substr('$lib', 1);
		$foj = $rst->fields['fojas'];
		if($libro=='000' OR $foj=='000'){$fallo.= '<span class="eti">Ubicaci&oacute;n: </span>No Proporcionada por el Tribunal de Origen.<br>'; }
		else{$fallo.= '<span class="eti">Ubicaci&oacute;n: </span>L'.$lib.'&nbsp;-&nbsp;'.$foj.'<br>';}		
		$mag = $rst->fields['magistrados'];
		$fallo.= '<span class="eti">Magistrados: </span>'.$mag.'<br>';
		$ins = $rst->fields['instancia']; 
		$cir = $rst->fields['circunscripcion'];		
		$sal = $rst->fields['sala'];
		$tribunal = esTribunal($ins,$cir,$sal); //tribunales.php
		$fallo.= '<span class="eti">Tribunal: </span>'.$tribunal.'<br>';
		$fallo.= '<span class="eti">Fallo: </span>'.$fal.'<br>';
		
		$f_c = $rst->fields['f_completo'];
		$web = $rst->fields['web'];
		$efa = $rst->fields['existefallo'];
		if($fecha==$fec){	
			$botS = armaBotoneraS($fal);		
			//$fallo.= '<p style="display:block; padding:0 1% 1% 1%; text-align:right; "><a href="#" onclick="agregaS(\''.$fal.'\')">Cargar Sumario</a></p>'; 
		}
		$fallo.='<hr>';
		
		$rst->MoveNext();			
	}//while*//*
	
	//if($anterior==1){
		//$neo = '<a href="#" onclick="agregaS(\''.$act.'\',\''.$dem.'\', \''.$obj.'\')">Agregar Sumario</a>';
	//}
	
	if($cant>0 AND $anterior==0){
	 $botS = armaBotoneraS($fal,$act,$dem,$obj,$exp);
	}
	return $fallo."##".$botS;
}


/*
function opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd){
	// <option value="JCI">Juzgados Civiles</option>
	$dato = $breve."@".$circunscripcion;//."@".$id_tribunal;
	$inicio = '<option value="'.$dato.'">';
	$tribunal = $juzgado." - ".$circ;
	$cierre = '</option>';
	$opcion = $inicio.$tribunal.$cierre;
	return $opcion;
}

if($funcion=="seleccionaTri"){	
	$tr = explode("@",$tri);		
	$instancia = $tr[0];
	$circunscripcion = $tr[1];
	//echo $instancia."<br>".$circunscripcion;
	$query = "SELECT * FROM tribunales WHERE breve LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad == 1){
		$id_tribunal = $result->fields['id_tribunal'];	
		$juzgado = $result->fields['juzgado'];
		$circunscripcion = $result->fields['circunscripcion'];
		$circ = $result->fields['circ'];
		$breve = $result->fields['breve'];
		$bd = $result->fields['bd'];
		$tribunal = $juzgado." - ".$circ;
	}else{$tribunal="";}
	echo $tribunal;
}
		
	//$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$tipo."' ORDER BY orden";
	//echo $query; exit;
	//$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	//$cantidad = $result->RecordCount();
	//if($cantidad > 0){
?>
<?php
/*
<select name="dd">
  <option value="dd">dd</option>
</select>




while (!$result->EOF){
				$id_tribunal = $result->fields['id_tribunal'];	
				$juzgado = $result->fields['juzgado'];
				$circunscripcion = $result->fields['circunscripcion'];
				$circ = $result->fields['circ'];
				$breve = $result->fields['breve'];
				$bd = $result->fields['bd'];
				$opcion = opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd);
				$opc.= $opcion;
				$result->MoveNext();			
			}//while
*/
?>