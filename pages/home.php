<!--
Filnamn: home.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: Home sidan innehåller möjlighet till de flesta funktionerna i webbsidan, endast tillgänglig om inloggad. Här får användaren välja mellan att svara på dagens frågor,
joina eller skappa en grupp men också logga sig ut.
-->


<!-- Kollar om någon är inloggad med hjälp av sessions, är man inte inloggad omdirigeras man till startsidan -->
<?php 
    session_start();

    if($_SESSION["conditionUser"] !== "Logged"){
        header("Location: ../index.php");
        exit;
    }

    include("../includes/config.php"); 
    require_once("../classes/database.php");
    //Skapar en databas objekt, för att kunna hämta groupId med hjälp av en hjälperfunktion från databasen. Använder sig av session för att få inloggad användarens namn
    $database = new Database();
    $groupId = $database->userInGroup($_SESSION["username"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Sätter titlarna (som visad i config), länkar stillmall men också anpassar sidans bredd till viewport -->
    <title><?= $site_title . $divider . $page_title; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/stillmall.css">
</head>
<body>

<!-- Lägger till headern -->
<?php include ('../includes/headerHome.php');?>
<!--  Maincontainer innehåller välkomande och ger enkla instruktioner till användaren, här visas också användarnamnet och antal poäng -->
<main class="mainContainer">
    <p class="headline"> Welcome, <?php echo $_SESSION["username"]; ?></p>
    <p class="underline"> Create a group, </p>
    <p class="underline"> Answer questions! </p>
    <p class="underline"> Your score: <?php echo $database->getScore($_SESSION["username"]) ?> </p>
    <!-- lägger till groupFormlerna (dock gömda) -->
    <?php include('../includes/groupForms.php') ?>  

</main>
<!-- Inkluderar footern men också länkar javascript fil -->
<?php include("../includes/footer.php"); ?>
<script src="../js/homeJS.js"></script>
</body>
</html>