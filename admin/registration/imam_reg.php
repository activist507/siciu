
  <!-- End Page Title -->
  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            
              <form method="POST" action="" class="g-3" id="staffRegForm" enctype="multipart/form-data">

                <div class="row pt-0">
                  <div class="col-6 col-lg-4 mt-3">
                    <h5 class="card-title text-center fw-bold text-uppercase" style="font-size: medium; color:blue">Register Imam
                    </h5>
                  </div>
                  <div class="col-6 col-lg-4 text-center mb-2 mt-1">
                      <img src="../assets/staffImg/no_image.jpg" id="img_of_stud" class="rounded-circle mx-4" alt=""
                          style="width: 5rem; height: 5rem;" />
                  </div>
                </div>

                <div class="row g-2 pt-0">

                  <div class="col-lg-4 col-6">
                    <input type="text" maxlength="4" class="form-control text-center" inputmode="numeric" placeholder="Search" id="update_id" data-bs-toggle="tooltip" data-bs-placement="top" title="Update ID" >
                  </div>
                  <div class="col-lg-4 col-6">
                    <select class="form-select" id="gender" data-bs-toggle="tooltip" data-bs-placement="top" title="Gender" required>
                      <option selected>Gender</option>
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                    </select>
                  </div>

                  <div class="col-lg-4 col-12">
                    <input type="text" class="form-control" placeholder="Fullname" id="fullname"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Fullname" required>
                  </div>

                  <div class="col-lg-4 col-12">
                    <input type="hidden" id="phone">
                    <div class="input-group">
                      <span class="input-group-text" id="country_code">+234</span>
                      <input type="text" class="form-control" inputmode="numeric" id="other_part" maxlength="10" data-bs-toggle="tooltip" data-bs-placement="top" title="Contact" required>
                    </div>
                  </div>
                  <div class="col-lg-4 col-12">
                    <div class="input-group">
                      <span class="input-group-text">Date Of Birth</span>
                      <input type="date" class="form-control" id="d_o_b" data-bs-toggle="tooltip" data-bs-placement="top" title="D O B" required>
                    </div>
                  </div>

                  <div class="col-lg-4 col-12">
                    <input type="file" name="image" id="image" accept="image/x-png,image/gif,image/jpeg" class="form-control"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Select Staff Image">
                  </div>

                  <div class="col-lg-8 col-12">
                    <input type="text" class="form-control" placeholder="Address" id="address"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Address" required>
                  </div>
                  <div class="col-lg-4 col-12">
                    <input type="text" class="form-control" placeholder="Email" id="email" data-bs-toggle="tooltip" data-bs-placement="top" title="Email" required>
                  </div>
                  <div class="col-lg-4 col-12">
                    <input type="text" class="form-control" placeholder="comment" id="comment" data-bs-toggle="tooltip" data-bs-placement="top" title="Comment" required>
                  </div>

                  <?php if(!isset($_SESSION['allow'])){?>
                    <div class="col-lg-4 col-6">
                      <select class="form-select" id="position" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Designation" required>
                        <option selected value="Member">Position</option>
                          <?php foreach($positions as $position){?>
                            <option value="<?= $position['position_name']?>"><?= $position['position_name']?></option>
                          <?php }?>
                      </select>
                    </div>
                  <?php }?>

                  <div class="col-lg-4 col-6">
                    <select class="form-select" id="village_id" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Village" required>
                      <option selected>Village</option>
                        <?php foreach($villages as $village){?>
                          <option value="<?= $village['id']?>"><?= $village['village_name']?></option>
                        <?php }?>
                    </select>
                  </div>

                  <?php if(!isset($_SESSION['allow'])){?>
                    <div class="col-lg-4 col-6">
                      <select class="form-select" id="role" data-bs-toggle="tooltip" data-bs-placement="top" title="Select Role" required>
                        <option selected value="Officials">Role</option>
                          <?php foreach($roles as $role){?>
                            <option value="<?= $role['id']?>"><?= $role['roleName']?></option>
                          <?php }?>
                      </select>
                    </div>
                  <?php }?>
                  <div class="col-lg-4 col-6">
                    <select class="form-select" id="current_status" data-bs-toggle="tooltip" data-bs-placement="top" title="Current Status" required>
                      <option selected value="0">Status</option>
                        <?php foreach($statuses as $status){?>
                          <option value="<?= $status['id']?>"><?= $status['status']?></option>
                        <?php }?>
                    </select>
                  </div>
                  <?php if(!isset($_SESSION['allow'])){?>
                    <div class="col-lg-4 col-6">
                      <input type="text" inputmode="numeric" class="form-control text-center" placeholder="Payment" id="reg_fee" data-bs-toggle="tooltip" data-bs-placement="top" title="All Payment">
                    </div>

                    <div class="col-lg-4 col-6">
                      <input type="text" class="form-control" placeholder="Purpose" id="purpose" data-bs-toggle="tooltip" data-bs-placement="top" title="Purpose">
                    </div>

                  
                    <div class="col-lg-4 col-6">
                      <input type="text" readonly style="background-color: #f1ddddff;" class="form-control text-center" placeholder="Total Fees" id="total_fee" data-bs-toggle="tooltip" data-bs-placement="top" title="All Payment">
                    </div>
                  <?php }?>

                  <div class="col-lg-4 col-6 pt-1">
                    <button class="btn btn-success rounded-pill w-100" type="submit" id="createBtn" name="create_staff">Register Imam</button>
                  </div>
                </div>
            
              </form>
          </div>
        </div>

        <?php if(!isset($_SESSION['allow'])){?>
          <div class="card">
            <div class="card-body">
              <div class="table-responsive pt-0">
                <div class="row py-2">
                  <div class="col-lg-2 col-sm-12 pt-2">
                      <select class="form-select" id="limit" data-bs-toggle="tooltip" data-bs-placement="top"
                          title="Entries Per Page">
                          <option selected value="10">10</option>
                          <option value="20">20</option>
                          <option value="50">50</option>
                          <option value="100">100</option>
                      </select>
                  </div>
                  <div class="col-6"></div>
                  <div class="col-lg-4 col-sm-12 pt-2">
                      <div class="input-group">
                          <input type="text" placeholder="search" class="form-control" id="search">
                          <span class="input-group-text"><i class="bi bi-search"></i></span>
                      </div>
                  </div>
                </div>
                <table class="table table-bordered border-primary table-striped">
                    <thead>
                        <tr>
                          <th scope="col" class="text-nowrap text-center">ID</th>
                          <th scope="col" class="text-nowrap text-center">Name</th>
                          <th scope="col" class="text-nowrap text-center">Position</th>
                          <th scope="col" class="text-nowrap text-center">Contact</th>
                          <th scope="col" class="text-nowrap text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="allMember">

                    </tbody>
                </table>
                <nav>
                    <ul class="pagination pagination-sm" id="pagination">
                        <!-- Pagination buttons -->
                    </ul>
                </nav>
              </div>
            </div>
          </div>
        <?php }?>
      </div>
    </div>
  </section>

  <script src="../assets/js/jquery-3.7.1.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function(){
      // <!------------------- Submitting staff registration form  ------------------>
        $('#staffRegForm').submit(function(e){
          e.preventDefault();
            var update_id = $('#update_id').val();
            var fullname = $('#fullname').val();
            var phone= $('#phone').val();
            var address= $('#address').val();
            var email= $('#email').val();
            var comment= $('#comment').val();
            var village_id= $('#village_id').val();
            var role= $('#role').val();
            var reg_fee= $('#reg_fee').val();
            var position= $('#position').val();
            var gender= $('#gender').val();
            var d_o_b= $('#d_o_b').val();
            var current_status= $('#current_status').val();
            var purpose= $('#purpose').val();
          var image = $('#image').prop('files')[0];

          var sdata = new FormData();
            sdata.append("file",image);
            sdata.append("update_id",update_id);
            sdata.append("fullname",fullname);
            sdata.append("phone",phone);
            sdata.append("address",address);
            sdata.append("email",email);
            sdata.append("comment",comment);
            sdata.append("village_id",village_id);
            sdata.append("role",role);
            sdata.append("reg_fee",reg_fee);
            sdata.append("position",position);
            sdata.append("gender",gender);
            sdata.append("d_o_b",d_o_b);
            sdata.append("current_status",current_status);
            sdata.append("purpose",purpose);
          sdata.append("type","submitStaffReg");

          $.ajax({
            url: '../admin/registration/imam_reg_db.php',
            type: 'POST',
            dataType: 'json',
            processData: false,
            contentType: false,
            data: sdata,
            success: function(result){
              toastr.success(result.msg);
              $('#staffRegForm')[0].reset();
              setTimeout(() => {
                location.reload(true)
              }, 3000);
            },
            error: function(result){
              console.log(result);
            }
          })
        }); 
      // <!------------------- Submitting staff registration form  ------------------>

      //<!-------------------- contact function ---------------->
        $('#other_part').keyup(function(e){
          var number = $(this).val();
          var country_code = $('#country_code').text();
          let regex = /^[1-9][0-9]{9}$/;
          
          if(regex.test(number)){
            $('#phone').val(country_code+number);
            $('#createBtn').removeClass('disabled');
          } 
          else {
            $('#createBtn').addClass('disabled');
          }
        })
      //<!-------------------- contact function ---------------->

      //<!-------------------- fetch official ---------------->
        $('#update_id').keyup(function(e){
          var id = $(this).val();
          if(id.length == 4){
            $.post("../admin/registration/imam_reg_db.php",{"id":id,"type":"fetchOfficial"},null,"json")
            .done(function(response){
              $('#fullname').val(response.fullname);
              $('#other_part').val(response.phone.replace(/^\+234/, ""));
              $('#address').val(response.address);
              $('#email').val(response.email);
              $('#comment').val(response.comment);
              $('#village_id').val(response.village_id);
              $('#role').val(response.role);
              $('#position').val(response.position);
              $('#gender').val(response.gender);
              $('#d_o_b').val(response.d_o_b);
              $('#current_status').val(response.current_status);
              $('#img_of_stud').attr("src","../assets/staffImg/"+response.photo);
              $('#createBtn').text('Update Imam');
              $('#total_fee').val(response.total_fee);
            })
            .fail(function(err){
              console.log(err);
            })
          }
          if(id.length == 0){
            $('#fullname').val('');
            $('#other_part').val('');
            $('#address').val('');
            $('#email').val('');
            $('#comment').val('');
            $('#village_id').val('0');
            $('#role').val('0');
            $('#reg_fee').val('');
            $('#position').val('0');
            $('#current_status').val('0');
            $('#purpose').val('');
            $('#total_fee').val('')
             $('#img_of_stud').attr("src","../assets/staffImg/"+response.photo);
            $('#createBtn').text('Reg Imam');
          }
        })
      //<!------------------------------------------------------->

      <?php if(!isset($_SESSION['allow'])){?>
      //<!======================= Auto fetch member ================================>
        function loadData(page = 1, search = '') {
          const limit = $('#limit').val();
          $.ajax({
            url: '../admin/registration/imam_reg_db.php',
            type: 'POST',
            data: {
              "page": page,
              "limit": limit,
              "search": search,
              "type": "paginateMember"
            },
            dataType: 'json',
            success: function(response) {
                $('#allMember').html(response.html);
                let pagination = '';
                // Previous Button
                pagination += `<li class="page-item ${response.currentPage == 1 ? 'disabled' : ''}">
                                        <a class="page-link" href="#" data-page="${response.currentPage - 1}">&laquo;</a>
                                    </li>`;
                // Pages
                for (let i = 1; i <= response.totalPages; i++) {
                    pagination += `<li class="page-item ${response.currentPage == i ? 'active' : ''}">
                                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                                        </li>`;
                }
                // Next Button
                pagination += `<li class="page-item ${response.currentPage == response.totalPages ? 'disabled' : ''}">
                                        <a class="page-link" href="#" data-page="${response.currentPage + 1}">&raquo;</a>
                                    </li>`;
                $('#pagination').html(pagination);
            },
            error: function(err){
              console.log(err);
            }
          });
        }
        loadData();

        $('#pagination').on('click', '.page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            const search = $('#search').val();
            if (page) {
                loadData(page, search);
            }
        });
        let typingTimer;
        $('#search').on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function() {
                loadData(1, $('#search').val());
            }, 500); 
        });
        setInterval(() => {
            var activePge = parseInt($('#pagination li.active .page-link').text());
            if (isNaN(activePge)) {
                activePge = 1;
            }
            var serch = $('#search').val()
            loadData(activePge, serch);
        }, 3000);
      //<!========================================================>
      <?php }?>

      //<!======================== Delete Member ===========================>
        $('#allMember').on('click', '.deleteQst', function() {
          var mID = $(this).attr("data-qid");
          $.confirm({
            title: 'CONFIRM',
            content: 'Are you sure you want to delete this Imam?',
            buttons: {
              confirm: {
                btnClass: 'btn-green',
                text: 'Yes',
                action: function() {
                  $.ajax({
                    url: '../admin/registration/imam_reg_db.php',type: "POST",dataType: 'json',data: {"mID": mID,"type": "delete_member"},
                    success: function(response) {
                      $.alert({ title: 'Message', content: response.msg, buttons: { ok: function() {location.reload(true)}}});
                    },
                    error: function(err) {console.log(err)}
                  })
                }
              },
              cancelAction: {btnClass: 'btn-red', text: 'No',close: function() {}},
            }
          });
        })
      //<!=====================================>
    });
  </script>