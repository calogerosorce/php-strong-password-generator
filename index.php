<?php  

require_once './functions.php';

 if($password != ""){

 session_start();

 $_SESSION['password'] = $password;

 header("Location:  ./paginaPass.php");

 }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="GET">
        <label for="">Inserisci la quantità dei caratteri della password</label>
        <input type="number" name="charater" min="5" max="20">

        <div>
            <input type="checkbox" id="letters" name="letters">
            <label for="letters">Lettere</label>
            <input type="checkbox" id="numbers" name="numbers">
            <label for="numbers">Numeri</label>
            <input type="checkbox" id="symbols" name="symbols">
            <label for="symbols">Simboli</label>
        </div>

        <button>Invia</button>
    </form>
    <hr>
    <?php 
    
    if($password != ""){

    ?>
    <h2>La tua password di <?php echo $_GET['charater'] ?> caratteri:</h2>
    <pre><?php echo $password ?></pre>
    <?php 
    }
    ?>
</body>
</html>