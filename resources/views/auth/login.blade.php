@extends('layouts.login')

@section('title', 'Login')

@section('content-auth')


    <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
    <div class="col-lg-6">
        <div class="p-5">
            <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
            </div>

            <form action="{{ route('login') }}" method="POST" class="user">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-error" id="alert-message">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success" id="alert-message">
                        {{ session('status') }}
                    </div>
                @endif


                <div class="form-group">
                    <input type="email" name="email" class="form-control form-control-user" id="exampleInputEmail"
                        aria-describedby="emailHelp" placeholder="Enter Email Address..." required
                        value="{{ old('email') }}">
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control form-control-user" id="exampleInputPassword"
                        placeholder="Password" required>
                </div>


                <div class="form-group">
                    <div class="custom-control custom-checkbox small">
                        <input type="checkbox" name="remember" class="custom-control-input" id="customCheck"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="customCheck">Remember
                            Me</label>
                    </div>
                </div>

                  <input type="submit" value="Login" class="btn btn-primary btn-user btn-block" /> 
               <!-- <a class="btn btn-primary btn-user btn-block">
                    Login
                </a>
            -->


            </form>
            <hr>
            <div class="text-center">

                <a href="{{ route('password.request') }}" class="small" title="Reset your password">
                    Forgot password?
                </a>

            </div>

        </div>
    </div>


@endsection







          