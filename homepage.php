<?php 
session_start();
require 'connect.php';
$query1 = "SELECT * 
        FROM tournament";
        $statement1 = $db->prepare($query1); // Returns a PDOStatement object.
        $statement1->execute(); // The query is now executed.
        $tour= $statement1->fetchAll();



if(!isset($_POST['tour'])){
    if(empty($_GET['order'])){
        $a= 'matches';
    }
    else{
        $a = $_GET['order'];
    }
        $query = "SELECT * 
        FROM teams
        ORDER BY $a";
        $statement = $db->prepare($query); // Returns a PDOStatement object.
        $statement->execute(); // The query is now executed.
        $team= $statement->fetchAll();
}

else{
    if($_POST['tour'] == 'all'){

        if(empty($_POST['search']))
            {
        
                $query = "SELECT * 
                FROM teams";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
        else{
                $b = $_POST['search'];
                $query = "SELECT * 
                FROM teams
                WHERE teamname LIKE '%{$b}%'    ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
    }
    elseif($_POST['tour'] == 'Premier League')
    {
        if(empty($_POST['search']))
            {

                $query = "SELECT * FROM `teams` WHERE  teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'Premier League') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
        else{
                $b = $_POST['search'];
                $query = "SELECT * FROM `teams` WHERE teamname LIKE '%{$b}%' AND teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'Premier League') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
    }
    elseif($_POST['tour'] == 'UEFA Champions League')
    {
        if(empty($_POST['search']))
            {

                $query = "SELECT * FROM `teams` WHERE  teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'UEFA Champions League') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
        else{
                $b = $_POST['search'];
                $query = "SELECT * FROM `teams` WHERE teamname LIKE '%{$b}%' AND teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'UEFA Champions League') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
    }
    elseif($_POST['tour'] == 'UEFA Europa League')
    {
        if(empty($_POST['search']))
            {

                $query = "SELECT * FROM `teams` WHERE  teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'UEFA Europa League') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
        else{
                $b = $_POST['search'];
                $query = "SELECT * FROM `teams` WHERE teamname LIKE '%{$b}%' AND teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'UEFA Europa League') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
    }
    elseif($_POST['tour'] == 'The Football Association Challenge Cup')
    {
        if(empty($_POST['search']))
            {

                $query = "SELECT * FROM `teams` WHERE  teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'The Football Association Challenge Cup') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
        else{
                $b = $_POST['search'];
                $query = "SELECT * FROM `teams` WHERE teamname LIKE '%{$b}%' AND teamname IN (SELECT teamname FROM `teamtour` WHERE leaguename = 'The Football Association Challenge Cup') ";
                $statement = $db->prepare($query); // Returns a PDOStatement object.
                $statement->execute(); // The query is now executed.
                $team= $statement->fetchAll();
            }
    }
}
$results_per_page = 15;
$number_of_results = $statement->rowCount();
$number_of_pages = ceil($number_of_results/$results_per_page);
$page = 0;
if (!isset($_GET['page'])) {
    $page = 1;
} else {
    $page = $_GET['page'];
}
$this_page_first_result = ($page-1)*$results_per_page;
$query2= $query .= " LIMIT {$this_page_first_result},{$results_per_page}";
$statement2 = $db->prepare($query2); // Returns a PDOStatement object.
$statement2->execute(); // The query is now executed.
$team= $statement2->fetchAll();


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PREMIER LEAGUE</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?4" />
</head>
<body>
    <div id="wrapper">
            
        <div id="header">
            <?php if(isset($_SESSION["username"])): ?>
            <span> Welcome Back, <?php echo $_SESSION["username"] ?></span>
            <?php endif ?>
            <h1><a href="homepage.php">Welcome To The Best Scoccer League In The World </a></h1>
        </div> 
        <ul id="menu">  
            <li><a href="homepage.php" >Home</a></li>
            <li><a href="categories.php" >Tournament</a></li>
            <?php if(isset($_SESSION["role"])): ?>
            <?php if($_SESSION["role"] == 1): ?>
            <li><a href="new.php" >Add a team</a></li>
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
        <div id="sort">
        <?php if(isset($_SESSION["role"])): ?>
        <?php if($_SESSION["role"] == 1): ?>
                <p>Filter by</p>
                <p><a href="http://localhost:31337/Project/homepage.php?order=teamname ">Teams'name </a> <p>
                <p><a href="http://localhost:31337/Project/homepage.php?order=dateOfMatch">Date of Match </a> <p>
                <p><a href="http://localhost:31337/Project/homepage.php?order=position">Position </a> <p>
        <?php endif ?>   
        <?php endif ?> 
        </div>
        <div id="search">
            <form method="post">
            <select name = "tour" id="cato">   
                <option value="all">All tournament </option>
                <?php foreach($tour as $tour1): ?>
                <option value = "<?php echo $tour1['leaguename'] ?>"><?php echo $tour1['leaguename'] ?></option> 
                <?php endforeach ?>
            </select> <br>
                
            <input name="search" id="search1"/><button id="searching"><b>Search</b></button>
            </form>
        </div>
        <?php foreach($team as $team1): ?>
        <div class="teams_list">
            <h2><a href="show.php?id=<?php echo $team1['id']?>"><?php echo $team1['teamname'] ?></a></h2>
            
        </div>
        <?php endforeach ?>
        <?php if($number_of_results > $results_per_page): ?>
        <div id = "pagin"> 
        <?php for ($page=1;$page<=$number_of_pages;$page++): ?>
        <a href="homepage.php?page=<?php echo $page ?>"><?php echo $page ?></a>
        <?php endfor ?>  
        </div> 
        <?php endif ?>
    </div>
    </div>
</body>

</html>
