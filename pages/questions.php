<!--
Filnamn: questions.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: I denna sidan startas quizen automatiskt, användaren får då svara på true false frågor en i taget genom knapparna. När quizzen är klart informeras användaren om
sin score och omdirigeras till home.php därefter. 
-->

<?php 
    session_start();
    //Säger till att användaren är inloggad, om inte skickar tillbaka till startsidan
    if($_SESSION["conditionUser"] !== "Logged"){
        header("Location: ../index.php");
        exit;
    }

    include("../includes/config.php"); 
    require_once("../classes/database.php");
    //Skapar en databas objekt för att få tillgång till dess funktioner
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

<!-- Denna sida används för att enbart svara på frågorna, så det finns inte behov för flera menyknappar, endast hemknappen (logo) och utloggningsknapp -->
<header class="header">
    <div class="navContainer">
        <a href="home.php">QuizKrig</a>
        <nav class="menu">
            <ul class="menuList">
                <li><a href="../account_management/logout.php" id ="logoutButton">Log out</a></li>
            </ul>
    </nav>
</header>
<!-- Container där frågorna skrivs ut med hjälp av javascript -->
<main class="questionContainer">
    <div id="question">
    </div>
</main>

<!-- True och false knapparna för att svara på frågorna -->
<div class="quizButtons">
    <button id="trueButton"> True </button>
    <button id="falseButton"> False </button>
</div>
<!-- Footer och källan till javascript läggs här -->
<?php include("../includes/footer.php"); ?>
<script src="../js/questionsJS.js"></script>
</body>
</html>