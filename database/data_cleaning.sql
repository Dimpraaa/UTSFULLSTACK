-- ================================================================
-- DATA CLEANING QUERY - MySQL (Laragon)
-- ================================================================
-- Database: 411231134_dimasbaktipratama
-- Tabel sumber: raw_penjualans (staging, semua kolom VARCHAR)
-- Tabel tujuan: penjualans (bersih, kolom sudah typed)
--
-- Cara pakai:
--   1. Import data Excel ke tabel raw_penjualans terlebih dahulu
--   2. Jalankan query ini di HeidiSQL / phpMyAdmin
--   3. Data bersih akan masuk ke tabel penjualans
-- ================================================================

USE `411231134_dimasbaktipratama`;

-- ================================================================
-- PERSIAPAN: Buat tabel staging jika belum ada
-- Semua kolom VARCHAR agar bisa menampung data kotor dari Excel
-- ================================================================
CREATE TABLE IF NOT EXISTS `raw_penjualans` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `tanggal` VARCHAR(255) NULL,
    `produk` VARCHAR(255) NULL,
    `kategori` VARCHAR(255) NULL,
    `jumlah` VARCHAR(255) NULL,
    `harga` VARCHAR(255) NULL,
    `total` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ================================================================
-- STEP 1: Bersihkan kolom HARGA
-- ================================================================
UPDATE `raw_penjualans`
SET `harga` = CASE
    WHEN LOWER(TRIM(COALESCE(`harga`, ''))) IN ('null', '(null)', '', '-') THEN '0'
    ELSE TRIM(`harga`)
END;


-- ================================================================
-- STEP 2: Tebak PRODUK dari HARGA jika produk kosong/null
-- ================================================================
UPDATE `raw_penjualans`
SET `produk` = CASE
    WHEN CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) = 5000    THEN 'Pulpen'
    WHEN CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) = 75000   THEN 'Buku'
    WHEN CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) = 100000  THEN 'Mouse'
    WHEN CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) = 200000  THEN 'Tas'
    WHEN CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) = 250000  THEN 'Keyboard'
    WHEN CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) = 300000  THEN 'Headset'
    WHEN CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) = 8000000 THEN 'Laptop'
    ELSE `produk`
END
WHERE LOWER(TRIM(COALESCE(`produk`, ''))) IN ('null', '(null)', '-', '');

DELETE FROM `raw_penjualans`
WHERE LOWER(TRIM(COALESCE(`produk`, ''))) IN ('null', '(null)', '-', '');


-- ================================================================
-- STEP 3: Tentukan KATEGORI dari PRODUK jika kategori kosong/null
-- ================================================================
UPDATE `raw_penjualans`
SET `kategori` = CASE
    WHEN LOWER(TRIM(`produk`)) LIKE '%buku%'     THEN 'Edukasi'
    WHEN LOWER(TRIM(`produk`)) LIKE '%tas%'      THEN 'Aksesoris'
    WHEN LOWER(TRIM(`produk`)) LIKE '%pulpen%'   THEN 'ATK'
    WHEN LOWER(TRIM(`produk`)) LIKE '%mouse%'    THEN 'Elektronik'
    WHEN LOWER(TRIM(`produk`)) LIKE '%headset%'  THEN 'Elektronik'
    WHEN LOWER(TRIM(`produk`)) LIKE '%keyboard%' THEN 'Elektronik'
    WHEN LOWER(TRIM(`produk`)) LIKE '%laptop%'   THEN 'Elektronik'
    ELSE 'Lain-lain'
END
WHERE LOWER(TRIM(COALESCE(`kategori`, ''))) IN ('null', '(null)', '-', '');


-- ================================================================
-- STEP 4: Format KATEGORI - ucwords(strtolower), ATK tetap uppercase
-- ================================================================
UPDATE `raw_penjualans`
SET `kategori` = CASE
    WHEN UPPER(TRIM(`kategori`)) = 'ATK' THEN 'ATK'
    ELSE CONCAT(
        UPPER(SUBSTRING(LOWER(TRIM(`kategori`)), 1, 1)),
        LOWER(SUBSTRING(TRIM(`kategori`), 2))
    )
END;

-- ================================================================
-- STEP 5: Format PRODUK - ucwords(strtolower)
-- ================================================================
UPDATE `raw_penjualans`
SET `produk` = CONCAT(
    UPPER(SUBSTRING(LOWER(TRIM(`produk`)), 1, 1)),
    LOWER(SUBSTRING(TRIM(`produk`), 2))
);

-- ================================================================
-- STEP 6: Bersihkan kolom JUMLAH
-- ================================================================
UPDATE `raw_penjualans`
SET `jumlah` = CASE
    WHEN LOWER(TRIM(COALESCE(`jumlah`, ''))) IN ('null', '(null)', '', '-') THEN '0'
    ELSE REGEXP_REPLACE(TRIM(`jumlah`), '[^0-9]', '')
END;

-- ================================================================
-- STEP 7: Bersihkan TANGGAL - tanggal invalid diganti tanggal
--         valid terdekat sebelumnya (berdasarkan urutan id)
-- ================================================================

-- Step 7a: Normalisasi tanggal invalid menjadi NULL menggunakan REGEXP
UPDATE `raw_penjualans`
SET `tanggal` = NULL
WHERE `tanggal` NOT REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}$' 
   OR `tanggal` IS NULL;

-- Step 7b: Isi tanggal NULL dengan tanggal valid terdekat sebelumnya
UPDATE `raw_penjualans` AS r
JOIN (
    SELECT 
        r1.`id`,
        COALESCE(
            (
                SELECT r2.`tanggal` 
                FROM `raw_penjualans` r2 
                WHERE r2.`id` < r1.`id` 
                  AND r2.`tanggal` IS NOT NULL 
                ORDER BY r2.`id` DESC 
                LIMIT 1
            ),
            CURDATE()
        ) AS tanggal_pengganti
    FROM `raw_penjualans` r1
    WHERE r1.`tanggal` IS NULL
) AS fix ON r.`id` = fix.`id`
SET r.`tanggal` = fix.tanggal_pengganti;

-- ================================================================
-- STEP 8: INSERT data bersih ke tabel PENJUALANS
-- ================================================================
INSERT INTO `penjualans` (`tanggal`, `produk`, `kategori`, `jumlah`, `harga`, `total`, `created_at`, `updated_at`)
SELECT 
    STR_TO_DATE(TRIM(`tanggal`), '%Y-%m-%d') AS `tanggal`,
    TRIM(`produk`) AS `produk`,
    TRIM(`kategori`) AS `kategori`,
    CAST(COALESCE(NULLIF(TRIM(`jumlah`), ''), '0') AS SIGNED) AS `jumlah`,
    CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) AS `harga`,
    CAST(COALESCE(NULLIF(TRIM(`jumlah`), ''), '0') AS SIGNED) * CAST(REGEXP_REPLACE(TRIM(`harga`), '[^0-9.]', '') AS DECIMAL(15,2)) AS `total`,
    NOW() AS `created_at`,
    NOW() AS `updated_at`
FROM `raw_penjualans`;

-- ================================================================
-- STEP 9: Bersihkan staging table setelah transfer selesai
-- ================================================================
TRUNCATE TABLE `raw_penjualans`;

-- ================================================================
-- SELESAI! Data sudah bersih di tabel penjualans.
-- ================================================================
-- Verifikasi hasil:
SELECT * FROM `penjualans` ORDER BY `tanggal` DESC LIMIT 20;