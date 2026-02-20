<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('ip.php');
//include('funciones.php');
include('registros.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>

<?php


if($funcion == "buscaF"){
	//idF,fecha,expediente,caratula,juez,instancia,cir,tipo,materia,voces,texto,web,libre,accion
	
	$salida = "";
	$L = array(); // libre
	
	if($accion == "listAll"){
		$sql = "SELECT f.id_fallo, f.fecha, f.numero, f.caratula, f.juez, f.instancia, f.sala, f.circunscripcion, 
				f.tipo, f.libro, f.fojas, f.materia, f.voces, f.texto, f.web, f.subido, f.usuario 
				FROM jc2_fallos AS f 
				WHERE f.instancia LIKE 'GC%'  ";// SOLO GEJUAS	
		$sql.= "AND f.subido IS NULL ";
		$sql.= "ORDER BY f.fecha ASC ";	
	
	} // $accion == "listAll"
	
	if($accion == "subidos"){
		$sql = "SELECT f.id_fallo, f.fecha, f.numero, f.caratula, f.juez, f.instancia, f.sala, f.circunscripcion, 
				f.tipo, f.libro, f.fojas, f.materia, f.voces, f.texto, f.web, f.subido, f.usuario 
				FROM jc2_fallos AS f 
				WHERE f.instancia LIKE 'GC%'  ";// SOLO GEJUAS	
		$sql.= "AND f.subido > 0 ";
		$sql.= "ORDER BY f.fecha ASC ";	
	
	} // $accion == "listAll"
	
	if($accion=="antes"){
		
		$sql = "SELECT f.id_fallo, f.fecha, f.numero, f.caratula, f.juez, f.instancia, f.sala, f.circunscripcion, 
				f.tipo, f.libro, f.fojas, f.materia, f.voces, f.texto, f.web, f.subido, f.usuario 
				FROM jc2_fallos AS f 
				WHERE f.instancia LIKE 'GC%' "; // SOLO GEJUAS				
		
		if($expediente!=""){$sql.= "AND numero LIKE '".$expediente."' "; }
		if($fecha!=""){
			$F = explode("/", $fecha);
			$sql.= "AND fecha = '".$F[2].$F[1].$F[0]."' "; 
		}
	
	} // $accion=="antes"
	
	
	if($accion=="libre"){
		$libre = trim($libre);
		$sql = "SELECT f.id_fallo, f.fecha, f.numero, f.caratula, f.juez, f.instancia, f.sala, f.circunscripcion, 
				f.tipo, f.libro, f.fojas, f.materia, f.voces, f.texto, f.web, f.subido, f.usuario 
				FROM jc2_fallos AS f 
				WHERE f.instancia LIKE 'GC%' "; // SOLO GEJUAS				
		
		if($expediente!=""){$sql.= "AND numero LIKE '".$expediente."' "; }
		
		if($libre!=""){
			$pos = strpos($libre, " ");
			if($pos !== false){$L = explode(" ", $libre); }
			else{array_push($L,trim($libre)); }			
			// print_r($L);
			for($i=0; $i < count($L); $i++){
				$sql.= "AND CONCAT(f.caratula,f.juez,f.materia,f.voces,f.texto) LIKE '%".$L[$i]."%' ";
			}//for $sql.= "AND ";
			
		} // $libre!=""
	} // $accion=="libre"
	
	if($accion=="edita" OR $accion=="busca"){
		$sql = "SELECT f.id_fallo, f.fecha, f.numero, f.caratula, f.juez, f.instancia, f.sala, f.circunscripcion, 
				f.tipo, f.libro, f.fojas, f.materia, f.voces, f.texto, f.web, f.subido, f.usuario 
				FROM jc2_fallos AS f 
				WHERE f.instancia LIKE 'GC%' 
				AND f.id_fallo LIKE '".$idF."' ";	
	}
	
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();
	
	
	if($can > 0){
		$salida= sonRegistros($db,$res,$can,$accion);
	}
	
	
	echo utf8_encode($salida); //exit;
}


if($funcion == "abmF"){
	// idF,fecha,expediente,caratula,juez,instancia,cir,tipo,materia,voces,texto,web,accion
	$ip = $_COOKIE['Bib']['ip'];
	if($_COOKIE['Bib']['ip']===""){echo "Ip invállida"; exit; }
	else{
		$ip = $_COOKIE['Bib']['ip']; 
		$usuario = $_COOKIE['Bib']['uname'];
	}
		
	$salida = "";
	$alta = date('YmdHis');
		
	if($fecha != ""){
		$F = explode("/",$fecha);
		$fecha = $F[2].$F[1].$F[0];
	}  //echo $fecha; exit;
		
	if($accion=="borra"){
		$sql = "DELETE FROM jc2_fallos WHERE id_fallo = ".$idF." "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			$salida = '<div class="linea">Fallo Eliminado</div>';
		}
	}
	
	
	if($accion=="modifica"){
			$sql = "UPDATE jc2_fallos SET fecha = '$fecha', numero = '$expediente', caratula = '$caratula', ";
			$sql.= "juez = '$juez', instancia = '$instancia', circunscripcion = '$cir', tipo = '$tipo', ";
			$sql.= "materia = '$materia', voces = '$voces', texto = '$texto', web = '$web', alta = '$alta', ip = '$ip', usuario = '$usuario'"; 
			$sql.= "WHERE id_fallo = '$idF'"; //echo $sql."<br>"; exit;
			$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
			$afe = $db->Affected_Rows();	//echo $afe.'<br>'; exit;
			if($afe == 1){
				$sqm = "SELECT * FROM jc2_fallos 
						WHERE jc2_fallos.id_fallo = ".$idF." ";
				$rem = $db->Execute($sqm) or die("ERROR en: $sqm." . $db->ErrorMsg());
				$cam = $rem->RecordCount();
				if($cam==1){$salida = sonRegistros($db,$rem,$cam,$accion);}
			
			}
		
	} // $accion=="modifica"
	
	
	if($accion=="alta"){
		// verificar que no exista previamente
		$sql = "SELECT * FROM jc2_fallos 
				WHERE numero LIKE '".$expediente."' 
				AND fecha = '".$fecha."' "; 
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount();
		
		if($can == 1){
			$salida.= '<div class="linea">EL FALLO YA EXISTE</div>'; 
			$salida.= sonRegistros($db,$res,$can,"busca");
		}
	
		if($can == 0){
			
			$sql = "INSERT INTO jc2_fallos(fecha,numero,caratula,juez,instancia,circunscripcion,tipo,materia,voces,texto,web,alta,ip,usuario) ";
			$sql.= "VALUES('$fecha', '$expediente', '$caratula', '$juez', '$instancia', '$cir', '$tipo', '$materia', '$voces', '$texto', '$web', '$alta', '$ip', '$usuario') "; 
			//echo $sql; //exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows(); //echo $afe;
			if($afe == 1){
				$sqm = "SELECT * FROM jc2_fallos 
						WHERE jc2_fallos.id_fallo = (SELECT MAX(jc2_fallos.id_fallo) FROM jc2_fallos) ";
				$rem = $db->Execute($sqm) or die("ERROR en: $sqm." . $db->ErrorMsg());
				$cam = $rem->RecordCount();
				if($cam==1){$salida = sonRegistros($db,$rem,$cam,$accion);}
			}//$afe == 1	
		}
	} // $accion=="alta"
		
	echo utf8_encode($salida); //exit;
}	


function verFallo($idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$subido,$usuario,$accion){

	$fa = "";
	
	if($accion === "antes"){
		
	} // $accion === "antes"
	
	if($accion === "listAll" OR $accion === "subidos"){	
		$fa = '<tr>'; //onClick="verF(\''.$idF.'\')"
			$fa.= '<td class="uno">'.$instancia.'</td>';
			$fa.= '<td class="dos">'.$fecha.'</td>';
			$fa.= '<td class="tres">'.$numero.'</td>';
			$fa.= '<td class="cuatro">'.$caratula.'</td>';
			$fa.= '<td class="cinco">'.$materia.'<br>'.$voces.'<br>'.$texto.'<br>'.$usuario.'</td>';
			$fa.= '<td class="seis">';
				if($subido > 0){
					$fa.= '<a target="_blank" title="'.$numero.' '.$caratula.'" 
						   href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?fallo='.$subido.'&t=GCI">
						   Ver</a>';
				 }else{//$fa.= "NO"; 
					if($_COOKIE['Bib']['nivel'] > 25){
						$fa.= '<button class="btn" onclick="subirF(\''.$idF.'\',\'subir\',\'listAll\')">Subir</button><br>&nbsp;<br>';
					}else{$fa.= ""; }
					$fa.= '<button class="btn" onClick="verF(\''.$idF.'\')" title="Ver"><i class="fas fa-eye"></i></button>';
				}
			$fa.= '</td>';
			$fa.= '<td class="siete">'.$usuario.'</td>';
			//$fa.= '<td class="ver" onClick="verF(\''.$idF.'\')" title="Ver"><i class="fas fa-eye"></i></td>';
		$fa.= '</tr>';
		
	} // $accion === "listAll" OR $accion === "subidos"

	if($accion !== "listAll" AND $accion !== "subidos"){
		$fa = '<div id="f'.$idF.'" class="fallo">';		
			if($subido == 0){
				if($accion=="alta" OR $accion=="modifica" OR $accion=="busca" OR $accion=="libre"){
					$fa.= '<div class="botonerachica">';
					$fa.= '<button class="btn" onclick="editarF(\''.$idF.'\')">Editar</button>';
					$fa.= '<button class="btn" onclick="borrarF(\''.$idF.'\')">Borrar</button>';
					
					if($_COOKIE['Bib']['nivel'] > 10){
						$fa.= '<button class="btn" onclick="subirF(\''.$idF.'\',\'subir\',\'busca\')">Subir a Base Externa</button>';	
					}
					
					$fa.= '</div>';
				} // $accion=="alta"
			}else if($subido > 0){
				$fa.= '<div class="botonerachica"><span class="btn">Fallo Subido a Base Externa</span></div>';
			}
		
			$fa.= '<div class="linea der">'.$materia.'</div>';
			$fa.= '<div class="linea">'.$voces.'</div>';
			$fa.= '<div class="linea">'.$texto.'</div>';
			$fa.= '<div class="linea"><span class="eti">Expte.:</span>'.$numero.' - '.$caratula.'</div>';
			$fa.= '<div class="linea"><span class="eti">Fecha:</span>'.$fecha;
				if($tipo!=""){$fa.= " - ".$tipo; }
			$fa.= '</div>';
			
			$fa.= '<div class="linea"><span class="eti">Tribunal:</span>';
				$ins = substr($instancia,0,2);
				switch($ins){
					case "GC": $fa.= "TRIBUNAL DE GESTION ASOCIADA "; break;		
				}
				
				$tr = substr($instancia,2,9);
				switch($tr){
					case "1": $fa.= "PRIMERO "; break;	
					case "2": $fa.= "SEGUNDO "; break;
					case "3": $fa.= "TERCERO "; break;			
					case "4": $fa.= "CUARTO "; break;
					default: $fa.= $tr." "; break;	
				}
				
				switch($cir){
					case 1: $fa.= "- PRIMERA CIRCUNSCRIPCION "; break;	
					case 2: $fa.= "- SEGUNDA CIRCUNSCRIPCION "; break;	
					case 3: $fa.= "- TERCERA CIRCUNSCRIPCION "; break;				
					case 4: $fa.= "- CUARTA CIRCUNSCRIPCION "; break;
				}			
			$fa.= '</div>';
			$fa.= '<div class="linea"><span class="eti">Juez:</span>'.$juez.'</div>';
			
			$fa.= '<div class="linea der">';
				if($web!=""){$fa.= '<a href="'.$web.'" target="_blank">Fallo Completo</a>'; }
				else{$fa.= "Sin texto completo"; }			
			$fa.= '</div>';	
			
			$fa.= '<div class="linea"><span class="eti doce">Cargó: '.$usuario.'</span></div>';	
					
		$fa.= '</div>';
	
	} // $accion != "listAll"
	

	return $fa;
}


function getRealIpAddr2(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	return $ip; exit;
}



?>
