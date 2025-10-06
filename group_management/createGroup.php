<?php
/*
Filnamn: createGroup.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: PHP script för att skapa en grupp
*/



//Startar sessionen
session_start();
require_once '../classes/database.php';
require_once '../classes/group.php';

//Om knappen för att skapa grupp trycks
if(isset($_POST["createGroupButton"])){
    //Hämtar gruppnamnet och skapar databas objekt
    $groupName = $_POST["groupName"];
    $database = new Database();

    //Ser till om namnet är tillgängligt, och sedan skapar en ny group objekt och lägger till i databasen.
    if($database->checkGroupName($groupName)){
        $group = new Group($groupName, $database);
        $database->addGroupDatabase($group);
        $groupId = $database->getGroupId($group->getGroupCode());
        //Session meddelande för att säkerställa användaren om att gruppen skappades korrekt
        $_SESSION["conditionGroupReg"] = "Group created!";
        //Lägger till user i gruppen
        $database->addUserToGroup($groupId, $_SESSION["username"]);
    } else{
        //Session meddelande om att namnet är otillgängligt
        $_SESSION["conditionGroupReg"] = "Group name already taken!";
    }
    //Omdirigeras till home.php 
    header("Location: ../pages/home.php");
    exit;
}

?>