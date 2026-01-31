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

      $resultSales = $conq->query("SELECT COUNT(*) AS total FROM children WHERE child_id LIKE '%$search%' OR fullname LIKE '%$search%' OR birth_place LIKE '%$search%'")->fetch_assoc();
      $totalRecords = $resultSales['total'];
      $totalPages = ceil($totalRecords / $limit);

      $children = $conq->query("SELECT * FROM children WHERE child_id LIKE '%$search%' OR fullname LIKE '%$search%' OR birth_place LIKE '%$search%' ORDER BY id ASC LIMIT $limit OFFSET $offset")->fetch_all(MYSQLI_ASSOC);
      if(count($children)>0){
        foreach($children as $member){
          $html .= '
          <tr class="tr_qst" data-id_qst="'.$member["child_id"].'" data-bs-toggle="tooltip"
          data-bs-placement="top" title="Double click this row to copy Member ID">
          <th scope="row" class="text-nowrap">'.$member["child_id"].'</th>
          <td class="text-nowrap">'.$member["fullname"].'</td>
          <td class="text-nowrap text-center">'.$member["birth_place"].'</td>
          <td class="text-nowrap text-center">'.($member["phone"]).'</td>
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
      $child_id  = $_POST['id'];
      $imam_details = select('children',["child_id"=>$child_id]);
      if($imam_details){
        $result = $imam_details[0];
        $result['total_fee'] = number_format(getTotalSupport('child_payment',$child_id,'child_id'));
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
      $fullname = $_POST['fullname'];
      $phone = $_POST['phone'];
      $father_name = $_POST['father_name'];
      $mother_name = $_POST['mother_name'];
      $birth_place = $_POST['birth_place'];
      $comment = $_POST['comment'];
      $village_id = $_POST['village_id'];
      $reg_fee = $_POST['reg_fee'];
      $gender = $_POST['gender'];
      $d_o_b = $_POST['d_o_b'];
      $purpose = $_POST['purpose'];
      $file = $_FILES['file'] ?? false;
      
      $res = $conq->query("SELECT child_id FROM children ORDER BY id DESC LIMIT 1");

      if($res->num_rows > 0){
          $row = $res->fetch_object();
          $exist = $row->child_id;
          $child_id = (int)$exist + 1;
        } else {
          $child_id = '1001';
      }
      

      if($file !== false){
        $image = $file["name"];
        $tempname = $file["tmp_name"];
        $imageReal = random(10);
        $ext = substr($image, strrpos($image, '.', -1), strlen($image));
        $finalName = $imageReal.$ext;
        $folder = "../../assets/childImg/".$finalName;
        move_uploaded_file($tempname, $folder);
      } else {
        $finalName = '';
      }
      $data = [];
		  $data['Update_ID'] = $updateID;
		  $data['child_id'] = $child_id;
      $data['fullname'] = $fullname;
		  $data['phone'] = $phone;
      $data['father_name'] = $address;
      $data['mother_name'] = $mother_name;
      $data['birth_place'] = $birth_place;
      $data['comment'] = $comment;
      $data['village_id'] = $village_id;
      $data['gender'] = $gender;
      $data['d_o_b'] = $d_o_b;
      $data['registration_date'] = date('Y-m-d');
      $data['photo'] = $finalName;

      // ----------------------------------------------------------
      //  DECIDE INSERT OR UPDATE  
      // ----------------------------------------------------------

      if (!empty($data['Update_ID'])) {
        $child_id = $data['Update_ID'];
        unset($data['Update_ID']); 
        unset($data['child_id']);
        $result['msg'] = update('children', $data, ["child_id"=>$child_id]);
      } elseif (empty($data['Update_ID'])) {
        unset($data['Update_ID']);
        $result['msg'] = insert('children',$data);
      } else {
        $result['success'] = 'false';
        $result['msg'] = 'child_id is empty';
        echo json_encode($result);
        exit;
      }
      if($reg_fee > 0){
        $next = insert('child_payment',["child_id"=>$child_id,"amount"=>$reg_fee,"purpose"=>$purpose,"date"=>date('Y-m-d')]);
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
      $imams = $conq->query("SELECT photo FROM children WHERE id ='$mID'");
      $member = $imams->fetch_object();

      $file = '../assets/staffImg/'.$member->photo;
      if(file_exists($file)){
        if(unlink($file)){
          clearstatcache();
          $sqlins = $conq->query("DELETE FROM children WHERE id='$mID'");
          $result['msg'] = 'Child deleted Successfully along with its image';
          $result['status'] = 'success';
        }
      } elseif(!file_exists($file)){
        $sqlins = $conq->query("DELETE FROM children WHERE id='$mID'");
        $result['msg'] = 'Child deleted Successfully';
        $result['status'] = 'success';
      }
      else{
        $result['msg'] = 'There was an error deleting the Child';
        $result['status'] = 'failed';
      }

      echo json_encode($result);
    }
  //<!================================= >

  //<!================API CALL FOR GETTING IMAMS================= >
    if(isset($_POST['type']) && $_POST['type'] == 'getChildren'){
      $village = $_POST['village'];
      $search = $_POST['search'];
      if(!empty($village) && !empty($search)){
        $result = select('children',["village_id"=>$village],["fullname"=>$search,"birth_place"=>$search,"phone"=>$search]);
      } 
      elseif(empty($village) && !empty($search)){
        $result = select('children',[],["fullname"=>$search,"birth_place"=>$search,"phone"=>$search]);
      }
      elseif(!empty($village) && empty($search)){
        $result = select('children',["village_id"=>$village]);
      }
      else {
        $result = select('children');
      }

      echo json_encode($result);
    }
  //<!================================= >
?>