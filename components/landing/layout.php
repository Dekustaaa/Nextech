<?php


if (session_status() === PHP_SESSION_NONE) {
    
    session_start();
}


function page_start($pageTitle = "Nexatech", $extraHead = "") {
    
    $activeNav = $GLOBALS['activeNav'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="icon" type="image/svg+xml" href="/PWL-SAS/assets/img/logo.svg">

    
    <script src="/PWL-SAS/assets/js/preferences.js?v=<?php echo filemtime(__DIR__ . '/../../assets/js/preferences.js'); ?>"></script>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        script: ['Caveat', 'cursive']
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a'
                        }
                    }
                }
            }
        };
    </script>

    
    <link rel="stylesheet" href="/PWL-SAS/assets/css/theme.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/theme.css'); ?>">
    <?php echo $extraHead; ?>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen antialiased flex flex-col">
<?php ?>
<?php include __DIR__ . "/header.php"; ?>
<main class="flex-1 w-full">
<?php
}


function page_end($extraScripts = "") {
?>
</main>
<?php ?>
<?php include __DIR__ . "/footer.php"; ?>


<script src="/PWL-SAS/assets/js/i18n.js?v=<?php echo filemtime(__DIR__ . '/../../assets/js/i18n.js'); ?>"></script>

<script src="/PWL-SAS/assets/js/theme.js?v=<?php echo filemtime(__DIR__ . '/../../assets/js/theme.js'); ?>"></script>
<?php echo $extraScripts; ?>
<script>
    if (window.lucide) {
        lucide.createIcons();
    }
</script>
</body>
</html>
<?php
}
?>
