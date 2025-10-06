<!--
Filnamn: groupForms.php
Författare: Apostolos Karamitsas
Klass: DT058G
Beskrivning: Former för att skapa eller joina group, popup modal precis som registrerings/inloggningsformelna. Om användaren är redan i en group och Group knappen trycks visas Gruppkoden för att bjuda in fler spelare
men också en Leaderboard med groupmedlemmarnas namn och score i rankordning.
-->


<!-- Popup fönstret som visas när Group knappen trycks -->
<div class="popupWindow" id="groupPopUpWindow">
    <!-- php kollar om en session är tillsatt och öppnar respektiv formel, används för att visa felmeddelanden i registrering/inloggningsprocessen -->
    <?php
        if(isset($_SESSION["conditionGroupReg"])){
    ?>
        <!-- öppnar registreringspanelen (popup modal)  -->
        <script>
            document.addEventListener("DOMContentLoaded", function(){
                changeDisplayCreateGroup();
            });
        </script>
    <?php 
        }
        if(isset($_SESSION["conditionGroupJoin"])){
    ?>
        <!-- öppnar inloggningspanelen -->
        <script>
            document.addEventListener("DOMContentLoaded", function(){
                changeDisplayJoinGroup();
            });
        </script>
    <?php } 
        // Om användaren inte är i någon group, då visas knapparna för att skapa eller joina en group 
        if($groupId == null){ 
    ?>      <!-- Knappar för att skapa och joina group -->
            <div class="groupWindowContainer">
                <nav class="groupMenu">
                    <h1>Create or Join a group!</h1>
                    <ul class="groupMenuList">        
                        <li><a href="" id="createGroup">Create Group</a></li>
                        <li><a href="" id="joinGroup">Join Group</a></li>
                    </ul>
                </nav>
            </div>
            <input type="button" id="closeGroupFormButton" value="X" />
    <?php }
        //Annars om användaren är med i någon group då visas leaderboard men också gruppkoden för att bjuda in spelare
        else {
    ?>
            <!-- Groupens leaderboard -->
            <div class="groupWindowContainer">
                <div id="leaderBoard">
                    <h1><?php echo "Group Code:" . $database->getGroupCode($groupId) ?><br> Leaderboard</h1>
                    <table>        
                        <tr>
                            <td>Rank</td>
                            <td>Username</td>
                            <td>Score</td>
                        </tr>
                    <?php 
                        //Hämtar alla groupens users från databasen med hjälp av groupId och sedan itererar igenom de för att skriva ut rankordningen baserad på poäng
                        
                        $rank = 1;
                        $users = $database->getGroupUsers($groupId);

                        foreach($users as $user){
                            echo "<tr>";
                            //Switch knappen används för att ge en highlight på de tre första spelare i rankordningen, annars visar resten som vanligt
                            switch ($rank) {
                                case '1':
                                    echo "<td style='color: gold'>" . $rank++ . "</td>";
                                    echo "<td style='color: gold'>" . $user["Username"] . "</td>";
                                    echo "<td style='color: gold'>" . $user["Score"] . "</td>";
                                    break;
                                case '2':
                                    echo "<td style='color: silver'>" . $rank++ . "</td>";
                                    echo "<td style='color: silver'>" . $user["Username"] . "</td>";
                                    echo "<td style='color: silver'>" . $user["Score"] . "</td>";
                                    break;
                                case '3':
                                    echo "<td style='color: #CD8032'>" . $rank++ . "</td>";
                                    echo "<td style='color: #CD8032'>" . $user["Username"] . "</td>";
                                    echo "<td style='color: #CD8032'>" . $user["Score"] . "</td>";
                                    break;
                                default:
                                    echo "<td>" . $rank++ . "</td>";
                                    echo "<td>" . $user["Username"] . "</td>";
                                    echo "<td>" . $user["Score"] . "</td>";
                                    break;
                            }
                            echo "</tr>";
                        }  ?>   
                    </table>
                    <input type="button" id="closeGroupFormButton" value="X" /> 
                </div>
            </div>
            <?php 
                }   
            ?>
    
    
    <!-- Formeln för att skapa en group -->
    <form method="POST" action="../group_management/createGroup.php" class="popupContainer" id="createGroupForm">
        <h1>Create Group</h1>
        <label for="groupName">Group Name: </label>
        <input type="text" name="groupName" placeholder="What your group will be called!" required minlength="4" /> <br>
        <!-- För att visa felmeddelande när man försöker skapa en grupp -->
        <div id="errorMessageCreateGrp" style="color: red;">
            <?php 
                echo $_SESSION["conditionGroupReg"];
                unset($_SESSION["conditionGroupReg"]);
            ?>
        </div>
        <input type="submit" name="createGroupButton" value="Create Group"/>  
    </form>

    <!-- Formen för att joina en group -->
    <form method="POST" action="../group_management/joinGroup.php" class="popupContainer" id="joinGroupForm">
        <h1>Join Group </h1>
        <label for="groupCode">Group Code: </label>
        <input type="text" name="groupCode" placeholder="Code shared from the group!" required /> <br>
        <!-- För att visa felmeddelande när man försöker joina en grupp -->
        <div id="errorMessageJoinGrp" style="color:red;">
            <?php
                echo $_SESSION["conditionGroupJoin"];
                unset($_SESSION["conditionGroupJoin"]);
            ?>
        </div>
        <input type="submit" name="joinGroupButton" value="Join Group" />
    </form>
</div>