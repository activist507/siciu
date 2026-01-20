<?php 
  $announcement = ($conq->query("SELECT value FROM setup WHERE action = 'announcement'")->fetch_object())->value;
  $newsletter = ($conq->query("SELECT value FROM setup WHERE action = 'newsletter'")->fetch_object())->value;
?>
<section class="section">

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



    // <!-------------------- GRADING LIST ------------------>
      $('.grades_list').click(function(e){
        let grade_id = $(this).attr("data-id");
        $.post("../admin/setup/setup_student_db.php",{"type":"getGrade","id":grade_id},null,"json")
          .done(function(response){
            if(response.grade_id != 0){
              $('#grade_id').val(response.grade_id);
              $('#min_grade').val(response.min_grade);
              $('#max_grade').val(response.max_grade);
              $('#grade_title').val(response.grade_title);
              $('#grade_remark').val(response.grade_remark);
              $('#submit_grade').html('Update Grade <i class="bi bi-pencil-square">')
            }
          })
          .fail(function(err){
            console.log(err)
        })
      })

      $('#submit_grade').click(function(e){
        e.preventDefault();
        var grade_id = $('#grade_id').val();
        var min_grade = $('#min_grade').val().trim();
        var max_grade = $('#max_grade').val().trim();
        var grade_title = $('#grade_title').val();
        var grade_remark = $('#grade_remark').val();
        const regexNumbers = /^\d{1,3}\s*-\s*\d{2,3}$/;
        // if(!regexNumbers.test(grade_range)){
        //   $.alert("Please use the format 10 - 100","Message");
        // } 
        // else 
        if(grade_title == '' || grade_remark == ''){
          $.alert("Please the grade score should be given a title","Message");
        }
        else {
          $('#submit_grade_spinner').removeClass('d-none');
          $('#submit_grade').addClass('d-none');
          $.post("../admin/setup/setup_student_db.php",{"type":"editGrade","id":grade_id,"max_grade":max_grade,"min_grade":min_grade,"grade_title":grade_title,"grade_remark":grade_remark},null,"json")
            .done(function(response){
              $.alert(response.msg,"Message");
              setTimeout(function(){location.reload(true)},3000);
            })
            .fail(function(err){
              console.log(err);
            })
            .always(function(){
              $('#grade_id').val(0);
              $('#min_grade').val('');
              $('#max_grade').val('');
              $('#grade_title').val('');
              $('#grade_remark').val('');
              $('#submit_grade').removeClass('d-none');
              $('#submit_grade_spinner').addClass('d-none');
          })
        }
      })

      $('.deleteGrade').click(function(e){
        e.preventDefault();
        let id = $(this).attr("data-id");
        $.confirm({
          title: 'Confirm!',
          content: 'Are You Sure You want to delete this grade ?',
          buttons: {
            confirm: function () {
              $.post("../admin/setup/setup_student_db.php",{"type":"deleteGrade","id":id},null,"json")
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
    // <!-------------------- GRADING LIST ------------------>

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