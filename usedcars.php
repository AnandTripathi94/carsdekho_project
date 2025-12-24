
<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Used Cars by Body Type</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{background:#f5f5f5}

.filter-btns .btn{
    border-radius:10px;
    padding:8px 18px;
}
.filter-btns .active{
    background:#1f232b;
    color:#fff;
}

.car-card{
    background:#fff;
    border-radius:14px;
    overflow:hidden;
}
.car-img{
    height:200px;
    background:#eaeaea;
}
.car-img img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.discount{
    position:absolute;
    top:12px;
    left:12px;
    background:#ff5a2c;
    color:#fff;
    padding:3px 8px;
    border-radius:6px;
    font-size:13px;
}
.price{
    font-size:20px;
    font-weight:700;
}
.old-price{
    text-decoration:line-through;
    font-size:14px;
    color:#999;
}
.save{
    color:#0bbf6a;
    font-size:14px;
}
.chat-btn{
    border:1px solid #0bbf6a;
    color:#0bbf6a;
}
.chat-btn:hover{
    background:#0bbf6a;
    color:#fff;
}
.view-btn{
    background:#ff5a2c;
    color:#fff;
}
</style>
</head>

<body>

<div class="container my-4">

<h4 class="mb-3">Used Cars by Body Type</h4>

<!-- Body Type Filters -->


<div class="row g-4">

<!-- Card -->


<!-- Card -->
<div class="col-lg-3 col-md-6">
<div class="car-card">
    <div class="car-img">
        <img src="assets/images/front-left-side-48.avif" alt="Car Image">
    </div>

    <div class="p-3">
        <h6>2017 Honda Jazz 1.2 V AT i VTEC</h6>
        <small class="text-muted">40,000 kms • Petrol • Automatic</small>

        <div class="price mt-2">₹4.50 Lakh</div>

        <div class="mt-2 text-muted">
            <i class="bi bi-geo-alt"></i> Bodakdev, Ahmedabad
        </div>

        <button class="btn view-btn w-100 mt-3">View Seller Details</button>
    </div>
</div>
</div>
<div class="col-lg-3 col-md-6">
<div class="car-card">
    <div class="car-img">
        <img src="assets/images/front-left-side-52.avif" alt="Car Image">
    </div>

    <div class="p-3">
        <h6>2016 Hyundai Grand i10 Magna</h6>
        <small class="text-muted">40,000 kms • Petrol • Automatic</small>

        <div class="price mt-2">₹5.50 Lakh</div>

        <div class="mt-2 text-muted">
            <i class="bi bi-geo-alt"></i> Bodakdev, Ahmedabad
        </div>

        <button class="btn view-btn w-100 mt-3">View Seller Details</button>
    </div>
</div>
</div>

<div class="col-lg-3 col-md-6">
<div class="car-card">
    <div class="car-img">
        <img src="assets/images/front-left-side-51.avif" alt="Car Image">
    </div>

    <div class="p-3">
        <h6>2017 Honda Jazz 1.2 V AT i VTEC</h6>
        <small class="text-muted">40,000 kms • Petrol • Automatic</small>

        <div class="price mt-2">₹2.50 Lakh</div>

        <div class="mt-2 text-muted">
            <i class="bi bi-geo-alt"></i> Bodakdev, Ahmedabad
        </div>

        <button class="btn view-btn w-100 mt-3">View Seller Details</button>
    </div>
</div>
</div>

<div class="col-lg-3 col-md-6">
<div class="car-card">
    <div class="car-img">
        <img src="assets/images/front-left-side-50.avif" alt="Car Image">
    </div>

    <div class="p-3">
        <h6>2017 Hyundai Grand i10 1.2 Kappa S</h6>
        <small class="text-muted">40,000 kms • Petrol • Automatic</small>

        <div class="price mt-2">₹3.50 Lakh</div>

        <div class="mt-2 text-muted">
            <i class="bi bi-geo-alt"></i> Bodakdev, Ahmedabad
        </div>

        <button class="btn view-btn w-100 mt-3">View Seller Details</button>
    </div>
</div>
</div>

</div>

<div class="col-lg-3 col-md-6">
<div class="car-card">
    <div class="car-img">
        <img src="assets/images/front-left-side-49.avif" alt="Car Image">
    </div>

    <div class="p-3">
        <h6>2018 Tata Tiago</h6>
        <small class="text-muted">40,000 kms • Petrol • Automatic</small>

        <div class="price mt-2">₹6.50 Lakh</div>

        <div class="mt-2 text-muted">
            <i class="bi bi-geo-alt"></i> Bodakdev, Ahmedabad
        </div>

        <button class="btn view-btn w-100 mt-3">View Seller Details</button>
    </div>
</div>
</div>






</div>

</body>
</html>

<?php include 'includes/footer.php'; ?>
