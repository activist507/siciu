<?php 

include '../config/db.php';
include('../config/session.php');
$result = array();

  //submitting member registration form 
  if(isset($_POST['type']) && $_POST['type'] == 'submitExpenses'){

    //--------------------//
    $expenses_id = $_POST['expenses_id'];
    $reason = $_POST['reason'];
    $amount = $_POST['amount'];
    $receiver_name = $_POST['receiver_name'];
    $date_time = $_POST['date_time'];


    // ------------------creating digit for code --------------------------//
    $lastquestsql = $conq->query("SELECT expenses_no FROM expenses ORDER BY expenses_no DESC LIMIT 1");
    if($lastquestsql->num_rows > 0){
      $lastquest = $lastquestsql->fetch_object();
      $lastID = $lastquest->expenses_no;
      $digi = substr($lastID, 0, 4);
      $digit = (int)$digi + 1;
      $expenses_no = $digit;
    } else {
      $expenses_no = '101';
    }
    
    if($expenses_id == ''){
      $sqlins = $conq->prepare("INSERT INTO expenses SET expenses_no=?,reason=?,amount=?,receiver_name=?,date_time=?");
      $sqlins->bind_param("isiss",$expenses_no,$reason,$amount,$receiver_name,$date_time);
      $sqlins->execute();
      $last_id = $expenses_no;
      $msg = 'Expenses submitted successfully';
    } else {
      $sql = "UPDATE expenses SET reason=?,amount=?,receiver_name=?,date_time=?";
      $params = [$reason,$amount,$receiver_name,$date_time];
      $types = "siss";
      $sql .= " WHERE expenses_no=?"; 
      $params[] = $expenses_id; 
      $types .= "i";
      $stmt = $conq->prepare($sql);
      $stmt->bind_param($types, ...$params);
      $stmt->execute();
      $last_id = $expenses_id;

      $msg = 'Expenses updated successfully';
    }

    $result['msg'] = $msg;
    echo json_encode($result);
  }

  //getting member details 
  if(isset($_POST['type']) && $_POST['type'] == 'getExpenses'){
    $expenses_id = $_POST['expenses_id'];
    $expenses = $conq->query("SELECT * FROM expenses WHERE expenses_no ='$expenses_id'");
    if($expenses->num_rows == 0){
      $result['msg'] = 'No expenses with such CODE-'.$expenses_id;
      $result['query'] = 'false';
    } else {
      $member = $expenses->fetch_object();

      $result['expenses_id'] = $member->expenses_no;
      $result['reason'] = $member->reason;
      $result['amount'] = $member->amount;
      $result['receiver_name'] = $member->receiver_name;
      $result['date_time'] = $member->date_time;
      $result['query'] = 'true';
    }
    
    echo json_encode($result);
  }

  // paginate member 
  if(isset($_POST['type']) && $_POST['type'] == 'paginateMember'){
    $html = '';
    $page = $_POST['page']; 
    $limit = $_POST['limit']; 
    $search = $_POST['search']; 
    $offset = ($page - 1) * $limit;

    $resultSales = $conq->query("SELECT COUNT(*) AS total FROM expenses WHERE expenses_no LIKE '%$search%' OR reason LIKE '%$search%' OR date_time LIKE '%$search%'")->fetch_assoc();
    $totalRecords = $resultSales['total'];
    $totalPages = ceil($totalRecords / $limit);

    $expenses = $conq->query("SELECT * FROM expenses WHERE expenses_no LIKE '%$search%' OR reason LIKE '%$search%' OR date_time LIKE '%$search%' ORDER BY id DESC LIMIT $limit OFFSET $offset")->fetch_all(MYSQLI_ASSOC);
    if(count($expenses)>0){
      foreach($expenses as $member){
        $html .= '
        <tr class="tr_qst">
        <th scope="row" class="text-nowrap text-center">'.$member["expenses_no"].'</th>
        <td class="text-nowrap">'.$member["reason"].'</td>
        <td class="text-nowrap text-center">'.number_format($member["amount"]).'</td>
        <td class="text-nowrap text-center">'.$member["date_time"].'</td>
        <td class="text-center">
          <a class="btn text-danger deleteExpenses" data-deleteID="'.$member["id"].'"><i class="bi bi-trash"></i></a>
        </td>
        </tr>';
      }
    } else {
		$html = '<tr>
		<td colspan="5" class="no-data">No records found.</td>
		</tr>';
    }
    $imam_payments = $conq->query("SELECT SUM(amount) AS income FROM payment")->fetch_assoc()['income'];
    $child_payment = $conq->query("SELECT SUM(amount) AS income FROM child_payment")->fetch_assoc()['income'];
    $marriage_payment = $conq->query("SELECT SUM(amount) AS income FROM marriage_payment")->fetch_assoc()['income'];
    $expenses = $conq->query("SELECT SUM(amount) AS expenses FROM expenses")->fetch_assoc()['expenses'];
    $income = $conq->query("SELECT SUM(amount) AS income FROM income")->fetch_assoc()['income'];
    $total_income = $imam_payments + $child_payment + $marriage_payment + $income ;

    $result['html'] = $html;
    $result['totalPages'] = $totalPages;
    $result['currentPage'] = $page;
    $result['income'] = number_format($total_income);
    $result['expenses'] = number_format($expenses);
    $result['balance'] = number_format($total_income - $expenses);
    echo json_encode($result);
  }

  // 
  if(isset($_POST['type']) && $_POST['type'] == 'delete_expenses'){
    $id = $_POST['deleteID'];
    $sql = $conq->query("DELETE FROM expenses WHERE id = '$id'");
    if($sql){
      $msg = "Expenses deleted successfully";
    } else {
      $msg = "Expenses could not be deleted";
    }

    echo json_encode(["msg"=>$msg]);
  }

  if(isset($_POST['type']) && $_POST['type'] == 'getIncome'){
    $incomes = select('expenses');
    $html = '';
    foreach($incomes as $income){
      $html .= '<tr>
        <td style="white-space: nowrap;">'.$income['reason'].'</td>
        <td style="white-space: nowrap;">'.number_format($income['amount']).'</td>
        <td style="white-space: nowrap;">'.$income['date_time'].'</td>
      </tr>';
    }
    $imam_payments = $conq->query("SELECT SUM(amount) AS income FROM payment")->fetch_assoc()['income'];
    $child_payment = $conq->query("SELECT SUM(amount) AS income FROM child_payment")->fetch_assoc()['income'];
    $marriage_payment = $conq->query("SELECT SUM(amount) AS income FROM marriage_payment")->fetch_assoc()['income'];
    $expenses = $conq->query("SELECT SUM(amount) AS expenses FROM expenses")->fetch_assoc()['expenses'];
    $income = $conq->query("SELECT SUM(amount) AS income FROM income")->fetch_assoc()['income'];
    $total_income = $imam_payments + $child_payment + $marriage_payment + $income ;
    $result['income'] = 'INCOME :       '.number_format($total_income);
    $result['expenses'] = 'EXPENSES :    '.number_format($expenses);
    $result['balance'] = 'BALANCE :     '.number_format($total_income - $expenses);
    $result['html'] = $html;

    echo json_encode($result);
  }