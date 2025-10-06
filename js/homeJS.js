/*
Filnamn: homeJS.js
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: javascript filen till home.php, här finns främst interface funktioner, främst för popup modals (pop up fönstren) för menyknapparna.
*/

"use strict";

//Funktion för att 'visa' popup fönstret och visa endast formeln för att skapa grupp
function changeDisplayCreateGroup(){
    document.body.style.backgroundColor = "rgba(51, 47, 47, 0.5)";
    document.getElementById("groupPopUpWindow").style.display = "block";
    document.querySelector(".groupMenu").style.display ="none";
    document.getElementById("joinGroupForm").style.display = "none";
    document.getElementById("createGroupForm").style.display = "flex";
}

//Funktion för att 'visa' pop up fönstret och endast formeln för att joina grupp
function changeDisplayJoinGroup(){
    //här ändras också bakgrundsfärgen för en 'djupare' känsla
    document.body.style.backgroundColor = "rgba(51, 47, 47, 0.5)";
    document.getElementById("groupPopUpWindow").style.display = "block";
    document.querySelector(".groupMenu").style.display ="none";
    document.getElementById("joinGroupForm").style.display ="flex";
    document.getElementById("createGroupForm").style.display = "none";
}

//Följande funktioner eventListeners sker efter att Dom har laddats
document.addEventListener("DOMContentLoaded", function(){

    //Om användaren trycker på knappen för att stänga formelna då ändras dess display till none och ändrar tillbaka bakgrundsfärgen till den ursprungliga 
    document.getElementById("closeGroupFormButton").addEventListener("click", function(e){
        document.getElementById("groupPopUpWindow").style.display = "none";
        document.body.style.backgroundColor = "rgb(255,252,238)";
    });
    //Eventlistener går av när gruppknappen trycks. Ändrar bakgrundsfärg och visar endast gruppmenyn
    document.getElementById("groupsButton").addEventListener("click", function(e){
        e.preventDefault();
        document.body.style.backgroundColor = "rgba(51, 47, 47, 0.5)";
        document.getElementById("groupPopUpWindow").style.display = "block";
        document.querySelector(".groupMenu").style.display = "block";
        document.getElementById("joinGroupForm").style.display = "none";
        document.getElementById("createGroupForm").style.display = "none";
    });
    
    //Eventlistener går av när knappen för att skapa grupp trycks, då visas endast formeln till det
    document.getElementById("createGroup").addEventListener("click", function(e){
        e.preventDefault();
        document.getElementById("groupPopUpWindow").style.display = "block";
        document.querySelector(".groupMenu").style.display = "none";
        document.getElementById("joinGroupForm").style.display = "none";
        document.getElementById("createGroupForm").style.display = "flex";
    });

    //Eventlistener går av när knappen för att joina grupp trycks, visar endast formeln till det
    document.getElementById("joinGroup").addEventListener("click", function(e){
        e.preventDefault();
        document.getElementById("groupPopUpWindow").style.display = "block";
        document.querySelector(".groupMenu").style.display = "none";
        document.getElementById("joinGroupForm").style.display = "flex";
        document.getElementById("createGroupForm").style.display = "none";
    });
});

