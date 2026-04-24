@extends('admin.layouts.loginApp')
@section('content')
    <section class="container col-4">
        <div class="row align-items-center" style="height: 100vh">
            <div class="card p-4">
                <form action="{{ route('postlogin') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                        @error('email')
                            <span style="color:red">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="exampleInputPassword1">
                        @error('password')
                            <span style="color:red">{{ $message }}</span>
                        @enderror
                    </div>
                    <a href="{{ route('register') }}">Register</a>

                    <button type="submit" class="btn btn-primary mx-5" >Login</button>

                    <a href="{{ route('password.form') }}">Reset Password?</a>
                </form>
            </div>
        </div>
    </section>
@endsection
