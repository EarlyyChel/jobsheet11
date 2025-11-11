<?php
/**
 * FILE: views/employee_form.php
 * FUNGSI: Form untuk menambah atau mengedit data karyawan
 */

include 'views/header.php';

// Tentukan mode (edit atau create)
$is_edit     = isset($employee) && !empty($employee);
$form_title  = $is_edit ? 'Edit Data Karyawan' : 'Tambah Karyawan Baru';
$button_text = $is_edit ? 'Update Data' : 'Simpan Data';
$form_action = $is_edit 
    ? "index.php?action=edit&id={$employee['id']}" 
    : "index.php?action=create";
?>

<h2><?php echo $form_title; ?></h2>

<!-- Pesan Error -->
<?php if (isset($error)): ?>
<div class="alert alert-error">
    <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<!-- Form -->
<form method="POST" action="<?php echo $form_action; ?>" id="employee-form">

    <!-- Hidden ID untuk mode edit -->
    <?php if ($is_edit): ?>
    <input type="hidden" name="employee_id" value="<?php echo $employee['id']; ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="first_name" class="form-label">Nama Depan *</label>
        <input type="text" id="first_name" name="first_name" class="form-input"
               value="<?php echo $is_edit ? htmlspecialchars($employee['first_name']) : ''; ?>"
               required placeholder="Masukkan nama depan">
    </div>

    <div class="form-group">
        <label for="last_name" class="form-label">Nama Belakang *</label>
        <input type="text" id="last_name" name="last_name" class="form-input"
               value="<?php echo $is_edit ? htmlspecialchars($employee['last_name']) : ''; ?>"
               required placeholder="Masukkan nama belakang">
    </div>

    <div class="form-group">
        <label for="email" class="form-label">Email *</label>
        <input type="email" id="email" name="email" class="form-input"
               value="<?php echo $is_edit ? htmlspecialchars($employee['email']) : ''; ?>"
               required placeholder="contoh@company.com">
    </div>

    <div class="form-group">
        <label class="form-label">Departemen *</label>
        <select name="department" class="form-input" required>
            <option value="">-- Pilih Departemen --</option>
            <?php 
            $deps = ["IT","HR","Finance","Marketing","Operations"];
            foreach($deps as $d){
                $sel = ($is_edit && $employee['department']==$d) ? "selected" : "";
                echo "<option value='$d' $sel>$d</option>";
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label for="position" class="form-label">Posisi *</label>
        <input type="text" id="position" name="position" class="form-input"
               value="<?php echo $is_edit ? htmlspecialchars($employee['position']) : ''; ?>"
               required placeholder="Masukkan posisi/jabatan">
    </div>

    <div class="form-group">
        <label for="salary" class="form-label">Gaji (Rp) *</label>
        <input type="text" id="salary" name="salary" class="form-input"
               inputmode="numeric" pattern="[0-9\.]*"
               value="<?php echo $is_edit ? htmlspecialchars((string)$employee['salary']) : ''; ?>"
               required placeholder="Contoh: 5.000.000">
        <small style="color:#666;">Gunakan titik untuk pemisah ribuan, contoh: 5.000.000</small>
    </div>

    <div class="form-group">
        <label for="hire_date" class="form-label">Tanggal Mulai *</label>
        <input type="date" id="hire_date" name="hire_date" class="form-input"
               value="<?php echo $is_edit ? htmlspecialchars($employee['hire_date']) : ''; ?>"
               required>
    </div>

    <div class="form-group" style="display:flex; gap:1rem; margin-top:2rem;">
        <button type="submit" class="btn btn-primary"><?php echo $button_text; ?></button>
        <a href="index.php?action=list" class="btn" style="background:#6c757d; color:white;">Kembali</a>
    </div>

    <?php if ($is_edit): ?>
    <p style="margin-top:1rem;">
        <a href="index.php?action=delete&id=<?php echo $employee['id']; ?>"
           class="btn btn-delete"
           onclick="return confirm('Yakin hapus <?php echo htmlspecialchars($employee['first_name'].' '.$employee['last_name']); ?>?')">
           Hapus Karyawan
        </a>
    </p>
    <?php endif; ?>

</form>

<script>
const salary = document.getElementById('salary');

// format angka saat ketik
salary.addEventListener('input', () => {
    let v = salary.value.replace(/[^\d]/g,'');
    salary.value = v ? new Intl.NumberFormat('id-ID').format(v) : '';
});

// validasi + bersihin sebelum submit
document.getElementById('employee-form').addEventListener('submit', function(e){
    let raw = salary.value.replace(/[^\d]/g,'');
    salary.value = raw; // untuk server (angka polos)

    if (parseInt(raw||0) < 1000000) {
        alert('Gaji minimal Rp 1.000.000!');
        e.preventDefault();
        return;
    }

    let hire = document.getElementById('hire_date').value;
    let today = new Date().toISOString().split('T')[0];
    if(hire > today){
        alert('Tanggal mulai tidak boleh di masa depan!');
        e.preventDefault();
    }
});
</script>

<?php include 'views/footer.php';?>