<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "/opt/lampp/htdocs/app_wisata/koneksi.php";

if (isset($_POST['simpan'])) {

    $nama     = $_POST['nama_wisata'];
    $alamat   = $_POST['alamat'];
    $desk     = $_POST['deskripsi'];
    $harga    = $_POST['harga'];
    $satuan   = $_POST['satuan'];
    $kategori = $_POST['kategori'];

    // 1. insert ke tabel wisata
    $insertWisata = mysqli_query($koneksi, "
        INSERT INTO wisata (nama_wisata, alamat, deskripsi, harga, satuan, kategori)
        VALUES ('$nama', '$alamat', '$desk', '$harga', '$satuan', '$kategori')
    ");

    if ($insertWisata) {

        // 2. ambil id_wisata terakhir
        $id_wisata = mysqli_insert_id($koneksi);

        // 3. upload banyak gambar
        $jumlahFile = count($_FILES['gambar']['name']);

        for ($i = 0; $i < $jumlahFile; $i++) {

            $namaFile = $_FILES['gambar']['name'][$i];
            $tmpFile  = $_FILES['gambar']['tmp_name'][$i];

            $namaBaru = uniqid() . '_' . $namaFile;

            move_uploaded_file($tmpFile, "/opt/lampp/htdocs/app_wisata/gambar/" . $namaBaru);

            // 4. insert ke tabel gambar
            mysqli_query($koneksi, "
                INSERT INTO gambar (id_wisata, gambar)
                VALUES ('$id_wisata', '$namaBaru')
            ");
        }
        header("location:wisata.php");
        echo "<div class='alert alert-success'><i class='bx bx-check-circle'></i> Data wisata & gambar berhasil ditambahkan</div>";
    } else {
        echo "<div class='alert alert-error'><i class='bx bx-x-circle'></i> Gagal menambahkan wisata</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Wisata - AdminSite</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --light: #F9F9F9;
            --grey: #eee;
            --dark-grey: #AAAAAA;
            --dark: #342E37;
            --red: #DB504A;
            --yellow: #FFCE26;
            --light-yellow: #FFF2C6;
            --orange: #FD7238;
            --light-orange: #FFE0D3;
            --blue: #1e3a55;
            --light-blue: #CFE8FF;
            --dark-blue: #1B9CFC;
            --green: #1B9C85;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--grey);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        li {
            list-style: none;
        }

        /* SIDEBAR */
        #sidebar {
            position: fixed;
            max-width: 260px;
            width: 100%;
            background: var(--light);
            top: 0;
            left: 0;
            height: 100%;
            overflow-y: auto;
            scrollbar-width: none;
            transition: all .3s ease;
            z-index: 200;
        }
        #sidebar.hide {
            max-width: 60px;
        }
        #sidebar::-webkit-scrollbar {
            display: none;
        }
        #sidebar .brand {
            font-size: 24px;
            display: flex;
            align-items: center;
            height: 64px;
            font-weight: 700;
            color: var(--blue);
            position: sticky;
            top: 0;
            left: 0;
            z-index: 100;
            background: var(--light);
            transition: all .3s ease;
            padding: 0 6px;
        }
        #sidebar .icon {
            min-width: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 6px;
        }
        #sidebar .icon-right {
            margin-left: auto;
            transition: all .3s ease;
        }
        #sidebar .side-menu {
            margin: 36px 0;
            padding: 0 20px;
            transition: all .3s ease;
        }
        #sidebar .side-menu a {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: var(--dark);
            padding: 12px 16px 12px 0;
            transition: all .3s ease;
            border-radius: 10px;
            margin: 4px 0;
            white-space: nowrap;
        }
        #sidebar .side-menu > li > a:hover {
            background: var(--grey);
        }
        #sidebar .side-menu > li > a.active {
            background: var(--blue);
            color: var(--light);
        }
        #sidebar .divider {
            margin-top: 24px;
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--dark-grey);
            transition: all .3s ease;
            white-space: nowrap;
        }
        #sidebar .side-dropdown {
            padding-left: 54px;
            max-height: 0;
            overflow-y: hidden;
            transition: all .15s ease;
        }
        #sidebar .side-dropdown.show {
            max-height: 1000px;
        }
        #sidebar .side-dropdown a:hover {
            color: var(--blue);
        }

        /* CONTENT */
        #content {
            position: relative;
            width: calc(100% - 260px);
            left: 260px;
            transition: all .3s ease;
        }
        #sidebar.hide + #content {
            width: calc(100% - 60px);
            left: 60px;
        }

        /* NAVBAR */
        nav {
            background: var(--light);
            height: 64px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            grid-gap: 28px;
            position: sticky;
            top: 0;
            left: 0;
            z-index: 100;
        }
        nav .toggle-sidebar {
            font-size: 18px;
            cursor: pointer;
        }
        nav form {
            max-width: 400px;
            width: 100%;
            margin-right: auto;
        }
        nav .form-group {
            position: relative;
        }
        nav .form-group input {
            width: 100%;
            background: var(--grey);
            border-radius: 5px;
            border: none;
            outline: none;
            padding: 10px 36px 10px 16px;
            transition: all .3s ease;
        }
        nav .form-group input:focus {
            box-shadow: 0 0 0 1px var(--blue), 0 0 0 4px var(--light-blue);
        }
        nav .form-group .icon {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            right: 16px;
            color: var(--dark-grey);
        }
        nav .nav-link {
            position: relative;
        }
        nav .nav-link .icon {
            font-size: 18px;
            color: var(--dark);
        }
        nav .nav-link .badge {
            position: absolute;
            top: -12px;
            right: -12px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid var(--light);
            background: var(--red);
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--light);
            font-size: 10px;
            font-weight: 700;
        }
        nav .divider {
            width: 1px;
            background: var(--grey);
            height: 12px;
            display: block;
        }
        nav .profile {
            position: relative;
        }
        nav .profile img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            cursor: pointer;
        }

        /* MAIN */
        main {
            width: 100%;
            padding: 24px 20px 20px 20px;
        }
        main .title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        main .breadcrumbs {
            display: flex;
            grid-gap: 6px;
            margin-bottom: 24px;
        }
        main .breadcrumbs li,
        main .breadcrumbs li a {
            font-size: 14px;
        }
        main .breadcrumbs li a {
            color: var(--blue);
        }
        main .breadcrumbs li a.active,
        main .breadcrumbs li.divider {
            color: var(--dark-grey);
            pointer-events: none;
        }

        /* CARD FORM */
        .card {
            background: var(--light);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 4px 4px 16px rgba(0, 0, 0, .05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 500;
            font-size: 14px;
        }

        .form-group label i {
            margin-right: 6px;
            color: var(--blue);
        }

        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--grey);
            border-radius: 10px;
            font-size: 14px;
            transition: all .3s ease;
            background: var(--light);
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px var(--light-blue);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px dashed var(--grey);
            border-radius: 10px;
            cursor: pointer;
            background: var(--light);
            font-size: 14px;
        }

        input[type="file"]:hover {
            border-color: var(--blue);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        button {
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all .3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        button[type="submit"] {
            background: var(--blue);
            color: var(--light);
            flex: 1;
        }

        button[type="submit"]:hover {
            background: var(--dark-blue);
        }

        .btn-secondary {
            background: var(--dark-grey);
            color: var(--light);
        }

        .btn-secondary:hover {
            background: #999;
        }

        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .alert i {
            font-size: 20px;
        }

        .alert-success {
            background: var(--light-blue);
            color: var(--blue);
        }

        .alert-error {
            background: var(--light-orange);
            color: var(--red);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23342E37' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .btn-group {
                flex-direction: column;
            }
            #sidebar {
                max-width: 60px;
            }
            #content {
                width: calc(100% - 60px);
                left: 60px;
            }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <section id="sidebar">
		<a href="#" class="brand">Maluku Site</a>
        <ul class="side-menu">
            <li><a href="index.php"><i class='bx bxs-dashboard icon'></i> Dashboard</a></li>
            <li class="divider" data-text="main">Main</li>
            <li>
                <a href="#" class="active"><i class='bx bxs-inbox icon'></i> Content <i class='bx bx-chevron-right icon-right'></i></a>
                <ul class="side-dropdown shown">
					<li><a href="wisata.php">Wisata</a></li>
					<li><a href="penginapan.php">Penginapan</a></li>
					<li><a href="resto.php">Resto</a></li>
				</ul>
			</li>
			<li><a href="review.php"><i class='bx bxs-chart icon' ></i> Review</a></li>
			<li><a href="user.php"><i class='bx bxs-widget icon' ></i> User</a></li>
        </ul>
    </section>
    <!-- SIDEBAR -->

    <!-- CONTENT -->
    <section id="content">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu toggle-sidebar'></i>
            <form action="#">
                <div class="form-group">
                    <input type="text" placeholder="Search...">
                    <i class='bx bx-search icon'></i>
                </div>
            </form>
            <a href="#" class="nav-link">
                <i class='bx bxs-bell icon'></i>
                <span class="badge">5</span>
            </a>
            <a href="#" class="nav-link">
                <i class='bx bxs-message-square-dots icon'></i>
                <span class="badge">8</span>
            </a>
            <span class="divider"></span>
            <div class="profile">
                <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixid=MnwxMjA3fDB8MHxzZWFyY2h8NHx8cGVvcGxlfGVufDB8fDB8fA%3D%3D&ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=60" alt="">
            </div>
        </nav>
        <!-- NAVBAR -->

        <!-- MAIN -->
        <main>
            <h1 class="title">Tambah Data Wisata</h1>
            <ul class="breadcrumbs">
                <li><a href="#">Home</a></li>
                <li class="divider">/</li>
                <li><a href="#">Content</a></li>
                <li class="divider">/</li>
                <li><a href="#" class="active">Tambah Wisata</a></li>
            </ul>

            <div class="card">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label><i class='bx bxs-map'></i> Nama Wisata</label>
                        <input type="text" name="nama_wisata" placeholder="Masukkan nama wisata" required>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-location-plus'></i> Alamat</label>
                        <input type="text" name="alamat" placeholder="Masukkan alamat lengkap" required>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-file-doc'></i> Deskripsi</label>
                        <textarea name="deskripsi" placeholder="Masukkan deskripsi wisata" required></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label><i class='bx bxs-dollar-circle'></i> Harga</label>
                            <input type="number" name="harga" placeholder="Masukkan harga" required>
                        </div>

                        <div class="form-group">
                            <label><i class='bx bxs-purchase-tag'></i> Satuan</label>
                            <input type="text" name="satuan" placeholder="Contoh: /orang, /malam" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-category'></i> Kategori</label>
                        <select name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="wisata alam">Wisata Alam</option>
                            <option value="wisata edukasi">Wisata Edukasi</option>
                            <option value="hotel">Hotel</option>
                            <option value="villa">Villa</option>
                            <option value="resto">Resto</option>
                            <option value="cafe">Cafe</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class='bx bxs-image-add'></i> Gambar (Multiple)</label>
                        <input type="file" name="gambar[]" multiple required accept="image/*">
                    </div>

                    <div class="btn-group">
                        <button type="submit" name="simpan">
                            <i class='bx bx-save'></i> Simpan Data
                        </button>
                        <button type="button" class="btn-secondary" onclick="window.history.back()">
                            <i class='bx bx-arrow-back'></i> Kembali
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </section>

    <script>
        // Toggle Sidebar
        const toggleSidebar = document.querySelector('nav .toggle-sidebar');
        const sidebar = document.getElementById('sidebar');

        toggleSidebar.addEventListener('click', function() {
            sidebar.classList.toggle('hide');
        });

        // Dropdown menu
        const allDropdown = document.querySelectorAll('#sidebar .side-dropdown');
        const allSideMenu = document.querySelectorAll('#sidebar .side-menu > li > a');

        allSideMenu.forEach(item => {
            const a = item.parentElement.querySelector('a:first-child');
            a.addEventListener('click', function(e) {
                if(this.parentElement.querySelector('.side-dropdown')) {
                    e.preventDefault();
                    
                    if(!this.classList.contains('active')) {
                        allSideMenu.forEach(i => {
                            const aLink = i.parentElement.querySelector('a:first-child');
                            aLink.classList.remove('active');
                            if(i.parentElement.querySelector('.side-dropdown')) {
                                i.parentElement.querySelector('.side-dropdown').classList.remove('show');
                            }
                        });
                    }

                    this.classList.toggle('active');
                    this.parentElement.querySelector('.side-dropdown').classList.toggle('show');
                }
            });
        });
    </script>
</body>
</html>