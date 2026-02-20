<?php
error_reporting(E_ALL);
?>
<?php
//www2/documental/jurisprudencia/descarga/ingreso.php?estado=yes&clave=22529898&usuario=aeluani&Vid=55
/*$us=55; $id=55;
$abre=opendir('/dat/www/documental/jurisprudencia/descarga/archivos');
$Ecam = 0;
while (($file = readdir($abre))!==false) {
	if (substr($file,-3) =="txt") {
		$pos = strpos($file,"_");
		$us = substr($file,0,$pos);
		if ($us == $id) {
			if (substr($file,3,2) =="ca") {
				$Ecam = 1;
				if (substr($file,2) =='cafal.txt') {echo $file ." - Fallos<br>";}
				if (substr($file,2) =='casum.txt') {echo $file ." - Sumarios<br>";}
				if (substr($file,2) =='caref.txt') {echo $file ." - Referencias Norm.<br>";}
			} // fin del ca
		}	// fin del id				
	} // fin del txt
} // fin del while
closedir($abre); */
?>
<?php
/*$dir = "archivos/";

// Open a known directory, and proceed to read its contents
if (is_dir($dir)) {
    if ($dh = opendir($dir)) {
        while (($file = readdir($dh)) !== false) {
            echo "filename: $file : filetype: " . filetype($dir . $file) . "<br>";
        }
        closedir($dh);
    }
}*/
?>
<?php
//foreach (glob("*.txt") as $filename) {
  //  echo "$filename size " . filesize($filename) . "<br>";
//}
?>
<?php

$file = 'romy.txt';
$file = '/dat/www/documental/jurisprudencia/descarga/archivos/_r.txt';
//$file = 'prueba.txt';
//clearstatcache();
if(file_exists($file)){
    echo "El fichero $file existe <br>";//echo realpath($file)."<br>";
	echo getcwd() . "<br>";
	//chmod($file, 0524);
	echo substr(sprintf('%o', fileperms($file)), -4);
	//$f = fopen($file,"wr");
	//echo $f; //exit;
	//fwrite($f,'si');
	//fclose($f);
	/*if ($f) {
    while (($bufer = fgets($f, 4096)) !== false) {echo "<br>".$bufer."<hr>"; }
	  	if (!feof($f)) {echo "Error: fallo inesperado de fgets()\n"; }
		if (is_writable($f)) {echo "Escribible"; }
		else{echo "NO Escribible"; }
	
    	
	
	}*/
	//fwrite($f, '1');
//fwrite($f, '23');
//fclose($f);
	
//return (@fopen($file,"r")==true);
//exit;
} else {
   echo "El fichero $file no existe<br>Será creado<br>";   
   $f = @fopen($file,"wr");
   echo $f; 
   fwrite($f, 'si');
  // fclose($f);
}
/*
$nfile = '/dat/www/jurisprudencia/interno/saij/'.$file;
   echo "nfile: $nfile <br>";
   $gestor = fopen($nfile,"w+");
   echo $gestor;
   */
  
   
?>

<?php
/*$archivo = 'romy.txt';

function obtener_propietario($archivo)
{
    $estadísticas = stat($archivo);
    $usuario = posix_getpwuid($estadísticas['uid']);
    return $usuario['name'];
}

$formato = "UID @ %s: %s\n";

printf($formato, date('r'), obtener_propietario($archivo));

chown($archivo, 'ross');
printf($formato, date('r'), obtener_propietario($archivo));

clearstatcache();
printf($formato, date('r'), obtener_propietario($archivo));
*/
?>
