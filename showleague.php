<?php    
    session_start();
    require 'connect.php';
    

    if(isset($_GET['leaguename'])){
        $leaguename = $_GET['leaguename'];
        $a = trim($leaguename);
            // Sanitize $_GET['leaguename'] to ensure it's a number.
            $leaguename= filter_input(INPUT_POST, 'leaguename', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                
            // Build a query using ":id" as a placeholder parameter.
            $query = "SELECT * FROM teamtour WHERE leaguename = '{$a}' ";
            //the PDO::prepare function returns a PDOStatement object
            $statement = $db->prepare($query);
            // Then execute the prepared statement.
            $statement->execute();
            $cham= $statement->fetchAll();
       
  

    }


?>



<!DOCTYPE html>
<html  lang="en">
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
        
                <h2><a href="showcat.php?leaguename=<?php echo $_GET['leaguename']?>"> <?php echo $_GET['leaguename'] ?></a></h2>
                <?php foreach($cham as $cham1): ?>
                    <div class="teams_list">
                        <h3><?php echo $cham1['teamname'] ?></h3>
                    </div>
                <?php endforeach ?>
      
        </div>
    </div>
    </div>
</body>
</html>


