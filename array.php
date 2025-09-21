<?php
// array.php - PHP Arrays Assignment
// Author: Carlos Nuno
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="This page includes content assisted by AI tools.">
  <title>PHP Arrays Assignment</title>
</head>
<body>
<?php
// Initialize page content
$pageContent = "<h1>Favorite Albums</h1>";

// ---------------- Associative Array ----------------
// Create an associative array of 5 albums with random ratings
$albums = [
    "The Dark Side of the Moon" => 9,
    "Thriller" => 8,
    "Back in Black" => 7,
    "Hotel California" => 8,
    "Rumours" => 9
];

// Add sixth album Abbey Road
$albums["Abbey Road"] = 10;

// Sort albums by title
ksort($albums);

// Append sorted albums to $pageContent
$pageContent .= "<ul>";
foreach ($albums as $title => $rating) {
    $pageContent .= "<li>$title - Rating: $rating</li>";
}
$pageContent .= "</ul>";

// ---------------- Multidimensional Array ----------------
$musicLibrary = [
    "The Beatles" => [
        ["title" => "A Hard Day's Night", "year" => 1964],
        ["title" => "Help!", "year" => 1965],
        ["title" => "Rubber Soul", "year" => 1965],
        ["title" => "Abbey Road", "year" => 1969]
    ],
    "Led Zeppelin" => [
        ["title" => "Led Zeppelin IV", "year" => 1971]
    ],
    "Rolling Stones" => [
        ["title" => "Let It Bleed", "year" => 1969],
        ["title" => "Sticky Fingers", "year" => 1971]
    ],
    "The Who" => [
        ["title" => "Tommy", "year" => 1969],
        ["title" => "Quadrophenia", "year" => 1973],
        ["title" => "The Who by Numbers", "year" => 1975]
    ]
];

// ---------------- Control Structures and Arrays ----------------
// Concatenate release year of Tommy by The Who
$pageContent .= "<h2>Tommy by The Who</h2>";
foreach ($musicLibrary["The Who"] as $album) {
    if ($album["title"] === "Tommy") {
        $pageContent .= "<p>Tommy was released in " . $album["year"] . ".</p>";
    }
}

// Loop through full array and display artist + album list
$pageContent .= "<h2>Music Library</h2>";
foreach ($musicLibrary as $artist => $albums) {
    $pageContent .= "<h3>$artist</h3><ul>";
    foreach ($albums as $album) {
        $pageContent .= "<li>" . $album["title"] . " (" . $album["year"] . ")</li>";
    }
    $pageContent .= "</ul>";
}

// Loop only albums from The Who
$pageContent .= "<h2>Albums by The Who</h2><ul>";
foreach ($musicLibrary["The Who"] as $album) {
    $pageContent .= "<li>" . $album["title"] . " (" . $album["year"] . ")</li>";
}
$pageContent .= "</ul>";

// List all albums released after 1970
$pageContent .= "<h2>Albums Released After 1970</h2><ul>";
foreach ($musicLibrary as $artist => $albums) {
    foreach ($albums as $album) {
        if ($album["year"] > 1970) {
            $pageContent .= "<li>$artist - " . $album["title"] . " (" . $album["year"] . ")</li>";
        }
    }
}
$pageContent .= "</ul>";

// Display final content
echo $pageContent;
?>
</body>
</html>
