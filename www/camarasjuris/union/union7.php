<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?><!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>UNI&Oacute;N 7</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<?PHP
$sql =  "SELECT * FROM cam_fallos WHERE cam_fallos.tribunal LIKE '1CC3'";
//$sql.= "AND cam_fallos.numero LIKE '13587'";
$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); 
//echo '<br>Fallos Encontrados: '.$can.'<hr>'; //exit;
$cc=0; $m=0; $ccfallosInsert=0; $camfallosUpdate=0; $ccsumInsert=0; $camsumUpdate=0;
if($can>0){	
	while(!$res->EOF){
		$id_fallo = $res->fields['id_fallo']; //echo $id_fallo;
		$fecha = $res->fields['fecha'];	$fecha2=date('Ymd', strtotime($fecha));
		$numero = $res->fields['numero'];	
		$caratula = $res->fields['caratula'];	
		$juez = $res->fields['juez'];	
		$www = $res->fields['www'];	
		if($www!=""){$existe="w"; }else{$existe=""; }		
		$ubicacion = $res->fields['ubicacion'];		
		$alta = $res->fields['alta'];		
		$ip = $res->fields['ip'];	//echo $ip; exit;
		$tribunal = $res->fields['tribunal']; //1CC3
			//transformar $tribunal para pasar a cc_fallos	
			switch($tribunal){
				case "1CC1": $instancia = "CC1"; break;
				case "1CC2": $instancia = "CC2"; break;
				case "1CC3": $instancia = "CC3"; break;
				case "1CC4": $instancia = "CC4"; break;
				case "1CC5": $instancia = "CC5"; break;
				case "1CM1": $instancia = "CM1"; break;		
			}
		
		$sql2 = "SELECT fallo FROM cc_fallos WHERE fecha = '".$fecha2."' ";
		$sql2.= "AND expediente LIKE '".$numero."' ";
		//$sql2.= "AND ip LIKE '".$ip."' ";
		$res2 = $db->Execute($sql2) or die("Error in $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit;
		if($can2==1){$cc++; 
			$fallo = $res2->fields['fallo'];	
			$sql3 = "UPDATE cam_fallos SET falloencc = '$fallo' ";
			$sql3.= "WHERE id_fallo LIKE '".$id_fallo."' "; //echo "sql3: ".$sql3; exit;
			$res3 = $db->Execute($sql3) or die("Error in $sql3. " . $db->ErrorMsg());
			$afe = $db->Affected_Rows(); //echo $afe; exit;
			if($afe==1){$m++; }
		}//($can2==1)
		if($can2==0){
			$que = "SELECT * FROM cc_fallos ";
			$que.= "WHERE id = (SELECT MAX(id) FROM cc_fallos)"; //echo "que: ".$que; exit;
			$resq = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
			$fallo = $resq->fields['fallo'];	
			if($fallo>0){$f++; }
		
			$sql3 = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, existefallo, ip) ";
			$sql3.= "VALUES('$fallo', '$fecha2', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$existe', '$ip')";	
			$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
			$afe3 = $db->Affected_Rows();
			if($afe3==1){
				$ccfallosInsert++;
				//Modificar cam_fallos
				$sql3 = "UPDATE cam_fallos SET falloencc = '$f' ";
				$sql3.= "WHERE id_fallo LIKE '".$id_fallo."' ";
				$res3 = $db->Execute($sql3) or die("Error in $sql3. " . $db->ErrorMsg()); 
				$afe33 = $db->Affected_Rows();
				if($afe33==1){$camfallosUpdate++; }
			}//($afe3==1);
		}//($can2==0)
		//Buscar y grabar sumarios
		$sql4 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' "; 
		//echo "sql4".$sql4;  exit;
		$res4 = $db->Execute($sql4) or die("Error in query: $sql4. " . $db->ErrorMsg());
		$can4 = $res4->RecordCount(); //echo "can4: ".$can4; exit;
		if($can4>0){
			while(!$res4->EOF){						
				$id_sumario = $res4->fields['id_sumario'];	//echo $id_sumario."<br>"; //exit;			
				$materia = $res4->fields['materia'];	
				$voces = $res4->fields['voces'];	
				$sumario = $res4->fields['sumario'];	
				$alta = $res4->fields['alta'];	
				$ip = $res4->fields['ip'];
				$id_fallo = $res4->fields['id_fallo'];
				//comprobar que el sumario no esté en cc_sumarios
				$sql55 = "SELECT * FROM cc_sumarios WHERE voces LIKE '".$voces."' ";
				$sql55.= "AND materia LIKE '".$materia."' ";
				$sql55.= "AND texto LIKE '".$sumario."' ";
				$sql55.= "AND alta = '".$alta."' ";
				$sql55.= "AND ip LIKE '".$ip."' "; //echo $sql55; exit;
				$res55 = $db->Execute($sql55) or die("Error en $sql55. " . $db->ErrorMsg());
				$can55 = $res55->RecordCount(); //echo $can55; exit;
				if($can55>1){
					while(!$res55->EOF){		
						$ss = $res55->fields['sumario'];	
						$summ = $res55->fields['texto'];	
						echo "Duplicado: ".$ss." - ".$summ."<br>";
						$res55->MoveNext();
					}
				}
				if($can55==0){
					$sql5 = "INSERT INTO cc_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
					$sql5.= "VALUES ('$voces', '$materia', '$sumario', '$fallo', '$ip', '$alta', '1')";	
					//echo "sql5: ".$sql5; exit;
					$res5 = $db->Execute($sql5) or die("Error in: $sql5. " . $db->ErrorMsg());
					$afe5 = $db->Affected_Rows(); 
					if($afe5==1){$ccsumInsert++; }
					$sql6 = "SELECT sumario FROM cc_sumarios ";
					$sql6.= "WHERE sumario = (SELECT MAX(sumario) FROM cc_sumarios)";
					$res6 = $db->Execute($sql6) or die("Error en $sql6. " . $db->ErrorMsg());
					$can6 = $res6->RecordCount();
					if($can6>0){
						$s = $res6->fields['sumario'];	
						$sql7 = "UPDATE cam_sumarios SET sumencc = '$s' ";
						$sql7.= "WHERE id_sumario LIKE '".$id_sumario."' ";
						$res7 = $db->Execute($sql7) or die("Error in $sql7. " . $db->ErrorMsg()); 	
						$afe7 = $db->Affected_Rows(); 
						if($afe7==1){$camsumUpdate++; }
					}//($can6>0)
				}//($can55==0)
				
				
				
				
				$res4->MoveNext();
			}//while(!$res4->EOF)
		}//($can4>0)





		
		
		
		$res->MoveNext();
	}//while(!$res->EOF)
}//($can>0)

echo "<br>Fallos Procesados: ".$can;
echo "<br>Fallos Insertados en cc_fallos: ".$ccfallosInsert;
echo "<br>Sumarios Insertados en cc_sumarios: ".$ccsumInsert;
echo "<br>Fallos Actualizados en cam_fallos: ".$camfallosUpdate;
echo "<br>Sumarios Actualizados en cam_sumarios: ".$camsumUpdate;
//echo $cc."<br>Modificados: ".$m; exit;
?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

