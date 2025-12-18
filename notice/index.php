<?php
include '../db.php';
$notices = $conn->query("SELECT * FROM notices ORDER BY notice_date DESC");
?>

<h2>College Notice Board</h2>
<table border="1" width="100%" cellpadding="10">
<tr>
    <th>Date</th>
    <th>Notice Title</th>
    <th>View</th>
    <th>Download</th>
</tr>

<?php while($row = $notices->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['notice_date']; ?></td>
    <td><?php echo $row['notice_title']; ?></td>
    <td><a href="../uploads/<?php echo $row['notice_file']; ?>" target="_blank">View</a></td>
    <td><a href="../uploads/<?php echo $row['notice_file']; ?>" download>Download</a></td>
</tr>
<?php } ?>
</table>