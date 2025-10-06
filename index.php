<!--
Filnamn: index.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: Startsidan , det första användaren ser när man kommer in, här finns en liten kortfattat sammanfattning av webbsidan och möjligheten för att logga in / registrera sig
-->

<?php
    //startar sessionen och inkluderar config filen
    session_start();
    include("includes/config.php"); 
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Sätter titlarna (som visad i config), länkar stillmall men också anpassar sidans bredd till viewport -->
    <title><?= $site_title . $divider . $page_title; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/stillmall.css">
</head>
<body>

<!-- inkluderar headern -->
<?php include ('includes/header.php');?>
<!-- Informatiosntext i mitten av skärmen -->
<main class="mainContainer">
    <p class="headline"> QUIZ IT OUT! </p>
    <p class="underline"> Battle your friends.</p>
    <p class="underline"> Fight for points. </p>
    <!--inkluderar formelna till registrering och inloggning, dock med display = "none" tills respektiv menyknapp trycks -->
    <?php include('includes/forms.php') ?>  

</main>
<!-- footer och källan till javascript filen -->
<?php include("includes/footer.php"); ?>
<script src="js/indexJS.js"></script>
</body>
</html>