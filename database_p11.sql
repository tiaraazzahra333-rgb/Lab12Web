-- Upgrade database Praktikum 10 ke Praktikum 11 (import sekali)
USE latihan_oop;
ALTER TABLE users
  ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) NULL,
  ADD COLUMN IF NOT EXISTS role VARCHAR(20) NOT NULL DEFAULT 'user';
-- akun uji lama dari Praktikum 10 tidak punya password, jadi dihapus
DELETE FROM users WHERE password_hash IS NULL;
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
