(() => {
    'use strict';
    const choices = [...document.querySelectorAll('[data-cart-selected]')];
    const count = document.getElementById('cart-selected-count');
    const total = document.getElementById('cart-selected-total');
    const selected = () => choices.filter(el => el.checked && !el.disabled);
    function update() {
        if (!count || !total) return;
        const rows = selected();
        count.textContent = String(rows.length);
        total.textContent = rows.reduce((sum, el) => sum + Number(el.dataset.total), 0).toLocaleString('vi-VN') + ' đ';
    }
    choices.forEach(el => el.addEventListener('change', update));
    document.querySelectorAll('[data-cart-row-form]').forEach(form => form.addEventListener('submit', () => {
        form.querySelectorAll('[data-selection-copy]').forEach(el => el.remove());
        function append(name, value) {
            const input = document.createElement('input');
            input.type = 'hidden'; input.name = name; input.value = value;
            input.dataset.selectionCopy = '1'; form.append(input);
        }
        append('gui_lua_chon', '1');
        selected().forEach(el => append('chon_khoa[]', el.value));
    }));
    update();
})();
