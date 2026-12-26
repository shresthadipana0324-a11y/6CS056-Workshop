@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input
    name="course_name"
    label="Course Name"
    :value="$course->course_name" />

<x-form-input
    name="course_code"
    label="Course Code"
    :value="$course->course_code" />

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description" />

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    min="1"
    :value="$course->duration" />

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    step="0.01"
    min="0"
    :value="$course->fee" />

<div class="mb-4">

    <label for="difficulty"
           class="block mb-2 text-sm font-medium text-gray-700">
        Difficulty
    </label>

    <select id="difficulty"
            name="difficulty"
            class="block w-full rounded-md border border-gray-300
                   bg-white px-3 py-2 text-gray-900 shadow-sm
                   focus:border-blue-500 focus:ring-2
                   focus:ring-blue-200 focus:outline-none">

        @foreach(['Easy', 'Medium', 'Hard'] as $level)

            <option value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) === $level)>
                {{ $level }}
            </option>

        @endforeach

    </select>

    @error('difficulty')
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>

<div class="flex items-center gap-2 mb-4">

    <input type="hidden" name="is_active" value="0">

    <input type="checkbox"
           id="is_active"
           name="is_active"
           value="1"
           class="w-4 h-4 accent-blue-600 cursor-pointer"
           @checked(old('is_active', $course->is_active))>

    <label for="is_active"
           class="text-sm font-medium text-gray-700 cursor-pointer">
        Active
    </label>

</div>