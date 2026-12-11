<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sweet Dessert</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#fff8f0;
        }

        .hero{
            background: linear-gradient(rgba(0,0,0,0.5),
                        rgba(0,0,0,0.5)),
                        url('https://images.unsplash.com/photo-1551024601-bec78aea704b');
            background-size: cover;
            background-position: center;
            height: 90vh;
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
        }

        .card img{
            height: 250px;
            object-fit: cover;
        }

        footer{
            background: #6f4e37;
            color: white;
            padding: 20px;
        }
		/* Animasi teks */
.animate-text{
    animation: fadeUp 2s ease-in-out;
}

.animate-subtext{
    animation: fadeUp 3s ease-in-out;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(50px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
.typing{
    overflow:hidden;
    white-space:nowrap;
    border-right:3px solid #fff;
    width:0;
    animation:
        typing 4s steps(30,end) forwards,
        blink .8s infinite;
}

@keyframes typing{
    from{width:0}
    to{width:100%}
}

@keyframes blink{
    50%{border-color:transparent}
}
.card{
    transition:0.4s;
}

.card:hover{
    transform:translateY(-10px) scale(1.03);
}
#video{
    background: linear-gradient(
        135deg,
        #6f4e37,
        #3d2b1f
    );
}

#video iframe{
    border-radius:15px;
    box-shadow:0 0 25px rgba(255,255,255,.3);
}
    </style>
</head>

<body>

<!-- AUDIO BACKGROUND -->

<audio autoplay loop id="bgMusic">
    <source src="audio/bgm ba.ogg" type="audio/mp3">
</audio>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Karu Dessert</a>
		
<button onclick="document.getElementById('bgMusic').play()"
class="btn btn-success mb-3">
    ▶ Putar Musik
</button>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#pesan">Pesan</a></li>
				<li class="nav-item">
                       <a class="nav-link" href="#video">Video</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1 class="display-3 fw-bold animate-text">
    Dessert Premium Terbaik
</h1>

<p class="lead animate-subtext">
    Manis, lembut, dan dibuat dari bahan berkualitas tinggi.
</p>
        <a href="#produk" class="btn btn-warning btn-lg">
            Lihat Produk
        </a>
    </div>
</section>

<!-- Produk -->
<section id="produk" class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Produk Unggulan</h2>

        <div class="row">

            <div class="col-md-4 mb-4">
    <div class="card shadow">
        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587"
             class="card-img-top">

        <div class="card-body">
            <h5 class="card-title">Chocolate Cake</h5>
            <p class="card-text">
                Kue coklat premium.
            </p>

            <a href="detail.php?id=1"
               class="btn btn-primary">
               Lihat Detail
            </a>
        </div>
    </div>
</div>

            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777"
                         class="card-img-top">
						 
                    <div class="card-body">
                        <h5 class="card-title">Strawberry Dessert</h5>
                        <p class="card-text">
                            Perpaduan krim lembut dan stroberi segar.
                        </p>
                        
						<a href="detail.php?id=2"
               class="btn btn-primary">
               Lihat Detail
            </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow">
                    <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e"
                         class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Ice Cream Sundae</h5>
                        <p class="card-text">
                            Es krim premium dengan topping coklat dan buah.
                        </p>
						
                        <a href="detail.php?id=3"
               class="btn btn-primary">
               Lihat Detail
            </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Video Promosi -->
<section id="video" class="py-5 bg-dark text-white">
    <div class="container text-center">
        <h2 class="mb-4">Video Promosi</h2>

        <div class="ratio ratio-16x9">
            <iframe
                id="promoVideo"
				src="https://www.youtube.com/embed/nIjoVNkDnRA?enablejsapi=1&mute=1"
                title="Video Promosi"
                allow="autoplay; encrypted-media"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

<!-- Tentang -->
<section id="tentang" class="bg-light py-5">
    <div class="container text-center">
        <h2>Tentang Kami</h2>
        <p>
            Sweet Dessert menghadirkan berbagai makanan penutup
            dengan cita rasa premium yang dibuat setiap hari
            menggunakan bahan-bahan pilihan.
        </p>
    </div>
</section>


<!-- Footer -->
<footer class="text-center">
    <h5>Sweet Dessert</h5>
    <p>Jl. Contoh No. 123 | 0812-3456-7890</p>
    <p>&copy; 2026 Sweet Dessert</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function playMusic(){
    document.getElementById("bgmusic").play();
}
</script>
</body>
</html>