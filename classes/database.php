<?php 
    /*
    Filnamn: database.php
    Författare: Apostolos Karamitsas
    Klass: DT058G
    Beskrivning: Klassdefinition av klassen database, här finns de flesta funktioner för att lägga till och hantera information i databasen
    */
    
    class Database{
        
        function __construct(){
            //Deklarerar databasinformation
            $dbservername = "#######";
            $dbusername = "#######";
            $dbpassword = "#######";
            //Försöker skaffa en koppling till databasen med PDO, om det misslyckas visas error meddelandet istället
            try{
                $this->PDO = new PDO("mysql:host=$dbservername;dbname=#####",$dbusername,$dbpassword);
                $this->PDO->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            }   
            catch(PDOException $e){
                echo $e->getMessage();
            }
        }

        //Funktion för att lägga till en user i databasen, förbereder en $stmt, förbinder värderna och exekverar
        function addToDatabase(User $user){
            $stmt = $this->PDO->prepare("INSERT INTO User(Username, Password, Email) 
            VALUES(:Username, :Password, :Email)");
            $stmt->bindValue(':Username', $user->getUserName());
            $stmt->bindValue(':Password', $user->getPassword());
            $stmt->bindValue(':Email', $user->getEmail());
            $stmt->execute();
        }
        //Funktion för att kontrollera om ett användarnamn redan finns i databasen, dvs om någon user redan har det namnet 
        function checkUsername($username){
            $stmt = $this->PDO->prepare("Select * FROM User Where Username = :Username ");
            $stmt->bindValue(':Username', $username);
            $stmt->execute();
            //Hämtar raden som fyller vår querry
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            //om raden finns (true) då returneras true, annars false
            if($row){
                return true;
            } else {
                return false;
            }
        }
        //Funktion för att kontrollera om ett email address redan finns vid kontoskapelse, likadan uppbyggnad som för användarnamnet
        function checkEmail($email){
            $stmt = $this->PDO->prepare("Select * FROM User Where Email = :Email");
            $stmt->bindValue(':Email', $email);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($row){
                return true;
            } else {
                return false;
            }

        }
        //Funktion för att logga in en användare
        function loginDatabase($username, $password){
            $stmt = $this->PDO->prepare("Select Password FROM User Where Username = :Username");
            $stmt->bindValue(':Username', $username);
            $stmt->execute();
            //Hämtar users rad med information
            $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
            //Om en user finns baserad på username
            if($userRow){
                //Hämta dess lösenord och verifiera att hash lösenorden är samma. Returnera true eller false baserad på resultatet
                $actualUserPassword = $userRow['Password'];
                if(password_verify($password, $actualUserPassword)){
                    return true;
                } else {
                    return false;
                }
            }
            return false;
        }

        //Funktion för att kontrollera om gruppnamn redan är upptagen
        function checkGroupName($groupName){
            $stmt = $this->PDO->prepare("Select * FROM Groups Where GroupName = :GroupName");
            $stmt->bindValue(":GroupName", $groupName);
            $stmt->execute();
            //Hämtar informationraden om gruppen
            $groupRow = $stmt->fetch(PDO::FETCH_ASSOC);
            //Om grupprad finns dvs att namnet redan är upptagen, false betyder att den inte är tillgänglig
            if($groupRow){
                return false;
            } 
            return true;
        }

        //Funktion för att lägga till en grupp i databasen, här läggs till gruppnamn och gruppkoden
        function addGroupDatabase(Group $group){
            $stmt = $this->PDO->prepare("INSERT INTO Groups(GroupName, GroupCode)
            VALUES(:GroupName , :GroupCode)");
            $stmt->bindValue(':GroupName', $group->getGroupName());
            $stmt->bindValue(':GroupCode', $group->getGroupCode());
            $stmt->execute();
        }

        //Funktion för att kontrollera om gruppkoden (dvs kodden för att joina en grupp, inte ID) finns, likadan uppbyggnad som förra funktioner
        function checkGroupCode($groupCode){
            $stmt = $this->PDO->prepare("SELECT * FROM Groups WHERE GroupCode = :GroupCode");
            $stmt->bindValue(':GroupCode', $groupCode);
            $stmt->execute();

            $groupRow = $stmt->fetch(PDO::FETCH_ASSOC);

            if($groupRow){
                return true;
            } 
            return false;
        }
        //Funktion för att hämta gruppkoden baserad på gruppens ID
        function getGroupCode($groupId){
            $stmt = $this->PDO->prepare("SELECT GroupCode FROM Groups WHERE GroupId = :groupId");
            $stmt->bindValue(":groupId", $groupId);
            $stmt->execute();

            $groupRow = $stmt->fetch(PDO::FETCH_ASSOC);
            return $groupRow["GroupCode"];
        }
        //Funktion för att hämta grppId från en specifik användare
        function userInGroup($username){
            $stmt = $this->PDO->prepare("SELECT GroupId FROM User Where Username = :Username");
            $stmt->bindValue(':Username', $username);
            $stmt->execute();

            $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
            if($userRow["GroupId"]){
                return $userRow["GroupId"];
            }
            return null;
        }
        //funktion för att hämta gruppID från själva groupkoden
        function getGroupId($groupCode){
            $stmt = $this->PDO->prepare("SELECT GroupId FROM Groups Where GroupCode = :GroupCode");
            $stmt->bindValue(':GroupCode', $groupCode);
            $stmt->execute();

            $groupRow = $stmt->fetch(PDO::FETCH_ASSOC);
            if($groupRow){
                return $groupRow["GroupId"];
            }
            return false;
        }
        //funktion för att lägga till användare till en grupp
        function addUserToGroup($groupId, $username){
            $stmt = $this->PDO->prepare("UPDATE User SET GroupId = :GroupId WHERE Username = :Username");
            $stmt->bindValue(":GroupId", $groupId);
            $stmt->bindValue(":Username", $username);
            $stmt->execute();
        }
        //funktion för att hämta alla användare som finns i en grupp
        function getGroupUsers($groupId){
            $stmt = $this->PDO->prepare("SELECT Username, Score FROM User WHERE GroupId = :GroupId ORDER BY Score DESC");
            $stmt->bindValue(":GroupId", $groupId);
            $stmt->execute();

            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $users;
        }
        //funktion för att hämta en användarens score
        function getScore($username){
            $stmt = $this->PDO->prepare("SELECT Score FROM User WHERE  Username = :username");
            $stmt->bindValue(":username", $username);
            $stmt->execute();

            $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
            return $userRow["Score"];
        }
        //funktion för att lägga till poäng till en användarens score men också uppdatera hens lastplayedDate(sista datum hen spelade quizen)
        function addPointsDate($username, $points, $lastplayedDate){
            $stmt = $this->PDO->prepare("UPDATE User SET Score = Score + :points , datePlayed = :lastplayedDate WHERE Username = :username" );
            $points = (int)$points;
            $stmt->bindValue(":points", $points);
            $stmt->bindValue(":lastplayedDate", $lastplayedDate);
            $stmt->bindValue(":username", $username);

            $stmt->execute();
        }
        //funktion för att kontrollera om en spelare har spelat quizen idag (endast om den spelat klart)
        function hasPlayedToday($username){
            $date = date("Y-m-d");
            //hämtar datumet
            $stmt = $this->PDO->prepare("SELECT datePlayed FROM User Where Username = :username");
            $stmt->bindValue(":username", $username);
            $stmt->execute();
            //Jamför datumet med dagens datum
            $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
            $datePlayed = $userRow["datePlayed"];
            if($date == $userRow["datePlayed"]){
                return true;
            } else {
                return false;
            }
        }

    }
?>