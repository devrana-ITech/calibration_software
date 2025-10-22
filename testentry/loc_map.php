<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Maps Location</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .map-container {
            margin-top: 20px;
            width: 100%;
            height: 500px;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
</head>
<body>
    <h1>Google Maps Location Viewer</h1>
    <!-- Link to view the map, passing latitude and longitude -->
    <a href="?lat=23.8632095&lng=90.3899745">View Location</a>

    <div class="map-container">
        <?php
        // Check if latitude and longitude are provided in the URL
        if (isset($_GET['lat']) && isset($_GET['lng'])) {
            $lat = $_GET['lat'];
            $lng = $_GET['lng'];

            // Create the Google Maps embed URL
            $mapUrl = "https://www.google.com/maps/embed/v1/view?key=YOUR_GOOGLE_MAPS_API_KEY&center=$lat,$lng&zoom=14";
            echo "<iframe src='$mapUrl' allowfullscreen></iframe>";
        } else {
            echo "<p>Please click the link above to view the location on Google Maps.</p>";
        }
        ?>
    </div>
</body>
</html>
