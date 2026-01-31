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

      $resultSales = $conq->query("SELECT COUNT(*) AS total FROM imams WHERE imam_id LIKE '%$search%' OR fullname LIKE '%$search%' OR position LIKE '%$search%'")->fetch_assoc();
      $totalRecords = $resultSales['total'];
      $totalPages = ceil($totalRecords / $limit);

      $imams = $conq->query("SELECT * FROM imams WHERE imam_id LIKE '%$search%' OR fullname LIKE '%$search%' OR position LIKE '%$search%' ORDER BY id ASC LIMIT $limit OFFSET $offset")->fetch_all(MYSQLI_ASSOC);
      if(count($imams)>0){
        foreach($imams as $member){
          $html .= '
          <tr class="tr_qst" data-id_qst="'.$member["imam_id"].'" data-bs-toggle="tooltip"
          data-bs-placement="top" title="Double click this row to copy Member ID">
          <th scope="row" class="text-nowrap">'.$member["imam_id"].'</th>
          <td class="text-nowrap">'.$member["fullname"].'</td>
          <td class="text-nowrap text-center">'.$member["position"].'</td>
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
      $imam_id = $_POST['id'];
      $imam_details = select('imams',["imam_id"=>$imam_id]);
      if($imam_details){
        $result = $imam_details[0];
        $result['total_fee'] = number_format(getTotalSupport('payment',$imam_id,'imam_id'));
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
      $address = $_POST['address'];
      $email = $_POST['email'];
      $comment = $_POST['comment'];
      $village_id = $_POST['village_id'];
      $role = $_POST['role'];
      $reg_fee = $_POST['reg_fee'];
      $position = $_POST['position'];
      $gender = $_POST['gender'];
      $d_o_b = $_POST['d_o_b'];
      $current_status = $_POST['current_status'];
      $purpose = $_POST['purpose'];
      $file = $_FILES['file'] ?? false;
      
      $res = $conq->query("SELECT imam_id FROM imams ORDER BY id DESC LIMIT 1");

      if($res->num_rows > 0){
          $row = $res->fetch_object();
          $exist = $row->imam_id;
          $imam_id = (int)$exist + 1;
        } else {
          $imam_id = '1001';
      }
      

      if($file !== false){
        $image = $file["name"];
        $tempname = $file["tmp_name"];
        $imageReal = random(10);
        $ext = substr($image, strrpos($image, '.', -1), strlen($image));
        $finalName = $imageReal.$ext;
        $folder = "../../assets/staffImg/".$finalName;
        move_uploaded_file($tempname, $folder);
      } else {
        $finalName = '';
      }
      $data = [];
		  $data['Update_ID'] = $updateID;
		  $data['imam_id'] = $imam_id;
      $data['fullname'] = $fullname;
		  $data['phone'] = $phone;
		  $data['password'] = substr($phone, -5);
      $data['address'] = $address;
      $data['email'] = $email;
      $data['comment'] = $comment;
      $data['village_id'] = $village_id;
      $data['role'] = $role;
      $data['reg_fee'] = $reg_fee;
      $data['position'] = $position;
      $data['gender'] = $gender;
      $data['d_o_b'] = $d_o_b;
      $data['current_status'] = $current_status;
      $data['purpose'] = $purpose;
      $data['photo'] = $finalName;

      // ----------------------------------------------------------
      //  DECIDE INSERT OR UPDATE
      // ----------------------------------------------------------

      if (!empty($data['Update_ID'])) {
        $imam_id = $data['Update_ID'];
        unset($data['Update_ID']); 
        unset($data['imam_id']);
        $result['msg'] = update('imams', $data, ["imam_id"=>$imam_id]);
      } elseif (empty($data['Update_ID'])) {
        unset($data['Update_ID']);
        $result['msg'] = insert('imams',$data);
      } else {
        $result['success'] = 'false';
        $result['msg'] = 'imam_id is empty';
        echo json_encode($result);
        exit;
      }
      if($reg_fee > 0){
        $next = insert('payment',["imam_id"=>$imam_id,"amount"=>$reg_fee,"purpose"=>$purpose,"date"=>date('Y-m-d')]);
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

  //<!======================  import ==========================>
    if(isset($_POST['type']) && $_POST['type'] == 'importStaffReg'){
      $resp = array();
      $csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
      $no = 0;
      if(!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'], $csvMimes)){
        if(is_uploaded_file($_FILES['file']['tmp_name'])){
          $csvFile = fopen($_FILES['file']['tmp_name'], 'r');
          fgetcsv($csvFile); 
          while(($line = fgetcsv($csvFile)) !== FALSE){
            $fname = validateInput($db->conq, $line[0]);
            $lname = validateInput($db->conq, $line[1]);
            $phone_no = validateInput($db->conq, $line[2]);
            $salary = validateInput($db->conq, $line[3]);
            $age = validateInput($db->conq, $line[4]);
            $password = validateInput($db->conq, $line[5]);
            $confirm_pass = validateInput($db->conq, $line[6]);
            $address = validateInput($db->conq, $line[7]);
            $dateOfEmp = validateInput($db->conq, $line[8]);
            $role = validateInput($db->conq, $line[9]);
            $class = validateInput($db->conq, $line[10]);
            $StaffMode = validateInput($db->conq, $line[11]);
            $off = 0;
            $sex = validateInput($db->conq, $line[12]);
            $file = false;
            $sect = 0;
            $allocClass = '';
            $allocSubj = '';

            $query = $staff->registration2($fname,$lname,$phone_no,$salary,$age,$sex,$confirm_pass,$address,$dateOfEmp,$role,$class,$allocClass,$allocSubj,$StaffMode,$file,$sect,$off);
            $no++;
          }
          fclose($csvFile);
        }
        
      }

      $resp['msg'] = $no.' Staff Has Been Registered Successfully';
      $resp['status'] = 'success';
      
      echo json_encode($resp);
    }
  //<!===============  import ================>

  //<!================ Delete Official =====================>
    if(isset($_POST['type']) && $_POST['type'] == 'delete_member'){
      $mID = $_POST['mID'];
      $imams = $conq->query("SELECT photo FROM imams WHERE id ='$mID'");
      $member = $imams->fetch_object();

      $file = '../assets/staffImg/'.$member->photo;
      if(file_exists($file)){
        if(unlink($file)){
          clearstatcache();
          $sqlins = $conq->query("DELETE FROM imams WHERE id='$mID'");
          $result['msg'] = 'Imam deleted Successfully along with its image';
          $result['status'] = 'success';
        }
      } elseif(!file_exists($file)){
        $sqlins = $conq->query("DELETE FROM imams WHERE id='$mID'");
        $result['msg'] = 'Imam deleted Successfully';
        $result['status'] = 'success';
      }
      else{
        $result['msg'] = 'There was an error deleting the imam';
        $result['status'] = 'failed';
      }

      echo json_encode($result);
    }
  //<!================================= >

  //<!================API CALL FOR GETTING IMAMS================= >
    if(isset($_POST['type']) && $_POST['type'] == 'getImams'){
      $village = $_POST['village'];
      $search = $_POST['search'];
      if(!empty($village) && !empty($search)){
        $result = select('imams',["village_id"=>$village],["fullname"=>$search,"position"=>$search,"phone"=>$search]);
      } 
      elseif(empty($village) && !empty($search)){
        $result = select('imams',[],["fullname"=>$search,"position"=>$search,"phone"=>$search]);
      }
      elseif(!empty($village) && empty($search)){
        $result = select('imams',["village_id"=>$village]);
      }
      else {
        $result = select('imams');
      }

      echo json_encode($result);
    }
  //<!================================= >
?>