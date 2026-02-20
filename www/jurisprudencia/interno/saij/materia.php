<?php //phpinfo(); exit;
error_reporting(E_ALL);
?>
<?php 
$file = "/dat/www2/jurisprudencia/interno/saij/funciones/romy.txt";

/* Obtener las estadísticas de un fichero */
$estadísticas = stat($file);

/*
 * Imprime el momento de acceso del fichero,
 * esto es lo mismo que llamar a fileatime()
 */
echo 'Momento de acceso: ' . $estadísticas['atime'];

/*
 * Imprime el momento de modificación del fichero,
 * esto es lo mismo que llamar a filemtime()
 */
echo 'Momento de modificación: ' . $estadísticas['mtime'];

/* Imprime el número de dispositivo */
echo 'Número de dispositivo: ' . $estadísticas['dev']; exit;
?>
<?php
$file = "/dat/www2/jurisprudencia/interno/saij/funciones/romy.txt";
//echo realpath($file); 


$ch = curl_init($file);

curl_setopt($ch, CURLOPT_NOBODY, true);
curl_exec($ch);
$retcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
// $retcode >= 400 -> not found, $retcode = 200, found.
curl_close($ch); exit;
?>
<?php
/*
error_reporting(E_ALL);
$fichero = 'romy.txt';
// EJEMPLO 1
// Abre el fichero para obtener el contenido existente
//$actual = file_get_contents($fichero); echo $actual; exit;
// Añade una nueva persona al fichero
//$actual .= "John Smith\n";
// Escribe el contenido al fichero
//file_put_contents($fichero, $actual);
// EJEMPLO 2 
$persona = "John Smith\n";
// Escribir los contenidos en el fichero,
// usando la bandera FILE_APPEND para añadir el contenido al final del fichero
// y la bandera LOCK_EX para evitar que cualquiera escriba en el fichero al mismo tiempo
echo file_put_contents($fichero, $persona, FILE_APPEND | LOCK_EX);
echo "fin";
exit;
*/
?>
<?php
/*
echo is__writable("romy.txt");

exit;
function is__writable($path) {
$path = realpath($path);
echo $path."<br>"; //exit;
//will work in despite of Windows ACLs bug
//NOTE: use a trailing slash for folders!!!
//see http://bugs.php.net/bug.php?id=27609
//see http://bugs.php.net/bug.php?id=30931

    if ($path{strlen($path)-1}=='/') // recursively return a temporary file path
        return is__writable($path.uniqid(mt_rand()).'.tmp');
    else if (is_dir($path))
        return is__writable($path.'/'.uniqid(mt_rand()).'.tmp');
    // check tmp file for read/write capabilities
    $rm = file_exists($path); if($rm!=""){ echo "<br> $rm <br>";  }//exit;
    $f = fopen($path, 'a'); //echo $f; exit;
    if ($f===false)
        return false;
    fclose($f);
    if (!$rm)
        unlink($path);
    return true;
}*/
?>
<?php
/*
// Una sencilla función usada para comparar los resultados de abajo
function síno($expresión)
{
    return($expresión ? 'Sí' : 'No');
}

// Obtiene la ruta de php.ini usando la función
// php_ini_loaded_file() disponible a partir de PHP 5.2.4
$ruta_ini = php_ini_loaded_file();
echo "<br>ruta_ini: ".$ruta_ini."<br>";

// Analizar php.ini
$ini = parse_ini_file($ruta_ini);

// Imprime y compara los valores, observe que al usar get_cfg_var()
// se obtendrán aquí los mismos resultados de análisis y carga
echo '(analizado) magic_quotes_gpc = ' . síno($ini['magic_quotes_gpc']) . PHP_EOL;
echo '(cargado) magic_quotes_gpc = ' . síno(get_cfg_var('magic_quotes_gpc')) . PHP_EOL;
exit;
*/
?>
<?php
/*
function mkperms($perms, $return_as_string = false, $filename = '') {
    $perms = explode(',', $perms);
    $generated = array('u'=>array(),'g'=>array(),'o'=>array());
    if(!empty($filename)) {
        $fperms = substr(decoct(fileperms($filename)), 3); // Credits to jchris dot fillionr at kitware dot com
       // Fill array $generated
        $fperms = str_split($fperms);
        $fperms['u'] = $fperms[0]; unset($fperms[0]);
        $fperms['g'] = $fperms[1]; unset($fperms[1]);
        $fperms['o'] = $fperms[2]; unset($fperms[2]);
        foreach($fperms as $key=>$fperm) {
            if($fperm >= 4) {
               $generated[$key]['r'] = true;
               $fperm -= 4;
            }
            if($fperm >= 2) {
               $generated[$key]['w'] = true;
               $fperm -= 2;
            }
            if($fperm >= 1) {
               $generated[$key]['x'] = true;
               $fperm--;
            }
        }
    }
    foreach($perms as $perm) {
         if(!preg_match('#^([ugo]*)([\+=-])([rwx]+|[\-])$#i', $perm, $matches)) {
             trigger_error('Wrong input format for mkperms'); return 0644;
             // Wrong format => generate default
         }
         $targets = str_split($matches[1]);
         $addrem = $matches[2];
         $perms_ = str_split($matches[3]);
         $fromTheLoop = 0; // To make sure we clear it only once for direct affectation
         foreach($targets as $target) {
                 foreach($perms_ as $perms__) {
                     if($addrem == '=') {
                         if(!$fromTheLoop) {
                             unset($generated[$target]['r']);
                             unset($generated[$target]['w']);
                             unset($generated[$target]['x']);
                         }
                         $fromTheLoop++;
                         $addrem = '+';
                     }
                     if($perms__ == '-') {
                         unset($generated[$target]['r']);
                         unset($generated[$target]['w']);
                         unset($generated[$target]['x']);
                     } else {
                         if($addrem == '+') {
                             $generated[$target][$perms__] = true;
                         } elseif($addrem == '-') {
                             unset($generated[$target][$perms__]);
                         } elseif($addrem == '=') {
                             
                         }
                     }
                 }
         }
    }
    $generated_chars    = array(0, 0, 0);
    $corresponding      = array('u'=>0, 'g'=>1, 'o'=>2);
    $correspondingperms = array('r'=>4, 'w'=>2, 'x'=>1);
 
    foreach($generated as $key=>$generated_) {
        foreach($generated_ as $generated__=>$useless) {
            $generated_chars[$corresponding[$key]] += $correspondingperms[$generated__];
        }
    }
    if($return_as_string) return implode($generated_chars);
 else return base_convert(implode($generated_chars), 8, 10);
}
*/
?>
<?php
/*
$file = realpath("/dat/www/jurisprudencia/interno/saij/funciones/romy.txt"); 
echo "File: ".$file."<br>"; //exit;
$permisos = fileperms($file);
echo $permisos; //exit;
echo "inicio.<br>";
if (($permisos & 0xC000) == 0xC000) {
    // Socket
    $info = 's';
} elseif (($permisos & 0xA000) == 0xA000) {
    // Enlace Simbólico
    $info = 'l';
} elseif (($permisos & 0x8000) == 0x8000) {
    // Regular
    $info = '-';
} elseif (($permisos & 0x6000) == 0x6000) {
    // Especial Bloque
    $info = 'b';
} elseif (($permisos & 0x4000) == 0x4000) {
    // Directorio
    $info = 'd';
} elseif (($permisos & 0x2000) == 0x2000) {
    // Especial Carácter
    $info = 'c';
} elseif (($permisos & 0x1000) == 0x1000) {
    // Tubería FIFO
    $info = 'p';
} else {
    // Desconocido
    $info = 'u';
}
echo $info."<br>";
echo "PROPIETARIO.<br>";
// Propietario
$info .= (($permisos & 0x0100) ? 'r' : '-');
$info .= (($permisos & 0x0080) ? 'w' : '-');
$info .= (($permisos & 0x0040) ?
            (($permisos & 0x0800) ? 's' : 'x' ) :
            (($permisos & 0x0800) ? 'S' : '-'));
echo $info."<BR>GRUPO<BR>";
// Grupo
$info .= (($permisos & 0x0020) ? 'r' : '-');
$info .= (($permisos & 0x0010) ? 'w' : '-');
$info .= (($permisos & 0x0008) ?
            (($permisos & 0x0400) ? 's' : 'x' ) :
            (($permisos & 0x0400) ? 'S' : '-'));
echo $info."<BR>MUNDO<BR>";
// Mundo
$info .= (($permisos & 0x0004) ? 'r' : '-');
$info .= (($permisos & 0x0002) ? 'w' : '-');
$info .= (($permisos & 0x0001) ?
            (($permisos & 0x0200) ? 't' : 'x' ) :
            (($permisos & 0x0200) ? 'T' : '-'));

echo $info;
//exit;
*/
?>
<?php
/*
//echo $file; exit;
//$nombre_fichero = $file;
$nombre_fichero = "/dat/www/jurisprudencia/interno/saij/funciones/romy.txt";
echo "<br>nombre_fichero: $nombre_fichero <br>"; // exit;
//echo '<br><a href="/jurisprudencia/interno/saij/funciones/romy.txt">romy.txt</a><br><br>'; //exit;

//$nombre_fichero = "C:\\Auxiliar\\romy.txt";
//echo '<br><a href="file:///C:/Auxiliar/romy.txt">Ver</a>';
if (file_exists($nombre_fichero)) {
    echo "El fichero $nombre_fichero SI EXISTE<BR>";
	if (is_readable($nombre_fichero)) { echo 'El fichero es legible<br>';
	   //fclose($nombre_fichero);
	   
	   if(is_writable($nombre_fichero)){
	   		echo 'El archivo ES escribible<br>';
	   } else {
	   		echo 'El archivo no es escribible<BR>'; 
			
			chmod($nombre_fichero, 0755);
			echo'<pre>';
			var_dump(is_writable($nombre_fichero)); echo'</pre>';
			chmod($nombre_fichero, 0755);
			echo'<pre>';
			var_dump(is_writable($nombre_fichero));
			echo'</pre>';
			exit;
			
			
			chmod("romy.txt",0755);
			$f = fopen("romy.txt","w+") or die("NOOOO");
			echo "Fin";
			exit;
	   }
	   
	   
	  
	}else {echo 'El fichero no es legible';}
    
	
	
	
	
} else {
    echo "El fichero $nombre_fichero NO existe<br>";
	$gestor = fopen($nombre_fichero, "w") or die("NO se creo el file!");
}

echo "<br>Fin"; exit;*/
?>
<?php
	/*

mkdir("jurisprudencia/s", 0700); exit;




  $fileLocation =  $_SERVER["DOCUMENT_ROOT"];	
  $fileLocation = $fileLocation."jurisprudencia/";
  $nombre = "http://www/jurisprudencia/romy.txt";
  echo $nombre; //exit;
  $archivo = fopen($nombre,"x+" or die("Ha ocurrido un error"));
 exit;

  echo $fileLocation; exit;
  $fileLocation = getenv("DOCUMENT_ROOT") . "/myfile.txt"; //echo $fileLocation; exit;
  $file = fopen($fileLocation,"w");
  $content = "Your text here";
  fwrite($file,$content);
  fclose($file);

$myfile = fopen("myfile.txt", "r") or die("Unable to open file!");
$txt = "John Doe\n";
fwrite($myfile, $txt);
$txt = "Jane Doe\n";
fwrite($myfile, $txt);
fclose($myfile);
exit;

?>
<?php
//allow_url_fopen = On;
$nombre_fichero = "http://www.jus.mendoza.gov.ar/jurisprudencia/interno/saij/funciones/romy.txt";
//$nombre_fichero = "c:\\Auxiliar\\romy.txt";
if (file_exists($nombre_fichero)) {
    echo "El fichero $nombre_fichero existe";
} else {
    echo "El fichero $nombre_fichero no existe";
}
exit;
/*if (touch($nombre_archivo)) {
    echo 'El momento de modificación de ' . $nombre_archivo . ' ha sido cambiada a la hora actual';
} else {
    echo 'Lo siento, no se pudo cambiar el momento de modificación de ' . $nombre_archivo;
}*/
//exit;
?>
<?php
/*
///////////////////////////////////////////////////////////////////
$fichero = 'gente.txt';
// La nueva persona a añdir al fichero
$persona = "John Smith\n";
// Escribir los contenidos en el fichero,
// usando la bandera FILE_APPEND para añadir el contenido al final del fichero
// y la bandera LOCK_EX para evitar que cualquiera escriba en el fichero al mismo tiempo
file_put_contents($fichero, $persona, FILE_APPEND | LOCK_EX);
exit;
*/
?>
<?php
/*
// directorio actual
$ruta= getcwd();
//$ruta = "c:\\Auxiliar";
echo "Ruta: ".$ruta."<br>";

//$filename= $ruta."\\romy.txt";
$filename= $ruta."/romy.txt";
$filename = "http://www.jus.mendoza.gov.ar/jurisprudencia/interno/saij/romy.txt";
echo "archivo: ".$filename."<br>"; //exit;
if(!is_file($filename)) {
        fclose(fopen($filename,"x")); //create the file and close it
        echo "si";// true;
    } else {
		echo "no";// false; //file already exists
		$ar= fopen($filename,"w+");
		//echo "ar: ".$ar; exit;

		fwrite($ar,"prueba");
		fclose($ar);
	}

/*
$ar= fopen($archivo,"w+");
echo "ar: ".$ar; exit;
fwrite($ar,$txt);
fclose($ar);
echo "El archivo ".$archivo." se ha escrito correctamente.<br>";
echo "Sus datos son:<br>". $txt;


/* 
chdir('public_html');
 
// directorio actual 
echo getcwd() . "<br>";



/*
$nombre_fichero = '/path/to/foo.txt';

if (file_exists($nombre_fichero)) {
    echo "El fichero $nombre_fichero existe";
} else {
    echo "El fichero $nombre_fichero no existe";
}
/*$txt= $_GET['texto'];
$archivo=$_GET['archivo'];// echo $archivo; exit;
$archivo.=".txt"; //echo $archivo; exit;
$ar= fopen($archivo,"w+");
echo "ar: ".$ar; //exit;
fwrite($ar,$txt);
fclose($ar);
echo "El archivo ".$archivo." se ha escrito correctamente.<br>";
echo "Sus datos son:<br>". $txt;
*/
?>
<?php
/*include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php 
if($funcion=="buscaFS"){
	$d = ""; 
	if($accion=="editaS"){
		$sql = "SELECT * FROM cor_sumarios ";
		if(isset($idS) AND $idS>0){
			$sql.= "WHERE cor_sumarios.sumario LIKE '".$idS."' "; 	}
		else{echo $d; exit; } //echo $sql; exit;
	}
	if($accion=="editaF"){
		$sql = "SELECT * FROM cor_fallos ";
		if(isset($idF) AND $idF>0){
			$sql.= "WHERE cor_fallos.id LIKE '".$idF."' "; 	}
		else{echo $d;  exit;} //echo $sql; exit;
	}
	if($accion=="antes"){
		$sql = "SELECT * FROM cor_fallos ";
		if(isset($numero) AND $numero>0){
			$sql.= "WHERE cor_fallos.expediente LIKE '".$numero."' ORDER BY cor_fallos.fecha"; 	}
		else{echo $d; } //echo $sql; exit;
	}//$accion=="antes"
	if($accion=="elige"){
		$sql = "SELECT cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ";
		$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, "; 
		$sql.= "cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ";
		$sql.= "cor_fallos.existefallo, ";
		$sql.= "cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
		$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado ";
		$sql.= "FROM cor_fallos cor_fallos ";
		$sql.= "LEFT JOIN cor_sumarios cor_sumarios ON cor_fallos.id = cor_sumarios.fallo ";
		$sql.= "WHERE cor_fallos.id LIKE '".$idF."' ";
	}//$accion=="elige"
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){
		$d = armarFS($db,$res,$accion);
	}//$can>0
	
		
	$db->Close();
	echo $d;	
}
?>
<?php
if($funcion=="buscaMat"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM materias ORDER BY materia";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		$cuerpo="";
		while (!$result->EOF){
			$id_materia = $result->fields['id_materia'];	
			$materia = $result->fields['materia'];
			$mat = strtoupper($materia);
			$cuerpo.= "<option value='".$mat."'>".$mat."</option>";
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="materia" id="materia" class="materia" onchange="cbiaMat()" >';
	$cuerpo = "<option value='0'>Seleccionar...</option>".$cuerpo;
	$fin = '</select>';
	//echo $cuerpo;exit;
	echo $inicio.$cuerpo.$fin;
}
*/
?>
