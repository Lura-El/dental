@props(['type', 'message'])

@if(session()->has('success') || session()->has('error'))
<div 
x-data="{show:true}"
x-init="setTimeout(()=> show = false, 2000)"
x-show="show"
class="p-4 m-8 text-sm text-center text-white {{$type === 'success' ? 'bg-teal-500' : 'bg-red-500'}} rounded">
    {{$message}}
</div>
@endif