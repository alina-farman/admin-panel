@extends('admin.layouts.app')
@section('content')
<section class="section">
    <div class="row" id="table-head">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-10">
                            <h4 class="card-title">Portfolio Categories</h4>
                        </div>
                        <div class="col-1 text-end">
                            <a href="{{ route('admin.portfolio-categories.create') }}" class=" btn btn-primary rounded">Add</a>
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
                                    <th>NAME(CATEGORY)</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $index => $category)
                                <tr>
                                    <td class="text-bold-500">{{ $index + 1 }}</td>
                                    <td>
                                        {{$category->name,}}
                                    </td>

                                    <td>
                                        <div class="d-flex">
                                                <a href="{{route('admin.portfolio-categories.edit', $category->id)}}" class="">
                                                    <i class="fa-solid fa-pencil"></i>
                                                </a>

                                                <form action="{{ route('admin.portfolio-categories.delete', $category->id) }}" method="POST">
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
