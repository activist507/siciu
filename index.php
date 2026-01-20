
<?php 
include 'config/db.php';
$pageTitle = 'SICIU - South Ibie Council of Imam & Ulama';
$villages = select('villages');
$announcement = ($conq->query("SELECT value FROM setup WHERE action = 'announcement'")->fetch_object())->value;
?>
<?php  include('includes/header.php'); ?>
<style>
    .cta-btn{
        flex: auto;
    }
</style>
<main>
    <section class="hero">
        <div class="container">
            <h2 style="color: white;">WELCOME TO </h2>
            <p style="text-transform: uppercase; font-size: 17px;">South Ibie Council of Imam & Ulama </br> <span>(SICIU)</span></p>
            <p style="text-transform: uppercase;">Uniting the Muslim communities across our villages </p>
            <div style="display: flex; padding-top: 20px; gap: 1rem">
                <div class="cta-btn">
                    <a href="imams.php" class="btn">SICIU Info</a>
                </div>
                <div class="cta-btn">
                    <a href="contact copy.php" class="btn">Our Policies</a>
                </div>
            </div>
            <div style="display: flex; padding-top: 20px; gap: 1rem">
                <div class="cta-btn">
                    <a href="income.php" class="btn">INCOME</a>
                </div>
                <div class="cta-btn">
                    <a href="expenses.php" class="btn">EXPENSES</a>
                </div>
            </div>
        </div>
    </section>
    
    <section class="villages">

        <section class="anns" style="background:#3da35d;">
            <marquee behavior="scroll" direction="left"><?= $announcement ?></marquee>
            <style>
                .anns {
                    background: #3498db !important;
                    color: #fff;
                    font-size: 19px;
                    font-weight: 800;
                    padding: 5px 80px;
                }

                @media screen and (max-width:760px) {
                    .anns {
                        margin-top: -4rem;
                        background: #3498db !important;
                        color: #fff;
                        font-size: 18px;
                        font-weight: 800;
                        padding: 10px 20px;
                    }
                }
            </style>
        </section>

        <div class="container">
            <h2>Our Villages</h2>
            <div class="grid">
                <?php foreach($villages as $village):?>
                    <div class="card">
                        <h3><?= villageName($village['id']) ?></h3>
                        <p>Registered Imams & Ulama: <span><?= countTableData('imams',["village_id"=>$village['id']]) ?></span></p>
                    </div>
                <?php endforeach;?>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="container">
            <h2>Current Statistics</h2>
            <div class="grid">
                <div class="stat-card">
                    <i class="fas fa-user"></i>
                    <h3>Total Imams & Ulama</h3>
                    <p id="total-imams"><?= countTableData('imams') ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-child"></i>
                    <h3>Registered Children</h3>
                    <p id="total-children"><?= countTableData('children') ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-heart"></i>
                    <h3>Registered Marriages</h3>
                    <p id="total-marriages"><?= countTableData('marriages') ?></p>
                </div>
            </div>
        </div>
    </section>
</main>
<script src="assets/js/data.js"></script>
<script>
    // Mobile menu toggle
    document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
        document.querySelector('.nav-menu').classList.toggle('show');
    });

    // Update statistics on load
    document.addEventListener('DOMContentLoaded', function() {
        updateStats();
    });

    function updateStats() {
        // These would be populated from your actual data
        // For now, using sample data
        // document.getElementById('total-imams').textContent = '12';
        // document.getElementById('total-children').textContent = '45';
        // document.getElementById('total-marriages').textContent = '8';
        
        // // Village counts
        // document.getElementById('okpekpe-imams').textContent = '3';
        // document.getElementById('uluoke-imams').textContent = '4';
        // document.getElementById('anegbette-imams').textContent = '3';
        // document.getElementById('udochi-imams').textContent = '2';
    }
</script>
<?php  include('includes/footer.php'); ?>
