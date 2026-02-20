<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('adodb-paginar.inc.php');
include('basicas.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

//$db->debug = true;

?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;
//$funcion="sqlJ";

if($funcion=="buscaSF"){
	$s=""; $f=""; $fila=""; $cierre;
	$sql = "SELECT ";
	$sql.= "cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
	$sql.= "cam_fallos.caratula, cam_fallos.juez, cam_fallos.www, cam_fallos.ubicacion, ";
	$sql.= "cam_sumarios.id_sumario, cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.mantiene, cam_sumarios.modifica ";
	$sql.= "FROM cam_fallos, cam_sumarios ";	
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "AND cam_sumarios.id_sumario LIKE '".$id_sumario."' ";
	$rs = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $rs->RecordCount(); //echo $can; exit; 
	if($can==1){
		$idF = $rs->fields['id_fallo'];			
		$tr = $rs->fields['tribunal'];	
		$fe = $rs->fields['fecha']; 
		$fe = date("d/m/Y",strtotime($fe)); 
		$nu = $rs->fields['numero'];
		$ca = $rs->fields['caratula']; 
		$ju = $rs->fields['juez'];
		$ub = $rs->fields['ubicacion'];
		$ww = $rs->fields['www'];		
		$idS = $rs->fields['id_sumario'];	
		$voces = $rs->fields['voces'];	
		$sumario = $rs->fields['sumario'];	
		$mantiene = $rs->fields['mantiene'];	
		$modifica = $rs->fields['modifica'];	
		//$e = '<div class="expte">';
		$e="";
		//numero
		if($nu!=""){$e.=$nu."&nbsp;&nbsp;&nbsp;"; }
		//caratula
		if($ca!=""){$e.=$ca; }
		//$e.= '</div>';
		$e.='<br>';
		$fila.=$e;		
		//fecha
		//if($fe!=""){$fila.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
		if($fe!=""){$fila.='<label>Fecha: </label>'.$fe.'&nbsp;&nbsp;'; }
		//ubicacion
		//if($ub!=""){$fila.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
		if($ub!=""){$fila.='<label>Ubicacion: </label>'.$ub.'<br>'; }
		//juez
		//if($ju!=""){$fila.='<div class="linea"><label>Juez: </label>'.$ju.'</div>'; }
		if($ju!=""){$fila.='<label>Juez: </label>'.$ju.'&nbsp;&nbsp;'; }				
		//tribunal	
		//$t= '<div class="linea"><label>Tribunal: </label>';
		$t= '<label>Tribunal: </label>';
		switch($tr){
			case "1CC1": $t.= "1&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC2": $t.= "2&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC3": $t.= "3&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC4": $t.= "4&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			case "1CC5": $t.= "5&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
			default: $t.= " - "; break;
		}
		//$t.='</div>';
		$t.='</br>';
		$fila.=$t;
		if($ww!=""){$web = '<div class="linea"><a href="'.$ww.'" target="_blank" class="l_elige" >Fallo Completo</a></div>'; }
		//tesauro
		if($voces!=""){
			//$fila.= '<div class="lineaV">'.$voces.'</div>'; 
			$fila.= '<br>'.$voces.'<br>';
		}
		//texto sumario
		if($sumario!=""){
			//$fila.= '<div class="linea">'.$sumario.'</div>';
			$fila.= ''.$sumario.'<br><br>';
		}
		
		//if($idS){$fila.='<div class="linea"><label>Mantiene Criterio: </label>'.$idS.'</div>'; }
		
		
			
		if($mantiene>0){$fila.='<div class="linea"><label>Mantiene: </label><a style="margin:2px 1px;" id="s'.$mantiene.'" href="#" onclick="buscarS(\''.$mantiene.'\')">Ver Sumario que Mantiene</a></div>'; }
		
		$fila = '<div class="esasociado">'.$fila.'</div>';
		if(isset($x) AND isset($y)){
			$cierre = 'Cerrar&nbsp;&nbsp;';
			$cierre.= '<a href="#" onClick="cierraAsociado(\''.$id_sumario.'\')">|X|</a>';		
			$cierre = '<div id="esFSCierra" class="esCierra">'.$cierre.'</div>';	
		}			
		
	}//($can==1)
	$fila = normalHtml($fila);
	echo utf8_encode($cierre.$fila);
	//echo utf8_encode($fila."@@".$cierre);	
}
?>