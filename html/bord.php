<?php
require_once 'secret.php';
$pdo = new \PDO("sqlite:/var/www/sql/web.db");
if ($_SERVER["REQUEST_METHOD"] == "POST" ) {

    if (isset($_POST["action"])) {
        if ($_POST["action"] === "del") {
            $pdo->exec("DELETE FROM stena WHERE id = " . $_POST['del']);
        } else if ($_POST["action"] === "ban") {
            $pdo->exec("INSERT INTO banned (ip) VALUES (" . $_POST['ban'] . ")");
        }

    } else if (isset($_POST["pass"])) {
        if ($_POST["pass"] === $pass) {
            setcookie('admin', $hash);
            setcookie('name', 'Viki');
            header('Location: ' . $_SERVER["PHP_SELF"]);
        } else if ($_POST["pass"] === "lout") {
            setcookie('admin', "", time() - 3600);
            header('Location: ' . $_SERVER["PHP_SELF"]);
        } else echo "<script>alert('nou')</script>";

    } else {
        $sql = "INSERT INTO stena (msg, ip";
        $val = ") VALUES (:msg, :ip";
        if (!empty($_POST["name"])) {
            $sql .= ", name";
            $val .= ", :name";
            setcookie('name', $_POST["name"]);
        }
        if (!empty($_COOKIE["admin"])) {
            if ($_COOKIE["admin"] === $hash) {
                $sql .= ", admin";
                $val .= ", 1";
            }
        }
        $sql .= $val . ")";
        $tmt = $pdo->prepare($sql);
        $tmt->bindParam(':ip', $_SERVER["HTTP_X_FORWARDED_FOR"]);
        $tmt->bindParam(':msg', $_POST["msg"]);
        if (!empty($_POST["name"]))
            $tmt->bindParam(':name', $_POST["name"]);
        $tmt->execute();
    }
}
?>

<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>tabulenc</title>
        <script>
            let click = 0;
            function valForm(event) {
                if (document.getElementById("name").value === "" && document.getElementById("msg").value === "") {
                    click++;
                    event.preventDefault();
                    if (click >= 3) {
                        const passwd = prompt('hesielko: ');
                        if (passwd) {
                            const passInput = document.createElement('input');
                            passInput.type = 'hidden';
                            passInput.name = 'pass';
                            passInput.value = passwd;
                            document.getElementById("submission").appendChild(passInput);
                            document.getElementById("submission").submit();
                        }
                    }
                } else {
                    click = 0;
                }
            }
            setInterval(function() {
                if (document.activeElement !== document.getElementById('msg'))
                    window.location.replace(window.location.href);
            }, 50000);
        </script>
        <style>@font-face {font-family: ubuntu; src: url('resource/fonts/Ubuntu-L.ttf');}</style>
    </head>
    <body style="display: flex; flex-direction: column; height: 100%; overflow: hidden; font-family: ubuntu;">
        <button onclick='location.href="index.php"' style="position: fixed; top: 5; right: 5; font-size: 20px; background: transparent;">⌂</button>
        <div style="flex: 1; overflow-y: auto; height: 95%;">
            <?php
                if (isset($_COOKIE["admin"])) echo '<form method="POST"><button type="submit" name="pass" value="lout">preč</button></form>';
                try {
                    $tmt = $pdo->query("SELECT * FROM stena WHERE ip NOT IN (SELECT ip FROM banned) ORDER BY time DESC");
                } catch (\PDOException) {
                    require_once 'create_table.php';
                    $tmt = $pdo->query("SELECT * FROM stena WHERE ip NOT IN (SELECT ip FROM banned) ORDER BY time DESC");
                }
                $msgs = $tmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($msgs as $msg): ?>
                    <form method="POST">
                        <?php $clr = ['black', 'crimson', 'purple'][$msg["admin"]]; ?>
                        <?php echo '<span style="color: darkgrey;" class="localTime">' . $msg["time"] . '</span> - <span style="color: ' . $clr . ';">' . htmlspecialchars($msg["name"]) . ':
                        </span>' . htmlspecialchars($msg["msg"]); ?>
                        <input type="hidden" name="del" value="<?php echo $msg['id']; ?>">
                        <input type="hidden" name="ban" value="<?php echo $msg['ip']; ?>">
                        <?php if (isset($_COOKIE["admin"]) && $_COOKIE["admin"] === $hash): ?>
                            <button type="submit" name="action" value="del">del</button>
                            <button type="submit" name="action" value="ban">ban</button>
                        <?php endif; ?>
                    </form>
                <?php endforeach; ?>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const timeSpans = document.querySelectorAll('.localTime');
                    timeSpans.forEach(span => {
                        const sqlTime = span.textContent;
                        const locTime = new Date(sqlTime + 'Z');
                        span.textContent = locTime.toLocaleString(undefined, { datestyle: 'short' });
                    });
                });
            </script>
        </div>
        <form id="submission" method="POST" style="display: flex; height: 5%; align-items: center; gap: 3px; background-color: pink;">
            <label for="name">Meno:</label>
            <input id="name" name="name" style="flex: 0 1 80px; min-width: 0;" <?php if (isset($_COOKIE["name"])) echo "value=\"" . htmlspecialchars($_COOKIE['name']) . "\""; ?>>
            <label for="msg">Správa:</label>
            <input style="width: 80%; flex: 1; min-width: 0;" id="msg" name="msg" required>
            <button type="submit" onclick="valForm(event)">ඞ</button>
        </form>
    </body>
</html>
