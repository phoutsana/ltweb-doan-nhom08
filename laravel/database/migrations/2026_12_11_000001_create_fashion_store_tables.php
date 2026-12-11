<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Preserve the original Fashion Store schema and named constraints.
        // All statements use the active Laravel database connection.

        DB::statement(<<<'SQL'
CREATE TABLE nguoi_dung (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    ho_ten VARCHAR(100) NOT NULL,
    vai_tro VARCHAR(20) NOT NULL DEFAULT 'khach_hang',
    trang_thai VARCHAR(20) NOT NULL DEFAULT 'hoat_dong',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_nguoi_dung_vai_tro
        CHECK (vai_tro IN ('quan_tri', 'khach_hang')),
    CONSTRAINT chk_nguoi_dung_trang_thai
        CHECK (trang_thai IN ('hoat_dong', 'bi_khoa'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE danh_muc (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    anh VARCHAR(255) DEFAULT NULL,
    trang_thai TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE san_pham (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    danh_muc_id INT UNSIGNED NOT NULL,
    ten VARCHAR(200) NOT NULL,
    gia INT UNSIGNED NOT NULL,
    ton_kho INT UNSIGNED NOT NULL DEFAULT 0,
    anh VARCHAR(255) DEFAULT NULL,
    mau_sac VARCHAR(100) DEFAULT 'Đen, Trắng',
    kich_thuoc VARCHAR(100) DEFAULT 'M, L, XL',
    video VARCHAR(255) DEFAULT '',
    mo_ta TEXT DEFAULT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_san_pham_gia CHECK (gia >= 1000),
    CONSTRAINT fk_san_pham_danh_muc
        FOREIGN KEY (danh_muc_id)
        REFERENCES danh_muc(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_san_pham_danh_muc (danh_muc_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE san_pham_bien_the (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT UNSIGNED NOT NULL,
    ma_sku VARCHAR(60) DEFAULT NULL,
    mau_sac VARCHAR(60) NOT NULL,
    kich_thuoc VARCHAR(40) NOT NULL,
    gia INT UNSIGNED NOT NULL,
    ton_kho INT UNSIGNED NOT NULL DEFAULT 0,
    anh_bien_the VARCHAR(255) DEFAULT NULL,
    trang_thai TINYINT(1) NOT NULL DEFAULT 1,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_bien_the_sp_mau_co (san_pham_id, mau_sac, kich_thuoc),
    CONSTRAINT chk_bien_the_gia CHECK (gia >= 1000),
    CONSTRAINT fk_bien_the_san_pham
        FOREIGN KEY (san_pham_id)
        REFERENCES san_pham(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_bien_the_san_pham (san_pham_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE anh_san_pham (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT UNSIGNED NOT NULL,
    mau_sac VARCHAR(60) DEFAULT NULL,
    duong_dan_anh VARCHAR(255) NOT NULL,
    la_anh_chinh TINYINT(1) NOT NULL DEFAULT 0,
    thu_tu INT UNSIGNED NOT NULL DEFAULT 0,

    CONSTRAINT fk_anh_sp_san_pham
        FOREIGN KEY (san_pham_id)
        REFERENCES san_pham(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_anh_sp_san_pham (san_pham_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE san_pham_yeu_thich (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nguoi_dung_id INT UNSIGNED NOT NULL,
    san_pham_id INT UNSIGNED NOT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_yeu_thich_user_sp (nguoi_dung_id, san_pham_id),
    CONSTRAINT fk_yt_nguoi_dung
        FOREIGN KEY (nguoi_dung_id)
        REFERENCES nguoi_dung(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_yt_san_pham
        FOREIGN KEY (san_pham_id)
        REFERENCES san_pham(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_yt_nguoi_dung (nguoi_dung_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE don_hang (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_don VARCHAR(40) DEFAULT NULL,
    nguoi_dung_id INT UNSIGNED NOT NULL,
    tong_tien INT UNSIGNED NOT NULL DEFAULT 0,
    phuong_thuc_tt VARCHAR(30) NOT NULL DEFAULT 'cod',
    trang_thai VARCHAR(50) NOT NULL DEFAULT 'moi',
    thoi_diem_giu_den DATETIME DEFAULT NULL,
    ngay_dat DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_cap_nhat DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_don_hang_nguoi_dung
        FOREIGN KEY (nguoi_dung_id)
        REFERENCES nguoi_dung(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_don_hang_nguoi_dung (nguoi_dung_id),
    INDEX idx_don_hang_trang_thai_giu (trang_thai, thoi_diem_giu_den)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE thong_tin_giao_hang (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    don_hang_id INT UNSIGNED NOT NULL,
    ho_ten_nhan VARCHAR(120) NOT NULL,
    sdt_nhan VARCHAR(20) NOT NULL,
    dia_chi_nhan VARCHAR(255) NOT NULL,
    ghi_chu VARCHAR(500) DEFAULT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_ttgh_don_hang (don_hang_id),
    CONSTRAINT fk_ttgh_don_hang
        FOREIGN KEY (don_hang_id)
        REFERENCES don_hang(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE chi_tiet_don (
    don_hang_id INT UNSIGNED NOT NULL,
    san_pham_id INT UNSIGNED NOT NULL,
    bien_the_id INT UNSIGNED NOT NULL DEFAULT 0,
    mau_sac VARCHAR(60) DEFAULT NULL,
    kich_thuoc VARCHAR(40) DEFAULT NULL,
    so_luong SMALLINT UNSIGNED NOT NULL,
    don_gia INT UNSIGNED NOT NULL,

    PRIMARY KEY (don_hang_id, san_pham_id, bien_the_id),

    CONSTRAINT chk_chi_tiet_so_luong
        CHECK (so_luong > 0),

    CONSTRAINT fk_chi_tiet_don_don_hang
        FOREIGN KEY (don_hang_id)
        REFERENCES don_hang(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_chi_tiet_don_san_pham
        FOREIGN KEY (san_pham_id)
        REFERENCES san_pham(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_chi_tiet_san_pham (san_pham_id),
    INDEX idx_chi_tiet_bien_the (bien_the_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE giao_dich_thanh_toan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    don_hang_id INT UNSIGNED NOT NULL,
    cong_thanh_toan VARCHAR(40) NOT NULL DEFAULT 'vnpay_sandbox',
    ma_tham_chieu VARCHAR(100) NOT NULL,
    ma_giao_dich_cong VARCHAR(100) DEFAULT NULL,
    so_tien INT UNSIGNED NOT NULL,
    trang_thai VARCHAR(30) NOT NULL DEFAULT 'cho_thanh_toan',
    ma_phan_hoi VARCHAR(20) DEFAULT NULL,
    chu_ky_hop_le TINYINT(1) DEFAULT NULL,
    nguon_cap_nhat VARCHAR(20) DEFAULT NULL,
    du_lieu_raw TEXT DEFAULT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_xu_ly DATETIME DEFAULT NULL,

    UNIQUE KEY uq_gd_tt_ma_tham_chieu (ma_tham_chieu),
    CONSTRAINT fk_gd_tt_don_hang
        FOREIGN KEY (don_hang_id)
        REFERENCES don_hang(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_gd_tt_don_hang (don_hang_id),
    INDEX idx_gd_tt_ma_tham_chieu (ma_tham_chieu)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE yeu_cau_doi_tra (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    don_hang_id INT UNSIGNED NOT NULL,
    nguoi_dung_id INT UNSIGNED NOT NULL,
    san_pham_id INT UNSIGNED NOT NULL,
    bien_the_id INT UNSIGNED NOT NULL DEFAULT 0,
    loai_yeu_cau VARCHAR(20) NOT NULL DEFAULT 'doi_hang',
    so_luong SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    ly_do TEXT NOT NULL,
    trang_thai VARCHAR(30) NOT NULL DEFAULT 'cho_duyet',
    ghi_chu_admin TEXT DEFAULT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ngay_xu_ly DATETIME DEFAULT NULL,

    CONSTRAINT chk_doi_tra_so_luong CHECK (so_luong > 0),
    CONSTRAINT fk_doi_tra_don_hang
        FOREIGN KEY (don_hang_id)
        REFERENCES don_hang(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_doi_tra_nguoi_dung
        FOREIGN KEY (nguoi_dung_id)
        REFERENCES nguoi_dung(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    INDEX idx_doi_tra_don_hang (don_hang_id),
    INDEX idx_doi_tra_nguoi_dung (nguoi_dung_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE lich_su_kho (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT UNSIGNED NOT NULL,
    bien_the_id INT UNSIGNED NOT NULL DEFAULT 0,
    loai_giao_dich VARCHAR(30) NOT NULL,
    so_luong_thay_doi INT NOT NULL,
    ton_kho_sau INT UNSIGNED NOT NULL DEFAULT 0,
    ghi_chu VARCHAR(255) DEFAULT NULL,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_lsk_san_pham
        FOREIGN KEY (san_pham_id)
        REFERENCES san_pham(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_lsk_bien_the (bien_the_id),
    INDEX idx_lsk_ngay_tao (ngay_tao)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE danh_gia_san_pham (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    san_pham_id INT UNSIGNED NOT NULL,
    nguoi_dung_id INT UNSIGNED NOT NULL,
    so_sao TINYINT UNSIGNED NOT NULL,
    nhan_xet TEXT NOT NULL,
    trang_thai VARCHAR(20) NOT NULL DEFAULT 'hien_thi',
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_dg_so_sao CHECK (so_sao BETWEEN 1 AND 5),
    CONSTRAINT chk_dg_trang_thai CHECK (trang_thai IN ('hien_thi', 'an_vi_pham')),
    CONSTRAINT fk_dg_san_pham
        FOREIGN KEY (san_pham_id)
        REFERENCES san_pham(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_dg_nguoi_dung
        FOREIGN KEY (nguoi_dung_id)
        REFERENCES nguoi_dung(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_dg_san_pham (san_pham_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE lien_he (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    sdt VARCHAR(20) DEFAULT NULL,
    chu_de VARCHAR(100) DEFAULT NULL,
    noi_dung TEXT NOT NULL,
    anh VARCHAR(255) DEFAULT NULL,
    ngay_gui DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    da_doc TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE thanh_vien (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ma_sv VARCHAR(50) NOT NULL UNIQUE,
    ho_ten VARCHAR(100) NOT NULL,
    vai_tro_nhom VARCHAR(100) DEFAULT NULL,
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_luu_but (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    ten VARCHAR(100) DEFAULT NULL,
    loi_nhan TEXT DEFAULT NULL,
    ten_nguoi_gui VARCHAR(100) DEFAULT NULL,
    noi_dung TEXT DEFAULT NULL,
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
    thoi_gian DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tv_luubut
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE,
    INDEX idx_tv_luu_but_masv (masv)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_du_an (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    ten_du_an VARCHAR(200) NOT NULL,
    mo_ta TEXT DEFAULT NULL,
    cong_nghe VARCHAR(100) DEFAULT NULL,
    link_demo VARCHAR(255) DEFAULT NULL,
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tv_duan
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE,
    INDEX idx_tv_du_an_masv (masv)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_thoi_khoa_bieu (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    thu TINYINT UNSIGNED NOT NULL,
    buoi_sang VARCHAR(200) NOT NULL,
    buoi_chieu VARCHAR(200) NOT NULL,

    CONSTRAINT uq_tkb_masv_thu
        UNIQUE (masv, thu),

    CONSTRAINT chk_tkb_thu
        CHECK (thu BETWEEN 2 AND 6),

    CONSTRAINT fk_tkb_thanh_vien
        FOREIGN KEY (masv)
        REFERENCES thanh_vien(ma_sv)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_ky_nang (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    tieu_de VARCHAR(200) NOT NULL,
    mo_ta TEXT DEFAULT NULL,
    muc VARCHAR(50) NOT NULL,
    CONSTRAINT fk_tv_ky_nang_thanh_vien
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_diem_hoc_phan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    diem_a1 DECIMAL(3,1) NOT NULL,
    diem_a2 DECIMAL(3,1) NOT NULL,
    diem_a3 DECIMAL(3,1) NOT NULL,
    diem_tong_ket DECIMAL(3,1) NOT NULL,
    ngay_tinh DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tv_diem_thanh_vien
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_danh_gia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    nguoi_gui VARCHAR(50) NOT NULL,
    so_sao INT NOT NULL,
    nhan_xet TEXT NOT NULL,
    thoi_gian DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_danhgia_thanhvien
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_muc_tieu (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    noi_dung VARCHAR(120) NOT NULL,
    hoan_thanh TINYINT(1) NOT NULL DEFAULT 0,
    ngay_tao DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_chu_muc_tieu_masv (masv),
    CONSTRAINT fk_chu_muc_tieu
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE,
    CONSTRAINT ck_chu_muc_tieu_dodai
        CHECK (CHAR_LENGTH(TRIM(noi_dung)) BETWEEN 3 AND 120),
    CONSTRAINT ck_chu_muc_tieu_trangthai
        CHECK (hoan_thanh IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_cau_hoi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    ma_cau VARCHAR(10) NOT NULL,
    noi_dung VARCHAR(255) NOT NULL,
    lua_chon_a VARCHAR(255) NOT NULL,
    lua_chon_b VARCHAR(255) NOT NULL,
    lua_chon_c VARCHAR(255) NOT NULL,
    dap_an CHAR(1) NOT NULL,
    giai_thich TEXT NOT NULL,
    UNIQUE KEY uq_chu_cauhoi (masv, ma_cau),
    CONSTRAINT fk_chu_cauhoi
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE,
    CONSTRAINT ck_chu_cauhoi_dapan
        CHECK (dap_an IN ('a', 'b', 'c'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );

        DB::statement(<<<'SQL'
CREATE TABLE tv_ket_qua_trac_nghiem (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    masv VARCHAR(50) NOT NULL,
    so_cau_dung TINYINT UNSIGNED NOT NULL,
    tong_cau TINYINT UNSIGNED NOT NULL,
    ngay_lam DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_chu_ketqua (masv, ngay_lam),
    CONSTRAINT fk_chu_ketqua
        FOREIGN KEY (masv) REFERENCES thanh_vien(ma_sv) ON DELETE CASCADE,
    CONSTRAINT ck_chu_ketqua
        CHECK (tong_cau > 0 AND so_cau_dung <= tong_cau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL
        );
    }

    public function down(): void
    {
        // Drop dependent tables before their referenced tables.
        Schema::dropIfExists('tv_ket_qua_trac_nghiem');
        Schema::dropIfExists('tv_cau_hoi');
        Schema::dropIfExists('tv_muc_tieu');
        Schema::dropIfExists('tv_danh_gia');
        Schema::dropIfExists('tv_diem_hoc_phan');
        Schema::dropIfExists('tv_ky_nang');
        Schema::dropIfExists('tv_thoi_khoa_bieu');
        Schema::dropIfExists('tv_du_an');
        Schema::dropIfExists('tv_luu_but');
        Schema::dropIfExists('thanh_vien');
        Schema::dropIfExists('lien_he');
        Schema::dropIfExists('danh_gia_san_pham');
        Schema::dropIfExists('lich_su_kho');
        Schema::dropIfExists('yeu_cau_doi_tra');
        Schema::dropIfExists('giao_dich_thanh_toan');
        Schema::dropIfExists('chi_tiet_don');
        Schema::dropIfExists('thong_tin_giao_hang');
        Schema::dropIfExists('don_hang');
        Schema::dropIfExists('san_pham_yeu_thich');
        Schema::dropIfExists('anh_san_pham');
        Schema::dropIfExists('san_pham_bien_the');
        Schema::dropIfExists('san_pham');
        Schema::dropIfExists('danh_muc');
        Schema::dropIfExists('nguoi_dung');
    }
};
