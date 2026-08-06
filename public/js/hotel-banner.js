function toggleGuestsPanel() {
    document.getElementById('guests-panel').classList.toggle('open');
}

function change(type, val) {
    const el = document.getElementById(type);
    let current = parseInt(el.textContent);
    if (type === 'adults') current = Math.max(1, current + val);
    if (type === 'children') current = Math.max(0, current + val);
    el.textContent = current;


    const adults = document.getElementById('adults').textContent;
    document.getElementById('guests-summary').textContent =
        `1 Otaq, ${adults} Böyük`;
}
