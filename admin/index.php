<?php include '../includes/db.php'; ?>

<?php
$site = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM site_settings LIMIT 1"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $site['site_title']; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<!-- ===== HEADER START ===== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../index.php">
            <?php echo $site['site_title']; ?>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="../newcar.php">New Cars</a></li>
                <li class="nav-item"><a class="nav-link" href="../usedcars.php">Used Cars</a></li>
                <li class="nav-item"><a class="nav-link" href="../contact.php">Contact</a></li>
                <li class="nav-item">
                    <a class="nav-link btn btn-sm btn-warning text-dark px-3 ms-2" href="dashboard.php">
                        Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- ===== HEADER END ===== -->

<?php
if (isset($_POST['save'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    mysqli_query($conn, "UPDATE site_settings SET site_title='$title'");

    if (!empty($_FILES['banner']['name'])) {

        $img = time() . '_' . $_FILES['banner']['name'];
        $uploadDir = __DIR__ . "/../assets/uploads/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        move_uploaded_file($_FILES['banner']['tmp_name'], $uploadDir . $img);
        mysqli_query($conn, "INSERT INTO banners(image) VALUES('$img')");
    }

    echo "<div class='alert alert-success text-center m-3'>Header updated successfully</div>";
}
?>

<!-- ===== ADMIN FORM ===== -->
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white fw-bold">
            Update Header & Banner
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Site Title</label>
                    <input type="text" name="title" value="<?php echo $site['site_title']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload Banner Image</label>
                    <input type="file" name="banner" class="form-control">
                </div>

                <button type="submit" name="save" class="btn btn-success px-4">
                    Save Changes
                </button>

            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
