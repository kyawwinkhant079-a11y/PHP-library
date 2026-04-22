<?php
$books = [
    ["title" => "PHP for Beginners", "author" => "Win Khant"],
    ["title" => "Nginx Mastering", "author" => "DevOps Expert"]
];

echo "<h1>Welcome to E-Library (PHP + Nginx)</h1>";
echo "<ul>";
foreach ($books as $book) {
    echo "<li>" . $book['title'] . " by " . $book['author'] . "</li>";
}
echo "</ul>";
?>
