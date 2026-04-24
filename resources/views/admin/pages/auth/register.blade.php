@extends('admin.layouts.loginApp')
@section('content')
    <section class="container col-4">
        <div class="row align-items-center" style="height: 100vh">
            <div class="card p-4">
                <form action="{{ route('postRegister') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Name</label>
                        <input type="text" placeholder="user name" name="name" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                        @error('name')
                            <span style="color:red">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" placeholder="email@gmail.com" name="email" class="form-control" id="exampleInputEmail1"
                            aria-describedby="emailHelp">
                        @error('email')
                            <span style="color:red">{{ $message }}</span>
                        @enderror

                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" placeholder="Password" name="password" class="form-control" id="exampleInputPassword1">
                        @error('password')
                            <span style="color:red">{{ $message }}</span>
                        @enderror

                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Confirm Password</label>
                        <input type="password" placeholder="Confirm Password" name="password_confirmation" class="form-control" id="exampleInputPassword1">
                        @error('password_confirmation')
                            <span style="color:red">{{ $message }}</span>
                        @enderror

                        <a href="{{ route('login') }}">Login</a>
                    <button type="submit" class="btn btn-primary mx-5 mt-3">Register</button>
                        
                </form>
            </div>
        </div>
    </section>
@endsection
