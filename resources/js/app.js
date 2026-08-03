import './bootstrap';
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Swal = Swal;

if (typeof window.Alpine === 'undefined') {
    window.Alpine = Alpine;
}
