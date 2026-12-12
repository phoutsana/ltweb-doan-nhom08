@php
    $guideSizes = $bienTheDs->pluck('kich_thuoc')->map(fn ($s) => strtoupper(trim((string) $s)))->unique()->values();
    $guideLetters = $guideSizes->isNotEmpty() && $guideSizes->every(fn ($s) => in_array($s, ['S', 'M', 'L', 'XL', 'XXL', '2XL'], true));
    $guideNumeric = $guideSizes->isNotEmpty() && $guideSizes->every(fn ($s) => preg_match('/\A[2-4][0-9]\z/', $s) === 1);
    $guideProfile = $sp->danhMuc?->slug === 'thoi-trang-nu' ? 'nu' : 'nam';
@endphp
@if ($guideLetters || $guideNumeric)
    <section id="ct-size-guide" class="ltw-size-guide" data-mode="{{ $guideLetters ? 'letters' : 'waist' }}" data-profile="{{ $guideProfile }}" hidden aria-labelledby="ct-size-guide-title">
        <h2 id="ct-size-guide-title">Gợi ý kích cỡ theo số đo</h2>
        <p class="ltw-size-guide__note">Kết quả tham khảo theo bảng size mẫu của shop, không bảo đảm vừa với mọi dáng người. Số đo không được lưu.</p>
        <form id="ct-size-guide-form" class="ltw-size-guide__form">
            <div class="ltw-size-guide__fields">
                @if ($guideLetters)
                    <div><label for="ct-size-height">Chiều cao (cm)</label><input id="ct-size-height" type="number" min="140" max="200" step="1" inputmode="numeric" placeholder="170" required></div>
                    <div><label for="ct-size-weight">Cân nặng (kg)</label><input id="ct-size-weight" type="number" min="35" max="130" step="0.5" inputmode="decimal" placeholder="60" required></div>
                @else
                    <div><label for="ct-size-waist">Vòng eo (cm)</label><input id="ct-size-waist" type="number" min="60" max="125" step="0.5" inputmode="decimal" placeholder="76" required></div>
                @endif
            </div>
            <button type="submit" class="nut-bam nut-bam--chinh" id="ct-size-guide-button">Gợi ý size</button>
        </form>
        <p id="ct-size-guide-result" class="ltw-size-guide__result" role="status" aria-live="polite" aria-atomic="true" hidden></p>
        <details class="ltw-size-guide__reference">
            <summary>Cách tính size tham khảo</summary>
            @if ($guideLetters)
                <p>Chọn size nhỏ nhất có cả ngưỡng chiều cao và cân nặng phù hợp. Ngưỡng tối đa theo từng size:</p>
                <table><thead><tr><th scope="col">Size</th><th scope="col">Chiều cao (cm)</th><th scope="col">Cân nặng (kg)</th></tr></thead><tbody>
                    @foreach (($guideProfile === 'nu' ? [['S',158,48],['M',165,55],['L',170,62],['XL',175,72],['XXL',180,85]] : [['S',165,55],['M',172,65],['L',178,75],['XL',185,85],['XXL',190,100]]) as $limit)
                        <tr><th scope="row">{{ $limit[0] }}</th><td>{{ $limit[1] }}</td><td>{{ $limit[2] }}</td></tr>
                    @endforeach
                </tbody></table>
            @else
                <p>Size quần số tham khảo = vòng eo (cm) chia 2,54, làm tròn đến số nguyên gần nhất. Số đo thực tế có thể khác tùy mẫu quần.</p>
            @endif
            <p>Hệ thống kiểm tra size và màu còn bán từ danh sách biến thể; không tự đổi sang size khác nếu size phù hợp hết hàng.</p>
        </details>
    </section>
@endif
