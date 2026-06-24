function openCancelModal(orderId) {
    const modal = document.getElementById('cancelModal');
    const form = document.getElementById('cancelForm');
    if (!modal || !form) return;
    form.action = '/admin/orders/' + orderId + '/status';
    modal.style.display = 'flex';
}

function closeCancelModal() {
    const modal = document.getElementById('cancelModal');
    if (modal) modal.style.display = 'none';
}

document.addEventListener('click', function (e) {
    const modal = document.getElementById('cancelModal');
    if (modal && e.target === modal) closeCancelModal();
});
