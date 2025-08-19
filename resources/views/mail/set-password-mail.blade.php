<h4>hi {{ $user->name }}</h4>

<h2 class="text-4xl fw-800">This mail is for setting up your account</h3>
    <a href="{{ route('set.password', $user->set_password_token) }}"><button type="button" class="btn btn-primary">set
            password</button></a>