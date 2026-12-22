@extends('layouts.app')
@section('title', 'Firma Onayları')
@section('page-title', 'Firma Onayları')

@section('content')
<div class="page-actions"><p class="muted">Platforma katılmak isteyen firmaları incele ve onayla.</p></div>
<div class="panel">
<table>
<thead><tr><th>Firma</th><th>Yetkili</th><th>Vergi No</th><th>Başvuru</th><th>Durum</th><th></th></tr></thead>
<tbody>
<tr><td><strong>Gümüş Kuyum</strong><br><span class="muted">İstanbul</span></td><td>Mehmet Demir</td><td>1234567890</td><td>Bugün</td><td><x-status type="warning" text="İnceleme bekliyor" /></td><td><button class="btn btn-primary btn-sm">İncele</button></td></tr>
<tr><td><strong>Öz Altın</strong><br><span class="muted">Ankara</span></td><td>Ali Yılmaz</td><td>9876543210</td><td>Dün</td><td><x-status type="warning" text="İnceleme bekliyor" /></td><td><button class="btn btn-primary btn-sm">İncele</button></td></tr>
</tbody>
</table>
</div>
@endsection