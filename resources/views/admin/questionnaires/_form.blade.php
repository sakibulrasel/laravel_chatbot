<div class="row">
    <label>
        Question
        <textarea name="question" rows="3" required>{{ old('question', $questionnaire->question ?? '') }}</textarea>
        @error('question') <div class="error">{{ $message }}</div> @enderror
    </label>

    <label>
        Category
        <select name="category_id">
            <option value="">Select a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $questionnaire->category_id ?? null) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="error">{{ $message }}</div> @enderror
    </label>
</div>

<label>
    Answer
    <textarea name="answer" rows="6" required>{{ old('answer', $questionnaire->answer ?? '') }}</textarea>
    @error('answer') <div class="error">{{ $message }}</div> @enderror
</label>

<div class="row">
    <label>
        Keywords
        <input type="text" name="keywords" value="{{ old('keywords', $questionnaire->keywords ?? '') }}" placeholder="hours, open time, office time">
        @error('keywords') <div class="error">{{ $message }}</div> @enderror
    </label>

    <label>
        Sort Order
        <input type="number" name="sort_order" value="{{ old('sort_order', $questionnaire->sort_order ?? 0) }}" min="0">
        @error('sort_order') <div class="error">{{ $message }}</div> @enderror
    </label>
</div>

<label>
    <input type="hidden" name="status" value="0">
    <input type="checkbox" name="status" value="1" @checked(old('status', $questionnaire->status ?? true)) style="width: auto; margin-right: 8px;">
    Active
</label>

<button class="button" type="submit">{{ $submitLabel }}</button>
