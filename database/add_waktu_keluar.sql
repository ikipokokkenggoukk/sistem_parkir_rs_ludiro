-- Jalankan sekali pada database yang sudah ada.
ALTER TABLE `transaksi`
  ADD COLUMN `waktu_keluar` datetime DEFAULT NULL AFTER `waktu_masuk`;
