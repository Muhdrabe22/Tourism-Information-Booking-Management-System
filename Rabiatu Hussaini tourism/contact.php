<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
$pageTitle = 'Contact Us - Katsina Tourism';
include 'includes/header.php';

$pdo = getDB();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?,?,?,?)");
        $stmt->execute([$name, $email, $subject, $message]);
        flashMessage('success', 'Message sent! We will get back to you within 24 hours.');
        header('Location: contact.php'); exit();
    } else {
        flashMessage('error', 'Please fill all required fields');
    }
}
?>

<div class="page-header">
    <h1>Contact Us</h1>
    <p>Get in touch with the Katsina Tourism team</p>
    <div class="breadcrumb">
        <a href="index.php">Home</a><span>/</span><span>Contact</span>
    </div>
</div>

<section class="section">
    <div style="display:grid;grid-template-columns:1fr 1.5fr;gap:40px;align-items:start;">
        <!-- INFO -->
        <div>
            <h3 style="font-family:'Playfair Display',serif;font-size:1.6rem;margin-bottom:20px;">Reach Out to Us</h3>
            <p style="color:var(--text-light);margin-bottom:32px;line-height:1.8;">Whether you're planning a trip, need tour information, or want to partner with us, our team is here to help.</p>

            <?php
            $contacts = [
                ['fas fa-map-marker-alt', 'Office Address', 'Ministry of Tourism, Culture & Hospitality, Government House, Katsina City, Katsina State', 'var(--primary)'],
                ['fas fa-phone', 'Phone Numbers', '+234 064 123 4567 | +234 064 234 5678', 'var(--gold)'],
                ['fas fa-envelope', 'Email Addresses', 'info@katsinatourism.gov.ng | booking@katsinatourism.gov.ng', '#28a745'],
                ['fas fa-clock', 'Working Hours', 'Monday - Friday: 8:00 AM - 5:00 PM | Saturday: 9:00 AM - 2:00 PM', '#1A3A5C'],
            ];
            foreach ($contacts as $c): ?>
            <div style="display:flex;gap:16px;margin-bottom:24px;padding:18px;background:white;border-radius:14px;box-shadow:var(--shadow);">
                <div style="width:44px;height:44px;background:<?= $c[3] ?>22;border-radius:10px;display:flex;align-items:center;justify-content:center;color:<?= $c[3] ?>;font-size:1.1rem;flex-shrink:0;">
                    <i class="<?= $c[0] ?>"></i>
                </div>
                <div>
                    <div style="font-weight:600;margin-bottom:4px;font-size:0.95rem;"><?= $c[1] ?></div>
                    <div style="color:var(--text-light);font-size:0.88rem;line-height:1.6;"><?= $c[2] ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Map placeholder -->
            <div style="background:linear-gradient(135deg,var(--primary-dark),var(--primary));border-radius:16px;height:200px;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;margin-top:16px;">
                <div style="font-size:3.5rem;">🗺️</div>
                <p style="color:white;font-weight:600;">Katsina City, Nigeria</p>
                <p style="color:rgba(255,255,255,0.7);font-size:0.85rem;">12.9908° N, 7.6018° E</p>
            </div>
        </div>

        <!-- FORM -->
        <div style="background:white;border-radius:20px;padding:36px;box-shadow:var(--shadow);">
            <h3 style="font-family:'Playfair Display',serif;font-size:1.4rem;margin-bottom:24px;color:var(--primary);">
                <i class="fas fa-paper-plane"></i> Send Us a Message
            </h3>
            <form method="POST">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="Your name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <select name="subject" class="form-control">
                        <option>General Inquiry</option>
                        <option>Booking Assistance</option>
                        <option>Tour Package Information</option>
                        <option>Hotel Recommendations</option>
                        <option>Complaint / Feedback</option>
                        <option>Partnership Inquiry</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Message *</label>
                    <textarea name="message" class="form-control" rows="6" placeholder="Tell us how we can help you..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:1rem;">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>

    <!-- FAQ -->
    <div style="margin-top:70px;">
        <div class="section-header">
            <span class="section-label">FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <?php
            $faqs = [
                ['What is the best time to visit Katsina?', 'November to March is ideal with cooler temperatures. Major festivals like Durbar happen during Sallah (Eid celebrations).'],
                ['How do I get to Katsina?', 'Fly to Katsina Airport or Kano Airport, then take road transport. Katsina is also accessible by road from Abuja, Lagos and Kano.'],
                ['Are guided tours available?', 'Yes! We offer professional guided tours in English, Hausa, and French for all major attractions.'],
                ['What currency is used?', 'Nigerian Naira (₦/NGN) is used. Major hotels accept credit cards; carry cash for markets and smaller sites.'],
                ['Is Katsina safe for tourists?', 'Yes, Katsina City and popular tourist areas are safe. Our team monitors security and provides updates.'],
                ['Can I book tours on arrival?', 'Yes, but advance booking is recommended especially during peak season and festivals to secure availability.'],
            ];
            foreach ($faqs as $faq): ?>
            <div style="background:white;border-radius:14px;padding:22px;box-shadow:var(--shadow);">
                <h5 style="font-family:'Playfair Display',serif;margin-bottom:10px;font-size:1rem;color:var(--primary);">
                    <i class="fas fa-question-circle" style="color:var(--gold);margin-right:8px;"></i><?= $faq[0] ?>
                </h5>
                <p style="color:var(--text-light);font-size:0.88rem;line-height:1.7;"><?= $faq[1] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
