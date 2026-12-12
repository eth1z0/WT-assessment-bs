
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
    $usn = htmlspecialchars($_POST['usn'] ?? '', ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8');
    $gender = htmlspecialchars($_POST['gender'] ?? '', ENT_QUOTES, 'UTF-8');
    $topic = htmlspecialchars($_POST['topic'] ?? '', ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8');

} else {
    header("Location: index.html");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="background-glow glow-one"></div>
    <div class="background-glow glow-two"></div>

    <main class="page-wrapper">

        <header class="topbar">

            <div class="brand">
                <div class="brand-icon">R</div>
                <span>REGISTRY<span class="brand-dot">.</span></span>
            </div>

            <div class="top-label">STUDENT PORTAL</div>

        </header>

        <section class="success-card">

            <div class="success-icon">✓</div>

            <h1>Registration Complete!</h1>

            <p class="success-description">
                Your information has been successfully submitted.
                Here is a summary of your registration.
            </p>

            <div class="result-list">

                <div class="result-item">
                    <strong>Full Name</strong>
                    <span><?php echo $name; ?></span>
                </div>

                <div class="result-item">
                    <strong>USN</strong>
                    <span><?php echo $usn; ?></span>
                </div>

                <div class="result-item">
                    <strong>Email</strong>
                    <span><?php echo $email; ?></span>
                </div>

                <div class="result-item">
                    <strong>Phone</strong>
                    <span><?php echo $phone; ?></span>
                </div>

                <div class="result-item">
                    <strong>Gender</strong>
                    <span><?php echo $gender; ?></span>
                </div>

                <div class="result-item">
                    <strong>Topic</strong>
                    <span><?php echo $topic; ?></span>
                </div>

                <div class="result-item">
                    <strong>Message</strong>
                    <span><?php echo nl2br($message); ?></span>
                </div>

            </div>

            <a href="index.html" class="back-btn">
                ← Back to Registration
            </a>

        </section>

        <footer class="page-footer">
            <span>© 2026 REGISTRY PORTAL</span>
            <span>BUILT WITH PURPOSE ✦</span>
        </footer>

    </main>

</body>
</html>
