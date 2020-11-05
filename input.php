<?php 
    require 'connect.php';
    require 'authentication.php';

    if($_POST['command'] == 'Create'){

      if((!empty($_POST['team'])) && (!empty($_POST['match'])) && (!empty($_POST['date'])) && (!empty($_POST['position'])) && (!empty($_POST['description']))){

    $team = $_POST['team'];
    $match = $_POST['match'];
    $matchday = $_POST['date'];
    $position = $_POST['position'];
    $description = $_POST['description'];
    
  // Sanitize user input to escape HTML entities and filter out dangerous characters
    $team= filter_input(INPUT_POST, 'team', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $match= filter_input(INPUT_POST, 'match', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $matchday= filter_input(INPUT_POST, 'date', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $position= filter_input(INPUT_POST, 'position', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description= filter_input(INPUT_POST, 'description', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
   // Build the parameterized SQL query and bind sanitized values to the parameters
    $query     = "INSERT INTO league (teams, matches, dateOfMatch, position, description) values (:teams, :matches, :dateOfMatch, :position, :description )";
    $statement = $db->prepare($query);   
    $statement->bindValue(':teams', $team);
    $statement->bindValue(':matches', $match);
    $statement->bindValue(':dateOfMatch', $matchday);
    $statement->bindValue(':position', $position);
    $statement->bindValue(':description', $description);

    // Execute the INSERT prepared statement.
    $statement->execute();

    // Determine the primary key of the inserted row.
    $insert_id = $db->lastInsertId();
    
    // Back to homepage
    header("Location: http://localhost:31337/Project/homepage.php") ;
    
      }
      else{
        echo "Please enter enough information for a new team.";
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
        $query     = "UPDATE league SET teams = :teams, matches = :matches, dateOfMatch = :dateOfMatch, position = :position, description = :description WHERE id = :id";
        $statement = $db->prepare($query);
        $statement->bindValue(':teams', $team);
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
      echo "Please enter enough information for a new team.";
    }
  }
    else{
    $id = $_GET['id'];
    // Sanitize user input to escape HTML entities and filter out dangerous characters.
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    // Build the parameterized SQL query and bind the sanitized values to the parameters
    $query = "DELETE FROM league WHERE id = :id";
    $statement = $db->prepare($query);
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    // back to homepage
    header("Location: http://localhost:31337/Project/homepage.php") ;
    }


    

?>