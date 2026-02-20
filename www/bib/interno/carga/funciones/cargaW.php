<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('registrosW.php');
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


if($funcion=="abmT"){
	// idT,idO,autor,titulo,tema,pagina,accion
	//$ip = $_COOKIE['Bib']['ip'];
	if($ip === ""){echo "Ip invállida"; exit; }
	else{$ip =  $_COOKIE['Bib']['ip']; }
	
	$salida = "";
	
	$alta = date('YmdHis');
	
	if($accion=="altaT"){
		$sql = "INSERT INTO uni_webT(id_online,autor,titulo,tema,pagina,alta,ip) ";
		$sql.= "VALUES('$idO', '$autor', '$titulo', '$tema', '$pagina','$alta', '$ip') "; //echo $sql; //exit;
		
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afeA = $db->Affected_Rows(); //echo $afe;		
		$salida = $afeA;
	} // $accion=="altaT"
	
	echo utf8_encode($salida);
}




if($funcion=="buscaW"){	
	
	// Recibe idO,autor,titulo,editorial,aaaa,mm,revista,idR,accion
	
	$salida = '';
	
	if($accion == "actualUT" ){
		$sql = "SELECT wu.id_online, wu.autor, wu.titulo, wu.editorial, wu.aaaa, wu.mm, 
				wu.tomo, wu.revista, wu.tema, wu.observaciones, wu.isbn, wu.idR, wu.web 
				FROM uni_webU AS wu
				WHERE wu.id_online LIKE '".$idO."' ";
	} // $accion == "actualUT"
	
	
	
	if($accion == "neoT" ){
		$sql = "SELECT wu.id_online, wu.autor, wu.titulo, wu.editorial, wu.aaaa, wu.mm, 
				wu.tomo, wu.revista, wu.tema, wu.observaciones, wu.isbn, wu.idR, wu.web 
				FROM uni_webU AS wu
				WHERE wu.id_online LIKE '".$idO.'" ';
	} // $accion == "verU"
	
	
	if($accion == "alta"){
		// Verificar que no esté previamente cargada		
		$sql = "SELECT wu.id_online, wu.autor, wu.titulo, wu.editorial, wu.aaaa, wu.mm, 
				wu.tomo, wu.revista, wu.tema, wu.observaciones, wu.isbn, wu.idR, wu.web 
				FROM uni_webU AS wu
				WHERE wu.idR LIKE '".$idR."' 
				AND wu.aaaa = '".$aaaa."' 
				AND wu.mm = '".$mm."' ";	
	} // $accion == "alta"
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); 
	
	//echo "<br>".$sql."<br>";
	//echo $can."<br>"; //exit;
	
	
	if($accion == "alta"){
		if($can === 0){
			$salida = '<div class="linea recuadro">REVISTA INEXISTENTE</div>';
		}
		
		if($can === 1){
			//$salida = '<div class="linea recuadro">LA REVISTA YA EXISTE</div>';
			$id_online = "";
			if(isset($res->fields['id_online'])){$id_online = $res->fields['id_online']; } 
			$salida.= sonRegistros($db,$res,$can,"verU");
			$sql2 = "SELECT * FROM uni_webT AS wt 
					 WHERE wt.id_online LIKE '".$id_online."'  
					 ORDER BY wt.pagina ASC";
		    $res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg()); 
			$can2 = $res2->RecordCount();  
			if($can2 > 0){$salida.= sonRegistros($db,$res2,$can2,"verT"); }		
		} // $can === 1
				
	} // $accion == "alta"
	
	if($accion == "neoT"){
		$salida = sonRegistros($db,$res,$can,$accion);
	} // $accion == "neoT"
	
	if($accion == "actualUT" ){
		$salida.= sonRegistros($db,$res,$can,"verU");
		$sql2 = "SELECT * FROM uni_webT AS wt 
				 WHERE wt.id_online LIKE '".$idO."'  
				 ORDER BY wt.pagina ASC";
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg()); 
		$can2 = $res2->RecordCount();  
		if($can2 > 0){$salida.= sonRegistros($db,$res2,$can2,"verT"); }		
	}
	
	
	echo utf8_encode($salida);

}

    

