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
<title>UNI&Oacute;N</title>
</head>

<body bgcolor="#333333">
<div id="contenedor" style="width:790px; margin:20px auto; background-color:#FFFFFF; ">
<div id="contenido" style="margin:10px; text-align:justify; ">
<?PHP
/*$sql = "SELECT * FROM cam_fallos WHERE id_fallo IN(SELECT cam_sumarios.id_fallo ";
$sql.= "FROM cam_sumarios WHERE cam_sumarios.id_fallo IN(SELECT DISTINCT cam_fallos.id_fallo ";
$sql.= "FROM cam_fallos WHERE cam_fallos.falloencc IS NULL) AND cam_sumarios.sumario IS NOT NULL)";
$sql.= "ORDER BY cam_fallos.id_fallo ";
$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); 
echo '<br>Fallos Encontrados: '.$can.'<hr>'; $s="";
if($can>0){
	while(!$res->EOF){		
		$id_fallo = $res->fields['id_fallo'];	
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
		
		$fecha = $res->fields['fecha'];	$fecha2=date('Ymd', strtotime($fecha));
		$numero = $res->fields['numero'];	
		$caratula = $res->fields['caratula'];	
		$juez = $res->fields['juez'];	
		$www = $res->fields['www'];	
		if($www!=""){$existe="w"; }else{$existe=""; }		
		$ubicacion = $res->fields['ubicacion'];		
		$alta = $res->fields['alta'];		
		$ip = $res->fields['ip'];	
		//Buscar numero de fallo
		$que = "SELECT * FROM cc_fallos ";
		$que.= "WHERE id = (SELECT MAX(id) FROM cc_fallos)";
		$resq = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
		$f = $resq->fields['fallo'];	
		if($f>0){$f++; }
		$sql2 = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, existefallo, ip) ";
		$sql2.= "VALUES('$f', '$fecha2', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$existe', '$ip')";	
		//$s.= $sql2."<br>";
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
		$afe2 = $db->Affected_Rows(); //exit;
		if($afe2==1){
			//Modificar cam_fallos
			$sql3 = "UPDATE cam_fallos SET falloencc = '$f' ";
			$sql3.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$res3 = $db->Execute($sql3) or die("Error in $sql3. " . $db->ErrorMsg()); 
//			echo "falloencc= ".$f."<br>id_fallo= ".$id_fallo; exit;
			//Buscar y grabar sumarios
			$sql4 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' "; //echo "sql4".$sql4; exit;
			$res4 = $db->Execute($sql4) or die("Error in query: $sql4. " . $db->ErrorMsg());
			$can4 = $res4->RecordCount();// echo "can4: ".$can4; exit;
			if($can4>0){
				while(!$res4->EOF){
					$id_sumario = $res4->fields['id_sumario'];	echo $id_sumario."<br>"; //exit;			
					$materia = $res4->fields['materia'];	
					$voces = $res4->fields['voces'];	
					$sumario = $res4->fields['sumario'];	
					$alta = $res4->fields['alta'];	
					$ip = $res4->fields['ip'];
					$id_fallo = $res4->fields['id_fallo'];
					$sql5 = "INSERT INTO cc_sumarios (voces, materia, texto, fallo, ip, alta, origen) ";
					$sql5.= "VALUES ('$voces', '$materia', '$sumario', '$f', '$ip', '$alta', '1')";	
					$res5 = $db->Execute($sql5) or die("Error in: $sql5. " . $db->ErrorMsg());
					$afe5 = $db->Affected_Rows(); 
					if($afe5==1){echo $id_sumario."<br>";
						$sql6 = "SELECT sumario FROM cc_sumarios ";
						$sql6.= "WHERE sumario = (SELECT MAX(sumario) FROM cc_sumarios)";
						$res6 = $db->Execute($sql6) or die("Error en $sql6. " . $db->ErrorMsg());
						$can6 = $res6->RecordCount();
						if($can6==1){
							$s = $res6->fields['sumario'];	
							$sql7 = "UPDATE cam_sumarios SET sumencc = '$s' ";
							$sql7.= "WHERE id_sumario LIKE '".$id_sumario."' ";
							$res7 = $db->Execute($sql7) or die("Error in $sql7. " . $db->ErrorMsg()); 
							//echo $sql7;
							//exit;
						}//($can6==1)
					}//($afe5==1)
					$res4->MoveNext();
				}//while
												
			}//($can4>0
		}else{//($afe2==1)
		}//($afe2==1)
		
		$res->MoveNext();
	}//while
}//($can>0)
//echo $s;
exit;




?>
<?php
exit;
/*if($can>0){	
	while(!$res->EOF){
		$fallo.= '<div style="padding:5px 10px; border:1px solid #CCCCCCC; ">';	
		$id_fallo = $res->fields['id_fallo'];	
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
		
		$fecha = $res->fields['fecha'];	$fecha2=date('Ymd', strtotime($fecha));
		$numero = $res->fields['numero'];	
		$caratula = $res->fields['caratula'];	
		$juez = $res->fields['juez'];	
		$www = $res->fields['www'];	
		if($www!=""){$existe="w"; }else{$existe=""; }		
		$ubicacion = $res->fields['ubicacion'];		
		$alta = $res->fields['alta'];		
		$ip = $res->fields['ip'];	
		
		//FALLOS QUE NO TIENEN SUMARIOS
		$sql4 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
		$res4 = $db->Execute($sql4) or die("Error in: $sql4. " . $db->ErrorMsg());
		$can4 = $res4->RecordCount(); //echo $can4."<br>"; //exit;		
		if($can4==0){
			/*$cantFsinS++;
			$fallossinsum.= '<div style="padding:5px 10px; border:1px solid #000000; border-top:0px; ">';	
			$fallossinsum.= 'id_fallo: '.$id_fallo.' - tribunal: '.$tribunal.' - fecha: '.$fecha.'<br>';
			$fallossinsum.= 'numero: '.$numero.' - caratula: '.$caratula.'<br>';
			$fallossinsum.= 'juez: '.$juez.'<br>'; $fallossinsum.= 'www: '.$www.'<br>';
			$fallossinsum.= 'ubicacion: '.$ubicacion.' - alta: '.$alta.' - ip: '.$ip;
			//$fallossinsum.= '<hr>'; 
			//ELIMINARLOS DE cam_fallos
			//$query = "DELETE FROM cam_fallos WHERE id_fallo = ".$id_fallo." ";
			//$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			//$afectaF = $db->Affected_Rows(); //(filas afectadas) 	
			if($afectaF==1){$fallossinsum.= '<p style="font-weight:bold; color:#99FF00; padding:1px; background-color:#666666; ">ELIMINADO</p>';}
			$fallossinsum.= '</div>';		
			*/
/*		}else{//($can4==0)
			$cantFconS++; $f=0;
			//Buscar si ya esta en la tabla cc_fallos
			$sql3 = "SELECT expediente, fallo FROM cc_fallos WHERE expediente LIKE '".$numero."' ";
			$sql3.= "AND fecha='".$fecha2."' ";
			$res3 = $db->Execute($sql3) or die("Error in: $sql3. " . $db->ErrorMsg());
			$can3 = $res3->RecordCount(); //echo $can2; exit;	
			$f = $res3->fields['fallo'];	
			if($f>0){$f++; }
			$query = "";				
		//FALLO SI ESTÁ
			if($can3>0){
				$fallo.= '<p style="font-weight:bold; color:#99FF00; padding:1px; background-color:#666666; ">EL FALLO YA EXISTE</p>';
				$falloSiExiste++;										
				$fallo.= 'id_fallo: '.$id_fallo.' - tribunal: '.$tribunal.' - fecha: '.$fecha.'<br>';
				$fallo.= 'numero: '.$numero.' - caratula: '.$caratula.'<br>';
				$fallo.= 'juez: '.$juez.'<br>';
				$fallo.= 'www: '.$www.'<br>';
				$fallo.= 'ubicacion: '.$ubicacion.' - alta: '.$alta.' - ip: '.$ip;
				$fallo.= $query;
				$fallo.= '</div>';				
				//BUSCAR SUMARIOS		
				$sql2 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
				$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
				$can2 = $res2->RecordCount(); //echo $can2; exit;	
				$sumarios = '<ul>';
				if($can2>0){
					$sumarios .= '<li>Sumarios: '.$can2.'</li>';
					while(!$res2->EOF){	
						$id_sumario = $res2->fields['id_sumario'];	
						$voces = $res2->fields['voces'];	
						$sumario = $res2->fields['sumario'];	
						$mantiene = $res2->fields['mantiene'];	
						$modifica = $res2->fields['modifica'];	 
						$alta = $res2->fields['alta'];	
						$ip = $res2->fields['ip'];	
						$sumarios.= '<li><p>id_sumario: '.$id_sumario.' - ip: '.$ip.' - alta: '.$alta.'<br>';
						$sumarios.= 'voces: '.$voces.'<br>sumario: '.$sumario.'<br>';
						$sumarios.= '<span style="color:red; ">GRABAR SUMARIO CON LEYENDA QUE FUE HECHO EN ORIGEN</span>';
					
						//GRABAR SUMARIOS CON LEYENDA QUE FUERON HECHOS POR LA MISMA CAMARA
						$que = "INSERT INTO cc_sumarios (materia, thesauro, texto, fallo, mantiene, modifica, ip, alta) ";
						$que.= "VALUES('DERECHO CIVIL', '$voces', '$sumario', '$f', '$mantiene', '$modifica', '$ip', '$alta')";	
						$sumarios.= $que;
						$sumarios.= '</p></li>';
			//			$result = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
			//			$afectados = $db->Affected_Rows();
		//				if($afectados==1){}
					
					
					
					$res2->MoveNext();
				}//while(!$res2->EOF)
			}else{//if($can2>0)
				$sumarios.= '<li style="background-color:#F9F9F9; "><p style="font-weight:bold; color:#330066">EL FALLO NO TIENE SUMARIOS</p</li>';			
				$sumarios.='<li style="background-color:#66FFFF;"><p>NO GRABAR NADA, NI FALLO, NI SUMARIO</p></li>'; 
			}//if($can2>0)
			$sumarios.= '</ul>';	
				//}	
				
			 }//($cant3>0)				 	
		//FALLO NO ESTÁ
			/*if($can3==0){
				$fallo.= '<p style="font-weight:bold; color:#666666; padding:1px; background-color:#99FF00; ">EL FALLO NO EXISTE: GRABAR</p>'; 
				$falloNoExiste++;		
				//Buscar numero de fallo
				$que = "SELECT * FROM cc_fallos ";
				$que.= "WHERE id = (SELECT MAX(id) FROM cc_fallos)";
				$resu = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
				$f = $resu->fields['fallo'];	
				if($f>0){$f++; }
				$query = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, alta, web, existefallo, ip) ";
				$query.= "VALUES('$f', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '1', '$ubicacion', '$alta', '$www', '$existe', '$ip')";	
				$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
				$afectados = $db->Affected_Rows();
				
			
			
				$query = '<p style="font-weight:bold; color:#666666; padding:1px; background-color:#99FF00; ">'.$query.'</p>';
			
		
			}//($can3==0)
			
			
			
			
			$sumarios .= '<li>Sumarios: '.$can2.'</li>';
			
			if($can2>0){				
				while(!$res2->EOF){	
					$id_sumario = $res2->fields['id_sumario'];	
					$voces = $res2->fields['voces'];	
					$sumario = $res2->fields['sumario'];	
					$alta = $res2->fields['alta'];	
					$ip = $res2->fields['ip'];	
					$sumarios.= '<li><p>id_sumario: '.$id_sumario.' - ip: '.$ip.' - alta: '.$alta.'<br>';
					$sumarios.= 'voces: '.$voces.'<br>sumario: '.$sumario.'<br>';
					$sumarios.= '<span style="color:red; ">GRABAR SUMARIO CON LEYENDA QUE FUE HECHO EN ORIGEN</span>';
					
					//GRABAR SUMARIOS CON LEYENDA QUE FUERON HECHOS POR LA MISMA CAMARA
					$que = "INSERT INTO cc_sumarios (thesauro, texto, fallo, ip) ";
					$que.= "VALUES('$voces', '$sumario', '$f', '$ip')";	
					$sumrios.= $que;
					$sumarios.= '</p></li>';
//				$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
//				$afectados = $db->Affected_Rows();
//				if($afectados==1){}
					
					
					
					$res2->MoveNext();
				}//while(!$res2->EOF)
			}else{//if($can2>0)
				$sumarios.= '<li style="background-color:#F9F9F9; "><p style="font-weight:bold; color:#330066">EL FALLO NO TIENE SUMARIOS</p</li>';			
				$sumarios.='<li style="background-color:#66FFFF;"><p>NO GRABAR NADA, NI FALLO, NI SUMARIO</p></li>'; 
			}//if($can2>0)
			$sumarios.= '</ul>';	*/
/*		}//($can4==0)
				
/*		//Buscar si ya esta en la tabla cc_fallos
		$sql3 = "SELECT expediente FROM cc_fallos WHERE expediente LIKE '".$numero."' ";
		$res3 = $db->Execute($sql3) or die("Error in: $sql3. " . $db->ErrorMsg());
		$can3 = $res3->RecordCount(); //echo $can2; exit;		
		if($can3>0){$fallo.= '<p style="font-weight:bold; color:#99FF00; padding:1px; background-color:#666666; ">EL FALLO YA EXISTE</p>'; }//($cant3>0)
		
		$fallo.= 'id_fallo: '.$id_fallo.' - tribunal: '.$tribunal.' - fecha: '.$fecha.'<br>';
		$fallo.= 'numero: '.$numero.' - caratula: '.$caratula.'<br>';
		$fallo.= 'juez: '.$juez.'<br>';
		$fallo.= 'www: '.$www.'<br>';
		$fallo.= 'ubicacion: '.$ubicacion.' - alta: '.$alta.' - ip: '.$ip;
		$fallo.= '</div>';
		
		//BUSCAR SUMARIOS		
		$sql2 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
		$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit;	
		$sumarios = '<ul>';
		if($can2>0){
			if($can3==0){$sumarios.='<li style="background-color:red;" ><p style="color:#ffffff; ">GRABAR FALLO</p></li>';}
		}	
		
		$sumarios .= '<li>Sumarios: '.$can2.'</li>';
		
		if($can2>0){
			
			while(!$res2->EOF){	
				$id_sumario = $res2->fields['id_sumario'];	
				$voces = $res2->fields['voces'];	
				$sumario = $res2->fields['sumario'];	
				$alta = $res2->fields['alta'];	
				$ip = $res2->fields['ip'];	
				$sumarios.= '<li><p>id_sumario: '.$id_sumario.' - ip: '.$ip.' - alta: '.$alta.'<br>';
				$sumarios.= 'voces: '.$voces.'<br>sumario: '.$sumario.'<br>';
				$sumarios.= '<span style="color:red; ">GRABAR SUMARIO CON LEYENDA QUE FUE HECHO EN ORIGEN</span>';
				$sumarios.= '</p></li>';
				//GRABAR SUMARIOS CON LEYENDA QUE FUERON HECHOS POR LA MISMA CAMARA
				
				$res2->MoveNext();
			}//while(!$res2->EOF)
		}else{//if($can2>0)
			$sumarios.= '<li style="background-color:#F9F9F9; "><p style="font-weight:bold; color:#330066">EL FALLO NO TIENE SUMARIOS</p</li>';			
			$sumarios.='<li style="background-color:#66FFFF;"><p>NO GRABAR NADA, NI FALLO, NI SUMARIO</p></li>'; 
		}//if($can2>0)
		$sumarios.= '</ul>';		*/
/*		$res->MoveNext();
		$fallo.= $sumarios;
		$fallo.='<hr>';
	}//while	
}//($can>0)

echo $canF;
echo 'FALLOS A GRABAR: '.$falloNoExiste.'<br>';	
echo 'FALLOS YA GRABADOS: '.$falloSiExiste.'<br>';	
//echo '<br>Fallos Sin Sumarios: '.$cantFsinS.'<hr>';
//echo $fallossinsum;
//echo '<br>Fallos Con Sumarios: '.$cantFconS;

echo $fallo;
*/
exit;

?>
<!---->
</div><!--contenido-->
</div><!--contenedor--><br>
<p style="color:#660033; "></p>
<p style="font-weight:bold; color:#330066; padding:5px; background-color:#66FFFF">ddd</p>
</body>
</html>

