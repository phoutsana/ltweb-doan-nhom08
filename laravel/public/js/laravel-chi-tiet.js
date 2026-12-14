(() => {
    'use strict';
    const get = id => document.getElementById(id);
    const box = get('khu-vuc-bien-the');
    const qty = get('so-luong-ct');
    const minus = get('ct-qty-minus');
    const plus = get('ct-qty-plus');
    const format = n => Number(n).toLocaleString('vi-VN') + ' đ';
    function updateQty() {
        const max = Number(qty.max);
        const min = Number(qty.min);
        const value = Math.min(max, Math.max(min, Math.trunc(Number(qty.value) || min)));
        qty.value = String(value);
        qty.disabled = max === 0;
        minus.disabled = value <= min;
        plus.disabled = value >= max;
    }
    if (qty && minus && plus) {
        qty.addEventListener('change', updateQty);
        qty.addEventListener('input', () => {
            const value = Number(qty.value);
            minus.disabled = value <= Number(qty.min);
            plus.disabled = value >= Number(qty.max);
        });
        minus.addEventListener('click', () => { qty.value = Number(qty.value) - 1; updateQty(); });
        plus.addEventListener('click', () => { qty.value = Number(qty.value) + 1; updateQty(); });
        updateQty();
    }
    document.querySelectorAll('.ct-thumb-link').forEach(link => {
        link.addEventListener('click', e => { e.preventDefault(); get('anh-san-pham-chi-tiet').src = link.href; });
    });
    if (!box) return;
    const dynamic = get('ct-bien-the-dong');
    const fallback = get('ct-chon-bien-the-fallback');
    const colors = get('danh-sach-mau-bien-the');
    const sizes = get('danh-sach-co-bien-the');
    const status = get('trang-thai-bien-the');
    const unique = xs => [...new Set(xs)];
    const first = xs => xs.find(b => b.ton_kho > 0) || xs[0];
    function button(label, selected, onClick) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = selected ? 'nut-bam nut-bam--chinh nut-bien-the--dang-chon' : 'nut-bam nut-bien-the';
        btn.textContent = label;
        btn.setAttribute('aria-pressed', String(selected));
        btn.addEventListener('click', onClick);
        return btn;
    }
    async function init() {
        try {
            const res = await fetch(box.dataset.api, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!res.ok) throw new Error('API unavailable');
            const data = await res.json();
            const rows = data?.du_lieu?.bien_the;
            if (!data.thanh_cong || !Array.isArray(rows) || !rows.length) return;
            let chosen = rows.find(b => String(b.id) === box.dataset.selected) || first(rows);
            function render() {
                const colorRows = rows.filter(b => b.mau_sac === chosen.mau_sac);
                get('ct-gia-hien-tai').textContent = format(chosen.gia);
                get('ct-ton-kho-hien-tai').textContent = chosen.ton_kho > 0 ? `${chosen.ton_kho} sản phẩm` : 'Hết hàng';
                get('ct-sku-hien-tai').textContent = chosen.ma_sku;
                get('ct-mau-hien-tai').textContent = chosen.mau_sac;
                get('ct-co-hien-tai').textContent = chosen.kich_thuoc;
                get('anh-san-pham-chi-tiet').src = chosen.anh;
                get('input-bien-the-id').value = chosen.id;
                qty.max = String(Math.min(99, chosen.ton_kho));
                qty.min = chosen.ton_kho > 0 ? '1' : '0';
                updateQty();
                get('nut-them-gio-hang-ct').disabled = chosen.ton_kho <= 0;
                get('nut-mua-ngay-ct').disabled = chosen.ton_kho <= 0;
                status.textContent = chosen.ton_kho > 0
                    ? `Đang chọn: Màu ${chosen.mau_sac} - Cỡ ${chosen.kich_thuoc} (${chosen.ton_kho} sản phẩm có sẵn).`
                    : `Biến thể Màu ${chosen.mau_sac} - Cỡ ${chosen.kich_thuoc} hiện đã hết hàng.`;
                colors.replaceChildren(...unique(rows.map(b => b.mau_sac)).map(color => button(color, color === chosen.mau_sac, () => {
                    const options = rows.filter(b => b.mau_sac === color);
                    chosen = options.find(b => b.kich_thuoc === chosen.kich_thuoc) || first(options);
                    render();
                })));
                sizes.replaceChildren(...colorRows.map(b => button(b.kich_thuoc + (b.ton_kho === 0 ? ' (Hết)' : ''), b.id === chosen.id, () => { chosen = b; render(); })));
            }
            // The fallback form remains usable if JavaScript or the API is unavailable.
            const tbody = get('ct-bang-bien-the');
            if (tbody) tbody.replaceChildren(...rows.map(b => {
                const tr = document.createElement('tr');
                [b.ma_sku, b.mau_sac, b.kich_thuoc, format(b.gia), b.ton_kho > 0 ? `${b.ton_kho} còn hàng` : 'Hết hàng'].forEach(value => {
                    const td = document.createElement('td'); td.textContent = String(value); tr.append(td);
                });
                return tr;
            }));
            render();
            dynamic.hidden = false;
            fallback.hidden = true;
        } catch (err) {
            console.warn('Không tải được biến thể qua API; sử dụng bộ chọn HTML.', err);
        }
    }
    init();
})();
