<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//include("formato.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
//	echo $clave." = ".$valor."\n";
}//exit;
?>
<?php 
//***************************************************************************************************
// Biblioteca Martín Zapata
// BUSCAR en tabla unidades, campo: tema_referencia que el texto esté en mayúsculas
//***************************************************************************************************



if($funcion=="sonMayusculas"){
	$sale = "";
	$mayusculas = 0;
	$texto = "ARGENTINA, PRIMERO. LA CIUDAD DE MENDOZA, ¡CORDOBA! Y  ROSARIO TOMOS I Y X";
	//echo $texto; exit;
	$sale =  tipoFrase($texto);
	echo $sale; exit;
	
/*	
	$sql = "SELECT u.mfn, u.inventario, u.autor, u.titulo, u.tema_referencia AS tema 
			FROM unidades AS u
			WHERE u.tema_referencia NOT LIKE '' 
			AND u.tema_referencia IS NOT NULL 
			AND u.mfn LIKE '3001' 
			ORDER BY u.mfn ASC 
			LIMIT 1000 ";
			
	
	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	
	$salida.= "<br>". $sql."<br><hr>";
	if($can > 0){
		while(!$res->EOF){
			$mfn = $inv = $aut = $tit = $tem = "";
			$te = "";
			$mfn = $res->fields['mfn'];
			$inv = $res->fields['inventario'];
			$aut = $res->fields['autor'];
			$tit = $res->fields['titulo'];
			$tem = $res->fields['tema'];
			
			if($tem != ""){
				$largo = strlen($tem);
				$returnValue = preg_match_all('/[[:upper:]]/', $tem, $matches);			
				$porcentaje = $returnValue * 100 / $largo;	
				if($porcentaje > 50){
					$mayusculas++; 
					$t = tipoFrase($tem);
					$salida.= '<div><br>mfn: '.$mfn." - inventario: ".$inv.'<br>';
					$salida.= 'Origen: '.$tem.'<br>';
					$salida.= 'Final: '.$t.'<br>';
					
					$sql2 = "UPDATE unidades SET unidades.tema_referencia = '".trim($t)."' WHERE unidades.mfn LIKE '".$mfn."' ";
					$salida.= $sql2."<br>";
					
//					$res2 = $db->Execute($sql2) or die("ERROR en consulta: $sql2." . $db->ErrorMsg());	
//					$afe2 = $db->Affected_Rows();						
//					if($afe2 != 1){$salida.= '<span style="color: red;">SIN ACTUALIZAR</span><br>'; }
//					if($afe2 == 1){$salida.= '<span>ACTUALIZADO</span><br>'; }
				
/					
					$salida.= '<hr></div>'; 
				}
			} // $tem != ""
			
			
			
			$res->MoveNext();							
		} // while(!$res->EOF)	
	} // $can > 0)
	echo "Cantidad Total: ".$can."<br>Mayúsculas: ".$mayusculas.$salida; 
	exit;
	*/
}
	
if($funcion=="crearDiccionario"){
$salida = "";
	$D = array();
	$sql = "SELECT DISTINCT(u.titulo) 
			FROM unidades AS u 
			WHERE u.titulo NOT LIKE '' 
			AND u.titulo IS NOT NULL 
			AND u.pagina LIKE '0' 			
			ORDER BY u.mfn ASC ";
	//		LIMIT 16000 ";
	$salida.= "<br>".$sql."<hr>";
	//echo $salida; exit;
			
	
	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
$t = "";
	if($can > 0){
		while(!$res->EOF){
			$mfn = $tit = "";
			
			//$mfn = $res->fields['mfn'];
			//$inv = $res->fields['inventario'];
			//$aut = $res->fields['autor'];
			$tit = $res->fields['titulo'];
			$tit = trim($tit);
			$t.= " ".$tit;//$tem = $res->fields['tema'];
		//	$tit2 = preg_replace('/[^A-Za-zÁÉÍÓÚáéíóú\s]/', '', $tit);
		//	$salida.= $mfn."<br>".$tit."<br>".$tit2."<hr>"; 
			
			
			
			$res->MoveNext();							
		} // while(!$res->EOF)	
	} // $can > 0
	//print_r($D); exit;
	//echo $t; exit;
	//$t = trim(mb_strtolower($t));
	//echo $t; exit;
	$pos = strripos($t,' ');
	$t = preg_replace('/[^A-Za-zÁÉÍÓÚÜáéíóúüñÑ\s]/', ' ', $t);
	$t = trim($t);
	if($pos !== false){$Aux = explode(" ", $t); 				
	}else{array_push($Aux,$t); }
			
	for($i=0; $i < count($Aux); $i++){
		
		if(in_array($Aux[$i],$D)){
			//echo "<br>".$Aux[$i]."  SI esta"; 
		}else{
			//echo "<br>".$Aux[$i]."  NO esta";
			array_push($D,$Aux[$i]);
		}
		//exit;
	} // for
	
	sort($D, SORT_STRING | SORT_FLAG_CASE);
	$salida = "";
	for($i=0; $i<count($D); $i++){
		$salida.= "<br>".$D[$i];
	}
	echo $salida; exit;
}


//***************************************************************************************************




function tipoFrase($texto){
	//$texto = "PRIMERO. LA CIUDAD DE MENDOZA, ¡CORDOBA! Y  ROSARIO";
	//$smallwordsarray = array('i','ii','iii','iv','v','vi','vii','viii','ix','x','xi','xii','xiii','xiv','xv', 'xvi', 'xvii', 'xviii', 'xxi', 'xxii', 'xxiii', 'xxiv', 'xxv', 'xxvi', 'xxvii', 'xxxi', 'xxxii', 'xxxiii', 'xxxiv', 'xxxv', 'xxxvi', 'xxxvii', 'xli', 'xlii', 'xliii', 'xliv', 'xlv', 'xlvi', 'xlvii','cidh','ccyc','ccycn','gdpr','scj','csjn');
	//$romanos = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV','XV', 'XVI', 'XVII', 'XVIII', 'XXI', 'XXII', 'XXIII', 'XXIV', 'XXV', 'XXVI', 'XXVII', 'XXXI', 'XXXII', 'XXXIII', 'XXXIV', 'XXXV', 'XXXVI', 'XXXVII', 'XLI', 'XLII', 'XLIII', 'XLIV', 'XLV', 'XLVI', 'XLVII');
	echo "<br>Texto<br>".$texto."<br>";
	$texto = mb_strtolower($texto);
	echo "<br>Texto<br>".$texto."<br>";
	//exit;
	$pos = strripos($texto,'-');
	if($pos !== false){$texto = str_replace('-', '.', $texto); }
		
	$pos = strripos($texto,' .');
	if($pos !== false){$texto = str_replace(' .', '.', $texto); }
	
	$pos = strripos($texto,'..');
	if($pos !== false){$texto = str_replace('..', '.', $texto); }
	
	$pos = strripos($texto,'.');
	if($pos !== false){$texto = str_replace('.', '. ', $texto); }
	
	$pos = strripos($texto,'  ');
	if($pos !== false){$texto = str_replace('  ', ' ', $texto); }
	
	$pos = strripos($texto,'.');
	
	$Frases = array();
	$Terminos = array();
	if($pos !== false){//Separar $texto y convertir a $Frases		
		$Frases = explode(".", $texto);			
	}else{$Frases[] = trim($texto); }
	echo "<br>Frases<br>";
	//print_r($Frases);
	//echo "<br>";
	for($i=0; $i < count($Frases); $i++){
		// Separar en $terminos
		//$Terminos = array();
		echo "<br>Frase ".$i." ".$Frases[$i]."<br>"; 
		
		$pos = strripos($Frases[$i],' '); // echo $pos."<br>"; exit;
		if($pos !== false){
			$Terminos = explode(' ',trim($Frases[$i])); 
		
		}
		else{$Terminos[] = trim($Frases[$i]); }
		//echo "<br>Términos<br>"; //exit;
		//print_r($Terminos); exit;
		//exit;
		//echo "<br>Procesados<br>"; //exit;//exit;
		$Terminos = procesarTerminos($Terminos);
		//echo ucfirst(implode(" ",$Terminos));	exit;
		$Frases[$i] = ucfirst(implode(" ",$Terminos));	
		//echo $Frases[$i]; //exit;	
	} // for i
	//print_r($Frases); 
	//exit;
	$texto = implode(". ",$Frases);
	return $texto;
}

function procesarTerminos($T){
	//print_r($T); exit;
	
	//$T = array ("cordoba!");
	$O = array("argentina",
		"ccyco","código procesal penal federal","codigo",
		"cordoba", "corte idh","corte suprema de justicia",
		"ddhh","derecho comparado","derecho de familia","derecho del trabajo","derechos humanos","derecho notarial","derechos reales",
		"derecho registral",
		"general san martin",
		"guayaquil",
		"jose",
		"mendoza",
		"ministerio de justicia","ministerio público",
		"nacion","nna",
		"peru",
		"república", "rosario",
		"san martin",
		"seguridad social");
		
	$R = array("Argentina",
		"CCyCO","Código Procesal Penal Federal","Código",
		"Córdoba","Corte IDH","Corte Suprema de Justicia",
		"DDHH","Derecho Comparado",	"Derecho de Familia","Derecho del Trabajo","Derechos Humanos","Derecho Notarial","Derechos Reales",
		"Derecho Registral",
		"General San Martín",
		"Guayaquil",
		"José",
		"Mendoza",
		"Ministerio de Justicia","Ministerio Público",
		"Nación","NNA",
		"Perú",
		"República", "Rosario",
		"San Martín", 
		"Seguridad Social");
	
	$signos = '/[¿!¡;,:\?#@()"]/'; //no incluye punto
	
	$romanos_mi = array('i','ii','iii','iv','v','vi','vii','viii','ix','x','xi','xii','xiii','xiv','xv', 'xvi', 'xvii', 'xviii', 'xxi', 'xxii', 'xxiii', 'xxiv', 'xxv', 'xxvi', 'xxvii', 'xxxi', 'xxxii', 'xxxiii', 'xxxiv', 'xxxv', 'xxxvi', 'xxxvii', 'xli', 'xlii', 'xliii', 'xliv', 'xlv', 'xlvi', 'xlvii');
	$romanos_ma = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV','XV', 'XVI', 'XVII', 'XVIII', 'XXI', 'XXII', 'XXIII', 'XXIV', 'XXV', 'XXVI', 'XXVII', 'XXXI', 'XXXII', 'XXXIII', 'XXXIV', 'XXXV', 'XXXVI', 'XXXVII', 'XLI', 'XLII', 'XLIII', 'XLIV', 'XLV', 'XLVI', 'XLVII');
	


	for($j = 0; $j < count($T); $j++){	//echo $T[$j]; exit;	
		$T[$j] = str_ireplace($O,$R,trim($T[$j]));	
		if(in_array($T[$j],$romanos_mi)){
			$T[$j] = str_ireplace($romanos_mi,$romanos_ma,$T[$j]);
		}
	} // for $j
	

	//foreach ($T as $key => $t){
//		echo "key: ".$key." - t: ".$t."<br>";
//	}
	  // If this word is the first, or it's not one of our small words, capitalise it
	  // with ucwords().
		/*if(in_array($T, $romanos_mi)){
			$T = str_ireplace($romanos_mi,$romanos_ma,$t);
		}
*/



	return $T;
}




function tipoFrase2($cadena){
	$cadena = "PRIMERO. LA CIUDAD DE MENDOZA, ¡CORDOBA! Y  ROSARIO";
	echo "<br>cadena: ".$cadena."<br>";
	$O = array("argentina",
	"ccyco","código procesal penal federal","codigo",
	"cordoba", "corte idh","corte suprema de justicia",
	"ddhh","derecho comparado","derecho de familia","derecho del trabajo","derechos humanos","derecho notarial","derechos reales",
	"derecho registral",
	"general san martin",
	"guayaquil",
	"jose",
	"ministerio de justicia","ministerio público",
	"nacion","nna",
	"peru",
	"república",
	"san martin",
	"seguridad social");
	
	$R = array("Argentina",
	"CCyCO","Código Procesal Penal Federal","Código",
	"Córdoba","Corte IDH","Corte Suprema de Justicia",
	"DDHH","Derecho Comparado",	"Derecho de Familia","Derecho del Trabajo","Derechos Humanos","Derecho Notarial","Derechos Reales",
	"Derecho Registral",
	"General San Martín",
	"Guayaquil",
	"José",
	"Ministerio de Justicia","Ministerio Público",
	"Nación","NNA",
	"Perú",
	"República",
	"San Martín",
	"Seguridad Social");
	
	$signos = '/[¿!¡;,:\?#@()"]/'; //no incluye punto
	
	$romanos_mi = array('i','ii','iii','iv','v','vi','vii','viii','ix','x','xi','xii','xiii','xiv','xv', 'xvi', 'xvii', 'xviii', 'xxi', 'xxii', 'xxiii', 'xxiv', 'xxv', 'xxvi', 'xxvii', 'xxxi', 'xxxii', 'xxxiii', 'xxxiv', 'xxxv', 'xxxvi', 'xxxvii', 'xli', 'xlii', 'xliii', 'xliv', 'xlv', 'xlvi', 'xlvii');
	$romanos_ma = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII','XIII','XIV','XV', 'XVI', 'XVII', 'XVIII', 'XXI', 'XXII', 'XXIII', 'XXIV', 'XXV', 'XXVI', 'XXVII', 'XXXI', 'XXXII', 'XXXIII', 'XXXIV', 'XXXV', 'XXXVI', 'XXXVII', 'XLI', 'XLII', 'XLIII', 'XLIV', 'XLV', 'XLVI', 'XLVII');
	
	//echo "<br>Origen: ".$cadena."<br>";
		
	$cadena = trim(mb_strtolower($cadena));
	
	$pos = strripos($cadena,'-');
	if($pos !== false){$cadena = str_replace('-', '.', $cadena); }
		
	$pos = strripos($cadena,' .');
	if($pos !== false){$cadena = str_replace(' .', '.', $cadena); }
	
	$pos = strripos($cadena,'..');
	if($pos !== false){$cadena = str_replace('..', '.', $cadena); }
	
	$pos = strripos($cadena,'.');
	if($pos !== false){$cadena = str_replace('.', '. ', $cadena); }
	
	$pos = strripos($cadena,'  ');
	if($pos !== false){$cadena = str_replace('  ', ' ', $cadena); }
	
	//echo "<br>Minúsculas: ".$cadena."<br>";
	
	$pos = strripos($cadena,'.');	
	if($pos !== false){
		//echo "<br>Existe uno o más frases. Armar vector Frases<br>";
		$Frases = explode(".",$cadena);
	}else{
		//echo "<br>NO Existen puntos. Todo es una frase. Insertar en vector Frases<br>";
		$Frases[] = $cadena; 
	}
	
	//echo "<br>Frases <br>"; 
	for($i=0; $i< count($Frases); $i++){
		//echo "<br>Frases[".$i."] = ".trim($Frases[$i])."<br>";
		
		$pos = strripos($Frases[$i],' '); 
		if($pos !== false){
			$Palabras =  explode(' ',trim($Frases[$i]));	
			for($j=0; $j < count($Palabras); $j++){
				echo "<br>Palabras[".$j."] = ".$Palabras[$j]."<br>";
				$canS = preg_match_all($signos, $Palabras[$j], $matches);
				if($canS){
					echo "HAY signos: ".$canS."<br>";
					//print_r($matches);
					//echo "<br>";
					$palabra = $Palabras[$j];
					echo "palabra: ".$palabra."<br>";
					//for($m=0; $m<count($matches); $m++){
						$Sig = $matches[0];
						//echo "<br>";
						//print_r($Sig);
						//echo "<br>";
						//$po = 0;
						for($s=0; $s<count($Sig); $s++){
							$sig = $Sig[$s];
							$po = strripos($Palabras[$j],$sig);
							if($po==""){$po=0; }
							$S[$s] = $sig."_".$po;
							echo "s: ".$s." - signo: ".$Sig[$s]." - pos: ".$po."<br>";
							
							$palabra = str_ireplace($Sig[$s],"",$palabra);
							$palabra = trim($palabra);
						}
						//print_r($S);
						//$palabra = preg_replace($signos,"",$palabra);
						
						$pp = strripos($palabra,$Palabras[$j]);
						if($pp==""){$pp=0; }
						echo "palabra: ".$palabra."<br> pos: ".$pp."<br>".$Palabras[$j]; exit;
						//$S[$s] = $palabra."_".$po;
					//}
					
					
				}else{
				}
				
//				$claves = preg_split($signos, $palabra);
//print_r($claves);
			/*	$s = stripos($palabra,$signos);
				echo $s."<br>";
				
				$cansignos = preg_match_all($signos, $palabra, $matches);		
				echo "<br>cansignos: ".$cansignos."<br>"; //exit;
				print_r($matches);
				*/
				
				
				//echo "Verificar Número Romanos<br>";
				//if(in_array($Palabras[$j],$romanos_mi)){
				if(in_array($palabra,$romanos_mi)){
					$palabra = str_ireplace($romanos_mi,$romanos_ma,$palabra);
					echo "Transformado: ".$palabra."<br>";	
					//echo "Es un número Romano<br>";						
					//$Palabras[$j] = str_ireplace($romanos_mi,$romanos_ma,$Palabras[$j]);
					//echo "Transformado: ".$Palabras[$j]."<br>";							
				}else{
					//echo "NO es un numero Romano<br>"; 
				}
				
				//echo "Verificar otras Palabras<br>";
				//if(in_array($Palabras[$j],$O)){
				if(in_array($palabra,$O)){	
					$palabra = str_ireplace($O,$R,$palabra);
					//echo "Es una palabra a Reemplazar<br>";
					//$Palabras[$j] = str_ireplace($O,$R,$Palabras[$j]);
					//echo "Transformado: ".$Palabras[$j]."<br>";					
				}else{//echo "NO es una Palabra a Reemplazar<br>"; 
				}
				
				if(count($S) > 0){
					for($ss=0; $ss < count($S); $ss){
						$valor = $S[$ss];
						$Aux = explode("_",$valor);
						$A[$Aux[1]] = $Aux[0];			
						
					}	//;
				}// count($S) > 0
				
				//$A[$pp] = $palabra;
//				print_r($A); exit;
				//$Palabras[$j] = implode(" ",$A);
				//echo "<br>Final: ".$Palabras[$j]."<br>";
				
			} // for $j  
			$Frases[$i] = ucfirst(implode(" ",$Palabras));
		}else{
			//echo "<br>No existen espacios en la frase: <b>".$Frases[$i]."</b> entonces es una sola Palabra<br>";
			//echo "Verificar Número Romanos<br>";
			if(in_array($Frases[$i],$romanos_mi)){
				//echo "Es un número Romano<br>";						
				$Frases[$i] = str_ireplace($romanos_mi,$romanos_ma,$Frases[$i]);
				//echo "Transformado: ".$Frases[$i]."<br>";			
			}else{//echo "NO es un numero Romano<br>"; 
			}
		
			//echo "Verificar otras Palabras<br>";
			if(in_array($Frases[$i],$O)){
				//echo "Es una palabra a Reemplazar<br>";
				$Frases[$i] = str_ireplace($O,$R,$Frases[$i]);
				//echo "Transformado: ".$Frases[$i]."<br>";					
			}else{
				//echo "NO es una Palabra a Reemplazar<br>"; 
				}	
			$Frases[$i] = ucfirst($Frases[$i]);	
			
			/*
			$Palabras[] = trim($Frases[$i]);//array_push($Palabras,$Frases[$i]); //exit;
			echo "<br>Palabras<br>";
			print_r($Palabras);
			echo "<br>";		//exit;*/
		}
		
		
	} // for $i
	
	$cadena = implode(". ", $Frases);
	
	
	
	
	
	
	
	
	
	
	
	/*
	if($pos !== false){
		$Aux = array();
		$Frases = explode(".",$cadena); echo "<br>Frases:<br>"; print_r($Frases); echo "<br>"; //exit;
		for($i=0; $i < count($Frases); $i++){//echo "<br>i: ".$i."<br>"; //exit;
			echo "<br>Frase[".$i."]<br>".$Frases[$i]."<br>"; //exit;
			
			$pos2 = strripos($Frases[$i],' '); echo "<br>Espacio/s en Frase[".$i."] en pos2: ".$pos2."<br>"; //exit;
			if($pos2 !== false){
				echo "<br>Frase[".$i."]<br>".$Frases[$i]."<br>";
				$Palabras = explode(' ',$Frases[$i]); echo "<br>Palabras:<br>".print_r($Palabras)."<br>"; exit;
				for($j=0; $j < count($Palabras); $j++){
					if(in_array($Palabras[$j],$romanos_mi)){					
						
						$Palabras[$j] = str_ireplace($romanos_mi,$romanos_ma,$Palabras[$j]);
					}						
					$Aux[$j] = $Palabras[$j];		
				} // for $j
				$F = implode(" ",$Aux);
			}else{
				$F = $Frases[$i];
			} 
			$final.= ucfirst($F);
			echo "<br>final: <br>".$final."<br>"; //exit;
		} // for $i
		
		
		
		
	}else{
		//No hay puntos en la casdena
		$final = ucfirst($cadena);
		//$final.= $cadena." ";
	}
	
	echo "final: ".$final."<hr>";
*/	return $cadena; exit;
	
	
	
/*	
	$pos = strripos($cadena,'.');
	if($pos !== false){
		$Aux = array();
		$neo = $c = "";	
		$C = explode(".", $cadena);	
		
		for($i=0; $i<count($C); $i++){	
			$P = array(); $p= "";
			$pos2 = strripos($C[$i], " ");
			if($pos2 !== false){
				$P = explode(" ",$C[$i]); //palabras				
				if(in_array($P,$romanos_mi)){
					$P = array_replace($P,$romanos_ma);
				}
				//if(in_array($P,$O)){$P = array_replace($P,$R); }
				$p = implode(". ",$P);
				$Aux[$i] = $p;
			//	print_r($P); exit;
				
			/*	for($j=0; $j < count($P); $j++){
					$palabra = $P[$j];
					$palabra = str_ireplace($O,$R,$palabra);
					$palabra = str_ireplace($romanos_mi,$romanos_ma,$palabra);
					if($j==0){$palabra = ucfirst($palabra); }
					
					$Aux[$j] = $palabra; 
				} // for j*/
			//}else{$Aux[0] = ucfirst($C[$i]); }
		
				
			//$c = ucfirst(trim($C[$i]));
//			$c = str_ireplace($O,$R,$c); //echo $c; exit;
//			$c = str_ireplace($romanos_mi,$romanos_ma,$c); //echo $c; exit;
			//return $c; exit;
//			$Aux[$i] = $c;
			 			
			
/*		} // for
		$cadena = implode(". ",$Aux);
	}else{
		$cadena = ucfirst($cadena);
	}// $pos !== false
	
	return $cadena;
*/	
	
	
	
	
/*	$pos = strripos($cadena,'.');	
	if($pos !== false){
		$C = explode(".", $cadena);	
		$Aux = array();		
		for($i=0; $i<count($C); $i++){
			 //if(trim($C[$i]) != ""){
				
				$Aux[$i]= ucfirst(trim($C[$i])); 
				
				//$words = explode(' ', $aux); //print_r($words); echo "<br>";
				
				//foreach ($words as $key => $word){					
				//	$word = strtolower($word); //echo $word."<br>";
				//   	 if(in_array($word, $smallwordsarray)){$words[$key] = strtoupper($word); }
				//} // foreach
				
				//$nuevo = implode(' ', $words);
				//$c.= $nuevo.". ";
				
			// } // trim($C[$i]) != ""	
			
		} // for
		$nuevo = implode(". ",$Aux);
 	}else{
		$nuevo = ucfirst(trim($cadena));
//		$c = ucfirst(trim($cadena));
//		$aux = ucfirst(trim($cadena)); 
//		$words = explode(' ', $aux);
//		foreach ($words as $key => $word){
//			$word = strtolower($word); //echo $word."<br>";
//			if(in_array($word, $smallwordsarray)){$words[$key] = strtoupper($word); }	
//		} // foreach
//		
//		$nuevo = implode(' ', $words);
//		$c = $nuevo.". ";
	}
	//$returnValue = preg_match_all('/[[:upper:]]/', 'ES una prueba', $matches);
	
	$O = array("argentina","ccyco","código procesal penal federal","corte idh","corte suprema de justicia","ddhh","derecho comparado",
	"derecho de familia","derechos humanos","ministerio de justicia","ministerio público","nación","nna","república",
	"seguridad social");
	$R = array("Argentina","CCyCO","Código Procesal Penal Federal","Corte IDH","Corte Suprema de Justicia","DDHH","Derecho Comparado",
	"Derecho de Familia","Derechos Humanos","Ministerio de Justicia","Ministerio Público","Nación","NNA","República",
	"Seguridad Social");
	$c = str_ireplace($O,$R,$nuevo);
	
	//$c2 = str_ireplace($romanitos,$romanos,$c);
//	return $nuevo;	
*/
	
}





?>