@extends('admin.layouts.app')
@section('content')
<section class="section">
    <div class="row" id="table-head">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-10">
                            <h4 class="card-title">Portfolio</h4>
                        </div>
                        <div class="col-1 text-end">
                            <a href="{{ route('admin.portfolio.create') }}" class=" btn btn-primary rounded">Add</a>
                        </div>
                        <div class="col-1 text-end">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Back</a>
                            </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- table head dark -->
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>IMAGE</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($portfolios as $index => $portfolio)
                                <tr>
                                <td>{{$index + 1}}</td>
                                    <td>
                                        {{  Str::limit($portfolio->description, 90, '...') }}
                                    </td>
                                    <td>{{ $portfolio->category->name }}</td>
                                    <td style="width: 10%">
                                        <img src="/images/{{ $portfolio->img }}" class="img-fluid"  alt="img">
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                                <a href="{{route('admin.portfolio.edit', $portfolio->id)}}" class="">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.portfolio.delete', $portfolio->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-transparent border-0">
                                                        <i class="fa-solid fa-trash-can text-danger px-3"></i>
                                                    </button>
                                                </form>
                                            {{-- </div> --}}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
