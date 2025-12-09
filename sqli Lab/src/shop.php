<?php
$conn = new mysqli("db", "root", "rootpassword", "vulnerable_db");

if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// รับค่าจากช่องค้นหา (ถ้าไม่มีให้เป็นค่าว่าง)
$search = isset($_GET['q']) ? $_GET['q'] : '';

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Vulnerable Search</title>
</head>
<body>

    <h1>ร้านค้าออนไลน์ (มีช่องโหว่)</h1>
    
    <form method="GET" action="">
        ค้นหาสินค้า: <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Search">
    </form>
    <hr>

    <?php
    if ($search != '') {
        // 🔥 จุดเกิดเหตุ: เอาตัวแปร $search ไปแปะใน '%...%'
        // รูปแบบ SQL คือ: SELECT ... WHERE name LIKE '%$search%'
        $sql = "SELECT name, description, price FROM products WHERE name LIKE '%" . $search . "%'";

        echo "<p style='color:gray'>Debug Query: " . $sql . "</p>";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            echo "<ul>";
            while($row = $result->fetch_assoc()) {
                echo "<li>";
                echo "<strong>" . $row["name"] . "</strong> - ";
                echo $row["description"] . " ";
                echo "(ราคา: " . $row["price"] . ")";
                echo "</li>";
            }
            echo "</ul>";
        } else {
            echo "ไม่พบสินค้า";
        }
    }
    ?>

</body>
</html>