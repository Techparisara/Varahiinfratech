<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Inter', Arial, sans-serif; margin: 0; padding: 0; background: #f4f4f8; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #1a1a2e, #0f0f1a); padding: 30px; text-align: center; }
        .header h1 { color: #c8a45c; margin: 0; font-size: 1.5rem; }
        .header p { color: rgba(255,255,255,0.6); margin: 8px 0 0; font-size: 0.9rem; }
        .body { padding: 30px; }
        .body h2 { color: #1a1a2e; font-size: 1.2rem; margin: 0 0 16px; }
        .body p { color: #4a4a5a; font-size: 0.9rem; line-height: 1.7; margin: 0 0 16px; }
        .details { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .details h3 { color: #1a1a2e; font-size: 1rem; margin: 0 0 12px; }
        .details p { margin: 0 0 6px; font-size: 0.85rem; color: #6b6b7d; }
        .footer { text-align: center; padding: 20px; background: #f8f9fa; font-size: 0.8rem; color: #9a9aab; }
        .social { text-align: center; padding: 20px 0; }
        .social a { display: inline-block; margin: 0 8px; color: #c8a45c; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Thank You for Your Enquiry!</h1>
            <p>Varahi Infratech</p>
        </div>
        <div class="body">
            <h2>Dear <?= escape($enquiry['name']) ?>,</h2>
            <p>Thank you for reaching out to Varahi Infratech. We have received your enquiry and our team will get back to you within 24 hours.</p>

            <div class="details">
                <h3>Your Enquiry Summary</h3>
                <p><strong>Name:</strong> <?= escape($enquiry['name']) ?></p>
                <p><strong>Email:</strong> <?= escape($enquiry['email']) ?></p>
                <p><strong>Phone:</strong> <?= escape($enquiry['phone']) ?></p>
                <?php if (!empty($enquiry['service'])): ?>
                <p><strong>Service:</strong> <?= escape($enquiry['service']) ?></p>
                <?php endif; ?>
                <?php if (!empty($enquiry['project_location'])): ?>
                <p><strong>Project Location:</strong> <?= escape($enquiry['project_location']) ?></p>
                <?php endif; ?>
            </div>

            <p>In the meantime, feel free to browse our portfolio of completed projects on our website.</p>

            <div style="text-align:center;">
                <a href="<?= BASE_URL ?>" style="display:inline-block;padding:12px 28px;background:#c8a45c;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;">Visit Our Website</a>
            </div>

            <div class="social">
                <p style="font-size:0.85rem;color:#9a9aab;margin-bottom:10px;">Follow us on social media</p>
                <a href="<?= BASE_URL ?>">Facebook</a> |
                <a href="<?= BASE_URL ?>">Instagram</a> |
                <a href="<?= BASE_URL ?>">LinkedIn</a>
            </div>
        </div>
        <div class="footer">
            <p>Varahi Infratech | Malleshpalya, Bangalore - 560075</p>
            <p>Phone: +91 9741355129 | Email: info@varahiinfratech.com</p>
            <p>&copy; <?= date('Y') ?> Varahi Infratech. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
