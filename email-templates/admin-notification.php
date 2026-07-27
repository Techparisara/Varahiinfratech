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
        .body h2 { color: #1a1a2e; font-size: 1.2rem; margin: 0 0 20px; }
        .detail { display: flex; padding: 12px 0; border-bottom: 1px solid #e8e8ee; }
        .detail:last-child { border-bottom: none; }
        .detail-label { width: 120px; font-weight: 600; color: #6b6b7d; font-size: 0.85rem; }
        .detail-value { flex: 1; color: #1a1a2e; font-size: 0.9rem; }
        .message-box { background: #f8f9fa; padding: 16px; border-radius: 8px; margin-top: 16px; font-size: 0.9rem; color: #4a4a5a; line-height: 1.6; }
        .footer { text-align: center; padding: 20px; background: #f8f9fa; font-size: 0.8rem; color: #9a9aab; }
        .btn { display: inline-block; padding: 12px 28px; background: #c8a45c; color: #fff; text-decoration: none; border-radius: 8px; font-weight: 600; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Enquiry Received</h1>
            <p>Varahi Infratech</p>
        </div>
        <div class="body">
            <h2>Enquiry Details</h2>
            <div class="detail"><span class="detail-label">Name</span><span class="detail-value"><?= escape($enquiry['name']) ?></span></div>
            <div class="detail"><span class="detail-label">Email</span><span class="detail-value"><?= escape($enquiry['email']) ?></span></div>
            <div class="detail"><span class="detail-label">Phone</span><span class="detail-value"><?= escape($enquiry['phone']) ?></span></div>
            <div class="detail"><span class="detail-label">Service</span><span class="detail-value"><?= escape($enquiry['service'] ?? 'Not specified') ?></span></div>
            <div class="detail"><span class="detail-label">Location</span><span class="detail-value"><?= escape($enquiry['project_location'] ?? 'Not specified') ?></span></div>
            <div class="message-box"><?= nl2br(escape($enquiry['message'])) ?></div>
            <div style="text-align:center;">
                <a href="<?= BASE_URL ?>/admin/" class="btn">View in Dashboard</a>
            </div>
        </div>
        <div class="footer">
            <p>This email was sent from Varahi Infratech website contact form.</p>
            <p>&copy; <?= date('Y') ?> Varahi Infratech. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
