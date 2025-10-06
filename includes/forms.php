<!--
Filnamn: forms.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: Former för inloggning/registrering samt popup modals, här sker registrering, inloggning men också felmeddelande ifall något går fel
-->


<!-- Klassen som innehåller all information i popup fönstret efter att knappen trycks. Beroende på knapp visas respektiv formel med hjälp av display ändringar i javascript-->
<div class="popupWindow">


    <!-- php kollar om en session är tillsatt och öppnar respektiv formel, används för att visa felmeddelanden i registrering/inloggningsprocessen -->
    <?php 
        if(isset($_SESSION["conditionReg"])){ 
    ?>  
        <!-- öppnar registreringspanelen (popup modal)  -->
        <script>
            document.addEventListener("DOMContentLoaded", function(){
                changeDisplayReg();
            });
        </script>
    <?php
        } 
        if(isset($_SESSION["conditionLog"])){
    ?>     
        <!-- öppnar inloggningspanelen -->
        <script>
            document.addEventListener("DOMContentLoaded", function(){
                changeDisplayLog();
            });
        </script>
    <?php } ?>
        
    <!-- RegistreringsForm, som kallar registration.php när användaren är redo och fälten är ifyllda korrekt -->
    <input type="button" id="closeFormButton" value="X" >
    <form method ="POST" action="account_management/registration.php" class ="popupContainer" id="registrationForm">
        <h1>Register</h1>
        <label for="usernameReg">Username: </label>
        <input type="text" id ="usernameReg" name="username" placeholder="How others call you!" required minlength="3"> <br>
        
        <label for="email">Email: </label>
        <input type="email" id="email" name="email" placeholder="Your email address" required> <br>
        
        <label for="passwordReg">Password: </label>
        <input type="password" id="passwordReg" name="password" placeholder="Digits required!" pattern=".*\d" required minlength="8"> <br>

        <label for="confirmPassword">Confirm Password: </label>
        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required minlength="8"> <br>
        <!--Div som visar felmeddelande ifall något går fel (såsom inkorrekt information, upptaget namn osv) -->
        <div id="errorMessageReg">
            <?php  
                echo $_SESSION["conditionReg"];
                unset($_SESSION["conditionReg"]);
            ?>
        </div>
        <input type="submit" name="registerButton" value="Register" >

    </form>
    <!-- InloggningsForm, kallar login.php för att logga in användaren när allt är ifylld korrekt -->
    <form method="POST" action="account_management/login.php" class ="popupContainer" id="loginForm">
        <h1>Log in</h1>
        <label for="usernameLog">Username: </label>
        <input type="text" id="usernameLog" name="username" placeholder="Your username" required> <br>      
        
        <label for="passwordLog">Password: </label>
        <input type="password" id="passwordLog" name="password" placeholder="Your password" required> <br>
        <!-- Div för felmeddelande -->
        <div id="errorMessageLog">
            <?php 
                echo $_SESSION["conditionLog"];
                unset($_SESSION["conditionLog"]);
            ?>
        </div>
        <input type="submit" name="loginButton" value="Log in">
    </form>
</div>