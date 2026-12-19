<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-form-input name="name" label="Course name" :value="$course->name" full required />
    <x-form-textarea name="description" label="Description" :value="$course->description" full rows="4" />

    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" required />
    <x-form-input name="fee" label="Fee" type="number" min="0" step="0.01" :value="$course->fee" required />

    <x-form-select name="difficulty" label="Difficulty" :value="$course->difficulty" required>
        <option value="">Select difficulty</option>
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
        @endforeach
    </x-form-select>

    <div>
        <span class="mb-2 block text-sm font-medium text-slate-700">Status</span>
        <div class="flex min-h-11 items-center gap-3 rounded-md border border-slate-300 bg-white px-3 py-2.5">
            <input type="hidden" name="is_active" value="0">
            <input
                type="checkbox"
                id="is_active"
                name="is_active"
                value="1"
                @checked((bool) old('is_active', $course->is_active))
                class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-2 focus:ring-blue-200"
            >
            <label for="is_active" class="text-sm text-slate-700">Active course</label>
        </div>
        @error('is_active')
            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
