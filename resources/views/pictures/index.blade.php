<x-layout>
    @foreach($pictures as $pic)
        <div class="pic">
            <h2>{{ $pic->pic_name }}</h2>
            <img src="{{ asset('storage/' . $pic->pic_path) }}" alt="">
        </div>
    @endforeach
</x-layout>