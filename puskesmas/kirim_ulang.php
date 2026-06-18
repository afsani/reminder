<?php
require_once "../auth/cek_role_puskesmas.php";
require_once "../config/database.php";

date_default_timezone_set("Asia/Jakarta");

$id_puskesmas = $_SESSION['id_puskesmas'];
$id_pesan = $_GET['id'] ?? 0;

$FONNTE_TOKEN = "9SQw9PnAbtnX8L1uXmYA";

// Ambil data pesan gagal + data pasien terbaru
$stmt = $conn->prepare("
    SELECT 
        p.*,
        ps.nama_pasien,
        ps.no_hp AS no_hp_pasien,
        ps.id_puskesmas
    FROM pesan p
    LEFT JOIN pasien ps ON p.id_pasien = ps.id_pasien
    WHERE p.id_pesan = ?
      AND p.id_puskesmas = ?
    LIMIT 1
");
$stmt->bind_param("ii", $id_pesan, $id_puskesmas);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "<script>
        alert('Data pesan tidak ditemukan.');
        window.location='pesan.php';
    </script>";
    exit;
}

$nama = $data['nama_pasien'];
$no_asli = $data['no_hp_pasien'];
$no_hp = formatNoWa($no_asli);

// Kalau nomor masih salah, tetap gagal
if ($no_hp === false) {
    $status = "gagal";
    $response = "Kirim ulang gagal. Nomor WhatsApp tidak valid.";

    updateLog($conn, $id_pesan, $id_puskesmas, $no_asli, $data['isi_pesan'], $status, $response);

    echo "<script>
        alert('Kirim ulang gagal. Nomor WhatsApp masih salah. Edit nomor pasien terlebih dahulu.');
        window.location='pesan.php';
    </script>";
    exit;
}

// Pakai isi pesan lama
$pesan = $data['isi_pesan'];

// Kalau isi pesan lama kosong atau hanya tanda -, buat ulang dari template
if (trim($pesan) == "" || trim($pesan) == "-") {

    $stmt2 = $conn->prepare("
        SELECT 
            pr.tanggal_periksa_selanjutnya,
            tp.isi_template
        FROM pemeriksaan pr
        JOIN template_pesan tp ON tp.id_puskesmas = ?
        WHERE pr.id_pasien = ?
        ORDER BY pr.tanggal_periksa_selanjutnya DESC
        LIMIT 1
    ");
    $stmt2->bind_param("ii", $id_puskesmas, $data['id_pasien']);
    $stmt2->execute();
    $info = $stmt2->get_result()->fetch_assoc();

    if (!$info) {
        $status = "gagal";
        $response = "Template pesan atau jadwal pemeriksaan tidak ditemukan.";

        updateLog($conn, $id_pesan, $id_puskesmas, $no_hp, "-", $status, $response);

        echo "<script>
            alert('Kirim ulang gagal. Template pesan atau jadwal pemeriksaan tidak ditemukan.');
            window.location='pesan.php';
        </script>";
        exit;
    }

    $tgl = date('d M Y', strtotime($info['tanggal_periksa_selanjutnya']));

    $pesan = str_replace(
        ['{nama}', '{tanggal}'],
        [$nama, $tgl],
        $info['isi_template']
    );
}

// Kirim ulang ke Fonnte
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://api.fonnte.com/send",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => [
        "target" => $no_hp,
        "message" => $pesan,
    ],
    CURLOPT_HTTPHEADER => [
        "Authorization: $FONNTE_TOKEN"
    ],
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    $response = curl_error($ch);
}

curl_close($ch);

$response_data = json_decode($response, true);

if ($http_code == 200 && isset($response_data['status']) && $response_data['status'] == true) {
    $status = "terkirim";
} else {
    $status = "gagal";
}

// Update log pesan
updateLog($conn, $id_pesan, $id_puskesmas, $no_hp, $pesan, $status, $response);

echo "<script>
    alert('Kirim ulang: $status');
    window.location='pesan.php';
</script>";
exit;


// ===============================
// FUNCTION FORMAT NOMOR WHATSAPP
// ===============================
function formatNoWa($no_hp) {
    $no_hp = preg_replace('/[^0-9]/', '', $no_hp);

    // Ubah 08 menjadi 628
    if (substr($no_hp, 0, 2) == "08") {
        $no_hp = "62" . substr($no_hp, 1);
    }

    // Nomor Indonesia harus diawali 628
    if (!preg_match('/^628[0-9]{8,11}$/', $no_hp)) {
        return false;
    }

    return $no_hp;
}

// FUNCTION UPDATE LOG PESAN

function updateLog($conn, $id_pesan, $id_puskesmas, $no_hp, $pesan, $status, $response) {
    $stmt = $conn->prepare("
        UPDATE pesan
        SET no_hp = ?,
            isi_pesan = ?,
            status = ?,
            response_api = ?,
            created_at = NOW()
        WHERE id_pesan = ?
          AND id_puskesmas = ?
    ");

    $stmt->bind_param(
        "ssssii",
        $no_hp,
        $pesan,
        $status,
        $response,
        $id_pesan,
        $id_puskesmas
    );

    $stmt->execute();
}
?>