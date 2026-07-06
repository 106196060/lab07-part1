<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="description" content="PHP days of the week array">
    <meta name="keywords" content="PHP, arrays, days of the week">
    <meta name="author" content="Angela Aldover">
    <title>Days of the Week</title>
</head>

<body>

    <h1>PHP Variables, Arrays and Operators</h1>

   <?php
    $daysEnglish = array(
        "Sunday",
        "Monday",
        "Tuesday",
        "Wednesday",
        "Thursday",
        "Friday",
        "Saturday"
    );

    $daysFrench = array(
        "Dimanche",
        "Lundi",
        "Mardi",
        "Mercredi",
        "Jeudi",
        "Vendredi",
        "Samedi"
    );

    echo "<h2>Days of the Week in English</h2>";
    echo "<p>" . implode(", ", $daysEnglish) . ".</p>";

    echo "<h2>Days of the Week in French</h2>";
    echo "<p>" . implode(", ", $daysFrench) . ".</p>";
?>

</body>
</html>