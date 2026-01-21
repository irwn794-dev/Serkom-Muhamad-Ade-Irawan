<?php 
// Sertakan header dan koneksi 
require_once '../includes/header.php'; 
require_once '../includes/koneksi.php'; 
 
// Cek peran pengguna 
$is_admin = ($_SESSION['role'] == 'Administrator'); 
 
// Inisialisasi pesan status 
$pesan_status = ''; 
if (isset($_SESSION['status_pelanggan'])) { 
$pesan_status = $_SESSION['status_pelanggan']; 
unset($_SESSION['status_pelanggan']); 
} 
 
// Ambil data pelanggan 
$query = "SELECT * FROM pelanggan ORDER BY NamaPelanggan ASC"; 
$result = $koneksi->query($query); 
?> 
 
<div class="container-fluid py-4"> 
<h1 class="mb-4"><i class="fas fa-users me-2"></i>Manajemen Data Pelanggan</h1> 
 
<?php  
// Tampilkan pesan status 
if (!empty($pesan_status)) { 
$alert_class = (strpos($pesan_status, 'Sukses') !== false) ? 'alert-success' : 'alert-danger'; 
echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert">'; 
echo $pesan_status; 
echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'; 
echo '</div>'; 
} 
?> 
 
<?php  
// Tombol Tambah hanya untuk Administrator 
if ($is_admin):  
?> 
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahPelanggan"> 
<i class="fas fa-user-plus me-1"></i> Tambah Pelanggan Baru 
</button> 
<?php endif; ?> 
 
<div class="card shadow"> 
<div class="card-header bg-light"> 
Daftar Pelanggan 
</div> 
<div class="card-body"> 
<div class="table-responsive"> 
<table class="table table-striped table-hover"> 
<thead> 
<tr> 
<th>#</th> 
<th>Nama Pelanggan</th> 
<th>Alamat</th> 
<th>Nomor Telepon</th> 
<?php if ($is_admin): // Kolom Aksi hanya untuk Admin ?> 
<th>Aksi</th> 
<?php endif; ?> 
</tr> 
</thead> 
<tbody> 
<?php  
$no = 1; 
if ($result->num_rows > 0): 
while($row = $result->fetch_assoc()): 
?> 
<tr> 
<td><?php echo $no++; ?></td> 
<td><?php echo htmlspecialchars($row['NamaPelanggan']); ?></td> 
<td><?php echo htmlspecialchars($row['Alamat']); ?></td> 
<td><?php echo htmlspecialchars($row['NomorTelepon']); ?></td> 
<?php if ($is_admin): // Tombol Edit dan Hapus hanya untuk Admin ?> 
<td> 
<button class="btn btn-sm btn-warning edit-btn"  
data-bs-toggle="modal"  
data-bs-target="#modalEditPelanggan" 
data-id="<?php echo $row['PelangganID']; ?>" 
data-nama="<?php echo htmlspecialchars($row['NamaPelanggan']); ?>" 
data-alamat="<?php echo htmlspecialchars($row['Alamat']); ?>" 
data-telepon="<?php echo htmlspecialchars($row['NomorTelepon']); ?>"> 
<i class="fas fa-edit"></i> Edit 
</button> 
<a href="../actions/pelanggan_process.php?action=delete&id=<?php echo $row['PelangganID']; ?>"  
class="btn btn-sm btn-danger"  
onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini? Pastikan tidak ada transaksi yang terkait!');"> 
<i class="fas fa-trash"></i> Hapus 
</a> 
</td> 
<?php endif; ?> 
</tr> 
<?php  
endwhile; 
else: 
?> 
<tr> 
<td colspan="<?php echo $is_admin ? '5' : '4'; ?>" class="text-center">Tidak ada data pelanggan.</td> 
</tr> 
<?php endif; ?> 
</tbody> 
</table> 
</div> 
</div> 
</div> 
</div> 
 
<?php  
// Hanya sertakan Modal jika pengguna adalah Admin 
if ($is_admin):  
include 'modals/modal_pelanggan.php'; 
endif;  
 
$koneksi->close(); 
require_once '../includes/footer.php'; 
?> 
 
 
pages/modals/modal_pelanggan.php 
<div class="modal fade" id="modalTambahPelanggan" tabindex="-1" aria
labelledby="modalTambahPelangganLabel" aria-hidden="true"> 
<div class="modal-dialog"> 
<div class="modal-content"> 
<form action="../actions/pelanggan_process.php" method="POST"> 
<div class="modal-header bg-primary text-white"> 
<h5 class="modal-title" id="modalTambahPelangganLabel">Tambah Pelanggan Baru</h5> 
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 
</div> 
<div class="modal-body"> 
<input type="hidden" name="action" value="tambah"> 
<div class="mb-3"> 
<label for="nama_pelanggan_tambah" class="form-label">Nama Pelanggan</label> 
<input type="text" class="form-control" id="nama_pelanggan_tambah" name="nama_pelanggan" 
required> 
</div> 
<div class="mb-3"> 
<label for="alamat_tambah" class="form-label">Alamat</label> 
<textarea class="form-control" id="alamat_tambah" name="alamat" rows="3" required></textarea> 
</div> 
<div class="mb-3"> 
<label for="telepon_tambah" class="form-label">Nomor Telepon</label> 
<input type="text" class="form-control" id="telepon_tambah" name="telepon" required> 
</div> 
</div> 
<div class="modal-footer"> 
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> 
<button type="submit" class="btn btn-primary">Simpan Pelanggan</button> 
</div> 
</form> 
</div> 
</div> 
</div> 
 
<div class="modal fade" id="modalEditPelanggan" tabindex="-1" aria
labelledby="modalEditPelangganLabel" aria-hidden="true"> 
<div class="modal-dialog"> 
<div class="modal-content"> 
<form action="../actions/pelanggan_process.php" method="POST"> 
<div class="modal-header bg-warning text-dark"> 
<h5 class="modal-title" id="modalEditPelangganLabel">Edit Data Pelanggan</h5> 
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> 
</div> 
<div class="modal-body"> 
<input type="hidden" name="action" value="edit"> 
<input type="hidden" name="pelanggan_id" id="edit_pelanggan_id"> <div class="mb-3"> 
<label for="edit_nama_pelanggan" class="form-label">Nama Pelanggan</label> 
<input type="text" class="form-control" id="edit_nama_pelanggan" name="nama_pelanggan" 
required> 
</div> 
<div class="mb-3"> 
<label for="edit_alamat" class="form-label">Alamat</label> 
<textarea class="form-control" id="edit_alamat" name="alamat" rows="3" required></textarea> 
</div> 
<div class="mb-3"> 
<label for="edit_telepon" class="form-label">Nomor Telepon</label> 
<input type="text" class="form-control" id="edit_telepon" name="telepon" required> 
</div> 
</div> 
<div class="modal-footer"> 
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button> 
<button type="submit" class="btn btn-warning">Update Pelanggan</button> 
</div> 
</form> 
</div> 
</div> 
</div> 
 
<script> 
document.addEventListener('DOMContentLoaded', function () { 
// Gunakan event delegation atau pastikan script ini dijalankan setelah DOM sepenuhnya dimuat. 
// Karena ini di-include di footer, kita pastikan script ini ada di halaman. 
const editButtons = document.querySelectorAll('.edit-btn'); 
editButtons.forEach(button => { 
button.addEventListener('click', function () { 
const id = this.getAttribute('data-id'); 
const nama = this.getAttribute('data-nama'); 
const alamat = this.getAttribute('data-alamat'); 
const telepon = this.getAttribute('data-telepon'); 
 
document.getElementById('edit_pelanggan_id').value = id; 
document.getElementById('edit_nama_pelanggan').value = nama; 
document.getElementById('edit_alamat').value = alamat; 
document.getElementById('edit_telepon').value = telepon; 
}); 
}); 
}); 
</script>