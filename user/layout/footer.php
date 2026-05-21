<footer class="footer footer-transparent d-print-none">
    <div class="container-xl">
        <div class="row justify-content-center text-center align-items-center">
            <div class="col-auto">
                <ul class="list-inline list-inline-dots mb-0">
                    <li class="list-inline-item">
                        UNIVERSITAS LAMAPPAPOLEONRO SOPPENG &copy; 2026
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
        </div>
    </div>
    <!-- jQuery harus dimuat dulu sebelum library lain -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<!-- Libs JS -->
<script src="<?= $url ?>/assets/libs/apexcharts/dist/apexcharts.min.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/libs/jsvectormap/dist/jsvectormap.min.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/libs/jsvectormap/dist/maps/world.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/libs/jsvectormap/dist/maps/world-merc.js?1738096685" defer></script>

<!-- Tabler Core -->
<script src="<?= $url ?>/assets/js/tabler.min.js?1738096685" defer></script>
<script src="<?= $url ?>/assets/js/demo.min.js?1738096685" defer></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION["gagal"])) { ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "<?= $_SESSION["gagal"] ?>",
            });
        </script>

        <?php unset($_SESSION["gagal"]); ?>

    <?php } ?>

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

</body>

</html>