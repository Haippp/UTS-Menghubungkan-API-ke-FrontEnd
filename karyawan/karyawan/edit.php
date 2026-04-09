<?php

$API_KARYAWAN = 'http://localhost:8080/api/karyawan';

// Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

// (Optional) ambil data awal dari API biar keisi di form
$karyawan = null;
if ($id) {
    $ch = curl_init($API_KARYAWAN . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);

    $karyawan = json_decode($result);
}

// ================= UPDATE =================
if (isset($_POST['Perbaharui'])) {

    if (!$id) {
        echo "<script>alert('ID tidak ditemukan'); window.location.href='?page=karyawan';</script>";
        exit;
    }

    // Mapping data form → API karyawan
    $data = [
    'nama'    => $_POST['nama'],
    'jabatan' => $_POST['jabatan'], // ✅ FIX
    'divisi'  => $_POST['divisi'] ?? null,
    'gaji'    => $_POST['gaji'] ?? null,
    'alamat'  => $_POST['alamat'],
    'no_telp' => $_POST['telepon']
];

    $url = $API_KARYAWAN . '/' . $id;

    $ch = curl_init($url);

    $payload = json_encode($data);

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($payload)
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        echo "<script>alert('Curl Error: " . curl_error($ch) . "');</script>";
    }

    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 300) {
        echo "<script>alert('Data berhasil diupdate ke API'); window.location.href='?page=karyawan';</script>";
    } else {
        echo "<script>alert('Gagal update! Code: $httpCode | Response: $result');</script>";
    }
}

?>
<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
	<div class="pcoded-wrapper">
		<div class="pcoded-content">
			<div class="pcoded-inner-content">
				<div class="main-body">
					<div class="page-wrapper">
						<!-- [ breadcrumb ] start -->
						<div class="page-header">
							<div class="page-block">
								<div class="row align-items-center">
									<div class="col-md-12">
										<div class="page-header-title">
											<h5>Home</h5>
										</div>
										<ul class="breadcrumb">
											<li class="breadcrumb-item"><a href="index.php"><i
														class="feather icon-home"></i></a></li>
											<li class="breadcrumb-item"><a href="?page=karyawan">Modul Karyawan</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<!-- [ breadcrumb ] end -->
						<!-- [ Main Content ] start -->
						<div class="row">
                            <!-- [ basic-form ] start -->
                            <div class="col-md-12">
                                
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Form karyawan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form action="?page=karyawan/edit&id=<?= $_GET['id'] ?>" method="POST" onsubmit="return validateForm()">

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" class="form-control" name="nama" required value="<?= $karyawan->nama ?? '' ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Jabatan</label>
        <input type="text" class="form-control" name="jabatan" value="<?= $karyawan->jabatan ?? '' ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Divisi</label>
        <input type="text" class="form-control" name="divisi" value="<?= $karyawan->divisi ?? '' ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Gaji</label>
        <input type="number" class="form-control" name="gaji" value="<?= $karyawan->gaji ?? '' ?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea class="form-control" name="alamat"><?= $karyawan->alamat ?? '' ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">No Telepon</label>
        <input type="text" class="form-control" name="telepon" value="<?= $karyawan->no_telp ?? '' ?>">
    </div>

    <button type="submit" name="Perbaharui" class="btn btn-primary mb-4">Update</button>
</form>

                                                <script>
                                                function validateForm() {
                                                    const nama = document.getElementById('nama').value.trim();
                                                    const alamat = document.getElementById('alamat').value.trim();
                                                    const email = document.getElementById('email').value.trim();
                                                    const telepon = document.getElementById('telepon').value.trim();

                                                    if (!nama || !alamat || !email || !telepon) {
                                                        alert('Semua field harus diisi');
                                                        return false;
                                                    }

                                                    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                                                        alert('Email tidak valid');
                                                        return false;
                                                    }

                                                    if (!/^\d+$/.test(telepon)) {
                                                        alert('Telepon hanya boleh angka');
                                                        return false;
                                                    }

                                                    return true;
                                                }
                                                </script>
                                            </div>
                                           
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- [ basic-form] end -->
                      
                            
                            <!-- [ Background-Utilities ] start -->

                            <!-- [ Background-Utilities ] end -->
                        </div>

						<!-- [ Main Content ] end -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- [ Main Content ] end -->