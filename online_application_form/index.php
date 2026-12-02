<?php
// Online Application Form - main page
$submitted = false;
$errors = [];
$data = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'course' => '',
    'notes' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? '');
    }

    if ($data['full_name'] === '') $errors[] = 'Please enter your full name.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $data['phone'])) $errors[] = 'Please enter a valid phone number.';
    $allowedCourses = ['Computer Science', 'Information Science', 'Electronics', 'Mechanical', 'Civil', 'Business Administration', 'Other'];
    if (!in_array($data['course'], $allowedCourses, true)) $errors[] = 'Please select a course.';

    if (!$errors) $submitted = true;
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Application Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrap">
        <section class="form-card">
            <header class="page-header">
                <div class="header-icon">✦</div>
                <p class="eyebrow">ADMISSIONS &amp; ENROLLMENT</p>
                <h1>Online Application Form</h1>
                <p class="subtitle">Fill in your details to submit your application.</p>
            </header>

            <?php if ($submitted): ?>
                <div class="success-message" role="status">
                    <span class="success-icon">✓</span>
                    <div>
                        <strong>Application Submitted Successfully!</strong>
                        <p>Thank you. Your application details are shown below.</p>
                    </div>
                </div>

                <section class="submitted-details">
                    <div class="details-heading">
                        <div>
                            <span class="section-kicker">APPLICATION RECEIVED</span>
                            <h2>Your Submitted Details</h2>
                        </div>
                        <span class="status-pill">Submitted</span>
                    </div>
                    <div class="detail-row"><span>Name</span><strong><?= e($data['full_name']) ?></strong></div>
                    <div class="detail-row"><span>Email</span><strong><?= e($data['email']) ?></strong></div>
                    <div class="detail-row"><span>Phone</span><strong><?= e($data['phone']) ?></strong></div>
                    <div class="detail-row"><span>Course</span><strong><?= e($data['course']) ?></strong></div>
                    <div class="detail-row notes-row"><span>Notes</span><strong><?= $data['notes'] !== '' ? nl2br(e($data['notes'])) : '—' ?></strong></div>
                    <a class="secondary-button" href="index.php">Submit another application</a>
                </section>
            <?php else: ?>
                <?php if ($errors): ?>
                    <div class="error-message" role="alert">
                        <strong>Please correct the following:</strong>
                        <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form id="applicationForm" action="index.php" method="POST" novalidate>
                    <div class="field">
                        <label for="full_name">Full Name <span>*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" value="<?= e($data['full_name']) ?>" required>
                        <small class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="email">Email Address <span>*</span></label>
                        <input type="email" id="email" name="email" placeholder="example@email.com" value="<?= e($data['email']) ?>" required>
                        <small class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="phone">Phone Number <span>*</span></label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="<?= e($data['phone']) ?>" required>
                        <small class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="course">Select Course <span>*</span></label>
                        <select id="course" name="course" required>
                            <option value="">Choose Course</option>
                            <?php foreach (['Computer Science','Information Science','Electronics','Mechanical','Civil','Business Administration','Other'] as $course): ?>
                                <option value="<?= e($course) ?>" <?= $data['course'] === $course ? 'selected' : '' ?>><?= e($course) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="field-error"></small>
                    </div>

                    <div class="field">
                        <label for="notes">Additional Notes <small>(Optional)</small></label>
                        <textarea id="notes" name="notes" rows="4" placeholder="Write any additional information here..."><?= e($data['notes']) ?></textarea>
                    </div>

                    <button class="submit-button" type="submit">Submit Application <span>→</span></button>
                    <p class="form-footnote"><span>*</span> Required fields</p>
                </form>
            <?php endif; ?>
        </section>
        <footer>© <?= date('Y') ?> Online Application Portal <span>•</span> All information is kept private.</footer>
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
