@extends('admin.layouts.loginApp')
@section('content')
<section class="container col-4">
    <div class="row align-items-center" style="height:100vh">
        <div class="card p-4">
            <h1>Reset Password</h1>
           <form method="POST" action="{{ route('password.update') }}">
    @csrf
      <lable>New Password</label>      
    <input type="password" name="password" placeholder="New Password" required>
      <lable>Confirm Password</label>      
    <input type="password" name="password_confirmation" placeholder="Confirm Password" class="my-3" required>

    <button type="submit" class="btn btn-primary">Reset Password</button>
</form>

        </div>
    </div>
</section>
@endsection
