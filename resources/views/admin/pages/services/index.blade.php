@extends('admin.layouts.app')
@section('content')
<section class="section">
    <div class="row" id="table-head">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-10">
                            <h4 class="card-title">Services</h4>
                        </div>
                        <div class="col-1 text-end">
                            <a href="{{ route('admin.services.create') }}" class=" btn btn-primary rounded">Add</a>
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
                                    <th>Service(title)</th>
                                    <th>DESCRIPTION</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($services as $service)
                                <tr>
                                    <td class="text-bold-500">{{ $service->service }}</td>
                                    <td>
                                        {{ \Illuminate\Support\Str::limit($service->description, 80, '...') }}
                                    </td>
                                    <td>
                                        <div class="d-flex">

                                            <a href="{{route('admin.services.edit', $service->id)}}" class="">
                                                <i class="fa-solid fa-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.services.delete', $service->id) }}" method="POST">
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
