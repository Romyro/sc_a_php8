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

if($funcion=="actualizar"){
	$afectados = ""; $fallo = "";
	$ipF = getRealIP();
	//echo ''.$ipF; exit;
	if(isset($fecha)){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];
	}
	switch($accion){
		case "a": //Dar de alta nuevo registro
			$altaF= date("YmdHis"); //echo $altaF; exit;			
			$query = "INSERT INTO ot_fallos (tipo, fecha, expediente, caratula, magistrados, origen, observaciones, altaF, ipF) values ('$tipo', '$fecha', '$expediente', '$caratula', '$magistrados', '$origen', '$observaciones', '$altaF', '$ipF')";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$afectados = $db->Affected_Rows(); 
			if($afectados == 1){
				//consultar campo id
				$query = "SELECT id_fallo FROM ot_fallos WHERE id_fallo = (SELECT MAX(id_fallo) FROM ot_fallos)";
				$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
				$id = $result->fields['id_fallo'];	
				if($id>0){//Consultar campos del fallo con id_fallo = $id;
					$query = "SELECT * FROM ot_fallos ";
					$query.= "WHERE id_fallo LIKE '".$id."' ";
					$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
					$cant = $result->RecordCount(); //echo $cant; exit;
					if($cant==1){
						$idF = $result->fields['id_fallo']; 
						$tip = $result->fields['tipo']; 
						
						$fec = $result->fields['fecha']; 
						$exp = $expediente;
						$car = $result->fields['caratula']; 
						$mag = $result->fields['magistrados']; 
						$ori = $result->fields['origen']; 
						$obs = $result->fields['observaciones']; 
						$fallo = armarF($idF,$tip,$fec,$exp,$car,$mag,$ori,$obs);
						
						$link = '<a href="#" onclick="modificarF(\''.$idF.'\')">';
						$link.= 'MODIFICAR</a>&nbsp;&nbsp;&nbsp;';
						$link.= '<a href="#" onclick="borrarF(\''.$idF.'\')">';
						$link.= 'ELIMINAR</a>&nbsp;&nbsp;&nbsp;';
						$link.= '<a href="#" onclick="altaS(\''.$idF.'\')">';
						$link.= 'AGREGAR SUMARIO</a>';
						$fallo.= $link."<hr><br>";
					}				
				}
			}
			echo $afectados."@@".$fallo;
		break;
	}	
	$db->Close(); 
	
	
	
}


function armarF($idF,$tip,$fec,$exp,$car,$mag,$ori,$obs){
	$f = "Tipo: ";
	if($tip=="S"){$f.= "Sentencia<br> "; }
	if($tip=="A"){$f.= "Auto<br>"; }
	$f.= "Fecha: ".$fec."<br>";
	$f.= "Expte.: ".$exp."<br>";
	$f.= "Caratula: ".$car."<br>";
	$f.= "Magistrado/s: ".$mag."<br>";
	$f.= "Origen: ".$ori."<br>";
	$f.= "Observaciones: ".$obs."<br>";
	return $f;	
}


function getRealIP(){   
   if( $_SERVER['HTTP_X_FORWARDED_FOR'] != '' ){
      $client_ip =
         ( !empty($_SERVER['REMOTE_ADDR']) ) ?
            $_SERVER['REMOTE_ADDR']
            :
            ( ( !empty($_ENV['REMOTE_ADDR']) ) ?
               $_ENV['REMOTE_ADDR']
               :
               "unknown" );
   
      // los proxys van anadiendo al final de esta cabecera
      // las direcciones ip que van "ocultando". Para localizar la ip real
      // del usuario se comienza a mirar por el principio hasta encontrar
      // una dirección ip que no sea del rango privado. En caso de no
      // encontrarse ninguna se toma como valor el REMOTE_ADDR
   
      $entries = split('[, ]', $_SERVER['HTTP_X_FORWARDED_FOR']);
   
      reset($entries);
      while (list(, $entry) = each($entries)){
         $entry = trim($entry);
         if ( preg_match("/^([0-9]+\.[0-9]+\.[0-9]+\.[0-9]+)/", $entry, $ip_list) ){
            // http://www.faqs.org/rfcs/rfc1918.html
            $private_ip = array(
                  '/^0\./',
                  '/^127\.0\.0\.1/',
                  '/^192\.168\..*/',
                  '/^172\.((1[6-9])|(2[0-9])|(3[0-1]))\..*/',
                  '/^10\..*/');
   
            $found_ip = preg_replace($private_ip, $client_ip, $ip_list[1]);
   
            if ($client_ip != $found_ip)
            {
               $client_ip = $found_ip;
               break;
            }
         }
      }
   }
   else  {
      $client_ip =
         ( !empty($_SERVER['REMOTE_ADDR']) ) ?
            $_SERVER['REMOTE_ADDR']
            :
            ( ( !empty($_ENV['REMOTE_ADDR']) ) ?
               $_ENV['REMOTE_ADDR']
               :
               "unknown" );
   }   
   return $client_ip;
}






/*
if($funcion=="buscarUbi"){
	$unidad = ""; $unidades = "";
	if($dato=="R." OR $dato=="R"){
		$query = "SELECT DISTINCT inventario FROM unidades ";
		$query.= "WHERE ubicacion LIKE 'R.' OR ubicacion LIKE 'R' ";
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$cant = $result->RecordCount(); //echo $total; exit;
		
		$unidades = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidades.= '<div class="dato"><b>En Sala de Lectura existen <span class="rojo">'.$cant.'</span> Unidades. ';
		$unidades.= 'Intente Otra B&uacute;squeda.<b></div>';
		$unidades.= '<div class="dato">&nbsp;&nbsp;</div>';
		echo $unidades;
	}else{//($dato=="R." OR $dato=="R")
		$query = "SELECT * FROM unidades ";
		$query.= "WHERE ubicacion LIKE '".$dato."' ";
		$query.= "OR ubicacion LIKE '".$dato.".' ";
			
		$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$cant = $result->RecordCount(); //echo $total; exit;
		
		if($cant>0){
			while(!$result->EOF){		
			 $inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			 $unidad = armaUnidad('ubicacion',$result,$dato,$db);
			 $unidades.= $unidad;
			 $result->MoveNext();		
			}//while(!$result->EOF)
			echo  normalizar($unidades);
		}else{//($cant > 0)
			$unidades = '<div class="dato">&nbsp;&nbsp;</div>';
			$unidades.= '<div class="dato"><b>Ubicaci&oacute;n <span class="rojo">'.$dato.'</span> Inexistente.<b></div>';
			$unidades.= '<div class="dato">&nbsp;&nbsp;</div>';
			echo $unidades;
		}
		
	}//($dato=="R." OR $dato=="R")
	$db->Close(); 
}


if($funcion=="buscarAut"){
	$unidad = ""; $unidades = ""; //echo "hola"; exit;
	$q = separar($dato,'autor');
	// Buscar inventarios que contienen al autor	
	$query = "SELECT distinct inventario FROM unidades ";
	$query.= $q." ";
	if($desde!="1936"){
		$query.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades WHERE aaaa >= '".$desde."') " ; }
	$query.= "ORDER BY inventario DESC "; //echo $query; exit;
	
	if(!isset($total)){
		$total = 0;
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); //echo $query; exit;
	}
	
	if(!isset($desdefila)){$desdefila=0;}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, $desdefila) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); // echo $cant; exit;
	
	if($cant>0){
		$respuesta=""; $i= $desdefila;
		// Buscar el registro que tiene los datos de la unidad de ese inventario
		while(!$result->EOF){		
			$inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			$queU = "SELECT * FROM unidades ";
			$queU.= "WHERE ubicacion NOT LIKE '' ";
			$queU.= "AND inventario LIKE '".$inventario."' ";
			//echo $queU; exit;
			$resU = $db->Execute($queU) or die("Error: $queU. " . $db->ErrorMsg());
			$datos = explode(" ",$dato); 
			$unidad = armaUnidad('autor',$resU,$datos,$db); 
			//echo "<br>UNIDAD: ".$unidad." FIN UNIDAD<br><br>"; //exit;
			
			$respuesta = armaR($q,$inventario,$datos,$unidad,$db);
			//echo "<br>RESPUESTA: ".$unidad." FIN RESPUESTA<br><br>";
			$i++;
			$navega = '<div class="navega">';
			$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
			$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$navega.= '<a href="#navigation" title="Subir">Subir</a>';
			$navega.= '</div>';
			$navega.= '<div class="dato">&nbsp;&nbsp;</div>';			
			$unidades.= $navega.$respuesta; // echo $unidades; exit;
			$result->MoveNext();		
		}//while(!$result->EOF
		
		$desdefila = $desdefila + $mostrar; //echo $desdefila; exit;
		$unidades = normalizar($unidades);	
		
		echo normalizar($unidades."@@".$total);
		
	}else{//($cant > 0)
		$unidad = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidad.= '<div class="dato"><b>La B&uacute;squeda de Autor con las voces: <span class="rojo">'.$dato.'</span> Result&oacute; Negativa.<b></div>';
		$unidad.= '<div class="dato">&nbsp;&nbsp;</div>';
		echo $unidad;
	}
}


if($funcion=="buscarTit"){
	$unidad = ""; $unidades = ""; //echo "hola"; exit;
	$q = separar($dato,'titulo');
	// Buscar inventarios que contienen al autor	
	$query = "SELECT distinct inventario FROM unidades ";
	$query.= $q." ";
	if($desde!="1936"){
		$query.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades WHERE aaaa >= '".$desde."') " ; }
	$query.= "ORDER BY inventario DESC "; //echo $query; exit;
	
	if(!isset($total)){
		$total = 0;
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); //echo $query; exit;
	}
	
	if(!isset($desdefila)){$desdefila=0;}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, $desdefila) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); // echo $cant; exit;
	
	if($cant>0){
		$respuesta=""; $i= $desdefila;
		// Buscar el registro que tiene los datos de la unidad de ese inventario
		while(!$result->EOF){		
			$inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			$queU = "SELECT * FROM unidades ";
			$queU.= "WHERE ubicacion NOT LIKE '' ";
			$queU.= "AND inventario LIKE '".$inventario."' ";
			$resU = $db->Execute($queU) or die("Error: $queU. " . $db->ErrorMsg());
			$datos = explode(" ",$dato); 
			$unidad = armaUnidad('titulo',$resU,$datos,$db); 
			
			$respuesta = armaR($q,$inventario,$datos,$unidad,$db);
			
			$i++;
			$navega = '<div class="navega">';
			$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
			$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$navega.= '<a href="#navigation" title="Subir">Subir</a>';
			$navega.= '</div>';
			$navega.= '<div class="dato">&nbsp;&nbsp;</div>';			
			$unidades.= $navega.$respuesta; // echo $unidades; exit;
			$result->MoveNext();		
		}//while(!$result->EOF
		
		$desdefila = $desdefila + $mostrar; //echo $desdefila; exit;
		$unidades = normalizar($unidades);	
		
		echo normalizar($unidades."@@".$total);
		
	}else{//($cant > 0)
		$unidad = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidad.= '<div class="dato"><b>La B&uacute;squeda por T&iacute;tulo con las voces: <span class="rojo">'.$dato.'</span> Result&oacute; Negativa.<b></div>';
		$unidad.= '<div class="dato">&nbsp;&nbsp;</div>';
		echo $unidad;
	}
}

if($funcion=="buscarTem"){
	$unidad = ""; $unidades = ""; //echo "hola"; exit;
	$q = separar($dato,'tema');
	// Buscar inventarios que contienen al autor	
	$query = "SELECT distinct inventario FROM unidades ";
	$query.= $q." ";
	if($desde!="1936"){
		$query.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades WHERE aaaa >= '".$desde."') " ; }
	$query.= "ORDER BY inventario DESC ";//echo $query; exit;
	
	if(!isset($total)){
		$total = 0;
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); //echo $query; exit;
	}
	
	if(!isset($desdefila)){$desdefila=0;}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, $desdefila) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); // echo $cant; exit;
	
	if($cant>0){
		$respuesta=""; $i= $desdefila;
		// Buscar el registro que tiene los datos de la unidad de ese inventario
		while(!$result->EOF){		
			$inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			$queU = "SELECT * FROM unidades ";
			$queU.= "WHERE ubicacion NOT LIKE '' ";
			$queU.= "AND inventario LIKE '".$inventario."' ";
			$resU = $db->Execute($queU) or die("Error: $queU. " . $db->ErrorMsg());
			$datos = explode(" ",$dato); 
			$unidad = armaUnidad('tema',$resU,$datos,$db); 
			
			$respuesta = armaR($q,$inventario,$datos,$unidad,$db);
			
			$i++;
			$navega = '<div class="navega">';
			$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
			$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$navega.= '<a href="#navigation" title="Subir">Subir</a>';
			$navega.= '</div>';
			$navega.= '<div class="dato">&nbsp;&nbsp;</div>';			
			$unidades.= $navega.$respuesta; // echo $unidades; exit;
			$result->MoveNext();		
		}//while(!$result->EOF
		
		$desdefila = $desdefila + $mostrar; //echo $desdefila; exit;
		$unidades = normalizar($unidades);	
		
		echo normalizar($unidades."@@".$total);
		
	}else{//($cant > 0)
		$unidad = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidad.= '<div class="dato"><b>La B&uacute;squeda por Tema con las voces: <span class="rojo">'.$dato.'</span> Result&oacute; Negativa.<b></div>';
		$unidad.= '<div class="dato">&nbsp;&nbsp;</div>';
		echo $unidad;
	}
}

if($funcion=="buscarTod"){
	$unidad = ""; $unidades = ""; 	
	$q = separar($dato,'todo');
	
	// Buscar inventarios que contienen al autor titulo y tema	
	$query = "SELECT distinct inventario FROM unidades ";
	$query.= $q." ";
	if($desde!="1936"){
		$query.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades WHERE aaaa >= '".$desde."') " ; }
		$query.= "ORDER BY inventario DESC "; 
	if(!isset($total)){
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); // echo $query."<br>"; //exit;
	}
			
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, $desdefila) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); // echo $cant; exit;
	
	if($cant>0){
		$respuesta=""; $i= $desdefila;
		// Buscar el registro que tiene los datos de la unidad de ese inventario
		while(!$result->EOF){		
			$inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			$queU = "SELECT * FROM unidades ";
			$queU.= "WHERE inventario LIKE '".$inventario."' ";  
			$queU.= "AND ubicacion NOT LIKE '' "; //echo $queU; //exit;
			$resU = $db->Execute($queU) or die("Error: $queU. " . $db->ErrorMsg());
			$datos = explode(" ",$dato); 
			$unidad = armaUnidad('todo',$resU,$datos,$db); 
			
			$respuesta = armaR($q,$inventario,$datos,$unidad,$db);
			
			$i++;
			$navega = '<div class="navega">';
			$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
			$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$navega.= '<a href="#navigation" title="Subir">Subir</a>';
			$navega.= '</div>';
			$navega.= '<div class="dato">&nbsp;&nbsp;</div>';			
			$unidades.= $navega.$respuesta; // echo $unidades; exit;
			$result->MoveNext();		
		}//while(!$result->EOF
		$desdefila = $desdefila + $mostrar; //echo $desdefila; exit;
		echo  normalizar($unidades."@@".$total);
	}else{//($cant > 0)
		$unidad = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidad.= '<div class="dato"><b>La B&uacute;squeda con las voces: <span class="rojo">'.$dato.'</span> Result&oacute; Negativa.<b></div>';
		$unidad.= '<div class="dato">&nbsp;&nbsp;</div>';
		echo $unidad;
	}
}


if($funcion=="buscarSal"){
	$unidad = ""; $unidades = ""; 	
	$q = separar($dato,'sala');
	
	// Buscar inventarios que contienen al autor	
	$query = "SELECT distinct inventario FROM unidades ";
	$query.= $q." ";
	if($desde!="1936"){
		$query.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades WHERE aaaa >= '".$desde."') " ; }
	$query.= "ORDER BY inventario DESC ";  //echo $query."<br>"; exit;
	if(!isset($total)){
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); // echo $query."<br>"; //exit;
	}
			
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, $desdefila) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); // echo $cant; exit;
	
	if($cant>0){
		$respuesta=""; $i= $desdefila;
		// Buscar el registro que tiene los datos de la unidad de ese inventario
		while(!$result->EOF){		
			$inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			$queU = "SELECT * FROM unidades ";
			$queU.= "WHERE inventario LIKE '".$inventario."' ";  
			$queU.= "AND ubicacion NOT LIKE '' "; //echo $queU; //exit;
			$resU = $db->Execute($queU) or die("Error: $queU. " . $db->ErrorMsg());
			$datos = explode(" ",$dato); 
			$unidad = armaUnidad('sala',$resU,$datos,$db); 
			
			$respuesta = armaR($q,$inventario,$datos,$unidad,$db);
			
			$i++;
			$navega = '<div class="navega">';
			$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
			$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$navega.= '<a href="#navigation" title="Subir">Subir</a>';
			$navega.= '</div>';
			$navega.= '<div class="dato">&nbsp;&nbsp;</div>';			
			$unidades.= $navega.$respuesta; // echo $unidades; exit;
			$result->MoveNext();		
		}//while(!$result->EOF
		$desdefila = $desdefila + $mostrar; //echo $desdefila; exit;
		echo  normalizar($unidades."@@".$total);
	}else{//($cant > 0)
		$unidad = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidad.= '<div class="dato"><b>La B&uacute;squeda con las voces: <span class="rojo">'.$dato.'</span> Result&oacute; Negativa.<b></div>';
		$unidad.= '<div class="dato">&nbsp;&nbsp;</div>';
		echo $unidad;
	}
}

if($funcion=="buscarBib"){
	$unidad = ""; $unidades = ""; 	
	$q = separar($dato,'bibli');
	
	// Buscar inventarios que contienen al autor	
	$query = "SELECT distinct inventario FROM unidades ";
	$query.= $q." ";
	if($desde!="1936"){
		$query.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades WHERE aaaa >= '".$desde."') " ; }
	$query.= "ORDER BY inventario DESC ";  //echo $query."<br>"; exit;
	if(!isset($total)){
		$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
		$total = $result->RecordCount(); // echo $query."<br>"; //exit;
	}
			
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	// get 5 rows, starting from row 0
	$result = $db->SelectLimit($query, $mostrar, $desdefila) or die("Error:  $query. " . $db->ErrorMsg());	
	$cant = $result->RecordCount(); // echo $cant; exit;
	
	if($cant>0){
		$respuesta=""; $i= $desdefila;
		// Buscar el registro que tiene los datos de la unidad de ese inventario
		while(!$result->EOF){		
			$inventario = $result->fields['inventario']; //echo $inventario.'<br>'; 
			$queU = "SELECT * FROM unidades ";
			$queU.= "WHERE inventario LIKE '".$inventario."' ";  
			$queU.= "AND ubicacion NOT LIKE '' "; //echo $queU; //exit;
			$resU = $db->Execute($queU) or die("Error: $queU. " . $db->ErrorMsg());
			$datos = explode(" ",$dato); 
			$unidad = armaUnidad('bibli',$resU,$datos,$db); 
			
			$respuesta = armaR($q,$inventario,$datos,$unidad,$db);
			
			$i++;
			$navega = '<div class="navega">';
			$navega.= 'Resultado:&nbsp;'.$i.'&nbsp;de&nbsp;'.$total;
			$navega.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
			$navega.= '<a href="#navigation" title="Subir">Subir</a>';
			$navega.= '</div>';
			$navega.= '<div class="dato">&nbsp;&nbsp;</div>';			
			$unidades.= $navega.$respuesta; // echo $unidades; exit;
			$result->MoveNext();		
		}//while(!$result->EOF
		$desdefila = $desdefila + $mostrar; //echo $desdefila; exit;
		echo  normalizar($unidades."@@".$total);
	}else{//($cant > 0)
		$unidad = '<div class="dato">&nbsp;&nbsp;</div>';
		$unidad.= '<div class="dato"><b>La B&uacute;squeda con las voces: <span class="rojo">'.$dato.'</span> Result&oacute; Negativa.<b></div>';
		$unidad.= '<div class="dato">&nbsp;&nbsp;</div>';
		echo $unidad;
	}
}

function armaT($rst,$canT){
	$t=0; $naveg=""; $temas=""; $linea="";
	//echo $canT; exit;
	while(!$rst->EOF){
		$mfnT = $rst->fields['mfn']; 
		$autT = $rst->fields['autor']; $autT = trim($autT);
		$titT = $rst->fields['titulo']; $titT = trim($titT); 
		$obsT = $rst->fields['observaciones']; $obsT = trim($obsT);
		$temT = $rst->fields['tema_referencia']; $temT = trim($temT);
		$pagT = $rst->fields['pagina']; $pagT = trim($pagT);
		
		$t++;
		$naveg = '<div class="navega">';
		$naveg.= 'Tema:&nbsp;'.$t.'&nbsp;de&nbsp;'.$canT;
		$naveg.= '&nbsp;&nbsp;|&nbsp;&nbsp;';
		$naveg.= '<a href="#navigation" title="Subir">Subir</a>';
		$naveg.= '</div>';
		$naveg.= '<div class="dato">&nbsp;&nbsp;</div>';
		
		$temas.= $naveg;
		if($titT!=""){$temas.= '<div class="dato">'.normalizar(strtoupper($titT)).'</div>';	}
		if($temT!=""){$temas.= '<div class="dato"><label class="eti">Tema:&nbsp;</label>'.normalizar(ucwords($temT)).'</div>'; }
		if($obsT!=""){$temas.= '<div class="dato"><label class="eti">Observaciones:&nbsp;</label>'.normalizar($obsT).'</div>'; }
		if($autT!=""){
			$link = "";							
			//Separar Autores
			$vAu = explode(";",$autT);
			$lon = count($vAu); 
			if($lon==1){$vAu = explode("-",$autT); $lon = count($vAu); } // caso de separación de autor con guión y  no con punto y coma
			
			for($j=0;$j<$lon;$j++){
				$au = $vAu[$j]; 
				$au = trim($au); 
				
				//Sacar punto final de los autores
				$pos = strripos($au,'.');
				if ($pos === false) {} 
				else{$pos2 = strlen($au);
					if($pos = $pos2){$au=substr($au, 0, -1);}
				}
				//quitar posibles comas dentro de autor ej. Eluani Comelli, Amira quedaría Eluani Comelli Amira
				$au = ereg_replace( chr(ord(",")), "", $au );
								
				$link.= '<a href="error.php" onclick="limpiar();buscar(\'autor\',\'';
				$link.= addslashes(sinacentos($au)); 
				$link.= '\',\'1936\'); return false; ">';
				$link.= normalizar($au); 
			  	$link.= '</a>&nbsp;|&nbsp;'; //echo $link; exit;
			}//for
			$linea = '<label class="eti">Autor:&nbsp;</label>';
			$linea.= $link;		
		}//($autT!="")
		if($pagT!=""){$linea.= '<label class="eti">P&aacute;gina:&nbsp;</label>'.$pagT;	}
		if($linea!=""){$temas.='<div class="dato">'.$linea.'</div>'; }  
		$temas.='<div class="dato">&nbsp;&nbsp;</div>'; //echo $temas; exit;
		$rst->MoveNext();
	}//while(!$rst->EOF)
	
	return $temas;	
}

function armaR($q,$inventario,$datos,$unidad,$db){	
	$resps="";
	//Buscar si hay algún temario, dentro de la unidad, escrito por el autor
	$queA = "SELECT autor, titulo, tema_referencia, pagina, observacion, ubicacion ";
	$queA.= "FROM unidades ";
	$queA.= $q." ";
	$queA.= "AND inventario LIKE '".$inventario."' ";
	$queA.= "AND (ubicacion LIKE '' OR ubicacion IS NULL) ";
	$queA.= "ORDER BY inventario, pagina ASC "; //echo $queA; exit;
	$resA = $db->Execute($queA) or die("Error: $queA. " . $db->ErrorMsg());
	$cantA = $resA->RecordCount();
	
	if($cantA>0){
		while(!$resA->EOF){ 
			$autR = $resA->fields['autor']; $autR = trim($autR);
			$titR = $resA->fields['titulo']; $titR = trim($titR);
			$obsR =	$resA->fields['observacion']; $obsR = trim($obsR);
			$temR = $resA->fields['tema_referencia']; $temR = trim($temR);
			$pagR = $resA->fields['pagina']; $pagR = trim($pagR);
			
			if($autR!=""){$A= strtoupper($autR); } //A= autor resaltado
			if($titR!=""){$Ti=strtoupper($titR); } //Ti= titulo resaltado
			if($temR!=""){$Te = ucwords($temR); }//Te= tema resaltado	
			
	  //Resaltado		
	  		//sacar posibles slashes de los datos					
			
			foreach($datos as $d){
				if($d!="la"){
					$d = stripslashes($d);
					$d = preg_quote($d); 
					if($titR!=""){$Ti= preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti); }			
					if($autR!=""){$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A); }
					if($temR!=""){$Te= preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te); }
				}			
			}						
	  //Fin Resaltado	  
			$resp = "";
			if($titR!=""){$resp.= '<div class="dato" style="padding-left:15px; font-size:80%; "><b>* '.$Ti.'</b></div>';} 
			if($autR!=""){$resp.= '<div class="dato" style="padding-left:25px; font-size:90%; "><label class="eti">Autor:&nbsp;</label>'.$A.'</div>'; }
			if($temR!=""){$resp.= '<div class="dato" style="padding-left:25px; font-size:90%; "><label class="eti">Tema:&nbsp;</label>'.$Te.'</div>';} 
			if($obsR!=""){$resp.= '<div class="dato" style="padding-left:25px; font-size:90%; "><label class="eti">Observaciones:&nbsp;</label>'.$obsR.'</div>';} 
			if($pagR!=""){$resp.= '<div class="dato" style="padding-left:25px; font-size:90%; "><label class="eti">P&aacute;g:&nbsp;</label>'.$pagR.'</div>';}			
			$resps.= $resp;		
			$resA->MoveNext();
		}//while(!$rst->EOF)
		return $unidad.$resps.'<div class="dato" >&nbsp;</div>';
	}else{//($cantA>0)		
		return $unidad;
	}//($cantA>0)	
}


function armaUnidad($campo,$rst,$datos,$db){		
	$tipo = ""; $uni=""; $fila="";
	
	$mfnU = $rst->fields['mfn'];
    $inventarioU = $rst->fields['inventario']; 
	$tituloU = $rst->fields['titulo']; $tituloU = strtoupper($tituloU); //echo $tituloU;
	$autorU = $rst->fields['autor']; $autor = strtoupper($autorU);
	$temaU = $rst->fields['tema_referencia']; $temaU = ucwords($temaU);
	//$paginaU = $rst->fields['pagina'];
	$paginasU = $rst->fields['paginas'];
	$editorialU = $rst->fields['editorial']; $editorialU = ucwords($editorialU);
	$tomoU = $rst->fields['tomo'];
	$revistaU = $rst->fields['revista'];
	$edicionU = $rst->fields['edicion'];
	$aaaaU = $rst->fields['aaaa'];
	$ubicacionU = trim($rst->fields['ubicacion']); $ubicacionU = strtoupper($ubicacionU); // echo "ubicacion: ".$ubicacionU."<br>";
	$estadoU = $rst->fields['estado'];
		  
// ******************************************************************
// DUPLICADOS	
// ******************************************************************
	$inventarioD="";  $vmfs=""; $duplicados="";
	// Buscar mfn mínimo de ese inventario
	$queryD = "SELECT mfn, inventario, repetido, relaciona_a  FROM unidades ";
	$queryD.= "WHERE mfn=(SELECT MIN(mfn) FROM unidades ";
	$queryD.= "WHERE inventario LIKE '".$inventarioU."') "; 
	$resultD = $db->Execute($queryD) or die("Error: $queryD. " . $db->ErrorMsg());				
	$inventarioD = $resultD->fields['inventario']; 
	$repetidoD = $resultD->fields['repetido']; $repetidoD = strtolower($repetidoD);
	$repD = $repetidoD;
	$relacionaD = $resultD->fields['relaciona_a'];
	$relD = $relacionaD;
		  
	if($repetidoD=="s" OR $relacionaD > 0){//echo "repetidoD: ".$repetidoD." relacionaD: ".$relacionaD; exit;  	
	  $continua="si"; 			
	  do{//Recorrer hacia abajo
		  $queD = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
		  $queD.= "WHERE inventario LIKE '".$relD."' ";		 //echo $que; exit;
		  $resD = $db->Execute($queD) or die("Error: $queD. " . $db->ErrorMsg());								
		  $mfnD = $resD->fields['mfn'];
		  $invD = $resD->fields['inventario'];
		  $repD = $resD->fields['repetido']; $repD = strtolower($repD);
		  $relD = $resD->fields['relaciona_a'];				
		  if($invD=="0" OR $invD==""){$invD=""; }
		  else{
			  if($vmfs==""){$vmfs = $mfnD; }
			  else{$vmfs.= " ".$mfnD; }
		  }				
		  if($repD=="s" OR $relD > 0){$continua = "si";}
		  else{$continua = "no"; } 									
		}while($continua=="si");			  
	}//($repetidoD=="s" OR $relacionaD > 0)	  	  
		  
	if($repetidoD=="s" OR $relacionaD > 0){
	  $continua="si"; 			
	  do{// Recorrer hacia arriba
		  $queD = "SELECT mfn, inventario, repetido, relaciona_a FROM unidades ";
		  $queD.= "WHERE relaciona_a LIKE '".$inventarioD."' "; 
		  $resD = $db->Execute($queD) or die("Error: $queD. " . $db->ErrorMsg());								
		  $mfnD = $resD->fields['mfn'];
		  $inventarioD = $resD->fields['inventario'];
		  $repD = $resD->fields['repetido']; $repD = strtolower($repD);
		  $relD = $resD->fields['relaciona_a'];					
		  if($inventarioD=="0" OR $inventarioD==""){$inventarioD=""; }
		  else{
			  if($vmfs==""){$vmfs = $mfnD; }
			  else{$vmfs.= " ".$mfnD; }
		  }				
		  if($repD=="s" OR $relD > 0){$continua = "si";}
		  else{$continua = "no"; } 											
	  }while($continua=="si");			  
	}//($repetidoD=="s" OR $relacionaD > 0)		  
		
	if($repetidoD=="s" OR $relacionaD > 0){//echo "repetidoD: ".$repetidoD." relacionaD: ".$relacionaD; exit;  	
		$vmfs = trim($vmfs);
		$v_mf = explode(" ",$vmfs);
		$count = count($v_mf);
		//foreach ($v_mf as $key => $val){echo "v_mf[" . $key . "] = " . $val . "\n"; } exit;
		
		for($j=0;$j<$count;$j++){
		  $mfnD = $v_mf[$j];
		  if($mfnD!=$mfnU){
			  $queD = "SELECT inventario, estado, ubicacion FROM unidades ";
			  $queD.= "WHERE mfn LIKE '".$mfnD."' ";
			  $resD = $db->Execute($queD) or die("Error:  $que. " . $db->ErrorMsg());
			  $invD = $resD->fields['inventario'];
			  $estD = $resD->fields['estado'];
			  $ubiD = $resD->fields['ubicacion'];
			  $duplicado = linkDuplicado($invD,$mfnD,$estD,$ubiD);
			  $duplicados.= $duplicado;
		  }
		}//end for  			  
	  }//($repetido=="s" OR $relaciona_a > 0)
// FIN Duplicados			
		
	if($ubicacionU=="R" OR $ubicacionU=="R."){$tipo = "REVISTA"; }
	else{$tipo = "LIBRO"; }
		
	if($campo=="inventario" OR $campo=="ubicacion"){
		$uni.= '<div class="tipo">'.$tipo.'</div>';
		if($tituloU!=""){$uni.= '<div class="titulo">'.$tituloU.'</div>'; }
		if($autorU!=""){$uni.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$autorU.'</div>'; }
		if($temaU!=""){$uni.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.$temaU.'</div>'; }
		if($duplicados!=""){$uni.= '<div class="dato"><label class="eti">Duplicados</label><br>'.$duplicados.'</div>';}		
		
		if($inventarioU!=""){
			if($campo=="inventario"){
				$fila.= '<label class="eti">Inv.:&nbsp;</label>'.$inventarioU.'&nbsp;|&nbsp;';
			}else{	
				if($campo=="ubicacion"){
					$fila.= '<label class="eti">Inv.:&nbsp;</label>';
					$fila.= '<a href="error.php" onclick="limpiar(); buscar(\'inventario\',\''.$inventarioU.'\',\'1936\',\'\'); return false; ">'.$inventarioU.'</a>&nbsp;|&nbsp;';				
				}
			}		
		}
		
		if($aaaaU!="" AND $aaaaU!="0000"){$fila.='<label class="eti">A&ntilde;o:&nbsp;</label>'.$aaaaU.'&nbsp;|&nbsp;';}
		if($editorialU!=""){$fila.= '<label class="eti">Editorial:&nbsp;</label>'.$editorialU.' | ';}
		if($revistaU!=""){$fila.= '<label class="eti">Revista:&nbsp;</label>'.$revistaU.' | ';}
		if($edicionU!=""){$fila.= '<label class="eti">Edici&oacute;n:&nbsp;</label>'.$edicionU.' | ';}	
		if($tomoU!=""){$fila.= '<label class="eti">Tomo:&nbsp;</label>'.$tomoU.' | ';}
		if($paginasU!=""){$fila.='<label class="eti">P&aacute;gs.:&nbsp;</label>'.$paginasU.' | ';}
		
		if($ubicacionU=="R" OR $ubicacionU=="R."){
			$fila.='<label class="eti">Ubica.:&nbsp;</label><b>Sala de Lectura</b>';
		}else{//($ubicacionU=="R" OR $ubicacionU=="R."
			if($ubicacionU!=""){
				if($campo=="inventario"){
					$fila.= '<label class="eti">Ubica.:&nbsp;</label>';
					$fila.= '<a href="error.php" onclick="limpiar(); buscar(\'ubicacion\',\''.$ubicacionU.'\',\'1936\',\'\'); return false; ">'.$ubicacionU.'</a> | ';
				}else{
					$fila.='<label class="eti">Ubica.:&nbsp;</label><b>'.$ubicacionU.'</b>';
				}				
			}//($ubicacionU!="")
		}//($ubicacionU=="R" OR $ubicacionU=="R."		

	}else{	//($campo=="inventario" OR $campo=="ubicacion")
		$Ti = $tituloU;
		$A = $autorU;
		$Te = $temaU;
  //Resaltado							
		foreach($datos as $d){
			$d = preg_quote($d); 
			if($d!="la"){
				$Ti= preg_replace("/($d)/i", '<span class="fondoTi">\1</span>', $Ti); //Ti= titulo resaltado
				//echo $Ti."<br>"; 	
				$A = preg_replace("/($d)/i", '<span class="fondoA">\1</span>', $A); //A= autor resaltado	
				//echo $Ti."<br>".$A; exit;	
				$Te= preg_replace("/($d)/i", '<span class="fondoTe">\1</span>', $Te); //Te= tema resaltado
				//echo $Ti."<br>".$A."<br>".$Te; exit;	
			}
		}				
   //Fin Resaltado	
		$uni.= '<div class="dato" style="font-size:80%; "><span class="verde">'.$tipo.'</span></div>';		
		if($tituloU!=""){$uni.= '<div class="dato">'.$Ti.'</div>'; }
		if($autorU!=""){$uni.= '<div class="dato"><label class="eti">Autor:&nbsp;&nbsp;</label>'.$A.'</div>'; }
		if($temaU!=""){$uni.= '<div class="dato"><label class="eti">Tema:&nbsp;&nbsp;</label>'.$Te.'</div>'; }
		if($duplicados!=""){$uni.= '<div class="dato"><label class="eti">Duplicados</label><br>'.$duplicados.'</div>';}
		
		if($inventarioU!=""){
			$fila.= '<label class="eti">Inv.:&nbsp;</label><a href="error.php" onclick="limpiar(); buscar(\'inventario\',\''.$inventarioU.'\',\'1936\'); return false; ">'.$inventarioU.'</a> | ';
		}
		if($aaaaU!="" AND $aaaaU!="0000"){$fila.='<label class="eti">A&ntilde;o:&nbsp;</label>'.$aaaaU.' | ';}
		if($editorialU!=""){$fila.= '<label class="eti">Editorial:&nbsp;</label>'.$editorialU.' | ';}
		if($revistaU!=""){$fila.= '<label class="eti">Revista:&nbsp;</label>'.$revistaU.' | ';}
		if($edicionU!="" AND $edicionU!="0"){$fila.= '<label class="eti">Edici&oacute;n:&nbsp;</label>'.$edicionU.' | ';}
		if($tomoU!=""){$fila.= '<label class="eti">Tomo:&nbsp;</label>'.$tomoU.' | ';}
		if($paginasU!="" AND $paginasU!="0"){$fila.='<label class="eti">P&aacute;gs.:&nbsp;</label>'.$paginasU.' | ';}
		if($ubicacionU=="R" OR $ubicacionU=="R."){
			$fila.='<label class="eti">Ubica.:&nbsp;</label><b>Sala de Lectura</b>';
		}else{
			$fila.='<label class="eti">Ubica.:&nbsp;</label><a href="error.php" onclick="limpiar(); buscar(\'ubicacion\',\''.$ubicacionU.'\',\'1936\'); return false; ">'.$ubicacionU.'</a> | ';
		}			
	}
	$fila = '<div class="dato">'.$fila.'</div>';
	$fila.= '<div class="dato">&nbsp;&nbsp;</div>';
	return $uni.$fila;
}

function linkDuplicado($in,$mf,$est,$ubi){	
	switch($est){
		case "d": $estado = "Disponible"; break;
		case "p": $estado = "Prestado"; break;
		case "b": $estado = "Baja"; break;
		default: $estado=""; break;
	}
	$link = '&nbsp;&nbsp;&nbsp;<a href="error.php" onclick="limpiar(); buscar(\'inventario\',\''.$in.'\',\'1936\',\'\'); return false; ">Inv.: '.$in.'</a>';
	$link.= '&nbsp;-&nbsp;<a href="error.php" onclick="limpiar(); buscar(\'ubicacion\',\''.$ubi.'\',\'1936\',\'\'); return false; ">Ubicaci&oacute;n: '.$ubi.'</a><br> ';	
	return $link;	
}

function separar($s,$c){//$s= string, cadena; $c=campo para armar sql	
	$s = trim($s);
	$que = '  ';
	$por = ' ';
	while(strpos($s,"  ")){$s= str_replace($que,$por,$s); }
	$v = explode(" ",$s);
	$ln = count($v);
	$sql = "";	
	switch($c){
		case "autor":
		  $sql.= "WHERE (autor LIKE '".$v[0]."%' OR autor LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= "AND ";
			$sql.= "(autor LIKE '".$v[$i]."%' OR autor LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "titulo": 
		  $sql.= "WHERE (titulo LIKE '".$v[0]."%' OR titulo LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= " AND ";
			$sql.= "(titulo LIKE '".$v[$i]."%' OR titulo LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "tema": 
          $sql.= "WHERE (tema_referencia LIKE '".$v[0]."%' OR tema_referencia LIKE '% ".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
		  	$sql.= " AND ";
			$sql.= "(tema_referencia LIKE '".$v[$i]."%' OR tema_referencia LIKE '% ".$v[$i]."%') ";
		  }
		break;
		case "todo":
		  $sql.= "WHERE (CONCAT";
		  $sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
			$sql.= "AND (CONCAT";
			$sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[$i]."%') ";			
		  }//for		
		break;
		case "sala":
		  $sql.= "WHERE (CONCAT";
		  $sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
			$sql.= "AND (CONCAT";
			$sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[$i]."%') ";			
		  }//for	
		  $sql.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades ";
		  $sql.= "WHERE ubicacion LIKE 'R%') ";	
		break;
		case "bibli":
		  $sql.= "WHERE (CONCAT";
		  $sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[0]."%') ";
		  for($i=1;$i<$ln;$i++){
			$sql.= "AND (CONCAT";
			$sql.= "(autor,titulo,tema_referencia) LIKE '%".$v[$i]."%') ";			
		  }//for	
		  $sql.= "AND inventario IN(SELECT DISTINCT inventario FROM unidades ";
		  $sql.= "WHERE ubicacion > 0) ";	
		break;
	} //echo $sql; exit;		
	return $sql;
}


function normalizar($str){
  
    # Bullets, dashes, and trademarks
    $str = ereg_replace( chr(149), "&#8226;", $str );    # bullet •
    $str = ereg_replace( chr(150), "&ndash;", $str );    # en dash
    $str = ereg_replace( chr(151), "&mdash;", $str );    # em dash
    $str = ereg_replace( chr(153), "&#8482;", $str );    # trademark
    $str = ereg_replace( chr(169), "&copy;", $str );    # copyright mark
    $str = ereg_replace( chr(174), "&reg;", $str );        # registration mark
	
	$ent = array(
    'á' => '&aacute;',
    'Á' => '&Aacute;',
    'é' => '&eacute;',
    'É' => '&Eacute;',
    'í' => '&iacute;',
    'Í' => '&Iacute;',
    'ó' => '&oacute;',
    'Ó' => '&Oacute;',
	'ö' => '&ouml;',
	'Ö' => '&Ouml;',
    'ú' => '&uacute;',
    'Ú' => '&Uacute;',
	'ü' => '&uuml;',
	'Ü' => '&Uuml;',
    'ñ' => '&ntilde;',
    'Ñ' => '&Ntilde;',
    '°' => '&deg;',
	'¿' => '&iquest;',	
	'-' => '&ndash;',
	'-' => '&mdash;',
	'-' => '&minus;',    
);
	$str = strtr($str, $ent);		
    return $str;
}


function sinacentos($str){
  	$ent = array(
    	'á' => 'a',
    	'Á' => 'A',
    	'é' => 'e',
    	'É' => 'E',
    	'í' => 'i',
    	'Í' => 'I',
    	'ó' => 'o',
    	'Ó' => 'O',
		'ö' => 'o',
		'Ö' => 'O;',
   		'ú' => 'u',
    	'Ú' => 'U',
		'ü' => 'u',
		'Ü' => 'U;',
		/*
    	'ñ' => '&ntilde;',
    	'Ñ' => '&Ntilde;',
		
    
);
	$str = strtr($str, $ent);		
    return $str;
}*/
?>