<?php

$API_KARYAWAN = 'http://localhost:8080/api/karyawan';
$get_karyawan = file_get_contents($API_KARYAWAN);
$listKaryawan = json_decode($get_karyawan);
// print_r($karyawan);

?>
<button onclick="alert('Saya Hadir Pak')">click me</button>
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
											<li class="breadcrumb-item"><a href="?page=pelanggan">Modul Pelanggan</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<!-- [ breadcrumb ] end -->
						<!-- [ Main Content ] start -->
						<div class="row">
                            <!-- [ basic-table ] start -->
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <div style="flex: auto; justify-content: space-between; display: flex; align-items: center;">
<h5>Data Pelanggan</h5>
<a href="?page=karyawan/tambah" class="btn btn-primary">Tambah Karyawan</a>
                                        </div>
                                        
                                        
                                    </div>
                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Nama</th>
                                                        <th>Jabatan</th>
                                                        <th>Divisi</th>
                                                        <th>Gaji</th>
                                                        <th>Alamat</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody style="color: white;">
                                                    <?php if(count($listKaryawan) > 0): ?>
                                                        <?php $no = 1; foreach($listKaryawan as $karyawan): ?>
                                                        <tr>
                                                            <td><?php echo $no++; ?></td>
                                                            <td><?php echo $karyawan->nama; ?></td>
                                                            <td><?php echo $karyawan->jabatan; ?></td>
                                                            <td><?php echo $karyawan->divisi; ?></td>
                                                            <td><?php echo "Rp. ".number_format(($karyawan->gaji) ?? "3000000"); ?></td>
                                                            <td><?php echo $karyawan->alamat; ?></td>
                                                            <td>
                                                                <a href="?page=karyawan/edit&id=<?php echo $karyawan->id; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                                <a href="?page=karyawan/delete&id=<?php echo $karyawan->id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                                            </td>
                                                        </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center">Tidak ada data pelanggan</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ basic-table ] end -->
                      
                            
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