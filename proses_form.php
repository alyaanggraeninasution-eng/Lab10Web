
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Data yang Dikirim</h2>";

    foreach ($_POST as $key => $value) {
        echo htmlspecialchars($key) . ": ";

        if (is_array($value)) {
            echo htmlspecialchars(implode(", ", $value));
        } else {
            echo htmlspecialchars($value);
        }

        echo "<br>";
    }
}
?>
