<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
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

if($funcion=="abm"){
	$rpta = "";
	$reg = 0;
	if($accion=="modifica"){
		$F = explode("/",$fecha);
		$sql = "UPDATE bib_acordadas SET tipo = '$tipo', ";
		$sql.= "numero = '$numero', ";
		if($subnum!=""){$sql.= "subnum = '$subnum', "; }
		$sql.= "fecha = '".$F[2].$F[1].$F[0]."', ";
		$sql.= "tema = '$tema', ";
		$sql.= "modi = '".date("YmdHis")."' ";								   
		$sql.= "WHERE id_acordada = '$id' ";	
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$reg = $db->Affected_Rows(); 
		$rpta = '<div class="coincid">Registro Modificado: '.$reg.' </div>' ;
		
		$sql = "SELECT * FROM bib_acordadas WHERE id_acordada LIKE '".$id."' ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); 
		$rpta.= armaAcordada($db,$res,$can,$accion);
	}
	
	if($accion=="siborra"){
		$sql = "DELETE FROM bib_acordadas WHERE id_acordada = '".$id."'";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$reg = $db->Affected_Rows(); //echo $reg."<br>";
		if($reg==1){$rpta = $reg;}		
	}
	
	echo utf8_encode($rpta);
}


if($funcion=="buscar"){
	$acordadas = "";
	$T = ""; $longT = 0;
	$can=0; $reg=0; $can2=0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
// BUSCAR		
	if(isset($tema) AND trim($tema)!=""){
		$pos = strpos($tema, " ");
		if($pos !== false){$T = explode(" ", $tema); }	
		$longT = count($T);
	}
	if(isset($id) AND $id > 0){$sql = "SELECT * FROM bib_acordadas WHERE id_acordada LIKE '".$id."' "; }
	else{
		$sql = "SELECT * FROM bib_acordadas WHERE id_acordada > 0 ";	
		if(isset($tipo) AND $tipo!="0"){$sql.= "AND tipo LIKE '".$tipo."' "; }
		
		if(isset($tipo) AND $tipo=="0"){$sql.= "AND tipo LIKE '%%' "; }
		
		if(isset($aaaa) AND $aaaa!="0"){$sql.= "AND YEAR(fecha) = '".$aaaa."%' "; } //echo $sql;
		if(isset($fecha) AND $fecha!=""){$sql.= "AND fecha = '".$fecha."%' "; } //echo $sql;
		if(isset($numero) AND $numero>0){$sql.= "AND numero LIKE '".$numero."' "; } //echo $sql;
		if(isset($subnum) AND $subnum!="0"){$sql.= "AND subnum LIKE '".$subnum."%' "; } //echo $sql; exit;
		if($longT == 1){$sql.= "AND tema LIKE '%".trim($tema)."%' "; } 
		if($longT > 1){
			$sql.= "AND tema LIKE '%".trim($T[0])."%' "; 
			for($i=1; $i<$longT; $i++){$sql.= "AND tema LIKE '%".trim($T[$i])."%' "; }			
		}
		$sql.= "ORDER BY fecha DESC, numero DESC ";
		//echo $sql; //exit;
	}

// BUSCAR SOLO PARA DAR DE ALTA	
	if($accion=="a"){//verifica existencia del tipo y número
		$sql = "SELECT * FROM bib_acordadas WHERE numero LIKE '".$numero."' ";  //echo $sql; 
		if(isset($subnum) AND $subnum!="0"){$sql.= "AND subnum LIKE '".$subnum."%' "; } //echo $sql; exit;
		if(isset($tipo) AND $tipo!="0"){$sql.= "AND tipo LIKE '".$tipo."' "; }
		if(isset($fecha) AND $fecha!=""){
			$fe = explode("/",$fecha);
			$f = $fe[2].$fe[1].$fe[0];
			$sql.= "AND fecha = '".$f."' "; } //echo $sql;
	}
	//echo $sql; exit;
	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;	
	
	if($can > 0){			
			if($accion=="a"){$acordadas = '<div class="coincid">RESOLUCION EXISTENTE</div>'; }					
			if($accion!="a" AND $accion!="edita" AND $accion!="noArchivos"){$acordadas = '<div class="coincid">Coincidencias: '.$can.'</div>'; }	
			if($accion=="edita"){				
				if($can>1){$acordadas = '<div class="coincid">Coincidencias: '.$can.'</div>'; }
			}			
			$acordadas.= armaAcordada($db,$res,$can,$accion);			
	}//($can > 0)
	
	if($can==0){
		if($accion!="a"){
			$acordadas = '<div class="coincid">SIN COINCIDENCIAS</div>';
		}
		
		if($accion=="a"){
			$fe = explode("/",$fecha);
			$f = $fe[2].$fe[1].$fe[0];
			$alta = date('YmdHis');
			$sql = "INSERT INTO bib_acordadas (tipo,fecha,tema,numero";
			if($subnum!="0"){$sql.= ",subnum"; }
			$sql.= ",alta) ";
			$sql.= "VALUES ('$tipo','$f','$tema','$numero'";
			if($subnum!="0"){$sql.= ",'$subnum'"; }
			$sql.= ",$alta) ";  //echo $sql; exit;
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$reg = $db->Affected_Rows();
			if($reg==1){$acordadas = '<div class="coincid">ALTA EXITOSA</div>';}
			
			$sql = "SELECT * FROM bib_acordadas ";
			$sql.= "WHERE tipo LIKE '".$tipo."' ";
			$sql.= "AND numero LIKE '".$numero."' "; 
			if($subnum!="0"){$sql.= "AND subnum LIKE '".$subnum."' "; } //echo $sql.'<br>';
			$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
			$can2 = $res->RecordCount(); // echo $can2; exit;
			
			if($can2==1){$acordadas.= armaAcordada($db,$res,$can2,$accion);	}			
			if($can2!=1){
				$reg = 0;
				$acordadas = '<div class="coincid">ERROR AL GRABAR/CONSULTAR '.$tipo.' '.$numero.' fecha: '.$fe.'</div>'; }				
		}//($accion=="a")
	}//($can==0)
	//$db->Close;
	$acordadas = $can."@@".$reg."@@".$acordadas;	
	echo utf8_encode($acordadas); exit;
}



function armaAcordada($db,$re,$ca,$accion){
	$salida = "";
	$sale = '';
	$saleNo = '';
	$normal = 5;
	$largo = 0;
	$noarchivo = "";
	$no = 0;
	$linkEdi="";
	$linkEli="";
	
	while(!$re->EOF){
		$id = $re->fields['id_acordada']; 
		$num = trim($re->fields['numero']);
		$sub = trim($re->fields['subnum']);
		$tip = trim($re->fields['tipo']);
		$fec = date('d/m/Y',strtotime($re->fields['fecha'])); 
		$tem = $re->fields['tema'];	
		//echo $id." ".$num."  ".$sub." tip: ".$tip." fecha: ".$fec." tema: ".$tem; exit;
		
		if($accion=="edita"){
			if($ca==1){
				$sale = $id."@@".$num."@@".$sub."@@".$tip."@@".$fec."@@".$tem;
				return $sale;
			}else{
				$linkEdi = '<a href="#" onclick="selEditar('.$id.')">Seleccionar</a>';
			}
		}//($accion=="editar")
		
		if($accion=="elimina"){$linkEli = '<a href="#" onclick="selEliminar('.$id.')">Eliminar</a>';}	
				
		$estaA="no";
		$ti="NADA"; $archivo="vacio"; $link="";		
		
		if($accion=="consulta" OR $accion=="noArchivos" OR $accion=="modifica" OR $accion=="edita" OR $accion=="a" OR $accion=="elimina"){
			
			$sale = '<div class="res">';			
			
			switch($tip){
				case "ACO": $ti="ACORDADA N&deg; "; $archivo = "ac"; break;
				case "RES": $ti="RESOLUCION DE PRESIDENCIA N&deg;"; $archivo = "rp"; break;
				case "MPF": $ti="MINISTERIO P&Uacute;BLICO FISCAL - RES. N&deg; "; $archivo = "rf";  break;
				case "MPD": $ti="MINISTERIO P&Uacute;BLICO DE LA DEFENSA - RES. N&deg; "; $archivo = "rd"; break;
				case "GCI": $ti="GESTI&Oacute;N Y CONTROL CIVIL - RES. N&deg;"; $archivo = "ug";  break;
				case "FPC": $ti="COORDINACION FUERO PENAL COLEGIADO - RES. N&deg;"; $archivo = "pc";  break;
				case "PJJ": $ti="SUPREMA CORTE - JUICIOS POR JURADOS - RES. N&deg;"; $archivo = "jj"; break;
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
			$sale.= '<div class="renglon">'.$tem.'<p></p></div>';
					
			$archivo = nombreArchivo($tip,$num,$sub,$fec);
			//echo $archivo; exit;
			$A = explode("|",$archivo);
			$link = $A[0]; //echo $link; 
			$nombre = $A[1]; //echo $nombre; 
			$estaA = $A[2];
			if($estaA == "no"){$no++; }
			if($accion=="edita"){$link = $linkEdi. " - ".$link; }
			if($accion=="elimina"){$link = $linkEli. " - ".$link; }
			$sale.= '<div class="enlace">'.$link.'</div>';
						
			$sale.= '</div>';
			if($estaA=="no"){$saleNo.= $sale; }			
		}//$accion=="consulta"	
		
		$salida.= $sale;				
		$re->MoveNext();
	}
	if($accion=="noArchivos"){		
		return '<div class="coincid">Sin Archivo de Texto: '.$no.' </div>'.$saleNo; 
	}else{return $salida; }
	
}


if($funcion=="losAa"){
	$opciones = '<option value="0">Todos</option>';
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$sql = "SELECT DISTINCT YEAR(fecha) AS aa FROM bib_acordadas ";	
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


function nombreArchivo($ti,$nu,$su,$fe){//echo $ti." ".$nu." ".$su." ".$fe; //exit;
	$a = ""; //archivo
	$a2 = "";
	$e = ""; //enlace
	$e2 = "";
	$no = 0;
	$numc="";
	$esta = "no";
	$largo = strlen($nu); 
	//$dir = "../../../../biblioteca/interno/ac/textos/"; //print_r($dir.$archivo.".*"); exit;
	$dir = "../../../../biblioteca/interno/acordadas/textos/"; //print_r($dir.$archivo.".*"); exit;
	$F = split("/",$fe);
	$year = substr($F[2],2);
	//completa ceros en el nombre
	for($i=0; $i<5-$largo; $i++){$numc.= "0"; }
	switch($ti){
		case "ACO": $a = "ac"; break;			
		case "RES": $a = "rp"; break;
		case "MPF": $a = "rf"; break;
		case "MPD": $a = "rd"; break;
		case "GCI": $a = "ug"; break;
		case "FPC": $a = "pc"; break;
		case "PJJ": $a = "jj"; break;		
		case "GPE": $a = "gp"; break;	
		case "GFA": $a = "gf"; break;				
	}
	//** FORMATO DE NOMBRE
	//** Acordada ej.: ac12345.pdf ó ac12345b.pdf para bis ó ac12345t.pdf ter ó ac12345c.pdf
	//** Resoluciones ej.: rp25_9099_aa.pdf
	$a.= $numc.$nu;
	//Las Acordadas tienen número correlativo aunque pueden exitir números iguales con agregado bis, ter, etc.
	//Las resoluciones repiten número según materia y ano 
	if($ti=="ACO"){
		if($su!=""){$a.= substr($su,0,1); }		
		$a2=$a;	
	}else{
		if($su!=""){$a.= "_".$su; }
		$a.= "_".$year;				
	}
	
	$es = glob($dir.$a.".*"); //print_r($es);  //exit;
	$es2 = glob($dir.$a2.".*");// print_r($es2); exit;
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
	} 
	return ($e."|".$a."|".$esta); 	
}

?>