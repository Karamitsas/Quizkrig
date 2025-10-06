/*
Filnamn: questionsJS.js
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: Javascript sidan för interaktion/display av questions.php sidan
*/

"use strict";


//Väntar för DOM at ladda
document.addEventListener("DOMContentLoaded", function(){ 

    //Skapar användbara variabler, men också länken för att hämta frågorna från API
    let url = "https://opentdb.com/api.php?amount=50&difficulty=easy&type=boolean";
    let trButton = document.getElementById("trueButton");
    let falButton = document.getElementById("falseButton");
    let questionText = document.getElementById("question");
    let date = new Date();
    let day = date.getDate();
    let month = date.getMonth() + 1;
    let year = date.getFullYear();
    let fullDate = year + "-" + month +"-" + day;

    //Om spelaren har spelat idag, skriv ut meddelandet om det
    hasPlayedToday()
        .then(function (e){
            if(e){
                questionText.innerHTML = "You've already played todays Quiz,<br> come tomorrow for the next one!";
                //En delay på 3 sekunder för användaren att hinna läsa meddelandet, sedan omdirigeras till home.php (homepage'n)
                setTimeout(() => { 
                    window.location.assign("../pages/home.php");
                }, 3000);
                //Gömmer knapparna då de inte behövs visas
                trButton.style.display = "none";
                falButton.style.display = "none";
            } else {
                    //Annars om användaren inte har spelat idag, hämta frågorna från json filen
                    fetch("../../../writeable/questions.json", {
                        cache: "no-store"
                    })
                        .then(response => {
                            //inspiration av Youtube video, länkad i källorna, säger till att responsen vi får är ok (Hjälp: https://www.youtube.com/watch?v=37vxWr0WgQk&ab_channel=BroCode)
                            if(response.ok){
                                return response.json();
                            }
                            else { return null; }

                        })
                        .then(data => {
                        //Efter detta, om datumet som är inskriven i filen är samma som nuvarande datum
                        if(data.date == fullDate){
                            //startar quizet och anger frågorna som parameter
                            playQuiz(data.questionsList); 
                            return null;
                        } else {
                            //Annars om det är ett annat datum (dvs en ny dag) hämtas nya frågorna med getQuestionsAPI funktionen
                            return getQuestionsAPI()
                            .then(function (questionData){
                                //Frågorna sedan skickas till writeFile.php skripten tillsammans med det nya datumet för att spara i json filen
                                return fetch("../file_management/writeFile.php", {
                                "method": "POST",
                                "headers": {
                                    "Content-Type": "application/json; charset=utf-8"
                                },
                                "body": JSON.stringify({ date: fullDate, questionsList: questionData.questionsList})
                                //questionData skickas då vidare 
                                }).then(() => questionData)
                            })
                            //Nu startas quizen med de nya frågorna
                            .then(function(questionData){
                                playQuiz(questionData.questionsList);
                            });
                            
                        }
                    })                  
                    }
        });

            
    
    //Funktion för att kolla om användaren har spelat idag
    function hasPlayedToday(){
            //canPlayQuiz skriptet får en GET fråga fron oss, skriptet kollar på senaste speldatum för spelaren och jamför den med dagens datum, sedan returnerar true eller false 
            return fetch("../account_management/canPlayQuiz.php",{
                "method": "GET",
            })  //Vi får responsen i form av text
                .then(response => response.text())
                    .then(data => {
                        //Konvertera texten
                        let hasPlayed = JSON.parse(data);
                        //hasPlayed anger om spelaren har spelat idag eller inte
                        if(hasPlayed){
                            return true;
                        } else {
                            return false;
                        }
                    });
                
    }

    //Funktionen för att hämta nya frågorna
    function getQuestionsAPI(){
        //Skickar en Get förfråga till API länken, hämtar i form av text.
        return fetch(url, {method: 'GET'})
            .then(response => response.text())
                .then(data => {
                    //konverterar texten, skapar en array och hämtar 10 frågor till den.
                    let jsonData = JSON.parse( data );
                    let questionsList = [];
                    for (let i = 0; i < 10; i++) {
                        let question = { question: jsonData.results[i].question,
                            answer: jsonData.results[i].correct_answer
                         }
                        questionsList.push(question);
                    }  
                    //returnera json objektet med datumet den hämtades, och själva array listan med frågorna
                    return { date: fullDate, questionsList: questionsList };
            })//Fångar eventuella errors
            .catch(error => {
                let emptyArray = [];
                alert('There was an error '+error);
                return { date: fullDate, questionsList: emptyArray};
            });
    }

    //Funktion för att starta/spela quizen
    function playQuiz(questionsList){
        let questionNr = 0;
        let score = 0;
        //Visar första frågan
        questionText.innerHTML = questionsList[questionNr].question;
        //EventListeners för knapptryckning, beroende på knappen skickas true eller false vidare till checkAnswer funktionen
        trButton.addEventListener("click", function(e){
            checkAnswer("True");
        });
        falButton.addEventListener("click", function(e){
            checkAnswer("False");
        });

        //Funktion för att rätta svaret
        function checkAnswer(answer){
            //Stänger av knapparna så de kan inte tryckas medans det pågår
            trButton.disabled = true;
            falButton.disabled = true;
            //om frågan är korrekt, höjs score med 1. 
            if(answer == questionsList[questionNr].answer){
                score++;
                //Visar korrekt svar genom att ändra bakgrundsfärgerna på knapparna, beroende på vilken som är rätt/fel
                if(answer == "True"){
                    trButton.innerText = "True ✓";
                    trButton.style.backgroundColor = "#50C878";
                    falButton.style.backgroundColor = "gray";
                    //ökar frågornas index så nästa fråga kan visas
                    questionNr++;
                    //Efter en 2 sekunders delay, anropar funktion som visar nästa fråga med frågans index som parameter
                    setTimeout(() => {
                        trButton.innerText = "True";
                        showNextQuestion(questionNr);
                    }, 2000);
                } else {
                    falButton.innerText = "False ✓";
                    questionNr++;
                    falButton.style.backgroundColor = "#50C878";
                    trButton.style.backgroundColor = "gray";
                    setTimeout(() => {
                        falButton.innerText = "False";
                        showNextQuestion(questionNr);
                    }, 2000);
                   
                }
            } else {
                //Om användaren har svarat fel, ingen höjning i score och visar de korrektat svar genom bakgrundsfärgerna på knapparna
                switch (questionsList[questionNr].answer) {
                    case "True":
                        trButton.innerText = "True ✓";
                        questionNr++;
                        trButton.style.backgroundColor = "#50C878";
                        falButton.style.backgroundColor = "gray";
                        setTimeout(() => {
                            trButton.innerText = "True";
                            showNextQuestion(questionNr);
                        },2000);
                        break;
                    case "False":
                        falButton.innerText = "False ✓";
                        questionNr++;
                        falButton.style.backgroundColor = "#50C878";
                        trButton.style.backgroundColor = "gray";
                        setTimeout(() => {
                            falButton.innerText = "False";
                            showNextQuestion(questionNr);
                        },2000);
                        break;
                }
            }
        }
        //Funktion för att visa nästa fråga 
        function showNextQuestion( questionNr){
            //Om vi har gått igenom 10 frågorna, avslutar quizen
            if(questionNr == 10){
                endQuiz();
            } 
            //ResetButton funktion för att ändra tillbaka bakgrundsfärgerna (för de fortfarande skulle visa svaret annars)
            resetButtons();
            //Visar nästa fråga
            questionText.innerHTML = questionsList[questionNr].question;
        }

        //Funktion för att återställa knapparna till ursprungliga färgen och aktiverar de igen
        function resetButtons(){
            falButton.style.backgroundColor = "rgb(60, 121, 214)";
            trButton.style.backgroundColor = "rgb(60, 121, 214)";
            trButton.disabled = false;
            falButton.disabled = false;
        }        

        
        //Funktionen som avslutar quizen, skriver ut spelarens score, uppdaterar den i databasen och sedan skickar användaren till home.php efter en 3 sekunders delay
        function endQuiz(){
            questionText.innerHTML = score + "/10 <br>Well done! <br> Your scoreboard has been updated <br> rediricting you home";
            //Skickar score och datumet till servern skripen addPoints.php för att tilläggas till databasen , datumet skickas med för att ha koll om spelaren har redan spelat idag eller inte
            fetch("../account_management/addPoints.php", {
                "method": "POST",
                "headers": {
                    "Content-Type": "application/json" 
                },
                "body": JSON.stringify({ score: score, datePlayed: fullDate})
            });
            //3 sekunders delay så användaren kan läsa utskrifterna och sedan omdirigeras till home.php
            setTimeout(() => { 
                window.location.assign("../pages/home.php");
            }, 3000);
            //Visar inte true/false knapparna i slutet med utskrifterna 
            trButton.style.display = "none";
            falButton.style.display = "none";
        }
    }
})