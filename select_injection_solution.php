<?php
require "connect.php";

$cid = $_GET["CustomerID"];
$sql = "SELECT c.*, co.CountryName 
        FROM customer c 
        JOIN country co ON c.CountryCode = co.CountryCode 
        WHERE c.CustomerID = :customerID";
$stmt = $conn->prepare($sql);

$stmt->bindParam(':customerID', $cid);
$stmt->execute();
$stmt->setFetchMode(PDO::FETCH_ASSOC);
?>

<table border="1" cellpadding="8" cellspacing="0" style="border-collapse: collapse; width: 100%; text-align: left;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>Customer ID</th>
            <th>Name</th>
            <th>Outstanding Debt</th>
            <th>Country</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php

        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['CustomerID']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['OutstandingDebt']) . "</td>";
            echo "<td>" . htmlspecialchars($row['CountryName']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<?php
$conn = null;
?>