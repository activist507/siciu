<?php 
  include '../../config/db.php';
  include('../../config/session.php');
  $result = array();


  //<!======================  Edition/Islamic Year ==========================>
    if(isset($_POST['type']) && $_POST['type'] == 'fix_edition'){
      $newsletter =$_POST['newsletter'];
      $edition =$_POST['edition'];
      $sql = $conq->query("UPDATE setup SET value = '$edition' WHERE action='announcement'");
      $sql2 = $conq->query("UPDATE setup SET value = '$newsletter' WHERE action='newsletter'");
      $result['msg'] = "Announcement and newsletter Made Successfully";
      echo json_encode($result);
    }
  //<!=============== Edition/Islamic Year ================>

  //<!======================  Branch List ==========================>
    if(isset($_POST['type']) && $_POST['type'] == 'getAVillage'){
      $id = $_POST['id'];
      $arr = select('villages',["id"=>$id]);
      echo json_encode($arr[0]);
    }

    if(isset($_POST['type']) && $_POST['type'] == 'insUpdBranch'){ 
      $id = $_POST['id'];
      $branchName = $_POST['branchName'];
      $execute = true;
      if($id == 0){
        $sqlSelect = $conq->query("SELECT COUNT(id) AS exist FROM branch WHERE branch_name='$branchName'")->fetch_object();
        if($sqlSelect->exist > 0){
          $msg = 'The Branch already exist';
          $execute = false;
        } else {
          $sql = "INSERT INTO branch SET branch_name='$branchName'";
          $msg = 'Branch Created successfully';
        }
      } else {
        $sql = "UPDATE branch SET branch_name='$branchName' WHERE id = '$id'";
        $msg = 'Branch Name updated successfully';
      }
      if($execute){
        $arm = $conq->query($sql);
      }
      $result['msg'] = $msg;
      echo json_encode($result);
    }

    if(isset($_POST['type']) && $_POST['type'] == 'deleteBranch'){
      $id = $_POST['id'];
      $sql = $conq->query("DELETE FROM branch WHERE id='$id'");
      echo json_encode(["msg"=>"Branch Deleted Successfully"]);
    }
  //<!=============== Branch List ================>
?>