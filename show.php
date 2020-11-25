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


    $query1 = "SELECT * FROM comment WHERE teamsId = :id ORDER BY id DESC";
    //the PDO::prepare function returns a PDOStatement object
    $statement1 = $db->prepare($query1);

    // Bind the :id parameter in the query to the previously
    // sanitized $id specifying a type of INT.
    $statement1->bindValue(':id', $id, PDO::PARAM_INT);
    // Then execute the prepared statement.
    $statement1->execute();
    $comment= $statement1->fetchAll();

    
    $query2 = "SELECT * FROM teamtour WHERE teamname = ( SELECT teamname FROM teams WHERE id = :id)";
    //the PDO::prepare function returns a PDOStatement object
    $statement2 = $db->prepare($query2);

    // Bind the :id parameter in the query to the previously
    // sanitized $id specifying a type of INT.
    $statement2->bindValue(':id', $id, PDO::PARAM_INT);
    // Then execute the prepared statement.
    $statement2->execute();
    $tourna= $statement2->fetchAll();

    }

    if(isset($_POST['command'])){
       if($_POST['command'] == 'Post'){
    
        if(isset($_SESSION["username"])){
    
          if (empty($_POST['cap'])) {
            echo '<script language="javascript">';
            echo 'alert("The captcha is required before commenting !!!")';
            echo '</script>';
          }
          else{
            // If the captcha is valid 
            if ($_POST['cap'] == $_SESSION['captcha']) {
     
              if(!empty($_POST['cont'])){
    
              $name = $_SESSION['username'];
              $role =  $_SESSION['role'];
              $content = $_POST['cont'];
              $teamsId = $_POST['teamsid'];
    
              
            // Sanitize user input to escape HTML entities and filter out dangerous characters
              $content= filter_input(INPUT_POST, 'cont', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
              
            // Build the parameterized SQL query and bind sanitized values to the parameters
              $query     = "INSERT INTO comment (username, content, teamsId, userrole) values (:username, :content, :teamsId, :userrole)";
              $statement = $db->prepare($query);   
              $statement->bindValue(':username', $name);
              $statement->bindValue(':content', $content);
              $statement->bindValue(':teamsId', $teamsId);
              $statement->bindValue(':userrole', $role);
              // Execute the INSERT prepared statement.
              $statement->execute();
    
              // Determine the primary key of the inserted row.
              $insert_id = $db->lastInsertId();
              
              // Back to homepage
              header("Location: http://localhost:31337/Project/show.php?id='{$teamsId}' ") ;
          }
          else{
            echo '<script language="javascript">';
            echo 'alert("Please enter comment about the team")';
            echo '</script>';
          }
          }
          else{
          echo '<script language="javascript">';
          echo 'alert("The captcha does not match !!!")';
          echo '</script>';
          
        }
      }
        
        }
      
    
        else{
          if((!empty($_POST['cont'])) && (!empty($_POST['commenter']))){
            $author = $_POST['commenter'];
            $content = $_POST['cont'];
            $teamsId = $_POST['teamsid'];

            if (empty($_POST['cap'])) {
              echo '<script> alert("The captcha is required before commenting !!!");</script>';
            }
            else{
    
              // If the captcha is valid 
              if ($_POST['cap'] == $_SESSION['captcha']) {
    
             
            
              
            // Sanitize user input to escape HTML entities and filter out dangerous characters
              $content= filter_input(INPUT_POST, 'cont', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
              $author= filter_input(INPUT_POST, 'commenter', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
              
            // Build the parameterized SQL query and bind sanitized values to the parameters
              $query     = "INSERT INTO comment (username, content, teamsId) values (:username, :content, :teamsId)";
              $statement = $db->prepare($query);   
              $statement->bindValue(':username', $author);
              $statement->bindValue(':content', $content);
              $statement->bindValue(':teamsId', $teamsId);
              // Execute the INSERT prepared statement.
              $statement->execute();
    
              // Determine the primary key of the inserted row.
              $insert_id = $db->lastInsertId();
              
              // Back to homepage
              header("Location: http://localhost:31337/Project/show.php?id={$teamsId} ") ;
            }
            else{
              echo '<script language="javascript">';
              echo 'alert("The captcha does not match !!!")';
              echo '</script>';
              
            }
          }
        }
          else{
              echo '<script language="javascript">';
              echo 'alert("Please enter your name and comment about the team")';
              echo '</script>';
          }
        
      }
    }
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Our Teams</title>
    <link rel="stylesheet" type = "text/css" href = "style.css?1" />
</head>
<body>
<?php foreach($team as $team1): ?>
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
        
                <h2>We Are <?php echo $team1['teamname'] ?></h2>
                <p>
                <small>
                Current Position on table: <?php  echo $team1['position'] ?> <br>
                Upcoming Match: <?php echo $team1['matches'] ?> <br>
                <?php $date = $team1['dateOfMatch'] ?>
                <?php $time = date('l F d, Y H:i a ', strtotime($date)) ?>
                ON... <?php echo $time ?><br>
                Understand More about the team: 
                <?php echo $team1['description'] ?> <br>
                Tournament:  
                <?php $cou = $statement2->rowCount()?>
                <?php $num = 0?>
                <?php foreach($tourna as $tourna1): ?>                
                <?php echo  $tourna1['leaguename'] ?>
                <?php $num = $num + 1 ?>
                <?php if($num < $cou): ?>
                <?php echo ", " ?>
                <?php endif ?>
                <?php endforeach ?>
                </small>
                </p>
                <?php if(isset($_SESSION["role"])): ?>
                <?php if($_SESSION["role"] == 1): ?>
                <a href="edit.php?id=<?php echo $team1['id']?>">Edit</a>
                <?php endif ?>
                <?php endif ?>
                
            <div class='comment'>
                <h4> Comments about the team </h4>
                <small class="a">
                <?php foreach($comment as $comment1): ?>
                Author: <?php echo $comment1['username'] ?><br>
                Content: <?php echo $comment1['content'] ?><br>
                    <?php if(isset($_SESSION["role"])): ?>
                        <?php if($_SESSION["role"] == 1): ?>
                            <?php if($comment1['userrole'] != 1): ?> 
                                <a href="editcomment.php?id=<?php echo $comment1['id']?>">Moderate</a></br>
                            <?php endif ?>
                        <?php endif ?>   
                    <?php endif ?>  
                <?php endforeach ?>
                </small>
            </div>
            <form method="post">  
                <?php if(!isset($_SESSION["username"])): ?>
                    <label for="commenter"><b>Author name</b></label>
                    <input type="text" placeholder="Enter author name" name="commenter" id="commenter" value="<?php echo isset($_POST['commenter']) ? $_POST['commenter'] : '' ?>">
                <?php endif ?>              
                <label for="cont"><b>Comment</b></label>
                <textarea name="cont" id="cont"><?php echo isset($_POST['cont']) ? $_POST['cont'] : '' ?></textarea>
                <br>
                <?php if(!isset($_SESSION["username"])): ?>
                <label for="captcha"><b>Please Enter the Captcha Text</b></label>
                <img id="cap" src="captcha.php">
                <br>
                <lable for="cap"></lable>
                <input type="text" name="cap"/> 
                <?php endif ?>
                <br>
               
               

                <input id = "but" type="submit" name="command" value="Post" />
                <input type="hidden" name="teamsid" value="<?php echo $team1['id'] ?>"/>
            </form>
        </div>
        
    </div>

    </div> 
</body>
<?php endforeach ?>
</html>