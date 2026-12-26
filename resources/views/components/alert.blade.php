@props(['type' => 'success'])

@if(session($type))
    <div class="mb-4 px-4 py-3 rounded-md border text-sm
        {{ $type === 'success'
            ? 'bg-green-50 border-green-200 text-green-800'
            : 'bg-red-50 border-red-200 text-red-800' }}">

        {{ session($type) }}

    </div>
@endif