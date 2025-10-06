<?php

/*
Filnamn: registration.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: php script för att registrera en användare genom att lägga till hens information till databasen
*/



//startar sessionen
session_start();

require_once '../classes/database.php';
require_once '../classes/user.php';
    //om register knappen trycks
    if(isset($_POST["registerButton"])){
        //hämtar följande information från formeln
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $passwordConfirm = $_POST["confirmPassword"];

        //Beroende på vad som returneras av checkFormDetails funktionen, körs respektiv koddel
        switch(checkFormDetails($username, $email, $password, $passwordConfirm)){
            //Om det returnerar 0 då skapas en ny användare objekt och läggs till i databasen, resten används för felmeddelanden
            case 0:
                $user = new User($username, $password, $email);
                $database = new Database();
                $database->addToDatabase($user);
                $_SESSION["conditionReg"] = "Registered successfully!";
            break;
            case 1:
                $_SESSION["conditionReg"] = "Username already exists!";
            break;
            case 2:
                $_SESSION["conditionReg"] = "The passwords dont match!";
            break;
            case 3:
                $_SESSION["conditionReg"] = "Email already exists!";
            break;
        }
        //Omdirigerar till startsidan
        header("Location: ../index.php");
        exit;
    }
    //Funktionen som hämtar information från databasen och kontrollerar om allt ser bra ut, som tex om namnet eller email är upptagen och om koden är korrektskriven båda gånger.
    function checkFormDetails($username, $email, $password, $passwordConfirm){

        $database = new Database();
        
        if($database->checkUsername($username)){
            return 1;
        }
        if($password !== $passwordConfirm){
            return 2;
        }
        if($database->checkEmail($email)){
            return 3;
        }
        return 0;
    }

?>