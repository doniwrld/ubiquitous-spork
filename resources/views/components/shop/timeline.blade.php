@props(['steps'])

<ol>
    @foreach ($steps as $step)
        @php
            $dot = match ($step['state']) {
                'done' => 'bg-green-700',
                'bad' => 'bg-red-600',
                'current' => 'border border-green-700',
                default => 'border border-neutral-300',
            };
        @endphp
        <li class="relative flex gap-3 {{ $loop->last ? '' : 'pb-4' }}">
            @unless ($loop->last)
                <span class="absolute top-4 bottom-0 left-[7px] w-px bg-neutral-300"></span>
            @endunless
            <span class="relative z-10 mt-1 size-4 shrink-0 rounded-full {{ $dot }}"></span>
            <span class="min-w-0">
                <span class="block text-sm font-semibold {{ $step['state'] === 'pending' ? 'text-neutral-500' : '' }}">{{ $step['label'] }}</span>
                <span class="block text-xs text-neutral-500">{{ $step['detail'] }}</span>
            </span>
        </li>
    @endforeach
</ol>
