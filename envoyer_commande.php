
<?php
$message = trim($_POST['message'] ?? '');

if ($message === '') {
    header("Location: home.php");
    exit;
}

$numeroWhatsapp = "242067006348";

$whatsappURL = "https://wa.me/" . $numeroWhatsapp
             . "?text=" . rawurlencode($message);

$appURL = "whatsapp://send?phone=" . $numeroWhatsapp
        . "&text=" . rawurlencode($message);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Confirmation | NDELETIC</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #ffffff;
            font-family: 'DM Sans', sans-serif;
            color: #080808;
        }

        .page {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: 0 auto;
            padding: 35px 24px 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* LOGO */

        .logo-container {
            position: relative;
            width: 112px;
            height: 112px;
            margin-bottom: 32px;
            flex-shrink: 0;
        }

        .logo-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #050505;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-text {
            color: white;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -1px;
           
            border-radius: 50%;
            padding: 6px 9px;
            white-space: nowrap;
        }

        .logo-send {
            position: absolute;
            right: -2px;
            bottom: -2px;
            width: 42px;
            height: 42px;
            border: 3px solid white;
            border-radius: 50%;
            background: #a0aab8;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-send svg {
            width: 23px;
            height: 23px;
        }

        /* TEXTES */

        h1 {
            max-width: 350px;
            font-size: 23px;
            font-weight: 800;
            line-height: 1.3;
            text-align: center;
            letter-spacing: -.5px;
            margin-bottom: 13px;
        }

        .description {
            font-size: 15px;
            line-height: 1.5;
            text-align: center;
            color: #252525;
            margin-bottom: 38px;
        }

        /* BOUTON RETOUR */

        .actions {
            width: 100%;
        }

        .button {
            width: 100%;
            min-height: 53px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            transition: .2s ease;
        }

        .button-secondary {
            background: white;
            color: #080808;
            border: 1.5px solid #dce0e5;
        }

        .button-secondary:hover {
            background: #f8f8f8;
        }

        /* SEPARATEUR */

        .separator {
            width: 100%;
            height: 1px;
            background: #e0e3e7;
            margin: 27px 0;
        }

        /* WHATSAPP */

        .button-whatsapp {
            background: white;
            border: 1.7px solid #43d47e;
            color: #39c975;
            gap: 9px;
            font-size: 15px;
            font-weight: 700;
        }

        .button-whatsapp:hover {
            background: #f3fff7;
        }

        .button-whatsapp svg {
            width: 21px;
            height: 21px;
        }

        .footer {
            margin-top: 30px;
            color: #a0a0a0;
            font-size: 9px;
            letter-spacing: 1.4px;
            text-align: center;
        }

        @media (max-height: 650px) {
            .page {
                justify-content: flex-start;
                padding-top: 25px;
            }

            .logo-container {
                width: 90px;
                height: 90px;
                margin-bottom: 22px;
            }

            h1 {
                font-size: 21px;
            }

            .description {
                margin-bottom: 25px;
            }

            .separator {
                margin: 20px 0;
            }

            .footer {
                margin-top: 22px;
            }
        }
    </style>
</head>

<body>

<main class="page">

    <div class="logo-container">
        <div class="logo-circle">
            <div class="logo-text"><img style="width: 80px"; src="img/logo.png" alt="NDELETIC"></div>
        </div>

        <div class="logo-send">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="m22 2-7 20-4-9-9-4Z"/>
                <path d="M22 2 11 13"/>
            </svg>
        </div>
    </div>

    <h1>Envoyez les détails de votre commande</h1>

    <p class="description">
        Le magasin confirme votre commande par message
    </p>

    <div class="actions">
        <a href="home.php" class="button button-secondary">
            Retour au magasin
        </a>
    </div>

    <div class="separator"></div>

<a href="<?= htmlspecialchars($whatsappURL, ENT_QUOTES, 'UTF-8') ?>"
   class="button button-whatsapp"
   target="_blank"
   rel="noopener noreferrer">

    <svg viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="2"
         stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/>
        <path d="M9 9a6 6 0 0 0 6 6l1-1-2-2-1 1a4 4 0 0 1-2-2l1-1-2-2z"/>
    </svg>

    Envoyer WhatsApp
</a>

    <div class="footer">
        NDELETIC — BRAZZAVILLE, CONGO
    </div>

</main>

</body>
</html>
