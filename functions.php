<?php 

$password = "";
if(isset($_GET['charater'])) {
   
$letters = 'ABCDEFGHILMNOPQRSTUVZJKWXYabcdefghilmnopqrstuvzjkwxy';
$numbers = '0123456789';
$symbols = '!@#$%^&*()';


$allChars = "";
if(isset($_GET['letters']) && $_GET['letters'] == 'on') {
    $allChars .= $letters;
}

if(isset($_GET['numbers']) && $_GET['numbers'] == 'on') {
    $allChars .= $numbers;
}

if(isset($_GET['symbols']) && $_GET['symbols'] == 'on') {
    $allChars .= $symbols;
}

//$allChars = $uppercase . $numbers . $symbols;




for ($i=0; $i < $_GET['charater']; $i++) { 
    # code...

$randomPosition = rand(0, strlen($allChars) - 1);
$randomCharats = substr($allChars, $randomPosition, 1);

    $password .= $randomCharats;
}

}

?>