-- Users Dummy (password: admin@pasarkampus.local = pasarkampus123, others = 123456789)
INSERT INTO users ("email", "password", "role")
VALUES
('admin@pasarkampus.local', '$2y$10$bygWf7r/TDEp8SxIdSNXJ.xjuMKSgzzRnCbZ.XeAV47dwnT4XKUcy', 'admin');

-- Category Dummy
INSERT INTO categories 
("category_name")
VALUES
('Buku'),
('ATK'),
('Elektronik'),
('Perlengkapan Kos'),
('Pakaian'),
('Lainnya');

-- Campus Dummy (Kota Malang)
INSERT INTO campuses ("campus_name")
VALUES
('Universitas Brawijaya'),
('Universitas Negeri Malang'),
('Universitas Islam Negeri Maulana Malik Ibrahim Malang'),
('Politeknik Negeri Malang'),
('Politeknik Kesehatan Kemenkes Malang'),
('Universitas Muhammadiyah Malang'),
('Universitas Islam Malang'),
('Universitas Merdeka Malang'),
('Universitas Widyagama Malang'),
('Universitas PGRI Kanjuruhan Malang'),
('Universitas Ma Chung'),
('Universitas Gajayana Malang'),
('Universitas Wisnuwardhana Malang'),
('Universitas Tribhuwana Tunggadewi'),
('Universitas Nahdlatul Ulama Malang'),
('STIKI Malang');
