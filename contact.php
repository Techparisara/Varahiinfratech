<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Contact Us';
$pageDescription = 'Get in touch with Varahi Infratech for a free consultation. Call us at +91 9741355129 or visit our office in Malleshpalya, Bangalore.';
$settings = getSettings();

$debug_mode = true;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $debug_msg = 'POST detected. submit_enquiry: ' . (isset($_POST['submit_enquiry']) ? 'YES' : 'NO');
    if (isset($_POST['submit_enquiry'])) {
        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $service = trim($_POST['service'] ?? '');
        $project_location = trim($_POST['project_location'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (empty($name)) $errors[] = 'Name is required';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
        if (empty($phone)) $errors[] = 'Phone number is required';
        if (empty($message)) $errors[] = 'Message is required';

        if (empty($errors)) {
            try {
                $stmt = Database::prepare("INSERT INTO enquiries (name, email, phone, service, project_location, message, status) VALUES (:name, :email, :phone, :service, :project_location, :message, 'new')");
                $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':service' => $service,
                    ':project_location' => $project_location,
                    ':message' => $message,
                ]);
                $debug_msg = 'INSERT successful';
            } catch (Exception $e) {
                $debug_msg = 'INSERT failed: ' . $e->getMessage();
                $errors[] = 'Database error occurred.';
            }

        $enquiry = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'service' => $service,
            'project_location' => $project_location,
            'message' => $message,
        ];

        if (file_exists(__DIR__ . '/vendor/autoload.php')) {
            try {
                require_once __DIR__ . '/config/mail.php';
                Mailer::sendEnquiryNotification($enquiry);
                Mailer::sendCustomerConfirmation($enquiry);
            } catch (Exception $e) {
                error_log('Mail error: ' . $e->getMessage());
            }
        }

        $success = 'Thank you for your enquiry! We will get back to you within 24 hours.';
    }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<section class="page-header">
    <img src="<?= BASE_URL ?>/assets/images/contact-bg.jpg" alt="Contact Us" class="page-header-bg" loading="lazy">
    <div class="page-header-overlay"></div>
    <div class="container">
        <div class="page-header-content">
            <h1>Contact Us</h1>
            <div class="breadcrumb-custom">
                <a href="<?= BASE_URL ?>">Home</a>
                <span class="separator">/</span>
                <span>Contact</span>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div data-aos="fade-right">
                    <span class="section-subtitle">Get in Touch</span>
                    <h2 class="section-title" style="font-size:1.8rem;">Let's Discuss Your Project</h2>
                    <p style="color:var(--gray-500);margin-bottom:30px;">Contact us for a free consultation and quote. Our team will respond within 24 hours.</p>

                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h6>Phone</h6>
                            <p><a href="tel:+919741355129" style="color:var(--gray-500);">+91 9741355129</a><br><a href="tel:+918660297326" style="color:var(--gray-500);">+91 8660297326</a></p>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h6>Email</h6>
                            <p><a href="mailto:info@varahiinfratech.com" style="color:var(--gray-500);">info@varahiinfratech.com</a></p>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="fas fa-location-dot"></i></div>
                        <div>
                            <h6>Address</h6>
                            <p>Malleshpalya, Bangalore - 560075</p>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-info-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <h6>Business Hours</h6>
                            <p><?= $settings['working_hours'] ?? 'Monday - Saturday: 9:00 AM - 6:30 PM' ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-wrapper" data-aos="fade-left">
                    <?php if (isset($debug_msg) && $debug_mode): ?>
                        <div style="background:#fff3cd;padding:12px;border-radius:8px;margin-bottom:16px;font-size:0.85rem;border:1px solid #ffc107;">Debug: <?= $debug_msg ?></div>
                    <?php endif; ?>
                    <?php if (isset($success)): ?>
                        <div class="text-center py-4">
                            <div style="width:80px;height:80px;background:rgba(40,167,69,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;color:#28a745;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4 style="color:var(--secondary);">Thank You!</h4>
                            <p style="color:var(--gray-500);max-width:400px;margin:0 auto 20px;"><?= $success ?></p>
                            <a href="<?= BASE_URL ?>/contact.php" class="btn btn-gold btn-gold-sm">Send Another Enquiry</a>
                        </div>
                    <?php else: ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert-custom error"><i class="fas fa-exclamation-circle"></i> <?= implode('<br>', array_map('escape', $errors)) ?></div>
                    <?php endif; ?>
                    <form id="contactForm" method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control-custom" name="name" placeholder="Your Name *" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control-custom" name="email" placeholder="Your Email *" required>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" class="form-control-custom" name="phone" placeholder="Your Phone *" required>
                            </div>
                            <div class="col-md-6">
                                <select class="form-control-custom" name="service">
                                    <option value="">Select Service Required</option>
                                    <option value="Construction & Turnkey">Construction & Turnkey</option>
                                    <option value="Interior Works">Interior Works</option>
                                    <option value="Electrical Works">Electrical Works</option>
                                    <option value="Plumbing Works">Plumbing Works</option>
                                    <option value="MS & SS Fabrication">MS & SS Fabrication</option>
                                    <option value="Building Material Supply">Building Material Supply</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <input type="text" class="form-control-custom" name="project_location" placeholder="Project Location">
                            </div>
                            <div class="col-md-12">
                                <textarea class="form-control-custom" name="message" placeholder="Your Message *" required></textarea>
                            </div>
                            <div class="col-md-12">
                                <input type="hidden" name="submit_enquiry" value="1">
                                <button type="submit" class="btn btn-gold">
                                    Send Enquiry <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="mt-5" data-aos="fade-up">
            <div class="map-container">
                <iframe src="<?= $settings['google_map'] ?>" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
