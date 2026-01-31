<?php 
  define("HOST",'localhost');
  define("USER",'root');
  define("PASSWORD",'');
  define("DATABASE",'siciu');

  // define("HOST",'localhost');
  // define("USER",'raaidcom_root');
  // define("PASSWORD",'sh5cGr6UnhPp@3@');
  // define("DATABASE",'raaidcom_siciu');

  $conq = new MYSQLi(HOST,USER,PASSWORD,DATABASE);
  if($conq->connect_errno){
    printf("Connection Failed:%s\n", $conq->connect_error);
    exit();
  }
  $det=$conq->query("SELECT * FROM offices ORDER BY id ASC LIMIT 1");
  $dro=$det->fetch_assoc();
  if($det->num_rows == 0){
    $companyName='';
    $logo='';
    $logo5='';
    $address='';
    $tel='';
    $mail='';
    $add_info='';
  }
  else{
    $companyName=$dro['companyName'];
    $logo=$dro['logo'];
    $logo5=$dro['logo'];
    $address=$dro['location'];
    $tel=$dro['tel'];
    $mail=$dro['email'];
    $website='';
  }

  


  //<!=================== CUSTOM FUNCTIONS ====================>
    function validateInput($conq,$data){
      return mysqli_real_escape_string($conq, $data);
    }
    function random($length){
      $str = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
      return substr(str_shuffle($str), 0, $length);
    }
    function addOrdinalSuffix($number) {
      if ($number % 100 >= 11 && $number % 100 <= 13) {
      return $number . "th";
      }
      switch ($number % 10) {
      case 1: return $number . "st"; 
      case 2: return $number . "nd";
      case 3: return $number . "rd"; 
      default: return $number . "th"; 
      }
    }
    function idToname($id,$table): string{
      global $conq;
      $fetchSql = $conq->prepare("SELECT fullname FROM {$table} WHERE id = ?");
      $fetchSql->bind_param("i",$id);
      $fetchSql->execute();
      $row = $fetchSql->get_result();
      $student = $row->fetch_object();
      if(isset($student->fullname)){
        return $student->fullname;
      } else {
        return 'Invalid ID';
      }   
    }
    function villageName($id){
      global $conq;
      $role = ($conq->query("SELECT village_name FROM villages WHERE id = '$id'")->fetch_object())->village_name ?? "Wrong ID";
      return $role;
    }
    function getRoleName($role){
      global $conq;
      $role = ($conq->query("SELECT roleName FROM role WHERE id = '$role'")->fetch_object())->roleName ?? "Wrong ID";
      return $role;
    }
    function pieChart($sect){
      // global $conq;
      // $stat = array();
      // $labels = array();
      // $colors = array();
      // $sql = "SELECT * FROM class_level";
      // if($sect == 1 || $sect == 2){
      //   $sql .= " WHERE section_id = '$sect'";
      // } else {
      //   $sql .= "";
      // }
      // $classes = $conq->query($sql)->fetch_all(MYSQLI_ASSOC);
      // foreach($classes as $class){
      //   $class_id = $class['id'];
      //   $class_name = $class['level'];
      //   array_push($stat,getNumberOfStudents($class_id));
      //   array_push($labels,$class_name);
      //   $r1 = mt_rand(0,255);
      //   $r2 = mt_rand(0,255);
      //   $r3 = mt_rand(0,255);
      //   array_push($colors,'rgb('.$r1.','.$r2.','.$r3.')');
      // }
      // $array['data'] = $stat;
      // $array['labels'] = $labels;
      // $array['bgColors'] = $colors;
      // return json_encode($array);
    }
    function getTotalSupport($table,$id,$column){
      global $conq;
      $total_fee = $conq->query("SELECT SUM(amount) AS total_fee FROM {$table} WHERE {$column}=$id")->fetch_assoc()['total_fee'];
      return $total_fee ?? 0;
    }
    
    function countTableData($table, $conditions = []) {
    global $conq;

    $sql = "SELECT COUNT(*) FROM $table";
    $params = [];
    $types  = '';
    $where  = [];

    if (!empty($conditions)) {
        foreach ($conditions as $field => $value) {
            $where[] = "$field = ?";
            $params[] = $value;
            $types  .= 's'; // adjust if you use ints
        }
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    $stmt = $conq->prepare($sql);
    if (!$stmt) {
        die($conq->error);
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();

    // mysqlnd-safe result fetch
    $stmt->bind_result($count);
    $stmt->fetch();

    return (int)$count;
}


    function getTableIDs($table, $conditions = []) {
      global $conq;
      $sql = "SELECT id FROM $table";
      $params = [];
      
      if (!empty($conditions)) {
        $where = [];
        foreach ($conditions as $field => $value) {
            $where[] = "$field = ?";
            $params[] = $value;
        }
        $sql .= " WHERE " . implode(' AND ', $where);
      }
      
      $stmt = $conq->prepare($sql);
      $stmt->execute($params);
      $row = $stmt->get_result();
      $result = $row->fetch_all(MYSQLI_ASSOC);
      return $result ?? [];
    }

  function select($table, $whereEquals = [], $whereLikes = [], $orderBy = '', $limit = '', $offset = 0) {
    global $conq;

    $sql = "SELECT * FROM $table";
    $params = [];
    $types  = '';
    $andConditions = [];
    $orConditions  = [];

    // WHERE =
    foreach ($whereEquals as $field => $value) {
        if (is_array($value)) {
            $placeholders = implode(',', array_fill(0, count($value), '?'));
            $andConditions[] = "$field IN ($placeholders)";
            foreach ($value as $v) {
                $params[] = $v;
                $types .= 's';
            }
        } else {
            $andConditions[] = "$field = ?";
            $params[] = $value;
            $types .= 's';
        }
    }

    // WHERE LIKE
    foreach ($whereLikes as $field => $value) {
        $orConditions[] = "$field LIKE ?";
        $params[] = "%$value%";
        $types .= 's';
    }

    if ($andConditions || $orConditions) {
        $sql .= " WHERE ";
    }

    if ($andConditions) {
        $sql .= implode(' AND ', $andConditions);
    }

    if ($orConditions) {
        if ($andConditions) $sql .= " OR ";
        $sql .= '(' . implode(' OR ', $orConditions) . ')';
    }

    if ($orderBy) {
        $sql .= " ORDER BY $orderBy";
    }

    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
        if ($offset) {
            $sql .= " OFFSET " . (int)$offset;
        }
    }

    $stmt = $conq->prepare($sql);
    if (!$stmt) {
        die($conq->error);
    }

    if ($params) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();

    // Manual fetch (mysqlnd-safe)
    $meta = $stmt->result_metadata();
    $fields = [];
    $row = [];

    while ($field = $meta->fetch_field()) {
        $fields[$field->name] = null;
        $rowRefs[] = &$fields[$field->name];
    }

    $stmt->bind_result(...$rowRefs);

    $results = [];
    while ($stmt->fetch()) {
        // $results[] = array_map(fn($v) => $v, $fields);
        $results[] = array_map(function($v) {
          return $v;
        }, $fields);
    }

    return $results;
  }

  function insert($table, $data) {
    global $conq;

    $fields = array_keys($data);
    $placeholders = implode(',', array_fill(0, count($fields), '?'));
    $sql = "INSERT INTO $table (" . implode(',', $fields) . ") VALUES ($placeholders)";

    $stmt = $conq->prepare($sql);

    if (!$stmt) {
        return "Prepare failed: " . $conq->error;
    }

    // Build types string (s = string, i = int, d = double)
    $types = '';
    $values = [];

    foreach ($data as $value) {
        if (is_int($value)) {
            $types .= 'i';
        } elseif (is_double($value)) {
            $types .= 'd';
        } else {
            $types .= 's';
        }
        $values[] = $value;
    }

    // Bind parameters dynamically
    $stmt->bind_param($types, ...$values);

    if (!$stmt->execute()) {
        return "Execute failed: " . $stmt->error;
    }

    return "Data inserted successfully";
  }

  function update($table, $data, $conditions) {
      global $conq;
      $set = [];
      $params = [];
      foreach ($data as $field => $value) {
        $set[] = "$field = ?";
        $params[] = $value;
      }   
      $where = [];
      foreach ($conditions as $field => $value) {
        $where[] = "$field = ?";
        $params[] = $value;
      }
      $sql = "UPDATE $table SET " . implode(', ', $set) . " WHERE " . implode(' AND ', $where);
      $stmt = $conq->prepare($sql);
      if($stmt->execute($params)){
        return "Data update successfully";
      } else {
        return "Data update error";
      }
  }
  function delete($table, $conditions) {
      global $conq;
      $where = [];
      $params = [];
      
      foreach ($conditions as $field => $value) {
        $where[] = "$field = ?";
        $params[] = $value;
      }
      
      $sql = "DELETE FROM $table WHERE " . implode(' AND ', $where);
      $stmt = $conq->prepare($sql);
      if($stmt->execute($params)){
        return "Data Deleted Successfully";
      } else {
        return "Data Could not be deleted";
      }
  }
  //<!=================== CUSTOM FUNCTIONS ====================>