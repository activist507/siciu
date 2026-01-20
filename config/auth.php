<?php 
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }
  if(!isset($_SESSION['authAdmin'])){
    echo "<script>
        window.location = '../'
      </script>";
  }
  if($_SESSION['authAdmin'] !== 3){
    echo "<script>
        window.location = '../'
      </script>";
  }
  


?>
