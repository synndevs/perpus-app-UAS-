CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
);
CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  kategori VARCHAR(50) NOT NULL,
  stok INT UNSIGNED NOT NULL DEFAULT 0
);
INSERT INTO users (nama,email,password_hash,role) VALUES
('Administrator','admin@demo.com','$2y$10$20jWiEkgYK4mEo6ayq.LWukjO4qrxKWqmcV/BuodsIoD8Z0WJlqqu','admin'),
('User Demo','user@demo.com','$2y$10$V4JtCRnHzexFQQEEqIHSG.XpivTTPMeSVzhx0q6M5SGAug42t5aSy','user');
INSERT INTO buku (judul,penulis,kategori,stok) VALUES
('Laskar Pelangi','Andrea Hirata','Novel',5),
('Bumi','Tere Liye','Novel',3),
('Negeri 5 Menara','Ahmad Fuadi','Novel',4),
('Clean Code','Robert C. Martin','Teknologi',2),
('The Pragmatic Programmer','Andrew Hunt','Teknologi',1),
('Refactoring','Martin Fowler','Teknologi',2),
('Sapiens','Yuval Noah Harari','Sejarah',3),
('Sejarah Indonesia Modern','M.C. Ricklefs','Sejarah',2);
