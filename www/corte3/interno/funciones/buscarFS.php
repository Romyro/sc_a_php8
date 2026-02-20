<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
include('formatos.php');
//include('terminos2.php');
//include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor);// echo $clave."=".$valor;	
} //exit;

if($funcion="buscaFS"){
	$fe=""; $sumarios=""; $todos="";
	switch($mes){
		case '01': $fe = "AND cor_fallos.fecha >'20111231' AND cor_fallos.fecha < '20120201'"; break;
		case '02': $fe = "AND cor_fallos.fecha >'20120131' AND cor_fallos.fecha < '20120301'"; break;
		case '03': $fe = "AND cor_fallos.fecha >'20120231' AND cor_fallos.fecha < '20120401'"; break;
		case '04': $fe = "AND cor_fallos.fecha >'20120331' AND cor_fallos.fecha < '20120501'"; break;
		case '05': $fe = "AND cor_fallos.fecha >'20120431' AND cor_fallos.fecha < '20120601'"; break;
		case '06': $fe = "AND cor_fallos.fecha >'20120531' AND cor_fallos.fecha < '20120701'"; break;
		case '07': $fe = "AND cor_fallos.fecha >'20120631' AND cor_fallos.fecha < '20120801'"; break;
		case '08': $fe = "AND cor_fallos.fecha >'20120731' AND cor_fallos.fecha < '20120901'"; break;
		case '09': $fe = "AND cor_fallos.fecha >'20120831' AND cor_fallos.fecha < '20121001'"; break;
		case '10': $fe = "AND cor_fallos.fecha >'20120931' AND cor_fallos.fecha < '20121101'"; break;
		case '11': $fe = "AND cor_fallos.fecha >'20121031' AND cor_fallos.fecha < '20121201'"; break;
		case '12': $fe = "AND cor_fallos.fecha >'20121131' AND cor_fallos.fecha < '20130101'"; break;
		default: $fe=""; break; 
	}


	$fallos = ""; $sumarios = "";	
	$f=""; $s="";
	
	
	$sql = "SELECT * FROM cor_fallos ";
	$sql.= "WHERE cor_fallos.sala LIKE '1' ";
	$sql.= $fe;
	$sql.= " ORDER BY cor_fallos.fecha DESC "; //echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		while(!$res->EOF){
			$id = $res->fields['id'];	//if($accion=="alta2"){echo "entro. id: ".$id; exit; }
			$fe = $res->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 
			$nu = $res->fields['expediente']; //echo $nu; return;
			$ca = $res->fields['actor']; 	
			$ju = $res->fields['magistrados'];
			$sa = $res->fields['sala'];
			$ti = $res->fields['tipo'];
			$li = $res->fields['libro'];
			$fo = $res->fields['fojas'];
						//tipo
			switch($ti){
				case "S": $tip="SENTENCIA"; break; 
				case "P": $tip="PLENARIO"; break;
				case "CP": $tip="CORTE EN PLENO"; break;
				case "A": $tip="AUTO"; break;
				default: $tip=""; break;
			}
			$f.='<div class="tipo">'.$tip.'</div>';
			
			//numero y caratula
			$e = '<div class="expte">';
			if($nu!=""){$e.=$nu."&nbsp;-&nbsp;"; }
			if($ca!=""){$e.=$ca; }
			$e.= '</div>';
			$f.=$e;
			//fecha
			if($fe!=""){$f.='<div class="linea"><label>Fecha: </label>'.$fe.'</div>'; }
			//ubicacion			
			if($li!=""){$ub = "L".$li; } 
			if($fo!=""){$ub.= "-".$fo; } 
			//if($ub!=""){$f.='<div class="linea"><label>Ubicacion: </label>'.$ub.'</div>'; }
			//juez
			if($ju!=""){$f.='<div class="linea"><label>Magistrados: </label>'.$ju.'</div>'; }		
			//tribunal	
			$t= '<div class="linea"><label>Tribunal: </label>';
			switch($sa){
				case "1": $t.= "Suprema Corte de Justicia - Sala Uno"; break;
				case "2": $t.= "Suprema Corte de Justicia - Sala Dos"; break;
				default: $t.= "Suprema Corte de Justicia"; break;
			}
			$t.='</div>';
			$f.=$t;
			
			//Buscar los sumarios que le corresponderían al fallo ya existente.		
			$sql2 = "SELECT * FROM cor_sumarios WHERE fallo LIKE '".$id."' ";
			$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){$sumarios.= armarSumarios($db,$res2,"alta"); }		
			$todos.= $f.'<hr>'.$sumarios;
			$res->MoveNext();
		}//while(!$result->EOF)
	}	
	
	echo utf8_encode('v')."@@".utf8_encode($sumarios);
	
}


if($funcion=="armarFS"){
/*	if(!isset($sql)){//!isset($sql)
		$sql = "SELECT * FROM cam_fallos, corte_sumarios ";
		$sql.= "WHERE cam_fallos.id_fallo = corte_sumarios.id_fallo ";
		$sql.= "AND cam_fallos.tribunal LIKE '".$tribunal."' ";
		if($caratula!=""){$sql.= "AND cam_fallos.caratula LIKE '%".$caratula."%' "; }
		if($voces!=""){$sql.= "AND corte_sumarios.voces LIKE '%".$voces."%' "; }
		$sql.= "ORDER BY fecha DESC "; 		
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
		$encontrados = $res->RecordCount(); //echo $encontrados; exit;
	}//!isset($sql))
	
	
	
	
	
	
	
	
	if (0) {
	$rs = &$db->Execute($sql);
	include_once('toexport.inc.php');
	print "<pre>";
	print rs2csv($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst(); # note, some databases do not support MoveFirst
	print rs2tab($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst();
	rs2tabout($rs); # send to stdout directly
	print "</pre>";
	}
	$sql = stripslashes($sql);
	$sql = str_replace("&gt;",">", $sql);
	$sql = str_replace("&lt;","<", $sql);
	$pager = new ADODB_Pager($db,$sql,$next_p,$encontrados);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	$pager->cache = 0;
	$pager->Render($rows=2);
	*/
}
?>