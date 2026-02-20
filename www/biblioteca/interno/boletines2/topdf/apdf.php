<?php
header('Content-Type: text/html; charset=UTF-8');
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if ( $funcion == "verFallo" ){
	$salida = "";
	
	$sql = "SELECT f.fecha, f.numero, f.caratula, f.origen, f.voces, f.texto, f.editorial, f.enlace 
			FROM bol_fallo AS f 
			WHERE f.id_fallo LIKE '".$id."' ";		//echo  $query; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();
	
	if ( $can > 0 ){
		$fecha = $numero = $caratula = $origen = $voces = $texto = $editorial = $enlace = "";
		if(isset($res->fields["fecha"])){$fecha = date("d/m/Y",strtotime($res->fields['fecha'])); } 
		if(isset($res->fields["numero"])){$numero = $res->fields["numero"]; } 
		if(isset($res->fields["caratula"])){$caratula = $res->fields["caratula"]; } 
		if(isset($res->fields["origen"])){$origen = $res->fields["origen"]; } 
		if(isset($res->fields["voces"])){$voces = $res->fields["voces"]; } 
		if(isset($res->fields["texto"])){$texto = $res->fields["texto"]; } 
		if(isset($res->fields["editorial"])){$editorial = $res->fields["editorial"]; } 
		if(isset($res->fields["enlace"])){$enlace = $res->fields["enlace"]; } 
		
		$salida.= '<div id="paraCelular">';
			$salida.= '<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>';
			$salida.= '<div id="saleCelular">';
					$salida.= trim($voces).'<br>';
					$salida.= '<span class="eti">Expte.: </span>'.trim($caratula)." - ".trim($numero).'<br>';
					$salida.= '<span class="eti">Origen.: </span>'.trim($origen).'<br>';
					$salida.= '<span class="eti">Editorial.: </span>'.trim($origen).'<br>';
					$salida.= '<span class="bole">Bolet&iacute;n Biblioteca Mart&iacute;n Zapata: '.$fecha.'</span>';
					$salida.= '<br>&nbsp;<br>';
					$salida.= $texto;
			$salida.= '</div>';
		$salida.= '</div>';
		
		$salida.= '<table id="elFallo" width="100%">';
			$salida.= '<tbody>';
				$salida.= '<tr>';
					$salida.= '<td colspan="2" width="80%">'.trim($voces).'</td>';
					$salida.= '<td rowspan="5" width="20%"><div id="qrcode"></div></td>';
				$salida.= '</tr>';	
						
				$salida.= '<tr>';
					$salida.= '<td><span class="eti">Expte.: </span></td>';
					$salida.= '<td>'.trim($caratula)." - ".trim($numero).'</td>';
				$salida.= '</tr>'; 				
				
				$salida.= '<tr>';
					$salida.= '<td><span class="eti">Origen.: </span></td>';
					$salida.= '<td>'.trim($origen).'</td>';
				$salida.= '</tr>'; 		
			
				$salida.= '<tr>';
					$salida.= '<td><span class="eti">Editorial.: </span></td>';
					$salida.= '<td>'.trim($editorial).'</td>';
				$salida.= '</tr>'; 	
				
				$salida.= '<tr>';
					$salida.= '<td colspan="2" class="bole">Bolet&iacute;n Biblioteca Mart&iacute;n Zapata: '.$fecha.'</td>';
				$salida.= '</tr>'; 						
				
				
			$salida.= '</tbody>';
		$salida.= '</table>';
		
		$salida.= '<table id="elTexto" width="100%"><tbody>';				
			if ( trim($texto) != "" ) {
				$salida.= '<tr><td>'.trim($texto).'</td></tr>'; 
			}
		$salida.= '</tbody></table>';
		
	} // $can > 0
	
	echo utf8_encode($salida);

}

if ( $funcion == "verDoctrina" ){
	$salida = "";
	
	$sql = "SELECT d.fecha, d.titulo, d.autor, d.texto, d.editorial, d.enlace 
			FROM bol_doctrina AS d
			WHERE d.id_doctrina LIKE '".$id."' ";		//echo  $query; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();
	
	if ( $can > 0 ){
		$fecha = $titulo = $autor = $texto = $editorial = $enlace = "";
		if(isset($res->fields["fecha"])){$fecha = date("d/m/Y",strtotime($res->fields['fecha'])); } 
		if(isset($res->fields["titulo"])){$titulo = $res->fields["titulo"]; } 
		if(isset($res->fields["autor"])){$autor = $res->fields["autor"]; } 
		if(isset($res->fields["texto"])){$texto = $res->fields["texto"]; } 
		if(isset($res->fields["editorial"])){$editorial = $res->fields["editorial"]; } 
		if(isset($res->fields["enlace"])){$enlace = $res->fields["enlace"]; } 
		
		
		$salida.= '<div id="paraCelular">';
			$salida.= '<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>';
			$salida.= '<div id="saleCelular">';
					//$salida.= trim($titulo).'<br>';
					//$salida.= '<span class="eti">Autor: </span>'.trim($autor).'<br>';
					$salida.= '<span class="eti">Editorial.: </span>'.trim($editorial).'<br>';
					$salida.= '<span class="bole">Bolet&iacute;n Biblioteca Mart&iacute;n Zapata: '.$fecha.'</span>';
					$salida.= '<br>&nbsp;<br>';
					$salida.= $texto;
			$salida.= '</div>';
		$salida.= '</div>';
		
		$salida.= '<table id="laDoctrina" width="100%">';
			
			$salida.= '<tbody>';
				$salida.= '<tr>';
					$salida.= '<td colspan="2" width="80%" class="titulo">'.trim($titulo).'</td>';
					$salida.= '<td rowspan="4" width="20%"><div id="qrcode"></div></td>';
				$salida.= '</tr>';	
						
				$salida.= '<tr>';
					$salida.= '<td><span class="eti">Autor: </span></td>';
					$salida.= '<td>'.trim($autor).'</td>';
				$salida.= '</tr>'; 	
			
				$salida.= '<tr>';
					$salida.= '<td><span class="eti">Editorial.: </span></td>';
					$salida.= '<td>'.trim($editorial).'</td>';
				$salida.= '</tr>'; 
				
				$salida.= '<tr>';
					$salida.= '<td colspan="2" class="bole">Bolet&iacute;n Biblioteca Mart&iacute;n Zapata: '.$fecha.'</td>';
				$salida.= '</tr>'; 					
				
			$salida.= '</tbody>';
		$salida.= '</table>';
		
		$salida.= '<table id="elTexto" width="100%"><tbody>';				
			if ( trim($texto) != "" ) {
				$salida.= '<tr><td>'.trim($texto).'</td></tr>'; 
			}
		$salida.= '</tbody></table>';
		
	} // $can > 0
	
	echo utf8_encode($salida);

}

?>