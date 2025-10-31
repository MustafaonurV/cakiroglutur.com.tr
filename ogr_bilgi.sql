-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 30 Haz 2025, 14:45:23
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `ogr_bilgi`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tbl_foto_galeri`
--

CREATE TABLE `tbl_foto_galeri` (
  `sira` int(11) NOT NULL,
  `gorsel` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `tbl_foto_galeri`
--

INSERT INTO `tbl_foto_galeri` (`sira`, `gorsel`) VALUES
(45, '67f7e8df2b11c.png'),
(46, '67f7e8e4e2620.png'),
(47, '67f7e8ea61f7d.png'),
(51, '67f9100099b07.png');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tbl_galeri_baslik`
--

CREATE TABLE `tbl_galeri_baslik` (
  `sira` int(11) NOT NULL,
  `kucuk_baslik` varchar(50) NOT NULL,
  `buyuk_baslik` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `tbl_galeri_baslik`
--

INSERT INTO `tbl_galeri_baslik` (`sira`, `kucuk_baslik`, `buyuk_baslik`) VALUES
(1, 'DENİZLİ', 'ÇAKIROĞLU TUR');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tbl_hakkimizda`
--

CREATE TABLE `tbl_hakkimizda` (
  `sira` int(11) NOT NULL,
  `baslik` varchar(50) NOT NULL,
  `baslik_metin` text NOT NULL,
  `baslik_iki` varchar(50) NOT NULL,
  `baslik_iki_metin` text NOT NULL,
  `baslik_uc` varchar(50) NOT NULL,
  `baslik_uc_metin` text NOT NULL,
  `resim` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `tbl_hakkimizda`
--

INSERT INTO `tbl_hakkimizda` (`sira`, `baslik`, `baslik_metin`, `baslik_iki`, `baslik_iki_metin`, `baslik_uc`, `baslik_uc_metin`, `resim`) VALUES
(13, 'Biz Kimiz?', 'Çakıroğlu Tur olarak, müşterilerimize güvenli, konforlu ve zamanında ulaşım hizmetleri sunmaktayız. Profesyonel ekibimiz ve modern araç filomuz ile her zaman yanınızdayız.', 'Misyonumuz', 'Müşterilerimize en yüksek kalitede ulaşım hizmeti sunmak, güvenli ve konforlu yolculuklar sağlamak.', 'Vizyonumuz', 'Ulaşım sektöründe lider bir marka olmak ve müşteri memnuniyetini en üst düzeyde tutmak.', '67f7da774b780.png');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tbl_hizmet`
--

CREATE TABLE `tbl_hizmet` (
  `sira` int(11) NOT NULL,
  `hizmet_adi` varchar(50) NOT NULL,
  `hizmet_aciklama` text NOT NULL,
  `hizmet_ikon` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `tbl_hizmet`
--

INSERT INTO `tbl_hizmet` (`sira`, `hizmet_adi`, `hizmet_aciklama`, `hizmet_ikon`) VALUES
(24, 'Okul Servisi', 'Öğrencilerimizin güvenli ve konforlu bir şekilde okullarına ulaşmalarını sağlıyoruz. Her zaman zamanında ve güvenli taşımacılık hizmeti sunuyoruz.', 'icons-main/icons/backpack2-fill.png'),
(25, 'Personel Servisi', 'Çalışanlarınızın iş yerlerine güvenli ve zamanında ulaşmalarını sağlıyoruz. Konforlu ve güvenli personel taşımacılığı hizmeti sunuyoruz.', 'icons-main/icons/person-fill.png'),
(26, 'Gezi Tur Servisi', 'Şehir içi ve şehir dışı gezi turlarınız için güvenli ve konforlu ulaşım hizmeti sunuyoruz. Keyifli ve rahat bir gezi deneyimi yaşayın.', 'icons-main/icons/bus-front-fill.png'),
(27, 'Şehir Dışı Tur Servisi', 'Denizli ve çevresindeki tarihi ve turistik mekanlara uygun fiyat ve konfor avantajıyla geziler düzenliyoruz. Her zaman yanınızdayız.', 'icons-main/icons/pin-map-fill.png');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tbl_iletisim`
--

CREATE TABLE `tbl_iletisim` (
  `sira` int(11) NOT NULL,
  `tel_no` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `tbl_iletisim`
--

INSERT INTO `tbl_iletisim` (`sira`, `tel_no`) VALUES
(2, '5337131620');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tbl_kullanici`
--

CREATE TABLE `tbl_kullanici` (
  `sira` int(11) NOT NULL,
  `isim` varchar(50) NOT NULL,
  `k_ad` varchar(50) NOT NULL,
  `k_sifre` varchar(50) NOT NULL,
  `yetki` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `tbl_kullanici`
--

INSERT INTO `tbl_kullanici` (`sira`, `isim`, `k_ad`, `k_sifre`, `yetki`) VALUES
(1, 'Mustafa Önür', 'mustafa', '1234', 'yonetici');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tbl_slider`
--

CREATE TABLE `tbl_slider` (
  `sira` int(11) NOT NULL,
  `ust_yazi` varchar(150) NOT NULL,
  `alt_yazi` varchar(150) NOT NULL,
  `fotograf` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `tbl_slider`
--

INSERT INTO `tbl_slider` (`sira`, `ust_yazi`, `alt_yazi`, `fotograf`) VALUES
(15, 'ÇAKIROĞLU TUR', 'Zamanında, güvenli ve konforlu.', '67f7d9ec7d2ea.png'),
(16, 'ÇAKIROĞLU TUR', 'Güvenli yolculuk, huzurlu günler.', '67f7da23e38fd.png'),
(17, 'ÇAKIROĞLU TUR', 'Güven taşır, kalite sunarız.', '67f7da3e13299.png');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `tbl_foto_galeri`
--
ALTER TABLE `tbl_foto_galeri`
  ADD PRIMARY KEY (`sira`);

--
-- Tablo için indeksler `tbl_galeri_baslik`
--
ALTER TABLE `tbl_galeri_baslik`
  ADD PRIMARY KEY (`sira`);

--
-- Tablo için indeksler `tbl_hakkimizda`
--
ALTER TABLE `tbl_hakkimizda`
  ADD PRIMARY KEY (`sira`);

--
-- Tablo için indeksler `tbl_hizmet`
--
ALTER TABLE `tbl_hizmet`
  ADD PRIMARY KEY (`sira`);

--
-- Tablo için indeksler `tbl_iletisim`
--
ALTER TABLE `tbl_iletisim`
  ADD PRIMARY KEY (`sira`);

--
-- Tablo için indeksler `tbl_kullanici`
--
ALTER TABLE `tbl_kullanici`
  ADD PRIMARY KEY (`sira`);

--
-- Tablo için indeksler `tbl_slider`
--
ALTER TABLE `tbl_slider`
  ADD PRIMARY KEY (`sira`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `tbl_foto_galeri`
--
ALTER TABLE `tbl_foto_galeri`
  MODIFY `sira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- Tablo için AUTO_INCREMENT değeri `tbl_galeri_baslik`
--
ALTER TABLE `tbl_galeri_baslik`
  MODIFY `sira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `tbl_hakkimizda`
--
ALTER TABLE `tbl_hakkimizda`
  MODIFY `sira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Tablo için AUTO_INCREMENT değeri `tbl_hizmet`
--
ALTER TABLE `tbl_hizmet`
  MODIFY `sira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Tablo için AUTO_INCREMENT değeri `tbl_iletisim`
--
ALTER TABLE `tbl_iletisim`
  MODIFY `sira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `tbl_kullanici`
--
ALTER TABLE `tbl_kullanici`
  MODIFY `sira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Tablo için AUTO_INCREMENT değeri `tbl_slider`
--
ALTER TABLE `tbl_slider`
  MODIFY `sira` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
