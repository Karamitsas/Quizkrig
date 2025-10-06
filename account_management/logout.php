<?php
    /*
    Filnamn: logout.php
    Författare: Apostolos Karamitsas
    Klass: DT058G
    Beskrivning: avslutar sessionen och omdirigerar användaren till startsidan
    */

    session_start();
    session_unset();
    session_destroy();
    header("Location: ../index.php");
?>