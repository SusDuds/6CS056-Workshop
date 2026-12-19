@props([
    'action',
    'label' => 'Delete',
    'buttonClass' => 'cursor-pointer text-sm font-medium text-red-600 hover:text-red-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600',
    'confirm' => 'Are you sure you want to delete this record?',
])

<form action="{{ $action }}" method="POST" class="inline-flex" onsubmit="return confirm(@js($confirm))">
    @csrf
    @method('DELETE')
    <button type="submit" class="{{ $buttonClass }}">{{ $label }}</button>
</form>
