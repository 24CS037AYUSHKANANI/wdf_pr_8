
<?php
include 'db_connect.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $enrollment = $_POST['enrollment_no'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $hobbies = $_POST['hobbies'];

    $sql = "UPDATE students SET name='$name', enrollment_no='$enrollment', email='$email', dob='$dob', hobbies='$hobbies' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Student updated successfully!";
    } else {
        echo "❌ Error updating: " . $conn->error;
    }
}
?>
