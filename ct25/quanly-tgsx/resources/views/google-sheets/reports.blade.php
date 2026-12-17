@extends('layouts.app')
@section('title','Báo cáo thống kê TGSX')
@push('styles')
<style>
.rpt{min-width:0;width:100%;color:#263329}.rpt h1{font-size:22px;font-weight:700}.rpt h2{font-size:17px;font-weight:700;margin-bottom:14px}.rpt-head{background:#344b35;color:white;padding:20px;border-left:4px solid #b49a54;border-radius:8px}.rpt-panel{background:white;border:1px solid #dfe6de;border-radius:8px;padding:18px;margin:16px 0;min-width:0}.rpt-filter,.rpt-cards{display:flex;flex-wrap:wrap;gap:12px;align-items:end}.rpt-filter label{display:grid;gap:5px}.rpt input,.rpt select,.rpt button{padding:9px;border:1px solid #dfe6de;border-radius:5px}.rpt button{background:#344b35;color:white;cursor:pointer}.rpt-cards>div{flex:1 1 140px;background:#edf2eb;padding:14px;border-radius:6px}.rpt-cards strong{display:block;font-size:22px}.rpt-scroll{overflow-x:auto;max-width:100%}.rpt table{width:100%;border-collapse:collapse;white-space:nowrap;font-size:13px}.rpt th,.rpt td{padding:10px;border:1px solid #dfe6de;text-align:right}.rpt th{background:#344b35;color:white}.rpt td:first-child,.rpt th:first-child{text-align:left}.rpt tr:nth-child(even){background:#f3f5f1}.rpt-note{color:#8a531c;margin:10px 0}.rpt-bars{display:flex;align-items:end;gap:8px;overflow-x:auto}.rpt-bar{flex:1;min-width:35px;text-align:center;font-size:11px}.rpt-bar i{display:block;background:#789275;margin:auto;width:65%;border-radius:3px 3px 0 0}.rpt-bar i.neg{background:#b34b42}
@media print{.rpt-filter,.rpt-print,.tgsx-sidebar,.tgsx-topbar,.tgsx-footer{display:none!important}.tgsx-workspace{width:100%!important;margin:0!important}.rpt-panel{break-inside:avoid}.rpt-scroll{overflow:visible}.rpt table{white-space:normal;font-size:9px}.rpt th,.rpt td{padding:3px}}
</style>
@endpush
@section('content')
@php($fmt = fn($n) => number_format($n, 0, ',', '.'))
@php($qty = fn($n) => number_format($n, 3, ',', '.'))
<div class="rpt">
<div class="rpt-head"><h1>BÁO CÁO KẾT QUẢ TĂNG GIA SẢN XUẤT</h1><p>{{ $sheets[$sheet] }} · Năm {{ $year }} · Sổ hạch toán chính thức</p></div>
<div class="rpt-panel"><form class="rpt-filter" method="GET" action="{{ route('tgsx.reports') }}">
<label>Đơn vị<select name="sheet">@foreach($sheets as $k=>$name)<option value="{{ $k }}" @selected($sheet===$k)>{{ $name }}</option>@endforeach</select></label>
<label>Năm<input type="number" name="year" min="1900" max="2100" value="{{ $year }}" required></label>
<label>Năm của ngày cũ dạng d/m (nếu đã xác minh)<input type="number" name="legacy_year" min="1900" max="2100" value="{{ $legacyYear ?: '' }}" placeholder="Không tự gán năm"></label>
<button type="submit">Xem báo cáo</button><button type="button" onclick="window.print()">In / lưu PDF</button></form>
@if($errors->any())<p class="rpt-note">{{ $errors->first() }}</p>@endif
<p class="rpt-note">Không cộng C25 với B1/B2. Chỉ báo cáo sổ đang chọn. Ngày dạng số lấy theo năm lưu trong Google Sheets; cần kiểm tra năm của dữ liệu cũ.</p>
@if($unknown)<p class="rpt-note">{{ $unknown }} dòng không xác định được ngày/năm, chưa đưa vào tổng.</p>@endif
@if(count($warnings))<p class="rpt-note">{{ count($warnings) }} dòng có ô số lưu dạng chữ hoặc lỗi, chưa đưa vào tổng. Dòng: {{ implode(', ',array_slice($warnings,0,30)) }}</p>@endif
</div>
<div class="rpt-panel rpt-cards">@foreach(['count'=>'Số phiếu','chi'=>'Tổng chi','thu'=>'Tổng thu','lai'=>'Thu - chi'] as $k=>$label)<div>{{ $label }}<strong>{{ $fmt($dashboard[$k]) }}{{ $k==='count'?'':' đ' }}</strong></div>@endforeach</div>
<div class="rpt-panel"><h2>BIỂU ĐỒ THU - CHI THEO THÁNG (đồng)</h2>@php($max=max(1,...array_map(fn($r)=>abs($r['lai']),$months)))<div class="rpt-bars">@foreach($months as $m=>$r)<div class="rpt-bar" title="{{ $fmt($r['lai']) }} đ"><i class="{{ $r['lai']<0?'neg':'' }}" style="height:{{ abs($r['lai'])/$max*120 }}px"></i>T{{ $m }}<br>{{ $fmt($r['lai']) }}</div>@endforeach</div><p>Đỏ: âm; xanh: dương. Chiều cao thể hiện độ lớn.</p></div>
@foreach(['THỐNG KÊ 12 THÁNG'=>$months,'THỐNG KÊ 4 QUÝ'=>$quarters,'SO SÁNH CÁC NĂM'=>$years] as $title=>$rows)
<div class="rpt-panel"><h2>{{ $title }}</h2><div class="rpt-scroll"><table><thead><tr><th>Kỳ</th><th>Số phiếu</th><th>Chi</th><th>Nhập trạm</th><th>Thu khác</th><th>Tổng thu</th><th>Lãi</th><th>Chênh lệch lãi kỳ trước</th></tr></thead><tbody>@php($previous=null)@php($previousKey=null)@forelse($rows as $k=>$r)<tr><td>{{ $k }}</td>@foreach(['count','chi','nhap','khac','thu','lai'] as $f)<td>{{ $fmt($r[$f]) }}</td>@endforeach<td>{{ $previous!==null && $k===$previousKey+1 ? $fmt($r['lai']-$previous) : '—' }}</td></tr>@php($previous=$r['lai'])@php($previousKey=$k)@empty<tr><td colspan="8">Chưa có dữ liệu</td></tr>@endforelse</tbody></table></div></div>
@endforeach
<div class="rpt-panel"><h2>SẢN LƯỢNG PHÂN BỔ THEO SẢN PHẨM</h2><p>G + I: số lượng nhập trạm và sử dụng khác. Không cộng các đơn vị tính khác nhau.</p><div class="rpt-scroll"><table><thead><tr><th>Sản phẩm</th><th>ĐVT</th>@for($m=1;$m<=12;$m++)<th>T{{ $m }}</th>@endfor<th>Cả năm</th><th>SL chi (E)</th><th>SL nhập (G)</th><th>SL khác (I)</th></tr></thead><tbody>@forelse($products as $p)<tr><td>{{ $p['name'] }}</td><td>{{ $p['unit'] }}</td>@foreach($p['months'] as $v)<td>{{ $qty($v) }}</td>@endforeach<td>{{ $qty(array_sum($p['months'])) }}</td><td>{{ $qty($p['chi']) }}</td><td>{{ $qty($p['nhap']) }}</td><td>{{ $qty($p['khac']) }}</td></tr>@empty<tr><td colspan="18">Chưa có dữ liệu sản lượng</td></tr>@endforelse</tbody></table></div></div>
</div>
@endsection
