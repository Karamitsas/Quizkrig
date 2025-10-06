<?php
/*
Filnamn: canPlayQuiz.php
Författare: Apostolos Karamitsas
Klass: DT058G 
Beskrivning: php script som ser ifall en användare har redan spelat quizen idag (från databasen) och sedan skickar resultat till javascript genom AJAX requests
*/

//startar sessionen
session_start();

require_once '../classes/database.php';
$database = new Database();
//Om spelaren har spelat idag, skicka (returnera) true annars false
if($database->hasPlayedToday($_SESSION["username"])){
    echo json_encode(true);
} else {
    echo json_encode(false);
}

?>