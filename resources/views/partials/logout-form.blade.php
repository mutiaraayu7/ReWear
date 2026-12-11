<form action="{{ route('logout') }}" method="POST" class="logout-form">
    @csrf
    <button type="submit" class="logout-button {{ $buttonClass ?? 'login' }}">Keluar</button>
</form>
