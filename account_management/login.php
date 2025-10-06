<?php
    /*
    Filnamn: login.php
    Författare: Apostolos Karamitsas
    Klass: DT058G
    Beskrivning: php script för att logga in användaren genom att se till att informationen angiven är korrekt och tillhör någon user
    */

    //startar sessionen
    session_start();

    require_once '../classes/database.php';
    require_once '../classes/user.php';

    
    //Om login knappen blir tryckt
    if(isset($_POST["loginButton"])){
        //Hämtar information från formeln
        $username = $_POST["username"];
        $password = $_POST["password"];

        //skapar databasobjekt
        $database = new Database();
        //Om loginDatabase funktionen lyckas, dvs att en user finns i databasen och att informationen hänger ihop, skapar en session för konditionen av inloggning och används för att få tillgång till hemsidan
        if($database->loginDatabase($username, $password)){
            $_SESSION["conditionUser"] = "Logged";
            $_SESSION["username"] = $username;
            //omdirigerar användaren till hemsidan
            header("Location: ../pages/home.php");
            exit;
        } else {
            //Skapar en session meddelandet om att information inte hänger ihop
            $_SESSION["conditionLog"] = "Invalid Username/Password combination";
            //Destruerar sessionerna och omdirigerar till startsidan
            unset($_SESSION["conditionUser"]);
            unset($_SESSION["username"]);
            header("Location: ../index.php");
            exit;
        }
    }

?>