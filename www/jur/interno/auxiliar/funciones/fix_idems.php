<?php
//session_start();
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
include('fix_idems.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;


if($funcion == "fixear"){
	
	$sale = "";		
	$idem = "";
	$nuevo_texto = "";
	$sql = "SELECT s.sumario, s.texto, s.mantieneF, s.mantieneS, 
			f.fallo, f.fecha, f.expediente, f.actor, f.libro, f.fojas 
			FROM sc_fallos AS f 
			INNER JOIN sc_sumarios AS s ON f.fallo = s.mantieneF 
			WHERE s.mantieneF NOT LIKE '' 
			AND s.texto NOT LIKE '%www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?fallo%' "; 
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	
	$sale.= '<div>Coincidencias: '.$can.'</div>';
	$sale.= '<table>
    	<thead>
        	<tr>
                <th>Sumario</th>
                <th>Texto</th>
                <th>mantieneF</th>
                <th>mantieneS</th>
                <th>neo Texto</th>
            </tr>
        </thead>
        <tbody>';
	if ( $can > 0 ){
		
		while (!$res->EOF) {
			$sumario = 0;
			$texto = $mantieneF = $mantieneS = "";
			
			if(isset($res->fields['sumario'])){$sumario = $res->fields['sumario']; }
			if(isset($res->fields['texto'])){$texto = $res->fields['texto']; }
			if(isset($res->fields['mantieneF'])){$mantieneF = $res->fields['mantieneF']; }
			if(isset($res->fields['mantieneS'])){$mantieneS = $res->fields['mantieneS']; }
			
			$fecha = $expediente = $actor = $tipo = $libro = $fojas = "";
			if(isset($res->fields['fecha'])){$fecha = date("d/m/Y",strtotime($res->fields['fecha'])); }				
			if(isset($res->fields['expediente'])){$expediente = $res->fields['expediente']; }
			if(isset($res->fields['actor'])){$actor = $res->fields['actor']; }
			if(isset($res->fields['tipo'])){$tipo = $res->fields['tipo']; }
			if(isset($res->fields['libro'])){$libro = $res->fields['libro']; }
			if(isset($res->fields['fojas'])){$fojas = $res->fields['fojas']; }
			
			$texto = rtrim(trim($texto),'.');	
			
			$href_i = 'http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?';
			$href_i.= 'fallo='.$mantieneF.'&t=SC';
			$title_i = 'Idem: '.$expediente.' '.$actor.', '.$fecha.', Sup.Corte';
			$idem = '. <a target="_blank" title="'.$title_i.'" href="'.$href_i.'">';
					
			if ( $libro != "" && $libro != "S000" && $libro != "A000" && $fojas != "" && $fojas != "000" ) {
				$idem.= 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
			} else {
				$idem.= $fecha." ";
				$A = explode(" ",trim($actor));
				// ver si el actor es una sigla
				$pos = strpos($A[0], ".");
				if ( $pos !== false ) { $idem.= $A[0]."..."; }
				else { $idem.= ucwords(mb_strtolower($A[0]))."..."; }
			}
				
			$idem.= '</a>'; 
			
			$nuevo_texto = $texto.$idem;
			
			// MODIFICAR EL sumario correspondiente
			
			$sql2 = "UPDATE sc_sumarios SET texto = '$nuevo_texto' 
					WHERE sc_sumarios.sumario = ".$sumario." ";	
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
			$afe2 = $db->Affected_Rows();
			$sale.= '<tr>';
				$sale.= '<td>'.$sumario.'</td>';
				$sale.= '<td>'.$nuevo_texto.'</td>';
				$sale.= '<td>'.$mantieneF.'</td>';
				$sale.= '<td>'.$mantieneS.'</td>';
				$sale.= '<td>'.$afe2.'</td>';
				
			$sale.= '</tr>';
			
			$res->MoveNext();
		} // while
		
		
	} // $can > 0
	
	$sale.= '
        </tbody>
    </table>';
	
	
	
	echo utf8_encode($sale);
}


?>