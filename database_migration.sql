-- =====================================================
-- MIGRATION: Menambahkan tabel asesmen dan update lapor
-- =====================================================

-- 1. Update tabel lapor (tambah kolom status jika belum ada)
ALTER TABLE lapor 
ADD COLUMN IF NOT EXISTS status VARCHAR(50) DEFAULT 'Diterima';

-- 2. Buat tabel asesmen untuk menyimpan hasil asesmen
CREATE TABLE IF NOT EXISTS asesmen (
    id_asesmen INT PRIMARY KEY AUTO_INCREMENT,
    id_lapor INT NOT NULL,
    q1 ENUM('ya', 'tidak') NOT NULL,
    q2 ENUM('ya', 'tidak') NOT NULL,
    q3 ENUM('ya', 'tidak') NOT NULL,
    q4 ENUM('ya', 'tidak') NOT NULL,
    q5 ENUM('ya', 'tidak') NOT NULL,
    skor_risiko INT DEFAULT 0,
    tingkat_risiko VARCHAR(50) DEFAULT 'Rendah',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_lapor) REFERENCES lapor(id_lapor) ON DELETE CASCADE
);

-- 3. Jika ingin menambahkan kolom tingkat_risiko di lapor untuk quick access
ALTER TABLE lapor 
ADD COLUMN IF NOT EXISTS tingkat_risiko VARCHAR(50) DEFAULT 'Rendah';

-- 4. Set default status untuk laporan existing (opsional)
UPDATE lapor SET status = 'Diterima' WHERE status IS NULL;
