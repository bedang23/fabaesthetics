{{-- Click-to-load YouTube facade: no third-party requests until the visitor presses play. Param: $v (config video), $priority --}}
<figure class="video">
  <button type="button" class="video-facade" data-yt="{{ $v['id'] }}" data-title="{{ $v['title'] }}" aria-label="Play video: {{ $v['title'] }}">
    {!! \App\Support\Img::tag('assets/images/videos/' . $v['id'] . '.jpg', $v['title'], $sizes ?? '(min-width: 900px) 50vw, 100vw', ['priority' => $priority ?? false]) !!}
    <span class="video-play" aria-hidden="true"><svg class="i"><use href="#i-play"/></svg></span>
    <span class="video-time">{{ intdiv($v['duration'], 60) }}:{{ str_pad($v['duration'] % 60, 2, '0', STR_PAD_LEFT) }}</span>
  </button>
  @if(!empty($caption))<figcaption>{{ $v['title'] }}</figcaption>@endif
</figure>
