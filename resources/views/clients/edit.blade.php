@extends('layouts.app')

@section('title', __('general.edit_client'))

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning text-white">
        <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i> {{ __('general.edit_client') }}: {{ $client->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('clients.update', $client) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.client_name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ $client->name }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('general.contact_person') }}</label>
                    <input type="text" name="contact_person" class="form-control" value="{{ $client->contact_person }}">
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">{{ __('general.phone') }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ $client->phone }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('general.email') }}</label>
                    <input type="email" name="email" class="form-control" value="{{ $client->email }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('general.address') }}</label>
                    <input type="text" name="address" class="form-control" value="{{ $client->address }}">
                </div>
            </div>
            
            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> {{ __('general.save_changes') }}
                </button>
                <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i> {{ __('general.cancel') }}
                </a>
            </div>
        </form>
    </div>
</div>
@endsection