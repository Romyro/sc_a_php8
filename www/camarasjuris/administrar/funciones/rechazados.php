<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php 

if($funcion=="altaC"){
	//BUSCAR SI EXISTE EL fallo / sumario
	$can = 0; $afe=0;
	$sql = "SELECT id_rechazo FROM cor_rechazos ";
	$sql.= "WHERE id_fallo LIKE '".$idF."' ";
	$sql.= "AND id_sumario LIKE '".$idS."' ";
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; //exit;
	if($can==0){//No existe entonces grabar
		$sql = "INSERT INTO cor_rechazos (id_fallo, id_sumario, motivos) ";
		$sql.= "VALUES('$idF', '$idS', '$mot')";	//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
	} // ($can==0)
	if($can==1){//Ya existe entonces, modificar
		$sql = "UPDATE cor_rechazos SET motivos = '$mot' ";
		$sql.= "WHERE id_fallo = '$idF' ";
		$sql.= "AND id_sumario = '$idS' ";
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();	
	} // ($can==1)
	
	echo $can."@@".$afe;
}


if($funcion=="verRechazados"){
	$canRechazo=0; $falsum="";
	$canSubidos=0; 
	
	$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
	$sql.= "AND cor_sumarios.estado LIKE 'S' ";
	$sql.= "ORDER BY cor_fallos.fecha DESC "; //echo $sql; 
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$canSubidos = $res->RecordCount(); //echo $can; exit;
	
	$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
	if($accion=="1"){$sql.= "AND cor_sumarios.estado LIKE 'N' "; }
	if($accion=="0"){
		$sql.= "AND cor_fallos.id LIKE '".$idF."' ";
		$sql.= "AND cor_sumarios.sumario LIKE '".$idS."' ";		
	}
	$sql.= "ORDER BY cor_fallos.fecha DESC "; //echo $sql; exit;
	
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$canRechazo = $res->RecordCount(); //echo $canRechazo; exit;
	
	if($canRechazo>0){
		while(!$res->EOF){		
			$idF = $res->fields['id'];				
			$fec = $res->fields['fecha']; $fec = date('d/m/Y', strtotime($fec));
			$exp = $res->fields['expediente'];
			$act = $res->fields['actor'];
			$mag = $res->fields['magistrados'];
			$idS = $res->fields['sumario'];
			$mat = $res->fields['materia'];
			$voz = $res->fields['voces'];
			$txt = $res->fields['texto'];			
			$est = $res->fields['estado'];					
			
			if($est=="N"){
				//leer motivos del rechazo
				$motivos = "";
				$sql2 = "SELECT * FROM cor_rechazos WHERE id_fallo LIKE '".$idF."' ";
				$sql2.= "AND id_sumario LIKE '".$idS. "' ";			
				$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
				$can2 = $res2->RecordCount(); //echo $canRechazo; exit;
				if($can2==1){
					$motivos = $res2->fields['motivos'];		
				}	
			}
			
			//$falsum.= '<div id="'.$idF.'_'.$idS.'" class="falsum">';
			$falsum.= '<div class="falsum">';
			$falsum.= '<span id=rIdF>'.$idF.'</span> ';			
			$falsum.= '<span id=rIdS>'.$idS.'</span><br>';			
			$falsum.= '<div class="materia">'.$mat.'</div>';
			$falsum.= '<div class="voces">'.$voz.'</div>';
			$falsum.= '<div class="texto">'.$txt.'<br>';
			$falsum.= '<label>'.$exp.' - '.$act.'<br>';
			$falsum.= $fec.' - '.$mag.'</label></div>';
			if($motivos!=""){$falsum.= '<div>Criterios no cumplidos: '.$motivos.'</div>'; }
			if($accion=="1"){
				//if($motivos!=""){$falsum.= '<div class="">Criterios no cumplidos: '.$motivos.'</div>'; }
				$falsum.= '<div class="enlace"><a onclick="losMotivos(\''.$idF.'\',\''.$idS.'\',0)" href="#">Motivos del Rechazo</a><br></div>';
				$falsum.= '<hr>'; 
			}
			$falsum.= '</div>';
			
			
			$res->MoveNext();		
			
		} // while
	}//($canRechazo>0)
	echo utf8_encode($canRechazo."@@".$falsum."@@".$canSubidos."@@".$motivos);

}
?>