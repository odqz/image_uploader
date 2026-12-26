<x-layout>
    @foreach($pictures as $pic)
        <div class="pic">
            <img src="{{ asset('storage/' . $pic->pic_path) }}" alt="">
            <a href="{{ route('pictures.edit', ['picture' => $pic]) }}">{{ $pic->pic_name }}</a>
        </div>
    @endforeach
</x-layout>