@extends('app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    {{ __('API Keys') }}
                    <form method="POST" action="{{ route('api-keys.store') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary float-end">{{ __('Generate New Key') }}</button>
                    </form>
                </div>
                <div class="card-body">
                    <p>{{ __('Manage your API keys for accessing the application programmatically') }}</p>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('Key') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Created') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- API Keys will be displayed here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
