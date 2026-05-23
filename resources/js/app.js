import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {

    //  Slider Hero 
    const hero = document.getElementById("hero");

    if (hero && window.images) {
        let images = window.images;
        let i = 0;

        setInterval(() => {
            i = (i + 1) % images.length;
            hero.style.backgroundImage = "url('" + images[i] + "')";
        }, 3000);
    }

    // ======= Card Number Format =======
    const card = document.getElementById('card_number');
    if (card) {
        card.addEventListener('input', () => {
            let value = card.value.replace(/\D/g, '').slice(0, 16);
            card.value = value.match(/.{1,4}/g)?.join(' ') || '';
        });
    }

    // ======= CVV Format =======
    const cvv = document.getElementById('cvv');
    if (cvv) {
        cvv.addEventListener('input', () => {
            cvv.value = cvv.value.replace(/\D/g, '').slice(0, 3);
        });
    }

    // ======= Expiration Format =======
    const expiration = document.getElementById('expiration');
    if (expiration) {
        expiration.addEventListener('input', () => {
            let value = expiration.value.replace(/\D/g, '').slice(0, 4);
            expiration.value =
                value.length >= 3
                    ? value.slice(0, 2) + '/' + value.slice(2)
                    : value;
        });
    }

    // ======= Form Validation =======
    const form = document.getElementById('paiementForm');
    if (form) {
        form.addEventListener('submit', (e) => {
            const btn = form.querySelector('button[type="submit"]');

            let cardInput = document.getElementById('card_number');
            let expInput = document.getElementById('expiration');
            let cvvInput = document.getElementById('cvv');

            cardInput.value = cardInput.value.replace(/\s/g, '');

            const card_number = cardInput.value;
            const expirationVal = expInput.value;
            const cvvVal = cvvInput.value;

            if (
                !card_number || card_number.length !== 16 ||
                cvvVal.length !== 3 ||
                !/^\d{2}\/\d{2}$/.test(expirationVal)
            ) {
                e.preventDefault();
                alert("Vérifie les informations ");
                return;
            }

            btn.disabled = true;
            btn.innerText = "Traitement...";
        });
    }

});
