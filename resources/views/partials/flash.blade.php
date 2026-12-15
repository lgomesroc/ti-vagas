@if (session('status'))
    <div class="notice" role="status">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="notice error" role="alert">{{ session('error') }}</div>
@endif
@foreach ((array) session('warnings', []) as $warning)
    <div class="notice warn" role="alert">{{ $warning }}</div>
@endforeach
@if ($errors->any())
    <div class="notice error" role="alert">
        @foreach ($errors->all() as $message)
            <div>{{ $message }}</div>
        @endforeach
    </div>
@endif
