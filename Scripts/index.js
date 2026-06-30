$(document).ready(function(){

    const deleteModal = $('#deleteModal');

    deleteModal.on('show.bs.modal', function (event) {
        const id = $('#confirmDeleteBtn').data('id');

        $('#confirmDeleteBtn').off('click').on('click', function() {
            $.ajax({
                url: `/standard-template/delete`,
                type: 'POST',
                data: { id: id },
                success: function(response) {
                    // alert('Item deleted successfully.');
                    deleteModal.modal('hide');
                    location.reload();
                }
            })
        });

    });

    const page = $('#edit-item-page');

    if (page.length && page.data('success') == 1) {

        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: 'success',
            title: 'Item updated successfully.',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

    }

});

