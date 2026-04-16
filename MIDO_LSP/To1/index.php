<?php
// ===============================
// FUNGSI READ DATA (STRUCTURE DATA)
// ===============================
function readData()
{
    $file = "inventory.json";

    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    $data = file_get_contents($file);
    return json_decode($data, true);
}

// ===============================
// FUNGSI SAVE DATA (DATA PERSISTENCE)
// ===============================
function saveData($data)
{
    file_put_contents(
        "inventory.json",
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

$errors = [];

// ===============================
// TAMBAH DATA (FORM HANDLING)
// ===============================
if (isset($_POST["tambah"])) {

    $artikel = $_POST["artikel"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];

    // VALIDASI
    if ($artikel == "") $errors[] = "Artikel wajib diisi.";
    if ($deskripsi == "") $errors[] = "Deskripsi wajib diisi.";

    if ($foto == "") {
        $errors[] = "Foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    } else {
        $allowedExtensions = ["jpg", "jpeg", "png"];
        $ext = strtolower(pathinfo(parse_url($foto, PHP_URL_PATH), PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExtensions)) {
            $errors[] = "Gambar harus jpg, jpeg, atau png.";
        }
    }

    if (empty($errors)) {
        $data = readData();

        $data[] = [
            "id" => time(),
            "artikel" => $artikel,
            "foto" => $foto,
            "kategori" => $kategori,
            "deskripsi" => $deskripsi
        ];

        saveData($data);
        header("Location: index.php");
        exit;
    }
}

// ===============================
// HAPUS DATA (FILTERING)
// ===============================
if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];

    $data = readData();

    $data = array_filter($data, function ($item) use ($id) {
        return $item["id"] != $id;
    });

    saveData(array_values($data));

    header("Location: index.php");
    exit;
}

// Ambil data
$data = readData();
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container py-4">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">My Blog</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#blog">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#admin">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HOME / HERO -->
    <section id="home" class="mb-5">
        <div class="carousel slide">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="img/bgdark.jpg" class="d-block w-100" style="height:400px; object-fit:cover;">
                    <div class="carousel-caption" style="top:50%; transform:translateY(-50%);">
                        <h1>Halo, Saya Fadil</h1>
                        <p>Penulis Blog</p>
                        <i>Berbagi pengalaman dan wawasan</i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BLOG -->
    <section id="blog">
        <h2 class="text-center mb-4">My Posts</h2>

        <!-- FILTER -->
        <div class="text-center mb-4">
            <button class="btn btn-primary filter-btn active" data-filter="Semua">All</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="Teknologi">Teknologi</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="Edukasi">Edukasi</button>
            <button class="btn btn-outline-primary filter-btn" data-filter="Lifestyle">Lifestyle</button>
        </div>

        <div class="row">
            <?php foreach ($data as $item): ?>
                <div class="col-md-4 mb-4 card-item" data-kategori="<?= $item['kategori'] ?>">
                    <div class="card h-100">
                        <img src="<?= $item["foto"] ?>" style="height:200px; object-fit:cover;">
                        <div class="card-body text-center">

                            <span class="badge bg-secondary mb-2"><?= $item["kategori"] ?></span>

                            <h5><?= $item["artikel"] ?></h5>
                            <p><?= substr($item["deskripsi"], 0, 100) ?>...</p>

                            <a href="?hapus=<?= $item['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus data?')">
                               Hapus
                            </a>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ADMIN -->
    <section id="admin" class="mt-5">
        <h2>Tambah Artikel</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= $e ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="artikel" class="form-control mb-2" placeholder="Judul">

            <input type="text" name="foto" class="form-control mb-2" placeholder="URL Gambar">

            <select name="kategori" class="form-control mb-2">
                <option>Teknologi</option>
                <option>Edukasi</option>
                <option>Lifestyle</option>
            </select>

            <textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>

            <button name="tambah" class="btn btn-primary w-100">Tambah</button>
        </form>
    </section>

</div>

<!-- JS BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<<script>
// Ambil semua tombol filter (All, Teknologi, Edukasi, Lifestyle)
document.querySelectorAll(".filter-btn").forEach((btn) => {

    // Tambahkan event saat tombol diklik
    btn.addEventListener("click", function () {

        // Ambil kategori dari tombol yang diklik (pakai data-filter)
        let kategori = this.dataset.filter;

        // Reset semua tombol (biar tidak ada yang aktif)
        document.querySelectorAll(".filter-btn").forEach(b => {
            b.classList.remove("btn-primary", "active"); // hapus warna aktif
            b.classList.add("btn-outline-primary");      // kasih warna default
        });

        // Aktifkan tombol yang sedang diklik
        this.classList.remove("btn-outline-primary");
        this.classList.add("btn-primary", "active");

        // Loop semua card artikel
        document.querySelectorAll(".card-item").forEach((card) => {

            // Cek kategori
            // Jika "Semua" → tampilkan semua
            // Jika sama dengan kategori card → tampilkan
            if (kategori === "Semua" || card.dataset.kategori === kategori) {
                card.style.display = "block"; // tampilkan
            } else {
                card.style.display = "none";  // sembunyikan
            }

        });

    });
});
</script>

</body>
</html>