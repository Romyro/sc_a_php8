<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";
}//exit;

/*$funcion="cardex";
$idR=1*/
?>
<?php

function armaTabla($filas,$idR,$aa){
	$columnas = 0;
	$M = array("Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic");
	if($idR==1){
		$columnas=27; $m=0;
		//$subcol=24; $sc=0;
	
	
	}
	//if($idR==1){$columnas=26;}
	//if($idR==2){$columnas=2;}
	if($idR==2){$columnas=14; $m=0; $mn=0; }
	if($idR==3){$columnas=5; $trim=1;}
	if($idR==5 OR $idR==6 OR $idR==7 OR $idR==8 OR $idR==9 OR $idR==18 OR $idR==19 OR $idR==21){$columnas=13; $m=0; $mn=0; }
	if($idR==10){$columnas=14; $m=0; $mn=0; }
	if($idR==14 OR $idR==22){$columnas=4; }
	if($idR==16 OR $idR==17){$columnas=14; $m=0; $mn=0; }
	
	$t = '<table class="full"><tbody>';
		
	for($f=0;$f<$filas;$f++){
		$t.= '<tr>';		
		for($c=0;$c<$columnas;$c++){
			if($f==0 AND $c==0){$t.='<th class="sub" scope="row"> </th>'; }
			if($f==0 AND $c>0){
				
				if($idR==1){	
					//$Meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");			
					if($f==0 AND $c<13){$t.='<th class="sub" scope="row" colspan="2">'.$M[$m].'.</th>'; $m++; }
					if($f==0 AND $c==13){$t.='<th class="sub" scope="row" colspan="2">Tomo</th>'; }			
					
				}//($idR==1)
				
				
				//if($idR==1){$t.='<th class="sub" scope="row">Tomo</th>';}
								
				if($idR==2){//echo $f; exit;
					if($f==0 AND $c<13){$t.='<th class="sub" scope="row">'.$M[$m].'</th>'; $m++; }
					if($f==0 AND $c==13){$t.='<th class="sub" scope="row">Tomo</th>'; }			
				}
				if($idR==3){
					if($f==0 AND $c==1){$trim=1; }
					if($f==0 AND $c>1){$trim++; }
					$t.='<th class="sub" scope="row">Trimestre: '.$trim.'</th>'; 
				} 
				if($idR==5 OR $idR==6 OR $idR==7 OR $idR==8 OR $idR==9 Or $idR==18 OR $idR==19 OR $idR==21){
					if($f==0){$t.='<th class="sub" scope="row">'.$M[$m].'</th>'; $m++; }
				} 
				
				if($idR==10){//echo $f; exit;
					if($f==0 AND $c<13){$t.='<th class="sub" scope="row">'.$M[$m].'</th>'; $m++; }
					if($f==0 AND $c==13){$t.='<th class="sub" scope="row">Anuario</th>'; }						
				}
				
				
				if($idR==14){				
					if($c==1){$t.='<th class="sub" scope="row"> 1 </th>'; }
					if($c==2){$t.='<th class="sub" scope="row"> 2 </th>'; }
					if($c==3){$t.='<th class="sub" scope="row"> Anual </th>';  }
				}
				
				if($idR==16 OR $idR==17){
					if($f==0 AND $c<13){$t.='<th class="sub" scope="row">'.$M[$m].'</th>'; $m++; }
					if($f==0 AND $c==13){$t.='<th class="sub" scope="row"> </th>'; }
				}
				
				if($idR==22){				
					if($c==1){$t.='<th class="sub" scope="row"> 1 </th>'; }
					if($c==2){$t.='<th class="sub" scope="row"> 2 </th>'; }
					if($c==3){$t.='<th class="sub" scope="row">  </th>';  }
				}
			}//($f==0 AND $c>0) 
			
			if($f>0 AND $c==0){$t.= '<th class="sub" scope="row">'.$aa.'</th>'; $aa++; }
			
			if($f>0 AND $c>0){
				if($idR==1){								
					if($c==1){$mn=1; }
					if($c>1 AND $c<28){$mn++; }
					if($mn<10){$t.='<td id="'.($aa-1).'0'.$mn.'"></td>'; }
					if($mn>9){$t.='<td id="'.($aa-1).$mn.'"></td>'; }			
				}
				//if($idR==2){$t.= '<td id="'.($aa-1).'01"></td>'; }	
				
				if($idR==2){				
					if($c==1){$mn=1; }
					if($c>1 AND $c<14){$mn++; }
					if($mn<10){$t.='<td id="'.($aa-1).'0'.$mn.'"></td>'; }
					if($mn>9){$t.='<td id="'.($aa-1).$mn.'"></td>'; }			
				}
							
				if($idR==3){
					if($c==1){$trim=1;}
					if($c>1){$trim++; }
					$t.='<td id="'.($aa-1).'0'.$trim.'"></td>'; 
				}
				if($idR==5 OR $idR==6 OR $idR==7 OR $idR==8 OR $idR==9 OR $idR==18 OR $idR==19 OR $idR==21){
					if($c==1){$mn=1; }
					if($c>1){$mn++; }
					if($mn<10){$t.='<td id="'.($aa-1).'0'.$mn.'"></td>'; }
					if($mn>9){$t.='<td id="'.($aa-1).$mn.'"></td>'; }					
				}
				if($idR==10){				
					if($c==1){$mn=1; }
					if($c>1 AND $c<14){$mn++; }
					if($mn<10){$t.='<td id="'.($aa-1).'0'.$mn.'"></td>'; }
					if($mn>9){$t.='<td id="'.($aa-1).$mn.'"></td>'; }			
				}
				
				if($idR==14 OR $idR==22){
					if($c==1){$num=1;}
					if($c>1){$num++; }
					$t.='<td id="'.($aa-1).'0'.$num.'"></td>'; 
				}				
				
				if($idR==16 OR $idR==17){	
					if($c==1){$mn=1; }
					if($c>1 AND $c<14){$mn++; }
					if($mn<10){$t.='<td id="'.($aa-1).'0'.$mn.'"></td>'; }
					if($mn>9){$t.='<td id="'.($aa-1).$mn.'"></td>'; }			
				}
			}//($f>0 AND $c>0)		
			
		}//for
		$t.='</tr>';
	}//($f=1;$f<$filas;$f++)	
	$t.= '</tbody>';
	$t.= '</table>'; //echo $t; exit;
	return $t;
}


if($funcion=="veColeccion"){
	$tabla = "";
	$sql = "SELECT axo_ejemplares.id_ejemplar, axo_ejemplares.inventario, axo_ejemplares.tomo, ";
	$sql.= "axo_ejemplares.revista, axo_ejemplares.mes, axo_ejemplares.titulo, axo_ejemplares.tema, ";
	$sql.= "axo_ejemplares.aaaa, axo_ejemplares.editorial, axo_indices.id_indice ";
	$sql.= "FROM axo_ejemplares ";
	$sql.= "LEFT JOIN axo_indices ON axo_ejemplares.id_ejemplar = axo_indices.id_ejemplar ";
	$sql.= "WHERE idR LIKE '".$idR."' "; 
	$sql.= "GROUP BY axo_ejemplares.id_ejemplar ";
	if($idR==6 OR $idR==21){$sql.= "ORDER BY aaaa DESC, mes "; }
	else{$sql.= " ORDER BY aaaa DESC, tomo "; }
//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<hr>"; exit;
	if($can==0){exit; }	
	$tabla.= '<h5>'.$res->fields['titulo']; 
	$tabla.= ' - '.$res->fields['editorial']; 
	$tabla.= '<br><a onclick="cardex('.$idR.',\''.$res->fields['titulo'].'\',\''.$res->fields['editorial'].'\')">Ver grilla</a>';
	$tabla.= '</h5>';
	$tabla.= '<table class="full"><tbody><tr>';
	$tabla.= '<th scope="col">Inv.</th>';
	$tabla.= '<th scope="col">A&ntilde;o</th>';
	$tabla.= '<th scope="col">Rev.</th>';					
	$tabla.= '<th scope="col"> </th>';		
	
	$tabla.= '<th scope="col">Indice</th>';
	$tabla.= '</tr>';
	while(!$res->EOF){	
		$idE=""; $inv=""; $tom=""; $rev=""; $mes=""; $tit=""; $tem=""; $aaa=""; $idI="";
		$idE = $res->fields['id_ejemplar']; 
		$inv = $res->fields['inventario']; 
		$tom = $res->fields['tomo']; 		
		$rev = $res->fields['revista']; 
		$mes = $res->fields['mes'];
		$tit = $res->fields['titulo']; 
		$tem = $res->fields['tema']; 
		$aaa = $res->fields['aaaa']; 
		$idI = $res->fields['id_indice'];
				
		$tabla.='<tr>';		
		$tabla.='<td>';
		$tabla.= '<a onclick="enCardex(\''.$idE.'\')" >'.$inv.'</a>';
		$tabla.= '</td>';
		$tabla.='<td>'.$aaa.'</td>';
		if($idR==16 OR $idR==17){
			if($mes==13){$tabla.='<td style="text-align:left;">Repertorio: '.$rev.'</td>'; }
			else{$tabla.='<td style="text-align:left;">N&deg;: '.$rev.'</td>'; }
		}
			
		else{$tabla.='<td style="text-align:left;">'.$rev.'</td>'; }
		$tabla.='<td style="text-align:left;">'.utf8_encode(ucfirst(strtolower($tem))).'</td>';
		
		if($idI==""){$tabla.='<td> -  </td>'; }
		else{$tabla.='<td>Temario</td>'; }
		
		//$tabla.= '</a>'; 
		
		$tabla.= '</tr>';
		$res->MoveNext();	
	}//while
	$tabla.= '</tbody></table>';
	
	$tabla.= '<div id="verCompleto">';
	$tabla.= '<div id="verTop">';	
	$tabla.= '<label>Cerrar</label>';
	$tabla.= '</div>'; // id="verTop"
	$tabla.= '<div id="verSub">';	
	
	$tabla.= '</div>'; // id="verSub"
	$tabla.= '</div>'; // id="verCompleto"
	echo $tabla."<HR>"; exit;
}

if($funcion=="cardex"){
	$amin = 0; $amax = 0;
	$filas = 0; $columnas = 0;
	$invs = ""; 
	$numero=1;
		
	$sql = "SELECT MIN(aaaa) AS amin FROM axo_ejemplares WHERE idR LIKE '".$idR."' ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	if($res->RecordCount()>0){$amin = $res->fields['amin']; }
	$sql = "SELECT MAX(aaaa) AS amax FROM axo_ejemplares WHERE idR LIKE '".$idR."' ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	if($res->RecordCount()>0){$amax = $res->fields['amax']; } //echo $amin." ".$amax; exit;
	if($amin==0 OR $amax==0){exit; }
	$aa = $amin;
	$filas = $amax - $amin + 2; //echo $filas; exit;
	
		
	if($idR!=11){$tabla = armaTabla($filas,$idR,$aa); }
	
	if($idR==1){
		$sql = "SELECT axo_mensual.id_mensual, axo_mensual.id_ejemplar AS id_ejemplar, ";
		$sql.= "axo_mensual.inventario AS inventario, ";
		$sql.= "axo_mensual.idR, axo_mensual.aaaa, axo_mensual.tomo, axo_mensual.revista AS revista, ";
		$sql.= "axo_mensual.mes, axo_mensual.pags, axo_mensual.obs, axo_ejemplares.tipo, ";
		$sql.= "axo_ejemplares.titulo, axo_ejemplares.tema, ";
		$sql.= "axo_ejemplares.editorial ";
		$sql.= "FROM axo_ejemplares ";
		$sql.= "INNER JOIN axo_mensual ";
		$sql.= "ON axo_ejemplares.id_ejemplar = axo_mensual.id_ejemplar ";
		$sql.= "WHERE axo_mensual.idR LIKE '1' ORDER BY axo_mensual.aaaa ";	
	}else{
		$sql = "SELECT id_ejemplar, inventario, tomo, mes, aaaa, revista FROM axo_ejemplares ";
		$sql.= "WHERE idR LIKE '".$idR."' ";
		$sql.= "ORDER BY aaaa, tomo, revista "; 
	}
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<hr>"; exit;
	if($can==0){exit; }
	while(!$res->EOF){	
		$idE = $res->fields['id_ejemplar']; 
		$inv = $res->fields['inventario']; 
		$tom = $res->fields['tomo']; 
		$mes = $res->fields['mes'];
		$aaa = $res->fields['aaaa']; 
		$rev = $res->fields['revista']; 
		
		if($idR==16 OR $idR==17){
				$idCar = $aaa.$mes;
				if($tom=="Repertorio"){
					$tom=$tom." ".$rev; 
					//$tom='<a onclick="verI('.$inv.')">'.$tom.'</a>';
				}				
				if($invs==""){$invs = $idCar.'| <span title="'.$inv.'">'.$tom.'</span>';	}
				else{$invs.= '@@'.$idCar.'| <span title="'.$inv.'">'.$tom.'</span>';	}			
		}
		
		if($idR==1){					
			if($tom=="A"){$idCar = $aaa."25"; }
			if($tom=="B"){$idCar = $aaa."26"; }
			
			if($tom=="A" OR $tom=="B"){ //echo $tom; exit;
				if($invs==""){$invs.= $idCar.'| <span title="'.$inv.'">'.$tom.'</span>';	}
				else{$invs.= '@@'.$idCar.'| <span title="'.$inv.'">'.$tom.'</span>';	}
			}
			
			if($rev>0 AND $rev<25){
				if($rev<10){$rev = "0".$rev; }
				//else{$sub=$i+1; }
			
			
				$idCar = $aaa.$rev; 
				if($invs==""){$invs.= $idCar.'| <span title="'.$inv.'">'.$rev.'</span>';	}
				else{$invs.= '@@'.$idCar.'| <span title="'.$inv.'">'.$rev.'</span>';	}
			} 				
		}			
		
		/*if($idR==2){ //Trabajo y Seguridad Social - El Derecho
			$idCar = $aaa."01"; 
			if($invs==""){$invs.= $idCar.'|'.$aaa;	}
			else{$invs.= '@@'.$idCar.'|'.$aaa;	}
		}		
		*/
		
		if($idR>1 AND $idR!=11 AND $idR!=16 AND $idR!=17){//echo $idR; exit;
			if($aaa!="" AND $mes!="" AND $tom!=""){		
				$idCar = $aaa.$mes; 
				if($invs==""){$invs = $idCar.'| <span title="'.$inv.'">'.$tom.'</span>';	}
				else{$invs.= '@@'.$idCar.'| <span title="'.$inv.'">'.$tom.'</span>';	}
			}else{$invs.= ""; }
		}	
		
		if($idR==11){
			$idCar = $idR.$tom;
			if($invs==""){$invs = $idCar.'| <span title="'.$inv.'">'.$tom.' - '.$aaa.'</span>';	}
			else{$invs.= '@@'.$idCar.'| <span title="'.$inv.'">'.$tom.' - '.$aaa.'</span>';	}
		}//$idR==11
		
		$res->MoveNext();		
	}//while(!$res->EOF)
	
	if($idR==11){
		$tomos = ""; $columnas=5; 
		$sql = "SELECT MAX(tomo) AS tomos FROM axo_ejemplares ";
		$sql.= "WHERE idR = 11 ";	
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		if($res->RecordCount()==0){exit; }
		$tomos = $res->fields['tomos']; 
		$filas = $tomos/$columnas;
		$filas = ceil($filas); //echo "REDONDEO PARA ARRIBA: ".ceil($filas); exit;
		$tabla = '<table class="full"><tbody><tr><th colspan="5" scope="col">Tomos</th></tr>';
		for($f=0;$f<$filas;$f++){
			$tabla.= '<tr>';
				for($c=0;$c<$columnas;$c++){
					$tabla.= '<td id="'.$idR.$numero.'">-</td>';
					$numero++;
				}//for c
			$tabla.= '</tr>';
		}//for f
		$tabla.= '</tbody>';
		$tabla.= '</table>';		
		//$invs = $tabla."##".$invs;		
	}//($idR==11)
	
	if($idR==15){
		$Meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
		$minimo=2000;
		$maximo= date('Y');	
		$tabla = '<table class="full"><tbody><tr><th scope="col"> </th>';
		$sql = "SELECT MIN(aaaa) AS minimo, MAX(aaaa) AS maximo FROM axo_ejemplares ";
		$sql.= "WHERE idR = 15 ";	
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		if($res->RecordCount()>0){
			$minimo = $res->fields['minimo']; 
			$maximo = $res->fields['maximo']; 
		}//if
		for($aa=$minimo;$aa<$maximo+1;$aa++){
			$tabla.= '<th scope="col">'.$aa.'</th>';
		}//for
		$tabla.= '</tr>';
		for($i=0;$i<count($Meses);$i++){
			$tabla.= '<tr><th scope="row" class="sub">'.$Meses[$i].'</th>';// echo $tabla; exit;
			$sub="";
			$idcel="";
			if(($i+1)<10){$sub = "0".($i+1); 
			}else{$sub=$i+1; }
			for($aa=$minimo;$aa<$maximo+1;$aa++){
				$idcel = $aa.$sub;
				$tabla.= '<td id="'.$idcel.'"></td>'; 
			}
			$tabla.='</tr>';
		}//for
		$tabla.= '</tbody>';
		$tabla.= '</table>';
		//echo $tabla."##".$invs;	exit;
	}//if($idR=="15")	
	echo $tabla."##".$invs;
}

?>