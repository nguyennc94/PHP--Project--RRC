<?php    
    session_start();
    require 'connect.php';

    if(isset($_GET['id'])){
        $id = $_GET['id'];
    // Sanitize $_GET['id'] to ensure it's a number.
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        
    // Build a query using ":id" as a placeholder parameter.
    $query = "SELECT * FROM teams WHERE id = :id";
    //the PDO::prepare function returns a PDOStatement object
    $statement = $db->prepare($query);

    // Bind the :id parameter in the query to the previously
    // sanitized $id specifying a type of INT.
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    // Then execute the prepared statement.
    $statement->execute();
    $team= $statement->fetchAll();
    }
?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Our Teams</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?2" />
</head>
<body>
<?php foreach($team as $team1): ?>
    <div id="wrapper">
        <div id="header">
            <h1><a href="homepage.php">English Premier League</a></h1>
        </div>
<ul id="menu">
    <li><a href="homepage.php" >Home</a></li>
    <?php if(isset($_SESSION["role"])): ?>
    <?php if($_SESSION["role"] == 1): ?>
    <li><a href="new.php" >Add a Team</a></li>
    <?php endif ?>
    <?php endif ?>
    <li id="log"> <a href="logout.php" >Sign out </a></li> 
</ul> 
    <div id="all_teams">
  
        <div class="teams_list">
        
                <h2>We Are <?php echo $team1['teamname'] ?></h2>
                <p>
                <small>
                Current Position on table: <?php  echo $team1['position'] ?> </br>
                Upcoming Match: <?php echo $team1['matches'] ?> </br>
                <?php $date = $team1['dateOfMatch'] ?>
                <?php $time = date('l F d, Y H:i a ', strtotime($date)) ?>
                ON... <?php echo $time ?></br>
                Understand More about the team: 
                <?php echo $team1['description'] ?>
                </small>
                </p>
                <?php if(isset($_SESSION["role"])): ?>
                <?php if($_SESSION["role"] == 1): ?>
                <button><a href="edit.php?id=<?php echo $team1['id']?>">edit</a> </button>
                <?php endif ?>
                <?php endif ?>
            <div class='blog_content'>
                <!-- use to display comment --> 
                
            </div>
        </div>
        <?php endforeach ?>
    </div>

    </div> 
</body>
</html>