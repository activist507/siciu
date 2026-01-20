<?php 
    include 'config/db.php';
    $pageTitle = 'Registered Imams - SICIU';
    $villages = select('villages');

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
                <h2>Registered Children</h2>
                
                <div class="village-filter">
                    <button class="filter-btn active" data-village="">All Villages</button>
                    <?php foreach($villages as $village):?>
                        <button class="filter-btn" data-village="<?= $village['id'] ?>"><?= $village['village_name'] ?></button>
                    <?php endforeach;?>
                    <input type="text" class="filter-input">
                </div>
                
                <div class="table-container">
                    <table id="imams-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Father Name</th>
                                <th>Date Of Birth</th>
                                <th>Place Of Birth</th>
                                <th>Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be populated by JavaScript -->
                        </tbody>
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
            displayImams();
            
            // Village filter
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    filterImams(this.dataset.village);
                });
            });
            $('.filter-input').keyup(function(e){
                var search = $(this).val();
                var village = $('.village-filter').find('.active').data('village');
                console.log(village);
                if(search.length > 0){
                    displayImams(village,search);
                }
                if(search.length == 0){
                    displayImams(village);
                }
            })
        });
        
        function displayImams(village = '',search = '') {
            $.post("admin/registration/child_reg_db.php",{"type":"getChildren","village":village,"search":search},null,"json")
            .done(function(response){
                const imams = response;
                const tbody = document.querySelector('#imams-table tbody');
                tbody.innerHTML = '';
                imams.forEach(imam => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td style="white-space: nowrap;">${imam.child_id || 'N/A'}</td>
                        <td style="white-space: nowrap;">${imam.fullname || 'N/A'}</td>
                        <td style="white-space: nowrap;">${imam.father_name|| 'N/A'}</td>
                        <td style="white-space: nowrap;">${imam.d_o_b || 'N/A'}</td>
                        <td style="white-space: nowrap;">${imam.birth_place || 'N/A'}</td>
                        <td style="white-space: nowrap;">${imam.phone || 'N/A'}</td>
                    `;
                    tbody.appendChild(row);
                });
            })
            .fail(function(err){
                console.log(err)
            })
        }
        
        function filterImams(village) {
            displayImams(village);
        }
    </script>

<?php  include('includes/footer.php'); ?>