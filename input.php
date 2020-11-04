<?php 
    require 'connect.php';
    require 'authentication.php';

    if($_POST['command'] == 'Create'){

      if((!empty($_POST['title'])) && (!empty($_POST['content']))){

    $title = $_POST['title'];
    $content = $_POST['content'];
    
  // Sanitize user input to escape HTML entities and filter out dangerous characters
    $contents = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $title= filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

   // Build the parameterized SQL query and bind sanitized values to the parameters
    $query     = "INSERT INTO post (title, content) values (:title, :content)";
    $statement = $db->prepare($query);   
    $statement->bindValue(':title', $title);
    $statement->bindValue(':content', $content);

    // Execute the INSERT prepared statement.
    $statement->execute();

    // Determine the primary key of the inserted row.
    $insert_id = $db->lastInsertId();
    
    // Back to homepage
    header("Location: http://localhost:31337/WEB-A4/homepage.php") ;
    
      }
      else{
        echo "your title and content have to have at least 1 character.";
      }
      
    }
    elseif($_POST['command'] == 'Update')
    {
      if((!empty($_POST['title'])) && (!empty($_POST['content']))){

        $title = $_POST['title'];
        $content = $_POST['content'];
        $id = $_GET['id'];
        // Sanitize user input to escape HTML entities and filter out dangerous characters.
        $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $content = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $id      = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
        
        // Build the parameterized SQL query and bind the sanitized values to the parameters
        $query     = "UPDATE post SET title = :title, content = :content WHERE id = :id";
        $statement = $db->prepare($query);
        $statement->bindValue(':title', $title);        
        $statement->bindValue(':content', $content);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        
        // Execute the INSERT.
        $statement->execute();
        // Back to homepage
        header("Location: http://localhost:31337/WEB-A4/homepage.php") ;

    }
    else{
      echo "your title and content have to have at least 1 character.";
    }
  }
    else{
    $id = $_GET['id'];
    // Sanitize user input to escape HTML entities and filter out dangerous characters.
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    // Build the parameterized SQL query and bind the sanitized values to the parameters
    $query = "DELETE FROM post WHERE id = :id";
    $statement = $db->prepare($query);
    $statement->bindValue(':id', $id, PDO::PARAM_INT);
    $statement->execute();
    // back to homepage
    header("Location: http://localhost:31337/WEB-A4/homepage.php") ;
    }


    

?>