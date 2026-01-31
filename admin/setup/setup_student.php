<?php 
  $announcement = ($conq->query("SELECT value FROM setup WHERE action = 'announcement'")->fetch_object())->value;
  $newsletter = ($conq->query("SELECT value FROM setup WHERE action = 'newsletter'")->fetch_object())->value;
?>
<section class="section">

  <div class="card">
    <div class="card-body">
      <div class="row">

        <form class="g-3" id="genCodeForm">
					<div class="row gy-3">
						<h5 class="card-title text-center">Generate Invitation Code</h5>
						<div class="col-lg-2">
							<input type="number" class="form-control text-center" id="numbGen" name="numbGen" min="1" />
						</div>
						<div class="col-lg-2 ">
							<button type="submit" class="btn btn-primary w-100"
								name="genInvCode">
								Generate
							</button>
						</div>
						<div class="col-lg-2 ">
							<button type="button" class="btn btn-danger w-100"
								id="deleteCode">
								Delete Code
							</button>
						</div>

					</div>
				</form>

        <div class="table-responsive pt-3">
					<!-- <h5 class="card-title text-center">Gen Codes</h5> -->
					<div class="row py-2">
						<div class="col-lg-2 col-sm-12">
							<select class="form-select" id="limit2" data-bs-toggle="tooltip" data-bs-placement="top"
								title="Entries Per Page">
								<option selected value="10">10</option>
								<option value="20">20</option>
								<option value="50">50</option>
								<option value="100">100</option>
							</select>
						</div>
            <input type="hidden" name="" id="search2" value="">
						
					</div>
					<table class="table table-striped small">
						<thead>
							<tr>
								<th scope="col" nowrap="nowrap">Code</th>
								<th scope="col" class="text-center">Action</th>
							</tr>
						</thead>
						<tbody id="ans_entry">

						</tbody>
					</table>
					<nav>
						<ul class="pagination pagination-sm" id="pagination2">
							<!-- Pagination buttons -->
						</ul>
					</nav>
				</div>

      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="row">

        <div class="col-lg-7">
          <h5 class="card-title text-center fw-bold">Community List</h5>
          <table class="table table-striped table-bordered">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Community</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php 
                $no = 1;
              ?>
              <?php foreach($villages as $village){?>
                <tr>
                  <th scope="row" width="20%" class="text-center"> <?= $no?> &nbsp;&nbsp;
                    <a class="editBranch" data-id="<?= $village['id']?>">
                      <i class="bi bi-pencil-square" style="color:blue;"></i>
                    </a>
                  </th>
                  <td width="60%"><?= $village['village_name']?></td>
                  <td class="text-center">
                    <a class="deleteBranch" data-id="<?= $village['id']?>">
                      <i class="bi bi-trash" style="color:red;"></i>
                    </a>
                  </td>
                </tr>
              <?php $no++; }?>
            </tbody>
          </table>
        </div>
        
        <div class="col-lg-5 pt-2">
          <div class="card bg-success">
            <div class="card-body">
              <h5 class="card-title text-light">Community</h5>
              <form class="row g-3" action="">
                <input type="hidden" value="0" id="branchId">
              <div class="col-12">
                <label for="subjectInput" class="form-label text-light">Community Name</label>
                <input type="text" id="branchName" name="branchName" class="form-control" placeholder="Enter New Community">
              </div>
              <div class="text-center">
                <button type="submit" id="submit_branch" class="btn btn-primary rounded-pill">Add Community <i class="bi bi-plus"></i></button>
                <button class="btn btn-primary rounded-pill d-none" type="button" disabled id="submit_branch_spinner">
                  <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                  Please Wait....
                </button>
              </div>
              </form>
            </div>
          </div>
        </div>
        

      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <h5 class="card-title text-center "><strong>Announcement</strong> </h5>
      <div class="row">
        <div class="col-lg-12 col-12">
          <textarea name="announcement" id="edition" class="form-control" style="height: 5rem;" 
            data-bs-toggle="tooltip" data-bs-placement="top" title="Announcement"><?= $announcement?></textarea>
        </div>
        <div class="col-lg-12 col-12 pt-2">
          <input type="text" class="form-control w-100 text-center fw-bold" value="NEWSLETTER" disabled style="background-color: #63b0e4ff;">
        </div>
        <div class="col-lg-12 col-12 pt-3">
          <textarea name="newsletter" id="newsletter" class="form-control" style="height: 20rem;" 
            data-bs-toggle="tooltip" data-bs-placement="top" title="Newsletter"><?= $newsletter?></textarea>
        </div>
        
        <div class=" col-lg-4 col-sm-6 pt-2">
          <button type="button" id="submit_compilation_total" class="btn btn-primary  rounded-pill w-100">Submit Announcement</button>
          <button class="btn btn-primary rounded-pill d-none" type="button" disabled id="submit_compilation_total_spinner">
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Please Wait....
          </button>
        </div>
      </div>
    </div>
  </div>

</section>
<script src="../assets/js/jquery-3.7.1.min.js"></script>
<script type="text/javascript">
  $(document).ready(function(){

    //<!--------------------- Gen Code for ----------------------->
      $('#genCodeForm').on('submit', function(e) {
        e.preventDefault();
        var numbGen = $('#numbGen').val();
        if (numbGen < 1) {
          $.confirm({
            icon: 'bi bi-patch-question',
            theme: 'bootstrap',
            title: 'Message',
            content: 'Please enter a number greater than 0',
            animation: 'scale',
            type: 'orange'
          })
        } else {
          $.ajax({
            url: '../admin/setup/setup_student_db.php',
            type: "POST",
            dataType: 'json',
            data: {
              "numbGen": numbGen,
              "type": "generateInvCode"
            },
            success: function(response) {
              $.alert({
                title: 'Message',
                content: response.msg,
                buttons: {
                  ok: function() {
                    
                  }
                }
              });

            },
            error: function(err) {
              console.log(err);
            }
          })
        }
      })

      $('#ans_entry').on('click', '.deleteQst', function() {
        var invID = $(this).attr('data-qid');
        $.confirm({
          title: 'CONFIRM',
          content: 'Are you sure you want to delete this code?',
          buttons: {
            confirm: {
              btnClass: 'btn-green',
              text: 'Yes',
              action: function() {
                $.ajax({
                  url: '../admin/setup/setup_student_db.php',
                  type: "POST",
                  dataType: 'json',
                  data: {
                    "invID": invID,
                    "type": "deleteInvCode"
                  },
                  success: function(response) {
                    $.alert({
                      title: 'Message',
                      content: response.msg,
                      buttons: {
                        ok: function() {
                          location.reload(true);
                        }
                      }
                    });
                  },
                  error: function(err) {
                    console.log(err);
                  }
                })
              }
            },
            cancelAction: {
              btnClass: 'btn-red',
              text: 'No',
              close: function() {

              }
            },
          }
        });
      })

      $('#deleteCode').click(function() {
        $.confirm({
          title: 'CONFIRM',
          content: 'Are you sure you want to delete all codes?',
          buttons: {
            confirm: {
              btnClass: 'btn-green',
              text: 'Yes',
              action: function() {
                $.ajax({
                  url: '../admin/setup/setup_student_db.php',
                  type: "POST",
                  dataType: 'json',
                  data: {
                    "type": "deleteAllCode"
                  },
                  success: function(response) {
                    $.alert({
                      title: 'Message',
                      content: response.msg,
                      buttons: {
                        ok: function() {
                          location.reload(true);
                        }
                      }
                    });
                  },
                  error: function(err) {
                    console.log(err);
                  }
                })
              }
            },
            cancelAction: {
              btnClass: 'btn-red',
              text: 'No',
              close: function() {

              }
            },
          }
        });
      })

      function loadData2(page = 1, search = '') {
        const limit = $('#limit2').val();
        $.ajax({
          url: '../admin/setup/setup_student_db.php',
          type: 'POST',
          data: {
            "page": page,
            "limit": limit,
            "search": search,
            "type": "paginateScore"
          },
          dataType: 'json',
          success: function(response) {
            $('#ans_entry').html(response.html);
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
            $('#pagination2').html(pagination);
          }
        });
      }
      loadData2();
      $('#pagination2').on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        const search = $('#search2').val();
        if (page) {
          loadData2(page, search);
        }
      });
      let typingTimer2;
      $('#search2').on('keyup', function() {
        clearTimeout(typingTimer2);
        typingTimer2 = setTimeout(function() {
          loadData2(1, $('#search2').val());
        }, 500);
      });
      setInterval(() => {
        var activePge = parseInt($('#pagination2 li.active .page-link').text());
        if (isNaN(activePge)) {
          activePge = 1;
        }
        var serch = $('#search2').val()
        loadData2(activePge, serch);
      }, 3000);

    //<!-----------------------------Gen Code 

    // <!-------------------- EDITION/ISLAMIC YEAR ------------------>
      $('#submit_compilation_total').click(function(e){
        e.preventDefault();
        var edition = $('#edition').val() ?? 0;
        var newsletter = $('#newsletter').val() ?? 0;

        $('#submit_compilation_total_spinner').removeClass('d-none');
        $('#submit_compilation_total').addClass('d-none');
        if(edition == '' || newsletter == ''){
          $.alert("Please enter a valid value","Message");
        } else {
          $.post("../admin/setup/setup_student_db.php",{"type":"fix_edition","edition":edition,"newsletter":newsletter},null,"json")
            .done(function(response){
              $.alert(response.msg,"Message");
              $('#edition').val(edition);
              $('#newsletter').val(newsletter);
            })
            .fail(function(err){
              console.log(err);
            })
            .always(function(){
              $('#submit_compilation_total').removeClass('d-none');
              $('#submit_compilation_total_spinner').addClass('d-none');
            })
        }
        
      })
    // <!-------------------- EDITION/ISLAMIC YEAR submit_branch------------------>

    // <!-------------------- Branch List ------------------>
      $(document).on('click','.editBranch',function(e){
        let branchId = $(this).attr("data-id");
        $.post("../admin/setup/setup_student_db.php",{"type":"getAVillage","id":branchId},null,"json")
        .done(function(response){
          if(response){
            $('#branchId').val(response.id);
            $('#branchName').val(response.village_name);
            $('#submit_branch').html('Update Village <i class="bi bi-pencil-square">')
          } else {
            console.log("There was an error")
          }
        })
        .fail(function(err){
          console.log(err)
        })
      })

      $('#submit_branch').click(function(e){
        e.preventDefault();
        var branchId = $('#branchId').val();
        var branchName = $('#branchName').val();
       
        $('#submit_branch_spinner').removeClass('d-none');
        $('#submit_branch').addClass('d-none');
        $.post("../admin/setup/setup_student_db.php",{"type":"insUpdBranch","id":branchId,"branchName":branchName},null,"json")
          .done(function(response){
            $.alert(response.msg,"Message");
            setTimeout(function(){location.reload(true)},3000);
          })
          .fail(function(err){
            console.log(err);
          })
          .always(function(){
            $('#branchId').val(0);
            $('#branchName').val('');
            $('#submit_branch').removeClass('d-none');
            $('#submit_branch_spinner').addClass('d-none');
          })
      })

      
      $(document).on('click','.deleteBranch',function(e){
        e.preventDefault();
        let id = $(this).attr("data-id");
        $.confirm({
          title: 'Confirm!',
          content: 'Are You Sure You want to delete this branch ?',
          buttons: {
            confirm: function () {
              $.post("../admin/setup/setup_student_db.php",{"type":"deleteBranch","id":id},null,"json")
              .done(function(response){
                $.alert(response.msg,"Message");
                setTimeout(function(){location.reload(true)},3000);
              })
              .fail(function(err){
                console.log(err);
              })
            },
            cancel: function () {
              
            }
          }
        });
      })
    // <!-------------------- branch List ------------------>

  })
</script>