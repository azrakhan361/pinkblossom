<?php include 'frontheader.php'; ?>


    <!-- Page Header -->
    <header class="page-header" style="background-image: url('img/frontend/hero3.png');">
        <div class="header-overlay">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Get in touch with our team.</p>
        </div>
    </header>

    <!-- Contact Section -->
    <section class="section">
        <div class="container" style="display: flex; gap: 40px; flex-wrap: wrap;">
            
            <!-- Contact Information -->
            <div style="flex: 1; min-width: 300px; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <h2 style="font-family: 'Playfair Display', serif; color: #d63384; margin-bottom: 20px;">Get In Touch</h2>
                <p style="color: #666; margin-bottom: 30px; line-height: 1.6;">Whether you have a question about our fragrances, need assistance with an order, or just want to say hello, we're here for you.</p>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 5px; color: #333;"><i class="fas fa-map-marker-alt" style="color: #d63384; width: 25px;"></i> Our Boutique</h4>
                    <p style="color: #777; margin-left: 25px;">123 Perfume Avenue, Style District<br>Karachi, Pakistan</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 5px; color: #333;"><i class="fas fa-phone-alt" style="color: #d63384; width: 25px;"></i> Phone</h4>
                    <p style="color: #777; margin-left: 25px;">+92 300 1234567</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 5px; color: #333;"><i class="fas fa-envelope" style="color: #d63384; width: 25px;"></i> Email</h4>
                    <p style="color: #777; margin-left: 25px;">hello@pinkblossom.com</p>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 5px; color: #333;"><i class="far fa-clock" style="color: #d63384; width: 25px;"></i> Business Hours</h4>
                    <p style="color: #777; margin-left: 25px;">Monday - Saturday: 10:00 AM - 10:00 PM<br>Sunday: Closed</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div style="flex: 2; min-width: 300px; background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <h2 style="font-family: 'Playfair Display', serif; color: #333; margin-bottom: 30px;">Send a Message</h2>
                <form action="#" method="POST">
                    <div style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 200px;">
                            <label style="display: block; margin-bottom: 8px; color: #555;">Your Name</label>
                            <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit;">
                        </div>
                        <div style="flex: 1; min-width: 200px;">
                            <label style="display: block; margin-bottom: 8px; color: #555;">Email Address</label>
                            <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit;">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: #555;">Subject</label>
                        <input type="text" name="subject" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit;">
                    </div>
                    
                    <div style="margin-bottom: 30px;">
                        <label style="display: block; margin-bottom: 8px; color: #555;">Message</label>
                        <textarea name="message" rows="6" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; resize: vertical;"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" onclick="alert('Thank you for contacting us! This is a demo form.'); return false;" style="width: 100%; padding: 15px; font-size: 1.1rem;">Send Message</button>
                </form>
            </div>

        </div>
    </section>

    <?php include 'includes/frontfooter.php'; ?>

