<!-- Write a PHP script to store student names and their marks in an associative array. Display all students and marks using a foreach loop and find the student with the highest marks. -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graderrrr</title>
</head>
<body>

    <h2>Students Marks</h2>

    <?php
    
    // creating associative array of students

    $students = array(
        "Suraj" => 100,
        "Devansh" => 0,
        "Ritesh" => 69,
        "Ark" => 25,
        "Jatin" => 0
    );

    // display all students of Btech class of nfsu along with their marks in web dev
    echo "<h3> All students of Btech class of nfsu along with their marks in web dev </h3>";
    echo "<ul>";
    foreach ($students as $name=>$marks){
        echo "<li>$name: $marks</li>";
    }

    echo "</ul>";


    // printing name of student with highest marks
    $topMarks = max($students);
    $topStudentName = array_search($topMarks, $students);

    // display toppper
    echo "<h3>Topper is :</h3>";
    echo "<p><b>$topStudentName</b> with marks <b>$topMarks<b/> </p>";




    ?>


    
</body>
</html>