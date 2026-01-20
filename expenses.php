<?php 
    include 'config/db.php';
    $pageTitle = 'Expenses - SICIU';

?>

<?php  include('includes/header.php'); ?>
<style>
    .filter-input{
        padding: 0.5rem 1.5rem;
        background: #f8f9fa;
        border: 2px solid #ddd;
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: 700;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    tr:nth-child(even) {
        background: #fafafa;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 10px;
    }
</style>
    <main>
        <section>
            <div class="container">
                <h2>Expenses</h2>

                <div class="village-filter">
                    <input type="text" class="filter-input" id="incomeInp" disabled>
                    <input type="text" class="filter-input" id="expensesInp" disabled>
                    <input type="text" class="filter-input" id="balanceInp" disabled>
                </div>

                <div class="table-container">
                    <table id="imams-table">
                        <thead>
                            <tr>
                                <th>Reason</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script src="assets/js/data.js"></script>
    <script src="assets/js/jquery.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile menu
            document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
                document.querySelector('.nav-menu').classList.toggle('show');
            });
            
            // Load and display imams
            displayIncome();

        });
        
        function displayIncome() {
            $.post("admin/expenses_db.php",{"type":"getIncome"},null,"json")
            .done(function(response){
                const tbody = document.querySelector('#imams-table tbody');
                tbody.innerHTML = response.html;
                const income = document.getElementById('incomeInp').value = response.income;
                const expenses = document.getElementById('expensesInp').value = response.expenses;
                const balance = document.getElementById('balanceInp').value = response.balance;
            })
            .fail(function(err){
                console.log(err)
            })
        }
    </script>

<?php  include('includes/footer.php'); ?>