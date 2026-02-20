<?php error_reporting(E_ALL);
//header('Content-Type: text/html; charset=UTF-8');
include("../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../Connections/conex.php');
//include("../../biblioteca/interno/acordadas/funciones/basicas.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php

if($funcion=="buscaJurisp"){
	
	$rta = ""; $circ = "0"; $inst=""; $ubica="";
	
	if($numero==""){$numero="%"; }
	
	if($fecha!=""){$F = explode("/",$fecha); }
	$o = $origen;
	
	if($o!="sc"){
		$circ = substr($tribunal,0,1); //echo $circ; exit;
		$inst = substr($tribunal,1); //echo $inst; exit;
		
	}
	
	$sql = "SELECT ".$o."_fallos.*, ".$o."_sumarios.* FROM ".$o."_fallos ";
	$sql.= "LEFT JOIN ".$o."_sumarios ON ".$o."_fallos.fallo = ".$o."_sumarios.fallo ";
	
	if($o!="sc"){
		$sql.= "WHERE instancia LIKE '".$inst."' "; 
		$sql.= "AND circunscripcion LIKE '".$circ."' ";
		if($numero>0){$sql.= "AND expediente LIKE '".$numero."' "; }		
	}else{$sql.= "WHERE expediente LIKE '".$numero."' "; }
	
	
	if($fecha!=""){$sql.= "AND fecha = '".$F[2].$F[1].$F[0]."' "; }
	
	if($caratula!=""){$sql.= "AND actor LIKE '%".$caratula."%' "; }
	
	if($libro!="" OR $fojas!=""){
		$sql.= "AND (";
		$sql.= "libro LIKE '%".$libro."' AND fojas LIKE '".$fojas."' OR fojas LIKE '0".$fojas."' "; 
		if($o=="cc"){$sql.="OR ubicacion LIKE '%".$libro."%".$fojas."' "; }
		$sql.= ") ";		
	}
	
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); 
	
	//echo $can." ".$sql; exit;
	//$rta = $sql."<br>";
	if($can>0){
		$rta.= "Coincidencias: ".$can." ";
		if($can<31){$rta.= armaJ($db,$res,$can,$o); }
		else{$rta.= " - Acotar la búsqueda "; } /**/
	}else{$rta.= "Sin coincidencias"; }
	
	echo $rta;

}

if($funcion=="armaEnlaceF"){

}

function armaJ($db,$re,$ca,$o){
	$direccion = "href='https://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?fallo=";
	$enlace = "";
	$car = ""; //caratula
	$tri = ""; //tribunal
	//$S = "";
	$antes = "0";	
	$FS = "";
	while(!$re->EOF){
		$u = "";
		$idF = $re->fields['id'];
		$fal = trim($re->fields['fallo']);
		$exp = trim($re->fields['expediente']);
		$act = trim($re->fields['actor']);
		$dem = trim($re->fields['demandado']);		
		$obj = trim($re->fields['objeto']);
		$ins = trim($re->fields['instancia']);
		$cir = trim($re->fields['circunscripcion']);
		$fec = date('d/m/Y',strtotime($re->fields['fecha'])); //echo $fec; exit;
		$lib = trim($re->fields['libro']);
		$foj = trim($re->fields['fojas']);
		
		if($lib!=""){
			$u = "L".$lib;
			if($foj!=""){$u.="-".$foj; } 
		}
		
		if(isset($re->fields['ubicacion'])AND $re->fields['ubicacion']!="" ){
			$u = trim($re->fields['ubicacion']); 
		}	
		
		$idS = $re->fields['sumario'];
		$mat = trim($re->fields['materia']);		
		$voz = trim($re->fields['voces']);
		$tes = trim($re->fields['thesauro']);
		$sum = trim($re->fields['texto']);
		
		if($antes != $fal){
			$car = $act;
			if($dem!=""){$car.= " c/ ".$dem; }
			if($obj!=""){$car.= " p/ ".$obj; }
			
			$car = strtolower($car);
			
			
			switch($ins){
				case "CC1": $tri = "1a Cám.Civil"; break;
				case "CC2": $tri = "2da Cám.Civil"; break;
				case "CC3": $tri = "3ra Cám.Civil"; break;
				case "CC4": $tri = "4ta Cám.Civil"; break;
				case "CC5": $tri = "5ta Cám.Civil"; break;
				case "CF1": $tri = "Cám.Civil"; break;
				default: $tri = "Sup.Corte"; break;					
			}
			
			if($cir>1){$tri.= " Circ. ".$cir; }	
			
			$FS.= "<div class='fallo'>Expte.: ".$exp." - ".strtoupper($car)."<br>";
			$FS.= "Fecha: ".$fec."<br>";
			$FS.= "Tribunal: ".$ins.", Circ.: ".trim($re->fields['circunscripcion'])."<br>";
			if($u!=""){$FS.="Ubicacion: <b>".$u."</b><br>"; }
			$FS.= "Fallo: <b>".$fal."</b><br>";
			
			/*$enlace = "<a title='Idem ".$exp." ".ucwords($car).", ".$fec.", ";
			if($u!=""){$enlace.= $u.", ";}
			$enlace.= $tri."' ";
			$enlace.= $direccion.$fal."&t=".strtoupper($o);
			*/
			
			
			$FS.= "<xmp><a target='_blank' title='Idem ".$exp." ".ucwords($car).", ".$fec.", ";
			if($u!=""){$FS.= $u.", ";}
			$FS.= $tri."' ";
			
			$FS.= "href='https://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?fallo=".$fal."&t=".strtoupper($o);
			if(strtoupper($o)=="CC"){$FS.= 'I'; }
			$FS.= "'>";
			if($u!=""){$FS.= $u;}
			else{
				$C = explode(" ",$car);
				$FS.= ucwords($C[0])."..., ".$fec; 
			}
			$FS.= "</a></xmp>";
			$FS.= "</div>";
		}	
		
		
		
		$FS.= "<div class='sumario'>Materia: ".$mat."<br>";
		if($tes!=""){$FS.= $tes." - "; }
		$FS.= $voz."<br>".$sum."<br>";
		$FS.= "Fallo: <b>".$fal."</b> | Sumario: <b>".$idS."</b></div>";
		$antes = $fal;
		
			
		$re->MoveNext();
	}//end while
	return $FS;
}

// PARTE ANTES
/*
if($funcion=="abm"){
	//$alta = date('YmdHis');
	$F = explode("/",$fecha);
	
	$rpta = "";
	$reg =0;
	if($accion=="modifica"){
		$sql = "UPDATE bib_acordadas_copy SET tipo = '$tipo', ";
		$sql.= "numero = '$numero', ";
		if($subnum!=""){$sql.= "subnum = '$subnum', "; }
		$sql.= "fecha = '".$F[2].$F[1].$F[0]."', ";
		$sql.= "tema = '$tema', ";
		$sql.= "modi = '".date("YmdHis")."' ";								   
		$sql.= "WHERE id_acordada = '$id' ";	
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$reg = $db->Affected_Rows(); 
		$rpta = '<div class="coincid">Registro Modificado: '.$reg.' </div>' ;
		
		$sql = "SELECT * FROM bib_acordadas_copy WHERE id_acordada LIKE '".$id."' ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		$rpta.= armaAcordada($db,$res,$can,$accion);
	}
	
	echo $rpta;
}
*/
/*

if($funcion=="buscar"){
	$acordadas = "";
	$can=0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	if(isset($id) AND $id > 0){$sql = "SELECT * FROM bib_acordadas_copy WHERE id_acordada LIKE '".$id."' "; }
	else{
		$sql = "SELECT * FROM bib_acordadas_copy WHERE id_acordada > 0 ";	
		if(isset($tipo) AND $tipo!="0"){$sql.= "AND tipo LIKE '".$tipo."' "; }
		if(isset($aaaa) AND $aaaa!="0"){$sql.= "AND YEAR(fecha) = '".$aaaa."%' "; } //echo $sql;
		if(isset($fecha) AND $fecha!=""){$sql.= "AND fecha = '".$fecha."%' "; } //echo $sql;
		if(isset($numero) AND $numero>0){$sql.= "AND numero LIKE '".$numero."%' "; } //echo $sql;
		if(isset($subnum) AND $subnum!="0"){$sql.= "AND subnum LIKE '".$subnum."%' "; } //echo $sql; exit;
		$sql.= "ORDER BY fecha DESC, numero DESC ";
	}
	
	if($accion=="a"){//verifica existencia del tipo y número
		$sql = "SELECT * FROM bib_acordadas_copy WHERE numero LIKE '".$numero."' ";  //echo $sql; 
		if(isset($subnum) AND $subnum!="0"){$sql.= "AND subnum LIKE '".$subnum."%' "; } //echo $sql; exit;
	}
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; //exit;
	//echo $sql; exit;
	if($can > 0){
			$acordadas = armaAcordada($db,$res,$can,$accion);
			if($accion=="a"){$acordadas.= '<div class="coincid">NUMERO EXISTENTE</div>'.$acordadas;}
			echo $acordadas; exit;
			//$acordada.= $acor."<br><hr>";
			
	}
	if($can==0){//echo $can; exit; 
		if($accion=="consulta"){echo '<div class="coincid">Sin Coincidencias'; exit; }
		if($accion=="a"){
			$fe = explode("/",$fecha);
			$f = $fe[2].$fe[1].$fe[0];
			$alta = date('YmdHis');
			$sql = "INSERT INTO bib_acordadas_copy (tipo,fecha,tema,numero";
			if($subnum!="0" OR $subnum!=""){$sql.= ",subnum"; }
			$sql.= ",alta) ";
			$sql.= "VALUES ('$tipo','$f','$tema','$numero'";
			if($subnum!="0" OR $subnum!=""){$sql.= ",'$subnum'"; }
			$sql.= ",$alta) "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$reg = $db->Affected_Rows(); 
			if($reg==1){
				$sql = "SELECT * FROM bib_acordadas_copy ";
				$sql.= "WHERE tipo LIKE '".$tipo."' ";
				$sql.= "AND numero LIKE '".$numero."' "; 
				if($subnum!="0" OR $subnum!=""){$sql.= "AND subnum LIKE '".$subnum."' "; }
				$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
				$can = $res->RecordCount(); //echo $can; //exit;
				if($can>0){
					$acordadas = armaAcordada($db,$res,$can,$accion);
					echo $acordadas; exit;
				}

			}
		}//else{echo $can; exit;}($accion=="a")
		
		
	}
	//if($can==0 OR $can==""){echo "Sin coincidencias";}
	//$db->Close;
	//echo $can."@@".bien($acordada);
}
*/
/*


function armaAcordada($db,$re,$ca,$accion){
	$salida = "";
	if($accion!="modifica"){
		$salida = '<div class="coincid">Coincidencias: '.$ca.'</div>';
	}
	$sale = '';
	$saleNo = '';
	$normal = 5;
	$largo = 0;
	$noarchivo = "";
	$no = 0;
	$linkEdi="";
	
	while(!$re->EOF){
		$id = $re->fields['id_acordada'];
		$num = trim($re->fields['numero']);
		$sub = trim($re->fields['subnum']);
		$tip = trim($re->fields['tipo']);
		$fec = date('d/m/Y',strtotime($re->fields['fecha'])); //echo $fec; exit;
		$tem = $re->fields['tema'];	
		
		
		if($accion=="edita"){
			if($ca==1){
				$sale = $ca."@@".$id."@@".$num."@@".$sub."@@".$tip."@@".$fec."@@".$tem;
				return $sale;
			}else{
				$linkEdi = '<a href="#" onclick="selEditar('.$id.')">Seleccionar</a>';
			}
			
			
		}//($accion=="editar")
				
	
		
		$estaA="no";
		$ti="NADA"; $archivo="vacio"; $link="";		
		
		if($accion=="consulta" OR $accion=="noArchivos" OR $accion=="modifica" OR $accion=="edita" OR $accion=="a"){
			
			$sale = '<div class="res">';			
			
			switch($tip){
				case "ACO": $ti="ACORDADA N&deg; "; $archivo = "ac"; break;
				case "RES": $ti="RESOLUCION DE PRESIDENCIA N&deg;"; $archivo = "rp"; break;
				case "MPF": $ti="MINISTERIO P&Uacute;BLICO FISCAL - RES. N&deg; "; $archivo = "rf";  break;
				case "MPD": $ti="MINISTERIO P&Uacute;BLICO DE LA DEFENSA - RES. N&deg; "; $archivo = "rd"; break;
				case "GCI": $ti="GESTI&Oacute;N Y CONTROL CIVIL - RES. N&deg;"; $archivo = "ug";  break;
				case "GPE": $ti="GESTI&Oacute;N Y CONTROL PENAL - RES. N&deg;"; $archivo = "gp";  break;
				case "GFA": $ti="GESTI&Oacute;N Y CONTROL FAMILIA - RES. N&deg; "; $archivo = "gf";  break;				
			}//switch
			
			$sale.= '<div class="renglon">'.$ti.' '.$num.' ';
			if($sub!=""){
				if($tip=="ACO"){$sale.= $sub." "; }
				else{
					$sale.= "<br>Implementaci&oacute;n Ley ".$sub." ";
				}
			}
			$sale.= '</div>';
			
			$sale.= '<div class="renglon"><span class="eti">Fecha:&nbsp;&nbsp;</span> '.$fec.'</div>';
			//$sale.= '<div class="renglon"><span class="eti">Tema </span><p>'.$tem.'</p></div>';
			$sale.= '<div class="renglon"><p>'.$tem.'</p></div>';
			
			
			
			$archivo = nombreArchivo($tip,$num,$sub);
			//echo $archivo; exit;
			$A = explode("|",$archivo);
			$link = $A[0]; //echo $link; 
			$nombre = $A[1]; //echo $nombre; 
			$estaA = $A[2];
			if($estaA == "no"){$no++; }
			if($accion=="edita"){$link = $linkEdi. " - ".$link; }
			
			$sale.= '<div class="enlace">'.$link.'</div>';
						
			$sale.= '</div>';
			if($estaA=="no"){
				$saleNo.= $sale;
			}//($accion=="consulta" OR $accion=="noArchivos")
		}//$accion=="consulta"	
		$salida.= $sale;
				
		$re->MoveNext();
	}
	if($accion=="a"){return '<div class="coincid">ALTA EXITOSA</div>'.$salida; }
	if($accion=="modifica"){return $salida;	}//($accion=="modifica")
	if($accion=="consulta"){return $salida; }
	if($accion=="noArchivos"){		
		return '<div class="renglon">Sin Archivo de Texto: '.$no.' de '.$ca.' </div>'.$saleNo; 
	}
	if($accion=="edita"){return $ca."@@".$salida; }
}
*/
/*

if($funcion=="losAa"){
	$opciones = '<option value="0">Todos</option>';
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$sql = "SELECT DISTINCT YEAR(fecha) AS aa FROM bib_acordadas_copy ";	
	$sql.= "ORDER BY fecha DESC ";
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	
	if($can < 1){exit; }
			
	while(!$res->EOF){
		$aa = $res->fields['aa'];	
		$opciones.='<option value="'.$aa.'">'.$aa.'</option>';
		$res->MoveNext();
	}
	echo $opciones;
}

function nombreArchivo($ti,$nu,$su){ //echo $ti." ".$nu." ".$su; exit;
	$a = ""; //archivo
	$a2 = "";
	$e = ""; //enlace
	$e2 = "";
	$no = 0;
	$numc="";
	$esta = "no";
	$largo = strlen($nu); 
	$dir = "../../../../biblioteca/interno/ac/textos/"; //print_r($dir.$archivo.".*"); exit;
	
	for($i=0; $i<5-$largo; $i++){$numc.= "0"; }
	
	switch($ti){
		//Las Acordadas tienen número correlativo aunque pueden exitir números iguales con agregado bis, ter, etc.
		case "ACO": $a = "ac";
			$a.= $numc.$nu;
			if($su!=""){$a.= substr($su,0,1); }		
			$a2=$a;	
			break;
			//Las resoluciones de presidencia siguen número correlativo pero algunos anos empiezan de uno; ponerle el ano al nombre. además están separadas por materias
		case "RES": $a = "rp"; 
			$a2 = $a.$numc.$nu;
			$a.= $nu;					
			if($su!=""){$a.="_".$su; }			
			break;
		case "MPF":
			$a = "rf";
			$a.= $numc.$nu;
			break;
		case "MPD":
			$a = "rd";
			$a.= $numc.$nu;
			break;
		case "GCI": $a = "ug";
			$a.= $numc.$nu;
			break;
		case "GPE": $a = "gp";
			$a.= $numc.$nu;
			break;
			
	}
	
	$es = glob($dir.$a.".*"); //print_r($es); exit;
	$es2 = glob($dir.$a2.".*"); //print_r($es2); exit;
	if(count($es)==1){
		$e = "<a href='".$es[0]."' target='_blank'>Ver</a></div>"; 
		$esta="si";
	}else{
		$esta="no";		
		$e = 'Archivo: '.$a.'.* Inexistente';
		//pruebo con el nombre completando 0
		if(count($es2)==1){
			$e = "<a href='".$es2[0]."' target='_blank'>Ver</a></div>"; 
			$esta="si";
		}
		
	} //echo $a."<br>".$e; exit;
	return ($e."|".$a."|".$esta); //exit;
}
*/

?>