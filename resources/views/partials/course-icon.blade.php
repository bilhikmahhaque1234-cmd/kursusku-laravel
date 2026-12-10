@php
    $emoji = '📘';
    foreach (['laravel' => '🚀', 'javascript' => '⚡', 'jquery' => '🔄', 'ajax' => '🔄', 'api' => '🔌', 'sql' => '🗄️', 'bootstrap' => '🎨', 'php' => '🐘', 'python' => '🐍', 'git' => '🌿', 'web' => '🌐'] as $key => $value) {
        if (str_contains(strtolower($course->name), $key)) { $emoji = $value; break; }
    }
    $size = $size ?? 32;
@endphp
@if ($course->icon)
    <img src="{{ asset('storage/'.$course->icon) }}" width="{{ $size }}" height="{{ $size }}" class="rounded me-2" style="object-fit:cover" alt="">
@else
    <span class="me-2" style="font-size:{{ $size }}px; line-height:1; font-style:normal" aria-hidden="true">{{ $emoji }}</span>
@endif
