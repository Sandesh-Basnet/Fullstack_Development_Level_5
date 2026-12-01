<?php
function formatDuration($weeks) {
  // Simple IF else statement
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}
function getCoursesByLevel ($courses, $level) {
  // array_filter goes through the array and only keeps those who pass the rule
  return array_filter($courses,
    fn($course) => $course["category"]["Level"] === $level
  );
}
function getCourseSummaries($courses){
  // array_map runs a function on every iteam and returns new array with results
  return array_map(
    fn($course) => $course["title"] . " (".$course["category"]["Length"].")", $courses);
}
function getTotalWeeks($courses) {
  // array_reduce combines all the items in an array into one single item
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["category"]["Length"],
    0
  );
}
?>