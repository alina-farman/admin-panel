@extends('admin.layouts.app')

@section('content')
<section id="multiple-column-form">

    <form action="{{ route('admin.portfolio-categories.store') }}" method="POST">
        @csrf

        <div class="row match-height">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <div class="row">
                            <div class="col-10">
                                <h4 class="card-title">Portfolio Category | Create</h4>
                            </div>
                            <div class="col-2 text-end">
                                <a href="{{ route('admin.portfolio-categories.index') }}" class="btn btn-primary">Back</a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Category Name</label>
                                    <input type="text"
                                           class="form-control mt-2"
                                           placeholder="e.g. Digital Marketing"
                                           name="name"
                                           required>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end mt-2">
                                <button type="submit" class="btn btn-primary me-1">Create</button>
                                <button type="reset" class="btn btn-light-secondary">Reset</button>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

    </form>

</section>
@endsection
