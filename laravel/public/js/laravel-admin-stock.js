// Second fetch + JSON interaction. HTML form remains usable with JS disabled.
document.querySelectorAll('[data-stock-form]').forEach(form => {
    form.addEventListener('submit', async e => {
        if (!window.fetch) return;
        e.preventDefault();
        const button = form.querySelector('button[type="submit"],button');
        const message = form.querySelector('[data-stock-message]');
        if (button.disabled) return;
        button.disabled = true;
        message.textContent = 'Đang cập nhật...';
        const fields = new FormData(form);
        try {
            const response = await fetch(form.dataset.api, {
                method:'PATCH',credentials:'same-origin',
                headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':fields.get('_token')},
                body:JSON.stringify({delta:fields.get('delta'),ghi_chu:fields.get('ghi_chu')})
            });
            const result = await response.json();
            if (!response.ok) {
                message.textContent = Object.values(result.errors || {}).flat().join(' ') || result.message || 'Không cập nhật được.';
                return;
            }
            form.closest('tr').querySelector('[data-stock-value]').textContent = result.data.ton_kho;
            form.reset();
            message.textContent = result.message + ' Tải lại trang để xem lịch sử kho mới nhất.';
        } catch (_) {
            message.textContent = 'Không nhận được phản hồi. Tải lại trang kiểm tra tồn kho trước khi thử lại.';
            // The server might have committed the delta; do not auto-retry.
            return;
        } finally {
            button.disabled = false;
        }
    });
});
