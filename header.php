<?php
$request_host = strtolower(preg_replace('/:\\d+$/', '', $_SERVER['HTTP_HOST'] ?? 'localhost'));
$is_local_host = in_array($request_host, ['localhost', '127.0.0.1'], true);
$is_blog_host = preg_match('/^blogs?\\./', $request_host) === 1;

if ($is_local_host) {
    $blogs_url = 'blogs_srinivasa_multispeciality_dental_hospital.php';
} elseif ($is_blog_host) {
    $blogs_url = '/';
} else {
    $request_scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
        ? 'https'
        : 'http';
    $blog_domain = preg_replace('/^www\\./', '', $request_host);
    $blogs_url = $request_scheme . '://blog.' . $blog_domain . '/';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Srinivasa Dental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="assets/style.css?v=<?= filemtime(__DIR__ . '/assets/style.css') ?>" rel="stylesheet">

</head>

<body>
<nav class="navbar navbar-expand-lg home_section_navbar">
    <div class="container">
        <!-- <a class="navbar-brand home_section_logo" href="#">
            🦷 SRINIVASA <span>DENTAL</span>
        </a> -->
        <a class="navbar-brand site-brand-logo" href="Home.php" aria-label="Srinivasa Dental Hospital home">
            <img src="./assets/img/Srinivasa_new.png" alt="Srinivasa Dental Hospital" class="img-fluid">
        </a>

        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#home_section_menu" aria-controls="home_section_menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="home_section_menu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="Home.php">HOME</a></li>
                <li class="nav-item"><a class="nav-link" href="About-Srinivasa-Multispeciality-Dental-Hospital.php">ABOUT US</a></li>
                <li class="nav-item"><a class="nav-link" href="Services-Srinivasa-Multispeciality-Dental-Hospital.php">SERVICES</a></li>
                <!-- <li class="nav-item"><a class="nav-link" href="doctors.php">DOCTORS</a></li> -->

                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($blogs_url, ENT_QUOTES, 'UTF-8') ?>">BLOGS</a></li>
                <!-- <li class="nav-item"><a class="nav-link" href="news_letter.php">NEWS LETTER</a></li> -->
                <li class="nav-item"><a class="nav-link" href="Contact-Srinivasa-Multispeciality-Dental-Hospital.php">CONTACT</a></li>
            </ul>
            <a href="Appointment-Srinivasa-Dental-Hospital.php">
                <button class="home_section_btn_gold">
                    <i class="bi bi-calendar-event me-2"></i> BOOK APPOINTMENT
                </button></a>
        </div>
    </div>
</nav>
