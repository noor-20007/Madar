@extends('layouts.app')

@section('title', __('general.clients_management'))

@section('content')
<div class=" m-3  d-flex justify-content-between align-items-center">
    <h5 class="mb-0">{{ __('general.clients_list') }}</h5>
    <a href="{{ route('clients.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> {{ __('general.new_client') }}
    </a>
</div>
<div class="card">
    
    <div class="card-body">
        <div class="table-responsive">
            <table id="myTable" class="table table-striped mb-0 w-100" style="min-width: 100%;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('general.client_name') }}</th>
                        <th>{{ __('general.contact_person') }}</th>
                        <th>{{ __('general.phone') }}</th>
                        <th>{{ __('general.email') }}</th>
                        <th>{{ __('general.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->contact_person }}</td>
                        <td>{{ $client->phone }}</td>
                        <td>{{ $client->email }}</td>
                        <td>
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-success">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('general.are_you_sure') }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection