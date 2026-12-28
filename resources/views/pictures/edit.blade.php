<x-layout>
    <div>
        <img src="{{ asset('storage/' . $picture->pic_path) }}" alt="">
        <form action="{{ route('pictures.update', ['picture' => $picture]) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="field">
                <label for="pic_name">Name</label>
                <input type="text" name="pic_name" value="{{ $picture->pic_name }}" max="100" required>
            </div>
            <div class="field">
                <label for="pic_image">Image</label>
                <input type="file" name="pic_image">
            </div>
            <div class="field">
                <label for="pic_status">Status</label>
                <select name="pic_status" id="pic_status">
                    @if($picture->pic_status->label() == 'Active')
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    @else
                        <option value="active">Active</option>
                        <option value="inactive" selected>Inactive</option>
                    @endif
                </select>
            </div>
            <div class="action">
                <button type="submit">Edit Character</button>
            </div>
        </form>

        <form action="{{ route('pictures.destroy', ['picture' => $picture]) }}" method="post">
            @csrf
            @method('DELETE')
            <button type="submit">Delete Character</button>
        </form>
    </div>
</x-layout>