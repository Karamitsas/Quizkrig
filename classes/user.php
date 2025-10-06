<?php

    /*
    Filnamn: user.php
    Författare: Apostolos Karamitsas
    Klass: DT058G
    Beskrivning: Klassdefinition av klassen User
    */
    
    
    class User{
        private $userName;
        private $password;
        private $email;

        //Konstruktor för objektinstanserna
        function __construct($userName, $password, $email){
            $this->userName = $userName;
            //Lägger till password i ett krypterat format
            $this->setPassword($password);
            $this->email = $email;
        }
        //Funktioner för att hämta user information såsom username password och email 
        function getUserName(){
            return $this->userName;
        }
        function getPassword(){
            return $this->password;
        }
        function getEmail(){
            return $this->email;
        }
        
        //Funktion för att sätta lösenordet i ett krypterat format med hjälp av hjälpfunktion encryptPassword()
        function setPassword($password){
            $this->password = $this->encryptPassword($password); 
        }
        //Funktion för att kryptera lösenordet, inspiration från boken
        function encryptPassword($password){
            //book sida 307
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            return $hashedPassword;
        }
    }
?>