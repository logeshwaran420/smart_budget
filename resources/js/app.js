import './bootstrap';

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal; 

Alpine.start();


document.addEventListener('DOMContentLoaded', () => {

    document.addEventListener('submit', function (e) {

        if (e.target.classList.contains('delete-form')) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: 'This record will be deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    e.target.submit();
                }
            });
        }

    });

});

