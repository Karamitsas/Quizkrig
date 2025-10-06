/*
Filnamn: indexJS.js
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: Javascript sidan för interaktion/display av index.php sidan
*/


"use strict";
//funktion för att visa registration formeln
function changeDisplayReg(){
        document.querySelector(".popupWindow").style.display = "block";
        document.getElementById("registrationForm").style.display = "flex";
        document.body.style.backgroundColor = "rgba(51, 47, 47, 0.5)";
}
//funktion för att visa inloggningsformeln
function changeDisplayLog(){
        document.querySelector(".popupWindow").style.display = "block";
        document.getElementById("loginForm").style.display = "flex";
        document.body.style.backgroundColor = "rgba(51, 47, 47, 0.5)";
}

//Eventlistener för att se till att DOM är laddad innan resten får igång
document.addEventListener("DOMContentLoaded", function(){
    //Variablar för snabbare användning
    let registerContainer = document.getElementById("registrationForm");
    let loginContainer = document.getElementById("loginForm");
    let popupWindow = document.querySelector(".popupWindow");

    //Visar registreringsformeln när register knappen trycks
    document.getElementById("register").addEventListener("click", function(e){
        e.preventDefault();
        document.body.style.backgroundColor = "rgba(51, 47, 47, 0.5)";
        popupWindow.style.display = "block";
        loginContainer.style.display = "none";
        registerContainer.style.display = "flex";
    });
    //Visar loginformeln när login knappen trycks
    document.getElementById("login").addEventListener("click", function(e){
        e.preventDefault();
        document.body.style.backgroundColor = "rgba(51, 47, 47, 0.5)";
        popupWindow.style.display = "block";
        loginContainer.style.display = "flex";
        registerContainer.style.display = "none";
    });
    //Stänger av formlerna
    document.getElementById("closeFormButton").addEventListener("click", function(e){
        popupWindow.style.display ="none";
        document.body.style.backgroundColor = "rgb(255,252,238)";
    });
    
});

