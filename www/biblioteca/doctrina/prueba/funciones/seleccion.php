<?php
include("../../adodb/adodb.inc.php"); 
include("../../adodb/adodb-pager.inc.php");
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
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

if($funcion=="nada"){echo ""; }

if($funcion=="elig"){
	$unidad = "";
	$inicioU = '<div id="'.$mfns.'">';
	$finU = '</div><hr>';
	$trabajos="";
	
	$vec = explode("*",$mfns);
	$mfnU = $vec[0];
	$mfnI = $vec[1];
	if($mfnU!=""){
		$query = "SELECT inventario, autor, titulo, tema_referencia, ubicacion, aaaa, tomo ";
		$query.= "FROM unidades ";
		$query.= "WHERE mfn LIKE '".$mfnU."' ";
		
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$cant = $result->RecordCount(); //echo $total; exit;	
		if($cant==1){
			$inventario = $result->fields['inventario'];
			$autor = $result->fields['autor']; $autor = trim($autor);
			$titulo = $result->fields['titulo']; $titulo = trim($titulo);
			$tema = $result->fields['tema_referencia']; $tema = trim($tema);
			$ubicacion = $result->fields['ubicacion']; $ubicacion = trim($ubicacion);
			$aaaa = $result->fields['aaaa']; $aaaa = trim($aaaa);
			$tomo = $result->fields['tomo']; $tomo = trim($tomo);
			
			if($titulo!=""){$unidad.= strtoupper($titulo).'<br>'; }
			if($tema!=""){$unidad.='Tema: '.$tema.' - ';}
			if($autor!=""){$unidad.='Autor: '.$autor.' - ';}
			if($ubicacion == "R"){$ubicacion = "Sala de Lectura"; }
			if($tomo!=""){$tomo = "Tomo: ".$tomo.", "; } else {$tomo=""; }
			if($aaaa > 1){$aaaa = "A&ntilde;o: ".$aaaa.", "; } else{$aaaa=""; }
			$unidad.= $tomo.$aaaa.'Inv.: '.$inventario.' || Ubica.: '.$ubicacion.'<br>';	
			
			if($mfnI!=""){$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
				$vec2 = explode(" ",$mfnI);
				$count = count($vec2); //echo $count;
				$mfnsT = "";
				$que = "SELECT titulo, tema_referencia, autor, pagina ";
				$que.= "FROM unidades ";
				$que.= "WHERE mfn IN(";
				for($i=0;$i<$count;$i++){
					$m=$vec2[$i];
					if($mfnsT==""){$mfnsT=$m; }
					else{$mfnsT.= ",".$m; }
				}			
				$que.=$mfnsT.") "; // echo $que; exit;
				$res = $db->Execute($que) or die("Error: $que. " . $db->ErrorMsg());
				$can = $res->RecordCount(); //echo $can; exit;
				if($can>0){					
					while(!$res->EOF){		
						$trabajo = "";
			 			$tit = $res->fields['titulo']; $tit = trim($tit);
						$tem = $res->fields['tema_referencia']; $tem = trim($tem);
						$aut = $res->fields['autor']; $aut = trim($aut);
						$pag = $res->fields['pagina']; $pag = trim($pag);
						if($tit!=""){$trabajo.= strtoupper($tit)." "; }
						if($tem!=""){$trabajo.= "Tema: ".$tem." "; }
						if($aut!=""){$trabajo.= "Autor: ".$aut." "; }
						if($pag > 0){$trabajo.= "P&aacute;g.: ".$pag."<br>"; }
						$trabajos.="- ".$trabajo;
			 			$res->MoveNext();		
					}			
				}//($can>0)				
				
			}//($mfnI!="")	
					 
		}else{//($cant==1)
			$unidad = "ERROR";
		}//($cant==1)
		
		echo $inicioU.'<b>'.$unidad.'</b>'.$trabajos.$finU;		
	}//($mfnU!="")
}


?>