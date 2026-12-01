
<!DOCTYPE html>
<html>
<head>
<title>KSEB Electricity Bill Calculator</title>
<style>
body { font-family:Arial; background:#eee; }
.box {
    width:350px; margin:40px auto; padding:20px;
    background:white; border-radius:10px;
}
input,button {
    width:100%; padding:10px; margin:8px 0;
    box-sizing:border-box;
}
button { background:green; color:white; border:0; }
.result { background:#dff0d8; padding:12px; }
</style>
</head>
<body>
<div class="box">
<h2>KSEB Electricity Bill</h2>
<form method="post">
Consumer Name:
<input type="text" name="name" required>
Consumer Number:
<input type="text" name="number" required>
Units Consumed:
<input type="number" name="units" min="0" required>
<button name="calculate">Calculate Bill</button>
</form>

<?php
if(isset($_POST['calculate'])) {
    $name = trim($_POST['name']);
    $number = trim($_POST['number']);
    $units = filter_var($_POST['units'], FILTER_VALIDATE_INT);

    if($name=="" || $number=="" || $units===false || $units<0) {
        echo "Invalid Input!";
    } else {
        if($units<=50)
            $bill=$units*1.50;
        elseif($units<=100)
            $bill=50*1.50+($units-50)*2.50;
        elseif($units<=150)
            $bill=50*1.50+50*2.50+($units-100)*3.50;
        elseif($units<=200)
            $bill=50*1.50+50*2.50+50*3.50+($units-150)*5;
        else
            $bill=50*1.50+50*2.50+50*3.50+50*5+($units-200)*7;

        echo "<div class='result'>";
        echo "<h3>KSEB Electricity Bill</h3>";
        echo "Name: ".htmlspecialchars($name)."<br>";
        echo "Consumer No: ".htmlspecialchars($number)."<br>";
        echo "Units: $units<br><hr>";
        echo "<b>Total Bill: Rs. ".number_format($bill,2)."</b>";
        echo "</div>";
    }
}
?>
</div>
</body>
</html>

