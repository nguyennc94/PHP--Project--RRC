<?php    
    session_start();
    require 'connect.php';
    

    if(isset($_GET['leaguename'])){
        $leaguename = $_GET['leaguename'];
        if($leaguename == "UEFA Champions League"){
            // Sanitize $_GET['leaguename'] to ensure it's a number.
            $leaguename= filter_input(INPUT_POST, 'leaguename', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                
            // Build a query using ":id" as a placeholder parameter.
            $query = "SELECT * FROM teams WHERE position <= 4 ORDER BY position";
            //the PDO::prepare function returns a PDOStatement object
            $statement = $db->prepare($query);
            // Then execute the prepared statement.
            $statement->execute();
            $cham= $statement->fetchAll();
        }
        elseif($leaguename == "UEFA Europa League"){
            // Sanitize $_GET['leaguename'] to ensure it's a number.
            $leaguename= filter_input(INPUT_POST, 'leaguename', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                
            // Build a query using ":id" as a placeholder parameter.
            $query = "SELECT * FROM teams WHERE position BETWEEN 5 AND 7 ORDER BY position";
            //the PDO::prepare function returns a PDOStatement object
            $statement = $db->prepare($query);
            // Then execute the prepared statement.
            $statement->execute();
            $cham= $statement->fetchAll();
        }
        elseif($leaguename == "The Football Association Challenge Cup"){
            // Sanitize $_GET['leaguename'] to ensure it's a number.
            $leaguename= filter_input(INPUT_POST, 'leaguename', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                
            // Build a query using ":id" as a placeholder parameter.
            $query = "SELECT * FROM teams ORDER BY position";
            //the PDO::prepare function returns a PDOStatement object
            $statement = $db->prepare($query);
            // Then execute the prepared statement.
            $statement->execute();
            $cham= $statement->fetchAll();
        }
        elseif($leaguename == "Premier League"){
            // Sanitize $_GET['leaguename'] to ensure it's a number.
            $leaguename= filter_input(INPUT_POST, 'leaguename', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                
            // Build a query using ":id" as a placeholder parameter.
            $query = "SELECT * FROM teams ORDER BY position";
            //the PDO::prepare function returns a PDOStatement object
            $statement = $db->prepare($query);
            // Then execute the prepared statement.
            $statement->execute();
            $cham= $statement->fetchAll();
            }
        else{
            // Sanitize $_GET['leaguename'] to ensure it's a number.
            $leaguename= filter_input(INPUT_POST, 'leaguename', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                
            // Build a query using ":id" as a placeholder parameter.
            $query = "SELECT * FROM teams";
            //the PDO::prepare function returns a PDOStatement object
            $statement = $db->prepare($query);
            // Then execute the prepared statement.
            $statement->execute();
            $cham= $statement->fetchAll();
            }

    }


?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Our Teams</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?1" />
</head>
<body>
    <div id="wrapper">
        <div id="header">
            <h1><a href="homepage.php">English Premier League</a></h1>
        </div>
<ul id="menu">
    <li><a href="homepage.php" >Home</a></li>
    <li><a href="categories.php" >Tournament</a></li>
    <?php if(isset($_SESSION["role"])): ?>
    <?php if($_SESSION["role"] == 1): ?>
    <li><a href="new.php" >Add a Team</a></li>
    <li><a href="userlist.php" >List of Users</a></li>
    <?php endif ?>
    <?php endif ?>
    <?php if(isset($_SESSION["username"])): ?>
    <li id="log"> <a href="logout.php" >Sign out </a></li> 
    <?php endif ?>
    <?php if(!isset($_SESSION["username"])): ?>
    <li id="log"> <a href="login.php" >Sign in </a></li>
    <?php endif ?>
</ul> 
    <div id="all_teams">
  
        <div class="teams_list">
        
                <h2> <?php echo $_GET['leaguename'] ?></h2>
                <?php foreach($cham as $cham1): ?>
                    <h3><?php echo $cham1['teamname'] ?> </h3>
                <?php endforeach ?>
               
            
        
    </div>

    </div> 
</body>

</html>