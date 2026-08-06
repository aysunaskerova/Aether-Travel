const faqElements = document.querySelectorAll('.faq-element');

faqElements.forEach(el => {
    el.querySelector('.question').addEventListener('click', function() {
        const state = el.getAttribute('data-faq-state');


        faqElements.forEach(other => {
            other.setAttribute('data-faq-state', 'closed');
        });


        if (state === 'closed') {
            el.setAttribute('data-faq-state', 'opened');
        }
    });
});
