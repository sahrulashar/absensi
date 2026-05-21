<footer class="footer footer-transparent d-print-none">
    <div class="container-xl">
        <div class="row justify-content-center text-center align-items-center">
            
            <div class="col-auto mt-3 mt-lg-0">
                <ul class="list-inline list-inline-dots mb-0">
                    <li class="list-inline-item">
                        &copy; 2026 SMK Negeri 3 Soppeng. All rights reserved.
                        Developed By SE Universitas Lamappapoleonro Soppeng.
                    </li>
                </ul>
            </div>

        </div>
    </div>
</footer>
</div>
</div>
<!-- Libs JS -->
<script src="<?= $url ?>/assets/libs/apexcharts/dist/apexcharts.min.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/libs/jsvectormap/dist/jsvectormap.min.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/libs/jsvectormap/dist/maps/world.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/libs/jsvectormap/dist/maps/world-merc.js?1738096685" defer></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<!-- Tabler Core -->
<script src="<?= $url ?>/assets/js/tabler.min.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/js/demo.min.js?1738096685" defer></script>
<!-- alert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (isset($_SESSION['validasi'])): ?>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "bottom-fist",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        Toast.fire({
            icon: "error",
            title: "<?= $_SESSION['validasi'] ?>"
        });
    </script>
    <?php unset($_SESSION['validasi']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['berhasil'])): ?>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "center",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        Toast.fire({
            icon: "success",
            title: "<?= $_SESSION['berhasil'] ?>"
        });
    </script>
    <?php unset($_SESSION['berhasil']); ?>
<?php endif; ?>

<!-- alert Hapus -->
<script>
    $('.tombol-hapus').on('click', function () {
        var getLink = $(this).attr('href');
        Swal.fire({
            title: "Yakin Hapus?",
            text: "Data Yang Sudah Di Hapus Sudah Tidak Bisa dikembalikan.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya,Hapus!"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = getLink
            }
        })
        return false;
    });
</script>
</body>

</html>