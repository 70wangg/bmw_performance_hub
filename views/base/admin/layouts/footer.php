</div> </div> <footer class="mt-5 border-top bg-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start text-muted">
                    <p class="mb-0">2026 &copy; <strong>BMW Performance Hub</strong></p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Phát triển bởi <span class="text-primary"><i class="fa-solid fa-gas-pump"></i></span> 
                        <a href="#" class="text-decoration-none text-dark fw-bold">_20.wangg</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="/views/base/admin/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/views/base/admin/assets/vendors/simple-datatables/simple-datatables.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script src="/views/base/admin/assets/js/main.js"></script>

    <script>
        // Khởi tạo Datatable
        document.addEventListener("DOMContentLoaded", function() {
            let table1 = document.querySelector('#table1');
            if(table1 && typeof simpleDatatables !== 'undefined') {
                new simpleDatatables.DataTable(table1);
            }

            // Tự động active menu theo URL
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link, .dropdown-item').forEach(link => {
                const href = link.getAttribute('href');
                if (href && currentPath === href) {
                    link.classList.add('active');
                    const parent = link.closest('.dropdown');
                    if(parent) parent.querySelector('.nav-link').classList.add('active');
                }
            });
        });
    </script>
</body>
</html>