<x-layout>
    <form action="{{ route('pictures.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <label for="pic_name">Name</label>
            <input type="text" name="pic_name" max="100" required>
        </div>
        <div class="field">
            <label for="pic_image">Image</label>
            <input type="file" name="pic_image" required>
        </div>
        <div class="field">
            <label for="pic_status">Status</label>
            <select name="pic_status" id="pic_status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="action">
            <button type="submit">Add Character</button>
        </div>
    </form>
</x-layout>