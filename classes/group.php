<?php

    /*
    Filnamn: group.php
    Författare: Apostolos Karamitsas
    Klass: DT058G
    Beskrivning: Klassdefinition av klassen Group
    */


    class Group{
        private $groupName;
        private $groupCode;
        
        //Konstruktor för objektinstanser
        function __construct($groupName, $database){
            $this->groupName = $groupName;
            //Här genereras en gruppkod automatiskt för att kunna bjuda in andra spelare
            $this->groupCode = $this->generateGroupCode($database);
        }

        //Funktioner för att hämta information som namn, gruppkod 
        function getGroupName(){
            return $this->groupName;
        }

        function getGroupCode(){
            return $this->groupCode;
        }
        //Funktion för att lägga till gruppnamnet
        function setGroupName($groupName){
            $this->groupName = $groupName;
        }
        //Funktion för att generera gruppkoden, får en uniqid() och klipper av de sista 8 karaktärer
        function generateGroupCode(){
            $uniqueLong = uniqid();
            $uniqueShort = substr($uniqueLong, -8);
            return $uniqueShort;
        } 

    }