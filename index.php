<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
$errors = [];
$data = ['fullname'=>'', 'email'=>'', 'phone'=>'', 'dob'=>'', 'gender'=>'', 'course'=>'', 'address'=>''];
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($submitted) {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }
    if ($data['fullname'] === '') $errors[] = 'Full name is required.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9+() -]{10,20}$/', $data['phone'])) $errors[] = 'Enter a valid phone number.';
    if ($data['dob'] === '') $errors[] = 'Date of birth is required.';
    if (!in_array($data['gender'], ['Male','Female','Other'], true)) $errors[] = 'Select a valid gender.';
    if (!in_array($data['course'], ['Computer Science','Information Science','Electronics','Mechanical','Civil','Other'], true)) $errors[] = 'Select a valid course.';
    if ($data['address'] === '') $errors[] = 'Address is required.';
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Registration</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><div class="topbar"><span class="logo">Campus<span>Form</span></span><span>Student Registration Portal</span></div></header>
<main class="layout">
<section class="intro"><p class="eyebrow">ONLINE APPLICATION</p><h1>Student<br>Registration</h1><p>Enter your details in the form. After successful submission, your information will be displayed below.</p><div class="step">01 <span>Fill in your details</span></div><div class="step">02 <span>Submit the application</span></div><div class="step">03 <span>Review your details</span></div></section>
<section class="form-card">
<?php if ($submitted && !$errors): ?>
  <div class="success"><div class="check">✓</div><h2>Registration Successful!</h2><p>Your submitted information is shown below.</p></div>
  <h3 class="section-heading">Applicant Details</h3><div class="result-grid">
  <div><small>FULL NAME</small><p><?= e($data['fullname']) ?></p></div><div><small>EMAIL</small><p><?= e($data['email']) ?></p></div>
  <div><small>PHONE</small><p><?= e($data['phone']) ?></p></div><div><small>DATE OF BIRTH</small><p><?= e($data['dob']) ?></p></div>
  <div><small>GENDER</small><p><?= e($data['gender']) ?></p></div><div><small>COURSE</small><p><?= e($data['course']) ?></p></div>
  <div class="full"><small>ADDRESS</small><p><?= nl2br(e($data['address'])) ?></p></div></div>
  <a class="button" href="index.php">Submit another response</a>
<?php else: ?>
  <h2>Application Form</h2><p class="muted">Fields marked * are mandatory.</p>
  <?php if ($errors): ?><div class="errors"><strong>Please correct the following:</strong><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form id="registrationForm" method="post" action="index.php" novalidate>
    <div class="field"><label for="fullname">Full Name *</label><input id="fullname" name="fullname" value="<?= e($data['fullname']) ?>" placeholder="Enter your full name" required></div>
    <div class="two"><div class="field"><label for="email">Email Address *</label><input type="email" id="email" name="email" value="<?= e($data['email']) ?>" placeholder="name@example.com" required></div>
    <div class="field"><label for="phone">Phone Number *</label><input id="phone" name="phone" value="<?= e($data['phone']) ?>" placeholder="+91 9876543210" required></div></div>
    <div class="two"><div class="field"><label for="dob">Date of Birth *</label><input type="date" id="dob" name="dob" value="<?= e($data['dob']) ?>" required></div>
    <div class="field"><label for="gender">Gender *</label><select id="gender" name="gender" required><option value="">Select gender</option><?php foreach (['Male','Female','Other'] as $g): ?><option <?= $data['gender']===$g?'selected':'' ?>><?= e($g) ?></option><?php endforeach; ?></select></div></div>
    <div class="field"><label for="course">Course / Department *</label><select id="course" name="course" required><option value="">Select course</option><?php foreach (['Computer Science','Information Science','Electronics','Mechanical','Civil','Other'] as $c): ?><option <?= $data['course']===$c?'selected':'' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="address">Address *</label><textarea id="address" name="address" rows="3" placeholder="Enter your address" required><?= e($data['address']) ?></textarea></div>
    <button class="button submit" type="submit">Submit Application →</button>
  </form>
<?php endif; ?>
</section></main><footer>Student Registration Portal · HTML · CSS · JavaScript · jQuery · PHP</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="js/script.js"></script></body></html>