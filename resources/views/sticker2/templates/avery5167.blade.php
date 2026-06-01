{{-- Avery 5167 sheet: 4×20 return address labels --}}
@foreach($slots as $slot)
    @php $style = \App\Support\Sticker2\AveryTemplateManager::labelStyle($template, $slot['col'], $slot['row']); @endphp
    <div class="avery-label-slot" style="{{ $style }}">
        @if($slot['sticker'])
            @include('sticker2.partials.cell', ['sticker' => $slot['sticker'], 'template' => $template])
        @else
            <div class="avery-label avery-label--empty"></div>
        @endif
    </div>
@endforeach
