<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

<div class="container-fluid">

<button
class="btn btn-outline-secondary d-lg-none"
type="button">
☰
</button>

<div class="ms-auto">

<span class="me-3">
👋 <?= $_SESSION['nama'] ?? 'Admin'; ?>
</span>

<a
href="/cafelink/auth/logout.php"
class="btn btn-danger btn-sm">
Logout
</a>

</div>

</div>

</nav>