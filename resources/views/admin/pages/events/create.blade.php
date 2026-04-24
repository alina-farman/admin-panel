@extends('admin.layouts.app')
@section('content')
<section id="multiple-column-form">
    <form action="{{ route('admin.events.store') }}" method="POST">
        @csrf

        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-10">
                                <h4 class="card-title">Deal | Create</h4>
                            </div>
                            <div class="col-2 text-end">
                                <a href="{{ route('admin.events.index') }}" class="btn btn-primary" >Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form">
                                <div class="row">
                                    <div class="col-12">
                                        <label for="details">Deal Details</label>
                                        <div class="form-group my-2">
                                            <textarea name="details" required></textarea><br><br>

    <label>
        <input type="checkbox" name="is_active"> Active
    </label><br><br>
                                        </div>
                                    </div>

                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Create</button>
                                        <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button>
                                    </div>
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
