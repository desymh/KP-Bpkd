<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data - BPKD</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <main class="main-content">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2 style="margin-bottom: 20px; color: #1e3a8a;">➕ Tambah Data Booking Baru</h2>
            <hr style="border: 0; border-top: 1px solid #eee; margin-bottom: 25px;">
            
            <form action="proses_tambah.php" method="POST">
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: 600; color: #475569;">Kode Booking</label>
                    <input type="text" name="kode_booking" placeholder="Masukkan Kode..." required>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: 600; color: #475569;">No Pelanggan</label>
                    <input type="text" name="no_pelanggan" placeholder="Contoh: 12345xxx" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                    <div>
                        <label style="font-size: 13px;">Harga 1</label>
                        <input type="number" name="harga1" value="0">
                    </div>
                    <div>
                        <label style="font-size: 13px;">Harga 2</label>
                        <input type="number" name="harga2" value="0">
                    </div>
                    <div>
                        <label style="font-size: 13px;">Harga 3</label>
                        <input type="number" name="harga3" value="0">
                    </div>
                </div>

                <div style="margin-top: 15px;">
                    <label style="font-weight: 600; color: #475569;">Keterangan</label>
                    <textarea name="keterangan" style="width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ddd; height: 80px;"></textarea>
                </div>

                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary" style="flex: 2;">💾 Simpan Data</button>
                    <a href="data_booking.php" class="btn" style="flex: 1; background: #f1f5f9; color: #475569; text-align: center; line-height: 2;">Batal</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>