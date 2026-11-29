<?php

require_once "config.php";

/* ==============================
   RÉCUPÉRER L'IMAGE DE BIENVENUE
============================== */

$stmt = $pdo->prepare("
    SELECT setting_value
    FROM site_settings
    WHERE setting_key = 'welcome_image'
    LIMIT 1
");

$stmt->execute();

$welcomeImage = $stmt->fetchColumn();

/* Image de secours */
if (!$welcomeImage) {
    $welcomeImage = "img/welcome.png";
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>NDELETIC</title>
    <link rel="icon" type="image/png" href="img/icoo.png">
    <link
        rel="stylesheet"
        href="css/index.css"
    >

</head>

<body>

    <main class="welcome">

        <!-- IMAGE DE FOND -->
        <div
            class="welcome-background"
            style="background-image: url('<?php echo htmlspecialchars($welcomeImage); ?>');"
        ></div>

        <!-- VOILE SUR L'IMAGE -->
        <div class="welcome-overlay"></div>


        <!-- CONTENU -->
        <div class="welcome-content">



            <p class="tagline">
                STYLE - IDENTITE - VISION
            </p>

            <a
                href="home.php"
                class="shop-button"
            >
                VOIR LA BOUTIQUE
            </a>

        </div>

    </main>

</body>

</html>