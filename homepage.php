<?php 
require 'connect.php';
if(empty($_GET['order'])){
    $a= 'matches';
}
else{
    $a = $_GET['order'];
}
   
        $query = "SELECT * 
        FROM league
        ORDER BY $a";
        $statement = $db->prepare($query); // Returns a PDOStatement object.
        $statement->execute(); // The query is now executed.
        $league= $statement->fetchAll();


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>PREMIER LEAGUE</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?2" />
</head>
<body>
    <div id="wrapper">
        <div id="header">
            <h1><a href="homepage.php">Welcome To The Best Scoccer League In The World </a></h1>
        </div> 
        <ul id="menu">
            <li><a href="homepage.php" class='active'>Home</a></li>
            <li><a href="new.php" >Add a team</a></li>
        </ul> 
        <div id="all_teams">
        <div id="sort">
                <p>Filter by</p>
                <p><a href="http://localhost:31337/Project/homepage.php?order=teams DESC">Teams'name </a> <p>
                <p><a href="http://localhost:31337/Project/homepage.php?order=dateOfMatch">Date of Match </a> <p>
                <p><a href="http://localhost:31337/Project/homepage.php?order=position">Position </a> <p>
        </div>
        <?php foreach($league as $league1): ?>
        <div class="teams_list">
            <h2><a href="show.php?id=<?php echo $league1['id']?>"><?php echo $league1['teams'] ?></a></h2>
            
        </div>
        <?php endforeach ?>

    </div>
    
    </div>
</body>
</html>
