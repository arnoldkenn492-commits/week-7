<?php
$name   = "Kenn";
$course = "BSIT";
$score  = 95;

$greetingDouble = "Hello, $name! You are taking $course and your score is $score.";

$greetingSingle = 'Hello, ' . $name . '! You are taking ' . $course . ' and your score is ' . $score . '.';

$student = [
    "name"    => $name,
    "course"  => $course,
    "score"   => $score,
    "section" => "2B",  
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 2 - Profile</title>
</head>
<body>
    <h1>Student Profile</h1>

    <p><?php echo $greetingDouble; ?></p>
    <p><?php echo $greetingSingle; ?></p>

    <p>Identical? <?php echo ($greetingDouble === $greetingSingle) ? "Yes" : "No"; ?></p>

    <p>Name: <?php echo $student["name"]; ?></p>
    <p>Section: <?php echo $student["section"]; ?></p>
</body>
</html>
<?php
?>
tol
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task 1 - Server-side model</title>
</head>
<body>
    <h1>Hello from the server</h1>

    <p>Today is
    <?php
    echo date("l, j F Y");
    ?>
    </p>
</body>
</html>
<?php
?>
