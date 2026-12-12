(() => {
    'use strict';
    // Reference thresholds for this student project, not brand-certified measurements.
    const tables = {
        nam: [['S',165,55],['M',172,65],['L',178,75],['XL',185,85],['XXL',190,100]],
        nu: [['S',158,48],['M',165,55],['L',170,62],['XL',175,72],['XXL',180,85]],
    };
    const within = (n, min, max) => typeof n === 'number' && Number.isFinite(n) && n >= min && n <= max;
    const normalize = size => String(size).trim().toUpperCase().replace(/^2XL$/, 'XXL');
    function recommendLetters(profile, height, weight) {
        if (!within(height,140,200) || !within(weight,35,130) || !Object.hasOwn(tables, profile)) return {error:'invalid'};
        const rule = tables[profile].find(row => height <= row[1] && weight <= row[2]);
        return rule ? {size:rule[0]} : {error:'outside'};
    }
    function recommendWaist(waist) {
        if (!within(waist,60,125)) return {error:'invalid'};
        return {size:String(Math.round(waist / 2.54))};
    }
    function availability(rows, size, color) {
        const sameSize = rows.filter(row => normalize(row.kich_thuoc) === normalize(size));
        const current = sameSize.find(row => row.mau_sac === color);
        const other = [...new Set(sameSize.filter(row => row.mau_sac !== color && Number(row.ton_kho) > 0).map(row => row.mau_sac))];
        return {current:current || null, inStock:!!current && Number(current.ton_kho) > 0, otherColors:other};
    }
    // Pure functions can be tested without Laravel or a browser.
    if (typeof module === 'object' && module.exports) module.exports = {recommendLetters,recommendWaist,availability};
    if (typeof document === 'undefined') return;
    const get = id => document.getElementById(id);
    const panel = get('ct-size-guide');
    const variants = get('khu-vuc-bien-the');
    const color = get('ct-mau-hien-tai');
    if (!panel || !variants || !color) return;
    const form = get('ct-size-guide-form');
    const result = get('ct-size-guide-result');
    const button = get('ct-size-guide-button');
    let generation = 0;
    let lastColor = color.textContent.trim();
    const show = message => { result.hidden = false; result.textContent = message; };
    const reset = () => { generation++; button.disabled = false; result.hidden = true; result.textContent = ''; };
    form.addEventListener('input', reset);
    new MutationObserver(() => {
        const next = color.textContent.trim();
        if (next !== lastColor) { lastColor = next; reset(); }
    }).observe(color,{childList:true,characterData:true,subtree:true});
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (!form.reportValidity()) return;
        const ticket = ++generation;
        const currentColor = color.textContent.trim();
        const choice = panel.dataset.mode === 'waist'
            ? recommendWaist(get('ct-size-waist').valueAsNumber)
            : recommendLetters(panel.dataset.profile,get('ct-size-height').valueAsNumber,get('ct-size-weight').valueAsNumber);
        if (choice.error) {
            show(choice.error === 'invalid' ? 'Vui lòng nhập số đo trong khoảng cho phép.' : 'Số đo nằm ngoài bảng size mẫu. Vui lòng liên hệ shop để được tư vấn.');
            return;
        }
        button.disabled = true;
        show('Đang kiểm tra size và tồn kho...');
        try {
            // Measurements stay in the browser; only the existing product API is requested.
            const url = new URL(variants.dataset.api, location.href);
            if (url.origin !== location.origin) throw new Error('Unexpected API origin');
            const res = await fetch(url, {headers:{Accept:'application/json'},cache:'no-store',credentials:'same-origin'});
            if (!res.ok) throw new Error('API unavailable');
            const data = await res.json();
            const rows = data?.du_lieu?.bien_the;
            if (!data.thanh_cong || !Array.isArray(rows)) throw new Error('Invalid variants');
            if (ticket !== generation || currentColor !== color.textContent.trim()) return;
            const match = availability(rows, choice.size, currentColor);
            const prefix = `Gợi ý tham khảo: size ${choice.size}. `;
            if (match.inStock) {
                show(prefix + `Màu ${currentColor} còn ${match.current.ton_kho} sản phẩm. Bạn có thể chọn size ${match.current.kich_thuoc} ở phía trên.`);
            } else {
                const reason = match.current ? `Màu ${currentColor} hiện hết size này.` : `Màu ${currentColor} không có size này.`;
                const alternative = match.otherColors.length ? ` Size này còn ở màu: ${match.otherColors.join(', ')}.` : ' Chưa có biến thể phù hợp còn hàng; vui lòng liên hệ shop.';
                show(prefix + reason + alternative);
            }
        } catch {
            if (ticket === generation) show('Chưa kiểm tra được tồn kho. Vui lòng thử lại hoặc liên hệ shop.');
        } finally {
            if (ticket === generation) button.disabled = false;
        }
    });
    panel.hidden = false;
})();
