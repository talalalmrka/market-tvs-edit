@props([
	'title' => null,
	'icon' => null,
	'bodyClass' => null,
])
@php
	$hasTitleAndIcon = !empty($title) && !empty($icon);
@endphp
<div {{ $attributes->merge(['class' => 'card']) }}>
	@if(!empty($title) || !empty($icon))
		<div class="card-header">
			<h5 class="card-title {{ css_classes(['flex items-center gap-2' => $hasTitleAndIcon])}}">
				@if(!empty($icon))
					<i class="icon {{ $icon }}"></i>
					@if(!empty($title))
						<span>{{ $title }}</span>
					@endif
				@else
					@if(!empty($title))
						{{ $title }}
					@endif
				@endif
			</h5>
		</div>
	@endif
	<div class="card-body {{ css_classes([$bodyClass])}}">
		@isset($slot)
			{{ $slot }}
		@endisset
	</div>
</div>