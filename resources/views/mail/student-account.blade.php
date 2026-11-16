{{-- Plain-text mail, so values are printed raw: HTML escaping would show "&lt;" instead of "<". --}}
Hi {!! $name !!},

Your instructor made you an account on {!! config('app.name') !!}.

Log in here: {!! $url !!}
Email: {!! $email !!}
Password: {!! $password !!}

After you log in, change your password under Settings > Security.
