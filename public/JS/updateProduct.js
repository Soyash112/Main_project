// alert ("JavaScript file connected successfully!");


let updateButtons = document.querySelectorAll('.updateBtn');

let modal = document.getElementById('updateModal');

let closeModal = document.getElementById('closeModal');

updateButtons.forEach(function(button) {

    button.addEventListener('click', function() {

        document.getElementById('product_id').value = this.dataset.id;

        document.getElementById('product_name').value = this.dataset.name;

        document.getElementById('product_price').value = this.dataset.price;

        document.getElementById('product_stocks').value = this.dataset.stocks;

        document.getElementById('product_status').value = this.dataset.status;

        modal.style.display = 'flex';

    });

});

closeModal.addEventListener('click', function() {

    modal.style.display = 'none';

});
