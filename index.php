
<?php include 'db_connect.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Portal</title>
  <style>
    body { font-family: Arial, sans-serif; background: #eef2f7; padding: 20px; }
    .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #2c3e50; }
    input, textarea, button {
      width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc;
      border-radius: 5px; font-size: 14px;
    }
    button { background: #2c3e50; color: white; cursor: pointer; }
    button:hover { background: #34495e; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    th { background: #2c3e50; color: white; }
  </style>
</head>
<body>
<div class="container">
  <h2>🎓 Student Registration</h2>

  <!-- Insert Form -->
  <form method="POST" action="">
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="text" name="enrollment_no" placeholder="Enrollment No" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="date" name="dob" required>
    <input type="text" name="hobbies" placeholder="Hobbies">
    <button type="submit" name="addStudent">Add Student</button>
  </form>

  <?php
  // Insert new student
  if (isset($_POST['addStudent'])) {
      $name = $_POST['name'];
      $enrollment_no = $_POST['enrollment_no'];
      $email = $_POST['email'];
      $dob = $_POST['dob'];
      $hobbies = $_POST['hobbies'];

      $sql = "INSERT INTO form_data (name, enrollment_no, email, dob, hobbies) 
              VALUES ('$name', '$enrollment_no', '$email', '$dob', '$hobbies')";

      if ($conn->query($sql) === TRUE) {
          echo "<p style='color:green;'>✅ Student added successfully!</p>";
      } else {
          echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
      }
  }
  ?>

  <!-- Show latest 5 students -->
  <h3>📋 Latest 5 Students</h3>
  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Enrollment No</th>
      <th>Email</th>
      <th>DOB</th>
      <th>Hobbies</th>
      <th>Date</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM form_data ORDER BY date DESC LIMIT 5");
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['enrollment_no']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['dob']."</td>
                    <td>".$row['hobbies']."</td>
                    <td>".$row['date']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No students found</td></tr>";
    }
    ?>
  </table>
</div>
</body>
</html>
