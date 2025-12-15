-- Kişisel Harcama Takip Uygulaması - MSSQL Veritabanı Şeması

-- Veritabanı Oluştur (SQL Server Management Studio'da çalıştırın)
IF NOT EXISTS (SELECT * FROM sys.databases WHERE name = 'kisisel_harcama_takip')
BEGIN
    CREATE DATABASE kisisel_harcama_takip
    COLLATE Turkish_CI_AS;
END
GO

USE kisisel_harcama_takip;
GO

-- Kullanıcılar Tablosu
IF OBJECT_ID('users', 'U') IS NOT NULL
    DROP TABLE users;
GO

CREATE TABLE users (
    id INT IDENTITY(1,1) PRIMARY KEY,
    ad NVARCHAR(100) NOT NULL,
    soyad NVARCHAR(100) NOT NULL,
    email NVARCHAR(150) UNIQUE NOT NULL,
    parola NVARCHAR(255) NOT NULL,
    kayit_tarihi DATETIME2 DEFAULT GETDATE()
);
GO

CREATE INDEX idx_email ON users(email);
GO

-- Kategoriler Tablosu
IF OBJECT_ID('categories', 'U') IS NOT NULL
    DROP TABLE categories;
GO

CREATE TABLE categories (
    id INT IDENTITY(1,1) PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_adi NVARCHAR(100) NOT NULL,
    tur NVARCHAR(10) NOT NULL CHECK (tur IN ('gelir', 'gider')),
    renk NVARCHAR(7) DEFAULT '#007bff',
    olusturma_tarihi DATETIME2 DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

CREATE INDEX idx_user_tur ON categories(user_id, tur);
GO

-- İşlemler Tablosu
IF OBJECT_ID('transactions', 'U') IS NOT NULL
    DROP TABLE transactions;
GO

CREATE TABLE transactions (
    id INT IDENTITY(1,1) PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_id INT NOT NULL,
    tur NVARCHAR(10) NOT NULL CHECK (tur IN ('gelir', 'gider')),
    tutar DECIMAL(10, 2) NOT NULL,
    tarih DATE NOT NULL,
    aciklama NVARCHAR(MAX),
    olusturma_tarihi DATETIME2 DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES categories(id)
);
GO

CREATE INDEX idx_user_tarih ON transactions(user_id, tarih);
CREATE INDEX idx_kategori ON transactions(kategori_id);
CREATE INDEX idx_tur ON transactions(tur);
GO

-- Varsayılan Kategoriler İçin Trigger
IF OBJECT_ID('trg_after_user_insert', 'TR') IS NOT NULL
    DROP TRIGGER trg_after_user_insert;
GO

CREATE TRIGGER trg_after_user_insert
ON users
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;
    
    DECLARE @user_id INT;
    SELECT @user_id = id FROM inserted;
    
    -- Varsayılan gelir kategorileri
    INSERT INTO categories (user_id, kategori_adi, tur, renk) VALUES
    (@user_id, N'Maaş', 'gelir', '#28a745'),
    (@user_id, N'Yatırım', 'gelir', '#17a2b8'),
    (@user_id, N'Diğer Gelir', 'gelir', '#6c757d');
    
    -- Varsayılan gider kategorileri
    INSERT INTO categories (user_id, kategori_adi, tur, renk) VALUES
    (@user_id, N'Yemek', 'gider', '#dc3545'),
    (@user_id, N'Ulaşım', 'gider', '#fd7e14'),
    (@user_id, N'Faturalar', 'gider', '#ffc107'),
    (@user_id, N'Alışveriş', 'gider', '#e83e8c'),
    (@user_id, N'Eğlence', 'gider', '#6f42c1'),
    (@user_id, N'Diğer Gider', 'gider', '#6c757d');
END;
GO
