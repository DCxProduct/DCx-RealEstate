<script>
    function showMessage(el) {
        var message = $(el).data('message');
        Swal.fire({
            title: @js(__('Message')),
            text: message,
            icon: 'info',
            iconColor: '#138580',
            confirmButtonText: @json(app()->getLocale() === 'km' ? 'រួចរាល់' : 'Done'),
            buttonsStyling: false,
            customClass: {
                container: 'booking-confirmation-overlay',
                popup: 'booking-confirmation appointment-message',
                confirmButton: 'booking-confirmation-button'
            }
        });
    }
</script>
