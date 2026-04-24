@extends('admin.layouts.app')
@section('content')
<section id="multiple-column-form">
    <form action="{{ route('admin.portfolio-categories.update', $category->id) }}" method="POST">
        @csrf

        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-10">
                                <h4 class="card-title">Portfolio Category | Edit</h4>
                            </div>
                            <div class="col-2 text-end">
                                <a href="{{ route('admin.portfolio-categories.index') }}" class="btn btn-primary">Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Category Name</label>
                                    <input type="text"
                                           class="form-control my-3"
                                           placeholder="e.g. Digital Marketing"
                                           name="name"
                                           value="{{old('name',$category->name)}}"
                                           required>
                                </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Update</button>
                                        <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                    </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </form>
    </div>
</section>
@endsection
