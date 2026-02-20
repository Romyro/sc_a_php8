<?php
//$Ff = "/dat/www/documental/jurisprudencia/descarga/archivos/fal.txt";
$filename ='/dat/www2/jurisprudencia/interno/saij/archivos/prueba.txt';
//$filename ='www.jus.mendoza.gov.ar/jurisprudencia/interno/saij/archivos/prueba.txt';
//$filename = '/dat/www2/jurisprudencia/interno/saij/archivos/prueba.txt';
//$filename = 'http://www2.jus.mendoza.gov.ar/jurisprudencia/interno/saij/archivos/prueba.txt';
//http:'/www/jurisprudencia/interno/saij/archivos/prueba.txt
//$filename = 'sitevisitors.txt';
?>
<?php
$file = fopen ("ftp://ftp.example.com/incoming/outputfile", "w");
if (!$file) {
    echo "<p>Imposible abrir el archivo remoto para escritura.\n";
    exit;
}
/* Escribir los datos aqui. */
fwrite ($file, $_SERVER['HTTP_USER_AGENT'] . "\n");
fclose ($file);
?>
<?php
$file = fopen ($filename, "r");
if (!$file) {
    echo "<p>Imposible abrir el archivo remoto.\n";
    exit;
}
while (!feof ($file)) {
    $line = fgets ($file, 1024);
    /* Esto solo trabaja si el titulo y sus tags estan en una línea */
    if (preg_match ("@\<title\>(.*)\</title\>@i", $line, $out)) {
        $title = $out[1];
        break;
    }
}
fclose($file);
exit;
?>
<?php
//echo decoct(fileperms($filename) & 0777); // return "755" for example
//exit;
?>
<?php
/*
$permisos = fileperms($filename);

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

// Propietario
$info .= (($permisos & 0x0100) ? 'r' : '-');
$info .= (($permisos & 0x0080) ? 'w' : '-');
$info .= (($permisos & 0x0040) ?
            (($permisos & 0x0800) ? 's' : 'x' ) :
            (($permisos & 0x0800) ? 'S' : '-'));

// Grupo
$info .= (($permisos & 0x0020) ? 'r' : '-');
$info .= (($permisos & 0x0010) ? 'w' : '-');
$info .= (($permisos & 0x0008) ?
            (($permisos & 0x0400) ? 's' : 'x' ) :
            (($permisos & 0x0400) ? 'S' : '-'));

// Mundo
$info .= (($permisos & 0x0004) ? 'r' : '-');
$info .= (($permisos & 0x0002) ? 'w' : '-');
$info .= (($permisos & 0x0001) ?
            (($permisos & 0x0200) ? 't' : 'x' ) :
            (($permisos & 0x0200) ? 'T' : '-'));

echo $info; exit;
*/
?>
<?php
if (file_exists($filename))
    {echo "Existe.<br>"; //exit;
	echo $filename."<br>";
       // $count = file($filename);
		//echo  $count[0]."<br>"; //exit;
       // $count[0] ++; echo $count[0]."<br>"; //exit;
        $fp = fopen($filename, "r") or die("Unable to open file!");
		echo "fp: ".$fp."<br>";
		if (is_writable($filename)) {echo 'El fichero es escribible.<br>'; }
    	else {echo 'El fichero no es escribible.<br>'; 
			$es = "romy";
			file_write($filename,$es);
			//$t = es_writable($filename);
			//echo "t".$t;
		}
		
        //fputs ($fp, "$count[0]");
		//fputs ($fp, "hola");
		$txt = "Mickey Mouse\n";
//fwrite($filename, $txt);
$txt = "Minnie Mouse\n";
  $fwrite = fwrite($filename, $txt);
   if ($fwrite === false) {echo "no se puede escribir"; }
        fclose ($fp);
        echo "<br><br>-".$count[0];
    }

else{echo "No existe.<br>"; //exit;
	echo $filename."<br>";
        $fh = fopen($filename, "wb");
        if($fh==false)
            die("unable to create file");
       // fputs ($fh, 1);
	   fputs ($fh, "hola");
        fclose ($fh);
        $count = file($filename);
        echo $count[0];
    }

?>
<?php

function es_writable($path) {
//will work in despite of Windows ACLs bug
//NOTE: use a trailing slash for folders!!!
//see http://bugs.php.net/bug.php?id=27609
//see http://bugs.php.net/bug.php?id=30931
//echo $path; exit;
    if ($path{strlen($path)-1}=='/') // recursively return a temporary file path

		     return es_writable($path.uniqid(mt_rand()).'.tmp');
    else if(is_dir($path))
        return es_writable($path.'/'.uniqid(mt_rand()).'.tmp'); 
    // check tmp file for read/write capabilities}
    $rm = file_exists($path);
    $f = @fopen($path, 'a'); echo "<br>f: ".$f."<br>";
    if ($f===false)
        return false;
    fclose($f);
    if (!$rm)
        unlink($path);
    return true;
}
?>
<?php
    function file_write($filename, &$content) {
        if (!is_writable($filename)) {
            if (!chmod($filename, 0666)) {
                 echo "Cannot change the mode of file ($filename)";
                 exit;
            };
        }
        if (!$fp = @fopen($filename, "w")) {
            echo "Cannot open file ($filename)";
            exit;
        }
        if (fwrite($fp, $content) === FALSE) {
            echo "Cannot write to file ($filename)";
            exit;
        }
        if (!fclose($fp)) {
            echo "Cannot close file ($filename)";
            exit;
        }
    }
?>