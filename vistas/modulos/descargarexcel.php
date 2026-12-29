<?php
$narch=$_GET["nn"];
$fileName = basename($narch);
$filePath = '../../'.$fileName;
if(!empty($fileName) && file_exists($filePath)){
    // Define headers
    header("Cache-Control: public");
    header("Content-Description: File Transfer");
    header("Content-Disposition: attachment; filename=$fileName");
    //header("Content-Type: application/zip");
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Transfer-Encoding: binary");
    header("Content-Length: ".filesize($filePath));
    
    
    // Read the file
    readfile($filePath);
    exit;
}else{
    echo 'The file does not exist.';
}


?>