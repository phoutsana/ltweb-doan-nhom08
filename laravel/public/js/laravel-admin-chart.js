(() => {
    const canvas = document.getElementById('adm-revenue-chart');
    if (!canvas) return;
    if (typeof Chart === 'undefined') {
        document.getElementById('adm-chart-status').textContent = 'Không tải được Chart.js; sử dụng bảng số liệu.';
        return;
    }
    const rows = JSON.parse(canvas.dataset.series);
    new Chart(canvas, {type:'bar',data:{labels:rows.map(r=>r.ngay),datasets:[{label:'Doanh thu đơn hoàn tất (đ)',data:rows.map(r=>r.doanh_thu),backgroundColor:'#1d4ed8',borderRadius:4}]},options:{responsive:true,maintainAspectRatio:false,scales:{y:{beginAtZero:true,ticks:{callback:value=>Number(value).toLocaleString('vi-VN')}}}}});
})();
