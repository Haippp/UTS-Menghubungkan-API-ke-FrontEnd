<?php
require_once('./orm/PelangganORM.php');

$API_KARYAWAN = 'http://localhost:8080/api/karyawan';

if (isset($_POST['simpan'])) {

    // 1. Endpoint API Karyawan
    $url = $API_KARYAWAN;

    // 2. Mapping data form ke format API Karyawan
    $data = [
        'nama'    => $_POST['nama'],
        'jabatan' => $_POST['email'],      // mapping bebas (sementara)
        'divisi'  => null,
        'gaji'    => null,
        'alamat'  => $_POST['alamat'],
        'no_telp' => $_POST['telepon']
    ];

    // 3. Inisialisasi cURL
    $ch = curl_init($url);

    $payload = json_encode($data);

    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($payload)
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    // 4. Eksekusi
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        echo "<script>alert('Curl Error: " . curl_error($ch) . "');</script>";
    }

    curl_close($ch);

    // 5. Response handling
    if ($httpCode >= 200 && $httpCode < 300) {
        echo "<script>alert('Data berhasil dikirim ke API Karyawan'); window.location.href='?page=karyawan';</script>";
    } else {
        echo "<script>alert('Gagal! HTTP Code: $httpCode | Response: $result');</script>";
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
											<li class="breadcrumb-item"><a href="?page=karyawan">Modul Pelanggan</a></li>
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
                                        <h5>Form Karyawan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <form action="?page=karyawan/tambah" method="POST" onsubmit="return validateForm()">
    
    <div class="mb-3">
        <label class="form-label" for="nama">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="jabatan">Jabatan</label>
        <input type="text" class="form-control" id="jabatan" name="jabatan" required>
    </div>

    <div class="mb-3">
        <label class="form-label" for="divisi">Divisi</label>
        <input type="text" class="form-control" id="divisi" name="divisi">
    </div>

    <div class="mb-3">
        <label class="form-label" for="gaji">Gaji</label>
        <input type="number" class="form-control" id="gaji" name="gaji">
    </div>

    <div class="mb-3">
        <label class="form-label" for="alamat">Alamat</label>
        <textarea class="form-control" id="alamat" name="alamat" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label" for="telepon">No Telepon</label>
        <input type="text" class="form-control" id="telepon" name="telepon" required>
    </div>

    <button type="submit" name="simpan" class="btn btn-primary mb-4">Submit</button>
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