<?php include '../includes/db.php';

// Delete inquiry
if(isset($_GET['del'])){
    $id = (int)$_GET['del'];
    mysqli_query($conn,"delete from inquiries where id=$id");
    header('Location: inquiries.php'); exit;
}

$res = mysqli_query($conn,"select * from inquiries order by id desc");
?>
<h2>Inquiries</h2>
<?php if(mysqli_num_rows($res)==0){ echo '<p>No inquiries yet.</p>'; } else { ?>
<table border="1" cellpadding="6" cellspacing="0">
<tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Cars</th><th>Action</th></tr>
<?php while($r=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo htmlspecialchars($r['name']); ?></td>
<td><?php echo htmlspecialchars($r['phone']); ?></td>
<td><?php echo htmlspecialchars($r['email']); ?></td>
<td><?php echo nl2br(htmlspecialchars($r['address'])); ?></td>
<td><?php echo htmlspecialchars($r['cars']); ?></td>
<td><a href="?del=<?php echo $r['id']; ?>" onclick="return confirm('Delete this inquiry?')">Delete</a></td>
</tr>
<?php } ?>
</table>
<?php } ?>
