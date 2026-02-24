<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AS Family Living</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- W3.CSS (เสริม) -->
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

<style>
/* ================= GLOBAL ================= */
body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f4f6f8;
}

/* ================= CAROUSEL ================= */
.carousel-item {
    height: 80vh;
    min-height: 420px;
}

.carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Caption */
.carousel-caption {
    background: rgba(0,0,0,.55);
    padding: 25px;
    border-radius: 14px;
    animation: fadeUp 1s ease;
}

.carousel-caption h2 {
    font-size: 2.2rem;
    font-weight: 600;
}

.carousel-caption p {
    font-size: 1.1rem;
}

/* Animation */
@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ================= CONTENT ================= */
.content-box {
    max-width: 420px;
    margin: -80px auto 60px;
    background: #fff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,.12);
    position: relative;
    z-index: 10;
}

/* ================= MOBILE ================= */
@media (max-width: 768px) {
    .carousel-item {
        height: 55vh;
    }

    .carousel-caption h2 {
        font-size: 1.4rem;
    }

    .carousel-caption p {
        font-size: .95rem;
    }

    .content-box {
        margin: -40px 16px 40px;
    }
}
</style>
</head>

<body>

<!-- ================= HERO CAROUSEL ================= -->
<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
        <button data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
        <button data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="./01.jpg" alt="">
            <div class="carousel-caption">
                <h2>AS Family Living</h2>
                <p>พื้นที่แห่งการอยู่อาศัยที่อบอุ่น</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="slide2.jpg" alt="">
            <div class="carousel-caption">
                <h2>Modern & Cozy</h2>
                <p>ออกแบบเพื่อทุกช่วงชีวิต</p>
            </div>
        </div>

        <div class="carousel-item">
            <img src="slide3.jpg" alt="">
            <div class="carousel-caption">
                <h2>Quality Living</h2>
                <p>สวยงาม ยืดหยุ่น ทุกอุปกรณ์</p>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button"
        data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button"
        data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- ================= CONTENT ================= -->
<div class="content-box w3-animate-bottom">
    <h3>ติดต่อเรา</h3>
    <p>สนใจโครงการหรือสอบถามข้อมูลเพิ่มเติม</p>
    <button class="btn btn-dark w-100">ติดต่อเจ้าหน้าที่</button>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Carousel Control
const carousel = document.querySelector('#carouselExampleCaptions');
new bootstrap.Carousel(carousel, {
    interval: 4000,
    pause: 'hover',
    ride: 'carousel'
});
</script>

</body>
</html>
