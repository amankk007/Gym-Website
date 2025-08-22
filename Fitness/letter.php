<?php
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    // $mobile = $_POST['mobile'];
    // $city = $_POST['city'];
    
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'gym';
    
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } 
    
    $sql = "INSERT INTO news(name, email, mobile, city) VALUES ('$name', '$email', '$mobile', '$city')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Record inserted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    
    $conn->close();
}
?>