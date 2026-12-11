<?php
declare(strict_types=1);

require __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$topics = [
    'Order Inquiry',
    'Milk Delivery Issue',
    'Product Feedback',
    'Wholesale / Business',
];

$errors = [];
$old = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'topic' => '',
    'message' => '',
];

// Handle the submitted form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim((string) ($_POST['name'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $old['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $old['topic'] = trim((string) ($_POST['topic'] ?? ''));
    $old['message'] = trim((string) ($_POST['message'] ?? ''));

    if ($old['name'] === '') {
        $errors[] = 'Please enter your name.';
    } elseif (mb_strlen($old['name']) > 100) {
        $errors[] = 'Your name is too long (maximum 100 characters).';
    }

    if ($old['email'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } elseif (mb_strlen($old['email']) > 150) {
        $errors[] = 'Your email address is too long (maximum 150 characters).';
    }

    if (mb_strlen($old['phone']) > 30) {
        $errors[] = 'Your phone number is too long (maximum 30 characters).';
    }

    if ($old['topic'] !== '' && !in_array($old['topic'], $topics, true)) {
        $errors[] = 'Please choose a valid topic.';
    }

    if ($old['message'] === '') {
        $errors[] = 'Please write your message.';
    }

    if ($errors === []) {
        $stmt = $conn->prepare(
            'INSERT INTO contact_messages (name, email, phone, topic, message)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'sssss',
            $old['name'],
            $old['email'],
            $old['phone'],
            $old['topic'],
            $old['message']
        );

        if ($stmt->execute()) {
            $stmt->close();
            // Redirect after POST so refreshing the page does not
            // submit the same message twice.
            header('Location: contact.php?sent=1#messages');
            exit;
        }

        $errors[] = 'Sorry, your message could not be saved. Please try again.';
        $stmt->close();
    }
}

$saved = isset($_GET['sent']);

// Latest messages from MySQL, shown beside the form.
$recent = [];
$result = $conn->query(
    "SELECT id, name, email, phone, topic, message,
            DATE_FORMAT(created_at, '%d %b %Y, %h:%i %p') AS created_at
     FROM contact_messages
     ORDER BY id DESC
     LIMIT 5"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent[] = $row;
    }
    $result->free();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="contacts.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <title>Contact Us | DayFresh</title>
</head>
<body>
  <header>
    <div class="header_content">

      <div class="logo-title">
        <a href="index.html"><img src="img/logo.png" id="logo" alt="DayFresh logo"></a>
        <h1 id="cham">Day<span class="yellow-text">Fresh</span></h1>
      </div>

      </div>
      <nav>
        <a href="index.html">HOME</a>
        <a href="products.html" target="_blank">PRODUCTS</a>
        <a href="contact.php">CONTACT </a>
        <a href="About.html">ABOUT US</a>
      <a href="#">BLOG</a>
      </nav>
    </div>
    <i class="fa-solid fa-cart-shopping fa-beat fa-2xl" style="color: #FFD43B;"></i>

  </header>


 <div class="contact-section">
    <div class="contact-yellow-box">

        <h2 class="contact-title">Contact Us</h2>
        <p class="contact-sub">We’re happy to help you with anything!</p>

        <div class="contact-flex">

            <!-- LEFT FORM -->
            <form class="yellow-form" action="contact.php#messages" method="post" novalidate>
                <?php if ($errors !== []): ?>
                    <div class="form-alert form-alert-error" role="alert">
                        <strong>Please fix the following:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <input type="text" name="name" placeholder="Your Name"
                       maxlength="100" required
                       value="<?= e($old['name']) ?>">
                <input type="email" name="email" placeholder="Email Address"
                       maxlength="150" required
                       value="<?= e($old['email']) ?>">
                <input type="text" name="phone" placeholder="Phone Number"
                       maxlength="30"
                       value="<?= e($old['phone']) ?>">

                <select name="topic">
                    <option value="">Choose a Topic</option>
                    <?php foreach ($topics as $topic): ?>
                        <option value="<?= e($topic) ?>"<?= $old['topic'] === $topic ? ' selected' : '' ?>>
                            <?= e($topic) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <textarea name="message" placeholder="Your Message" rows="4" required><?= e($old['message']) ?></textarea>

                <button type="submit" class="yellow-btn">Send Message</button>
            </form>

            <!-- RIGHT INFO -->
            <div class="yellow-info">
                <h3>Get in Touch</h3>

                <p>📍 <strong>DayFresh Dairy Farm</strong><br>
                Super Highway, Karachi</p>

                <p>☎️ +92 300 1234567</p>

                <p>✉️ support@dayfresh.pk</p>

                <p>🕒 Mon–Sat | 8am – 8pm</p>

                <div class="saved-panel" id="messages">
                    <h4>Recent Messages <span class="saved-source">from MySQL</span></h4>

                    <?php if ($saved): ?>
                        <p class="saved-note" role="status">
                            ✅ Thank you! Your message was saved to the database.
                        </p>
                    <?php endif; ?>

                    <?php if ($recent === []): ?>
                        <p class="saved-empty">No messages yet. Be the first to write to us!</p>
                    <?php else: ?>
                        <ul class="saved-list">
                            <?php foreach ($recent as $index => $row): ?>
                                <li class="saved-item<?= ($saved && $index === 0) ? ' saved-item-new' : '' ?>">
                                    <div class="saved-head">
                                        <strong><?= e($row['name']) ?></strong>
                                        <span class="saved-time"><?= e($row['created_at']) ?></span>
                                    </div>

                                    <?php if ($row['topic'] !== ''): ?>
                                        <span class="saved-topic"><?= e($row['topic']) ?></span>
                                    <?php endif; ?>

                                    <p class="saved-message"><?= nl2br(e($row['message'])) ?></p>

                                    <div class="saved-contact">
                                        <span>✉️ <?= e($row['email']) ?></span>
                                        <?php if ($row['phone'] !== ''): ?>
                                            <span>☎️ <?= e($row['phone']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="saved-footnote">Showing the 5 most recent messages stored in the <code>contact_messages</code> table.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </div>
</div>


<script src="contact.js"></script>

</body>
</html>
