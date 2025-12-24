<?php include '../includes/db.php'; ?>

<?php
$site = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM site_settings LIMIT 1"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $site['site_title']; ?> - Manage Cars</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php"><?php echo $site['site_title']; ?></a>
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
/* ---------------- ADD CAR ---------------- */
if(isset($_POST['add'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $type = mysqli_real_escape_string($conn,$_POST['type']);
    $img  = basename($_FILES['image']['name']);

    if($img){
        move_uploaded_file($_FILES['image']['tmp_name'],"../assets/uploads/".$img);
    }

    mysqli_query($conn,"INSERT INTO cars(name,type,image) VALUES('$name','$type','$img')");
    header("Location: cars.php");
    exit;
}

/* ---------------- UPDATE CAR ---------------- */
if(isset($_POST['update'])){
    $id   = (int)$_POST['id'];
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $type = mysqli_real_escape_string($conn,$_POST['type']);

    $sql = "UPDATE cars SET name='$name', type='$type'";

    if(!empty($_FILES['image']['name'])){
        $img = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'],"../assets/uploads/".$img);
        $sql .= ", image='$img'";
    }

    $sql .= " WHERE id=$id";
    mysqli_query($conn,$sql);
    header("Location: cars.php");
    exit;
}

/* ---------------- DELETE CAR ---------------- */
if(isset($_GET['del'])){
    mysqli_query($conn,"DELETE FROM cars WHERE id=".(int)$_GET['del']);
    header("Location: cars.php");
    exit;
}

/* ---------------- EDIT FORM ---------------- */
if(isset($_GET['edit'])){
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM cars WHERE id=".(int)$_GET['edit']));
?>
    <div class="card shadow">
        <div class="card-header bg-primary text-white">Edit Car</div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="mb-3">
                    <label class="form-label">Car Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="popular" <?php if($row['type']=='popular') echo 'selected'; ?>>Most Searched</option>
                        <option value="latest" <?php if($row['type']=='latest') echo 'selected'; ?>>Latest</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <img src="../assets/uploads/<?php echo $row['image']; ?>" width="150" class="img-thumbnail">
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button name="update" class="btn btn-success">Update Car</button>
                <a href="cars.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
<?php
exit;
}
?>

<!-- ADD CAR FORM -->
<div class="card shadow mb-4">
    <div class="card-header bg-success text-white">Add New Car</div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="name" class="form-control" placeholder="Car Name" required>
            </div>

            <div class="col-md-4">
                <select name="type" class="form-select">
                    <option value="popular">Most Searched</option>
                    <option value="latest">Latest</option>
                </select>
            </div>

            <div class="col-md-4">
                <input type="file" name="image" class="form-control">
            </div>

            <div class="col-12">
                <button name="add" class="btn btn-primary">Add Car</button>
            </div>
        </form>
    </div>
</div>

<!-- EXISTING CARS -->
<div class="card shadow">
    <div class="card-header bg-dark text-white">Existing Cars</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th width="160">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $res = mysqli_query($conn,"SELECT * FROM cars ORDER BY id DESC");
            while($r = mysqli_fetch_assoc($res)){
            ?>
                <tr>
                    <td><img src="../assets/uploads/<?php echo $r['image']; ?>" width="100" class="img-thumbnail"></td>
                    <td><?php echo htmlspecialchars($r['name']); ?></td>
                    <td><?php echo ucfirst($r['type']); ?></td>
                    <td>
                        <a href="?edit=<?php echo $r['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="?del=<?php echo $r['id']; ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this car?')">Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</div>

</body>
</html>
