@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Edit Service') }} - {{ $service->name }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.services.update', $service) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group mb-3">
                            <label for="name">{{ __('Service Name') }}</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $service->name }}" required>
                            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="description">{{ __('Description') }}</label>
                            <textarea name="description" id="description" class="form-control" rows="4">{{ $service->description }}</textarea>
                            @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="price">{{ __('Price ($)') }}</label>
                            <input type="number" name="price" id="price" class="form-control" step="0.01" value="{{ $service->price }}" required min="0">
                            @error('price')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="duration_days">{{ __('Duration (days)') }}</label>
                            <input type="number" name="duration_days" id="duration_days" class="form-control" value="{{ $service->duration_days }}" required min="1">
                            @error('duration_days')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
