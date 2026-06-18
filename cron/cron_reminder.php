<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/database.php";
date_default_timezone_set("Asia/Jakarta");

$target_date = date('Y-m-d', strtotime('+3 days'));
$token = "9SQw9PnAbtnX8L1uXmYA";

$query = $conn->query("
SELECT 
    ps.id_pasien,
    ps.nama_pasien,
    ps.no_hp,
    ps.id_puskesmas,
    pk.nama_puskesmas,
    pr.tanggal_periksa_selanjutnya
FROM pasien ps
JOIN pemeriksaan pr ON ps.id_pasien = pr.id_pasien
JOIN puskesmas pk ON ps.id_puskesmas = pk.id_puskesmas
WHERE pr.tanggal_periksa_selanjutnya = '$target_date'
AND NOT EXISTS (
    SELECT 1 
    FROM pesan pg
    WHERE pg.id_pasien = ps.id_pasien
    AND DATE(pg.created_at) = CURDATE()
)
");

if (!$query) {
    die("Query error: " . $conn->error);
}

function kirimWA($no, $pesan, $token){
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => array(
            'target' => $no,
            'message' => $pesan,
        ),
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
        ),
    ));

    $response = curl_exec($curl);

    if ($response === false) {
        $response = curl_error($curl);
    }

    curl_close($curl);
    return $response;
}

while($data = $query->fetch_assoc()){

    $id_pasien = $data['id_pasien'];
    $id_puskesmas = $data['id_puskesmas'];
    $nama = $data['nama_pasien'];
    $no = trim($data['no_hp']);
    $tanggal = $data['tanggal_periksa_selanjutnya'];
    $nama_puskesmas = $data['nama_puskesmas'];

    if(substr($no, 0, 2) == "08"){
        $no = "62" . substr($no, 1);
    } elseif(substr($no, 0, 2) != "62"){
        continue;
    }

    $pesan = "Halo Bapak/Ibu ".$nama.", kami ingin menginformasikan bahwa Anda memiliki jadwal kontrol pada tanggal ".$tanggal." di ".$nama_puskesmas.". Mohon kehadiran tepat waktu. Terima Kasih.";

    $response = kirimWA($no, $pesan, $token);

    $res = json_decode($response, true);

    if (isset($res['status']) && ($res['status'] === true || $res['status'] == 1 || $res['status'] == "true")) {
        $status = 'terkirim';
    } else {
        $status = 'gagal';
    }

    $pesan_safe = $conn->real_escape_string($pesan);
    $response_safe = $conn->real_escape_string($response);

    $conn->query("
        INSERT INTO pesan 
        (id_pasien, no_hp, isi_pesan, status, response_api, id_puskesmas)
        VALUES 
        ('$id_pasien', '$no', '$pesan_safe', '$status', '$response_safe', '$id_puskesmas')
    ");
}

echo "Cron reminder selesai.";
?>