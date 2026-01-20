<?php 



?>   
<section class="section">
	<input type="hidden" value="expensesPage" id="checkPage">
	<div class="container">

		<div class="card mt-0">
			<div class="card-footer bg-body-tertiary py-2">
				<div class="col-lg-12 pt-2">
					<div class="tom-select-custom">
						<input type="text" class="form-control text-center text-white fw-bold" value="S I C I U EXPENSES" name=""
							style="background:rgba(18, 115, 100, 0.93);" disabled>
					</div>
				</div>

				<form action="" method="post" id="expenses_form" class="pt-2">
					<div class="row gy-1">
						<div class="col-lg-2 col-sm-6 mb-2 mb-sm-0">
							<div class="tom-select-custom">
								<input type="text" class="form-control text-center" name="expenses_id" placeholder="Search" inputmode="numeric"
									id="expenses_id" data-bs-toggle="tooltip" data-bs-placement="top"
									title="Expenses ID" value="">
							</div>
						</div>
						<div class="col-lg-4 col-sm-6 mb-2 mb-sm-0">
							<div class="tom-select-custom">
								<input type="text" class="form-control" name="reason" placeholder="Reason"
									id="reason" data-bs-toggle="tooltip" data-bs-placement="top" required
									title="Reason">
							</div>
						</div>
						<div class="col-lg-3 col-sm-6 mb-2 mb-sm-0">
							<div class="tom-select-custom">
								<input type="text" class="form-control text-center" name="amount" placeholder="Amount" required
									id="amount" data-bs-toggle="tooltip" data-bs-placement="top" inputmode="numeric"
									title="Amount">
							</div>
						</div>
						<div class="col-lg-2 col-sm-6 mb-2 mb-sm-0">
							<div class="tom-select-custom">
								<input type="text" class="form-control" name="receiver_name" placeholder="Receiver's Name" required
									id="receiver_name" data-bs-toggle="tooltip" data-bs-placement="top" required style="background:rgba(201, 231, 226, 0.93);"
									title="Receiver's Name">
							</div>
						</div>
						<div class="col-lg-2 col-sm-6 mb-2 mb-sm-0">
                            <div class="input-group">
                                <span class="input-group-text">Date</span>
                                <input type="date" class="form-control" id="date_time" data-bs-toggle="tooltip" data-bs-placement="top" title="Date" required>
                            </div>
						</div>
					</div>

					<!--  -->
					<div class="row gy-1 pt-3">
						<div class="col-lg-2 col-sm-6"></div>
						<div class="col-lg-2 col-sm-6 "></div>
						<div class="col-lg-2 col-sm-6 "></div>
						<div class="col-lg-3 col-sm-6"></div>
						<div class="col-lg-3 col-sm-6">
							<button type="submit" style="width: 8.5rem;" class="btn btn-primary w-100"
								name="submitExpenses" id="form_btn_submit">
								Submit
							</button>
						</div>
					</div>
					<!--  -->
				</form>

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
								<th scope="col" class="text-nowrap text-center">E-ID</th>
								<th scope="col" class="text-nowrap text-center">Reason</th>
								<th scope="col" class="text-nowrap text-center">Amount</th>
								<th scope="col" class="text-nowrap text-center">Date</th>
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


				<!--  -->
					<div class="row pt-1">
						<div class="col-lg-12 py-2">
						<div class="tom-select-custom">
							<input type="text" class="form-control text-center text-white fw-bold" value="INCOME/EXPENSES SUMMARY" name=""
								style="background:rgba(18, 115, 100, 0.93);" disabled>
						</div>
					</div>

					

                    <div class="col-lg-4 col-sm-4 pt-2">
                        <div class="input-group">
                            <span class="input-group-text">Income</span>
						    <input type="text" name="income" readonly id="incomeExp" class="form-control text-center" placeholder="Income" data-bs-toggle="tooltip" data-bs-placement="top" title="Income">
                        </div>
                    </div>
					<div class="col-lg-4 col-sm-4 pt-2">
                        <div class="input-group">
                            <span class="input-group-text">Expenses</span>
						    <input type="text" name="expenses" readonly id="expensesExp" class="form-control text-center" placeholder="Expenses" data-bs-toggle="tooltip" data-bs-placement="top" title="Expenses"
						    style="background-color: #f9c1c1ff">
                        </div>
                    </div>
					<div class="col-lg-4 col-sm-4 pt-2">
                        <div class="input-group">
                            <span class="input-group-text">Balance</span>
						    <input type="text" name="balance" readonly id="balance" class="form-control text-center" placeholder="Balance" data-bs-toggle="tooltip" data-bs-placement="top" title="Balance">
					
                        </div>    
                    </div>
				</div>
				<!--  -->

			</div>
		</div>

	</div>
</section>

<script src="../assets/js/jquery-3.7.1.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() {

        $('#form_btn_submit').on('click', function(e) {
            e.preventDefault();

            var expenses_id = $('#expenses_id').val();
            var reason = $('#reason').val();
            var amount = $('#amount').val();
            var receiver_name = $('#receiver_name').val();
            var date_time = $('#date_time').val();

            var sdata = new FormData();

            sdata.append("expenses_id", expenses_id);
            sdata.append("reason", reason);
            sdata.append("amount", amount);
            sdata.append("receiver_name", receiver_name);
            sdata.append("date_time", date_time);
            sdata.append("type", "submitExpenses");

            if(reason == '' || amount==''|| receiver_name==''|| date_time=='' ){
                $.alert("Please fill the important field","Message");
            } else {
                $.ajax({
                    url: 'expenses_db.php',
                    type: "POST",
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    data: sdata,
                    success: function(response) {
                        $.alert({
                            title: 'Message',
                            content: response.msg,
                            buttons: {
                                ok: function() {
                                    $('#expenses_form').trigger('reset');
                                }
                            }
                        });
                    },
                    error: function(err) {
                        console.log(err);
                    }
                })
            }
            
            // console.log(expenses_id);
        })

        $('#expenses_id').keyup(function(e) {
            var id = $(this).val();
            if (id.length == 3) {
                $('#submit_form_btn').val('Update');
                $('#submit_form_btn').text('Update');
                $.ajax({
                    url: 'expenses_db.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        "expenses_id": id,
                        "type": "getExpenses"
                    },
                    success: function(response) {
                        if (response.query == 'true') {
                            $('#expenses_id').val(response.expenses_id);
                            $('#reason').val(response.reason);
                            $('#amount').val(response.amount);
                            $('#receiver_name').val(response.receiver_name);
                            $('#date_time').val(response.date_time);
                        }
                    },
                    error: function(err) {
                        console.log(err);
                    }
                })
                // }
            } else if (id.length == 0) {
                $('#expenses_form').trigger('reset');
                $('#submit_form_btn').val('Submit');
                $('#submit_form_btn').text('Submit');
            }
        })

        $('#allMember').on('click', '.deleteExpenses', function() {
            var deleteID = $(this).attr("data-deleteID");
            $.confirm({
                title: 'CONFIRM',
                content: 'Are you sure you want to delete this expenses?',
                buttons: {
                    confirm: {
                        btnClass: 'btn-green',
                        text: 'Yes',
                        action: function() {
                            $.ajax({
                                url: 'expenses_db.php',
                                type: "POST",
                                dataType: 'json',
                                data: {"deleteID": deleteID, "type": "delete_expenses"},
                                success: function(response) { $.alert(response.msg,"Message") },
                                error: function(err) { console.log(err) }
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


        let checkPage = $('#checkPage').val();
        if(checkPage == 'expensesPage'){
            function loadData(page = 1, search = '') {
                const limit = $('#limit').val();
                $.ajax({
                    url: 'expenses_db.php',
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
						$('#incomeExp').val(response.income);
                        $('#expensesExp').val(response.expenses);
                        $('#balance').val(response.balance);
                        // console.log(response)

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
						console.log(err)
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
        }
    })
</script>