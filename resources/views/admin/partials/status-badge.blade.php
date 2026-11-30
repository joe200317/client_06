@props(['active' => true])

<span @class([
    'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
    'bg-emerald-50 text-emerald-700' => $active,
    'bg-slate-100 text-slate-500' => ! $active,
])>
    {{ $active ? 'Active' : 'Hidden' }}
</span>
