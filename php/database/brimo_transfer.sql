-- Database Eksperimen A (PRD Only)
-- Impor file ini di phpMyAdmin (tab Import) atau lewat:
--   mysql -u root < database/brimo_transfer.sql
-- Semua nama dan nomor rekening fiktif. Tidak ada data bank sungguhan.

CREATE DATABASE IF NOT EXISTS brimo_transfer CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE brimo_transfer;

DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS rekening;

-- Rekening tujuan yang dikenal sistem (dipakai untuk menampilkan nama penerima).
CREATE TABLE rekening (
  nomor      VARCHAR(16)  NOT NULL PRIMARY KEY,
  nama       VARCHAR(60)  NOT NULL,
  bank       VARCHAR(40)  NOT NULL,
  jenis      ENUM('bri','bank') NOT NULL DEFAULT 'bri',
  tersimpan  TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = tampil di daftar penerima tersimpan',
  urutan     INT          NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Riwayat transaksi transfer (simulasi).
CREATE TABLE transaksi (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  ref            VARCHAR(20)  NOT NULL UNIQUE,
  nomor_rekening VARCHAR(16)  NOT NULL,
  nama_penerima  VARCHAR(60)  NOT NULL,
  bank           VARCHAR(40)  NOT NULL,
  jenis          ENUM('bri','bank') NOT NULL DEFAULT 'bri',
  nominal        INT          NOT NULL CHECK (nominal >= 10000),
  biaya          INT          NOT NULL DEFAULT 0,
  keterangan     VARCHAR(40)  NULL,
  status         ENUM('Berhasil','Diproses') NOT NULL,
  waktu_tampil   VARCHAR(40)  NOT NULL,
  dibuat_pada    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO rekening (nomor, nama, bank, jenis, tersimpan, urutan) VALUES
  ('123456789012345', 'ANDI PRATAMA', 'Bank BRI', 'bri', 1, 1),
  ('9876543210987', 'SITI RAHMAWATI', 'Bank Mandiri', 'bank', 1, 2),
  ('555500001111222', 'BUDI SANTOSO', 'Bank BRI', 'bri', 1, 3);

INSERT INTO transaksi (ref, nomor_rekening, nama_penerima, bank, jenis, nominal, biaya, keterangan, status, waktu_tampil, dibuat_pada) VALUES
  ('TRF-0000000412', '9876543210987', 'SITI RAHMAWATI', 'Bank Mandiri', 'bank', 150000, 2500, 'Bayar kos', 'Berhasil', '20 Nov 2026, 14:05', '2026-11-20 14:05:00'),
  ('TRF-0000000398', '555500001111222', 'BUDI SANTOSO', 'Bank BRI', 'bri', 75000, 0, 'Iuran', 'Berhasil', '15 Nov 2026, 09:12', '2026-11-15 09:12:00');
