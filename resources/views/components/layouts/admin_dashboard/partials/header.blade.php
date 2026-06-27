    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @livewireScripts
    <script>
        // ==================== Theme ====================
        function setTheme(theme) {
            localStorage.setItem('theme', theme);
            document.documentElement.setAttribute('data-bs-theme', theme);
            document.documentElement.setAttribute('data-theme', theme);
            updateThemeIcon(theme);
        }

        function toggleTheme() {
            const current = localStorage.getItem('theme') || 'light';
            setTheme(current === 'light' ? 'dark' : 'light');
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            if (!icon) return;
            icon.className = theme === 'dark' ? 'bi bi-moon-stars-fill fs-5' : 'bi bi-sun-fill fs-5';
        }

        document.addEventListener('DOMContentLoaded', () => {
            const theme = localStorage.getItem('theme') || 'light';
            updateThemeIcon(theme);
        });

        // ==================== Livewire Events ====================
        document.addEventListener('livewire:initialized', () => {

            // Toast notifications
            Livewire.on('toast', (data) => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: data[0].type,
                    title: data[0].message
                });
            });

            // Delete confirmation
            Livewire.on('show-confirm-delete', (data) => {
                const d = data[0];
                Swal.fire({
                    title: d.title,
                    text: d.message,
                    icon: d.icon ?? 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: d.confirmButtonText,
                    cancelButtonText: d.cancelButtonText,
                    customClass: { popup: 'rounded-4' },
                }).then((result) => {
                    if (result.isConfirmed) {
                        const component = Livewire.find(d.componentId);
                        if (component) {
                            component.call(d.callback, d.id);
                        } else {
                            console.error('Livewire component not found:', d.componentId);
                        }
                    }
                });
            });
        });

        // ==================== Sidebar Mobile ====================
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            document.querySelector('.sidebar').classList.toggle('show');
        });
    </script>
