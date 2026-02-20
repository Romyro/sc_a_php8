<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor);	
} // exit;
?>
<?php
if($funcion=="leer"){
	$ubi=""; $tipo=""; $libro=""; $fojas="";
	$m = 0; // registros modificados
	$n = 0; // registros no modificados;
	$nm = ''; // listado de id no modificados; 
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT id, ubicacion FROM cc_fallos ";
	$sql.= "WHERE ubicacion NOT LIKE '' " ;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();
	//echo $can;
	if($can==0){echo $can; }
	while(!$res->EOF){
		$id = $res->fields['id'];
		$ubi = trim($res->fields['ubicacion']); //echo "origen: ".$ubi." - ";
		//eliminar posibles espacios
		$pos = stripos($ubi,' ');		
		if($pos!==false){$ubi = str_replace(' ','',$ubi); }
		//eliminar posibles puntos
		$pos = stripos($ubi,'.');		
		if($pos!==false){$ubi = str_replace('.','',$ubi); }
		//eliminar s/d
		
		if($ubi=='S/D'){
			$sql2 = "UPDATE cc_fallos SET ubicacion = NULL ";
			$sql2.= "WHERE id = '$id'";			
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$afe2 = $db->Affected_Rows(); 
			if($afe2==1){$m++; }
		}
		//Determinar tipo
		if(strtoupper($ubi[1])=="S" OR strtoupper($ubi[1])=="A"){
			$tipo = strtoupper($ubi[1]);
			$resto = substr($ubi,2); 
			//buscar libro
			$g = stripos($resto,'-');	//guión
			if($g!==false){
				$libro=substr($resto,0,$g);
				$fojas= substr($resto,$g+1);
			}else{
				$b = stripos($resto,'/'); //barra
				if($b!==false){
					$libro=substr($resto,0,$b);
					$fojas= substr($resto,$b+1);
				}else{$libro="";}
			}	
			//procesar $libro
			if(strlen($libro)!=3){
				$libro = "";
				$fojas = "";
			}else{
				//procesar fojas
				switch(strlen($fojas)){
					case 1: $fojas = '00'.$fojas; break;
					case 2: $fojas = '0'.$fojas; break;
					case 3: $fojas = trim($fojas); break;
					default: $libro=''; $fojas=''; //break;
				}//switch					
			}//(strlen($libro)!=3)			
		}
		if($tipo!="" AND $libro!="" AND $fojas!=""){
			$sql2 = "UPDATE cc_fallos SET tipo = '$tipo', ";
			$sql2.= "libro = '$tipo$libro', ";
			$sql2.= "fojas = '$fojas' ";
			//$sql2.= "ubicacion = NULL ";
			$sql2.= "WHERE id = '$id'";			
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$afe2 = $db->Affected_Rows(); 
			if($afe2==1){$m++; }
			//else{
				//$nm.= $id." - ".$ubi."<br>" ; 
				//$n++;
			//}
			
		}
		else{
			//no se modifica nada
			$nm.= $id." - ".$ubi."<br>" ; 
			$n++;
		
		}
		
		//echo " tipo: ".$tipo." libro: ".$libro." fojas: ".$fojas;
		
		//exit;
		$res->MoveNext();			
	}//while (!$res->EOF)	
	
	echo $can."@@".$m."@@".$n."@@".$nm;
}

?>

