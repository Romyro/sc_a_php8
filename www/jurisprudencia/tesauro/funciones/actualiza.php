<?php 
include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {//${$clave} = $valor;	
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";	
}
//exit;
?>
<?php
//******************************************************************************
// METODO POST
//******************************************************************************
if($funcion=="busca"){
	$a=""; $i=0; $j=0; $b="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT * FROM thesauro "; 
	$sql.= "WHERE agregado IS NOT NULL ";
	$sql.= "ORDER BY id_thesauro ";
	//echo utf8_encode($sql); exit;	
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg()); 
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){ 
		while(!$res->EOF){ 
			$id = $res->fields['id_thesauro'];
			$termino = $res->fields['Termino'];
			$thesauro = $res->fields['Thesauro'];
			$codRelacion = $res->fields['CodRelacion'];
			$secTermino = $res->fields['SecTermino'];
			$agregado = $res->fields['agregado'];			
			
			$sql2 = "SELECT * FROM thesauro2 "; 
			$sql2.= "WHERE Termino LIKE '".$termino."' ";
			$sql2.= "AND Thesauro LIKE '".$thesauro."' ";
			$sql2.= "AND CodRelacion LIKE '".$codRelacion."' ";
			$sql2.= "AND SecTermino LIKE '".$secTermino."' ";
			$res2 = $db->Execute($sql2) or die("Error in sql: $sql2. " . $db->ErrorMsg()); 
			//echo $sql2; exit;
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2==0){$i++;
				$a.= $id.' - '.$termino.' - '.$thesauro.' - '.$codRelacion.' - '.$secTermino.'<br><br>';
				
				$que = "INSERT INTO thesauro2 (Termino, Thesauro, CodRelacion, SecTermino, agregado) ";
				$que.= "VALUES('$termino', '$thesauro', '$codRelacion','$secTermino', '$agregado')";
				//echo $que; exit;
				//$req = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
				//$afectados = $db->Affected_Rows();
				
				
			}else{
				$j++; 
				$b.= $id.' - '.$termino.' - '.$thesauro.' - '.$codRelacion.' - '.$secTermino.'<br>';
			}//($can2==0)
			$res->MoveNext();	
		}//while(!$res->EOF)
	}//($can>0)
	$db->Close();
	echo 'Agregados: '.$can.'<br>Agregar: '.$i.'<br>Existentes: '.$j.'<br>'.$b.'<hr>'.$a;
}

/*
if($funcion=="buscaVoz"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' 
	ORDER BY Termino"; //echo utf8_encode($query); exit;	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	if($result->RecordCount()!=0){ 
		while(!$result->EOF){ 
			$termino = $result->fields['Termino'];
			$seleccion = 'javascript:terminoElegido("'.$termino.'")';
			$encontrado .= "<a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>";  
			$result->MoveNext();	
		}
	}else{$encontrado="0";	}
	$db->Close();
	echo utf8_encode($encontrado);
}

if($funcion=="buscaT2"){		
	$query = "";
	switch($metodo){
		case "1":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' "; break;
		case "2":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."' "; break;
		case "3":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$voz."%' "; break;
	}
	if($query!=""){$query.= "ORDER BY Termino "; }
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 		
	if($result->RecordCount()!=0){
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
		while(!$result->EOF){ 
			$termino = $result->fields['SecTermino'];//echo $termino."<br>";
			$codRelacion = $result->fields['CodRelacion'];
			//$ter = str_replace  ( mixed $cadena_buscada  , mixed $cadena_sustituta  , mixed $cadena_original  [, int &$veces  ] )
			$funcion = 'javascript:terminoElegido("'.$termino.'")';
			$agregar = "&nbsp;&nbsp;<a href='".$funcion."' style='font-size:10px;text-decoration: underline;'>Agregar</a>";
			$seleccion = 'javascript:buscaSeleccion("'.$termino.'","si")';
			$claMa = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px;";
			$claTg = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px; "; //relación jerárquica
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
}
*/
?>