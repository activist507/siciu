<?php 
  include '../../config/db.php';
  include('../../config/session.php');
  $result = array();

  //<!====================== Gen Code For Regis =====================>
    if(isset($_POST['type']) && $_POST['type'] == 'generateInvCode'){
      $numbGen = intval($_POST['numbGen']);
      $success = 0;
      for ($i=0; $i < $numbGen; $i++) { 
        $temp_code = mt_rand(100000000,999999999);
        $insert = $conq->query("INSERT INTO codes SET temp_code = '$temp_code'");
        $success++;
      }
      $result['msg'] = $success.' codes generated successfully';
      echo json_encode($result);
    }

    if(isset($_POST['type']) && $_POST['type'] == 'paginateScore'){
      $html = '';
      $page = $_POST['page']; //page if clicked
      $limit = $_POST['limit']; //records per page
      $search = $_POST['search']; //if search was included
      $offset = ($page - 1) * $limit;

      $resultSales = $conq->query("SELECT COUNT(*) AS total FROM codes ")->fetch_assoc();
      $totalRecords = $resultSales['total'];
      $totalPages = ceil($totalRecords / $limit);

      $answers = $conq->query("SELECT * FROM codes")->fetch_all(MYSQLI_ASSOC);
      if(count($answers)>0){
          foreach($answers as $ans){
        $html .= '
        <tr class="tr_qst" data-id="'.$ans["temp_code"].'">
          <th scope="row" nowrap="nowrap">'.$ans["temp_code"].'</th>
          <td nowrap="nowrap">
            <div class="text-center">
              <a href="#" class="btn btn-link p-0 deleteQst" data-qid="'.$ans['temp_code'].'">
                <span class="text-500 text-danger bi bi-trash"></span>
              </a>
            </div>
          </td>
        </tr>';
      }
      } else {
        $html = '<tr>
          <td colspan="2" class="no-data">No records found.</td>
        </tr>';
      }
      $result['html'] = $html;
      $result['totalPages'] = $totalPages;
      $result['currentPage'] = $page;
      echo json_encode($result);
    }

    if(isset($_POST['type']) && $_POST['type'] == 'deleteInvCode'){
      $invID = $_POST['invID'];
      $sql = $conq->query("DELETE FROM codes WHERE temp_code = '$invID'");
      $result['msg'] = 'Code deleted successfully';

      echo json_encode($result);
    }

    if(isset($_POST['type']) && $_POST['type'] == 'deleteAllCode'){
      $sql = $conq->query("DELETE FROM codes ");
      $result['msg'] = 'All Codes are deleted successfully';

      echo json_encode($result);
    }
  //<!====================== Gen Code For Regis =====================>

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