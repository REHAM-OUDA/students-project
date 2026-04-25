<?php

$students = [
    ["name" => "Ahmad", "grade" => 95, "age" => 20],
    ["name" => "Sara", "grade" => 82, "age" => 21],
    ["name" => "Ali", "grade" => 74, "age" => 19],
    ["name" => "Lina", "grade" => 65, "age" => 22],
    ["name" => "Omar", "grade" => 50, "age" => 20],
];


function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جداً";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
    }
}


$max = $students[0]['grade'];
$min = $students[0]['grade'];
$total = 0;
$passed = 0;

foreach ($students as $student) {
    $grade = $student['grade'];

    if ($grade > $max) {
        $max = $grade;
    }

    if ($grade < $min) {
        $min = $grade;
    }

    $total += $grade;

    if ($grade >= 60) {
        $passed++;
    }
}

$average = $total / count($students);

?>


<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<h2>Students Table</h2>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Grade</th>
        <th>Age</th>
        <th>Status</th>
    </tr>

    <?php
    foreach ($students as $student) {
        echo "<tr>";
        echo "<td>" . $student['name'] . "</td>";
        echo "<td>" . $student['grade'] . "</td>";
        echo "<td>" . $student['age'] . "</td>";
        echo "<td>" . calculateStatus($student['grade']) . "</td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>

<h3>Statistics</h3>

<p>Highest Grade: <?php echo $max; ?></p>
<p>Lowest Grade: <?php echo $min; ?></p>
<p>Average Grade: <?php echo $average; ?></p>
<p>Passed Students: <?php echo $passed; ?></p>


