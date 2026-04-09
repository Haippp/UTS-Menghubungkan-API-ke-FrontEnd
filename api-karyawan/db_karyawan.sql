CREATE DATABASE perusahaan;
USE perusahaan;

CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    jabatan VARCHAR(100),
    divisi VARCHAR(100),
    gaji INT,
    alamat TEXT,
    no_telp VARCHAR(20)
);