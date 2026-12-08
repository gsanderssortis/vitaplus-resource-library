<div class="row document title">
	<div class="col col-xs-7">{{ $col1 }}</div>
	<div class="col col-xs-5">{{ $col2 }}</div>
</div>
<?php $total=0;$strip=0; ?>
@if(!empty($data))
	@foreach(${$data} as $strip=>$data)
		<div class="row document @if($strip%2) odd @else even @endif">
			<div class="col col-xs-7">{{ $data->data }}</div>
			<div class="col col-xs-5 last rtecenter">{{ $data->total }}</div>
		</div>
		<?php $total+=$data->total; ?>
	@endforeach
@endif
<?php $strip++; ?>
<div class="row document @if($strip%2) odd @else even @endif">
	<div class="col col-xs-7"><strong>Total</strong></div>
	<div class="col col-xs-5 last rtecenter"><strong>{{ $total }}</strong></div>
</div>
