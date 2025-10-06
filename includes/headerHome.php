<!--
Filnamn: headerHome.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: Headern till home sidan, efter att användaren har loggat in. Headern innehåller alla möjliga knappval: Svara på dagens frågor, Joina/Skapa grupp eller visa gruppinformation om användaren redan är i en,
men också möjlighet till att logga sig ut.
-->

<header class="header">
    <div class="navContainer">
        <a href="home.php">QuizKrig</a>
        <nav class="menu">
            <!-- menymöjligheter och respektiv händelse när man trycker på knapparna -->
            <ul class="menuList">
                <li><a href="questions.php" id ="questionsButton">Todays Questions</a></li>
                <li><a href="#" id ="groupsButton">Group</a></li>
                <li><a href="../account_management/logout.php" id ="logoutButton">Log out</a></li>
            </ul>
        </nav>
    </div>
</header>