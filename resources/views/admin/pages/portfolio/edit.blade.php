@extends('admin.layouts.app')
@section('content')
<section id="multiple-column-form">
    <form action="{{ route('admin.portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row match-height">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-10">
                                <h4 class="card-title">Portfolio |  Edit</h4>
                            </div>
                            <div class="col-2 text-end">
                                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-primary">Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="img-column">Image</label>
                                            <input type="file" id="img-column" value="{{ old('img', $portfolio->img) }}" class="form-control my-2" placeholder="img" name="img">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="description-column">description</label>
                                            <input type="text" id="description-column" value="{{ old('description', $portfolio->description) }}" class="form-control my-2" placeholder="description" name="description">
                                        </div>
                                    </div>
                                     <div class="col-12">
                                        <div class="form-group">
                                            <label for="category-column">Category</label>
                                            <select name="category_id" class="form-select my-2">
                                            <option value="">  Select Category  </option>
                                        @foreach($categories as $category)
                                    <option value="{{$category->id}}"
                                        {{$portfolio->category_id == $category->id ? 'selected':''}}>
                                        {{$category->name}}</option>
                                    @endforeach
                                </select>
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
