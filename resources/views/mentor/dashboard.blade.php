


<div class="container">
    <h1>Mentor Dashboard</h1>
    <p>Welcome to the Mentor dashboard</p>
</div>
<form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>