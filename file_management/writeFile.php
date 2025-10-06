
<?php


    //Hämtar json input från javascript (AJAX teknik)
    $jsonData = file_get_contents("php://input");
    //Decodar datan
    $information = json_decode($jsonData, true);

    //Hämtar information till variablar
    $questionsList = $information["questionsList"];
    $fullDate = $information["date"];

    //Tar bort konstiga tecken från varje fråga. Enligt API dokumentationen tillkommer entities encoding i frågorna som måste tas bort: https://opentdb.com/api_config.php
    for($i = 0;$i < 10; $i++){
            $questionsList[$i]["question"] = html_entity_decode($questionsList[$i]["question"], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5);
    }
    //Anropar writeFile funktionen med frågorna och datumet som parameter
    writeFile($questionsList, $fullDate);

    //WriteFile funktionen som lägger till frågorna i questions.json fil med det korrekta formatet
    function writeFile($questions , $fullDate){

        file_put_contents("../../../writeable/questions.json", json_encode( [
            "date" => $fullDate, "questionsList" => $questions
        ]));
    }  

?>
