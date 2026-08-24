<?php
$name = "";
$course = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $course = htmlspecialchars($_POST["course"]);

    if (!empty($name) && !empty($course)) {
        $message = "Welcome, " . $name . "! You are enrolled in " . $course . ".";
    } else {
        $message = "Please complete all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Information</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="card">

            <img src="student.jpg" alt="Student Image" class="student-image">

            <h1>Student Information</h1>

            <p class="subtitle">
                Group Exercise #2
            </p>

            <form method="POST" onsubmit="return validateForm()">

                <label for="name">Student Name</label>

                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Enter your name"
                >

                <label for="course">Course</label>

                <input 
                    type="text" 
                    id="course" 
                    name="course" 
                    placeholder="Enter your course"
                >

                <button type="submit">
                    Submit
                </button>

            </form>

            <?php if (!empty($message)): ?>

                <div class="result">
                    <?php echo $message; ?>
                </div>

            <?php endif; ?>

        </div>

    </div>

    <script src="script.js"></script>

</body>
</html>