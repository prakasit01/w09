<?php
$conn = new mysqli("localhost", "root", "", "w09");
$conn->set_charset("utf8mb4");

$sql = "SELECT * FROM conference_topics";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>หัวข้อการประชุม AUCC 2026</title>
<style>
body { font-family: Arial; background:#f5f7fa; }
.card {
  background:white;
  padding:15px;
  margin:10px 0;
  border-radius:8px;
  display:flex;
  align-items:center;
}
.code {
  width:60px;
  height:60px;
  border-radius:50%;
  background:#2c5aa0;
  color:white;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:bold;
  margin-right:20px;
}
</style>
</head>

<body>
<h1>หัวข้อการประชุมวิชาการ AUCC 2026</h1>

<?php while($row = $result->fetch_assoc()) { ?>
  <div class="card">
    <div class="code"><?= $row['topic_code'] ?></div>
    <div>
      <strong><?= $row['topic_name_en'] ?></strong><br>
      <?= $row['topic_name_th'] ?>
    </div>
  </div>
<?php } ?>

</body>
</html>
