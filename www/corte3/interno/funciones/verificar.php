<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
//include('formatos.php');
//include('terminos2.php');
//include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
/*
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
*/
?>

<?php 
//PASAR cor_sumarios de la sala 1 a corsumarios1

$s = ""; $query=""; $a=0;
$sql = "SELECT fallo FROM corfallos1 ";
$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); //echo $can; exit;
if($can>0){
	while(!$res->EOF){	
		$fallo = $res->fields['fallo']; 
		$fallo = $fallo + 0;
		$sql2 = "SELECT * FROM cor_sumarios WHERE cor_sumarios.fallo LIKE '".$fallo."' ";
		$sql2.= "ORDER BY cor_sumarios.sumario "; //echo $sql2."<br>"; exit;
		$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2.'<br>'; //exit;
		if($can2 > 0){
			while(!$res2->EOF){	
				$sumario = $res2->fields['sumario']; 
				$materia = $res2->fields['materia']; 
				//$thesauro = $res2->fields['thesauro']; 
				$voces = $res2->fields['voces']; 
				$texto = $res2->fields['texto']; 
				$texto = str_replace("'",'"',$texto); 
				//if($sumario ==18){echo $texto; exit; }
				
				$query = "INSERT INTO corsumarios1(sumario, materia, voces, texto, fallo) ";
				$query.= "VALUES('$sumario', '$materia', '$voces', '$texto', '$fallo')"; 	 //echo $query; exit;	
				$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
				$afectados = $db->Affected_Rows(); //echo $afectados; exit;
				if($afectados==1){$a++; }				
				//$s = $sumario.' '.$materia.' '.$thesauro.' '.$voces.'<br>'.$texto.'<hr>';
				//echo 'Fallo: '.$fallo.'<br>'.$s; 
				$res2->MoveNext(); 
			}
		}//($can2 > 0)
		$res->MoveNext();	
	}//while(!$res->EOF)
}//($can>0)
echo $a;
exit;
?>

<?php 
exit;
$a = 0; $a3=0;
$sql = "SELECT * FROM corfallos1 ";
//$sql.= "WHERE id = 912 ";
$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); //echo $can; exit;
if($can>0){
	while(!$res->EOF){	
		$id = $res->fields['id']; 
		$fecha = $res->fields['fecha']; $fecha = date("Ymd",strtotime($fecha)); 
		$expediente = $res->fields['expediente']; 
		$actor = $res->fields['actor']; 
		$actor = addslashes($actor); //echo $actor; exit;
		//if($expediente=="96531"{echo $actor; exit; }
		
		//$actor = str_replace("'",'\'',$actor); 
		$magistrados = $res->fields['magistrados']; 
		$tipo = $res->fields['tipo']; 
		$libro = $res->fields['libro']; 
		$fojas = $res->fields['fojas']; 
		$alta = $res->fields['alta']; 
		
		//Buscar si existe en sc_fallos
		$sql1 = "SELECT * FROM sc_fallos WHERE sc_fallos.expediente LIKE '".$expediente."' ";
		$sql1.= "AND fecha = '".$fecha."' ";
		$res1 = $db->Execute($sql1) or die("Error in: $sql1. " . $db->ErrorMsg());
		$can1 = $res1->RecordCount();
		if($can1==0){//Si existe
			//Buscar fallo mayor en sc_fallos
			$sql2 = "SELECT * FROM sc_fallos ";
			$sql2.= "WHERE id = (SELECT MAX(id) FROM sc_fallos)";
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount();
			$f_antes = $res2->fields['fallo'];	
			$f_antes++;	//echo $f_antes; exit;		
			$sql2 = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, alta) ";
			$sql2.= "VALUES('$f_antes', '$fecha', '$expediente', '$actor', '$magistrados', 'SC1', '1', '1', '$tipo', '$libro', '$fojas', '$alta')"; //echo $sql2.'<br>'; //exit;
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$afecta2 = $db->Affected_Rows(); //echo $afecta2; exit;			
			if($afecta2==1){$a++; 			
				$sql3 = "UPDATE corfallos1 SET falloensc = '$f_antes' WHERE id = '$id' "; //echo $sql3; exit;
				$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
				$afecta3 = $db->Affected_Rows();	
				$a3++;
			}	
		}
		
		if($can1>0){
			$fallo = $res1->fields['fallo']; 
			$sql3 = "UPDATE corfallos1 SET falloensc = '$fallo' WHERE id = '$id' "; //echo $sql3; exit;
			$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
			$afecta3 = $db->Affected_Rows();	
			$a3++;
		}
	$res->MoveNext();	
	}//while(!$res->EOF)
}//($can>0)
echo $a." - ".$a3;
exit;
?>






<?php
$sql = "SELECT expediente, fecha FROM corfallos1 ";
$sql.= "WHERE sala LIKE '1' ";
$sql.= "ORDER BY expediente ";
//$sql.= "WHERE expediente NOT IN (";
//$sql.= "SELECT DISTINCT expediente FROM sc_fallos "; //echo $sql; exit;
$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); //echo $can; exit;
$no = ""; $i=0; $si = ""; $j="";
if($can>0){
	while(!$res->EOF){	
		$ex = $res->fields['expediente'];	//if($accion=="alta2"){echo "entro. id: ".$id; exit; }
		$fe = $res->fields['fecha']; $fe = date("Ymd",strtotime($fe)); 
		$sql2 = "SELECT * FROM sc_fallos WHERE expediente LIKE '".$ex."' ";
		$sql2.= "AND fecha = '".$fe."' "; //echo $sql2; exit;
		$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can; exit;
		if($can2==0){
			$i++;
			$no.= '<br>'.$ex.' - '.$fe.'<br>';
		}
		if($can2>0){
			$j++;
			$si.= '<br>'.$ex.' - '.$fe.'<br>';
		}
		//echo $no; exit;
		$res->MoveNext();
	}//while(!$res->EOF)
	echo $i.'<hr>'.$no.'<hr><hr>'.$j.'<hr>'.$si;
}
$funcion = "nada";
if($funcion=="editarF"){
	$f = "";
	$sql = "SELECT * FROM corte_fallos WHERE id_fallo LIKE '".$id_fallo."' ";	
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can==1){$f = armarFallo($db,$res,$accion); }//($can==1)	
	echo utf8_encode($f);
}

if($funcion=="alta"){
	$ip = getRealIpAddr();
	$esFallo = ""; 
	$sonSumarios = "";
	$f_antes = 0;
	$sala=""; 
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');
	if(isset($libro) AND $libro>0){
		if(isset($tipo)){
			if($tipo=="A"){$libro = "A".$libro; }
			else{$libro = "S".$libro; }		
		}
	}
	$ef = "";
	if($www!=""){$ef="w"; }			
	if($ip!=""){	
		//VERIFICAR LA EXISTENCIA DEL FALLO EN: sc_fallos
		$sql = "SELECT * FROM sc_fallos WHERE fecha = '".$fecha."' ";
		$sql.= "AND expediente LIKE '".$numero."' "; //echo $sql; exit;		
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can==0){//el fallo no existe en sc_fallos
			//Al no existir lo grabamos en sc_fallos
			//Buscar fallo mayor
			$sql2 = "SELECT * FROM sc_fallos ";
			$sql2.= "WHERE id = (SELECT MAX(id) FROM sc_fallos)";
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount();
			$f_antes = $res2->fields['fallo'];	
			$f_antes++;	//echo $f_antes; exit;							
			if($tribunal=="SC1"){$sala=1; }		
			if($tribunal=="SC2"){$sala=2; }		
			$sql3 = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, web, alta, ip, existefallo) ";
			$sql3.= "VALUES('$f_antes', '$fecha', '$numero', '$caratula', '$juez', '$tribunal', '$sala', '1', '$tipo', '$libro', '$fojas', '$www', '$alta', '$ip', '$ef')";	//echo $sql3; exit;
			$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
			$afecta3 = $db->Affected_Rows(); //echo $afecta3; exit;			
		}else{//el fallo existe en sc_fallos desde antes entonces lo modificamos con los datos de los relatores y pisamos el de jurisprudencia		
			$f_antes = $res->fields['fallo'];	
			$sql4 = "UPDATE sc_fallos SET actor = '$caratula', magistrados = '$juez', ";
			$sql4.= "tipo = '$tipo', libro = '$libro', fojas = '$fojas', web = '$www', ";
			$sql4.= "alta = '$alta', ip = '$ip', existefallo = '$ef' "; 
			$sql4.= "WHERE fallo = '$f_antes'"; //echo $sql4; exit;
			$res4 = $db->Execute($sql4) or die("Error en consulta: $sql4. " . $db->ErrorMsg());	
			$afecta4 = $db->Affected_Rows();			
		}//($can==0)
//
//
		//GRABAR EN corte_fallos
		$sql = "INSERT INTO corte_fallos (fecha, numero, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, www, alta, ip, falloensc) ";
		$sql.= "VALUES('$fecha', '$numero', '$caratula', '$juez', '$tribunal', '$sala', '1', '$tipo', '$libro', '$fojas', '$www', '$alta', '$ip', '$f_antes')";	//echo $sql; exit;
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afecta = $db->Affected_Rows();
		if($afecta==1){
			//buscar fallo con id_fallo maximo
			$sql2 = "SELECT * FROM corte_fallos ";
			$sql2.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM corte_fallos)";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());
			$esFallo = armarFallo($db,$res2,"alta");
			$esFallo = $esFallo."@@".$sonSumarios;
		}else{//($afectados==1)
			$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
			$juez = ""; $fojas = ""; $libro = ""; $www = ""; $alta = ""; 	$ip = ""; $fallo = "";		
		}
	}//($ip!="")
	echo utf8_encode($esFallo);
}


if($funcion=="modificar"){
	$esFallo=""; $ef=""; $f_antes=0;
	if(isset($libro) AND $libro>0){
		if(isset($tipo)){
			if($tipo=="A"){$libro = "A".$libro; }
			else{$libro = "S".$libro; }		
		}
	}
	$ip = getRealIpAddr(); //echo $ip; exit;
	if($ip!=""){
		$sala = "";		
		$alta = date('YmdHis');		
		$Fecha = explode('/', $fecha);
		$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
		$fecha = $Y.$M.$D;			
		if(isset($www) AND $www!=""){$ef="w"; } 		
		//Modificar en tabla corte_fallos
		$sql = "UPDATE corte_fallos SET fecha = '$fecha', numero = '$numero', actor = '$caratula', ";
		$sql.= "magistrados = '$juez', tipo = '$tipo', libro = '$libro', fojas = '$fojas', ";
		$sql.= "www = '$www', alta = '$alta', ip = '$ip' "; 
		$sql.= "WHERE id_fallo = '$id_fallo'"; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());	
		$afecta = $db->Affected_Rows();	//echo $afecta; exit;
		//Consultar el fallo para mostrarlo
		$sql = "SELECT * FROM corte_fallos WHERE id_fallo LIKE '".$id_fallo."' ";
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
		if($can>0){$esFallo = armarFallo($db,$res,"alta"); }
		
		//Buscar en sc_fallos		
		$sql = "SELECT * FROM sc_fallos WHERE fallo LIKE '".$falloensc."' ";
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can==1){//Fallo existente en sc_fallos
			$sql2 = "UPDATE sc_fallos SET tipo = '$tipo', expediente = '$numero', ";
			$sql2.= "fecha = '$fecha', actor = '$caratula', magistrados = '$juez', ";
			$sql2.= "libro = '$libro', fojas = '$fojas', web = '$www', ";
			$sql2.= "alta = '$alta', ip = '$ip', existefallo = '$ef' "; 
			$sql2.= "WHERE fallo = '$falloensc'"; //echo $sql4; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$afecta2 = $db->Affected_Rows();			
		}
		if($can==0){//Fallo inexistente en sc_fallos
			//Buscar fallo mayor
			$sql2 = "SELECT * FROM sc_fallos ";
			$sql2.= "WHERE id = (SELECT MAX(id) FROM sc_fallos)";
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount();
			$f_antes = $res2->fields['fallo'];	
			$f_antes++;	//echo $f_antes; exit;							
			if($tribunal=="SC1"){$sala=1; }		
			if($tribunal=="SC2"){$sala=2; }			
			$sql2 = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, web, alta, ip, existefallo) ";
			$sql2.= "VALUES('$f_antes', '$fecha', '$numero', '$caratula', '$juez', '$tribunal', '$sala', '1', '$tipo', '$libro', '$fojas', '$www', '$alta', '$ip', '$ef')";	//echo $sql3; exit;
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$afecta2 = $db->Affected_Rows(); //echo $afecta2; exit;				
			$sql3 = "UPDATE corte_fallos SET falloensc = '$f_antes' WHERE id_fallo = '$id_fallo' ";
			$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
			$afecta3 = $db->Affected_Rows();			
		}			
	}//($ip!="")	
	echo utf8_encode($esFallo."@@");
}

if($funcion=="eliminar"){
	$sc_s=0; $sc_f=0; $corte_s=0; $corte_f=0; 
	$sql = "DELETE FROM sc_sumarios WHERE fallo LIKE ".$falloensc." "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$sc_s = $db->Affected_Rows(); 
	$sql = "DELETE FROM sc_fallos WHERE fallo LIKE ".$falloensc." ";
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$sc_f = $db->Affected_Rows(); 
	$sql = "DELETE FROM corte_sumarios WHERE id_fallo LIKE ".$id_fallo." ";
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$corte_s = $db->Affected_Rows(); 
	$sql = "DELETE FROM corte_fallos WHERE id_fallo LIKE ".$id_fallo." ";
	$res = $db->Execute($sql) or die("ERROR en: $query." . $db->ErrorMsg());
	$corte_f = $db->Affected_Rows(); 
	echo $corte_f."@@".$corte_s."@@".$sc_f."@@".$sc_s; 
}

?>