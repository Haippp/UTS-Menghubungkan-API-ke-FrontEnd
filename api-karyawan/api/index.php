<?php
require '../config.php';
require '../models/Karyawan.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$request = explode('/', trim($_SERVER['PATH_INFO'],'/'));

if ($request[0] != 'karyawan') {
    echo json_encode(['message' => 'Endpoint tidak ditemukan']);
    exit;
}

$id = $request[1] ?? null;

switch ($method) {
 
    case 'GET':
        if ($id) {
            try {
                $data = Karyawan::find_one($id);
                echo json_encode($data->as_array());
            } catch (\Throwable $th) {
                echo json_encode(['message' => 'Id tidak ditemukan']);  
            }
        } else {
            $data = Karyawan::find_many();

            $result = [];
            foreach ($data as $item) {
                $result[] = $item->as_array();
            }

            echo json_encode($result);
        }
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);

        try {
            $karyawan = Model::factory('Karyawan')->create();
            $karyawan->nama = $input['nama'];
            $karyawan->jabatan = $input['jabatan'] ?? null;
            $karyawan->divisi = $input['divisi'] ?? null;
            $karyawan->gaji = $input['gaji'] ?? null;
            $karyawan->alamat = $input['alamat'] ?? null;
            $karyawan->no_telp = $input['no_telp'] ?? null;
            $karyawan->save();

        } catch (\Throwable $th){
            echo json_encode(['message' => 'Data nama tidak boleh kosong']);    
        }
        echo json_encode(['message' => 'Data berhasil ditambahkan']);
        break;

    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);

        $karyawan = Karyawan::find_one($id);
        if ($karyawan) {
            $karyawan->nama = $input['nama'] ?? $karyawan->nama;
            $karyawan->jabatan = $input['jabatan'] ?? $karyawan->jabatan;
            $karyawan->divisi = $input['divisi'] ?? $karyawan->divisi;
            $karyawan->gaji = $input['gaji'] ?? $karyawan->gaji;
            $karyawan->alamat = $input['alamat'] ?? $karyawan->alamat;
            $karyawan->no_telp = $input['no_telp'] ?? $karyawan->no_telp;
            $karyawan->save();

            echo json_encode(['message' => 'Data berhasil diupdate']);
        } else {
            echo json_encode(['message' => 'Data tidak ditemukan']);
        }
        break;

    case 'DELETE':
        $karyawan = Karyawan::find_one($id);
        if ($karyawan) {
            $karyawan->delete();
            echo json_encode(['message' => 'Data berhasil dihapus']);
        } else {
            echo json_encode(['message' => 'Data tidak ditemukan']);
        }
        break;

    default:
        echo json_encode(['message' => 'Method tidak didukung']);
}