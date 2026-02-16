@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    {{ __('Services Management') }}
                    <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-primary float-end">{{ __('Add Service') }}</a>
                </div>
                <div class="card-body">
                    @if(count($services) > 0)
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ __('ID') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{ __('Duration') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $service)
                                    <tr>
                                        <td>{{ $service->id }}</td>
                                        <td>{{ $service->name }}</td>
                                        <td>${{ $service->price }}</td>
                                        <td>{{ $service->duration_days }} {{ __('days') }}</td>
                                        <td>
                                            <span class="badge {{ $service->is_active ? 'bg-success' : 'bg-danger' }}">
                                                {{ $service->is_active ? __('Active') : __('Inactive') }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-info">{{ __('Edit') }}</a>
                                            <form method="POST" action="{{ route('admin.services.toggle', $service) }}" style="display:inline;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-warning">{{ $service->is_active ? __('Disable') : __('Enable') }}</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $services->links() }}
                    @else
                        <p>{{ __('No services found') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
