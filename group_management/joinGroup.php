<?php
/*
Filnamn: joinGroup.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: PHP script för att lägga till en användare i en grupp.
*/






//startar sessionen för tillgång till sessions
session_start();

require_once '../classes/database.php';
require_once '../classes/group.php';
//Om kanappen för att joina en group trycks och formeln är fylld klart
if(isset($_POST["joinGroupButton"])){
    //hämtar angiven gruppkod och skapar en databas objekt
    $groupCode = $_POST["groupCode"];
    $database = new Database();

    //Först ser man ifall gruppkoden är korrekt och att grupp med det kod finns
    if($database->checkGroupCode($groupCode)){
        //Om det finns, hämtar man gruppId och användarens namn 
        $groupId = $database->getGroupId($groupCode);
        $username = $_SESSION["username"];
        //Lägger till user till gruppen genom gruppId och username/alias
        $database->addUserToGroup($groupId, $username);
    } else {
        //Annars sparar man error meddelandet i sessionen för att visa på skärmen i sidan
        $_SESSION["conditionGroupJoin"] = "Group code does not exist!";
    }
    //Sedan skickas tillbaka till home.php 
    header("Location: ../pages/home.php");
    exit;
}
?>