<?php
$host = 'db';
$user = 'rido';
$pass = '123';
$dbname = 'webdb';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Buat tabel untuk menyimpan anggota ekskul
$conn->query("CREATE TABLE IF NOT EXISTS club_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_name VARCHAR(50) NOT NULL,
    member_name VARCHAR(100) NOT NULL,
    join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Tambah anggota
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['member_name']) && isset($_POST['club_name'])) {
    $club = $conn->real_escape_string($_POST['club_name']);
    $name = $conn->real_escape_string($_POST['member_name']);
    if (!empty($name)) {
        $conn->query("INSERT INTO club_members (club_name, member_name) VALUES ('$club', '$name')");
    }
}

// Hapus anggota
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM club_members WHERE id=$id");
}

// Ambil daftar semua anggota per klub
$clubs = ['Linux Club', 'Cyber Security Club', 'Cloud Computing'];
$data = [];
foreach ($clubs as $club) {
    $result = $conn->query("SELECT id, member_name FROM club_members WHERE club_name='$club' ORDER BY join_date DESC");
    $data[$club] = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web CRUD Ridho</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            padding: 40px 20px;
            color: #fff;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 600;
            background: linear-gradient(135deg, #fff, #a0e9ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #b0e0ff;
            margin-bottom: 50px;
            border-bottom: 2px dashed rgba(255,255,255,0.2);
            display: inline-block;
            width: auto;
            margin-left: auto;
            margin-right: auto;
            padding-bottom: 10px;
        }

        .clubs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 20px;
        }

        .club-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(12px);
            border-radius: 28px;
            padding: 20px;
            box-shadow: 0 20px 35px -10px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.2);
            transition: transform 0.2s ease;
        }

        .club-card:hover {
            transform: translateY(-5px);
        }

        .club-title {
            font-size: 1.8rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid rgba(255,255,255,0.3);
            background: linear-gradient(120deg, #fff, #80c0ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .member-list {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            background: rgba(0,0,0,0.3);
            border-radius: 16px;
            overflow: hidden;
        }

        .member-list th, .member-list td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .member-list th {
            background: rgba(0,0,0,0.5);
            font-weight: 500;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .member-list td {
            font-weight: 300;
        }

        .delete-btn {
            background: rgba(255,70,70,0.8);
            border: none;
            padding: 6px 12px;
            border-radius: 40px;
            color: white;
            cursor: pointer;
            font-size: 0.75rem;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .delete-btn:hover {
            background: #ff3b3b;
            transform: scale(1.02);
        }

        .add-form {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .add-form input {
            flex: 1;
            padding: 12px 15px;
            border-radius: 40px;
            border: none;
            background: rgba(255,255,255,0.2);
            color: white;
            font-size: 0.9rem;
            outline: none;
            transition: 0.2s;
        }

        .add-form input::placeholder {
            color: #ddd;
        }

        .add-form input:focus {
            background: rgba(255,255,255,0.3);
        }

        .add-form button {
            background: linear-gradient(95deg, #00c6ff, #0072ff);
            border: none;
            padding: 0 25px;
            border-radius: 40px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .add-form button:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0,114,255,0.4);
        }

        .empty-message {
            text-align: center;
            padding: 20px;
            color: #ccc;
            font-style: italic;
        }

        footer {
            text-align: center;
            margin-top: 50px;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
        }

        @media (max-width: 700px) {
            .clubs-grid {
                grid-template-columns: 1fr;
            }
            h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>🚀 Web CRUD Ridho</h1>
    <div style="text-align: center;">
        <div class="subtitle">📋 Web Absensi Ekskul SMK Wikrama Bogor</div>
    </div>

    <div class="clubs-grid">
        <?php foreach ($clubs as $club): ?>
        <div class="club-card">
            <div class="club-title"><?= htmlspecialchars($club) ?></div>
            <table class="member-list">
                <thead>
                    <tr><th>Nama Anggota</th><th style="width: 80px">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($data[$club])): ?>
                        <tr><td colspan="2" class="empty-message">Belum ada anggota</td></tr>
                    <?php else: ?>
                        <?php foreach ($data[$club] as $member): ?>
                            <tr>
                                <td><?= htmlspecialchars($member['member_name']) ?></td>
                                <td><a href="?delete=<?= $member['id'] ?>" class="delete-btn" onclick="return confirm('Hapus anggota ini?')">Hapus</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <form method="post" class="add-form">
                <input type="hidden" name="club_name" value="<?= htmlspecialchars($club) ?>">
                <input type="text" name="member_name" placeholder="Nama anggota baru" required>
                <button type="submit">➕ Tambah</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
    <footer>
        ⚡ Docker Challenge | Ridho | LAMP + FTPS + SSH | Modern CRUD
    </footer>
</div>
</body>
</html>
