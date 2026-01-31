<?php 
  // require 'config/session.php'; 
  if(session_status() === PHP_SESSION_NONE){
    session_start();
  }
  require 'config/db.php';

  if(isset($_POST['type']) && $_POST['type'] == 'setVariables'){
    $_SESSION['authAdmin'] = 3;
    $_SESSION['allow'] = 'No';
    $_SESSION['code'] = (int)$_POST['code'];
    if(isset($_SESSION['authAdmin']) && isset($_SESSION['allow'])){
      echo json_encode(["msg"=>"Please wait..you will be redirected shortly"]);
    } else {
      echo json_encode(["msg"=>"Error encountered..Try again Later"]);
    }
  }

  if(isset($_POST['type']) && $_POST['type'] == 'getSyncCode'){
    $temp_code = $_POST['temp_code'];
		$code = $conq->query("SELECT temp_code FROM codes WHERE temp_code = '$temp_code'")->fetch_assoc();
    if(!isset($code['temp_code'])){
      $result['message'] = 'Invalid Code';
      $result['success'] = 'Failed';
      echo json_encode($result);
    } else {
      $result['code'] = $code['temp_code'] ?? 0;
		  echo json_encode($result);
    }
	}