<?php
// การเชื่อมต่อฐานข้อมูล
$conn = new mysqli("db", "root", "rootpassword", "vulnerable_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // 🔥 จุดเกิดเหตุ: เอาตัวแปรมาต่อกับคำสั่ง SQL ตรงๆ
    // $sql = "SELECT * FROM users WHERE username = '" . $username . "'";
    $sql = "SELECT * FROM users WHERE username = '" . $username . "' AND password = '" . $password . "'";
    
    // แสดง Query ออกมาดู (เพื่อให้เข้าใจง่ายขึ้นเวลาศึกษา)
    echo "<div><strong>Executed Query:</strong> " . $sql . "</div><br>";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo "<h3 style='color:green'>Login Success! Welcome, " . $row['username'] . "</h3>";
        // ในสถานการณ์จริง ถ้า Bypass ตรงนี้ได้ ก็มักจะเข้าถึงสิทธิ์ Admin ได้
    } else {
        echo "<h3 style='color:red'>Login Failed</h3>";
    }
}
?>

<form method="POST">
    Username: <input type="text" name="username">
    Password: <input type="password" name="password">
    <input type="submit" value="Login">
</form>