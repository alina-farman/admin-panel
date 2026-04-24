@extends('admin.layouts.app')
@section('content')
<section id="multiple-column-form">
    <form action="{{ route('admin.events.update', $deal->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-10">
                                <h4 class="card-title">Deal | Edit</h4>
                            </div>
                            <div class="col-2 text-end">
                                <a href="{{ route('admin.events.index') }}" class="btn btn-primary">Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="details" class="my-2">Active Deal</label><br>
                                                                    <textarea name="details" required>{{$deal->details}}</textarea><br><br>

    <label>
        <input type="checkbox" name="is_active" {{ $deal->is_active ? 'checked': '' }}> Active
    </label><br><br>
                                        </div>
                                    </div>
                                    </div>
                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-primary me-1 mb-1">Update</button>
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
