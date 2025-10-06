<?php
/*
Filnamn: addPoints.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: php script som lägger till poäng i en användarens score i databasen , men också datumet användaren har spelat klart quizen, som ska användas så att 
det inte går att spela samma quiz flera gånger om dag för att samla poäng
*/


    session_start();
    require_once '../classes/database.php';
    require_once '../classes/user.php';


    //Hämtar och dekrypterar JSON input från javascript
    $jsonData = file_get_contents("php://input");
    $information = json_decode($jsonData, true);
    //Deklarerar variablar med specifik information
    $date = $information["datePlayed"];
    $score = $information["score"];
    //omvandlar score till en int
    $score = (int)$score;
    $database = new Database();
    //Lägger till poängen och datumet i databasen 
    $database->addPointsDate($_SESSION["username"], $score, $date);
?>