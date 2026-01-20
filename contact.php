<?php 
$pageTitle = 'Contact Us - SICIU';

?>

<?php  include('includes/header.php'); ?>

    <main>
        <section class="hero">
            <div class="container">
                <h1>Contact SICIU</h1>
                <p>Get in touch with us for inquiries, support, or collaboration</p>
            </div>
        </section>

        <section class="contact-content">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-form-container">
                        <h2>Send Us a Message</h2>
                        <form id="contact-form" class="contact-form">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                            
                            <div class="form-group">
                                <label for="village">Your Village</label>
                                <select id="village" name="village">
                                    <option value="">Select Village</option>
                                    <option value="Okpekpe">Okpekpe</option>
                                    <option value="Uluoke">Uluoke</option>
                                    <option value="Anegbette">Anegbette</option>
                                    <option value="Udochi">Udochi</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="subject">Subject *</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Select Subject</option>
                                    <option value="imam-registration">Imam Registration</option>
                                    <option value="child-registration">Child Registration</option>
                                    <option value="marriage-registration">Marriage Registration</option>
                                    <option value="general-inquiry">General Inquiry</option>
                                    <option value="complaint">Complaint</option>
                                    <option value="suggestion">Suggestion</option>
                                    <option value="collaboration">Collaboration Request</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea id="message" name="message" rows="5" required></textarea>
                            </div>
                            
                            <div class="form-actions">
                                <button type="reset" class="btn secondary">Clear</button>
                                <button type="submit" class="btn">Send Message</button>
                            </div>
                        </form>
                    </div>
                    
                    <div class="contact-info-container">
                        <h2>Contact Information</h2>
                        
                        <div class="contact-info">
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Headquarters Address</h4>
                                    <p>SICIU Central Office</p>
                                    <p>No. 1 Islamic Center Road</p>
                                    <p>South Ibie, Edo State, Nigeria</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Phone Numbers</h4>
                                    <p>Main Office: +234 123 456 7890</p>
                                    <p>Secretary: +234 123 456 7891</p>
                                    <p>Emergency: +234 123 456 7892</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Email Addresses</h4>
                                    <p>General: info@siciusouthibie.org</p>
                                    <p>Registration: register@siciusouthibie.org</p>
                                    <p>Support: support@siciusouthibie.org</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Office Hours</h4>
                                    <p>Monday - Thursday: 8:00 AM - 5:00 PM</p>
                                    <p>Friday: 8:00 AM - 1:00 PM</p>
                                    <p>Saturday: 10:00 AM - 2:00 PM</p>
                                    <p>Sunday: Closed</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="emergency-contact">
                            <h3><i class="fas fa-exclamation-triangle"></i> Emergency Contact</h3>
                            <p>For urgent religious or community matters outside office hours:</p>
                            <p class="emergency-number">+234 123 456 7899</p>
                        </div>
                    </div>
                </div>

                <div class="village-contacts">
                    <h2>Village Contact Points</h2>
                    <div class="village-contact-grid">
                        <div class="village-contact-card">
                            <h3>Okpekpe Village</h3>
                            <div class="village-contact-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <strong>Contact Person:</strong>
                                    <p>Alhaji Ibrahim Musa</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Phone:</strong>
                                    <p>+234 801 234 5678</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Location:</strong>
                                    <p>Central Mosque, Okpekpe</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="village-contact-card">
                            <h3>Uluoke Village</h3>
                            <div class="village-contact-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <strong>Contact Person:</strong>
                                    <p>Alhaji Suleiman Ahmed</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Phone:</strong>
                                    <p>+234 802 345 6789</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Location:</strong>
                                    <p>Jumu'at Mosque, Uluoke</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="village-contact-card">
                            <h3>Anegbette Village</h3>
                            <div class="village-contact-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <strong>Contact Person:</strong>
                                    <p>Alhaji Abdulrahman Bello</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Phone:</strong>
                                    <p>+234 803 456 7890</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Location:</strong>
                                    <p>Central Mosque, Anegbette</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="village-contact-card">
                            <h3>Udochi Village</h3>
                            <div class="village-contact-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <strong>Contact Person:</strong>
                                    <p>Alhaji Yusuf Mohammed</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Phone:</strong>
                                    <p>+234 804 567 8901</p>
                                </div>
                            </div>
                            <div class="village-contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Location:</strong>
                                    <p>Main Mosque, Udochi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="faq-section">
                    <h2>Frequently Asked Questions</h2>
                    <div class="faq-grid">
                        <div class="faq-item">
                            <h4>How do I register as an Imam?</h4>
                            <p>Visit our office during working hours with your credentials and two passport photographs. You can also start the process online through our Admin portal.</p>
                        </div>
                        
                        <div class="faq-item">
                            <h4>What documents are needed for child registration?</h4>
                            <p>You need the child's birth certificate, parents' identification, and proof of residence. For Quranic school registration, additional school documents are required.</p>
                        </div>
                        
                        <div class="faq-item">
                            <h4>How long does marriage registration take?</h4>
                            <p>The process typically takes 3-5 working days, provided all required documents are submitted. Urgent requests can be processed in 24 hours for an additional fee.</p>
                        </div>
                        
                        <div class="faq-item">
                            <h4>Can I register from another village?</h4>
                            <p>Yes, SICIU serves all four villages. You can register through your village's contact person or directly at our headquarters.</p>
                        </div>
                        
                        <div class="faq-item">
                            <h4>Are there fees for registration?</h4>
                            <p>Basic registration for community members is free. However, certain services like marriage certificates and official documents may have nominal fees.</p>
                        </div>
                        
                        <div class="faq-item">
                            <h4>How do I report an issue or complaint?</h4>
                            <p>You can use our contact form, call our office, or visit in person. All complaints are treated confidentially and addressed within 48 hours.</p>
                        </div>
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

        // Contact form submission
        document.getElementById('contact-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Simple form validation
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const message = document.getElementById('message').value;
            
            if (name && email && message) {
                // In a real app, you would send this to a server
                alert('Thank you for your message! We will contact you soon.');
                this.reset();
            } else {
                alert('Please fill in all required fields.');
            }
        });

        // Form field validation
        const formFields = document.querySelectorAll('#contact-form input, #contact-form select, #contact-form textarea');
        formFields.forEach(field => {
            field.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#e74c3c';
                } else {
                    this.style.borderColor = '#ddd';
                }
            });
        });
    </script>
<?php  include('includes/footer.php'); ?>