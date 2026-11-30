@csrf
@if ($task->exists)
    @method('PUT')
@endif

<label>
    <span>Title</span>
    <input type="text" name="title" value="{{ old('title', $task->title) }}" required maxlength="255">
</label>
@error('title')
    <p class="error">{{ $message }}</p>
@enderror

<label>
    <span>Notes</span>
    <textarea name="description" rows="5" maxlength="5000">{{ old('description', $task->description) }}</textarea>
</label>
@error('description')
    <p class="error">{{ $message }}</p>
@enderror

<label>
    <span>Status</span>
    <select name="status">
        @foreach (\App\Enums\TaskStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected(old('status', $task->status?->value ?? 'pending') === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </select>
</label>
@error('status')
    <p class="error">{{ $message }}</p>
@enderror

<label>
    <span>Receipt image</span>
    <input type="file" name="receipt" accept="image/jpeg,image/png,image/webp,image/gif">
</label>
<p class="hint">JPG, PNG, WEBP, or GIF. 2 MB maximum.</p>
@error('receipt')
    <p class="error">{{ $message }}</p>
@enderror

@if ($task->receipt_path)
    <figure class="preview">
        <img src="{{ asset('storage/'.$task->receipt_path) }}" alt="Current receipt for {{ $task->title }}">
        <figcaption>Current receipt</figcaption>
    </figure>
    <label class="check">
        <input type="checkbox" name="remove_receipt" value="1" @checked(old('remove_receipt'))>
        <span>Remove current receipt</span>
    </label>
@endif

<div class="actions">
    <button type="submit">{{ $task->exists ? 'Save changes' : 'Create task' }}</button>
    <a class="button secondary" href="{{ $task->exists ? route('tasks.show', $task) : route('tasks.index') }}">Cancel</a>
</div>
