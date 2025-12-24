
<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Explore New Cars</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f6f6f6;
}
.price-tabs .nav-link{
    color:#333;
    font-weight:500;
}
.price-tabs .nav-link.active{
    border-bottom:3px solid #ff4d30;
    color:#ff4d30;
}
.car-card{
    border-radius:10px;
    overflow:hidden;
    background:#fff;
}
.car-card img{
    width:100%;
    height:180px;
    object-fit:contain;
    background:#eee;
}
.car-card .btn{
    border-radius:8px;
    border:1px solid #ff4d30;
    color:#ff4d30;
}
.car-card .btn:hover{
    background:#ff4d30;
    color:#fff;
}
</style>
</head>

<body>

<div class="container my-4">

    <h3 class="mb-3">Explore New Cars by Price</h3>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                <img src="assets/images/front-left-side-47.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Tata Tiago</h6>
                <p class="text-muted">₹4.57 - 7.82 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                     <img src="assets/images/front-left-side-48.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Maruti Wagon R</h6>
                <p class="text-muted">₹4.99 - 6.95 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                     <img src="assets/images/front-left-side-48.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Maruti Alto K10</h6>
                <p class="text-muted">₹3.70 - 5.45 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                     <img src="assets/images/front-left-side-49.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Maruti Celerio</h6>
                <p class="text-muted">₹4.70 - 6.73 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

    </div>
    <div class="row g-4">

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                    <img src="assets/images/front-left-side-50.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Tata Tiago</h6>
                <p class="text-muted">₹4.57 - 7.82 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                <img src="assets/images/front-left-side-51.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Maruti Wagon R</h6>
                <p class="text-muted">₹4.99 - 6.95 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                <img src="assets/images/front-left-side-52.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Maruti Alto K10</h6>
                <p class="text-muted">₹3.70 - 5.45 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="car-card p-3">
                     <img src="assets/images/front-left-side-53.avif" alt="Car Image">
                <h6 class="mt-3 mb-1">Maruti Celerio</h6>
                <p class="text-muted">₹4.70 - 6.73 Lakh*</p>
                <button class="btn w-100">Get On-Road Price</button>
            </div>
        </div>

    </div>
</div>

</body>
</html>

<?php include 'includes/footer.php'; ?>
