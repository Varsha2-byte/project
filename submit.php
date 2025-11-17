<!DOCTYPE html>
<html>
<head>
    <title>Submitted Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Submitted Student Details</h2>

    <?php
    echo "<b>Full Name:</b> " . $_POST['fullname'] . "<br><br>";
    echo "<b>Email:</b> " . $_POST['email'] . "<br><br>";
    echo "<b>Phone:</b> " . $_POST['phone'] . "<br><br>";
    echo "<b>Gender:</b> " . $_POST['gender'] . "<br><br>";
    echo "<b>10th Marks:</b> " . $_POST['marks10'] . "%<br><br>";
    echo "<b>12th Marks:</b> " . $_POST['marks12'] . "%<br><br>";
    echo "<b>Current Age:</b> " . $_POST['age'] . "<br><br>";
    echo "<b>CGPA:</b> " . $_POST['cgpa'] . "<br><br>";
    echo "<b>Course:</b> " . $_POST['course'] . "<br><br>";
    echo "<b>Address:</b> " . $_POST['address'] . "<br><br>";
    ?>

</div>

</body>
</html>