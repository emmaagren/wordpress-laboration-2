<!DOCTYPE html>
<html lang="sv">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? "Dreams & Sparkles") ?></title>

    <link rel="stylesheet" href="CSS/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body>
    <header class="site-header">

        <div class="branding">
            <a href="index.php" class="logo">Dreams &amp; Sparkles</a>
            <p class="tagline">Dream big, sparkle more.</p>
        </div>

        <nav class="main-nav" aria-label="Huvudmeny">
            <ul>
                <li><a href="index.php">Hem</a></li>
                <li><a href="bucketlist.php">Min bucketlist</a></li>
                <li><a href="ai.php">AI &amp; reflektioner</a></li>
            </ul>
        </nav> 

    </header>
    <main>