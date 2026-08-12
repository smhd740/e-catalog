<div class="form-group">
    <label for="name" class="form-label">Tag Name</label>
    <input type="text" id="name" name="name" class="form-control"
        value="{{ old('name', $tag->name ?? '') }}" required>
</div>

<div class="form-group">
    <label for="slug" class="form-label">Slug <span class="text-secondary text-xs">(optional — auto-generated if empty)</span></label>
    <input type="text" id="slug" name="slug" class="form-control"
        value="{{ old('slug', $tag->slug ?? '') }}">
</div>
