
<!DOCTYPE html>
<html>
<head>
<title>Indian Cricket Players</title>
<style>
table {
    border-collapse: collapse;
    width: 50%;
}
th, td {
    border: 1px solid black;
    padding: 10px;
    text-align: center;
}
th {
    background-color: green;
    color: white;
}
</style>
</head>
<body><center>

<h2>Indian Cricket Players</h2>

<?php
// Store player names in an array
$players = array(
    "Rohit Sharma",
    "Virat Kohli",
    "KL Rahul",
    "Hardik Pandya",
    "Jasprit Bumrah",
    "Ravindra Jadeja",
    "Shubman Gill",
    "Rishabh Pant"
);

// Display players in HTML table
echo "<table>";
echo "<tr><th>Sl.No</th><th>Player Name</th></tr>";

foreach($players as $key => $player) {
    echo "<tr>";
    echo "<td>".($key+1)."</td>";
    echo "<td>".htmlspecialchars($player)."</td>";
    echo "</tr>";
}

echo "</table>";
?>
</center>
</body>
</html>

