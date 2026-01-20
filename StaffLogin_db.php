<?php 
  // require 'config/session.php'; 
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }
  require 'config/db.php';
  if(isset($_POST['type']) && $_POST['type'] == 'login'){
    $imam_id  = $_POST['imam_id'];
    $pword = $_POST['pword'];
    $result = array();

    $stmt = $conq->prepare("SELECT * FROM imams WHERE imam_id = ?");
    $stmt->bind_param("i", $imam_id );
    $stmt->execute();
    $res = $stmt->get_result();
    if($res->num_rows == 0){
      $result['success'] = 'false';
      $result['message'] = 'Wrong Details. Please Enter correct Details';
    } 
    else {
      $row = $res->fetch_object();
      if($row->password != $pword){
        $result['success'] = 'false';
        $result['message'] = 'Wrong Details. Please Enter correct Details';
      } else { 
        $_SESSION['user_idAdm'] = $row->imam_id ;
        $_SESSION['surnameAdm'] = $row->fullname;
        $_SESSION['roleAdm'] = $row->role;
        $_SESSION['imgAdm'] = $row->photo;
        $_SESSION['authAdmin'] = 3;
        $result['direction'] = ($row->role == 2) ? 'official/': 'admin/';
        $result['success'] = 'true';
        $result['message'] = 'Login Successful';
      }
    }
    echo json_encode($result);
  }