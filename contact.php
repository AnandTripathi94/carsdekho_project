
<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
    background:#f5f5f5;
}
.contact-box{
    background:#fff;
    border-radius:14px;
}
.info-card{
    background:#fff;
    border-radius:12px;
}
.info-card i{
    font-size:26px;
    color:#ff5a2c;
}
.submit-btn{
    background:#ff5a2c;
    color:#fff;
}
.submit-btn:hover{
    background:#e74a22;
    color:#fff;
}
</style>
</head>

<body>

<div class="container my-5">

    <div class="text-center mb-4">
        <h3>Contact Us</h3>
        <p class="text-muted">We’d love to hear from you</p>
    </div>

    <div class="row g-4">

        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="contact-box p-4">
                <h5 class="mb-3">Send us a message</h5>

                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Your Name">
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" placeholder="Email Address">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Phone Number">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" placeholder="Subject">
                        </div>
                        <div class="col-12">
                            <textarea class="form-control" rows="4" placeholder="Your Message"></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn submit-btn px-4">Send Message</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-5">
            <div class="row g-3">

                <div class="col-12">
                    <div class="info-card p-3 d-flex gap-3">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <h6 class="mb-1">Address</h6>
                            <p class="mb-0 text-muted">Noida, uttar pradesh, India</p>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-card p-3 d-flex gap-3">
                        <i class="bi bi-telephone"></i>
                        <div>
                            <h6 class="mb-1">Phone</h6>
                            <p class="mb-0 text-muted">+91 98765 43210</p>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-card p-3 d-flex gap-3">
                        <i class="bi bi-envelope"></i>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="mb-0 text-muted">support@carsdekho.com</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Map -->
    <div class="mt-5">
        <iframe 
            src="https://www.google.com/maps?q=Ahmedabad&output=embed"
            width="100%" height="300" style="border:0;" allowfullscreen loading="lazy">
        </iframe>
    </div>

</div>

</body>
</html>

<?php include 'includes/footer.php'; ?>
