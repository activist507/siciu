<?php 
  include '../../config/db.php';
  include('../../config/session.php');
  $result = array();

  //<!===============  paginate  ================>
    if(isset($_POST['type']) && $_POST['type'] == 'paginateMember'){
      $html = '';
      $page = $_POST['page']; 
      $limit = $_POST['limit']; 
      $search = $_POST['search']; 
      $offset = ($page - 1) * $limit;

      $resultSales = $conq->query("SELECT COUNT(*) AS total FROM marriages WHERE marriage_id LIKE '%$search%' OR marriage_date LIKE '%$search%' OR certificate_no LIKE '%$search%'")->fetch_assoc();
      $totalRecords = $resultSales['total'];
      $totalPages = ceil($totalRecords / $limit);

      $marriages = $conq->query("SELECT * FROM marriages WHERE marriage_id LIKE '%$search%' OR marriage_date LIKE '%$search%' OR certificate_no LIKE '%$search%' ORDER BY id ASC LIMIT $limit OFFSET $offset")->fetch_all(MYSQLI_ASSOC);
      if(count($marriages)>0){
        foreach($marriages as $member){
          $html .= '
          <tr class="tr_qst" data-id_qst="'.$member["marriage_id"].'" data-bs-toggle="tooltip"
          data-bs-placement="top" title="Double click this row to copy Member ID">
          <th scope="row" class="text-nowrap">'.$member["marriage_id"].'</th>
          <td class="text-nowrap">'.$member["husband_name"].'</td>
          <td class="text-nowrap">'.$member["wife_name"].'</td>
          <td class="text-nowrap text-center">'.$member["certificate_no"].'</td>
          <td class="text-nowrap">
            <div class="text-center">
              &nbsp;&nbsp;
              <a href="#" class="btn btn-link p-0 deleteQst" data-qid="'.$member['id'].'">
                <span class="text-500 text-danger bi bi-trash"></span>
              </a>
            </div>
          </td>
          </tr>';
        }
      } else {
      $html = '<tr>
        <td colspan="5" class="no-data">No records found.</td>
      </tr>';
      }
      $result['html'] = $html;
      $result['totalPages'] = $totalPages;
      $result['currentPage'] = $page;
      echo json_encode($result);
    }
  //<!===============  paginate  ================>

  //<!===============  fetch official ================>
    if(isset($_POST['type']) && $_POST['type'] == 'fetchOfficial'){
      $marriage_id = $_POST['id'];
      $imam_details = select('marriages',["marriage_id"=>$marriage_id]);
      if($imam_details){
        $result = $imam_details[0];
        $result['total_fee'] = number_format(getTotalSupport('marriage_payment',$marriage_id,'marriage_id'));
      } else{
        $result['success'] = 'false';
        $result['msg'] = 'An error occured';
      }
      echo json_encode($result);
    }
  //<!===============  fetch official ================>

  //<!======= submit staff =======>
    if(isset($_POST['type']) && $_POST['type'] == 'submitStaffReg'){
      $updateID = $_POST['update_id'] ?? '';
      $husband_name = $_POST['husband_name'];
      $husband_phone = $_POST['husband_phone'];
      $husband_address = $_POST['husband_address'];
      $wife_name = $_POST['wife_name'];
      $wife_phone = $_POST['wife_phone'];
      $wife_address = $_POST['wife_address'];
      $marriage_date = $_POST['marriage_date'];
      $certificate_no = $_POST['certificate_no'];
      $comment = $_POST['comment'];
      $reg_fee = $_POST['reg_fee'];
      $purpose = $_POST['purpose'];
      
      $res = $conq->query("SELECT marriage_id FROM marriages ORDER BY id DESC LIMIT 1");

      if($res->num_rows > 0){
          $row = $res->fetch_object();
          $exist = $row->marriage_id;
          $marriage_id = (int)$exist + 1;
        } else {
          $marriage_id = '1001';
      }

      $data = [];
		  $data['Update_ID'] = $updateID;
		  $data['marriage_id'] = $marriage_id;
      $data['husband_name'] = $husband_name;
		  $data['husband_phone'] = $husband_phone;
      $data['husband_address'] = $husband_address;
      $data['wife_name'] = $wife_name;
      $data['wife_phone'] = $wife_phone;
      $data['wife_address'] = $wife_address;
      $data['marriage_date'] = $marriage_date;
      $data['certificate_no'] = $certificate_no;
      $data['comment'] = $comment;
      // $data['reg_fee'] = $reg_fee;
      // $data['purpose'] = $purpose;

      // ----------------------------------------------------------
      //  DECIDE INSERT OR UPDATE
      // ----------------------------------------------------------

      if (!empty($data['Update_ID'])) {
        $marriage_id = $data['Update_ID'];
        unset($data['Update_ID']); 
        unset($data['marriage_id']);
        $result['msg'] = update('marriages', $data, ["marriage_id"=>$marriage_id]);
      } elseif (empty($data['Update_ID'])) {
        unset($data['Update_ID']);
        $result['msg'] = insert('marriages',$data);
      } else {
        $result['success'] = 'false';
        $result['msg'] = 'marriage_id is empty';
        echo json_encode($result);
        exit;
      }
      if($reg_fee > 0){
        $next = insert('marriage_payment',["marriage_id"=>$marriage_id,"amount"=>$reg_fee,"purpose"=>$purpose,"date"=>date('Y-m-d')]);
      }
      if(isset($_SESSION['authAdmin']) && isset($_SESSION['allow'])){
        $temp_code = $_SESSION['code'];
        unset($_SESSION['allow']);
        unset($_SESSION['authAdmin']);
        unset($_SESSION['code']);

        $code = $conq->query("DELETE FROM codes WHERE temp_code = '$temp_code'");
      }

      echo json_encode($result);
    } 
  //<!====== submit staff ======>

  //<!================ Delete Official =====================>
    if(isset($_POST['type']) && $_POST['type'] == 'delete_member'){
      $mID = $_POST['mID'];
      if(isset($mID)){
        $sqlins = $conq->query("DELETE FROM marriages WHERE id='$mID'");
        $result['msg'] = 'Marriage deleted Successfully';
        $result['status'] = 'success';
      }
      else{
        $result['msg'] = 'There was an error deleting the Marriage';
        $result['status'] = 'failed';
      }

      echo json_encode($result);
    }
  //<!================================= >

  //<!================API CALL FOR GETTING IMAMS================= >
    if(isset($_POST['type']) && $_POST['type'] == 'getMarriages'){
      $village = $_POST['village'];
      $search = $_POST['search'];
      if(!empty($village) && !empty($search)){
        $result = select('marriages',["village_id"=>$village],["fullname"=>$search,"position"=>$search,"phone"=>$search]);
      } 
      elseif(empty($village) && !empty($search)){
        $result = select('marriages',[],["fullname"=>$search,"position"=>$search,"phone"=>$search]);
      }
      elseif(!empty($village) && empty($search)){
        $result = select('marriages',["village_id"=>$village]);
      }
      else {
        $result = select('marriages');
      }

      echo json_encode($result);
    }
  //<!================================= >
?>