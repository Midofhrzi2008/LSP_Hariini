<?php
// ==========================
// FUNCTION: BACA DATA
// ==========================
function readData()
{
    $file = "inventory.json";

    // Jika file belum ada → buat file kosong
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    // Ambil data JSON → ubah ke array
    return json_decode(file_get_contents($file), true);
}

// ==========================
// FUNCTION: SIMPAN DATA
// ==========================
function saveData($data)
{
    file_put_contents(
        "inventory.json",
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

// ==========================
// VARIABEL AWAL
// ==========================
$errors = [];
$editData = null;

// ==========================
// AMBIL DATA EDIT
// ==========================
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $data = readData();

    foreach ($data as $item) {
        if ($item["id"] == $id) {
            $editData = $item;
            break;
        }
    }
}

// ==========================
// TAMBAH / UPDATE DATA
// ==========================
if (isset($_POST["tambah"])) {

    $artikel = $_POST["artikel"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];
    $id = $_POST["id"];

    // VALIDASI
    if ($artikel == "") $errors[] = "Artikel wajib diisi.";
    if ($deskripsi == "") $errors[] = "Deskripsi wajib diisi.";

    if ($foto == "") {
        $errors[] = "Foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    }

    if (empty($errors)) {

        $data = readData();

        // ==========================
        // MODE EDIT
        // ==========================
        if ($id != "") {
            foreach ($data as &$item) {
                if ($item["id"] == $id) {
                    $item["artikel"] = $artikel;
                    $item["foto"] = $foto;
                    $item["kategori"] = $kategori;
                    $item["deskripsi"] = $deskripsi;
                }
            }

        } else {
            // ==========================
            // MODE TAMBAH
            // ==========================
            $data[] = [
                "id" => time(),
                "artikel" => $artikel,
                "foto" => $foto,
                "kategori" => $kategori,
                "deskripsi" => $deskripsi
            ];
        }

        saveData($data);
        header("Location: index.php");
        exit;
    }
}

// ==========================
// HAPUS DATA
// ==========================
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

// ==========================
// AMBIL DATA
// ==========================
$data = readData();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>My Blog</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container py-5">

    <!-- ========================== -->
    <!-- NAVBAR -->
    <!-- ========================== -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
        <div class="container-fluid">
            <a class="navbar-brand">My Blog</a>
        </div>
    </nav>

    <!-- ========================== -->
    <!-- HERO / BACKGROUND -->
    <!-- ========================== -->
    <div class="mb-5">
        <div style="background:url('img/bgdark.jpg'); height:300px; background-size:cover; position:relative;">
            <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); color:white; text-align:center;">
                <h1>Halo, Saya Fadil</h1>
                <p>Penulis Blog</p>
            </div>
        </div>
    </div>

    <!-- ========================== -->
    <!-- BLOG LIST -->
    <!-- ========================== -->
    <div class="row">
        <?php foreach ($data as $item): ?>
        <div class="col-md-4 mb-4">

            <div class="card h-100">

                <!-- GAMBAR -->
                <img src="<?= $item["foto"] ?>" style="height:200px; object-fit:cover;">

                <div class="card-body text-center">

                    <!-- JUDUL -->
                    <h5><?= $item["artikel"] ?></h5>

                    <!-- DESKRIPSI -->
                    <p><?= substr($item["deskripsi"], 0, 80) ?>...</p>

                    <!-- TOMBOL -->
                    <div class="d-flex justify-content-center gap-2">

                        <!-- EDIT -->
                        <a href="?edit=<?= $item['id'] ?>" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <!-- HAPUS -->
                        <a href="?hapus=<?= $item['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus data?')">
                           Hapus
                        </a>

                    </div>

                </div>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

    <!-- ========================== -->
    <!-- FORM -->
    <!-- ========================== -->
    <h3><?= $editData ? "Edit Artikel" : "Tambah Artikel" ?></h3>

    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
            <div><?= $e ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST">

        <!-- ID hidden (penting untuk edit) -->
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

        <!-- INPUT JUDUL -->
        <input type="text" name="artikel" class="form-control mb-2"
            placeholder="Judul"
            value="<?= $editData['artikel'] ?? '' ?>">

        <!-- INPUT FOTO -->
        <input type="text" name="foto" class="form-control mb-2"
            placeholder="URL Gambar"
            value="<?= $editData['foto'] ?? '' ?>">

        <!-- KATEGORI -->
        <select name="kategori" class="form-control mb-2">
            <option <?= ($editData['kategori'] ?? '') == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
            <option <?= ($editData['kategori'] ?? '') == 'Edukasi' ? 'selected' : '' ?>>Edukasi</option>
            <option <?= ($editData['kategori'] ?? '') == 'Lifestyle' ? 'selected' : '' ?>>Lifestyle</option>
        </select>

        <!-- DESKRIPSI -->
        <textarea name="deskripsi" class="form-control mb-2"><?= $editData['deskripsi'] ?? '' ?></textarea>

        <!-- SUBMIT -->
        <button name="tambah" class="btn btn-primary w-100">
            <?= $editData ? "Update" : "Tambah" ?>
        </button>

    </form>

</div>

</body>
</html>





<?php
// ==========================
// FUNCTION: BACA DATA
// ==========================
function readData()
{
    $file = "inventory.json";

    // Jika file belum ada → buat file kosong
    if (!file_exists($file)) {
        file_put_contents($file, json_encode([]));
    }

    // Ambil data JSON → ubah ke array
    return json_decode(file_get_contents($file), true);
}

// ==========================
// FUNCTION: SIMPAN DATA
// ==========================
function saveData($data)
{
    file_put_contents(
        "inventory.json",
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );
}

// ==========================
// VARIABEL AWAL
// ==========================
$errors = [];
$editData = null;

// ==========================
// AMBIL DATA EDIT
// ==========================
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $data = readData();

    foreach ($data as $item) {
        if ($item["id"] == $id) {
            $editData = $item;
            break;
        }
    }
}

// ==========================
// TAMBAH / UPDATE DATA
// ==========================
if (isset($_POST["tambah"])) {

    $artikel = $_POST["artikel"];
    $foto = $_POST["foto"];
    $kategori = $_POST["kategori"];
    $deskripsi = $_POST["deskripsi"];
    $id = $_POST["id"];

    // VALIDASI
    if ($artikel == "") $errors[] = "Artikel wajib diisi.";
    if ($deskripsi == "") $errors[] = "Deskripsi wajib diisi.";

    if ($foto == "") {
        $errors[] = "Foto wajib diisi.";
    } elseif (!filter_var($foto, FILTER_VALIDATE_URL)) {
        $errors[] = "Format URL tidak valid.";
    }

    if (empty($errors)) {

        $data = readData();

        // MODE EDIT
        if ($id != "") {
            foreach ($data as &$item) {
                if ($item["id"] == $id) {
                    $item["artikel"] = $artikel;
                    $item["foto"] = $foto;
                    $item["kategori"] = $kategori;
                    $item["deskripsi"] = $deskripsi;
                }
            }
        } else {
            // MODE TAMBAH
            $data[] = [
                "id" => time(),
                "artikel" => $artikel,
                "foto" => $foto,
                "kategori" => $kategori,
                "deskripsi" => $deskripsi
            ];
        }

        saveData($data);
        header("Location: index.php");
        exit;
    }
}

// ==========================
// HAPUS DATA
// ==========================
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

// ==========================
// AMBIL DATA
// ==========================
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

<div class="container py-5">

    <!-- ========================== -->
    <!-- NAVBAR -->
    <!-- ========================== -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary mb-4">
        <div class="container-fluid">

            <a class="navbar-brand" href="#">My Blog</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#blog">Blog</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#admin">Admin</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- ========================== -->
    <!-- HERO / BACKGROUND -->
    <!-- ========================== -->
    <section id="home">
        <div style="
            background:url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
            height:300px;
            background-size:cover;
            background-position:center;
            position:relative;
        ">
            <div style="
                position:absolute;
                top:50%;
                left:50%;
                transform:translate(-50%,-50%);
                color:white;
                text-align:center;
            ">
                <h1>Halo, Saya Fadil</h1>
                <p>Penulis Blog</p>
            </div>
        </div>
    </section>

    <!-- ========================== -->
    <!-- BLOG -->
    <!-- ========================== -->
    <section id="blog">
        <h2 class="text-center mt-5 mb-4">My Posts</h2>

        <div class="row">
            <?php foreach ($data as $item): ?>
            <div class="col-md-4 mb-4">

                <div class="card h-100">
                    <img src="<?= $item["foto"] ?>" style="height:200px; object-fit:cover;">

                    <div class="card-body text-center">
                        <h5><?= $item["artikel"] ?></h5>
                        <p><?= substr($item["deskripsi"], 0, 80) ?>...</p>

                        <!-- Tombol -->
                        <div class="d-flex justify-content-center gap-2">

                            <a href="?edit=<?= $item['id'] ?>" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="?hapus=<?= $item['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus data?')">
                               Hapus
                            </a>

                        </div>
                    </div>
                </div>

            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ========================== -->
    <!-- ADMIN -->
    <!-- ========================== -->
    <section id="admin">
        <h3 class="mt-5"><?= $editData ? "Edit Artikel" : "Tambah Artikel" ?></h3>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $e): ?>
                <div><?= $e ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

            <input type="text" name="artikel" class="form-control mb-2"
                placeholder="Judul"
                value="<?= $editData['artikel'] ?? '' ?>">

            <input type="text" name="foto" class="form-control mb-2"
                placeholder="URL Gambar"
                value="<?= $editData['foto'] ?? '' ?>">

            <select name="kategori" class="form-control mb-2">
                <option <?= ($editData['kategori'] ?? '') == 'Teknologi' ? 'selected' : '' ?>>Teknologi</option>
                <option <?= ($editData['kategori'] ?? '') == 'Edukasi' ? 'selected' : '' ?>>Edukasi</option>
                <option <?= ($editData['kategori'] ?? '') == 'Lifestyle' ? 'selected' : '' ?>>Lifestyle</option>
            </select>

            <textarea name="deskripsi" class="form-control mb-2"><?= $editData['deskripsi'] ?? '' ?></textarea>

            <button name="tambah" class="btn btn-primary w-100">
                <?= $editData ? "Update" : "Tambah" ?>
            </button>

        </form>
    </section>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>