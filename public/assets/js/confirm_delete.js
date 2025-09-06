document.addEventListener('DOMContentLoaded', function () {
    const modal = $('#confirmDeleteModal');
    const form = modal.find('#confirmDeleteForm');
    const namePlaceholder = modal.find('#confirmDeleteName');

    $('[data-toggle="modal"][data-target="#confirmDeleteModal"]').on('click', function () {
        const button = $(this);
        const deleteUrl = button.data('url');
        const itemName = button.data('name');

        form.attr('action', deleteUrl);
        namePlaceholder.text(itemName);
    });
});