<?php include '../includes/db.php'; ?>

<?php
$site = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM site_settings LIMIT 1"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $site['site_title']; ?> - Manage Banners</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php"><?php echo $site['site_title']; ?></a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="../index.php">Home</a>
            <a class="nav-link" href="../newcar.php">New Cars</a>
            <a class="nav-link" href="../usedcars.php">Used Cars</a>
            <a class="nav-link" href="../contact.php">Contact</a>
            
        </div>
    </div>
</nav>

<div class="container my-5">

<?php
/* ---------------- UPLOAD BANNER ---------------- */
if(isset($_POST['upload'])){
    $img = basename($_FILES['image']['name']);
    if($img){
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/".$img);
        mysqli_query($conn,"INSERT INTO banners(image) VALUES('".mysqli_real_escape_string($conn,$img)."')");
    }
    header("Location: banners.php");
    exit;
}

/* ---------------- UPDATE BANNER ---------------- */
if(isset($_POST['update'])){
    $id = (int)$_POST['id'];
    if(!empty($_FILES['image']['name'])){
        $img = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/uploads/".$img);
        mysqli_query($conn,"UPDATE banners SET image='".mysqli_real_escape_string($conn,$img)."' WHERE id=$id");
    }
    header("Location: banners.php");
    exit;
}

/* ---------------- DELETE BANNER ---------------- */
if(isset($_GET['del'])){
    mysqli_query($conn,"DELETE FROM banners WHERE id=".(int)$_GET['del']);
    header("Location: banners.php");
    exit;
}

/* ---------------- EDIT FORM ---------------- */
if(isset($_GET['edit'])){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM banners WHERE id=".(int)$_GET['edit']));
?>
    <div class="card shadow">
        <div class="card-header bg-primary text-white">Edit Banner</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Current Banner</label><br>
                    <img src="../assets/uploads/<?php echo $row['image']; ?>" class="img-fluid rounded border" style="max-height:200px">
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload New Banner</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <button name="update" class="btn btn-success">Update Banner</button>
                <a href="banners.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
<?php
exit;
}
?>

<!-- UPLOAD BANNER -->
<div class="card shadow mb-4">
    <div class="card-header bg-success text-white">Upload New Banner</div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-8">
                <input type="file" name="image" class="form-control" required>
            </div>
            <div class="col-md-4">
                <button name="upload" class="btn btn-primary w-100">Upload Banner</button>
            </div>
        </form>
    </div>
</div>

<!-- EXISTING BANNERS -->
<div class="card shadow">
    <div class="card-header bg-dark text-white">Existing Banners</div>
    <div class="card-body">
        <div class="row">
        <?php
        $res = mysqli_query($conn,"SELECT * FROM banners ORDER BY id DESC");
        while($r = mysqli_fetch_assoc($res)){
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="../assets/uploads/<?php echo htmlspecialchars($r['image']); ?>" class="card-img-top" style="height:180px; object-fit:cover;">
                    <div class="card-body text-center">
                        <a href="?edit=<?php echo $r['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="?del=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this banner?')">Delete</a>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
</div>

</div>

</body>
</html>
