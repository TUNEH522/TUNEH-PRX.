<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/config.php';

$errors = [];
$success = false;

$plans = [
    'Residential' => 8.00,
    'Datacenter' => 4.00,
    'Mobile' => 15.00
];

$locations = ['United States', 'United Kingdom', 'Germany', 'Netherlands', 'Canada', 'Kenya', 'Any available location'];

$form = [
    'full_name' => '',
    'email' => '',
    'proxy_type' => 'Residential',
    'location' => 'United States',
    'quantity' => '1',
    'duration' => '30',
    'purpose' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $value) {
        $form[$key] = trim((string)($_POST[$key] ?? $value));
    }

    if ($form['full_name'] === '') $errors[] = 'Please enter your full name.';
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (!array_key_exists($form['proxy_type'], $plans)) $errors[] = 'Please select a valid proxy type.';
    if (!in_array($form['location'], $locations, true)) $errors[] = 'Please select a valid location.';
    if (!filter_var($form['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 500]])) $errors[] = 'Quantity must be between 1 and 500.';
    if (!in_array($form['duration'], ['7', '30', '90'], true)) $errors[] = 'Please select a valid duration.';
    if ($form['purpose'] === '') $errors[] = 'Please explain what you need the proxies for.';

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO proxy_orders (full_name, email, proxy_type, location, quantity, duration, purpose)
                 VALUES (:full_name, :email, :proxy_type, :location, :quantity, :duration, :purpose)'
            );
            $stmt->execute([
                ':full_name' => $form['full_name'],
                ':email' => $form['email'],
                ':proxy_type' => $form['proxy_type'],
                ':location' => $form['location'],
                ':quantity' => (int)$form['quantity'],
                ':duration' => (int)$form['duration'],
                ':purpose' => $form['purpose']
            ]);
            $success = true;
            $form = [
                'full_name' => '', 'email' => '', 'proxy_type' => 'Residential',
                'location' => 'United States', 'quantity' => '1', 'duration' => '30', 'purpose' => ''
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'The order could not be saved. Check that the database was imported and try again.';
        }
    }
}
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUNEH PRX | Proxy Order Requests</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark">T</span> TUNEH <b>PRX</b></a>
    <nav><a href="#plans">Plans</a><a href="#order">Place an order</a><a href="#about">About</a></nav>
</header>

<main>
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">SIMPLE PROXY ORDERING</p>
            <h1>Your proxy request.<br><span>Your way.</span></h1>
            <p class="hero-text">Choose a proxy type, pick a location, and send an order request. This is a student project prototype.</p>
            <a class="button button-light" href="#order">Get started</a>
        </div>
        <div class="hero-card">
            <div class="signal">● ONLINE DEMO</div>
            <div class="big-symbol">PRX</div>
            <p>Choose. Request. Track.</p>
            <small>Easy ordering, without the complicated stuff.</small>
        </div>
    </section>

    <section class="section" id="plans">
        <div class="section-heading">
            <p class="eyebrow red">OUR OPTIONS</p>
            <h2>Pick a proxy type</h2>
            <p>Sample prices for the project demonstration.</p>
        </div>
        <div class="plan-grid">
            <article class="plan"><div class="plan-icon">R</div><h3>Residential</h3><p>For tasks that need residential IP addresses.</p><strong>$8.00</strong><small>per proxy / sample price</small></article>
            <article class="plan featured"><div class="plan-icon">D</div><h3>Datacenter</h3><p>A simple option for general data tasks.</p><strong>$4.00</strong><small>per proxy / sample price</small></article>
            <article class="plan"><div class="plan-icon">M</div><h3>Mobile</h3><p>For tasks that require mobile IP addresses.</p><strong>$15.00</strong><small>per proxy / sample price</small></article>
        </div>
    </section>

    <section class="order-section" id="order">
        <div class="order-intro">
            <p class="eyebrow red">LET'S GET STARTED</p>
            <h2>Place an order request</h2>
            <p>Fill in the form. Your request will be saved in the project database for the administrator to review.</p>
            <div class="note"><b>Student demo:</b> This version does not take payments or deliver working proxy connections. Prices are examples.</div>
        </div>
        <form class="order-form" method="POST" action="index.php" id="orderForm">
            <?php if ($success): ?>
                <div class="alert success">Your request was saved successfully. Thank you!</div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="alert error"><b>Please check these details:</b><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <div class="form-row">
                <label>Full name<input type="text" name="full_name" value="<?= e($form['full_name']) ?>" required></label>
                <label>Email address<input type="email" name="email" value="<?= e($form['email']) ?>" required></label>
            </div>
            <div class="form-row">
                <label>Proxy type<select name="proxy_type" required><?php foreach ($plans as $name => $price): ?><option value="<?= e($name) ?>" <?= $form['proxy_type'] === $name ? 'selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?></select></label>
                <label>Preferred location<select name="location" required><?php foreach ($locations as $location): ?><option value="<?= e($location) ?>" <?= $form['location'] === $location ? 'selected' : '' ?>><?= e($location) ?></option><?php endforeach; ?></select></label>
            </div>
            <div class="form-row">
                <label>Quantity<input type="number" name="quantity" min="1" max="500" value="<?= e($form['quantity']) ?>" required></label>
                <label>Duration<select name="duration" required><option value="7" <?= $form['duration'] === '7' ? 'selected' : '' ?>>7 days</option><option value="30" <?= $form['duration'] === '30' ? 'selected' : '' ?>>30 days</option><option value="90" <?= $form['duration'] === '90' ? 'selected' : '' ?>>90 days</option></select></label>
            </div>
            <label>What will you use the proxies for?<textarea name="purpose" rows="4" required><?= e($form['purpose']) ?></textarea></label>
            <button class="button button-red" type="submit">Send order request</button>
            <p class="form-foot">Submitting this form sends a request only. No payment is collected.</p>
        </form>
    </section>

    <section class="about" id="about">
        <p class="eyebrow red">ABOUT THIS PROJECT</p>
        <h2>Small project. Big learning.</h2>
        <p>TUNEH PRX is a student-built web application prototype. It demonstrates a simple ordering form, PHP processing, and saving records in a MySQL/MariaDB database.</p>
    </section>
</main>
<footer><span>© <?= date('Y') ?> TUNEH PRX</span><span>Student web development project</span></footer>
<script src="script.js"></script>
</body>
</html>
