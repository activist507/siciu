
  <!-- End Page Title -->
  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            
              <form method="POST" action="" class="g-2" id="staffRegForm" enctype="multipart/form-data">

                <div class="row pt-0">
                  <div class="col-6 col-lg-4 mt-2">
                    <h5 class="card-title fw-bold text-uppercase mt-2" style="font-size: 12px; color:blue">Register Marriage</h5>
                  </div>
                  <div class="col-lg-4 col-6 mt-4">
                    <input type="text" maxlength="4" class="form-control text-center" inputmode="numeric" placeholder="Search" id="update_id" data-bs-toggle="tooltip" data-bs-placement="top" title="Update ID" >
                  </div>
                </div>

                <div class="row g-1 pt-0">
                  <div class="col-lg-12 col-12">
                    <input value="HUSBAND INFO" class="form-control text-center text-white fw-bold" style="background: rgba(18, 115, 100, 0.93);" disabled>
                  </div>

                  <div class="col-lg-4 col-12">
                    <input type="text" class="form-control" placeholder="Husband Name" id="husband_name"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Husband Name" required>
                  </div>
                  <div class="col-lg-4 col-12">
                    <input type="hidden" id="husband_phone">
                    <div class="input-group">
                      <span class="input-group-text" id="country_code_husband">+234</span>
                      <input type="text" class="form-control" inputmode="numeric" id="other_part_husband" maxlength="10" data-bs-toggle="tooltip" data-bs-placement="top" title="Contact" required>
                    </div>
                  </div>
                  <div class="col-lg-8 col-12">
                    <input type="text" class="form-control" placeholder="Address" id="husband_address"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Address" required>
                  </div>

                  <div class="col-lg-12 col-12">
                    <input value="WIFE INFO" class="form-control text-center text-white fw-bold" style="background: rgba(18, 115, 100, 0.93);" disabled>
                  </div>

                  <div class="col-lg-4 col-12">
                    <input type="text" class="form-control" placeholder="Wife Name" id="wife_name"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Wife Name" required>
                  </div>
                  <div class="col-lg-4 col-12">
                    <input type="hidden" id="wife_phone">
                    <div class="input-group">
                      <span class="input-group-text" id="country_code_wife">+234</span>
                      <input type="text" class="form-control" inputmode="numeric" id="other_part_wife" maxlength="10" data-bs-toggle="tooltip" data-bs-placement="top" title="Contact" required>
                    </div>
                  </div>
                  <div class="col-lg-8 col-12">
                    <input type="text" class="form-control" placeholder="Address" id="wife_address"
                      data-bs-toggle="tooltip" data-bs-placement="top" title="Address" required>
                  </div>

                  <div class="col-lg-4 col-12">
                    <div class="input-group">
                      <span class="input-group-text">Marriage Date</span>
                      <input type="date" class="form-control" id="marriage_date" data-bs-toggle="tooltip" data-bs-placement="top" title="Date Of Marriage" required>
                    </div>
                  </div>
                  <div class="col-lg-4 col-12">
                    <div class="input-group">
                      <span class="input-group-text">Certificate No</span>
                      <input type="text" class="form-control" placeholder="Certificate No" id="certificate_no" data-bs-toggle="tooltip" data-bs-placement="top" title="Certificate No" required>
                    </div>
                  </div>
                  <div class="col-lg-4 col-12">
                    <input type="text" class="form-control" placeholder="comment" id="comment" data-bs-toggle="tooltip" data-bs-placement="top" title="Comment" required>
                  </div>

                  <?php if(!isset($_SESSION['allow'])){?>
                    <div class="col-lg-4 col-6">
                      <input type="text" inputmode="numeric" class="form-control text-center" placeholder="Payment" id="reg_fee" data-bs-toggle="tooltip" data-bs-placement="top" title="All Payment">
                    </div>

                    <div class="col-lg-4 col-6">
                      <input type="text" class="form-control" placeholder="Purpose" id="purpose" data-bs-toggle="tooltip" data-bs-placement="top" title="Purpose">
                    </div>

                  
                    <div class="col-lg-4 col-6">
                      <input type="text" readonly class="form-control text-center" placeholder="Total Fees" id="total_fee" data-bs-toggle="tooltip" data-bs-placement="top" title="All Payment">
                    </div>
                  <?php }?>

                  <div class="col-lg-4 col-6 pt-1">
                    <button class="btn btn-success rounded-pill w-100" type="submit" id="createBtn" name="create_staff">Reg Marriage</button>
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
                          <th scope="col" class="text-nowrap text-center">Husband</th>
                          <th scope="col" class="text-nowrap text-center">Wife</th>
                          <th scope="col" class="text-nowrap text-center">Certificate No</th>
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

      //<!-------------------- contact function ---------------->
        $('#other_part_husband').keyup(function(e){
          var number = $(this).val();
          var country_code = $('#country_code_husband').text();
          let regex = /^[1-9][0-9]{9}$/;
          
          if(regex.test(number)){
            $('#husband_phone').val(country_code+number);
            $('#createBtn').removeClass('disabled');
          } 
          else {
            $('#createBtn').addClass('disabled');
          }
        })

        $('#other_part_wife').keyup(function(e){
          var number = $(this).val();
          var country_code = $('#country_code_wife').text();
          let regex = /^[1-9][0-9]{9}$/;
          
          if(regex.test(number)){
            $('#wife_phone').val(country_code+number);
            $('#createBtn').removeClass('disabled');
          } 
          else {
            $('#createBtn').addClass('disabled');
          }
        })
      //<!-------------------- contact function ---------------->

      // <!------------------- Submitting staff registration form  ------------------>
        $('#staffRegForm').submit(function(e){
          e.preventDefault();
            var update_id = $('#update_id').val();
            var husband_name = $('#husband_name').val();
            var husband_phone= $('#husband_phone').val();
            var husband_address= $('#husband_address').val();
            var wife_name= $('#wife_name').val();
            var wife_phone= $('#wife_phone').val();
            var wife_address= $('#wife_address').val();
            var marriage_date= $('#marriage_date').val();
            var certificate_no= $('#certificate_no').val();
            var comment= $('#comment').val();
            var reg_fee= $('#reg_fee').val();
            var purpose= $('#purpose').val();

          var sdata = new FormData();
            sdata.append("update_id",update_id);
            sdata.append("husband_name",husband_name);
            sdata.append("husband_phone",husband_phone);
            sdata.append("husband_address",husband_address);
            sdata.append("wife_name",wife_name);
            sdata.append("wife_phone",wife_phone);
            sdata.append("wife_address",wife_address);
            sdata.append("marriage_date",marriage_date);
            sdata.append("certificate_no",certificate_no);
            sdata.append("comment",comment);
            sdata.append("purpose",purpose);
            sdata.append("reg_fee",reg_fee);
          sdata.append("type","submitStaffReg");

          $.ajax({
            url: '../admin/registration/marriage_reg_db.php',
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

      //<!-------------------- fetch official ---------------->
        $('#update_id').keyup(function(e){
          var id = $(this).val();
          if(id.length == 4){
            $.post("../admin/registration/marriage_reg_db.php",{"id":id,"type":"fetchOfficial"},null,"json")
            .done(function(response){
              $('#husband_name').val(response.husband_name);
              $('#other_part_husband').val(response.husband_phone.replace(/^\+234/, ""));
              $('#husband_address').val(response.husband_address);
              $('#wife_name').val(response.wife_name);
              $('#other_part_wife').val(response.wife_phone.replace(/^\+234/, ""));
              $('#wife_address').val(response.wife_address);
              $('#marriage_date').val(response.marriage_date);
              $('#certificate_no').val(response.certificate_no);
              $('#comment').val(response.comment);
              $('#createBtn').text('Update Marriage');
              $('#total_fee').val(response.total_fee);
            })
            .fail(function(err){
              console.log(err);
            })
          }
          if(id.length == 0){
            $('#husband_name').val('');
            $('#other_part_husband').val('');
            $('#husband_address').val('');
            $('#wife_name').val('');
            $('#other_part_wife').val('');
            $('#wife_address').val('');
            $('#marriage_date').val('');
            $('#certificate_no').val('');
            $('#comment').val('');
            $('#total_fee').val('')
            $('#createBtn').text('Reg Marriage');
          }
        })
      //<!------------------------------------------------------->

      //<!======================= Auto fetch member ================================>
        function loadData(page = 1, search = '') {
          const limit = $('#limit').val();
          $.ajax({
            url: '../admin/registration/marriage_reg_db.php',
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

      //<!======================== Delete Member ===========================>
        $('#allMember').on('click', '.deleteQst', function() {
          var mID = $(this).attr("data-qid");
          $.confirm({
            title: 'CONFIRM',
            content: 'Are you sure you want to delete this Marriage Record?',
            buttons: {
              confirm: {
                btnClass: 'btn-green',
                text: 'Yes',
                action: function() {
                  $.ajax({
                    url: '../admin/registration/marriage_reg_db.php',type: "POST",dataType: 'json',data: {"mID": mID,"type": "delete_member"},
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