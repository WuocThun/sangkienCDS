@extends('layouts.app')
@section('title','So sánh các tháng TGSX')
@push('styles')
<style>
.mc{width:100%;min-width:0;color:#263329}.mc-head{background:#344b35;color:white;padding:22px;border-radius:8px;border-left:4px solid #b49a54}.mc h1{font-size:22px;font-weight:700}.mc h2{font-size:17px;font-weight:700;margin-bottom:12px}.mc-panel{background:white;border:1px solid #dfe6de;border-radius:8px;padding:18px;margin:16px 0;min-width:0}.mc-filter,.mc-cards{display:flex;gap:12px;flex-wrap:wrap;align-items:end}.mc-filter label{display:grid;gap:5px}.mc input,.mc select,.mc button{padding:9px;border:1px solid #dfe6de;border-radius:5px}.mc button{background:#344b35;color:white;cursor:pointer}.mc-cards>div{flex:1 1 150px;background:#edf2eb;padding:14px;border-radius:6px}.mc-cards strong{display:block;font-size:21px}.mc-scroll{overflow-x:auto;max-width:100%}.mc table{width:100%;border-collapse:collapse;white-space:nowrap;font-size:13px}.mc th,.mc td{padding:10px;border:1px solid #dfe6de;text-align:right}.mc th{background:#344b35;color:white}.mc td:first-child,.mc th:first-child{text-align:left}.mc tr:nth-child(even){background:#f3f5f1}.mc-note{color:#8a531c;margin:10px 0}.mc-up{color:#287447}.mc-down{color:#b34b42}.mc-bars{display:flex;gap:10px;overflow-x:auto;align-items:end}.mc-bar{flex:1;min-width:60px;text-align:center;font-size:11px}.mc-bar i{display:block;width:65%;margin:auto;background:#789275}.mc-bar i.neg{background:#b34b42}@media print{.mc-filter,.tgsx-sidebar,.tgsx-topbar,.tgsx-footer{display:none!important}.mc-scroll{overflow:visible}.mc table{white-space:normal;font-size:10px}.mc-panel{break-inside:avoid}}
</style>
@endpush
@section('content')
@php
$fmt=fn($n)=>number_format($n,0,',','.');
$qty=fn($n)=>number_format($n,3,',','.');
$pct=fn($x,$y)=>$x>0?number_format(($y-$x)/$x*100,1,',','.').'%':'—';
$labels=['count'=>'Số phiếu','chi'=>'Tổng chi','nhap'=>'Thu nhập trạm','khac'=>'Thu khác','thu'=>'Tổng thu','lai'=>'Thu - chi (lãi)'];
@endphp
<div class="mc">
<div class="mc-head"><h1>SO SÁNH KẾT QUẢ TGSX GIỮA CÁC THÁNG</h1><p>{{ $sheets[$sheet] }} · T{{ $month1 }}/{{ $year }} và T{{ $month2 }}/{{ $year2 }}</p></div>
<div class="mc-panel"><form class="mc-filter" method="GET" action="{{ route('tgsx.monthly-comparison') }}">
<label>Đơn vị<select name="sheet">@foreach($sheets as $k=>$name)<option value="{{ $k }}" @selected($sheet===$k)>{{ $name }}</option>@endforeach</select></label>
@foreach([1,2] as $i)
<label>Tháng {{ $i===1?'gốc':'so sánh' }}<select name="month{{ $i }}">@for($m=1;$m<=12;$m++)<option value="{{ $m }}" @selected($m===($i===1?$month1:$month2))>Tháng {{ $m }}</option>@endfor</select></label>
<label>Năm {{ $i===1?'gốc':'so sánh' }}<input type="number" name="{{ $i===1?'year':'year2' }}" min="1900" max="2100" required value="{{ $i===1?$year:$year2 }}"></label>
@endforeach
<label>Năm dữ liệu cũ (nếu đã xác minh)<input type="number" name="legacy_year" min="1900" max="2100" value="{{ $legacyYear?:'' }}"></label>
<button>So sánh</button><button type="button" onclick="window.print()">In / lưu PDF</button></form>
@if($errors->any())<p class="mc-note">{{ $errors->first() }}</p>@endif
<p>Chỉ tính sổ chính thức đang chọn, không cộng trùng C25 và B1/B2. Tiền tính bằng đồng.</p>
@if($a['unknown'] || $b['unknown'] || count($a['warnings']) || count($b['warnings']))<p class="mc-note">Có dòng bị loại vì ngày/năm không xác định hoặc ô số dạng chữ. Lần đọc kỳ gốc: {{ $a['unknown'] }} dòng ngày, {{ count($a['warnings']) }} dòng số. Lần đọc kỳ so sánh: {{ $b['unknown'] }} dòng ngày, {{ count($b['warnings']) }} dòng số. Tổng có thể chưa đầy đủ.</p>@endif
@if(!$first['count'] || !$second['count'])<p class="mc-note">Ít nhất một kỳ không có bản ghi hợp lệ. Số 0 không chứng minh không phát sinh sản xuất.</p>@endif
</div>
<div class="mc-panel mc-cards">@foreach(['chi','thu','lai','count'] as $k)<div>{{ $labels[$k] }}: chênh lệch<strong>{{ $fmt($second[$k]-$first[$k]) }}{{ $k==='count'?'':' đ' }}</strong>{{ $pct($first[$k],$second[$k]) }}</div>@endforeach</div>
<div class="mc-panel"><h2>01. SO SÁNH CHỈ TIÊU</h2><div class="mc-scroll"><table><thead><tr><th>Chỉ tiêu</th><th>T{{ $month1 }}/{{ $year }}</th><th>T{{ $month2 }}/{{ $year2 }}</th><th>Chênh lệch</th><th>Tỷ lệ</th></tr></thead><tbody>@foreach($labels as $k=>$label)<tr><td>{{ $label }}</td><td>{{ $fmt($first[$k]) }}</td><td>{{ $fmt($second[$k]) }}</td><td class="{{ $second[$k]<$first[$k]?'mc-down':'mc-up' }}">{{ $fmt($second[$k]-$first[$k]) }}</td><td>{{ $pct($first[$k],$second[$k]) }}</td></tr>@endforeach</tbody></table></div><p>Chênh lệch = kỳ so sánh − kỳ gốc. Tỷ lệ chỉ tính khi kỳ gốc dương. Màu biểu thị chiều biến động, không đánh giá tốt/xấu.</p></div>
<div class="mc-panel"><h2>02. BIỂU ĐỒ LÃI THEO THÁNG NĂM {{ $year2 }}</h2>@php($max=max(1,...array_map(fn($r)=>abs($r['lai']),$b['months'])))<div class="mc-bars">@foreach($b['months'] as $m=>$r)<div class="mc-bar"><i class="{{ $r['lai']<0?'neg':'' }}" style="height:{{ abs($r['lai'])/$max*130 }}px"></i>T{{ $m }}<br>{{ $fmt($r['lai']) }}</div>@endforeach</div><p>Chiều cao thể hiện độ lớn; đỏ: âm, xanh: dương.</p></div>
<div class="mc-panel"><h2>03. SO SÁNH SẢN LƯỢNG PHÂN BỔ</h2><p>Số lượng nhập trạm + sử dụng khác (G + I), theo từng sản phẩm và ĐVT; chưa phải tổng sản lượng sản xuất nếu nghiệp vụ chưa xác nhận.</p><div class="mc-scroll"><table><thead><tr><th>Sản phẩm</th><th>ĐVT</th><th>Kỳ gốc</th><th>Kỳ so sánh</th><th>Chênh lệch</th><th>Tỷ lệ</th></tr></thead><tbody>@forelse($products as $p)<tr><td>{{ $p['name'] }}</td><td>{{ $p['unit'] }}</td><td>{{ $qty($p['first']) }}</td><td>{{ $qty($p['second']) }}</td><td>{{ $qty($p['second']-$p['first']) }}</td><td>{{ $pct($p['first'],$p['second']) }}</td></tr>@empty<tr><td colspan="6">Chưa có sản lượng phân bổ khác 0 trong hai kỳ.</td></tr>@endforelse</tbody></table></div></div>
<div class="mc-panel"><h2>04. TỔNG HỢP 12 THÁNG NĂM {{ $year2 }}</h2><div class="mc-scroll"><table><thead><tr><th>Tháng</th>@foreach($labels as $label)<th>{{ $label }}</th>@endforeach<th>Chênh lệch lãi tháng trước</th></tr></thead><tbody>@foreach($b['months'] as $m=>$r)<tr><td>Tháng {{ $m }}</td>@foreach($labels as $k=>$label)<td>{{ $fmt($r[$k]) }}</td>@endforeach<td>{{ $m>1?$fmt($r['lai']-$b['months'][$m-1]['lai']):'—' }}</td></tr>@endforeach</tbody></table></div></div>
</div>
@endsection
