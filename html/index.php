<?php include 'secret.php'; ?>
<html style="min-height: 100%;" lang="sk-SK">
    <head>
        <title>Vikiiiiiiii brutálna vec</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            @font-face {
                font-family: ubuntu;
                src: url('resource/fonts/Ubuntu-L.ttf');
            }

            @font-face {
                font-family: lora;
                scr: url('resource/fonts/Lora-Regular.ttf')
            }

            body {
                background-image: url('resource/imgs/goose.jpg');
                font-family: ubuntu;
            }

            button {
                background-color: #ffcf21;
                height: 5vh;
                flex: 1 1 100%;
                gap: 3px;
                font-family: ubuntu;
            }
        </style>
    </head>
    <body>
        <div style="background-color: #f2f0db; text-align: center; margin-top: 5%;">
        <br>
        <h1 style="color: #ed3a36; margin-top: 1vh; font-family: lora;">Viki Superblog</h1>
        <p style="color: #ed3a36;">Čaute, toto je môj super blog, choďte mi niečo napísať na nástenku<br>(varujem že vám viem dať ban)</p><hr style="color: #ffcf21;">
        <div style="display: flex; width=100%; gap: 3px;">
            <button onclick="location.href='vikigram.php'" title="Instagram ale bez funkcií">Fotki</button>
            <button onclick="location.href='blog/'" title="Zaujímavosti">Blog</button>
            <button onclick='location.href="bord.php"' title="napíš čosi (civil pls)">Nástenka</button><br/>
            <?php if (isset($_COOKIE["admin"]) && $_COOKIE["admin"] === $hash) echo "<button onclick='location.href=\"upload.php\"'>Upload</button>"; ?>
        </div>
        <img src="resource/imgs/horse.gif" alt="konik" style="height: 155px; margin-bottom: 2vh;">
        </div>
        <footer style="position: absolute; bottom: 0; width: 99%;">
            <hr><br>
            <small style="font-size: 10px; left: 50%; position: absolute; bottom: 0;">Damián 2025</small>
        </footer>
    </body>
</html>
