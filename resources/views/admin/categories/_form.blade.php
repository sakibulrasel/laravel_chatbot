<div class="row">
    <label>
        Name
        <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </label>

    <label>
        Slug
        <input type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}" placeholder="Optional">
        @error('slug') <div class="error">{{ $message }}</div> @enderror
    </label>
</div>

<label>
    <input type="hidden" name="status" value="0">
    <input type="checkbox" name="status" value="1" @checked(old('status', $category->status ?? true)) style="width: auto; margin-right: 8px;">
    Active
</label>

<button class="button" type="submit">{{ $submitLabel }}</button>
