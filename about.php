<?php 
$pageTitle = 'About Us - SICIU';


?>
<?php  include('includes/header.php'); ?>
    <main>
        <section class="hero">
            <div class="container">
                <h1>About SICIU</h1>
                <p>Our mission, vision, and history in serving the Muslim community</p>
            </div>
        </section>

        <section class="about-content">
            <div class="container">
                <div class="about-grid">
                    <div class="about-card">
                        <div class="about-icon">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <p>To unite, guide, and serve the Muslim community across South Ibie's four villages through Islamic leadership, education, and social services.</p>
                    </div>
                    
                    <div class="about-card">
                        <div class="about-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>To create a cohesive Muslim community that upholds Islamic values, promotes education, and fosters social harmony in South Ibie.</p>
                    </div>
                    
                    <div class="about-card">
                        <div class="about-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3>Our History</h3>
                        <p>Established in 2005, SICIU has been serving the Muslim community for nearly two decades, bridging traditions with modern community needs.</p>
                    </div>
                </div>

                <div class="about-section">
                    <h2>Our Objectives</h2>
                    <div class="objectives-list">
                        <div class="objective">
                            <i class="fas fa-check-circle"></i>
                            <span>To provide religious guidance and leadership</span>
                        </div>
                        <div class="objective">
                            <i class="fas fa-check-circle"></i>
                            <span>To maintain accurate records of religious activities</span>
                        </div>
                        <div class="objective">
                            <i class="fas fa-check-circle"></i>
                            <span>To promote Islamic education for children and youth</span>
                        </div>
                        <div class="objective">
                            <i class="fas fa-check-circle"></i>
                            <span>To officiate and register marriages according to Islamic law</span>
                        </div>
                        <div class="objective">
                            <i class="fas fa-check-circle"></i>
                            <span>To foster unity among the four villages of South Ibie</span>
                        </div>
                        <div class="objective">
                            <i class="fas fa-check-circle"></i>
                            <span>To serve as a liaison between the community and government</span>
                        </div>
                    </div>
                </div>

                <div class="about-section">
                    <h2>Our Leadership</h2>
                    <p>SICIU is governed by a council of respected Imams and Ulama from each of the four villages, ensuring fair representation and collective decision-making.</p>
                    
                    <div class="leadership-grid">
                        <div class="leader-card">
                            <div class="leader-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h4>Alhaji Ibrahim Musa</h4>
                            <p class="leader-title">Chairman</p>
                            <p class="leader-village">Okpekpe Village</p>
                        </div>
                        
                        <div class="leader-card">
                            <div class="leader-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h4>Alhaji Suleiman Ahmed</h4>
                            <p class="leader-title">Vice Chairman</p>
                            <p class="leader-village">Uluoke Village</p>
                        </div>
                        
                        <div class="leader-card">
                            <div class="leader-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h4>Alhaji Abdulrahman Bello</h4>
                            <p class="leader-title">Secretary</p>
                            <p class="leader-village">Anegbette Village</p>
                        </div>
                        
                        <div class="leader-card">
                            <div class="leader-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h4>Alhaji Yusuf Mohammed</h4>
                            <p class="leader-title">Treasurer</p>
                            <p class="leader-village">Udochi Village</p>
                        </div>
                    </div>
                </div>

                <div class="about-section">
                    <h2>Our Villages</h2>
                    <div class="villages-details">
                        <div class="village-detail">
                            <h4>Okpekpe</h4>
                            <p>Home to over 5,000 Muslims and 3 major mosques. Known for its strong Islamic educational programs.</p>
                        </div>
                        
                        <div class="village-detail">
                            <h4>Uluoke</h4>
                            <p>The largest village with 4 major mosques. Center for Islamic scholarship and Quranic memorization.</p>
                        </div>
                        
                        <div class="village-detail">
                            <h4>Anegbette</h4>
                            <p>Known for its community outreach programs and interfaith dialogue initiatives.</p>
                        </div>
                        
                        <div class="village-detail">
                            <h4>Udochi</h4>
                            <p>Renowned for its youth development programs and modern Islamic education approach.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats">
            <div class="container">
                <h2>By The Numbers</h2>
                <div class="grid">
                    <div class="stat-card">
                        <i class="fas fa-calendar-alt"></i>
                        <h3>Years of Service</h3>
                        <p>19+</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-mosque"></i>
                        <h3>Mosques</h3>
                        <p>15+</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-users"></i>
                        <h3>Community Members</h3>
                        <p>20,000+</p>
                    </div>
                    <div class="stat-card">
                        <i class="fas fa-graduation-cap"></i>
                        <h3>Quranic Students</h3>
                        <p>500+</p>
                    </div>
                </div>
            </div>
        </section>
    </main>



    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('.nav-menu').classList.toggle('show');
        });
    </script>
<?php  include('includes/footer.php'); ?>
