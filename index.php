<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "studentapp";

$conn = mysqli_connect("localhost","root","","studentapp");

if(isset($_POST['submit'])){
  if($_POST['name'] && $_POST['email'] && $_POST['phone'] && $_POST['dob'] && $_POST['gender']){
    $sql = "INSERT INTO students(name,email,phone,dob,gender,address,course,remarks)
            VALUES ('$_POST[name]','$_POST[email]','$_POST[phone]','$_POST[dob]','$_POST[gender]','$_POST[address]','$_POST[course]','$_POST[remarks]')";
    mysqli_query($conn,$sql);
    header("Location: students.php");
  } else {
    echo "<script>alert('Please fill all required fields');</script>";
  }
}
?>
<form method="post">
  Name* <input type="text" name="name"><br>
  Email* <input type="email" name="email"><br>
  Phone* <input type="text" name="phone"><br>
  DOB* <input type="date" name="dob"><br>
  Gender* <select name="gender"><option value="">--Select--</option><option>Male</option><option>Female</option></select><br>
  Address <input type="text" name="address"><br>
  Course <input type="text" name="course"><br>
  Remarks <input type="text" name="remarks"><br>
  <button type="submit" name="submit">Save</button>
</form>
