<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>blogiiiiiiiiiii</title>
        <style>
            @font-face {
                font-family: lora;
                src: url('../resource/fonts/Lora-Regular.ttf');
            }

            html {
                height: 100%;
                font-family: lora;
            }

            body {
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                background-image: url('../resource/imgs/rabbit.jpg');
                height: 100%;
            }

            .vec {
                display: flex;
                flex-direction: column;
                flex-grow: 1;
                background-color: white;
                text-align: center;
                height: 100%;
                width: 60%;
                overflow-y: auto;
            }
        </style>
    </head>
    <body>
        <button onclick='location.href="../index.php"' style="position: fixed; top: 5; right: 5; font-size: 20px">⌂</button>
        <div class="vec">
            <h1>Obsah</h1>
            <?php
                $files = scandir('./');
                $blogs = preg_grep("/\.(php|html)$/i", $files);
                rsort($blogs);
                if (count($blogs) === 1) echo "<p>ešte nič</p>";
                foreach ($blogs as $blog) {
                    if ($blog === "index.php") continue;
                    preg_match("/<title>(.*)<\/title>/siU", file_get_contents($blog), $titles);
                    $title = trim(preg_replace('/\s+/', ' ', $titles[1]));
                    preg_match("/([0-9]{4}-[0-9]{1,2}-[0-9]{1,2})/", $blog, $date);

                    echo "<a href='$blog'>" . $date[1] . " " . $title . "</a><br>";
                }
            ?>
        </div>
    </body>
</html>
