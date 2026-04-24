@extends('admin.layouts.app')
@section('content')
<section id="multiple-column-form">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-10">
                                <h4 class="card-title">Service | Create</h4>
                            </div>
                            <div class="col-2 text-end">
                                <a href="{{ route('admin.services.index') }}" class="btn btn-primary" >Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="service-column" >Service(title)</label>
                                            <input class="" type="text" id="service-column" class="form-control" placeholder="service" name="service">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="description-column">description</label>
                                            <textarea name="description" id="summernote"   class="mt-4"></textarea>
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
