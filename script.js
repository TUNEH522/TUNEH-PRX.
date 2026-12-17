// Small browser-side check. PHP also checks every field before saving.
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('orderForm');
    if (!form) return;

    form.addEventListener('submit', function (event) {
        const quantity = Number(form.elements.quantity.value);
        if (!Number.isInteger(quantity) || quantity < 1 || quantity > 500) {
            event.preventDefault();
            alert('Please enter a quantity from 1 to 500.');
            form.elements.quantity.focus();
        }
    });
});
