<?php 
    session_start();
    require 'connect.php';
    require 'authentication.php';
    function disemvowel($string){
      return str_replace(array('a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U'), '', $string);
      }
    if($_POST['command'] == 'Create'){

      if((!empty($_POST['team'])) && (!empty($_POST['match'])) && (!empty($_POST['date'])) && (!empty($_POST['position'])) && (!empty($_POST['description']))){

    $team = $_POST['team'];
    $match = $_POST['match'];
    $matchday = $_POST['date'];
    $position = $_POST['position'];
    $description = $_POST['description'];
    $userId = $_SESSION['userId'];
    
  // Sanitize user input to escape HTML entities and filter out dangerous characters
    $team= filter_input(INPUT_POST, 'team', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $match= filter_input(INPUT_POST, 'match', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $matchday= filter_input(INPUT_POST, 'date', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $position= filter_input(INPUT_POST, 'position', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description= filter_input(INPUT_POST, 'description', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
   // Build the parameterized SQL query and bind sanitized values to the parameters
    $query     = "INSERT INTO teams (teamname, matches, dateOfMatch, position, description, userId) values (:teamname, :matches, :dateOfMatch, :position, :description, :userId )";
    $statement = $db->prepare($query);   
    $statement->bindValue(':teamname', $team);
    $statement->bindValue(':matches', $match);
    $statement->bindValue(':dateOfMatch', $matchday);
    $statement->bindValue(':position', $position);
    $statement->bindValue(':description', $description);
    $statement->bindValue(':userId', $userId);
    // Execute the INSERT prepared statement.
    $statement->execute();

    // Determine the primary key of the inserted row.
    $insert_id = $db->lastInsertId();
    
    // Back to homepage
    header("Location: http://localhost:31337/Project/homepage.php") ;
    
      }
      else{
        echo '<script language="javascript">';
        echo 'alert("Please enter enough information for team")';
        echo '</script>';
      }
      
    }
    elseif($_POST['command'] == 'Update')
    {
      if((!empty($_POST['team'])) && (!empty($_POST['match'])) && (!empty($_POST['date'])) && (!empty($_POST['position'])) && (!empty($_POST['description']))){

        $team = $_POST['team'];
        $match = $_POST['match'];
        $matchday = $_POST['date'];
        $position = $_POST['position'];
        $description = $_POST['description'];
        $id = $_GET['id'];
        // Sanitize user input to escape HTML entities and filter out dangerous characters.
        $id      = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        $team= filter_input(INPUT_POST, 'team', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $match= filter_input(INPUT_POST, 'match', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $matchday= filter_input(INPUT_POST, 'date', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $position= filter_input(INPUT_POST, 'position', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $description= filter_input(INPUT_POST, 'description', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
 
        // Build the parameterized SQL query and bind the sanitized values to the parameters
        $query     = "UPDATE teams SET teamname = :teamname, matches = :matches, dateOfMatch = :dateOfMatch, position = :position, description = :description WHERE id = :id";
        $statement = $db->prepare($query);
        $statement->bindValue(':teamname', $team);
        $statement->bindValue(':matches', $match);
        $statement->bindValue(':dateOfMatch', $matchday);
        $statement->bindValue(':position', $position);
        $statement->bindValue(':description', $description);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        
        // Execute the INSERT.
        $statement->execute();
        // Back to homepage
        header("Location: http://localhost:31337/Project/homepage.php") ;

    }
    else{
      echo '<script language="javascript">';
      echo 'alert("Please enter enough information for team")';
      echo '</script>';
    }
  }
  elseif($_POST['command'] == 'Delete'){
    $id = $_GET['id'];
    // Sanitize user input to escape HTML entities and filter out dangerous characters.
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    // Build the parameterized SQL query and bind the sanitized values to the parameters
    $query = "DELETE FROM teams WHERE id = :id";
    $statement = $db->prepare($query);
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    // back to homepage
    header("Location: http://localhost:31337/Project/homepage.php") ;
    }
  
    elseif($_POST['command'] == 'Delete User'){
      $id = $_GET['id'];
      // Sanitize user input to escape HTML entities and filter out dangerous characters.
      $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
      // Build the parameterized SQL query and bind the sanitized values to the parameters
      $query = "DELETE FROM users WHERE id = :id";
      $statement = $db->prepare($query);
      $statement->bindValue(':id', $id, PDO::PARAM_INT);
      $statement->execute();
      // back to homepage
      header("Location: http://localhost:31337/Project/userlist.php") ;
      }
      elseif($_POST['command'] == 'Update User')
      {
        if((!empty($_POST['uname'])) && (!empty($_POST['name'])) && (!empty($_POST['role'])) && (!empty($_POST['password'])) && (!empty($_POST['password1']))){
  
          $username = $_POST['uname'];
          $name = $_POST['name'];
          $role = $_POST['role'];
          $password = $_POST['password'];
          $password1 = $_POST['password1'];
          $password_hash = password_hash($password, PASSWORD_DEFAULT);
          $id = $_GET['id'];
          // Sanitize user input to escape HTML entities and filter out dangerous characters.
          $id      = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
          $username= filter_input(INPUT_POST, 'uname', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
          $name= filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
          $role= filter_input(INPUT_POST, 'role', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
          $password= filter_input(INPUT_POST, 'password', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
          $password1 = filter_input(INPUT_POST, 'password1', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
   
          // Build the parameterized SQL query and bind the sanitized values to the parameters
          $query     = "UPDATE users SET username = :uname, name = :name, role = :role, password = :password WHERE id = :id";
          $statement = $db->prepare($query);
          $statement->bindValue(':uname', $username);
          $statement->bindValue(':name', $name);
          $statement->bindValue(':role', $role);
          $statement->bindValue(':password', $password_hash);
          $statement->bindValue(':id', $id, PDO::PARAM_INT);
          
          // Execute the INSERT.
          $statement->execute();
          // Back to homepage
          header("Location: http://localhost:31337/Project/userlist.php") ;
  
      }
      else{
        
          echo '<script language="javascript">';
          echo 'alert("Please enter enough information for user")';
          echo '</script>';
          
      }
    }
    elseif($_POST['command'] == 'Post'){
    if(isset($_SESSION["username"])){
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
      if((!empty($_POST['cont'])) && (!empty($_POST['commenter']))){

          $author = $_POST['commenter'];
          $content = $_POST['cont'];
          $teamsId = $_POST['teamsid'];
        
          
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
          echo 'alert("Please enter your name and comment about the team")';
          echo '</script>';
      }
    }
  }

  elseif($_POST['command'] == 'Delete Comment'){
    $teamsId = $_POST['teamsid'];
    $id = $_POST['id'];
    // Sanitize user input to escape HTML entities and filter out dangerous characters.
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    // Build the parameterized SQL query and bind the sanitized values to the parameters
    $query = "DELETE FROM comment WHERE id = :id";
    $statement = $db->prepare($query);
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    // back to homepage
    header("Location: http://localhost:31337/Project/show.php?id={$teamsId} ") ;
   }


   

  elseif($_POST['command'] == 'Disemvowel'){
    $content = $_POST['content'];
    $id = $_POST['id'];
    $teamsId = $_POST['teamsid'];
    $content1= disemvowel($content);
    $query     = "UPDATE comment SET content = :content WHERE id = :id";
    $statement = $db->prepare($query);
    $statement->bindValue(':content', $content1);
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    
    // Execute the INSERT.
    $statement->execute();
    // Back to homepage
    header("Location: http://localhost:31337/Project/show.php?id={$teamsId} ") ;

}


if($_POST['command'] == 'Add a Tournament'){

  if((!empty($_POST['league']))){

$leaguename = $_POST['league'];


// Sanitize user input to escape HTML entities and filter out dangerous characters
$leaguename= filter_input(INPUT_POST, 'league', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// Build the parameterized SQL query and bind sanitized values to the parameters
$query     = "INSERT INTO tournament (leaguename) values (:leaguename)";
$statement = $db->prepare($query);   
$statement->bindValue(':leaguename', $leaguename);

// Execute the INSERT prepared statement.
$statement->execute();

// Determine the primary key of the inserted row.
$insert_id = $db->lastInsertId();

// Back to homepage
header("Location: http://localhost:31337/Project/categories.php") ;

  }
  else{
    echo '<script language="javascript">';
    echo 'alert("Please enter name of tournament")';
    echo '</script>';
  }
  
}
?>