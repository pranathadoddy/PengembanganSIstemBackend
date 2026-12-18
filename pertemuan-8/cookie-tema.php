<?php
    if(isset($_GET['tema']) && in_array($_GET['tema'], ['dark', 'light'])) {
          setcookie(
            'tema',
            $_GET['tema'],[
                'expires' => time() + 7 * 24 * 60 * 60, // 7 hari
                'path' => '/',
                
                'httponly' => true,
                'samesite' => 'Lax'
            ]
            );

        header('Location: cookie-tema.php');
        exit();
    }

    $tema = $_COOKIE['tema'] ?? 'light';

    $warna = $tema === 'dark' ? 
    'background-color: black; color: white;' 
    : 'background-color: white; color: black;';
    

?>

<body style="<?php echo $warna; ?>">
    <h1>Cookie Tema</h1>
    <p>Silahkan pilih tema yang anda inginkan</p>
    <a href="cookie-tema.php?tema=dark">Gelap</a> |
    <a href="cookie-tema.php?tema=light">Terang</a>
    <br><br>