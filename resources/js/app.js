import './bootstrap';

import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm.js';
import Swal from 'sweetalert2';

window.Swal = Swal;
window.Alpine = Alpine;

Livewire.start();
