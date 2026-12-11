<?php 
function displayCourse($course) {

    echo '<article class="resource">';
    echo '<img src="' . $course["image"] . '" alt="' . $course["alt"] . '">';
    echo '<h3>' . $course["title"] . '</h3>';
    echo '<p>' . $course["description"] . '</p>';
    echo '<span>' . $course["category"] . '</span>';
    echo '<p>Duration: ' . $course["Length"] . ' years</p>';
    echo '</article>';
}
?>