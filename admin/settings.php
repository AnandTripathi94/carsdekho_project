<?php include '../includes/db.php';
if(isset($_POST['save'])){
$title=$_POST['title'];
mysqli_query($conn,"update site_settings set site_title='$title'");
}
$data=mysqli_fetch_assoc(mysqli_query($conn,"select * from site_settings limit 1"));
?>
<form method="post">
<input type="text" name="title" value="<?php echo $data['site_title']; ?>">
<button name="save">Save</button>
</form>
