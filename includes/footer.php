
</div><!-- /.container -->

<div class="tapak-bawah">
  <div class="container">
    &copy; <?= date('Y') ?> MyLab &middot; Hak Cipta Terpelihara
    <?php if (!isset($_SESSION['email'])): ?>
    <br>
    <a href="admin_login.php" class="admin-footer-link mt-1 d-inline-block">
      <i class="bi bi-shield-lock me-1"></i>Pentadbir
    </a>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── GLOBAL: Toast Notification ──
function tunjukToast(mesej, jenis) {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-atx-container';
    document.body.appendChild(container);
  }
  const ikon = jenis === 'berjaya' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
  const toast = document.createElement('div');
  toast.className = `toast-atx toast-atx-${jenis}`;
  toast.innerHTML = `
    <div class="toast-atx-ikon"><i class="bi ${ikon}"></i></div>
    <div class="toast-atx-mesej">${mesej}</div>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.classList.add('toast-keluar');
    setTimeout(() => toast.remove(), 350);
  }, 3500);
}
</script>
</body>
</html>

