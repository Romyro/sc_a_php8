<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php 
//if($funcion=="verRechazados"){<br>

	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$falsum = "";
	$sql = "SELECT * FROM sc_fallos, sc_sumarios ";
	$sql.= "WHERE sc_fallos.fallo = sc_sumarios.fallo ";
	$sql.= "AND (sc_sumarios.thesauro LIKE 'CADUCIDAD DE INSTANCIA' ";
	$sql.= "OR sc_sumarios.voces LIKE '%CADUCIDAD DE INSTANCIA%') ";
	//$sql.= "AND sc_fallos.fecha > '19991231' ";
	//$sql.= "AND (sc_fallos.fecha > '19291231' AND sc_fallos.fecha < '19800101') ";
	//$sql.= "AND (sc_fallos.fecha > '19791231' AND sc_fallos.fecha < '20000101') ";
	//$sql.= "AND sc_sumarios.sumario not LIKE '18755' ";
	$sql.= "ORDER BY sc_sumarios.voces ";

	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	$i = 0;
	if($can>0){
		while(!$res->EOF){$i++;		
			$idF = $res->fields['fallo'];				
			$fec = $res->fields['fecha']; $fec = date('d/m/Y', strtotime($fec));
			$exp = $res->fields['expediente'];
			$act = $res->fields['actor'];
			$dem= $res->fields['demandado'];
			$obj = $res->fields['objeto'];
			$mag = $res->fields['magistrados'];
			$idS = $res->fields['sumario'];
			$mat = $res->fields['materia'];
			$tes = $res->fields['thesauro'];
			$voz = $res->fields['voces'];
			$txt = $res->fields['texto'];			
			
			$falsum.= '<div id="'.$idF.'_'.$idS.'" class="falsum">';
			//$falsum.= '<p>Fallo: '.$idF.' Sumario: '.$idS.'</p>';
			$falsum.= '<p>'.$mat.'<br><br>';
			$falsum.= $tes.' - '. $voz.'<br>';
			$falsum.= $txt.'<br><br>';
			$falsum.= $fec.' - '.$act.' '.$dem.' '.$obj.'<br>';
			$falsum.= $mag.'<br>'.$i.'/'.$can.'</p><hr></div>';	
			$res->MoveNext();		
			
		} // while
	}//($can>0)
	
			echo $falsum;
?>