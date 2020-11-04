<?php    

    require 'connect.php';

    if(isset($_GET['id'])){
        $id = $_GET['id'];
    // Sanitize $_GET['id'] to ensure it's a number.
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        
    // Build a query using ":id" as a placeholder parameter.
    $query = "SELECT * FROM league WHERE id = :id";
    //the PDO::prepare function returns a PDOStatement object
    $statement = $db->prepare($query);

    // Bind the :id parameter in the query to the previously
    // sanitized $id specifying a type of INT.
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    // Then execute the prepared statement.
    $statement->execute();
    $league= $statement->fetchAll();
    }
?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo $league1['teams'] ?> </title>
    <link rel="stylesheet" type = "text/css" href = "style.css?1" />
</head>
<body>
<?php foreach($league as $league1): ?>
    <div id="wrapper">
        <div id="header">
            <h1><a href="homepage.php"><?php echo $post['title'] ?> </a></h1>
        </div> <!-- END div id="header" -->
<ul id="menu">
    <li><a href="homepage.php" >Home</a></li>
    <li><a href="newpost.php" >New Post</a></li>
</ul> <!-- END div id="menu" -->
    <div id="all_teams">
  
        <div class="teams_list">
        
                <h2>We Are <?php echo $league1['teams'] ?></h2>
                <p>
                <small>
                Current Position on table <?php  echo $league1['position'] ?>
                Upcoming Match <?php echo $league1['matches'] ?>
                <?php $date = $league1['dateOfMatch'] ?>
                <?php $time = date('F d, y, H:i a', strtotime($date)) ?>
                ON...<?php echo $time ?> - <a href="edit.php?id=<?php echo $league1['id']?>">edit</a>
                Understand More about the team
                <?php echo $league1['description'] ?>
                </small>
                </p>
            <div class='blog_content'>
                <!-- use to display comment --> 
                
            </div>
        </div>
        <?php endforeach ?>
    </div>

    </div> <!-- END div id="wrapper" -->
</body>
</html>