<?php
// Konfigurasi koneksi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ekelas');

// Membuat koneksi
try {
    $conn = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Fungsi untuk mendapatkan data siswa lengkap (versi PDO)
function getStudentProfile($user_id) {
    global $conn;

    $query = "SELECT 
                s.*,
                (SELECT COUNT(*) FROM materi m 
                    JOIN kursus k ON m.kursus_id = k.id 
                    JOIN hasil_latihan h ON h.kursus_id = k.id 
                    WHERE h.siswa_id = s.id) AS materi_tuntas,

                (SELECT COUNT(*) FROM hasil_latihan WHERE siswa_id = s.id) AS latihan_selesai,

                (SELECT ROUND(AVG(nilai), 2) FROM hasil_latihan WHERE siswa_id = s.id) AS skor_rata,

                0 AS lulus_midterm, -- placeholder karena belum ada tabel pencapaian
                0 AS ikut_event,    -- placeholder juga

                (SELECT 
                    FLOOR(COUNT(DISTINCT m.id) * 100.0 / 
                        (SELECT COUNT(*) FROM materi)) 
                 FROM materi m 
                 JOIN kursus k ON m.kursus_id = k.id 
                 JOIN hasil_latihan h ON h.kursus_id = k.id 
                 WHERE h.siswa_id = s.id) AS progress_keseluruhan

            FROM siswa s
            WHERE s.id = :user_id";

    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch(PDOException $e) {
        error_log("Error getStudentProfile: " . $e->getMessage());
        return false;
    }
}

?>