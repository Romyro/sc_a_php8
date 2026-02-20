<?php 
/*include("../adodb/adodb.inc.php"); //casa
include("../../Connections/conex.php");
*/
/*include("../../../adodb/adodb.inc.php"); //trabajo
include('../../../Connections/conex.php');*/
include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php
//******************************************************************************
// METODO POST
//******************************************************************************
if($funcion=="buscaVoz"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' 
	ORDER BY Termino"; //echo utf8_encode($query); exit;	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	if($result->RecordCount()!=0){ //echo $result->RecordCount(); exit; 		
		// Iterar a través de resultset
		while(!$result->EOF){ 
			$termino = $result->fields['Termino'];
			$seleccion = 'javascript:terminoElegido("'.$termino.'")';
			$encontrado .= "<a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>";  
			$result->MoveNext();	
		}
	}else{
		$encontrado="0";
	}
	$db->Close();
	echo utf8_encode($encontrado);
}

if($funcion=="buscaT2"){		
	switch($metodo){
		case "1":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%'"; break;
		case "2":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."'"; break;
		case "3":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$voz."%'"; break;
	}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 		
	if($result->RecordCount()!=0){
		//$inicio = "<ul>";
		//$fin = "</ul>";
		// Iterar a través de resultset
		while(!$result->EOF){ 
			$termino = $result->fields['Termino'];
			$seleccion = 'javascript:buscaSeleccion("'.$termino.'","si")';
			$encontrado .= "<a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>";  
			$result->MoveNext();	
		}	
		$encontrado = $encontrado;	
	}else{$encontrado="0";}
	$db->Close();
	echo utf8_encode($encontrado);
}

if($funcion=="busTesauro"){		
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM thesauro WHERE thesauro.Termino LIKE '".$voz."' ORDER BY thesauro.Termino";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 		
	if($result->RecordCount()!=0){		
		// Iterar a través de resultset
		while(!$result->EOF){ 
			$termino = $result->fields['SecTermino'];//echo $termino."<br>";
			$codRelacion = $result->fields['CodRelacion'];
			//$ter = str_replace  ( mixed $cadena_buscada  , mixed $cadena_sustituta  , mixed $cadena_original  [, int &$veces  ] )
			$funcion = 'javascript:terminoElegido("'.$termino.'")';
			$agregar = "&nbsp;&nbsp;<a href='".$funcion."' style='font-size:10px;text-decoration: underline;'>Agregar</a>";
			$seleccion = 'javascript:buscaSeleccion("'.$termino.'","si")';
			//clases para css
			$claMa = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px;";
			$claTg = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px; "; //relación gerárquica
			$claTe = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //relación jerárquica
			$claDa = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //Descriptor asociado
			$claDt = "color: #1724D4;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 75px;";
			$claUp = "color: #8B8C8B;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px;";
			$claTrd = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;";//termino relacionado documentalmente
			$claTr = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;";
			$claUse = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //relación gerárquica
			switch($codRelacion){
				case "MA":  $ma = $ma."<a href='".$seleccion."' style='".$claMa."' >$termino</a>".$agregar; break;				
				case "TG": $tg = $tg."<a href='".$seleccion."' style='".$claTg."' >$termino</a>".$agregar."<br>"; break;
				case "UP": $up = $up."<span class='label' style='margin:0 0 0 75px;'>Usado Por:</span><a href='".$seleccion."' style='".$claUp."' >$termino</a><br>"; $j++;break;		
				case "TE": $te = $te."<li><a href='".$seleccion."' style='".$claTe."' >$termino</a>".$agregar."</li>"; break;	
				case "TRD": $trd = $trd."<li><a href='".$seleccion."' style='".$claTrd."' >$termino</a>".$agregar."</li>"; break;			
				case "DA": $da = $da."<li><a href='".$seleccion."' style='".$claDa."' >$termino</a>".$agregar."</li>"; break;	
				case "TR": $tr = $tr."<li><a href='".$seleccion."' style='".$claTr."' >$termino</a>".$agregar."</li>"; $i++;break;	
				case "USE": $use = $use."<a href='".$seleccion."' style='".$claUse."'>$termino</a>".$agregar; $u++;break;							
				case "DT": $dt = "<a href='".$seleccion."' style='".$claDt."' >$termino</a>".$agregar."<br>"; break;	
			}
			
			$result->MoveNext();	

		}//end while(!$result->EOF)
		if($ma!=""){$ma="<span class='label'>Materia:</span>".$ma."<br>";}
		if($tg!=""){$tg="<span class='label'>Genérico:</span>".$tg;}
		//if($dt!=""){$dt="<span class='label'>Término Determinado:</label>".$dt;}
		if($te!=""){$te="<span class='label'>Término/s Específico/s:</span>".$te;}
		if($trd!=""){$trd="<span class='label'>Término/s Relacionado/s Documentalmente:</span>".$trd;}
		//if($tr!=""){$tr="<span class='label'>Término/s Relacionado/s&</span>".$tr;}
		if($da!=""){$da="<span class='label'>Descriptor/es Asociado/s</span>".$da;}
		
		
		if($j!=0){$usadoPor="<span class='label'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Usado Por:</span>".$up;}	
		if($i!=0){$relacionados="<span class='label'>Término/s Relacionado/s</span><ul>".$tr."</ul>";}	
		if($u!=0){
			//$dt="<a href='".$seleccion."' style='".$claDt."' >$termino</a><br>";
			$usar="<span class='label'>Use:  </span>".$use;
		}
		echo utf8_encode($ma.$tg.$dt.$up."<ul class='ul01'>".$te.$trd.$da.$relacionados.$usar."</ul>");			
	}else{echo "";}
	//return;
}
//******************************************************************************
// METODO GET (funciona mal)
//******************************************************************************
/*
if($_GET[funcion]=="buscaVoz"){
$voz = $_GET[voz]; 
$voz = utf8_decode($voz); // exit;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' 
	ORDER BY Termino";
	//echo utf8_encode($query);
	//$query = decodifica($query);
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	if($result->RecordCount()!=0){				
		
		// Iterar a través de resultset
		while(!$result->EOF){ 
			$termino = $result->fields['Termino'];
			$seleccion = 'javascript:terminoElegido("'.$termino.'")';
			$encontrado .= "<a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>";  
			$result->MoveNext();	
		}
	}else{
		$encontrado="0";
	}
	$db->Close();
	echo utf8_encode($encontrado);
}

if($_GET[funcion]=="buscaT2"){
	$voz = $_GET[voz];
	$voz = utf8_decode($voz);
	$metodo = $_GET[metodo];
		
	switch($metodo){
		case "1":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%'"; break;
		case "2":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."'"; break;
		case "3":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$voz."%'"; break;
	}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
		
	if($result->RecordCount()!=0){
		//$inicio = "<ul>";
		//$fin = "</ul>";
		// Iterar a través de resultset
		while(!$result->EOF){ 
			$termino = $result->fields['Termino'];
			$seleccion = 'javascript:buscaSeleccion("'.$termino.'")';
			$encontrado .= "<a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>";  
			$result->MoveNext();	
		}	
		$encontrado = $encontrado;	
	}else{$encontrado="0";}
	$db->Close();
	echo utf8_encode($encontrado);
}


if($_GET[funcion]=="busTesauro"){
	$voz = $_GET[voz];
	$voz = utf8_decode($voz);
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM thesauro WHERE thesauro.Termino LIKE '".$voz."' ORDER BY thesauro.Termino";	
	//echo utf8_encode($query);
	//$query = decodifica($query);
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
		
	if($result->RecordCount()!=0){		
		// Iterar a través de resultset
		while(!$result->EOF){ 
			$termino = $result->fields['SecTermino'];
			//echo $termino."<br>";
			$codRelacion = $result->fields['CodRelacion'];
			//$ter = str_replace  ( mixed $cadena_buscada  , mixed $cadena_sustituta  , mixed $cadena_original  [, int &$veces  ] )
			$funcion = 'javascript:terminoElegido("'.$termino.'")';
			$agregar = "&nbsp;&nbsp;<a href='".$funcion."' style='font-size:10px;text-decoration: underline;'>Agregar</a>";
			$seleccion = 'javascript:buscaSeleccion("'.$termino.'")';
			//clases para css
			$claMa = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px;";
			$claTg = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px; "; //relación gerárquica
			$claTe = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //relación gerárquica
			$claDa = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //Descriptor asociado
			$claDt = "color: #1724D4;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 75px;";
			$claUp = "color: #8B8C8B;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px;";
			$claTrd = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;";//termino relacionado documentalmente
			$claTr = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;";
			$claUse = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //relación gerárquica
			switch($codRelacion){
				case "MA":  $ma = $ma."<a href='".$seleccion."' style='".$claMa."' >$termino</a>".$agregar; break;				
				case "TG": $tg = $tg."<a href='".$seleccion."' style='".$claTg."' >$termino</a>".$agregar."<br>"; break;
				case "UP": $up = $up."<span class='label' style='margin:0 0 0 75px;'>Usado Por:</span><a href='".$seleccion."' style='".$claUp."' >$termino</a><br>"; $j++;break;		
				case "TE": $te = $te."<li><a href='".$seleccion."' style='".$claTe."' >$termino</a>".$agregar."</li>"; break;	
				case "TRD": $trd = $trd."<li><a href='".$seleccion."' style='".$claTrd."' >$termino</a>".$agregar."</li>"; break;			
				case "DA": $da = $da."<li><a href='".$seleccion."' style='".$claDa."' >$termino</a>".$agregar."</li>"; break;	
				case "TR": $tr = $tr."<li><a href='".$seleccion."' style='".$claTr."' >$termino</a>".$agregar."</li>"; $i++;break;	
				case "USE": $use = $use."<a href='".$seleccion."' style='".$claUse."'>$termino</a>".$agregar; $u++;break;							
				case "DT": $dt = "<a href='".$seleccion."' style='".$claDt."' >$termino</a>".$agregar."<br>"; break;	
			}
			
			$result->MoveNext();	

		}//end while(!$result->EOF)
		if($ma!=""){$ma="<span class='label'>Materia:</span>".$ma."<br>";}
		if($tg!=""){$tg="<span class='label'>Genérico:</span>".$tg;}
		//if($dt!=""){$dt="<span class='label'>Término Determinado:</label>".$dt;}
		if($te!=""){$te="<span class='label'>Término/s Específico/s:</span>".$te;}
		if($trd!=""){$trd="<span class='label'>Término/s Relacionado/s Documentalmente:</span>".$trd;}
		//if($tr!=""){$tr="<span class='label'>Término/s Relacionado/s&</span>".$tr;}
		if($da!=""){$da="<span class='label'>Descriptor/es Asociado/s</span>".$da;}
		
		
		if($j!=0){$usadoPor="<span class='label'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Usado Por:</span>".$up;}	
		if($i!=0){$relacionados="<span class='label'>Término/s Relacionado/s</span><ul>".$tr."</ul>";}	
		if($u!=0){
			//$dt="<a href='".$seleccion."' style='".$claDt."' >$termino</a><br>";
			$usar="<span class='label'>Use:  </span>".$use;
		}
		echo utf8_encode($ma.$tg.$dt.$up."<ul class='ul01'>".$te.$trd.$da.$relacionados.$usar."</ul>");			
	}else{echo "";}
	return;
}

if($_GET[funcion]=="armaTe"){
	//Buscar todas la materias y ordenarlas alfabéticamente
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$queMat = "SELECT * FROM materias ORDER BY materia";
	$resMat = $db->Execute($queMat) or die("Error in query: $queMat. " . $db->ErrorMsg()); 
	//echo $resMat->RecordCount();	
	if($resMat->RecordCount()!=0){
		//iterar
		while(!$resMat->EOF){
			$materia = $resMat->fields['materia'];
			//$materia = strtoupper($materia);
			$f1='javascript:bus1("'.$materia.'")';
			$mat .= "<li><a href='".$f1."'>".$materia."</a></li>";			
			$resMat->MoveNext();			
		}
	}else{//error al leer tabla materias
	}
	$db->Close();
	echo "<ul>".$mat."</ul>";
}

if($_GET[funcion]=="bus1"){
	$materia= $_GET[materia];
	//echo $materia;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//Consultar tabla thesauro
	$query = "SELECT * FROM thesauro WHERE Termino LIKE '".$materia."' AND
			  SecTermino NOT LIKE '".$materia."' AND
			  CodRelacion LIKE 'TE' ORDER BY SecTermino";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	if($result->RecordCount()!=0){
		while(!$result->EOF){
			$secTermino = $result->fields['SecTermino'];
			$f2='javascript:bus2("'.$secTermino.'","'.$materia.'")';
			$sTer .= "<li><a href='".$f2."'>".$secTermino."</a></li>";						
			$result->MoveNext();					
		}
	}else{//error al leer talba thesauro
	}
	echo "<ul>".$sTer."</ul>";
}

if($_GET[funcion]=="bus2"){
	$termino= $_GET[termino];
	$termino = utf8_decode($termino);
	$materia= $_GET[materia];
	$materia= utf8_decode($materia);
	echo $termino;
	echo $materia;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//Consultar tabla thesauro
	$query = "SELECT * FROM thesauro WHERE Termino LIKE '".$materia."' AND
			  SecTermino NOT LIKE '".$materia."' AND
			  CodRelacion LIKE 'TE' ORDER BY SecTermino";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	echo "<br>".$query."<br>";
	if($result->RecordCount()!=0){
		while(!$result->EOF){
			$secTermino = $result->fields['SecTermino'];
			$sT .= "<li>".$secTermino."</li>";
				if($secTermino==$termino){
					$query1 = "SELECT * FROM thesauro WHERE Termino LIKE '".$termino."' AND
			  				 SecTermino NOT LIKE '".$termino."' AND
			  				 CodRelacion LIKE 'TE' ORDER BY SecTermino";
					$result1 = $db->Execute($query1) or die("Error in query: $query. " . $db->ErrorMsg()); 
					if($result1->RecordCount()!=0){
						while(!$result1->EOF){
							$secTermino1 = $result->fields['SecTermino'];
							$f3='javascript:bus3("'.$secTermino1.'")';
							$sT1 .= "<li><a href='".$f3."'>".$secTermino1."</a></li>";						
							$result1->MoveNext();					
						}						
					}		
				}
				$sT1="<ul>".$sT1."</ul>";
			//$f2='javascript:bus2("'.$secTermino.'","'.$materia.'")';
			//$sTer .= "<li><a href='".$f2."'>".$secTermino."</a></li>";						
			$result->MoveNext();					
		}
	}else{//error al leer talba thesauro
	}
	echo "<ul>".$sT.$sT1."<ul>";
}

if($_GET[funcion]=="atras2"){
	$semillero= $_GET[semillero];
	//$retroceder=$_GET[retroceder];
	$semillas = explode('@', $semillero);
	$ultimo = array_pop($semillas);
	$semillero = implode("@", $semillas);	
	echo $ultimo."#".$semillero;

}//funcion==atras2
*/
?>