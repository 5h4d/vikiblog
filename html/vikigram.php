<html>
    <head>
        <meta name="viewport" content="width=device-width">
        <title>Obrazoki</title>
        <style>
            html {
                background-color: black;
            }

            .flipcont {
                display: grid;
                gap: 5px;
            }

            @media (min-width: 768px) {
                .flipcont {
                    grid-template-columns: repeat(4, 1fr);
                }
            }

            @media (max-width: 767px) {
                .flipcont {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            .card {
                width: 100%;
                height: 0;
                padding-bottom: 100%;
                position: relative;
                perspective: 1000px;
            }

            .flipper {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                transition: transform 0.6s;
                transform-style: preserve-3d;
            }

            .card:hover .flipper {
                transform: rotateY(180deg);
            }

            .front, .back {
                position: absolute;
                width: 100%;
                height: 100%;
                backface-visibility: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .front img {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
            }

            .back {
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: #f0f0f0;
                transform: rotateY(180deg);
            }
        </style>
    </head>
    <body>
        <button onclick='location.href="index.php"' style="position: fixed; top: 5; right: 5; font-size: 20px; z-index: 1000;">⌂</button>
        <div class="flipcont">
            <?php
            $dir = "gallery/";
            $files = scandir($dir);
            $pics = preg_grep("/\.(jpe?g|png)$/i", $files);
            foreach ($pics as $pic) {
                $pic = $dir . $pic;
                $lastMod[$pic] = filemtime("$pic");
            }
            if (!empty($pics)) {
                arsort($lastMod);
            } else {
                $lastMod = array();
            }

            foreach ($lastMod as $pic => $mTime) {
            echo '<div class="card"><div class="flipper">';
            echo '<div class="front"><img src="' . $pic . '"/></div>';
            echo '<div class="back">';
            if (file_exists($pic . '.txt')) {
                readfile($pic . '.txt');
            } else {
                echo pathinfo($pic)['filename'];
            }
            echo '</div></div></div>';
            }
            ?>
        </div>
    </body>
</html>
