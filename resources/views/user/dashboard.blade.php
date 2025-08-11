

@section('content')
<div class="container">
    <h1>USER Dashboard</h1>
    <p>Welcome to the USER dashboard</p>
</div>
<form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>