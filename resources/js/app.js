import './bootstrap';
import Swal from 'sweetalert2';

window.Swal = Swal;

// Toast configuration
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

window.Toast = Toast;

// Listen for Livewire events
document.addEventListener('livewire:initialized', () => {
    
    // Standard SweetAlert
    Livewire.on('swal', (data) => {
        Swal.fire(data[0]);
    });

    // Toast notification
    Livewire.on('toast', (data) => {
        Toast.fire(data[0]);
    });
});

// Listen for session flash messages passed from Blade
window.addEventListener('alert', event => { 
    let data = event.detail;
    Swal.fire({
        title: data.title,
        text: data.text,
        icon: data.type,
    });
});
